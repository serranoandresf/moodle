<?php
// Create learner writing and speaking evidence tasks for the UDO A1 pilot.
// Each task accepts one authentic student submission and gives the teacher
// a native Moodle rubric. Rubric scores are formative and do not set an
// institutional pass threshold until Academic Coordination approves one.

function udo_english_a1_open_task_data(): array {
    return [
        1 => [
            'section' => 1,
            'writing' => [
                'idnumber' => 'UDO-ENG-A1-U01-WRITING',
                'name' => 'Writing — Unit 1: My introduction',
                'prompt' => '<p><strong>Task:</strong> Write a short personal introduction (40–50 words). Include your name, country or city, age (optional), and whether you are a student or what you do. Use a greeting and a closing sentence.</p><p><strong>Useful language:</strong> Hello, my name is…; I am from…; I am a student; I am … years old; Nice to meet you; Goodbye.</p><p>You may use a fictional name and fictional details. Do not include your phone number, home address, identity number or other sensitive personal information.</p>',
            ],
            'speaking' => [
                'idnumber' => 'UDO-ENG-A1-U01-SPEAKING',
                'name' => 'Speaking — Unit 1: Meet me',
                'prompt' => '<p><strong>Task:</strong> Record a 30–45 second introduction in English. Say hello, introduce yourself, say where you are from, and say that you are a student or describe your occupation. Finish politely.</p><p><strong>Useful language:</strong> Hello! My name is…; I am from…; I am a student; Nice to meet you; Goodbye.</p><p>Submit one audio recording. Speak in your own voice; reading your own notes is acceptable at A1. Do not submit another person’s voice.</p>',
            ],
        ],
        2 => [
            'section' => 2,
            'writing' => [
                'idnumber' => 'UDO-ENG-A1-U02-WRITING',
                'name' => 'Writing — Unit 2: My family profile',
                'prompt' => '<p><strong>Task:</strong> Write a family or people profile (40–60 words). Mention at least three people, their relationship to one another, and two simple descriptions. Use possessive adjectives (my, his, her, their) and have/has.</p><p>You may invent the people. Do not disclose private information about real family members.</p>',
            ],
            'speaking' => [
                'idnumber' => 'UDO-ENG-A1-U02-SPEAKING',
                'name' => 'Speaking — Unit 2: People close to me',
                'prompt' => '<p><strong>Task:</strong> Record 45–60 seconds describing two people in a family or fictional household. Say who they are, one simple personal detail about each, and how they are related. Use my, his, her, their, have or has.</p><p>You may describe fictional people. Submit one audio recording, not a written script in place of the recording.</p>',
            ],
        ],
        3 => [
            'section' => 3,
            'writing' => [
                'idnumber' => 'UDO-ENG-A1-U03-WRITING',
                'name' => 'Writing — Unit 3: My daily routine',
                'prompt' => '<p><strong>Task:</strong> Write 50–70 words about a normal day. Include at least four activities and three times or frequency expressions. Use the present simple and sequence words such as first, then and after that.</p><p>You may describe an imaginary routine if you prefer not to share personal details.</p>',
            ],
            'speaking' => [
                'idnumber' => 'UDO-ENG-A1-U03-SPEAKING',
                'name' => 'Speaking — Unit 3: A normal day',
                'prompt' => '<p><strong>Task:</strong> Record 45–60 seconds about a normal day. Say when you get up, name several activities and give at least two times. Use the present simple and clear pauses.</p><p>You may describe an imaginary routine. Submit one audio recording.</p>',
            ],
        ],
        4 => [
            'section' => 4,
            'writing' => [
                'idnumber' => 'UDO-ENG-A1-U04-WRITING',
                'name' => 'Writing — Unit 4: A café order',
                'prompt' => '<p><strong>Task:</strong> Write a short café dialogue of 6–8 lines. Order one drink and one item of food, ask for the price, and say thank you. Use polite requests (Can I have…?, I would like…), a/an/some and a price.</p><p>You may invent the menu and prices.</p>',
            ],
            'speaking' => [
                'idnumber' => 'UDO-ENG-A1-U04-SPEAKING',
                'name' => 'Speaking — Unit 4: Ordering food',
                'prompt' => '<p><strong>Task:</strong> Record a 45–60 second café role-play. Act as the customer: greet the server, order a drink and food, ask how much it is and thank the server. You may pause between your lines and the imagined server’s replies.</p><p>Use one audio recording. Do not submit only a written dialogue.</p>',
            ],
        ],
        5 => [
            'section' => 5,
            'writing' => [
                'idnumber' => 'UDO-ENG-A1-U05-WRITING',
                'name' => 'Writing — Unit 5: Places and directions',
                'prompt' => '<p><strong>Task:</strong> Write 5–7 simple sentences giving directions in an imaginary town. Start at a public place (for example, the station), give directions to a library, and describe where a second place is. Use there is/there are, prepositions and imperatives.</p><p>Do not include your real home address or a route to your home.</p>',
            ],
            'speaking' => [
                'idnumber' => 'UDO-ENG-A1-U05-SPEAKING',
                'name' => 'Speaking — Unit 5: Give directions',
                'prompt' => '<p><strong>Task:</strong> Record 45–60 seconds giving directions from a public place to a library and then to a second public place in an imaginary town. Use Go straight, turn left/right, next to, opposite or between.</p><p>Use fictional places. Submit one audio recording; do not share a real home route.</p>',
            ],
        ],
        6 => [
            'section' => 6,
            'writing' => [
                'idnumber' => 'UDO-ENG-A1-U06-WRITING',
                'name' => 'Writing — Unit 6: An invitation',
                'prompt' => '<p><strong>Task:</strong> Write a short message (40–60 words) inviting a friend to a free-time activity at the weekend. Say what you like doing, what you can or cannot do, the day and time, and ask a question.</p><p>You may invent the friend and the plan.</p>',
            ],
            'speaking' => [
                'idnumber' => 'UDO-ENG-A1-U06-SPEAKING',
                'name' => 'Speaking — Unit 6: My free time',
                'prompt' => '<p><strong>Task:</strong> Record 45–60 seconds about two free-time activities. Say what you like, what you can or cannot do, and invite a friend to do something at the weekend.</p><p>Use one audio recording. Speak in your own voice; reading your own notes is acceptable at A1.</p>',
            ],
        ],
    ];
}

