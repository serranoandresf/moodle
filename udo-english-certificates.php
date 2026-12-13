<?php
// Issue a verifiable UDO certificate of course completion only after every required
// course activity has been completed. This is not an external CEFR/IELTS/TOEFL award.

function umi_english_certificate_required_activity_ids(string $level): array {
    $prefix = 'UDO-ENG-' . $level . '-';
    $required = [];

    for ($unit = 1; $unit <= 6; $unit++) {
        $unitid = sprintf('%02d', $unit);
        // Opening each lesson page is a required course-completion activity.
        $required[] = $prefix . 'U' . $unitid;
        $required[] = $prefix . 'Q-U' . $unitid;
        $required[] = $prefix . 'U' . $unitid . '-WRITING';
    }

    // A1 includes a separate formative revision quiz before its four-skills capstone.
    if ($level === 'A1') {
        $required[] = $prefix . 'Q-FINAL';
    }

    $required[] = $prefix . 'Q-ACHIEVEMENT';
    $required[] = $prefix . 'FINAL-WRITING';
    $required[] = $prefix . 'FINAL-SPEAKING';

    return $required;
}

/**
 * Add a persistent Custom Certificate element when it does not already exist.
 *
 * Existing certificate layout edits are preserved on subsequent deployments.
 */
function umi_english_certificate_ensure_element(
    int $pageid,
    string $name,
    string $type,
    array $data,
    int $x,
    int $y,
    int $refpoint,
    string $alignment,
    \mod_customcert\service\element_factory $factory,
    \mod_customcert\service\element_repository $repository
): bool {
    global $DB;

    if ($DB->record_exists('customcert_elements', ['pageid' => $pageid, 'name' => $name])) {
        return false;
    }

    $record = (object)[
        'id' => 0,
        'pageid' => $pageid,
        'element' => $type,
        'name' => $name,
        'data' => json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        'posx' => $x,
        'posy' => $y,
        'refpoint' => $refpoint,
        'alignment' => $alignment,
    ];
    $element = $factory->create($type, $record);
    $layout = new \mod_customcert\service\element_layout($x, $y, $refpoint, $alignment);
    $repository->create($element, $layout);

    return true;
}

/**
 * Add the learner-facing certificate notice without replacing course-authored content.
 */
