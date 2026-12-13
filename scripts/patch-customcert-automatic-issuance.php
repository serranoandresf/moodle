<?php
/**
 * Patch the pinned Moodle 5.2 CustomCert repository query so issueautomatically
 * certificates are included in scheduled issuance even when all email options
 * are disabled. The patch fails closed if the pinned upstream source changes.
 */
declare(strict_types=1);

$path = '/var/www/moodle/public/mod/customcert/classes/service/certificate_repository.php';
$source = file_get_contents($path);
if ($source === false) {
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

$oldcount = substr_count($source, $oldwhere);
$newcount = substr_count($source, $newwhere);
$oldparamcount = substr_count($source, $oldparams);
$newparamcount = substr_count($source, $newparams);

if ($oldcount === 1 && $oldparamcount === 1 && $newcount === 0 && $newparamcount === 0) {
    $source = str_replace($oldwhere, $newwhere, $source);
    $source = str_replace($oldparams, $newparams, $source);
    if (file_put_contents($path, $source) === false) {
        throw new RuntimeException('Cannot write patched CustomCert certificate_repository.php');
    }
    echo "CustomCert scheduled issuance query patched for issueautomatically.\n";
} else if ($oldcount === 0 && $oldparamcount === 0 && $newcount === 1 && $newparamcount === 1) {
    echo "CustomCert scheduled issuance query is already patched.\n";
} else {
    throw new RuntimeException(
        'Pinned CustomCert source did not match the expected unpatched or patched form; refusing an unsafe automatic edit.'
    );
}