function udo_english_a1_rubric_criteria(string $type): array {
    if ($type === 'writing') {
        return [
            [
                'Task fulfilment and relevant content',
                [
                    'No response or no assessable evidence.',
                    'Very limited response; most required information is missing.',
                    'Some required information is present, but important parts are missing or unclear.',
                    'Most required information is included and relevant; one small element may be missing.',
                    'All requested information is included and on topic at an appropriate A1 level.',
                ],
            ],
            [
                'Organisation and clarity',
                [
                    'No assessable organisation.',
                    'Ideas are very difficult to follow.',
                    'Some ideas can be followed, but order or sentence boundaries are often unclear.',
                    'Ideas are mostly in a clear order; simple sentences are understandable.',
                    'The message is easy to follow, with a clear order and simple connected sentences.',
                ],
            ],
            [
                'Vocabulary and unit language',
                [
                    'No relevant language is demonstrated.',
                    'Very limited vocabulary; frequent inappropriate word choices.',
                    'Some relevant words are used, but repetition or errors limit meaning.',
                    'Mostly appropriate basic vocabulary and target expressions are used.',
                    'Appropriate A1 vocabulary and target expressions are used consistently.',
                ],
            ],
            [
                'Grammar, spelling and punctuation',
                [
                    'No assessable language.',
                    'Errors frequently prevent understanding.',
                    'Frequent errors are present, but some meaning is recoverable.',
                    'Simple forms are mostly controlled; errors do not usually obscure meaning.',
                    'A1 structures are generally accurate; minor errors do not affect understanding.',
                ],
            ],
        ];
    }

    return [
        [
            'Task fulfilment and communication',
            [
                'No recording or no assessable spoken evidence.',
                'Very limited response; the task is not meaningfully completed.',
                'Some requested information is communicated, but key parts are missing.',
                'Most requested information is communicated understandably.',
                'The full task is communicated clearly for an A1 learner.',
            ],
        ],
        [
            'Intelligibility and pronunciation',
            [
                'No assessable spoken evidence.',
                'Speech is very difficult to understand.',
                'Several words or phrases are difficult to understand; listener effort is needed.',
                'Most words are understandable; pronunciation errors rarely block meaning.',
                'Speech is generally intelligible at a slow A1 pace; key words are clear.',
            ],
        ],
        [
            'Fluency and pace',
            [
                'No assessable spoken evidence.',
                'Only isolated words or long, incomplete pauses are produced.',
                'Short phrases are produced with frequent pauses.',
                'Simple sentences are produced with pauses that do not usually block meaning.',
                'A steady, careful A1 pace is maintained; pauses are natural and meaning remains clear.',
            ],
        ],
        [
            'Vocabulary and grammar',
            [
                'No assessable language.',
                'Very limited language; frequent errors prevent understanding.',
                'Basic vocabulary and structures are attempted, with errors that sometimes obscure meaning.',
                'Mostly appropriate unit vocabulary and simple structures are used.',
                'Appropriate A1 vocabulary and structures are used with errors that do not affect meaning.',
            ],
        ],
    ];
}

