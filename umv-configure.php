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

// Build the initial academic category tree using Moodle's category API.
// This is idempotent: categories already present under the UMV root are preserved.
$academicparentid = 1;
$academiccategories = [
    [
        'name' => '01. Fundamentos e identidad masónica',
        'description' => 'Espacio para cursos introductorios sobre conceptos, identidad, principios, lenguaje y organización masónica. Cada curso delimitará el enfoque, las fuentes y el nivel de profundidad aprobados.',
    ],
    [
        'name' => '02. Historia, tradición y patrimonio',
        'description' => 'Espacio para el estudio histórico y documental: cronologías, procesos, fuentes, archivos y patrimonio material o inmaterial. Cada curso distinguirá las fuentes primarias de las interpretaciones.',
    ],
    [
        'name' => '03. Filosofía, ética y pensamiento',
        'description' => 'Espacio para el análisis de ideas filosóficas, preguntas éticas y pensamiento crítico relacionados con la tradición y el estudio masónico. Los cursos explicitarán autores, lecturas y perspectivas.',
    ],
    [
        'name' => '04. Simbolismo y cultura masónica',
        'description' => 'Espacio para analizar símbolos, iconografía, arquitectura, expresiones rituales como objeto de estudio, lenguaje y manifestaciones culturales. Cada curso señalará su enfoque y límites de contenido.',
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

echo "umv: academic categories ensured; created {$createdacademiccategories} missing categories; updated {$updatedacademiccategorydescriptions} descriptions.\n";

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


set_config('timezone', 'America/Bogota');
set_config('langmenu', 1);

echo "umv: institutional site settings applied.\n";
echo "umv: completion tracking enabled site-wide and by default for new courses.\n";
echo "umv: public self-registration disabled; guest login hidden.\n";
echo "umv: site name = {$fullname}; short name = {$shortname}.\n";
echo "umv: Spanish language pack = " . (is_dir($languagepath) ? 'installed' : 'pending') . ".\n";
echo "umv: default timezone = America/Bogota.\n";