function umi_english_certificate_refresh_course_copy(
    stdClass $course,
    string $courseidnumber,
    string $leveltitle
): void {
    global $DB;

    $marker = '<!-- UMI_COMPLETION_CERTIFICATE_V1 -->';
    $notice = $marker
        . '<section class="umi-completion-certificate">'
        . '<h3>Certificado de finalización</h3>'
        . '<p>Al completar las actividades obligatorias, las evaluaciones con revisión docente y la aprobación académica final, '
        . 'Moodle emitirá un certificado interno de finalización de este curso. '
        . 'El documento tendrá un código único y un código QR de verificación pública.</p>'
        . '<p>Este certificado acredita exclusivamente la finalización interna de este curso en el campus. '
        . 'No constituye por sí solo una acreditación externa ni una certificación oficial MCER/CEFR, IELTS o TOEFL.</p>'
        . '</section>';

    $replacements = [
        'La participación no supone una acreditación ni la expedición de un certificado.' =>
            'Al cumplir las condiciones de finalización del curso, Moodle emitirá un certificado interno verificable. No es una acreditación externa ni una certificación oficial MCER, IELTS o TOEFL.',
        'Este curso piloto no concede por sí mismo un certificado, título ni acreditación.' =>
            'Al completar todos los requisitos del curso, Moodle emitirá un certificado interno de finalización verificable. No equivale a un título ni a una acreditación externa.',
        'Esta página no asigna nota final ni emite certificados.' =>
            'El certificado interno de finalización se emite cuando Moodle confirma el cumplimiento de todas las condiciones del curso.',
        'No se emiten certificados ni se declara acreditación MCER, IELTS o TOEFL.' =>
            'El campus emite un certificado interno de finalización al cumplirse todos los requisitos; no acredita oficialmente un nivel MCER, IELTS o TOEFL.',
        'no se emiten certificados ni acredita oficialmente nivel MCER, IELTS o TOEFL.' =>
            'emite un certificado interno de finalización al cumplirse los requisitos; no acredita oficialmente nivel MCER, IELTS o TOEFL.',
        'no emite certificados ni acredita oficialmente nivel MCER, IELTS o TOEFL.' =>
            'emite un certificado interno de finalización al cumplirse los requisitos; no acredita oficialmente nivel MCER, IELTS o TOEFL.',
        'no emite certificados ni garantiza puntuaciones IELTS/TOEFL.' =>
            'emite un certificado interno de finalización del curso; no garantiza puntuaciones IELTS/TOEFL.',
        'No se emiten certificados ni se garantizan puntuaciones IELTS/TOEFL.' =>
            'Se emite un certificado interno de finalización del curso; no garantiza puntuaciones IELTS/TOEFL.',
        'No se expiden certificados ni se garantizan resultados IELTS/TOEFL.' =>
            'Se emite un certificado interno de finalización del curso; no garantiza resultados IELTS/TOEFL.',
        'No constituye una certificación MCER, IELTS ni TOEFL y no emite certificados.' =>
            'El campus emite un certificado interno de finalización al cumplirse los requisitos. No constituye una certificación MCER, IELTS ni TOEFL.',
        'no se emite certificado oficial ni se garantiza puntuación de un examen externo.' =>
            'se emite un certificado interno de finalización; no acredita una puntuación ni un resultado de un examen externo.',
    ];

    $course->summary = (string)$course->summary;
    foreach ($replacements as $old => $new) {
        $course->summary = str_ireplace($old, $new, $course->summary);
    }
    if (!str_contains($course->summary, $marker)) {
        $course->summary .= "\n\n" . $notice;
        $course->timemodified = time();
        $DB->update_record('course', $course);
    } else {
        // Keep the notice current if the source wording changes in a later version.
        $course->summary = preg_replace(
            '/<!-- UMI_COMPLETION_CERTIFICATE_V1 -->.*?<\/section>/s',
            $notice,
            $course->summary
        );
        $course->timemodified = time();
        $DB->update_record('course', $course);
    }

    $guidecm = $DB->get_record('course_modules', [
        'course' => $course->id,
        'idnumber' => $courseidnumber . '-GUIDE',
    ], 'id,instance', IGNORE_MISSING);
    if ($guidecm) {
        $page = $DB->get_record('page', ['id' => $guidecm->instance], '*', IGNORE_MISSING);
        if ($page) {
            $changed = false;
            foreach (['intro', 'content'] as $field) {
                $original = (string)$page->{$field};
                $updated = $original;
                foreach ($replacements as $old => $new) {
                    $updated = str_ireplace($old, $new, $updated);
                }
                if (!str_contains($updated, $marker)) {
                    $updated .= "\n\n" . $notice;
                } else {
                    $updated = preg_replace(
                        '/<!-- UMI_COMPLETION_CERTIFICATE_V1 -->.*?<\/section>/s',
                        $notice,
                        $updated
                    );
                }
                if ($updated !== $original) {
                    $page->{$field} = $updated;
                    $changed = true;
                }
            }
            if ($changed) {
                $DB->update_record('page', $page);
            }
        }
    }

    rebuild_course_cache($course->id, true);
}

/**
 * Ensure an A4 certificate template with student, level, issue date, unique code and QR.
 */
/**
 * Create the academic approval gate.
 *
 * Unit Writing submissions are evidence receipts and the final skill activities
 * require a teacher grade, but no institution-approved aggregate PASS threshold
 * exists in the curriculum package. Therefore certificate issuance additionally
 * requires an authorised academic reviewer to mark this hidden gate 100/100.
 * This grade is a one-bit approval flag, not a student score or course weighting.
 */