function udo_english_a1_ensure_rubric(int $cmid, string $type, int $unit): bool {
    global $CFG, $USER;

    require_once($CFG->dirroot . '/grade/grading/lib.php');
    require_once($CFG->dirroot . '/grade/grading/form/rubric/lib.php');

    $context = context_module::instance($cmid);
    $manager = get_grading_manager($context, 'mod_assign', 'submissions');
    $available = $manager->get_available_methods(false);
    if (!array_key_exists('rubric', $available)) {
        throw new moodle_exception('Rubric grading is unavailable for this assignment.');
    }

    $manager->set_active_method('rubric');
    $controller = $manager->get_controller('rubric');
    if ($controller->get_definition(true)) {
        return false;
    }

    $criteria = [];
    $criterionindex = 1;
    foreach (udo_english_a1_rubric_criteria($type) as [$criterionname, $descriptors]) {
        $levels = [];
        foreach ($descriptors as $score => $descriptor) {
            $levels['NEWID' . ($score + 1)] = [
                'score' => (float)$score,
                'definition' => $descriptor,
                'definitionformat' => FORMAT_MOODLE,
            ];
        }
        $criteria['NEWID' . $criterionindex] = [
            'sortorder' => $criterionindex - 1,
            'description' => $criterionname,
            'descriptionformat' => FORMAT_MOODLE,
            'levels' => $levels,
        ];
        $criterionindex++;
    }

    $definition = (object)[
        'name' => 'A1 ' . ucfirst($type) . ' — Unit ' . $unit . ' (pilot rubric)',
        'description' => '<p><strong>Formative pilot rubric.</strong> Four criteria are scored from 0 to 4 (maximum 16). This rubric supports feedback and consistent observation; it is not a validated CEFR assessment or a certification decision. Academic Coordination must approve the descriptors, weighting and any pass threshold before they are used as a formal progression or award rule.</p>',
        'descriptionformat' => FORMAT_HTML,
        'status' => gradingform_controller::DEFINITION_STATUS_READY,
        'rubric' => [
            'options' => gradingform_rubric_controller::get_default_options(),
            'criteria' => $criteria,
        ],
    ];
    $definition->rubric['options']['lockzeropoints'] = 0;

    $previoususer = $USER;
    $USER = get_admin();
    try {
        $controller->update_definition($definition, $USER->id);
    } finally {
        $USER = $previoususer;
    }

    return true;
}

