<?php
/**
 * Patch the pinned Moodle 5.2 CustomCert implementation so:
 * 1. issueautomatically certificates enter the scheduler even when email is off;
 * 2. issueautomatically=0 blocks creation of new issues on all routes; and
 * 3. direct/manual issuance checks the target learner's availability conditions,
 *    including when the actor is a site administrator who bypasses require_login checks.
 *
 * Both patches fail closed if the pinned upstream source changes.
 */
declare(strict_types=1);

$repositorypath = '/var/www/moodle/public/mod/customcert/classes/service/certificate_repository.php';
$repositorysource = file_get_contents($repositorypath);
if ($repositorysource === false) {
    throw new RuntimeException('Cannot read the pinned CustomCert certificate_repository.php');
}

$oldwhere = <<<'OLD'
WHERE (c.emailstudents = :emailstudents OR c.emailteachers = :emailteachers OR $emailotherslengthsql >= 3)
OLD;
$newwhere = <<<'NEW'
WHERE (c.emailstudents = :emailstudents OR c.emailteachers = :emailteachers OR $emailotherslengthsql >= 3 OR c.issueautomatically = :issueautomatically)
NEW;
$oldparams = "\$params = ['emailstudents' => 1, 'emailteachers' => 1];";
$newparams = "\$params = ['emailstudents' => 1, 'emailteachers' => 1, 'issueautomatically' => 1];";

$oldrepositorycount = substr_count($repositorysource, $oldwhere);
$newrepositorycount = substr_count($repositorysource, $newwhere);
$oldparamcount = substr_count($repositorysource, $oldparams);
$newparamcount = substr_count($repositorysource, $newparams);

if ($oldrepositorycount === 1 && $oldparamcount === 1 && $newrepositorycount === 0 && $newparamcount === 0) {
    $repositorysource = str_replace($oldwhere, $newwhere, $repositorysource);
    $repositorysource = str_replace($oldparams, $newparams, $repositorysource);
} else if (!($oldrepositorycount === 0 && $oldparamcount === 0 && $newrepositorycount === 1 && $newparamcount === 1)) {
    throw new RuntimeException(
        'Pinned CustomCert repository query did not match the expected unpatched or patched form; refusing an unsafe edit.'
    );
}

$issuepath = '/var/www/moodle/public/mod/customcert/classes/service/certificate_issue_service.php';
$issuesource = file_get_contents($issuepath);
if ($issuesource === false) {
    throw new RuntimeException('Cannot read the pinned CustomCert certificate_issue_service.php');
}

