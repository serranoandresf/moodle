<?php
// Issue a verifiable UMI certificate of course completion only after every required
// course activity has been completed. This is not an external CEFR/IELTS/TOEFL award.

function umi_english_certificate_required_activity_ids(string $level): array {
    $prefix = 'UDO-ENG-' . $level . '-';
    $required = [];

    for ($unit = 1; $unit <= 6; $unit++) {
        $unitid = sprintf('%02d', $unit);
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
        . '<p>Al completar todas las actividades obligatorias y las evaluaciones con revisión docente, '
        . 'Moodle emitirá un certificado institucional de finalización de este curso. '
        . 'El documento tendrá un código único y un código QR de verificación pública.</p>'
        . '<p>Este certificado acredita la finalización del curso en la Universidad Masónica Virtual. '
        . 'No constituye por sí solo una acreditación externa ni una certificación oficial MCER/CEFR, IELTS o TOEFL.</p>'
        . '</section>';

    $replacements = [
        'La participación no supone una acreditación ni la expedición de un certificado.' =>
            'Al cumplir las condiciones de finalización del curso, Moodle emitirá un certificado institucional verificable. No es una acreditación externa ni una certificación oficial MCER, IELTS o TOEFL.',
        'Este curso piloto no concede por sí mismo un certificado, título ni acreditación.' =>
            'Al completar todos los requisitos del curso, Moodle emitirá un certificado institucional de finalización verificable. No equivale a un título ni a una acreditación externa.',
        'Esta página no asigna nota final ni emite certificados.' =>
            'El certificado institucional de finalización se emite cuando Moodle confirma el cumplimiento de todas las condiciones del curso.',
        'No se emiten certificados ni se declara acreditación MCER, IELTS o TOEFL.' =>
            'El campus emite un certificado institucional de finalización al cumplirse todos los requisitos; no acredita oficialmente un nivel MCER, IELTS o TOEFL.',
        'no se emiten certificados ni acredita oficialmente nivel MCER, IELTS o TOEFL.' =>
            'emite un certificado institucional de finalización al cumplirse los requisitos; no acredita oficialmente nivel MCER, IELTS o TOEFL.',
        'no emite certificados ni acredita oficialmente nivel MCER, IELTS o TOEFL.' =>
            'emite un certificado institucional de finalización al cumplirse los requisitos; no acredita oficialmente nivel MCER, IELTS o TOEFL.',
        'no emite certificados ni garantiza puntuaciones IELTS/TOEFL.' =>
            'emite un certificado institucional de finalización del curso; no garantiza puntuaciones IELTS/TOEFL.',
        'No se emiten certificados ni se garantizan puntuaciones IELTS/TOEFL.' =>
            'Se emite un certificado institucional de finalización del curso; no garantiza puntuaciones IELTS/TOEFL.',
        'No se expiden certificados ni se garantizan resultados IELTS/TOEFL.' =>
            'Se emite un certificado institucional de finalización del curso; no garantiza resultados IELTS/TOEFL.',
        'No constituye una certificación MCER, IELTS ni TOEFL y no emite certificados.' =>
            'El campus emite un certificado institucional de finalización al cumplirse los requisitos. No constituye una certificación MCER, IELTS ni TOEFL.',
        'no se emite certificado oficial ni se garantiza puntuación de un examen externo.' =>
            'se emite un certificado institucional de finalización; no acredita una puntuación ni un resultado de un examen externo.',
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
        throw new coding_exception('UMI certificate template has no PDF page: ' . $customcert->id);
    }

    $page = reset($pages);
    $factory = \mod_customcert\service\element_factory::build_with_defaults();
    $repository = new \mod_customcert\service\element_repository($factory);
    $center = \mod_customcert\element_helper::CUSTOMCERT_REF_POINT_TOPCENTER;
    $left = \mod_customcert\element_helper::CUSTOMCERT_REF_POINT_TOPLEFT;
    $created = 0;

    $created += (int)umi_english_certificate_ensure_element(
        (int)$page->id, 'UMI issuer', 'text',
        ['text' => 'UNIVERSIDAD MASÓNICA VIRTUAL', 'font' => 'freesans', 'fontsize' => 13, 'colour' => '#22354A', 'width' => 176],
        105, 22, $center, 'C', $factory, $repository
    );
    $created += (int)umi_english_certificate_ensure_element(
        (int)$page->id, 'UMI certificate title', 'text',
        ['text' => 'CERTIFICADO DE FINALIZACIÓN', 'font' => 'freesans', 'fontsize' => 19, 'colour' => '#22354A', 'width' => 180],
        105, 43, $center, 'C', $factory, $repository
    );
    $created += (int)umi_english_certificate_ensure_element(
        (int)$page->id, 'UMI recipient introduction', 'text',
        ['text' => 'La Universidad Masónica Virtual hace constar que', 'font' => 'freesans', 'fontsize' => 12, 'colour' => '#333333', 'width' => 176],
        105, 70, $center, 'C', $factory, $repository
    );
    $created += (int)umi_english_certificate_ensure_element(
        (int)$page->id, 'UMI learner name', 'studentname',
        ['font' => 'freesans', 'fontsize' => 25, 'colour' => '#17283B', 'width' => 176],
        105, 91, $center, 'C', $factory, $repository
    );
    $created += (int)umi_english_certificate_ensure_element(
        (int)$page->id, 'UMI completion statement', 'text',
        ['text' => 'ha completado las actividades y evaluaciones obligatorias del curso', 'font' => 'freesans', 'fontsize' => 12, 'colour' => '#333333', 'width' => 178],
        105, 116, $center, 'C', $factory, $repository
    );
    $created += (int)umi_english_certificate_ensure_element(
        (int)$page->id, 'UMI course level', 'text',
        ['text' => $leveltitle, 'font' => 'freesans', 'fontsize' => 17, 'colour' => '#22354A', 'width' => 178],
        105, 136, $center, 'C', $factory, $repository
    );
    $created += (int)umi_english_certificate_ensure_element(
        (int)$page->id, 'UMI certificate scope', 'text',
        ['text' => 'Este documento acredita la finalización del curso en la Universidad Masónica Virtual. No equivale a una acreditación externa ni a una certificación oficial MCER/CEFR, IELTS o TOEFL.', 'font' => 'freesans', 'fontsize' => 9, 'colour' => '#444444', 'width' => 174],
        105, 164, $center, 'C', $factory, $repository
    );
    $created += (int)umi_english_certificate_ensure_element(
        (int)$page->id, 'UMI issue date', 'date',
        ['dateitem' => '-1', 'dateformat' => '3', 'font' => 'freesans', 'fontsize' => 10, 'colour' => '#333333', 'width' => 90],
        36, 206, $left, 'L', $factory, $repository
    );
    $created += (int)umi_english_certificate_ensure_element(
        (int)$page->id, 'UMI verification label', 'text',
        ['text' => 'Código único de verificación', 'font' => 'freesans', 'fontsize' => 9, 'colour' => '#333333', 'width' => 95],
        36, 237, $left, 'L', $factory, $repository
    );
    $created += (int)umi_english_certificate_ensure_element(
        (int)$page->id, 'UMI verification code', 'code',
        ['font' => 'freesans', 'fontsize' => 12, 'colour' => '#17283B', 'width' => 100],
        36, 250, $left, 'L', $factory, $repository
    );
    $created += (int)umi_english_certificate_ensure_element(
        (int)$page->id, 'UMI public verification QR', 'qrcode',
        ['width' => 28, 'height' => 28],
        160, 229, $left, 'L', $factory, $repository
    );
    $created += (int)umi_english_certificate_ensure_element(
        (int)$page->id, 'UMI verification instructions', 'text',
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
                mtrace('umi: certificate skipped; course missing=' . $spec['idnumber']);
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
                if ((int)$cm->completion !== COMPLETION_TRACKING_AUTOMATIC) {
                    throw new coding_exception('Certificate prerequisite does not track completion: ' . $idnumber);
                }
                $criterion = \completion_criteria_activity::fetch([
                    'course' => $course->id,
                    'moduleinstance' => (int)$cm->id,
                ]);
                if (!$criterion) {
                    throw new coding_exception('Certificate prerequisite is not part of course completion: ' . $idnumber);
                }
                $requiredcmids[] = (int)$cm->id;
            }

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

            $activityidnumber = 'UMI-ENG-' . $spec['level'] . '-CERT';
            $cm = $DB->get_record('course_modules', [
                'course' => $course->id,
                'idnumber' => $activityidnumber,
            ], '*', IGNORE_MISSING);

            if (!$cm) {
                course_create_sections_if_missing($course->id, [7]);
                $moduleinfo = (object)[
                    'modulename' => 'customcert',
                    'module' => (int)$module->id,
                    'course' => (int)$course->id,
                    'section' => 7,
                    'name' => $spec['activity'],
                    'intro' => '<p>Este certificado se habilita cuando Moodle confirma la finalización de todas las actividades obligatorias de este nivel, incluidas las entregas de Writing y la evaluación oral final con revisión docente.</p>'
                        . '<p>El PDF incluye nombre del estudiante, nivel cursado, fecha de emisión, código único y QR de verificación pública. Acredita la finalización del curso en la Universidad Masónica Virtual; no es una acreditación externa ni una certificación oficial MCER/CEFR, IELTS o TOEFL.</p>',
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
            mtrace('umi: certificate activity ensured; level=' . $spec['level']
                . '; prerequisite activities=' . count($requiredcmids)
                . '; template elements created=' . $elementscreated
                . '; automatic issuance=enabled; public verification=enabled; email=disabled.');
            umi_english_certificate_refresh_course_copy($course, $spec['idnumber'], $spec['title']);
        }
    } finally {
        $USER = $previoususer;
    }
}