function udo_english_a1_ensure_open_assignment(
    stdClass $course,
    int $section,
    int $unit,
    array $task,
    string $type,
    int &$created,
    int &$rubricscreated
): int {
    global $CFG, $DB, $USER;

    require_once($CFG->dirroot . '/course/modlib.php');
    require_once($CFG->dirroot . '/mod/assign/lib.php');

    $module = $DB->get_record('modules', ['name' => 'assign'], '*', MUST_EXIST);
    $cm = $DB->get_record('course_modules', [
        'course' => $course->id,
        'idnumber' => $task['idnumber'],
    ], '*', IGNORE_MISSING);

    if (!$cm) {
        $iswriting = ($type === 'writing');
        $intro = $task['prompt']
            . '<hr><h3>How to submit / Cómo entregar</h3>'
            . ($iswriting
                ? '<ol><li>Write your final text in English in the online text box.</li><li>Check spelling and read your text once.</li><li>Select Submit assignment / Enviar tarea.</li></ol>'
                : '<ol><li>Record your own voice in English using your phone or computer.</li><li>Save one MP3, M4A, WAV or OGG file (one file only, up to the Moodle site upload limit).</li><li>Upload the recording and select Submit assignment / Enviar tarea.</li></ol>'
                    . '<p><strong>Accessibility:</strong> If you cannot upload an audio file, contact your tutor to arrange an equivalent observed oral assessment. A written script alone is not evidence of speaking.</p>')
            . '<h3>Teacher feedback / Retroalimentación docente</h3>'
            . '<p>A teacher reviews the submission using the rubric shown with this activity and can leave written comments. The score and comments are formative in this pilot. Submission completion means that evidence was received; it does not by itself mean that the work has passed or that a CEFR level has been awarded.</p>'
            . '<p><em>The rubric and any pass threshold require formal academic approval before they can be used for an institutional award.</em></p>';

        $iswriting = ($type === 'writing');
        $moduleinfo = (object)[
            'modulename' => 'assign',
            'module' => (int)$module->id,
            'course' => (int)$course->id,
            'section' => $section,
            'name' => $task['name'],
            'intro' => $intro,
            'introformat' => FORMAT_HTML,
            'alwaysshowdescription' => 1,
            'submissiondrafts' => 0,
            'requiresubmissionstatement' => 0,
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
            'grade' => 16,
            'assignsubmission_onlinetext_enabled' => $iswriting ? 1 : 0,
            'assignsubmission_onlinetext_wordlimit' => 0,
            'assignsubmission_file_enabled' => $iswriting ? 0 : 1,
            'assignsubmission_file_maxfiles' => 1,
            'assignsubmission_file_maxsizebytes' => 0,
            'assignsubmission_file_filetypes' => $iswriting ? '' : '.mp3,.m4a,.wav,.ogg',
            'assignfeedback_comments_enabled' => 1,
            'assignfeedback_file_enabled' => 0,
            'assignfeedback_editpdf_enabled' => 0,
            'visible' => 1,
            'visibleoncoursepage' => 1,
            'cmidnumber' => $task['idnumber'],
            'groupmode' => 0,
            'groupingid' => 0,
            'showdescription' => 1,
            'completion' => COMPLETION_TRACKING_AUTOMATIC,
            'completionview' => 0,
            'completionusegrade' => 0,
            'completiongradeitemnumber' => 0,
            'completionpassgrade' => 0,
            'completionsubmit' => 1,
            'completionexpected' => 0,
            'completionunlocked' => 1,
        ];

        $previoususer = $USER;
        $USER = get_admin();
        try {
            $createdmodule = add_moduleinfo($moduleinfo, $course);
        } finally {
            $USER = $previoususer;
        }
        $cm = get_coursemodule_from_id('assign', $createdmodule->coursemodule, 0, false, MUST_EXIST);
        $created++;
    }

    if ((int)$cm->completion !== COMPLETION_TRACKING_AUTOMATIC) {
        $DB->set_field('course_modules', 'completion', COMPLETION_TRACKING_AUTOMATIC, ['id' => $cm->id]);
    }
    // Assignment submission completion is stored on {assign}. Do not write the form-only
    // completionusegrade field to {course_modules}; Moodle stores grade completion via
    // completiongradeitemnumber and it is intentionally disabled for these submissions.

    $assignment = $DB->get_record('assign', ['id' => $cm->instance], '*', MUST_EXIST);
    if ((int)$assignment->completionsubmit !== 1) {
        $assignment->completionsubmit = 1;
        $DB->update_record('assign', $assignment);
    }

    try {
        if (udo_english_a1_ensure_rubric((int)$cm->id, $type, $unit)) {
            $rubricscreated++;
        }
    } catch (Throwable $e) {
        mtrace('udo: A1 ' . $type . ' rubric could not be configured for ' . $task['idnumber'] . ': ' . $e->getMessage());
    }

    return (int)$cm->id;
}