$oldmethodstart = <<<'OLD'
public function issue_certificate(int $certificateid, int $userid): int {
        $issue = new stdClass();
OLD;
$newmethodstart = <<<'NEW'
public function issue_certificate(int $certificateid, int $userid): int {
        global $CFG;

        // The UDO release switch is scoped only to UDO language-course certificates.
        // Other CustomCert activities retain Moodle's normal manual-issue behaviour.
        $certificate = $this->db->get_record('customcert', ['id' => $certificateid], 'id,issueautomatically', MUST_EXIST);
        $cm = get_coursemodule_from_instance('customcert', $certificateid, 0, false, MUST_EXIST);
        $isudocertificate = preg_match('/\AUDO-ENG-(A1|A2|B1|B2|C1|C2)-CERT\z/', (string)$cm->idnumber, $matches) === 1;
        if ($isudocertificate && empty($certificate->issueautomatically)) {
            // Do not create a new issue through cron or a direct download request.
            // Existing issue rows remain available for verification/re-download.
            throw new \moodle_exception('notavailable', 'error');
        }

        // Enforce activity availability for the learner, not the current actor.
        // This also prevents a site admin from bypassing the learner's restrictions.
        $usermodinfo = get_fast_modinfo($cm->course, $userid);
        $usermod = $usermodinfo->get_cm($cm->id);
        if (!$usermod->uservisible || !$usermod->available) {
            throw new \moodle_exception('notavailable', 'error');
        }

        // An older CustomCert with issued rows may retain historical availability so
        // its holders can re-download old PDFs. Independently require the staff-only
        // academic approval to be complete for every new UDO issue.
        if ($isudocertificate) {
            require_once($CFG->libdir . '/completionlib.php');
            $approvalidnumber = 'UDO-ENG-' . $matches[1] . '-CERT-APPROVAL';
            $approvalcm = $this->db->get_record('course_modules', [
                'course' => (int)$cm->course,
                'idnumber' => $approvalidnumber,
            ], '*', IGNORE_MISSING);
            if (!$approvalcm || (int)$approvalcm->completion !== COMPLETION_TRACKING_AUTOMATIC) {
                throw new \moodle_exception('notavailable', 'error');
            }
            $completion = new \completion_info(\get_course((int)$cm->course));
            $approvaldata = $completion->get_data($approvalcm, false, $userid);
            if (!$approvaldata || (int)$approvaldata->completionstate !== COMPLETION_COMPLETE) {
                throw new \moodle_exception('notavailable', 'error');
            }

            // Defence in depth: a completion row alone is not proof of a valid
            // institutional sign-off. Require the canonical Assignment mark,
            // its Gradebook result, and a distinct reviewer with the approval capability.
            $approvalmodulename = $this->db->get_field('modules', 'name', [
                'id' => (int)$approvalcm->module,
            ]);
            if ($approvalmodulename !== 'assign') {
                throw new \moodle_exception('notavailable', 'error');
            }
            require_once($CFG->libdir . '/gradelib.php');
            $approvalassignment = $this->db->get_record('assign', [
                'id' => (int)$approvalcm->instance,
                'course' => (int)$cm->course,
            ], 'id,grade', IGNORE_MISSING);
            $approvalgradeitem = \grade_item::fetch([
                'itemtype' => 'mod',
                'itemmodule' => 'assign',
                'iteminstance' => (int)$approvalcm->instance,
                'itemnumber' => 0,
            ]);
            $assignmentgrades = $this->db->get_records('assign_grades', [
                'assignment' => (int)$approvalcm->instance,
                'userid' => $userid,
            ], 'id ASC');
            $assignmentgrade = count($assignmentgrades) === 1 ? reset($assignmentgrades) : false;
            $gradebookgrade = $approvalgradeitem ? \grade_grade::fetch([
                'itemid' => (int)$approvalgradeitem->id,
                'userid' => $userid,
            ]) : false;
            $approverid = $assignmentgrade ? (int)$assignmentgrade->grader : 0;
            $approvalevidencevalid = $approvalassignment
                && abs((float)$approvalassignment->grade - 100.0) < 0.001
                && $assignmentgrade
                && $assignmentgrade->grade !== null
                && abs((float)$assignmentgrade->grade - 100.0) < 0.001
                && $approverid > 0
                && $approverid !== $userid
                && $approvalgradeitem
                && abs((float)$approvalgradeitem->grademax - 100.0) < 0.001
                && abs((float)$approvalgradeitem->gradepass - 100.0) < 0.001
                && $gradebookgrade
                && $gradebookgrade->finalgrade !== null
                && abs((float)$gradebookgrade->finalgrade - 100.0) < 0.001
                && has_capability(
                    'local/udogradeguard:approve',
                    \context_module::instance((int)$approvalcm->id),
                    $approverid
                );
            if (!$approvalevidencevalid) {
                throw new \moodle_exception('notavailable', 'error');
            }
        }

        $issue = new stdClass();
NEW;

$oldcontext = <<<'OLD'
        $cm = get_coursemodule_from_instance('customcert', $certificateid, 0, false, MUST_EXIST);
        $context = context_module::instance($cm->id);
OLD;
$newcontext = '        $context = context_module::instance($cm->id);';

// The scheduler should skip ineligible UDO learners without aborting the entire run.
$issuerpath = '/var/www/moodle/public/mod/customcert/classes/service/certificate_issuer_service.php';
$issuersource = file_get_contents($issuerpath);
if ($issuersource === false) {
    throw new RuntimeException('Cannot read the pinned CustomCert certificate_issuer_service.php');
}
$oldissuanceblock = <<<'OLD'
                $issue = $autoissue
                    ? $this->issue_if_needed((int)$customcert->id, (int)$filtereduser->id)
                    : $this->find_existing_issue((int)$customcert->id, (int)$filtereduser->id);
OLD;
$newissuanceblock = <<<'NEW'
                try {
                    $issue = $autoissue
                        ? $this->issue_if_needed((int)$customcert->id, (int)$filtereduser->id)
                        : $this->find_existing_issue((int)$customcert->id, (int)$filtereduser->id);
                } catch (\moodle_exception $exception) {
                    if ($exception->errorcode === 'notavailable') {
                        // A learner may not yet have completed UDO's independent staff sign-off.
                        continue;
                    }
                    throw $exception;
                }
NEW;
$oldissuancecount = substr_count($issuersource, $oldissuanceblock);
$newissuancecount = substr_count($issuersource, $newissuanceblock);
if ($oldissuancecount === 1 && $newissuancecount === 0) {
    $issuersource = str_replace($oldissuanceblock, $newissuanceblock, $issuersource);
} else if (!($oldissuancecount === 0 && $newissuancecount === 1)) {
    throw new RuntimeException(
        'Pinned CustomCert issuer loop did not match the expected unpatched or patched form; refusing an unsafe edit.'
    );
}

$oldmethodcount = substr_count($issuesource, $oldmethodstart);
$newmethodcount = substr_count($issuesource, $newmethodstart);
$oldcontextcount = substr_count($issuesource, $oldcontext);
$newcontextcount = substr_count($issuesource, $newcontext);

if ($oldmethodcount === 1 && $oldcontextcount === 1 && $newmethodcount === 0 && $newcontextcount === 1) {
    $issuesource = str_replace($oldmethodstart, $newmethodstart, $issuesource);
    $issuesource = str_replace($oldcontext, $newcontext, $issuesource);
} else if (!($oldmethodcount === 0 && $oldcontextcount === 0 && $newmethodcount === 1 && $newcontextcount === 1)) {
    throw new RuntimeException(
        'Pinned CustomCert issue service did not match the expected unpatched or patched form; refusing an unsafe edit.'
    );
}

// Only write after all upstream source files have passed drift/idempotency checks.
if (file_put_contents($repositorypath, $repositorysource) === false) {
    throw new RuntimeException('Cannot write patched CustomCert certificate_repository.php');
}
if (file_put_contents($issuepath, $issuesource) === false) {
    throw new RuntimeException('Cannot write patched CustomCert certificate_issue_service.php');
}
if (file_put_contents($issuerpath, $issuersource) === false) {
    throw new RuntimeException('Cannot write patched CustomCert certificate_issuer_service.php');
}

echo "CustomCert automatic issuance, learner approval, and target-learner availability guards are installed.\n";
