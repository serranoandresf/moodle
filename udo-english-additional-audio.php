<?php
// Attach 24 supplemental locally synthesised practice tracks to existing unit pages.
// The tracks are formative listening/speaking practice only; no grades or exam rules
// are changed. The process is idempotent and preserves all authored page content.

function umi_english_attach_supplemental_audio(): array {
    global $CFG, $DB;
    require_once($CFG->dirroot . '/lib/filelib.php');

    $tracks = [
        ['A1', 1, 'U01-AU02', 'udo_a1_u01_au02.mp3', 'Registration form', 'Escucha los datos personales y repite nombres, letras, edad y números.'],
        ['B1', 1, 'U13-AU02', 'udo_b1_u13_au02.mp3', 'Listen and repeat: one sentence', 'Escucha la frase y repítela en voz alta, prestando atención al ritmo y al grupo de palabras.'],
        ['B2', 1, 'U19-AU02', 'udo_b2_u19_au02.mp3', 'Listen and repeat: recycling centre', 'Escucha la frase y repítela en voz alta.'],
        ['B2', 4, 'U22-AU02', 'udo_b2_u22_au02.mp3', 'Listen and choose a response: the window', 'Escucha la petición e intenta formular una respuesta natural antes de consultar el modelo.'],
        ['C1', 1, 'U25-AU02', 'udo_c1_u25_au02.mp3', 'Lecture: the fifteen-minute city', 'Escucha la exposición y toma notas de la idea principal, los beneficios y las objeciones.'],
        ['C1', 1, 'U25-AU03', 'udo_c1_u25_au03.mp3', 'Listen and repeat: the tram timetable', 'Escucha la frase y repítela en voz alta.'],
        ['C1', 6, 'U30-AU02', 'udo_c1_u30_au02.mp3', 'Listen and choose a response: the library', 'Escucha la pregunta y formula una respuesta apropiada en voz alta.'],
        ['C1', 6, 'U30-AU03', 'udo_c1_u30_au03.mp3', 'Announcement: student advice service', 'Escucha el anuncio y anota el cierre, los plazos, los horarios y las instrucciones.'],
        ['C1', 6, 'U30-AU04', 'udo_c1_u30_au04.mp3', 'Listen and repeat: the court', 'Escucha la frase y repítela en voz alta.'],
        ['C2', 1, 'U31-AU02', 'udo_c2_u31_au02.mp3', 'Lecture: is taste only a matter of opinion?', 'Escucha el argumento e identifica las posturas, la objeción y la conclusión prudente.'],
        ['C2', 1, 'U31-AU03', 'udo_c2_u31_au03.mp3', 'Two students discuss an exhibition review', 'Escucha el diálogo e identifica las valoraciones, los matices y el acuerdo entre interlocutores.'],
        ['C2', 2, 'U32-AU02', 'udo_c2_u32_au02.mp3', 'Listen and choose a response: the appointment', 'Escucha la situación y formula una respuesta apropiada en voz alta.'],
        ['C2', 2, 'U32-AU03', 'udo_c2_u32_au03.mp3', 'Listen and repeat: advice', 'Escucha la frase y repítela en voz alta.'],
        ['C2', 2, 'U32-AU04', 'udo_c2_u32_au04.mp3', 'Lecture: loneliness as a public health issue', 'Escucha la exposición y anota los datos, las causas, las intervenciones y las reservas del hablante.'],
        ['C2', 3, 'U33-AU02', 'udo_c2_u33_au02.mp3', 'Two historians discuss a controversial statue', 'Escucha el diálogo e identifica ironía, eufemismo, desacuerdo y matices de compromiso.'],
        ['C2', 3, 'U33-AU03', 'udo_c2_u33_au03.mp3', 'Interview practice: memory and history', 'Escucha la pregunta y prepara una respuesta oral estructurada con un ejemplo.'],
        ['C2', 4, 'U34-AU02', 'udo_c2_u34_au02.mp3', 'Announcement: library opening hours during exams', 'Escucha el anuncio y registra fechas, horarios, límites y condiciones.'],
        ['C2', 4, 'U34-AU03', 'udo_c2_u34_au03.mp3', 'Dissertation tutorial', 'Escucha la tutoría e identifica las recomendaciones, cifras y fechas límite.'],
        ['C2', 5, 'U35-AU02', 'udo_c2_u35_au02.mp3', 'Lecture: coral reefs under pressure', 'Escucha la exposición y resume las causas, consecuencias, respuestas y límites de las soluciones.'],
        ['C2', 6, 'U36-AU02', 'udo_c2_u36_au02.mp3', 'Students plan a joint research project', 'Escucha el diálogo e identifica decisiones metodológicas, objeciones y fechas.'],
        ['C2', 6, 'U36-AU03', 'udo_c2_u36_au03.mp3', 'Listen and choose a response: the deadline', 'Escucha la pregunta y formula una respuesta apropiada en voz alta.'],
        ['C2', 6, 'U36-AU04', 'udo_c2_u36_au04.mp3', 'Announcement: scholarship applications', 'Escucha el anuncio y anota plazo, hora, documentos y sesión informativa.'],
        ['C2', 6, 'U36-AU05', 'udo_c2_u36_au05.mp3', 'Listen and repeat: the research protocol', 'Escucha la frase y repítela en voz alta.'],
        ['C2', 6, 'EX-C2-AU03', 'udo_c2_exam_au03.mp3', 'Listen and repeat: the final session', 'Escucha la frase y repítela con claridad. Es una práctica complementaria, no una parte puntuable del examen.'],
    ];

    $fs = get_file_storage();
    $filescreated = 0;
    $tracksattached = 0;
    $alreadyattached = 0;
    $pagesupdated = 0;
    $skipped = 0;
    $held = 0;
    $touchedcourses = [];

    foreach ($tracks as [$level, $unit, $audioid, $filename, $title, $instruction]) {
        $sourcepath = '/usr/local/share/udo-audio/' . $filename;
        if (!is_readable($sourcepath) || filesize($sourcepath) < 1000) {
            mtrace('udo: supplemental audio skipped; source missing or too small: ' . $filename);
            $skipped++;
            continue;
        }

        $course = $DB->get_record('course', ['idnumber' => 'UDO-ENG-' . $level], '*', IGNORE_MISSING);
        if (!$course) {
            mtrace('udo: supplemental audio skipped; course missing: ' . $level);
            $skipped++;
            continue;
        }

        $unitnumber = sprintf('%02d', $unit);
        $cm = $DB->get_record('course_modules', [
            'course' => $course->id,
            'idnumber' => 'UDO-ENG-' . $level . '-U' . $unitnumber,
        ], '*', IGNORE_MISSING);
        if (!$cm) {
            mtrace('udo: supplemental audio skipped; page activity missing: ' . $level . ' U' . $unitnumber . ' (' . $audioid . ')');
            $skipped++;
            continue;
        }

        $page = $DB->get_record('page', ['id' => $cm->instance], '*', IGNORE_MISSING);
        if (!$page) {
            mtrace('udo: supplemental audio skipped; page instance missing: ' . $audioid);
            $skipped++;
            continue;
        }

        $context = context_module::instance((int)$cm->id);
        $marker = '<!-- UDO_SUPPLEMENTAL_AUDIO_' . preg_replace('/[^A-Z0-9-]/', '', strtoupper($audioid)) . ' -->';
        $safeFilename = s($filename);
        $safeTitle = s($title);
        $safeInstruction = s($instruction);
        $storedfile = $fs->get_file($context->id, 'mod_page', 'content', 0, '/', $filename);
        $markerposition = strpos((string)$page->content, $marker);
        $sectionend = ($markerposition === false) ? false : strpos((string)$page->content, '</section>', $markerposition);
        $existingfragment = ($markerposition === false || $sectionend === false)
            ? ''
            : substr((string)$page->content, $markerposition, $sectionend - $markerposition + strlen('</section>'));
        $hasvalidplayer = str_contains($existingfragment, '<audio controls')
            && str_contains($existingfragment, '<source src="@@PLUGINFILE@@/' . $safeFilename . '"')
            && str_contains($existingfragment, '<a href="@@PLUGINFILE@@/' . $safeFilename . '">')
            && str_contains($existingfragment, $safeTitle);
        if (udo_english_a1_page_has_historical_evidence($course, $cm)) {
            if (!$hasvalidplayer || !$storedfile || $storedfile->is_directory()) {
                mtrace('udo: HOLD REVIEW — historical supplemental-audio page preserved; missing or inconsistent track requires a versioned page migration: ' . $audioid . '.');
                $held++;
            } else {
                $alreadyattached++;
                $touchedcourses[(int)$course->id] = $course;
            }
            continue;
        }

        $sourcehash = sha1_file($sourcepath);
        if ($sourcehash === false) {
            mtrace('udo: supplemental audio skipped; could not hash source: ' . $filename);
            $skipped++;
            continue;
        }
        if (!$storedfile || $storedfile->is_directory()) {
            $fs->create_file_from_pathname([
                'contextid' => $context->id,
                'component' => 'mod_page',
                'filearea' => 'content',
                'itemid' => 0,
                'filepath' => '/',
                'filename' => $filename,
            ], $sourcepath);
            $filescreated++;
        } else if ($storedfile->get_contenthash() !== $sourcehash) {
            // Do not silently replace course media in place. Publish changed audio
            // under a new filename so the page revision and learner history remain auditable.
            mtrace('udo: supplemental audio skipped; stored file differs from generated source. Use a versioned filename: ' . $filename);
            $skipped++;
            continue;
        }

        if ($markerposition !== false) {
            if (!$hasvalidplayer) {
                mtrace('udo: supplemental audio skipped; existing marker has missing or inconsistent player markup. Repair with a versioned page revision: ' . $audioid);
                $skipped++;
                continue;
            }
            $alreadyattached++;
            $touchedcourses[(int)$course->id] = $course;
            continue;
        }
        $audiohtml = $marker
            . '<section class="udo-supplemental-listening" aria-label="' . $safeTitle . '">'
            . '<h4>' . $safeTitle . '</h4>'
            . '<p>' . $safeInstruction . '</p>'
            . '<audio controls preload="none" style="width:100%;max-width:640px" aria-label="Audio de práctica: ' . $safeTitle . '">'
            . '<source src="@@PLUGINFILE@@/' . $safeFilename . '" type="audio/mpeg">'
            . 'Tu navegador no admite el reproductor de audio. '
            . '<a href="@@PLUGINFILE@@/' . $safeFilename . '">Abrir audio</a>.'
            . '</audio>'
            . '<p><small>Recurso complementario de práctica generado con síntesis de voz local. No es una grabación de hablantes reales ni una evaluación oficial de Listening o Speaking.</small></p>'
            . '</section>';

        $page->content = rtrim((string)$page->content) . "\n\n" . $audiohtml;
        $page->revision = (int)$page->revision + 1;
        $page->timemodified = time();
        $DB->update_record('page', $page);
        $tracksattached++;
        $pagesupdated++;
        $touchedcourses[(int)$course->id] = $course;
    }

    foreach ($touchedcourses as $course) {
        rebuild_course_cache((int)$course->id, true);
    }

    return [
        'expected' => count($tracks),
        'filescreated' => $filescreated,
        'tracksattached' => $tracksattached,
        'alreadyattached' => $alreadyattached,
        'pagesupdated' => $pagesupdated,
        'held' => $held,
        'skipped' => $skipped,
    ];
}