function udo_english_a1_add_completion_restrictions(int $cmid, array $requiredcmids): void {
    global $DB;

    $cm = $DB->get_record('course_modules', ['id' => $cmid], '*', MUST_EXIST);
    $availability = [];
    if (!empty($cm->availability)) {
        $decoded = json_decode($cm->availability, true);
        if (is_array($decoded)) {
            $availability = $decoded;
        }
    }

    $conditions = $availability['c'] ?? [];
    $showconditions = $availability['showc'] ?? [];
    foreach ($requiredcmids as $requiredcmid) {
        $requiredcmid = (int)$requiredcmid;
        $exists = false;
        foreach ($conditions as $condition) {
            if (($condition['type'] ?? '') === 'completion' && (int)($condition['cm'] ?? 0) === $requiredcmid) {
                $exists = true;
                break;
            }
        }
        if (!$exists) {
            $conditions[] = ['type' => 'completion', 'cm' => $requiredcmid, 'e' => 1];
            $showconditions[] = true;
        }
    }

    if (!$conditions) {
        return;
    }
    $availability['op'] = '&';
    $availability['c'] = array_values($conditions);
    $availability['showc'] = array_values(array_slice($showconditions, 0, count($conditions)));
    while (count($availability['showc']) < count($conditions)) {
        $availability['showc'][] = true;
    }
    $DB->set_field('course_modules', 'availability', json_encode($availability), ['id' => $cmid]);
}

function udo_english_a1_ensure_open_task_completion_criteria(stdClass $course, array $assignmentcmids): int {
    global $CFG, $DB;

    require_once($CFG->dirroot . '/completion/criteria/completion_criteria_activity.php');
    $createdcriteria = 0;
    foreach ($assignmentcmids as $cmid) {
        $cm = $DB->get_record('course_modules', [
            'id' => $cmid,
            'course' => $course->id,
        ], '*', IGNORE_MISSING);
        $modname = $cm ? $DB->get_field('modules', 'name', ['id' => $cm->module], IGNORE_MISSING) : false;
        if (!$cm || $modname !== 'assign') {
            throw new coding_exception('A1 open task activity missing or not an assignment: ' . $cmid);
        }
        if ((int)$cm->completion !== COMPLETION_TRACKING_AUTOMATIC) {
            throw new coding_exception('A1 open task does not have automatic completion enabled: ' . $cmid);
        }
        $assignment = $DB->get_record('assign', ['id' => $cm->instance], 'id,completionsubmit', MUST_EXIST);
        if ((int)$assignment->completionsubmit !== 1) {
            throw new coding_exception('A1 open task completion is not based on submission: ' . $cmid);
        }

        $criterion = completion_criteria_activity::fetch([
            'course' => $course->id,
            'moduleinstance' => $cmid,
        ]);
        if (!$criterion) {
            $criterion = new completion_criteria_activity();
            $criterion->course = $course->id;
            $criterion->module = 'assign';
            $criterion->moduleinstance = $cmid;
            $criterion->insert();
            $createdcriteria++;
        }
    }
    return $createdcriteria;
}

