<?php
namespace local_udo_certreview;

defined('MOODLE_INTERNAL') || die();

/**
 * Validates UDO English evidence and records a server-side academic approval.
 *
 * This class deliberately does not use Assignment grading to record sign-off.
 * It only completes a hidden manual-completion Page marker after rechecking
 * every learner prerequisite for the target student.
 */
class review_manager {
    /** Current approval policy version. Bump when academic rules are formally changed. */
    public const POLICY_VERSION = 1;

    /**
     * Return the UDO English level for a supported course.
     *
     * @param \stdClass $course
     * @return string
     */
    public static function get_level(\stdClass $course): string {
        if (!preg_match('/^UDO-ENG-(A1|A2|B1|B2|C1|C2)$/', (string)$course->idnumber, $matches)) {
            throw new \moodle_exception('notudoenglish', 'local_udo_certreview');
        }
        return $matches[1];
    }

    /**
     * Stable list of the learner-facing evidence requirements for one level.
     *
     * @param string $level
     * @return array
     */
    public static function get_prerequisite_specs(string $level): array {
        if (!in_array($level, ['A1', 'A2', 'B1', 'B2', 'C1', 'C2'], true)) {
            throw new \invalid_parameter_exception('Unsupported UDO English level.');
        }

        $prefix = 'UDO-ENG-' . $level . '-';
        $specs = [];

        for ($unit = 1; $unit <= 6; $unit++) {
            $unitid = sprintf('%02d', $unit);
            $specs[] = [
                'idnumber' => $prefix . 'Q-U' . $unitid,
                'module' => 'quiz',
                'grademax' => 100.0,
                'gradepass' => 70.0,
                'label' => 'Quiz U' . $unitid,
            ];
            $specs[] = [
                'idnumber' => $prefix . 'U' . $unitid . '-WRITING',
                'module' => 'assign',
                'grademax' => 16.0,
                'gradepass' => 11.2,
                'label' => 'Writing U' . $unitid,
            ];
        }

        if ($level === 'A1') {
            $specs[] = [
                'idnumber' => $prefix . 'Q-FINAL',
                'module' => 'quiz',
                'grademax' => 100.0,
                'gradepass' => 75.0,
                'label' => 'A1 integrative review',
            ];
        }

        $specs[] = [
            'idnumber' => $prefix . 'Q-ACHIEVEMENT',
            'module' => 'quiz',
            'grademax' => 100.0,
            'gradepass' => 75.0,
            'label' => 'Achievement exam',
        ];
        $specs[] = [
            'idnumber' => $prefix . 'FINAL-WRITING',
            'module' => 'assign',
            'grademax' => 16.0,
            'gradepass' => 11.2,
            'label' => 'Final Writing',
        ];
        $specs[] = [
            'idnumber' => $prefix . 'FINAL-SPEAKING',
            'module' => 'assign',
            'grademax' => 16.0,
            'gradepass' => 11.2,
            'label' => 'Final Speaking',
        ];

        return $specs;
    }

    /**
     * Find an activity module by course and idnumber.
     *
     * @param int $courseid
     * @param string $idnumber
     * @return \stdClass|null
     */
    private static function get_cm_by_idnumber(int $courseid, string $idnumber): ?\stdClass {
        global $DB;
        $cm = $DB->get_record('course_modules', [
            'course' => $courseid,
            'idnumber' => $idnumber,
        ], '*', IGNORE_MISSING);
        return $cm ?: null;
    }

    /**
     * Determine whether a learner can submit an Assignment in this course.
     *
     * @param \stdClass $course
     * @param int $userid
     * @return bool
     */
    public static function is_eligible_student(\stdClass $course, int $userid): bool {
        global $DB;

        $level = self::get_level($course);
        $firstwriting = self::get_cm_by_idnumber(
            (int)$course->id,
            'UDO-ENG-' . $level . '-U01-WRITING'
        );
        if (!$firstwriting) {
            return false;
        }

        $context = \context_module::instance((int)$firstwriting->id);
        return is_enrolled($context, $userid, 'mod/assign:submit', true)
            && has_capability('mod/assign:submit', $context, $userid, false)
            && !has_capability('mod/assign:grade', $context, $userid, false)
            && !has_capability('local/udo_certreview:approve', $context, $userid, false);
    }

    /**
     * List active enrolled students who can submit UDO assignments.
     *
     * @param \stdClass $course
     * @return array
     */
    public static function get_candidates(\stdClass $course): array {
        global $DB;
        $level = self::get_level($course);
        $firstwriting = self::get_cm_by_idnumber(
            (int)$course->id,
            'UDO-ENG-' . $level . '-U01-WRITING'
        );
        if (!$firstwriting) {
            return [];
        }

        $context = \context_module::instance((int)$firstwriting->id);
        $enrolled = get_enrolled_users(
            $context,
            '',
            0,
            'u.id, u.firstname, u.lastname',
            'u.lastname ASC, u.firstname ASC',
            0,
            0,
            true
        );

        $candidates = [];
        foreach ($enrolled as $student) {
            if (has_capability('mod/assign:submit', $context, $student->id, false)
                && !has_capability('mod/assign:grade', $context, $student->id, false)
                && !has_capability('local/udo_certreview:approve', $context, $student->id, false)) {
                $candidates[$student->id] = $student;
            }
        }

        // Keep previously reviewed target users in the queue even if they later
        // become inactive or gain a teaching role. This is necessary to inspect,
        // invalidate or revalidate old approvals; inspect_student() will fail
        // closed when the person is no longer a valid active learner.
        $previouslyreviewed = $DB->get_fieldset_select(
            'local_udo_certreview',
            'DISTINCT userid',
            'courseid = :courseid',
            ['courseid' => $course->id]
        );
        foreach ($previouslyreviewed as $targetid) {
            $targetid = (int)$targetid;
            if (isset($candidates[$targetid])) {
                continue;
            }
            $student = $DB->get_record('user', [
                'id' => $targetid,
                'deleted' => 0,
            ], 'id, firstname, lastname', IGNORE_MISSING);
            if ($student) {
                $candidates[$targetid] = $student;
            }
        }

        uasort($candidates, static function(\stdClass $a, \stdClass $b): int {
            return strcmp(
                core_text::strtolower(fullname($a)),
                core_text::strtolower(fullname($b))
            );
        });
        return $candidates;
    }

