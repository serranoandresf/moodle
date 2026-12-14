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
        // The UDO release switch is scoped only to UDO language-course certificates.
        // Other CustomCert activities retain Moodle's normal manual-issue behaviour.
        $certificate = $this->db->get_record('customcert', ['id' => $certificateid], 'id,issueautomatically', MUST_EXIST);
        $cm = get_coursemodule_from_instance('customcert', $certificateid, 0, false, MUST_EXIST);
        if (preg_match('/\\AUDO-ENG-(?:A1|A2|B1|B2|C1|C2)-CERTIFICATE\\z/', (string)$cm->idnumber)
            && empty($certificate->issueautomatically)) {
            // Do not create a new issue through cron or a direct download request.
            // Existing issue rows remain available for verification/re-download.
            throw new \\moodle_exception('notavailable', 'error');
        }

        // Enforce activity availability for the learner, not the current actor.
        // This also prevents a site admin from bypassing the hidden approval gate
        // by using the direct "download my certificate" endpoint.
        $usermodinfo = get_fast_modinfo($cm->course, $userid);
        $usermod = $usermodinfo->get_cm($cm->id);
        if (!$usermod->uservisible || !$usermod->available) {
            throw new \moodle_exception('notavailable', 'error');
        }

        $issue = new stdClass();
NEW;

$oldcontext = <<<'OLD'
        $cm = get_coursemodule_from_instance('customcert', $certificateid, 0, false, MUST_EXIST);
        $context = context_module::instance($cm->id);
OLD;
$newcontext = '        $context = context_module::instance($cm->id);';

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

// Only write after both source files have passed their drift/idempotency checks.
if (file_put_contents($repositorypath, $repositorysource) === false) {
    throw new RuntimeException('Cannot write patched CustomCert certificate_repository.php');
}
if (file_put_contents($issuepath, $issuesource) === false) {
    throw new RuntimeException('Cannot write patched CustomCert certificate_issue_service.php');
}

echo "CustomCert automatic issuance and target-learner availability guards are installed.\n";