function udo_english_a1_refresh_existing_copy(stdClass $course): array {
    global $DB;

    $summarychanges = 0;
    $pagesupdated = 0;

    $coursecopy = $DB->get_record('course', ['id' => $course->id], '*', MUST_EXIST);
    $oldsummary = '<p>Contiene materiales escritos, ejemplos, diálogos en texto, ejercicios de práctica y autoevaluación. Las actividades de audio y expresión oral se ofrecen como práctica personal mientras se completa la validación de medios y evidencias.</p>';
    $newsummary = '<p>Contiene seis lecciones, diálogos escritos, seis audios de práctica con voz sintética, seis cuestionarios de unidad, una prueba integradora formativa y doce actividades de entrega: seis de Writing y seis de Speaking. Las tareas abiertas reciben retroalimentación docente mediante rúbricas formativas; la entrega registra evidencia, no una aprobación académica automática.</p>';
    if (str_contains((string)$coursecopy->summary, $oldsummary)) {
        $coursecopy->summary = str_replace($oldsummary, $newsummary, $coursecopy->summary);
        $coursecopy->timemodified = time();
        $DB->update_record('course', $coursecopy);
        $summarychanges++;
    }

    $replacements = [
        'UDO-ENG-A1-GUIDE' => [
            '<li>Lee los diálogos y textos modelo. Los diálogos de esta versión son guiones de práctica, no reproductores de audio.</li>' =>
            '<li>Lee los diálogos y escucha los seis audios de práctica integrados. Primero escucha sin mirar el texto; después repite las frases en voz alta.</li>',
            '<p><strong>Este es un curso piloto de autoestudio.</strong> Los contenidos escritos y las prácticas de lectura están disponibles. Los guiones sirven como apoyo textual, pero no hay audios reproducibles validados en esta versión. Las tareas de speaking son ejercicios personales, no evaluaciones orales verificadas. El banco de preguntas y la prueba final curricular requieren validación e importación técnica. Este curso no concede por sí mismo un certificado, título ni acreditación.</p>' =>
            '<p><strong>Este es un curso piloto de autoestudio.</strong> Las seis unidades incluyen lecciones escritas, diálogos de lectura y seis audios de práctica con voz sintética lenta. Cada unidad dispone de un cuestionario autocorregible y de dos actividades de entrega: Writing (texto) y Speaking (grabación de voz), revisadas por un docente mediante rúbricas formativas. La entrega registra evidencia, pero no equivale por sí sola a una aprobación académica; los criterios PASS, la validación CEFR y las reglas de acreditación requieren aprobación institucional. La prueba integradora actual es formativa y no es un examen IELTS/TOEFL ni una certificación externa. Este curso piloto no concede por sí mismo un certificado, título ni acreditación.</p>',
        ],
        'UDO-ENG-A1-U01' => [
            '<p>Grábate presentándote durante 30 segundos y escribe una presentación de tres frases. Usa un saludo, tu nombre, tu país y una despedida. En este piloto la grabación es para tu práctica personal, no para una calificación oral.</p>' =>
            '<p>Entrega tu texto de presentación en la actividad <strong>Writing — Unit 1: My introduction</strong> y sube una grabación de 30–45 segundos en <strong>Speaking — Unit 1: Meet me</strong>. El docente revisará ambas evidencias con rúbricas formativas y comentarios. La entrega no se convierte automáticamente en una calificación aprobatoria.</p>',
        ],
        'UDO-ENG-A1-U06' => [
            '<p><strong>Speaking and writing task:</strong> di tres cosas que puedes hacer y dos que no puedes hacer. Luego escribe una invitación para un amigo. La grabación oral es práctica personal; aún no se registra como calificación de speaking.</p>' =>
            '<p><strong>Writing and Speaking:</strong> entrega una invitación escrita en <strong>Writing — Unit 6: An invitation</strong> y una grabación de 45–60 segundos en <strong>Speaking — Unit 6: My free time</strong>. El docente revisará las evidencias con rúbricas formativas y comentarios. No se asigna un PASS institucional automático.</p>',
        ],
        'UDO-ENG-A1-CHECK' => [
            '<p>El diseño curricular contempla las cuatro destrezas. En esta instalación, los diálogos se presentan como guiones de lectura y pronunciación. Para calificar Listening se necesitan audios accesibles y probados; para calificar Speaking se necesita grabación o interacción oral auténtica con criterio de revisión. Hasta entonces son prácticas personales.</p>' =>
            '<p>El curso contiene seis audios de práctica con voz sintética en inglés estadounidense lento, alojados en Moodle y probados en vista de estudiante. Son recursos de entrenamiento auditivo, no una prueba estandarizada ni una medición validada de Listening. Las entregas Speaking aceptan grabaciones de voz auténticas del estudiante y requieren revisión humana con la rúbrica formativa; no se califican automáticamente.</p>',
        ],
    ];

    foreach ($replacements as $idnumber => $changes) {
        $cm = $DB->get_record('course_modules', [
            'course' => $course->id,
            'idnumber' => $idnumber,
        ], '*', IGNORE_MISSING);
        if (!$cm) {
            continue;
        }
        $modname = $DB->get_field('modules', 'name', ['id' => $cm->module], IGNORE_MISSING);
        if ($modname !== 'page') {
            continue;
        }
        $page = $DB->get_record('page', ['id' => $cm->instance], '*', IGNORE_MISSING);
        if (!$page) {
            continue;
        }

        $newcontent = (string)$page->content;
        foreach ($changes as $oldtext => $newtext) {
            $newcontent = str_replace($oldtext, $newtext, $newcontent);
        }
        if ($newcontent !== (string)$page->content) {
            $page->content = $newcontent;
            $page->revision = (int)$page->revision + 1;
            $page->timemodified = time();
            $DB->update_record('page', $page);
            $pagesupdated++;
        }
    }

    if ($summarychanges > 0 || $pagesupdated > 0) {
        rebuild_course_cache($course->id, true);
    }

    return ['summarychanges' => $summarychanges, 'pagesupdated' => $pagesupdated];
}

