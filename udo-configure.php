<?php
// Apply the Universidad del Oriente site defaults without reinstalling Moodle.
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
        fwrite(STDERR, "udo: Spanish language pack could not be installed; keeping the current language for now.\n");
    }
}

$site = $DB->get_record('course', ['id' => 1], '*', MUST_EXIST);
$changed = false;

$fullname = 'Universidad del Oriente';
$shortname = 'UDO';
$summary = 'Campus virtual de la Universidad del Oriente. Espacio institucional para la formación, el estudio y el desarrollo de sus programas académicos.';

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

// Build the initial academic category tree using Moodle's category API.
// This is idempotent: categories already present under the UDO root are preserved.
$academicparentid = 1;
$academiccategories = [
    [
        'name' => '01. Fundamentos e identidad institucional',
        'description' => 'Espacio para cursos introductorios sobre fundamentos institucionales, pensamiento, principios, lenguaje académico y cultura general. Cada curso delimitará su enfoque, fuentes y nivel de profundidad aprobados.',
    ],
    [
        'name' => '02. Historia, tradición y patrimonio',
        'description' => 'Espacio para el estudio histórico y documental: cronologías, procesos, fuentes, archivos y patrimonio material o inmaterial. Cada curso distinguirá las fuentes primarias de las interpretaciones.',
    ],
    [
        'name' => '03. Filosofía, ética y pensamiento',
        'description' => 'Espacio para el análisis de ideas filosóficas, preguntas éticas y pensamiento crítico desde perspectivas diversas. Los cursos explicitarán autores, lecturas, fuentes y perspectivas.',
    ],
    [
        'name' => '04. Cultura, símbolos y patrimonio',
        'description' => 'Espacio para estudiar símbolos, iconografía, arquitectura, expresiones culturales, patrimonio y lenguajes visuales como objetos de análisis académico. Cada curso señalará su enfoque y límites de contenido.',
    ],
    [
        'name' => '05. Formación humana, liderazgo y servicio',
        'description' => 'Espacio para cursos de desarrollo humano, liderazgo responsable, comunicación, colaboración, resolución de conflictos y servicio. Las actividades se ajustarán a los objetivos y al público de cada curso.',
    ],
    [
        'name' => '06. Investigación y producción académica',
        'description' => 'Espacio para metodología de investigación, lectura crítica, uso de fuentes, escritura académica, proyectos y divulgación. Se promoverá trazabilidad bibliográfica y ética de investigación.',
    ],
    [
        'name' => '07. Formación institucional y vida universitaria',
        'description' => 'Espacio para orientación en la vida del campus, procesos académicos, convivencia, integridad, estructura institucional y actividades universitarias. Los procedimientos oficiales se publicarán una vez aprobados.',
    ],
];

// Rename old subject categories in place; this preserves their IDs and course assignments.
$legacycategoryrenames = [
    '01. Fundamentos e identidad masónica' => '01. Fundamentos e identidad institucional',
    '04. Simbolismo y cultura masónica' => '04. Cultura, símbolos y patrimonio',
];
foreach ($legacycategoryrenames as $legacyname => $currentname) {
    $legacyrecord = $DB->get_record('course_categories', [
        'name' => $legacyname,
        'parent' => $academicparentid,
    ], '*', IGNORE_MISSING);
    if ($legacyrecord && !$DB->record_exists('course_categories', [
        'name' => $currentname,
        'parent' => $academicparentid,
    ])) {
        $legacycategory = core_course_category::get($legacyrecord->id, MUST_EXIST, true);
        $legacycategory->update(['name' => $currentname]);
    }
}

$createdacademiccategories = 0;
foreach ($academiccategories as $academiccategory) {
    $exists = $DB->record_exists('course_categories', [
        'name' => $academiccategory['name'],
        'parent' => $academicparentid,
    ]);

    if (!$exists) {
        core_course_category::create([
            'name' => $academiccategory['name'],
            'parent' => $academicparentid,
            'description' => $academiccategory['description'],
            'descriptionformat' => FORMAT_MOODLE,
        ]);
        $createdacademiccategories++;
    }
}