function umi_english_certificate_ensure_academic_approval(
    stdClass $course,
    string $level,
    array $requiredcmids
): int {
    global $CFG, $DB, $USER;

    require_once($CFG->dirroot . '/course/lib.php');
    require_once($CFG->dirroot . '/course/modlib.php');
    require_once($CFG->dirroot . '/lib/gradelib.php');
    require_once($CFG->dirroot . '/completion/criteria/completion_criteria_activity.php');
    require_once($CFG->dirroot . '/completion/completion_aggregation.php');

    $idnumber = 'UDO-ENG-' . $level . '-CERT-APPROVAL';
    $name = 'Aprobación académica final — Inglés ' . $level;
    $availability = [
        'op' => '&',
        'c' => array_map(static fn(int $cmid): array => [
            'type' => 'completion',
            'cm' => $cmid,
            'e' => 1,
        ], $requiredcmids),
        'showc' => array_fill(0, count($requiredcmids), true),
    ];
    $availabilityjson = json_encode($availability);
    if (!$availabilityjson) {
        throw new coding_exception('Could not encode academic approval availability for ' . $idnumber);
    }

    $module = $DB->get_record('modules', ['name' => 'assign'], 'id', MUST_EXIST);
    $cm = $DB->get_record('course_modules', [
        'course' => $course->id,
        'idnumber' => $idnumber,
    ], '*', IGNORE_MISSING);

    if (!$cm) {
        course_create_sections_if_missing($course->id, [7]);
        $intro = '<h3>Control interno del equipo académico</h3>'
            . '<p>Esta actividad no requiere una entrega del estudiante. Se habilita cuando el estudiante ha abierto las seis lecciones del nivel y ha completado los cuestionarios y las tareas obligatorias de Writing y Speaking.</p>'
            . '<p>La coordinación académica debe revisar las evidencias y las calificaciones finales conforme a la política institucional vigente. Solo una persona autorizada y distinta del estudiante puede registrar <strong>100/100 — APROBADO</strong> cuando autorice la finalización del nivel. El estudiante, incluido un administrador que esté cursando el piloto, no puede aprobar su propia actividad. El plugin local UDO valida que quien califica tenga el permiso académico específico y sea una cuenta distinta del estudiante. Los intentos de autoaprobación o de usuarios sin autorización se anulan, se eliminan del libro de calificaciones y dejan esta actividad incompleta. La coordinación debe asignar cuentas independientes de estudiante y revisor. Una nota inferior o la ausencia de calificación mantiene bloqueada la emisión.</p>'
            . '<p>El valor 100/100 es una marca administrativa de autorización, no una ponderación académica ni una nota global del estudiante.</p>';

        $moduleinfo = (object)[
            'modulename' => 'assign',
            'module' => (int)$module->id,
            'course' => (int)$course->id,
            'section' => 7,
            'name' => $name,
            'intro' => $intro,
            'introformat' => FORMAT_HTML,
            'alwaysshowdescription' => 1,
            'submissiondrafts' => 0,
            'requiresubmissionstatement' => 0,
            'nosubmissions' => 1,
            'sendnotifications' => 0,
            'sendlatenotifications' => 0,
            'sendstudentnotifications' => 0,
            'allowsubmissionsfromdate' => 0,
            'duedate' => 0,
            'cutoffdate' => 0,
            'gradingduedate' => 0,
            'teamsubmission' => 0,
            'requireallteammemberssubmit' => 0,
            'preventsubmissionnotingroup' => 0,
            'blindmarking' => 0,
            'markingworkflow' => 0,
            'markingallocation' => 0,
            'attemptreopenmethod' => 'manual',
            'maxattempts' => -1,
            'grade' => 100,
            'assignsubmission_onlinetext_enabled' => 0,
            'assignsubmission_onlinetext_wordlimit' => 0,
            'assignsubmission_file_enabled' => 0,
            'assignsubmission_file_maxfiles' => 0,
            'assignsubmission_file_maxsizebytes' => 0,
            'assignsubmission_file_filetypes' => '',
            'assignfeedback_comments_enabled' => 1,
            'assignfeedback_file_enabled' => 0,
            'assignfeedback_editpdf_enabled' => 0,
            'visible' => 0,
            'visibleoncoursepage' => 1,
            'cmidnumber' => $idnumber,
            'groupmode' => 0,
            'groupingid' => 0,
            'showdescription' => 1,
            'completion' => COMPLETION_TRACKING_AUTOMATIC,
            'completionview' => 0,
            'completionusegrade' => 1,
            'completiongradeitemnumber' => 0,
            'completionpassgrade' => 1,
            'completionsubmit' => 0,
            'completionexpected' => 0,
            'completionunlocked' => 1,
            'availability' => $availabilityjson,
        ];

        $previoususer = $USER;
        $USER = get_admin();
        try {
            $created = add_moduleinfo($moduleinfo, $course);
        } finally {
            $USER = $previoususer;
        }
        $cm = $DB->get_record('course_modules', [
            'course' => $course->id,
            'idnumber' => $idnumber,
        ], '*', MUST_EXIST);
    }

    $assignment = $DB->get_record('assign', ['id' => $cm->instance], '*', MUST_EXIST);
    $assignmentchanges = false;
    foreach ([
        'name' => $name,
        'grade' => 100,
        'nosubmissions' => 1,
        'completionsubmit' => 0,
        'introformat' => FORMAT_HTML,
    ] as $field => $value) {
        if ((string)$assignment->{$field} !== (string)$value) {
            $assignment->{$field} = $value;
            $assignmentchanges = true;
        }
    }
    $intro = '<h3>Control interno del equipo académico</h3>'
        . '<p>Esta actividad no requiere una entrega del estudiante. Se habilita cuando el estudiante ha abierto las seis lecciones del nivel y ha completado los cuestionarios y las tareas obligatorias de Writing y Speaking.</p>'
        . '<p>La coordinación académica debe revisar las evidencias y las calificaciones finales conforme a la política institucional vigente. Solo una persona autorizada y distinta del estudiante puede registrar <strong>100/100 — APROBADO</strong> cuando autorice la finalización del nivel. El estudiante, incluido un administrador que esté cursando el piloto, no puede aprobar su propia actividad. El plugin local UDO valida que quien califica tenga el permiso académico específico y sea una cuenta distinta del estudiante. Los intentos de autoaprobación o de usuarios sin autorización se anulan, se eliminan del libro de calificaciones y dejan esta actividad incompleta. La coordinación debe asignar cuentas independientes de estudiante y revisor. Una nota inferior o la ausencia de calificación mantiene bloqueada la emisión.</p>'
        . '<p>El valor 100/100 es una marca administrativa de autorización, no una ponderación académica ni una nota global del estudiante.</p>';
    if ((string)$assignment->intro !== $intro) {
        $assignment->intro = $intro;
        $assignmentchanges = true;
    }
    if ($assignmentchanges) {
        $assignment->timemodified = time();
        $DB->update_record('assign', $assignment);
    }

    foreach ([
        'availability' => $availabilityjson,
        'visible' => 0,
        'visibleoncoursepage' => 1,
        'completion' => COMPLETION_TRACKING_AUTOMATIC,
        'completiongradeitemnumber' => 0,
        'completionpassgrade' => 1,
    ] as $field => $value) {
        $DB->set_field('course_modules', $field, $value, ['id' => $cm->id]);
    }

    $gradeitem = \grade_item::fetch([
        'itemtype' => 'mod',
        'itemmodule' => 'assign',
        'iteminstance' => $assignment->id,
        'itemnumber' => 0,
    ]);
    if (!$gradeitem) {
        throw new coding_exception('Could not find academic approval grade item for ' . $idnumber);
    }
    // This is an internal approval flag, not part of the student's course score.
    // Hide it from learner grade reports and set its aggregation weight to zero.
    $gradeitem->grademax = 100;
    $gradeitem->gradepass = 100;
    $gradeitem->aggregationcoef = 0.0;
    $gradeitem->aggregationcoef2 = 0.0;
    $gradeitem->weightoverride = 1;
    $gradeitem->hidden = 1;
    $gradeitem->update();

    $approvalcmcheck = $DB->get_record('course_modules', ['id' => $cm->id], '*', MUST_EXIST);
    if ((float)$gradeitem->gradepass !== 100.0
        || (float)$gradeitem->aggregationcoef !== 0.0
        || (float)$gradeitem->aggregationcoef2 !== 0.0
        || (int)$gradeitem->weightoverride !== 1
        || (int)$gradeitem->hidden === 0
        || (int)$approvalcmcheck->visible !== 0
        || (int)$approvalcmcheck->visibleoncoursepage !== 1) {
        throw new coding_exception('Academic sign-off must be pass-marked at 100, hidden from learners and excluded from grade aggregation: ' . $idnumber);
    }

    $criterion = \completion_criteria_activity::fetch([
        'course' => $course->id,
        'moduleinstance' => (int)$cm->id,
    ]);
    if (!$criterion) {
        $criterion = new \completion_criteria_activity();
        $criterion->course = (int)$course->id;
        $criterion->module = 'assign';
        $criterion->moduleinstance = (int)$cm->id;
        $criterion->insert();
    }

    // The course as a whole requires every activity criterion, including this sign-off.
    $overall = new \completion_aggregation(['course' => $course->id, 'criteriatype' => null]);
    $overall->setMethod(COMPLETION_AGGREGATION_ALL);
    $overall->save();
    $activity = new \completion_aggregation([
        'course' => $course->id,
        'criteriatype' => COMPLETION_CRITERIA_TYPE_ACTIVITY,
    ]);
    $activity->setMethod(COMPLETION_AGGREGATION_ALL);
    $activity->save();

    return (int)$cm->id;
}