function udo_english_a1_build_open_assessments(stdClass $course): array {
    global $DB, $CFG;

    $tasks = udo_english_a1_open_task_data();
    $created = 0;
    $rubricscreated = 0;
    $assignmentcmids = [];
    $writingids = [];
    $speakingids = [];
    $quizcmids = [];

    foreach ($tasks as $unit => $unitdata) {
        $writingids[$unit] = udo_english_a1_ensure_open_assignment(
            $course, $unitdata['section'], $unit, $unitdata['writing'], 'writing', $created, $rubricscreated
        );
        $speakingids[$unit] = udo_english_a1_ensure_open_assignment(
            $course, $unitdata['section'], $unit, $unitdata['speaking'], 'speaking', $created, $rubricscreated
        );
        $assignmentcmids[] = $writingids[$unit];
        $assignmentcmids[] = $speakingids[$unit];
    }

    // Progression requires submission of both open evidences from the previous unit,
    // in addition to the existing passed unit quiz. Submission is not equivalent to PASS.
    for ($unit = 2; $unit <= 6; $unit++) {
        $pagecm = $DB->get_record('course_modules', [
            'course' => $course->id,
            'idnumber' => 'UDO-ENG-A1-U' . sprintf('%02d', $unit),
        ], 'id', IGNORE_MISSING);
        $quizcm = $DB->get_record('course_modules', [
            'course' => $course->id,
            'idnumber' => 'UDO-ENG-A1-Q-U' . sprintf('%02d', $unit),
        ], 'id', IGNORE_MISSING);
        $previousquiz = $DB->get_record('course_modules', [
            'course' => $course->id,
            'idnumber' => 'UDO-ENG-A1-Q-U' . sprintf('%02d', $unit - 1),
        ], 'id', IGNORE_MISSING);
        $prerequisites = [$previousquiz ? (int)$previousquiz->id : 0, $writingids[$unit - 1], $speakingids[$unit - 1]];
        $prerequisites = array_values(array_filter($prerequisites));
        if ($pagecm && $prerequisites) {
            udo_english_a1_add_completion_restrictions((int)$pagecm->id, $prerequisites);
        }
        if ($quizcm && $prerequisites) {
            udo_english_a1_add_completion_restrictions((int)$quizcm->id, $prerequisites);
        }
    }

    $allunitquizzes = [];
    for ($unit = 1; $unit <= 6; $unit++) {
        $quiz = $DB->get_record('course_modules', [
            'course' => $course->id,
            'idnumber' => 'UDO-ENG-A1-Q-U' . sprintf('%02d', $unit),
        ], 'id', IGNORE_MISSING);
        if ($quiz) {
            $allunitquizzes[] = (int)$quiz->id;
        }
    }

    $finalprerequisites = array_merge($allunitquizzes, $assignmentcmids);
    $finalpage = $DB->get_record('course_modules', [
        'course' => $course->id,
        'idnumber' => 'UDO-ENG-A1-CHECK',
    ], 'id', IGNORE_MISSING);
    $finalquiz = $DB->get_record('course_modules', [
        'course' => $course->id,
        'idnumber' => 'UDO-ENG-A1-Q-FINAL',
    ], 'id', IGNORE_MISSING);

    if ($finalpage && $finalprerequisites) {
        udo_english_a1_add_completion_restrictions((int)$finalpage->id, $finalprerequisites);
    }
    if ($finalquiz && $finalprerequisites) {
        udo_english_a1_add_completion_restrictions((int)$finalquiz->id, $finalprerequisites);
    }

    $newcriteria = udo_english_a1_ensure_open_task_completion_criteria($course, $assignmentcmids);
    $copyresult = udo_english_a1_refresh_existing_copy($course);
    rebuild_course_cache($course->id, true);

    return [
        'created' => $created,
        'rubricscreated' => $rubricscreated,
        'assignments' => count($assignmentcmids),
        'newcriteria' => $newcriteria,
        'writing' => count($writingids),
        'speaking' => count($speakingids),
        'summarychanges' => $copyresult['summarychanges'],
        'pagesupdated' => $copyresult['pagesupdated'],
    ];
}