$updatedacademiccategorydescriptions = 0;
foreach ($academiccategories as $academiccategory) {
    $categoryrecord = $DB->get_record('course_categories', [
        'name' => $academiccategory['name'],
        'parent' => $academicparentid,
    ], '*', MUST_EXIST);

    if ($categoryrecord->description !== $academiccategory['description']
            || (int)$categoryrecord->descriptionformat !== FORMAT_MOODLE) {
        $category = core_course_category::get($categoryrecord->id, MUST_EXIST, true);
        $category->update([
            'description' => $academiccategory['description'],
            'descriptionformat' => FORMAT_MOODLE,
        ]);
        $updatedacademiccategorydescriptions++;
    }
}

echo "udo: academic categories ensured; created {$createdacademiccategories} missing categories; updated {$updatedacademiccategorydescriptions} descriptions.\n";

// Ensure the initial English A1 pilot exists and the administrator can study it.
require_once(__DIR__ . '/udo-english-a1.php');

// Build gated, verifiable course-completion certificates after A1–C2 course prerequisites exist.
require_once(__DIR__ . '/udo-english-certificates.php');
umi_english_build_completion_certificates();

// Apply grade-based completion gates to all six English levels after courses/certificates exist.
require_once(__DIR__ . '/udo-english-certification-quality.php');
umi_english_apply_quality_gates();

// Append CEFR-informed mediation practice without replacing any existing lesson content.
require_once(__DIR__ . '/udo-english-mediation.php');
$mediationresult = udo_english_mediation_apply();
if ($mediationresult['missing'] || $mediationresult['errors']) {
    mtrace('udo: mediation content requires review; missing='
        . implode(', ', $mediationresult['missing'])
        . '; errors=' . implode(', ', $mediationresult['errors']));
}

// Ensure automatic progression from A1 through C2 after completion records are configured.
require_once(__DIR__ . '/udo-english-pathway.php');
$pathwayresult = udo_english_ensure_progression_enrolments();
mtrace('udo: A1-C2 progression enrolments checked; created=' . $pathwayresult['created']
    . '; existing=' . $pathwayresult['existing'] . '; steps=' . count($pathwayresult['instances']) . '.');


// Create the first institutional orientation course in its approved structural category.
// This is idempotent: deployments reuse the course and preserve any content already edited
// by an administrator. An identifier, not the visible title, is used as the stable key.
$inductioncategory = $DB->get_record('course_categories', [
    'name' => '07. Formación institucional y vida universitaria',
    'parent' => $academicparentid,
], 'id', MUST_EXIST);

$inductionidnumber = 'UDO-INDUCCION-001';
$inductioncourse = $DB->get_record('course', [
    'idnumber' => $inductionidnumber,
], '*', IGNORE_MISSING);
if (!$inductioncourse) {
    // Find the first version by its old internal identifier and migrate it in place.
    $inductioncourse = $DB->get_record('course', [
        'idnumber' => 'UMV-INDUCCION-001',
    ], '*', IGNORE_MISSING);
}
$inductioncoursecreated = false;

if (!$inductioncourse) {
    $inductiondata = (object)[
        'category' => (int)$inductioncategory->id,
        'fullname' => 'Bienvenida e inducción institucional',
        'shortname' => 'UDO-INDUCCION',
        'idnumber' => $inductionidnumber,
        'summary' => '<p>Curso inicial de orientación para conocer el campus virtual de la Universidad del Oriente y aprender a desenvolverse en Moodle.</p>'
            . '<p>El recorrido presenta la navegación básica, la organización del espacio académico y recomendaciones generales para estudiar y participar responsablemente.</p>'
            . '<p>La información específica sobre programas, admisiones, autoridades, reglamentos y certificaciones se publicará cuando exista documentación y aprobación institucional correspondiente.</p>',
        'summaryformat' => FORMAT_HTML,
        'format' => 'topics',
        'numsections' => 5,
        'visible' => 1,
        'enablecompletion' => 1,
    ];
    $inductioncourse = create_course($inductiondata);
    $inductioncoursecreated = true;
}

