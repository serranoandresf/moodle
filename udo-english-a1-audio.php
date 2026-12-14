<?php
// Attach the six A1 listening dialogue MP3s to their Moodle Page activities.
// Audio is generated during the Docker build from the matching dialogue scripts.
// This operation is idempotent and never replaces existing page content or files.

/**
 * Detect course/module completion history before changing a lesson page or file area.
 * Moodle's completion records are retained as learner evidence across rebuilds.
 */
function udo_english_a1_page_has_historical_evidence(stdClass $course, stdClass $cm): bool {
    global $DB;

    return $DB->record_exists('course_modules_completion', ['coursemoduleid' => (int)$cm->id])
        || $DB->record_exists('course_completions', ['course' => (int)$course->id]);
}

function udo_english_a1_attach_listening_audio(stdClass $course): array {
    global $CFG, $DB;
    require_once($CFG->dirroot . '/lib/filelib.php');

    $items = [
        1 => ['idnumber' => 'UDO-ENG-A1-U01', 'filename' => 'udo_a1_u01_dialogue.mp3'],
        2 => ['idnumber' => 'UDO-ENG-A1-U02', 'filename' => 'udo_a1_u02_dialogue.mp3'],
        3 => ['idnumber' => 'UDO-ENG-A1-U03', 'filename' => 'udo_a1_u03_dialogue.mp3'],
        4 => ['idnumber' => 'UDO-ENG-A1-U04', 'filename' => 'udo_a1_u04_dialogue.mp3'],
        5 => ['idnumber' => 'UDO-ENG-A1-U05', 'filename' => 'udo_a1_u05_dialogue.mp3'],
        6 => ['idnumber' => 'UDO-ENG-A1-U06', 'filename' => 'udo_a1_u06_dialogue.mp3'],
    ];

    $fs = get_file_storage();
    $filescreated = 0;
    $pagesupdated = 0;
    $skipped = 0;

    foreach ($items as $unit => $item) {
        $sourcepath = '/usr/local/share/udo-audio/' . $item['filename'];
        if (!is_readable($sourcepath) || filesize($sourcepath) < 1000) {
            mtrace('udo: A1 audio source missing or too small for unit ' . $unit . ': ' . $sourcepath);
            $skipped++;
            continue;
        }

        $cm = $DB->get_record('course_modules', [
            'course' => $course->id,
            'idnumber' => $item['idnumber'],
        ], '*', IGNORE_MISSING);
        if (!$cm) {
            mtrace('udo: A1 audio page activity not found for unit ' . $unit);
            $skipped++;
            continue;
        }

        $page = $DB->get_record('page', ['id' => $cm->instance], '*', IGNORE_MISSING);
        if (!$page) {
            mtrace('udo: A1 audio page instance not found for unit ' . $unit);
            $skipped++;
            continue;
        }

        $context = context_module::instance((int)$cm->id);
        $marker = '<!-- UDO_A1_AUDIO_U' . sprintf('%02d', $unit) . ' -->';
        if (udo_english_a1_page_has_historical_evidence($course, $cm)) {
            $storedhistoricalfile = $fs->get_file($context->id, 'mod_page', 'content', 0, '/', $item['filename']);
            $expectedfilename = s($item['filename']);
            if (!str_contains((string)$page->content, $marker)
                    || !str_contains((string)$page->content, '<source src="@@PLUGINFILE@@/' . $expectedfilename . '"')
                    || !str_contains((string)$page->content, '<a href="@@PLUGINFILE@@/' . $expectedfilename . '">')
                    || !$storedhistoricalfile
                    || $storedhistoricalfile->is_directory()) {
                mtrace('udo: HOLD REVIEW — historical A1 lesson retained; missing audio/content requires a versioned page migration; unit=' . $unit . '.');
                $skipped++;
            }
            continue;
        }
        $storedfile = $fs->get_file($context->id, 'mod_page', 'content', 0, '/', $item['filename']);

        if (!$storedfile) {
            $fs->create_file_from_pathname([
                'contextid' => $context->id,
                'component' => 'mod_page',
                'filearea' => 'content',
                'itemid' => 0,
                'filepath' => '/',
                'filename' => $item['filename'],
            ], $sourcepath);
            $filescreated++;
        }

        if (!str_contains((string)$page->content, $marker)) {
            $filename = s($item['filename']);
            $audiohtml = $marker . "
<section class=\"udo-a1-listening-practice\">
  <h3>Listening practice — Dialogue audio</h3>
  <p><strong>Step 1:</strong> Listen once without reading the dialogue. Try to understand the situation and the speakers.</p>
  <p><strong>Step 2:</strong> Play it again while following the dialogue above.</p>
  <p><strong>Step 3:</strong> Listen one more time. Pause after each speaker and repeat the sentence aloud.</p>
  <audio controls preload=\"none\" style=\"width:100%;max-width:640px\">
    <source src=\"@@PLUGINFILE@@/{$filename}\" type=\"audio/mpeg\">
    Your browser does not support the audio player. <a href=\"@@PLUGINFILE@@/{$filename}\">Download the listening dialogue</a>.
  </audio>
  <p><small>Audio practice generated with a synthetic en-US voice at a slow learning pace. It is a study aid, not a scored or externally validated listening examination.</small></p>
</section>";

            $page->content = rtrim((string)$page->content) . "\n\n" . $audiohtml;
            $page->revision = (int)$page->revision + 1;
            $page->timemodified = time();
            $DB->update_record('page', $page);
            $pagesupdated++;
        }
    }

    if ($filescreated > 0 || $pagesupdated > 0) {
        rebuild_course_cache($course->id, true);
    }

    return ['filescreated' => $filescreated, 'pagesupdated' => $pagesupdated, 'skipped' => $skipped];
}