/**
 * Add a persistent Custom Certificate element when it does not already exist.
 */
function umi_english_certificate_ensure_template(
    stdClass $customcert,
    string $leveltitle
): int {
    global $DB;

    $template = $DB->get_record('customcert_templates', ['id' => $customcert->templateid], '*', MUST_EXIST);
    $templateobject = \mod_customcert\template::from_record($template);
    $pageservice = \mod_customcert\service\template_service::create();
    $pagerepository = new \mod_customcert\service\page_repository();
    $pages = $pagerepository->list_by_template($templateobject->get_id());

    if (!$pages) {
        $pageservice->add_page($templateobject, false);
        $pages = $pagerepository->list_by_template($templateobject->get_id());
    }
    if (!$pages) {
        throw new coding_exception('UDO certificate template has no PDF page: ' . $customcert->id);
    }

    $page = reset($pages);

    // Rename legacy PDF element labels and migrate saved issuer text in place.
    $legacyElementNames = [
        'UMI issuer' => 'UDO issuer',
        'UMI certificate title' => 'UDO certificate title',
        'UMI recipient introduction' => 'UDO recipient introduction',
        'UMI learner name' => 'UDO learner name',
        'UMI completion statement' => 'UDO completion statement',
        'UMI course level' => 'UDO course level',
        'UMI certificate scope' => 'UDO certificate scope',
        'UMI issue date' => 'UDO issue date',
        'UMI verification label' => 'UDO verification label',
        'UMI verification code' => 'UDO verification code',
        'UMI public verification QR' => 'UDO public verification QR',
        'UMI verification instructions' => 'UDO verification instructions',
    ];
    foreach ($DB->get_records('customcert_elements', ['pageid' => $page->id]) as $element) {
        $newName = $legacyElementNames[(string)$element->name] ?? (string)$element->name;
        $newData = str_replace(
            ['UNIVERSIDAD MASÓNICA VIRTUAL', 'Universidad Masónica Virtual'],
            ['UNIVERSIDAD DEL ORIENTE', 'Universidad del Oriente'],
            (string)$element->data
        );
        // These two fields state the legal scope of the issued document. Unlike
        // layout/branding elements, they must be refreshed even on existing templates.
        $requirescopeupdate = in_array($newName, [
            'UDO recipient introduction',
            'UDO certificate scope',
        ], true);
        $elementdata = json_decode($newData, true);
        if ($requirescopeupdate && !is_array($elementdata)) {
            throw new coding_exception('Existing certificate legal-scope element contains invalid JSON: ' . $newName);
        }
        if (is_array($elementdata)) {
            if ($newName === 'UDO recipient introduction') {
                $elementdata['text'] = 'El campus virtual deja constancia de que';
            } else if ($newName === 'UDO certificate scope') {
                $elementdata['text'] = 'Este documento acredita exclusivamente la finalización interna de este curso en el campus. No confiere un título ni un certificado ETDH de conocimientos académicos o de aptitud ocupacional, y no acredita oficialmente un nivel MCER/CEFR ni equivale a IELTS o TOEFL.';
            }
            $encodedData = json_encode($elementdata, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            if ($encodedData === false) {
                throw new coding_exception('Could not encode mandatory certificate legal-scope element: ' . $newName);
            }
            $newData = $encodedData;
        }
        if ($newName !== (string)$element->name || $newData !== (string)$element->data) {
            $element->name = $newName;
            $element->data = $newData;
            $DB->update_record('customcert_elements', $element);
        }
    }

    $factory = \mod_customcert\service\element_factory::build_with_defaults();
    $repository = new \mod_customcert\service\element_repository($factory);
    $center = \mod_customcert\element_helper::CUSTOMCERT_REF_POINT_TOPCENTER;
    $left = \mod_customcert\element_helper::CUSTOMCERT_REF_POINT_TOPLEFT;
    $created = 0;

    $created += (int)umi_english_certificate_ensure_element(
        (int)$page->id, 'UDO issuer', 'text',
        ['text' => 'UNIVERSIDAD DEL ORIENTE', 'font' => 'freesans', 'fontsize' => 13, 'colour' => '#22354A', 'width' => 176],
        105, 22, $center, 'C', $factory, $repository
    );
    $created += (int)umi_english_certificate_ensure_element(
        (int)$page->id, 'UDO certificate title', 'text',
        ['text' => 'CERTIFICADO DE FINALIZACIÓN', 'font' => 'freesans', 'fontsize' => 19, 'colour' => '#22354A', 'width' => 180],
        105, 43, $center, 'C', $factory, $repository
    );
    $created += (int)umi_english_certificate_ensure_element(
        (int)$page->id, 'UDO recipient introduction', 'text',
        ['text' => 'El campus virtual deja constancia de que', 'font' => 'freesans', 'fontsize' => 12, 'colour' => '#333333', 'width' => 176],
        105, 70, $center, 'C', $factory, $repository
    );
    $created += (int)umi_english_certificate_ensure_element(
        (int)$page->id, 'UDO learner name', 'studentname',
        ['font' => 'freesans', 'fontsize' => 25, 'colour' => '#17283B', 'width' => 176],
        105, 91, $center, 'C', $factory, $repository
    );
    $created += (int)umi_english_certificate_ensure_element(
        (int)$page->id, 'UDO completion statement', 'text',
        ['text' => 'ha completado las actividades y evaluaciones obligatorias del curso', 'font' => 'freesans', 'fontsize' => 12, 'colour' => '#333333', 'width' => 178],
        105, 116, $center, 'C', $factory, $repository
    );
    $created += (int)umi_english_certificate_ensure_element(
        (int)$page->id, 'UDO course level', 'text',
        ['text' => $leveltitle, 'font' => 'freesans', 'fontsize' => 17, 'colour' => '#22354A', 'width' => 178],
        105, 136, $center, 'C', $factory, $repository
    );
    $created += (int)umi_english_certificate_ensure_element(
        (int)$page->id, 'UDO certificate scope', 'text',
        ['text' => 'Este documento acredita exclusivamente la finalización interna de este curso en el campus. No confiere un título ni un certificado ETDH de conocimientos académicos o de aptitud ocupacional, y no acredita oficialmente un nivel MCER/CEFR ni equivale a IELTS o TOEFL.', 'font' => 'freesans', 'fontsize' => 9, 'colour' => '#444444', 'width' => 174],
        105, 164, $center, 'C', $factory, $repository
    );
    $created += (int)umi_english_certificate_ensure_element(
        (int)$page->id, 'UDO issue date', 'date',
        ['dateitem' => '-1', 'dateformat' => '3', 'font' => 'freesans', 'fontsize' => 10, 'colour' => '#333333', 'width' => 90],
        36, 206, $left, 'L', $factory, $repository
    );
    $created += (int)umi_english_certificate_ensure_element(
        (int)$page->id, 'UDO verification label', 'text',
        ['text' => 'Código único de verificación', 'font' => 'freesans', 'fontsize' => 9, 'colour' => '#333333', 'width' => 95],
        36, 237, $left, 'L', $factory, $repository
    );
    $created += (int)umi_english_certificate_ensure_element(
        (int)$page->id, 'UDO verification code', 'code',
        ['font' => 'freesans', 'fontsize' => 12, 'colour' => '#17283B', 'width' => 100],
        36, 250, $left, 'L', $factory, $repository
    );
    $created += (int)umi_english_certificate_ensure_element(
        (int)$page->id, 'UDO public verification QR', 'qrcode',
        ['width' => 28, 'height' => 28],
        160, 229, $left, 'L', $factory, $repository
    );
    $created += (int)umi_english_certificate_ensure_element(
        (int)$page->id, 'UDO verification instructions', 'text',
        ['text' => 'Verificación pública mediante el código o el código QR.', 'font' => 'freesans', 'fontsize' => 8, 'colour' => '#444444', 'width' => 176],
        105, 278, $center, 'C', $factory, $repository
    );

    return $created;
}

/**
 * Create or update the gated certificate activity for each approved course build.
 */
function umi_english_build_completion_certificates(): void {
    global $CFG, $DB, $USER;

    require_once($CFG->dirroot . '/course/lib.php');
    require_once($CFG->dirroot . '/course/modlib.php');
    require_once($CFG->dirroot . '/completion/criteria/completion_criteria_activity.php');

    if (!class_exists('\mod_customcert\template') || !$DB->record_exists('modules', ['name' => 'customcert'])) {
        throw new coding_exception('The Moodle Custom Certificate plugin is not installed; certificate activities remain disabled.');
    }

    $courses = [
        ['level' => 'A1', 'idnumber' => 'UDO-ENG-A1', 'title' => 'Programa de Inglés — Nivel A1 inicial', 'activity' => 'Certificado de finalización — Inglés A1'],
        ['level' => 'A2', 'idnumber' => 'UDO-ENG-A2', 'title' => 'Programa de Inglés — Nivel A2 elemental', 'activity' => 'Certificado de finalización — Inglés A2'],
        ['level' => 'B1', 'idnumber' => 'UDO-ENG-B1', 'title' => 'Programa de Inglés — Nivel B1 intermedio', 'activity' => 'Certificado de finalización — Inglés B1'],
        ['level' => 'B2', 'idnumber' => 'UDO-ENG-B2', 'title' => 'Programa de Inglés — Nivel B2 intermedio alto', 'activity' => 'Certificado de finalización — Inglés B2'],
        ['level' => 'C1', 'idnumber' => 'UDO-ENG-C1', 'title' => 'Programa de Inglés — Nivel C1 avanzado', 'activity' => 'Certificado de finalización — Inglés C1'],
        ['level' => 'C2', 'idnumber' => 'UDO-ENG-C2', 'title' => 'Programa de Inglés — Nivel C2 dominio', 'activity' => 'Certificado de finalización — Inglés C2'],
    ];

    $module = $DB->get_record('modules', ['name' => 'customcert'], 'id', MUST_EXIST);
    $previoususer = $USER;
    $USER = get_admin();

    try {
        foreach ($courses as $spec) {
            $course = $DB->get_record('course', ['idnumber' => $spec['idnumber']], '*', IGNORE_MISSING);
            if (!$course) {
                mtrace('udo: certificate skipped; course missing=' . $spec['idnumber']);
                continue;
            }
            if ((int)$course->enablecompletion !== 1) {
                throw new coding_exception('Course completion tracking is disabled: ' . $spec['idnumber']);
            }

            $requiredids = umi_english_certificate_required_activity_ids($spec['level']);
            $requiredcmids = [];
            foreach ($requiredids as $idnumber) {
                $cm = $DB->get_record('course_modules', [
                    'course' => $course->id,
                    'idnumber' => $idnumber,
                ], '*', IGNORE_MISSING);
                if (!$cm) {
                    throw new coding_exception('Certificate prerequisite activity is missing: ' . $idnumber);
                }

                $modulename = $DB->get_field('modules', 'name', ['id' => $cm->module], IGNORE_MISSING);
                $islessonpage = (bool)preg_match('/^UDO-ENG-[A-Z][0-9]?\-U[0-9]{2}$/', $idnumber);
                if ($islessonpage) {
                    if ($modulename !== 'page') {
                        throw new coding_exception('Expected a Moodle lesson page for certificate prerequisite: ' . $idnumber);
                    }
                    // Require the student to open each of the six actual lesson pages.
                    $DB->set_field('course_modules', 'completion', COMPLETION_TRACKING_AUTOMATIC, ['id' => $cm->id]);
                    $DB->set_field('course_modules', 'completionview', 1, ['id' => $cm->id]);
                    $cm = $DB->get_record('course_modules', ['id' => $cm->id], '*', MUST_EXIST);
                }

                if ((int)$cm->completion !== COMPLETION_TRACKING_AUTOMATIC
                    || ($islessonpage && (int)$cm->completionview !== 1)) {
                    throw new coding_exception('Certificate prerequisite does not track the required completion event: ' . $idnumber);
                }
                $criterion = \completion_criteria_activity::fetch([
                    'course' => $course->id,
                    'moduleinstance' => (int)$cm->id,
                ]);
                if (!$criterion && $islessonpage) {
                    // Lesson pages were previously excluded from course completion.
                    // Add their view criterion now so the certificate gate is enforceable.
                    $criterion = new \completion_criteria_activity();
                    $criterion->course = (int)$course->id;
                    $criterion->module = 'page';
                    $criterion->moduleinstance = (int)$cm->id;
                    $criterion->insert();
                }
                if (!$criterion) {
                    throw new coding_exception('Certificate prerequisite is not part of course completion: ' . $idnumber);
                }
                $requiredcmids[] = (int)$cm->id;
            }

            // Require an explicit academic sign-off after all learner-facing evidence
            // and all final teacher grading have been completed.
            $approvalcmid = umi_english_certificate_ensure_academic_approval(
                $course,
                $spec['level'],
                $requiredcmids
            );
            $requiredcmids[] = $approvalcmid;

            $showconditions = array_fill(0, count($requiredcmids), true);
            // Keep the internal academic sign-off as a real gating condition, but
            // do not disclose the hidden staff-only activity in learner availability text.
            $showconditions[count($showconditions) - 1] = false;
            $availability = [
                'op' => '&',
                'c' => array_map(static fn(int $cmid): array => [
                    'type' => 'completion',
                    'cm' => $cmid,
                    'e' => 1,
                ], $requiredcmids),
                'showc' => $showconditions,
            ];
            $availabilityjson = json_encode($availability);
            $availabilitycheck = json_decode((string)$availabilityjson, true);
            if (!$availabilitycheck
                || count($availabilitycheck['c'] ?? []) !== count($requiredcmids)
                || count($availabilitycheck['showc'] ?? []) !== count($requiredcmids)
                || end($availabilitycheck['showc']) !== false) {
                throw new coding_exception(
                    'Certificate must enforce every prerequisite while hiding the staff-only approval condition: ' . $spec['level']
                );
            }

            $activityidnumber = 'UDO-ENG-' . $spec['level'] . '-CERT';
            $legacyactivityidnumber = 'UMI-ENG-' . $spec['level'] . '-CERT';
            $cm = $DB->get_record('course_modules', [
                'course' => $course->id,
                'idnumber' => $activityidnumber,
            ], '*', IGNORE_MISSING);
            if (!$cm) {
                $cm = $DB->get_record('course_modules', [
                    'course' => $course->id,
                    'idnumber' => $legacyactivityidnumber,
                ], '*', IGNORE_MISSING);
                if ($cm) {
                    $DB->set_field('course_modules', 'idnumber', $activityidnumber, ['id' => $cm->id]);
                    $cm->idnumber = $activityidnumber;
                }
            }

            $certificateintro = '<p>Este certificado se habilita cuando Moodle confirma la finalización de todas las actividades obligatorias de este nivel, la revisión docente de Writing y Speaking y la aprobación académica final registrada por la coordinación.</p>'
                . '<p>El PDF incluye nombre del estudiante, nivel cursado, fecha de emisión, código único y QR de verificación pública. Acredita exclusivamente la finalización interna de este curso en el campus. No confiere un título ni un certificado ETDH de conocimientos académicos o de aptitud ocupacional, y no acredita oficialmente un nivel MCER/CEFR ni equivale a IELTS o TOEFL.</p>';

            if (!$cm) {
                course_create_sections_if_missing($course->id, [7]);
                $moduleinfo = (object)[
                    'modulename' => 'customcert',
                    'module' => (int)$module->id,
                    'course' => (int)$course->id,
                    'section' => 7,
                    'name' => $spec['activity'],
                    'intro' => $certificateintro,
                    'introformat' => FORMAT_HTML,
                    'visible' => 1,
                    'cmidnumber' => $activityidnumber,
                    'availability' => $availabilityjson,
                    'completion' => COMPLETION_TRACKING_NONE,
                    'deliveryoption' => 'D',
                    'usecustomfilename' => 0,
                    'customfilenamepattern' => '',
                    'emailstudents' => 0,
                    'notifystudents' => 0,
                    'emailteachers' => 0,
                    'emailothers' => '',
                    'issueautomatically' => 1,
                    'verifyany' => 1,
                    'requiredtime' => 0,
                    'protection_print' => 0,
                    'protection_modify' => 0,
                    'protection_copy' => 0,
                    'language' => 'es',
                ];
                add_moduleinfo($moduleinfo, $course);
                $cm = $DB->get_record('course_modules', [
                    'course' => $course->id,
                    'idnumber' => $activityidnumber,
                ], '*', MUST_EXIST);
            } else {
                $DB->set_field('course_modules', 'availability', $availabilityjson, ['id' => $cm->id]);
                $DB->set_field('course_modules', 'visible', 1, ['id' => $cm->id]);
                $DB->set_field('course_modules', 'completion', COMPLETION_TRACKING_NONE, ['id' => $cm->id]);
            }

            $customcert = $DB->get_record('customcert', ['id' => $cm->instance], '*', MUST_EXIST);
            if ((string)$customcert->intro !== $certificateintro) {
                $customcert->intro = $certificateintro;
                $customcert->introformat = FORMAT_HTML;
            }
            $customcert->deliveryoption = 'D';
            $customcert->usecustomfilename = 0;
            $customcert->emailstudents = 0;
            $customcert->notifystudents = 0;
            $customcert->emailteachers = 0;
            $customcert->emailothers = '';
            $customcert->issueautomatically = 1;
            $customcert->verifyany = 1;
            $customcert->requiredtime = 0;
            $customcert->protection = '';
            $customcert->language = 'es';
            $customcert->timemodified = time();
            $DB->update_record('customcert', $customcert);

            $elementscreated = umi_english_certificate_ensure_template($customcert, $spec['title']);
            rebuild_course_cache($course->id, true);
            mtrace('udo: certificate activity ensured; level=' . $spec['level']
                . '; prerequisite activities=' . count($requiredcmids)
                . '; template elements created=' . $elementscreated
                . '; academic sign-off CMID=' . $approvalcmid
                . '; sign-off pass mark=100/100 (authorised reviewer only)'
                . '; automatic issuance=enabled; public verification=enabled; email=disabled.');
            umi_english_certificate_refresh_course_copy($course, $spec['idnumber'], $spec['title']);
        }
    } finally {
        $USER = $previoususer;
    }
}