// Ensure the five orientation sections exist. Existing section content is preserved.
course_create_sections_if_missing($inductioncourse->id, [1, 2, 3, 4, 5]);

$inductionsections = [
    1 => [
        'name' => 'Bienvenida',
        'summary' => <<<'HTML'
<p>Te damos la bienvenida al campus virtual de la Universidad del Oriente.</p>
<p>Este curso es el punto de partida para familiarizarte con el entorno de aprendizaje. Recorre sus secciones en orden y utiliza el espacio para reconocer dónde se encuentran los cursos, recursos y actividades que se publiquen.</p>
<p><strong>Objetivo de esta sección:</strong> identificar el propósito de la inducción y conocer la ruta general de navegación.</p>
HTML,
    ],
    2 => [
        'name' => 'Conocer el campus virtual',
        'summary' => <<<'HTML'
<p>Moodle organiza la experiencia académica mediante cursos, secciones, recursos y actividades.</p>
<ul>
<li><strong>Área personal:</strong> punto de entrada para consultar los cursos y la actividad académica asociada a tu cuenta.</li>
<li><strong>Categorías de cursos:</strong> agrupan la oferta formativa por áreas temáticas.</li>
<li><strong>Dentro de cada curso:</strong> encontrarás sus temas, materiales, indicaciones y actividades.</li>
<li><strong>Perfil:</strong> permite revisar la información básica de tu cuenta y tus preferencias personales.</li>
</ul>
<p>La oferta de cursos y los espacios de participación se irán habilitando conforme sean preparados y publicados por la Universidad.</p>
HTML,
    ],
    3 => [
        'name' => 'Cómo avanzar en un curso',
        'summary' => <<<'HTML'
<ol>
<li>Lee primero la presentación y los objetivos del curso.</li>
<li>Avanza por las secciones en el orden indicado por el docente o responsable académico.</li>
<li>Abre los recursos y revisa las instrucciones antes de iniciar una actividad.</li>
<li>Entrega las actividades únicamente mediante el espacio indicado en el curso.</li>
<li>Consulta tu progreso cuando el curso tenga criterios de finalización configurados.</li>
</ol>
<p>Las fechas, evaluaciones, actividades obligatorias y criterios de aprobación serán los que se indiquen expresamente en cada curso publicado.</p>
HTML,
    ],
    4 => [
        'name' => 'Participación y estudio responsable',
        'summary' => <<<'HTML'
<p>Como recomendaciones generales para el trabajo académico en línea:</p>
<ul>
<li>Comunica tus ideas con respeto y claridad.</li>
<li>Distingue los hechos, las interpretaciones y las opiniones.</li>
<li>Identifica las fuentes consultadas y reconoce la autoría de otras personas.</li>
<li>Cuida tus credenciales de acceso y no compartas tu contraseña.</li>
<li>Formula preguntas concretas cuando una instrucción o un contenido no esté claro.</li>
</ul>
<p>Estas orientaciones son recomendaciones formativas generales; no sustituyen un reglamento institucional aprobado.</p>
HTML,
    ],
    5 => [
        'name' => 'Tu ruta de inicio',
        'summary' => <<<'HTML'
<p>Para completar esta inducción:</p>
<ol>
<li>Revisa todas las secciones de este curso.</li>
<li>Explora las categorías académicas disponibles en el campus.</li>
<li>Lee la presentación y las condiciones de cada curso antes de solicitar o aceptar una matrícula.</li>
<li>Consulta los canales institucionales de orientación cuando sean publicados.</li>
</ol>
<p>Los procedimientos de admisión, matrícula, reconocimiento de estudios, evaluación y certificación se incorporarán aquí cuando hayan sido definidos y aprobados por la Universidad. No se presume que exista un procedimiento que todavía no haya sido publicado.</p>
HTML,
    ],
];

