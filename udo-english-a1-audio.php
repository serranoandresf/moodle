<?php
// Attach the six A1 listening dialogue MP3s to their Moodle Page activities.
// Audio is generated during the Docker build from the matching dialogue scripts.
// This operation is idempotent and never replaces existing page content or files.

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
            $storedfile = $fs->get_file($context->id, 'mod_page', 'content', 0, '/', $item['filename']);
            $filescreated++;
        }
        if (!$storedfile) {
            $skipped++;
            continue;
        }
        $resourcekey = s($item['idnumber']);
        $contenthash = s($storedfile->get_contenthash());
        $mediaattributes = ' data-udo-media-progress="1" data-udo-media-resource="' . $resourcekey
            . '" data-udo-media-contenthash="' . $contenthash . '"';

        $marker = '<!-- UDO_A1_AUDIO_U' . sprintf('%02d', $unit) . ' -->';
        if (!str_contains((string)$page->content, $marker)) {
            $filename = s($item['filename']);
            $audiohtml = $marker . "
<section class=\"udo-a1-listening-practice\">
  <h3>Listening practice — Dialogue audio</h3>
  <p><strong>Step 1:</strong> Listen once without reading the dialogue. Try to understand the situation and the speakers.</p>
  <p><strong>Step 2:</strong> Play it again while following the dialogue above.</p>
  <p><strong>Step 3:</strong> Listen one more time. Pause after each speaker and repeat the sentence aloud.</p>
  <audio controls preload=\"none\"{$mediaattributes} style=\"width:100%;max-width:640px\">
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
        } else if (!str_contains((string)$page->content, 'data-udo-media-resource="' . $resourcekey . '" data-udo-media-contenthash="' . $contenthash . '"')) {
            $markerposition = strpos((string)$page->content, $marker);
            $audioposition = strpos((string)$page->content, '<audio', $markerposition);
            $tagend = $audioposition === false ? false : strpos((string)$page->content, '>', $audioposition);
            if ($tagend !== false) {
                $oldtag = substr((string)$page->content, $audioposition, $tagend - $audioposition + 1);
                $newtag = preg_replace('/\sdata-udo-media-[a-z-]+="[^"]*"/', '', $oldtag);
                $newtag = substr((string)$newtag, 0, -1) . $mediaattributes . '>';
                $page->content = substr((string)$page->content, 0, $audioposition)
                    . $newtag . substr((string)$page->content, $tagend + 1);
                $page->revision = (int)$page->revision + 1;
                $page->timemodified = time();
                $DB->update_record('page', $page);
                $pagesupdated++;
            }
        }
    }

    if ($filescreated > 0 || $pagesupdated > 0) {
        rebuild_course_cache($course->id, true);
    }

    return ['filescreated' => $filescreated, 'pagesupdated' => $pagesupdated, 'skipped' => $skipped];
}