    /**
     * Inspect every required activity for a particular enrolled learner.
     *
     * A prerequisite passes only when:
     * - The expected module/idnumber exists in this exact course.
     * - Activity completion is automatic and based on the passing grade item.
     * - The grade item has the expected max/pass values.
     * - The student's actual final grade reaches the configured pass mark.
     * - Moodle's recalculated per-user completion state is COMPLETE_PASS.
     * - Assignment evidence has an active analytic rubric.
     *
     * @param \stdClass $course
     * @param int $userid
     * @return array
     */
    public static function inspect_student(\stdClass $course, int $userid, bool $checkreviewerself = true): array {
        global $CFG, $DB, $USER;

        require_once($CFG->libdir . '/gradelib.php');
        require_once($CFG->libdir . '/completionlib.php');
        require_once($CFG->dirroot . '/completion/criteria/completion_criteria_activity.php');
        require_once($CFG->dirroot . '/grade/grading/lib.php');
        require_once($CFG->dirroot . '/grade/grading/form/rubric/lib.php');
        require_once($CFG->dirroot . '/mod/assign/locallib.php');

        $level = self::get_level($course);
        $failures = [];
        $evidence = [];

        if ((int)$course->enablecompletion !== 1) {
            $failures[] = 'Course completion tracking is disabled.';
        }
        if (!self::is_eligible_student($course, $userid)) {
            $failures[] = 'The target user is not an active enrolled learner or has grading privileges in this course.';
        }
        if ($checkreviewerself && isset($USER->id) && (int)$USER->id === $userid) {
            $failures[] = 'A reviewer cannot approve their own academic record.';
        }

        $completion = new \completion_info($course);
        if (!$completion->is_enabled()) {
            $failures[] = 'Moodle completion is not enabled for this course.';
        }

        $modinfo = get_fast_modinfo($course, $userid);
        foreach (self::get_prerequisite_specs($level) as $spec) {
            $row = [
                'idnumber' => $spec['idnumber'],
                'label' => $spec['label'],
                'expectedmodule' => $spec['module'],
                'status' => 'failed',
                'completionstate' => null,
                'finalgrade' => null,
                'grademax' => null,
                'gradepass' => null,
                'gradetimemodified' => null,
                'gradeusermodified' => null,
                'completiontimemodified' => null,
                'cmid' => null,
            ];

            $cm = self::get_cm_by_idnumber((int)$course->id, $spec['idnumber']);
            if (!$cm) {
                $failures[] = $spec['idnumber'] . ': activity is missing.';
                $evidence[] = $row;
                continue;
            }

            $row['cmid'] = (int)$cm->id;
            $modulename = $DB->get_field('modules', 'name', ['id' => $cm->module], IGNORE_MISSING);
            if ($modulename !== $spec['module']) {
                $failures[] = $spec['idnumber'] . ': expected module ' . $spec['module'] . ', found ' . (string)$modulename . '.';
                $evidence[] = $row;
                continue;
            }

            if ((int)$cm->completion !== COMPLETION_TRACKING_AUTOMATIC
                || (int)$cm->completiongradeitemnumber !== 0
                || (int)$cm->completionpassgrade !== 1) {
                $failures[] = $spec['idnumber'] . ': completion is not configured to require the passing grade item.';
                $evidence[] = $row;
                continue;
            }

            $criterion = \completion_criteria_activity::fetch([
                'course' => $course->id,
                'moduleinstance' => (int)$cm->id,
            ]);
            if (!$criterion) {
                $failures[] = $spec['idnumber'] . ': course completion activity criterion is missing.';
                $evidence[] = $row;
                continue;
            }

            $gradeitem = \grade_item::fetch([
                'itemtype' => 'mod',
                'itemmodule' => $spec['module'],
                'iteminstance' => (int)$cm->instance,
                'itemnumber' => 0,
            ]);
            if (!$gradeitem
                || abs((float)$gradeitem->grademax - $spec['grademax']) > 0.001
                || abs((float)$gradeitem->gradepass - $spec['gradepass']) > 0.001) {
                $failures[] = $spec['idnumber'] . ': grade item or pass threshold differs from the approved gate configuration.';
                $evidence[] = $row;
                continue;
            }

            $row['grademax'] = (float)$gradeitem->grademax;
            $row['gradepass'] = (float)$gradeitem->gradepass;
            $grade = $gradeitem->get_final($userid);
            if (!$grade || $grade->finalgrade === null
                || (float)$grade->finalgrade < (float)$gradeitem->gradepass
                || !empty($grade->overridden)
                || !empty($grade->excluded)) {
                $row['finalgrade'] = $grade && $grade->finalgrade !== null ? (float)$grade->finalgrade : null;
                $row['gradeoverridden'] = $grade ? (int)$grade->overridden : null;
                $row['gradeexcluded'] = $grade ? (int)$grade->excluded : null;
                $failures[] = $spec['idnumber'] . ': no valid unoverridden final grade at or above the pass mark was found.';
                $evidence[] = $row;
                continue;
            }
            $row['finalgrade'] = (float)$grade->finalgrade;
            $row['gradetimemodified'] = (int)$grade->timemodified;
            $row['gradeusermodified'] = (int)$grade->usermodified;
            $row['gradeoverridden'] = (int)$grade->overridden;
            $row['gradeexcluded'] = (int)$grade->excluded;

            // Confirm the grade comes from a real submitted Moodle assessment,
            // not from a gradebook-only override without learner evidence.
            if ($spec['module'] === 'quiz') {
                $quizgrade = $DB->get_record('quiz_grades', [
                    'quiz' => (int)$cm->instance,
                    'userid' => $userid,
                ], '*', IGNORE_MISSING);
                $finishedattempts = $DB->get_records('quiz_attempts', [
                    'quiz' => (int)$cm->instance,
                    'userid' => $userid,
                    'state' => 'finished',
                    'preview' => 0,
                ], 'attempt DESC, timemodified DESC');
                if (!$quizgrade || !$finishedattempts) {
                    $failures[] = $spec['idnumber'] . ': no submitted, non-preview Quiz attempt and Quiz grade record were found.';
                    $evidence[] = $row;
                    continue;
                }
                if (abs((float)$quizgrade->grade - (float)$grade->finalgrade) > 0.001) {
                    $failures[] = $spec['idnumber'] . ': gradebook final grade does not match Moodle Quiz grade.';
                    $evidence[] = $row;
                    continue;
                }
                $latestattempt = reset($finishedattempts);
                $row['quizgrade'] = (float)$quizgrade->grade;
                $row['quizgradetimemodified'] = (int)$quizgrade->timemodified;
                $row['finishedattemptcount'] = count($finishedattempts);
                $row['latestattemptid'] = (int)$latestattempt->id;
                $row['latestattemptnumber'] = (int)$latestattempt->attempt;
                $row['latestattempttimefinish'] = (int)$latestattempt->timefinish;
                $quiz = $DB->get_record('quiz', ['id' => $cm->instance], '*', MUST_EXIST);
                if (str_ends_with($spec['idnumber'], '-Q-ACHIEVEMENT')
                    && ((int)$quiz->attempts !== 1 || count($finishedattempts) !== 1)) {
                    $failures[] = $spec['idnumber'] . ': the achievement exam must have exactly one configured and completed attempt.';
                    $evidence[] = $row;
                    continue;
                }
            } else {
                $assignment = $DB->get_record('assign', ['id' => $cm->instance], '*', MUST_EXIST);
                $assigngrades = $DB->get_records('assign_grades', [
                    'assignment' => (int)$assignment->id,
                    'userid' => $userid,
                ], 'attemptnumber DESC, timemodified DESC');
                $assigngrade = $assigngrades ? reset($assigngrades) : false;
                if (!$assigngrade || $assigngrade->grade === null
                    || (int)$assigngrade->grader <= 0
                    || (int)$assigngrade->timemodified <= 0
                    || abs((float)$assigngrade->grade - (float)$grade->finalgrade) > 0.001) {
                    $failures[] = $spec['idnumber'] . ': no matching Assignment grade record from an identified grader.';
                    $evidence[] = $row;
                    continue;
                }
                $row['assignmentgradeid'] = (int)$assigngrade->id;
                $row['assignmentattemptnumber'] = (int)$assigngrade->attemptnumber;
                $row['assignmentgraderid'] = (int)$assigngrade->grader;
                $row['assignmentgradetime'] = (int)$assigngrade->timemodified;
                $row['assignmentrawgrade'] = (float)$assigngrade->grade;

                $isspeaking = str_ends_with($spec['idnumber'], '-FINAL-SPEAKING');
                if ($isspeaking) {
                    if ((int)$assignment->nosubmissions !== 1) {
                        $failures[] = $spec['idnumber'] . ': final Speaking must be configured as a human-observed, no-upload activity.';
                        $evidence[] = $row;
                        continue;
                    }
                    $textconfig = $DB->get_record('assign_plugin_config', [
                        'assignment' => (int)$assignment->id,
                        'plugin' => 'onlinetext',
                        'subtype' => 'assignsubmission',
                        'name' => 'enabled',
                    ], '*', IGNORE_MISSING);
                    $fileconfig = $DB->get_record('assign_plugin_config', [
                        'assignment' => (int)$assignment->id,
                        'plugin' => 'file',
                        'subtype' => 'assignsubmission',
                        'name' => 'enabled',
                    ], '*', IGNORE_MISSING);
                    $feedbackconfig = $DB->get_record('assign_plugin_config', [
                        'assignment' => (int)$assignment->id,
                        'plugin' => 'comments',
                        'subtype' => 'assignfeedback',
                        'name' => 'enabled',
                    ], '*', IGNORE_MISSING);
                    if (!$textconfig || (string)$textconfig->value !== '0'
                        || !$fileconfig || (string)$fileconfig->value !== '0'
                        || !$feedbackconfig || (string)$feedbackconfig->value !== '1') {
                        $failures[] = $spec['idnumber'] . ': Speaking must prohibit student uploads and enable teacher observation feedback.';
                        $evidence[] = $row;
                        continue;
                    }
                } else {
                    if ((int)$assignment->nosubmissions !== 0) {
                        $failures[] = $spec['idnumber'] . ': written assessment must accept a student submission.';
                        $evidence[] = $row;
                        continue;
                    }
                    $submission = $DB->get_record('assign_submission', [
                        'assignment' => (int)$assignment->id,
                        'userid' => $userid,
                        'latest' => 1,
                    ], '*', IGNORE_MISSING);
                    if (!$submission || $submission->status !== ASSIGN_SUBMISSION_STATUS_SUBMITTED
                        || (int)$submission->timemodified <= 0) {
                        $failures[] = $spec['idnumber'] . ': the latest Writing submission is not submitted.';
                        $evidence[] = $row;
                        continue;
                    }
                    if ((int)$assigngrade->attemptnumber !== (int)$submission->attemptnumber) {
                        $failures[] = $spec['idnumber'] . ': the saved teacher grade/rubric belongs to a different Assignment attempt than the latest Writing submission.';
                        $evidence[] = $row;
                        continue;
                    }
                    if ((int)$submission->timemodified > (int)$assigngrade->timemodified) {
                        $failures[] = $spec['idnumber'] . ': the Writing submission was edited after its saved teacher grade.';
                        $evidence[] = $row;
                        continue;
                    }

                    $textconfig = $DB->get_record('assign_plugin_config', [
                        'assignment' => (int)$assignment->id,
                        'plugin' => 'onlinetext',
                        'subtype' => 'assignsubmission',
                        'name' => 'enabled',
                    ], '*', IGNORE_MISSING);
                    $fileconfig = $DB->get_record('assign_plugin_config', [
                        'assignment' => (int)$assignment->id,
                        'plugin' => 'file',
                        'subtype' => 'assignsubmission',
                        'name' => 'enabled',
                    ], '*', IGNORE_MISSING);
                    if (!$textconfig || (string)$textconfig->value !== '1'
                        || !$fileconfig || (string)$fileconfig->value !== '0') {
                        $failures[] = $spec['idnumber'] . ': Writing must use Moodle online text and not an unreviewed file-upload path.';
                        $evidence[] = $row;
                        continue;
                    }

                    $onlinetext = $DB->get_record('assignsubmission_onlinetext', [
                        'assignment' => (int)$assignment->id,
                        'submission' => (int)$submission->id,
                    ], '*', IGNORE_MISSING);
                    $writingtext = $onlinetext ? trim(html_entity_decode(
                        strip_tags((string)$onlinetext->onlinetext),
                        ENT_QUOTES | ENT_HTML5,
                        'UTF-8'
                    )) : '';
                    if (!$onlinetext || core_text::strlen($writingtext) < 10) {
                        $failures[] = $spec['idnumber'] . ': the submitted Writing evidence has no readable online text.';
                        $evidence[] = $row;
                        continue;
                    }

                    $row['submissionid'] = (int)$submission->id;
                    $row['submissionattempt'] = (int)$submission->attemptnumber;
                    $row['submissiontimemodified'] = (int)$submission->timemodified;
                    $row['submissionstatus'] = (string)$submission->status;
                    $row['writingtexthash'] = hash('sha256', $writingtext);
                    $row['writingtextlength'] = core_text::strlen($writingtext);
                }

                $manager = get_grading_manager(
                    \context_module::instance((int)$cm->id),
                    'mod_assign',
                    'submissions'
                );
                $controller = $manager->get_controller('rubric');
                $definition = $controller ? $controller->get_definition(true) : false;
                if (!$controller || $manager->get_active_method() !== 'rubric'
                    || !$definition || empty($definition->id)
                    || empty($definition->rubric_criteria) || !is_array($definition->rubric_criteria)) {
                    $failures[] = $spec['idnumber'] . ': no active, defined analytic rubric is attached to this assessment.';
                    $evidence[] = $row;
                    continue;
                }

                $rubricinstance = $controller->get_current_instance(
                    (int)$assigngrade->grader,
                    (int)$assigngrade->id
                );
                if (!$rubricinstance
                    || (int)$rubricinstance->get_status() !== \gradingform_instance::INSTANCE_STATUS_ACTIVE
                    || (int)$rubricinstance->get_data('definitionid') !== (int)$definition->id
                    || (int)$rubricinstance->get_data('itemid') !== (int)$assigngrade->id
                    || (int)$rubricinstance->get_data('raterid') !== (int)$assigngrade->grader
                    || (int)$rubricinstance->get_data('timemodified') <= 0
                    || (int)$rubricinstance->get_data('timemodified') > (int)$assigngrade->timemodified) {
                    $failures[] = $spec['idnumber'] . ': no active completed rubric instance from the grader attached to the saved grade.';
                    $evidence[] = $row;
                    continue;
                }

                $rubricfilling = $rubricinstance->get_rubric_filling(true);
                $filledcriteria = $rubricfilling['criteria'] ?? [];
                $definitioncriteria = $definition->rubric_criteria;
                $rubriccomplete = count($filledcriteria) === count($definitioncriteria);
                if ($rubriccomplete) {
                    foreach ($definitioncriteria as $criterionid => $criterion) {
                        $filling = $filledcriteria[$criterionid] ?? null;
                        $levelid = $filling['levelid'] ?? null;
                        if (!$filling || empty($levelid) || !isset($criterion['levels'][$levelid])) {
                            $rubriccomplete = false;
                            break;
                        }
                    }
                }
                if (!$rubriccomplete) {
                    $failures[] = $spec['idnumber'] . ': the analytic rubric has missing criteria or unselected levels.';
                    $evidence[] = $row;
                    continue;
                }

                // Moodle's rubric instance calculates the grade that should
                // be pushed to the Assignment gradebook. Do not accept a separate
                // manual grade that happens to pass while the rubric scores lower.
                $rubricdefinitionjson = json_encode(
                    $definitioncriteria,
                    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
                );
                if (!$rubricdefinitionjson) {
                    $failures[] = $spec['idnumber'] . ': the active rubric definition could not be fingerprinted.';
                    $evidence[] = $row;
                    continue;
                }
                $row['rubricdefinitionhash'] = hash('sha256', $rubricdefinitionjson);
                $row['rubricdefinitiontimemodified'] = isset($definition->timemodified)
                    ? (int)$definition->timemodified
                    : null;

                $rubricgrade = $rubricinstance->get_grade();
                if (!is_numeric($rubricgrade)
                    || (float)$rubricgrade < 0
                    || abs((float)$rubricgrade - (float)$assigngrade->grade) > 0.001) {
                    $failures[] = $spec['idnumber'] . ': the Assignment grade does not match the grade calculated from the active rubric.';
                    $evidence[] = $row;
                    continue;
                }

                $rubricfingerprint = [];
                foreach ($definitioncriteria as $criterionid => $criterion) {
                    $filling = $filledcriteria[$criterionid];
                    $remark = trim((string)($filling['remark'] ?? ''));
                    $rubricfingerprint[] = [
                        'criterionid' => (int)$criterionid,
                        'levelid' => (int)$filling['levelid'],
                        'remarkhash' => $remark !== '' ? hash('sha256', $remark) : '',
                        'remarklength' => core_text::strlen($remark),
                    ];
                }
                $rubricfingerprintjson = json_encode($rubricfingerprint, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                $row['rubricfillinghash'] = hash('sha256', (string)$rubricfingerprintjson);

                $row['rubriccomputedgrade'] = (float)$rubricgrade;
                $row['rubricdefinitionid'] = (int)$definition->id;
                $row['rubricinstanceid'] = (int)$rubricinstance->get_id();
                $row['rubricraterid'] = (int)$rubricinstance->get_data('raterid');
                $row['rubrictimemodified'] = (int)$rubricinstance->get_data('timemodified');
                $row['rubricfilledcriteria'] = count($filledcriteria);
                $row['rubrictotalcriteria'] = count($definitioncriteria);

                if ($isspeaking) {
                    $feedback = $DB->get_record('assignfeedback_comments', [
                        'assignment' => (int)$assignment->id,
                        'grade' => (int)$assigngrade->id,
                    ], '*', IGNORE_MISSING);
                    $feedbackhtml = $feedback
                        ? str_ireplace(
                            ['</p>', '</div>', '</li>', '<br>', '<br/>', '<br />'],
                            "\n",
                            (string)$feedback->commenttext
                        )
                        : '';
                    $feedbacktext = $feedback ? trim(html_entity_decode(
                        strip_tags($feedbackhtml),
                        ENT_QUOTES | ENT_HTML5,
                        'UTF-8'
                    )) : '';
                    $feedbackcomplete = core_text::strlen($feedbacktext) >= 40;
                    $datevalid = preg_match('/fecha:\\s*(\\d{4}-\\d{2}-\\d{2})/iu', $feedbacktext, $datematch) === 1;
                    $durationvalid = preg_match('/duraci[oó]n:\\s*(\\d{1,3})\\s*(?:min(?:utos?)?)?/iu', $feedbacktext, $durationmatch) === 1;
                    $evaluatorvalid = preg_match('/evaluador:\\s*([^\\r\\n]+)/iu', $feedbacktext, $evaluatormatch) === 1;
                    $observationvalid = preg_match('/observaci[oó]n:\\s*(.{20,})/isu', $feedbacktext, $observationmatch) === 1;
                    if ($datevalid) {
                        $dateparts = explode('-', $datematch[1]);
                        $observationday = strtotime($datematch[1] . ' 00:00:00');
                        $today = strtotime(date('Y-m-d') . ' 00:00:00');
                        $datevalid = checkdate((int)$dateparts[1], (int)$dateparts[2], (int)$dateparts[0])
                            && $observationday !== false
                            && $today !== false
                            && $observationday <= $today;
                    }
                    if ($durationvalid) {
                        $durationvalid = (int)$durationmatch[1] >= 1 && (int)$durationmatch[1] <= 180;
                    }
                    $graderuser = $DB->get_record('user', [
                        'id' => (int)$assigngrade->grader,
                        'deleted' => 0,
                    ], 'id, username, firstname, lastname', IGNORE_MISSING);
                    if ($evaluatorvalid && $graderuser) {
                        $evaluatorlabel = core_text::strtolower(trim($evaluatormatch[1]));
                        $expectedgradername = core_text::strtolower(trim(fullname($graderuser)));
                        $expectedgraderusername = core_text::strtolower(trim((string)$graderuser->username));
                        $expectedgraderid = (string)$graderuser->id;
                        $evaluatorvalid = $evaluatorlabel !== ''
                            && (
                                $evaluatorlabel === $expectedgradername
                                || $evaluatorlabel === $expectedgraderusername
                                || $evaluatorlabel === $expectedgraderid
                            );
                    } else {
                        $evaluatorvalid = false;
                    }
                    $feedbackcomplete = $feedbackcomplete && $datevalid && $durationvalid
                        && $evaluatorvalid && $observationvalid;
                    if (!$feedback || !$feedbackcomplete) {
                        $failures[] = $spec['idnumber'] . ': Speaking requires a valid past date, duration, the same authenticated grader identity, and a substantive observation.';
                        $evidence[] = $row;
                        continue;
                    }
                    $row['speakingfeedbackhash'] = hash('sha256', $feedbacktext);
                    $row['speakingfeedbacklength'] = core_text::strlen($feedbacktext);
                    $row['speakingfeedbackformat'] = (int)$feedback->commentformat;
                    $row['speakingfeedbackgraderid'] = (int)$assigngrade->grader;
                    $row['speakingevaluator'] = (string)$graderuser->username;
                    $row['speakingobservationdate'] = $datematch[1];
                    $row['speakingdurationminutes'] = (int)$durationmatch[1];
                }
            }

            $cmInfo = $modinfo->get_cm((int)$cm->id);
            if (!$cmInfo->uservisible) {
                $failures[] = $spec['idnumber'] . ': required activity is not currently visible and available to this learner.';
                $evidence[] = $row;
                continue;
            }
            $completion->update_state($cmInfo, COMPLETION_UNKNOWN, $userid);
            $completiondata = $completion->get_data($cmInfo, false, $userid);
            $row['completionstate'] = (int)$completiondata->completionstate;
            if ((int)$completiondata->completionstate !== COMPLETION_COMPLETE_PASS) {
                $failures[] = $spec['idnumber'] . ': Moodle does not report a passing completion state for this learner.';
                $evidence[] = $row;
                continue;
            }

            if ($spec['module'] === 'assign') {
                $manager = get_grading_manager(
                    \context_module::instance((int)$cm->id),
                    'mod_assign',
                    'submissions'
                );
                $controller = $manager->get_controller('rubric');
                if (!$controller || !$controller->get_definition(true)) {
                    $failures[] = $spec['idnumber'] . ': active analytic rubric is missing.';
                    $evidence[] = $row;
                    continue;
                }
                $row['rubric'] = 'active';
            }

            $row['status'] = 'passed';
            $row['timecompleted'] = (int)$completiondata->timecompleted;
            $row['completiontimemodified'] = (int)$completiondata->timemodified;
            $evidence[] = $row;
        }

        $marker = self::get_cm_by_idnumber((int)$course->id, 'UDO-ENG-' . $level . '-CERT-APPROVAL');
        if (!$marker) {
            $failures[] = 'Academic completion marker is missing.';
        } else {
            $markerModule = $DB->get_field('modules', 'name', ['id' => $marker->module], IGNORE_MISSING);
            if ($markerModule !== 'page'
                || (int)$marker->completion !== COMPLETION_TRACKING_MANUAL
                || (int)$marker->visible !== 0
                || (int)$marker->visibleoncoursepage !== 0
                || !empty($marker->availability)) {
                $failures[] = 'Academic marker is not a hidden, unrestricted manual-completion Page.';
            }
            // Roles created after the builder ran must not inherit a working
            // manual-completion toggle for this marker. Fail closed until the
            // quality-gate builder reapplies CAP_PROHIBIT for the new role.
            $rolecount = $DB->count_records('role');
            $toggleprohibitcount = $DB->count_records('role_capabilities', [
                'contextid' => \context_module::instance((int)$marker->id)->id,
                'capability' => 'moodle/course:togglecompletion',
                'permission' => CAP_PROHIBIT,
            ]);
            if ($toggleprohibitcount !== $rolecount) {
                $failures[] = 'The manual completion toggle is not prohibited for every current Moodle role.';
            }

            if (!\completion_criteria_activity::fetch([
                'course' => $course->id,
                'moduleinstance' => (int)$marker->id,
            ])) {
                $failures[] = 'Academic marker is not included in course completion criteria.';
            }
        }

        $certificate = self::get_cm_by_idnumber((int)$course->id, 'UDO-ENG-' . $level . '-CERT');
        if (!$certificate) {
            $failures[] = 'Custom Certificate activity is missing.';
        } else {
            $certificateModule = $DB->get_field('modules', 'name', ['id' => $certificate->module], IGNORE_MISSING);
            if ($certificateModule !== 'customcert') {
                $failures[] = 'The certificate idnumber does not refer to a Custom Certificate activity.';
            }

            $customcert = $DB->get_record('customcert', ['id' => $certificate->instance], '*', IGNORE_MISSING);
            if (!$customcert || (int)$customcert->issueautomatically !== 1 || (int)$customcert->verifyany !== 1) {
                $failures[] = 'Automatic issuance or public code verification is not configured.';
            }

            if ($marker) {
                $expectedids = [];
                foreach (self::get_prerequisite_specs($level) as $spec) {
                    $requiredcm = self::get_cm_by_idnumber((int)$course->id, $spec['idnumber']);
                    if (!$requiredcm) {
                        continue;
                    }
                    $expectedids[] = (int)$requiredcm->id;
                }
                $expectedcount = count(self::get_prerequisite_specs($level));
                $expectedids[] = (int)$marker->id;
                $expectedids = array_values(array_unique($expectedids));
                sort($expectedids);

                $availability = json_decode((string)$certificate->availability, true);
                $actualids = [];
                $valid = count($expectedids) === $expectedcount + 1
                    && is_array($availability)
                    && ($availability['op'] ?? null) === '&'
                    && isset($availability['c'])
                    && is_array($availability['c'])
                    && count($availability['c']) === count($expectedids);

                if ($valid) {
                    foreach ($availability['c'] as $condition) {
                        if (!is_array($condition)
                            || ($condition['type'] ?? null) !== 'completion'
                            || (int)($condition['e'] ?? 0) !== 1
                            || empty($condition['cm'])) {
                            $valid = false;
                            break;
                        }
                        $actualids[] = (int)$condition['cm'];
                    }
                }
                sort($actualids);
                if (!$valid || $actualids !== $expectedids) {
                    $failures[] = 'The certificate is not gated by exactly the learner evidence and manual approval marker.';
                }
            }
        }

        $markerdata = null;
        if ($marker) {
            $studentmodinfo = get_fast_modinfo($course, $userid);
            $markerinfo = $studentmodinfo->get_cm((int)$marker->id);
            $markerdata = $completion->get_data($markerinfo, false, $userid);
        }

        $latest = self::get_latest_decision((int)$course->id, $userid);
        if ($markerdata && (int)$markerdata->completionstate !== COMPLETION_INCOMPLETE) {
            if (!$latest || $latest->decision !== 'approve') {
                $failures[] = 'The approval marker is already complete without a matching approval audit record.';
            }
        }

        // Hash only the academic evidence identity and its current Moodle records.
        // Reviewer identity, comment and review timestamp live in separate audit fields.
        $evidenceidentity = [
            'courseid' => (int)$course->id,
            'courseidnumber' => (string)$course->idnumber,
            'level' => $level,
            'studentid' => $userid,
            'policyversion' => self::POLICY_VERSION,
            'activities' => $evidence,
        ];
        $evidencejson = json_encode($evidenceidentity, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if (!$evidencejson) {
            $failures[] = 'Could not serialize the current academic evidence snapshot.';
            $evidencejson = '{}';
        }
        $evidencehash = hash('sha256', $evidencejson);
        $approvalstale = $latest
            && $latest->decision === 'approve'
            && $markerdata
            && (int)$markerdata->completionstate === COMPLETION_COMPLETE
            && !hash_equals((string)$latest->evidencehash, $evidencehash);

        return [
            'eligible' => !$failures,
            'level' => $level,
            'failures' => $failures,
            'evidence' => $evidence,
            'evidencejson' => $evidencejson,
            'evidencehash' => $evidencehash,
            'approvalstale' => (bool)$approvalstale,
            'marker' => $marker,
            'markerdata' => $markerdata,
            'latestdecision' => $latest,
        ];
    }

    /**
     * Fetch the latest audit decision across all policy versions for this course and learner.
     *
     * @param int $courseid
     * @param int $userid
     * @return \stdClass|null
     */
    public static function get_latest_decision(int $courseid, int $userid): ?\stdClass {
        global $DB;
        $record = $DB->get_record_sql(
            'SELECT *
               FROM {local_udo_certreview}
              WHERE courseid = :courseid
                AND userid = :userid
           ORDER BY policyversion DESC, sequence DESC, id DESC',
            [
                'courseid' => $courseid,
                'userid' => $userid,
            ],
            IGNORE_MULTIPLE
        );
        return $record ?: null;
    }

    /**
     * Invalidate a prior approval when the target learner's current evidence
     * no longer matches the approved snapshot or no longer passes the policy.
     *
     * This clears the marker and appends a revoke decision. It does not delete
     * or revoke a Custom Certificate PDF/public code that was already issued.
     *
     * @param \stdClass $course
     * @param int $userid
     * @param string $reason
     * @return array
     */
    public static function invalidate_stale_approval(\stdClass $course, int $userid, string $reason = '', bool $system = false): array {
        global $CFG, $DB, $USER;

        require_once($CFG->libdir . '/completionlib.php');
        if (!$system) {
            require_capability('local/udo_certreview:approve', \context_course::instance((int)$course->id));
        }

        $lockfactory = \core\lock\lock_config::get_lock_factory('local_udo_certreview');
        $lockname = 'course' . (int)$course->id . '_user' . $userid . '_policy' . self::POLICY_VERSION;
        $lock = $lockfactory->get_lock($lockname, 10);
        if (!$lock) {
            throw new \moodle_exception('locktimeout', 'local_udo_certreview');
        }

        try {
            $inspection = self::inspect_student($course, $userid, !$system);
            $latest = self::get_latest_decision((int)$course->id, $userid);
            if (!$latest || $latest->decision !== 'approve') {
                return [
                    'saved' => false,
                    'failures' => ['No current approval audit decision was found.'],
                ];
            }

            $markercurrentcomplete = !empty($inspection['markerdata'])
                && (int)$inspection['markerdata']->completionstate === COMPLETION_COMPLETE;
            $mustinvalidate = empty($inspection['eligible'])
                || !empty($inspection['approvalstale'])
                || !$markercurrentcomplete;
            if (!$mustinvalidate) {
                return [
                    'saved' => false,
                    'failures' => ['The current evidence still matches the approved snapshot and passes the current policy.'],
                ];
            }

            $marker = $inspection['marker'];
            $completion = new \completion_info($course);
            $markerinfo = null;
            if ($marker) {
                $modinfo = get_fast_modinfo($course, $userid);
                $markerinfo = $modinfo->get_cm((int)$marker->id);
            }
            $evidencejson = $inspection['evidencejson'] ?? '{}';
            $evidence = json_decode((string)$evidencejson, true);
            if (!is_array($evidence)) {
                $evidence = ['rawevidence' => (string)$evidencejson];
            }

            // Custom Certificate's supported verification page joins its public
            // code directly to customcert_issues. Delete the matching issue via
            // the plugin repository and retain only its id/code hash in our UDO
            // audit record, so the former public code no longer verifies.
            $certificatecm = self::get_cm_by_idnumber(
                (int)$course->id,
                'UDO-ENG-' . $inspection['level'] . '-CERT'
            );
            if (!$certificatecm
                || $DB->get_field('modules', 'name', ['id' => $certificatecm->module], IGNORE_MISSING) !== 'customcert') {
                throw new \moodle_exception('technicalerror', 'local_udo_certreview');
            }
            $customcert = $DB->get_record('customcert', [
                'id' => (int)$certificatecm->instance,
                'course' => (int)$course->id,
            ], '*', MUST_EXIST);
            $issuedcertificates = $DB->get_records('customcert_issues', [
                'customcertid' => (int)$customcert->id,
                'userid' => $userid,
            ], 'id ASC');
            $revokedissues = [];
            foreach ($issuedcertificates as $issue) {
                $revokedissues[] = [
                    'issueid' => (int)$issue->id,
                    'customcertid' => (int)$issue->customcertid,
                    'codehash' => !empty($issue->code) ? hash('sha256', (string)$issue->code) : null,
                    'timecreated' => (int)$issue->timecreated,
                ];
            }
            $evidence['certificate_revocations'] = $revokedissues;
            $evidencejson = json_encode($evidence, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            if (!$evidencejson) {
                throw new \coding_exception('Could not serialize certificate revocation audit evidence.');
            }
            $evidencehash = hash('sha256', $evidencejson);
            $reason = clean_param($reason, PARAM_TEXT);
            $reason = \core_text::substr($reason, 0, 2000);
            if ($reason === '') {
                $reason = $system
                    ? 'AUTOMATIC SYSTEM INVALIDATION: academic evidence changed after the prior approval or the target learner no longer meets the policy.'
                    : 'Approval invalidated because current evidence no longer matches the approved snapshot or no longer meets the configured policy.';
            } else if ($system) {
                $reason = 'AUTOMATIC SYSTEM INVALIDATION: ' . $reason;
            }

            $transaction = $DB->start_delegated_transaction();
            try {
                if ($markerinfo) {
                    $completion->update_state($markerinfo, COMPLETION_INCOMPLETE, $userid, false);
                    $confirmed = $completion->get_data($markerinfo, false, $userid);
                    if ((int)$confirmed->completionstate !== COMPLETION_INCOMPLETE) {
                        throw new \coding_exception('Moodle did not confirm clearing the stale approval marker.');
                    }
                }

                $issuerepository = new \mod_customcert\service\issue_repository();
                $certificatecontext = \context_module::instance((int)$certificatecm->id);
                foreach ($issuedcertificates as $issue) {
                    $issuerepository->delete_for_certificate((int)$issue->id, (int)$customcert->id);
                    if ($DB->record_exists('customcert_issues', ['id' => (int)$issue->id])) {
                        throw new \coding_exception('Custom Certificate issue was not removed from the public verification store.');
                    }
                    $event = \mod_customcert\event\issue_deleted::create([
                        'objectid' => (int)$issue->id,
                        'context' => $certificatecontext,
                        'relateduserid' => $userid,
                    ]);
                    $event->trigger();
                }

                $decision = (object)[
                    'courseid' => (int)$course->id,
                    'userid' => $userid,
                    'reviewerid' => $system ? 0 : (int)$USER->id,
                    'policyversion' => self::POLICY_VERSION,
                    'sequence' => (int)$latest->sequence + 1,
                    'decision' => 'revoke',
                    'reviewcomment' => $reason,
                    'evidencejson' => $evidencejson,
                    'evidencehash' => $evidencehash,
                    'previousid' => (int)$latest->id,
                    'timecreated' => time(),
                ];
                $decisionid = $DB->insert_record('local_udo_certreview', $decision);
                $transaction->allow_commit();
            } catch (\Throwable $exception) {
                $transaction->rollback($exception);
                throw $exception;
            }

            return [
                'saved' => true,
                'decisionid' => (int)$decisionid,
                'certificateissuesrevoked' => count($issuedcertificates),
                'publicverificationinvalidated' => true,
                'downloadedpdfcopiesrecallable' => false,
            ];
        } finally {
            $lock->release();
        }
    }

    /**
     * Clear the manual completion marker when an approval is removed through
     * an approved privacy-erasure request.
     *
     * @param \stdClass $course
     * @param int $userid
     * @return bool
     */
    public static function clear_marker_for_student(\stdClass $course, int $userid): bool {
        global $DB, $CFG;

        require_once($CFG->libdir . '/completionlib.php');
        $level = self::get_level($course);
        $marker = self::get_cm_by_idnumber((int)$course->id, 'UDO-ENG-' . $level . '-CERT-APPROVAL');
        if (!$marker || (int)$marker->completion !== COMPLETION_TRACKING_MANUAL) {
            return false;
        }

        $modinfo = get_fast_modinfo($course, $userid);
        $markerinfo = $modinfo->get_cm((int)$marker->id);
        $completion = new \completion_info($course);
        $completion->update_state($markerinfo, COMPLETION_INCOMPLETE, $userid, false);
        $data = $completion->get_data($markerinfo, false, $userid);
        return (int)$data->completionstate === COMPLETION_INCOMPLETE;
    }

    /**
     * Record approval and complete the learner's hidden manual marker.
     *
     * @param \stdClass $course
     * @param int $userid
     * @param string $comment
     * @return array
     */
    public static function approve(\stdClass $course, int $userid, string $comment = ''): array {
        global $CFG, $DB, $USER;

        require_once($CFG->libdir . '/completionlib.php');
        $coursecontext = \context_course::instance((int)$course->id);
        require_capability('local/udo_certreview:approve', $coursecontext);

        $level = self::get_level($course);
        $lockfactory = \core\lock\lock_config::get_lock_factory('local_udo_certreview');
        $lockname = 'course' . (int)$course->id . '_user' . $userid . '_policy' . self::POLICY_VERSION;
        $lock = $lockfactory->get_lock($lockname, 10);
        if (!$lock) {
            throw new \moodle_exception('locktimeout', 'local_udo_certreview');
        }

        try {
            $inspection = self::inspect_student($course, $userid);
            if (!$inspection['eligible']) {
                return [
                    'saved' => false,
                    'alreadyapproved' => false,
                    'failures' => $inspection['failures'],
                ];
            }

            $latest = self::get_latest_decision((int)$course->id, $userid);
            $marker = $inspection['marker'];
            $completion = new \completion_info($course);
            $modinfo = get_fast_modinfo($course, $userid);
            $markerinfo = $modinfo->get_cm((int)$marker->id);
            $markerdata = $completion->get_data($markerinfo, false, $userid);

            $markerstate = (int)$markerdata->completionstate;
            $approvalstale = !empty($inspection['approvalstale']);

            if ($latest && $latest->decision === 'approve'
                && $markerstate === COMPLETION_COMPLETE
                && !$approvalstale) {
                return [
                    'saved' => true,
                    'alreadyapproved' => true,
                    'decisionid' => (int)$latest->id,
                ];
            }

            // A stale approval may already have an issued Custom Certificate.
            // It must be explicitly invalidated first so its public code is removed
            // before a new approval can create another certificate issue.
            if ($latest && $latest->decision === 'approve'
                && $markerstate === COMPLETION_COMPLETE && $approvalstale) {
                return [
                    'saved' => false,
                    'alreadyapproved' => false,
                    'failures' => [
                        'The existing approval and any issued certificate must be invalidated before a new approval can be recorded.',
                    ],
                ];
            }

            if ($markerstate !== COMPLETION_INCOMPLETE) {
                throw new \moodle_exception('markerblocked', 'local_udo_certreview');
            }
            if ($latest && $latest->decision === 'approve') {
                throw new \moodle_exception('markerblocked', 'local_udo_certreview');
            }

            $evidencejson = $inspection['evidencejson'];
            $evidencehash = $inspection['evidencehash'];
            $comment = clean_param($comment, PARAM_TEXT);
            $comment = \core_text::substr($comment, 0, 2000);

            $sequence = $latest ? (int)$latest->sequence + 1 : 1;
            $transaction = $DB->start_delegated_transaction();
            try {
                $decision = (object)[
                    'courseid' => (int)$course->id,
                    'userid' => $userid,
                    'reviewerid' => (int)$USER->id,
                    'policyversion' => self::POLICY_VERSION,
                    'sequence' => $sequence,
                    'decision' => 'approve',
                    'reviewcomment' => $comment,
                    'evidencejson' => $evidencejson,
                    'evidencehash' => $evidencehash,
                    'previousid' => $latest ? (int)$latest->id : null,
                    'timecreated' => time(),
                ];
                $decisionid = $DB->insert_record('local_udo_certreview', $decision);

                // This is either a first approval or a new approval after the
                // previous marker and Custom Certificate issue have been revoked.
                // Manual completion is updated through Moodle's supported API for the target student.
                // No gradebook row or Assignment grade is written by this workflow.
                $completion->update_state($markerinfo, COMPLETION_COMPLETE, $userid, false);
                $confirmed = $completion->get_data($markerinfo, false, $userid);
                if ((int)$confirmed->completionstate !== COMPLETION_COMPLETE) {
                    throw new \coding_exception('Moodle did not confirm manual completion of the approval marker.');
                }

                $transaction->allow_commit();
            } catch (\Throwable $exception) {
                $transaction->rollback($exception);
                throw $exception;
            }

            return [
                'saved' => true,
                'alreadyapproved' => false,
                'decisionid' => (int)$decisionid,
            ];
        } finally {
            $lock->release();
        }
    }
}