// Migrate an existing course to the new university name and internal code without
// replacing its learning content or creating a duplicate.
$inductioncoursechanged = false;
if ($inductioncourse->shortname !== 'UDO-INDUCCION') {
    $inductioncourse->shortname = 'UDO-INDUCCION';
    $inductioncoursechanged = true;
}
if ($inductioncourse->idnumber !== $inductionidnumber) {
    $inductioncourse->idnumber = $inductionidnumber;
    $inductioncoursechanged = true;
}
$updatedinductionsummary = str_ireplace(
    'Universidad Masónica Virtual',
    'Universidad del Oriente',
    (string)$inductioncourse->summary
);
if ($updatedinductionsummary !== (string)$inductioncourse->summary) {
    $inductioncourse->summary = $updatedinductionsummary;
    $inductioncoursechanged = true;
}
if ($inductioncoursechanged) {
    $inductioncourse->timemodified = time();
    $DB->update_record('course', $inductioncourse);
}

$inductionsectionsupdated = 0;
foreach ($inductionsections as $sectionnumber => $sectioncontent) {
    $section = $DB->get_record('course_sections', [
        'course' => $inductioncourse->id,
        'section' => $sectionnumber,
    ], '*', MUST_EXIST);

    $sectionchanged = false;
    $updatedsectionsummary = str_ireplace(
        'Universidad Masónica Virtual',
        'Universidad del Oriente',
        (string)$section->summary
    );
    if ($updatedsectionsummary !== (string)$section->summary) {
        $section->summary = $updatedsectionsummary;
        $sectionchanged = true;
    }
    if (trim((string)$section->name) === '') {
        $section->name = $sectioncontent['name'];
        $sectionchanged = true;
    }
    if (trim(strip_tags((string)$section->summary)) === '') {
        $section->summary = $sectioncontent['summary'];
        $section->summaryformat = FORMAT_HTML;
        $sectionchanged = true;
    }
    if ($sectionchanged) {
        $section->timemodified = time();
        $DB->update_record('course_sections', $section);
        $inductionsectionsupdated++;
    }
}

if ($inductionsectionsupdated > 0) {
    rebuild_course_cache($inductioncourse->id, true);
}

echo 'udo: induction course ' . ($inductioncoursecreated ? 'created' : 'already exists')
    . '; id=' . $inductioncourse->id
    . '; sections updated=' . $inductionsectionsupdated . ".\n";


if (is_dir($languagepath)) {
    set_config('lang', 'es');
    // Respect the institutional default instead of a visitor's browser language.
    set_config('autolang', 0);
}
set_config('timezone', 'America/Bogota');

// Keep account creation under institutional control until the admissions workflow is approved.
// The public home page remains accessible; anonymous guest login and public self-registration stay off.
set_config('registerauth', '');
set_config('guestloginbutton', 0);

// Make progress tracking available institution-wide and enable it by default for new courses.
// Course activities and completion criteria remain the responsibility of each approved course.
set_config('enablecompletion', 1);
set_config('enablecompletion', 1, 'moodlecourse');
set_config('showcompletionconditions', 1, 'moodlecourse');

// Let a recipient verify a certificate by its unique code or QR from any device.
// The endpoint does not publish a list: it only returns a match for the supplied code.
// Certificate activities must still have verifyany=1 and remain gated by course completion.
if (get_config('customcert', 'verifyallcertificates') !== '1') {
    set_config('verifyallcertificates', 1, 'customcert');
}
mtrace('udo: public certificate verification by unique code is enabled; certificate listings are not exposed.');


set_config('timezone', 'America/Bogota');
set_config('langmenu', 1);

echo "udo: institutional site settings applied.\n";
echo "udo: completion tracking enabled site-wide and by default for new courses.\n";
echo "udo: public self-registration disabled; guest login hidden.\n";
echo "udo: site name = {$fullname}; short name = {$shortname}.\n";
echo "udo: Spanish language pack = " . (is_dir($languagepath) ? 'installed' : 'pending') . ".\n";
echo "udo: default timezone = America/Bogota.\n";
