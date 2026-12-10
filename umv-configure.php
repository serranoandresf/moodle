<?php
// Apply the Universidad Masónica Virtual site defaults without reinstalling Moodle.
// Run as the web server user from the Railway entrypoint.

define('CLI_SCRIPT', true);

require(__DIR__ . '/../../config.php');
require_once($CFG->dirroot . '/course/lib.php');
require_once($CFG->libdir . '/componentlib.class.php');

$languagepath = $CFG->dataroot . '/lang/es';
if (!is_dir($languagepath)) {
    make_upload_directory('lang');
    $installer = new lang_installer('es');
    $results = $installer->run();

    if (!is_dir($languagepath)) {
        fwrite(STDERR, "umv: Spanish language pack could not be installed; keeping the current language for now.\n");
    }
}

$site = $DB->get_record('course', ['id' => 1], '*', MUST_EXIST);
$changed = false;

$fullname = 'Universidad Masónica Virtual';
$shortname = 'UMV';
$summary = 'Campus virtual de la Universidad Masónica Virtual. Espacio institucional para la formación, el estudio y el desarrollo de sus programas académicos.';

if ($site->fullname !== $fullname) {
    $site->fullname = $fullname;
    $changed = true;
}
if ($site->shortname !== $shortname) {
    $site->shortname = $shortname;
    $changed = true;
}
if ($site->summary !== $summary) {
    $site->summary = $summary;
    $changed = true;
}
if ($changed) {
    $site->timemodified = time();
    $DB->update_record('course', $site);
    rebuild_course_cache(SITEID);
}

if (is_dir($languagepath)) {
    set_config('lang', 'es');
    // Respect the institutional default instead of a visitor's browser language.
    set_config('autolang', 0);
}
set_config('timezone', 'America/Bogota');
set_config('langmenu', 1);

echo "umv: institutional site settings applied.\n";
echo "umv: site name = {$fullname}; short name = {$shortname}.\n";
echo "umv: Spanish language pack = " . (is_dir($languagepath) ? 'installed' : 'pending') . ".\n";
echo "umv: default timezone = America/Bogota.\n";
