<?php
// Idempotent Moodle build for the Universidad del Oriente English A1 programme.
// The six unit outlines and learning sequence follow the existing A1 curriculum files.
// This is a self-study pilot; it does not issue certificates or claim validated audio tests.

require_once($CFG->dirroot . '/course/lib.php');
require_once($CFG->dirroot . '/course/modlib.php');
require_once($CFG->libdir . '/resourcelib.php');
require_once($CFG->libdir . '/enrollib.php');

function udo_english_ensure_category(string $name, int $parentid, string $idnumber, string $description): int {
    global $DB;
    $record = $DB->get_record('course_categories', [
        'name' => $name,
        'parent' => $parentid,
    ], '*', IGNORE_MISSING);

    if ($record) {
        $category = core_course_category::get($record->id, MUST_EXIST, true);
        $changes = [];
        if ((string)$record->idnumber !== $idnumber) {
            $changes['idnumber'] = $idnumber;
        }
        if ((string)$record->description !== $description) {
            $changes['description'] = $description;
            $changes['descriptionformat'] = FORMAT_HTML;
        }
        if ($changes) {
            $category->update($changes);
        }
        return (int)$record->id;
    }

    $category = core_course_category::create([
        'name' => $name,
        'parent' => $parentid,
        'idnumber' => $idnumber,
        'description' => $description,
        'descriptionformat' => FORMAT_HTML,
        'visible' => 1,
    ]);
    return (int)$category->id;
}

// Rename the legacy top category without changing its ID or its existing children.
$rootcategory = core_course_category::get(1, MUST_EXIST, true);
if ($rootcategory->name !== 'Oferta académica UDO') {
    $rootcategory->update(['name' => 'Oferta académica UDO']);
}

$languagecategoryid = udo_english_ensure_category(
    '08. Idiomas y formación lingüística',
    1,
    'UDO-LANG',
    'Área institucional para cursos de idiomas y formación lingüística.'
);
$englishcategoryid = udo_english_ensure_category(
    'Programa de inglés',
    $languagecategoryid,
    'UDO-ENG',
    'Ruta de aprendizaje del idioma inglés organizada por niveles. Los materiales y evaluaciones se publican por etapas tras revisión.'
);
$a1categoryid = udo_english_ensure_category(
    'Nivel A1',
    $englishcategoryid,
    'UDO-ENG-A1',
    'Nivel inicial del programa de inglés. Seis unidades curriculares y autoevaluación de cierre. Primera implementación en modalidad piloto de autoestudio.'
);

$courseidnumber = 'UDO-ENG-A1';
$englishcourse = $DB->get_record('course', ['idnumber' => $courseidnumber], '*', IGNORE_MISSING);
$englishmigrated = false;

if (!$englishcourse) {
    $englishcourse = $DB->get_record('course', ['idnumber' => 'UMI-ENG-A1'], '*', IGNORE_MISSING);
    if (!$englishcourse) {
        $englishcourse = $DB->get_record('course', ['shortname' => 'UMI-A1-EN'], '*', IGNORE_MISSING);
    }
    if ($englishcourse) {
        $englishcourse->fullname = 'Inglés A1 — Nivel inicial (piloto)';
        $englishcourse->shortname = 'UDO-ENG-A1';
        $englishcourse->idnumber = $courseidnumber;
        $englishcourse->category = $a1categoryid;
        $englishcourse->visible = 1;
        $englishcourse->enablecompletion = 1;
        $englishcourse->timemodified = time();
        $DB->update_record('course', $englishcourse);
        rebuild_course_cache($englishcourse->id, true);
        $englishmigrated = true;
    }
}

$englishcreated = false;
if (!$englishcourse) {
    $coursedata = (object)[
        'category' => $a1categoryid,
        'fullname' => 'Inglés A1 — Nivel inicial (piloto)',
        'shortname' => 'UDO-ENG-A1',
        'idnumber' => $courseidnumber,
        'summary' => '<p>Curso piloto de autoestudio para desarrollar las bases de inglés del nivel A1. Incluye seis unidades: presentaciones, familia, rutina diaria, comida y compras, lugares y direcciones, y habilidades y tiempo libre.</p>'
            . '<p>Contiene seis lecciones, diálogos escritos, seis audios de práctica con voz sintética, seis cuestionarios de unidad, una prueba integradora, seis entregas de Writing con rúbricas y seis páginas de Speaking para práctica oral autónoma. La evaluación oral final se entrega como un único archivo de audio en Moodle y recibe revisión docente asincrónica mediante rúbrica; no requiere una sesión en directo.</p>'
            . '<p><strong>Estado:</strong> piloto formativo. El banco final y los criterios de certificación requieren validación académica y técnica. La finalización puede dar lugar a un certificado interno de curso cuando se cumplan los requisitos y la aprobación académica; no equivale a una certificación externa MCER, IELTS o TOEFL.</p>',
        'summaryformat' => FORMAT_HTML,
        'format' => 'topics',
        'numsections' => 7,
        'visible' => 1,
        'enablecompletion' => 1,
        'showcompletionconditions' => 1,
    ];
    $englishcourse = create_course($coursedata);
    $englishcreated = true;
} else {
    $coursechanges = false;
    $updatedcoursesummary = str_ireplace(
        'Universidad Masónica Virtual',
        'Universidad del Oriente',
        (string)$englishcourse->summary
    );
    $updatedcoursesummary = str_replace(
        [
            "doce actividades de entrega: seis de Writing y seis de Speaking. Las tareas abiertas reciben retroalimentación docente mediante rúbricas formativas; la entrega registra evidencia, no una aprobación académica automática.",
            "La participación no supone una acreditación ni la expedición de un certificado.",
        ],
        [
            "seis entregas de Writing con rúbricas y seis páginas de Speaking para práctica oral autónoma. La evaluación oral final se entrega como un único archivo de audio en Moodle y recibe revisión docente asincrónica mediante rúbrica; no requiere una sesión en directo.",
            "La finalización puede dar lugar a un certificado interno de curso cuando se cumplan los requisitos y la aprobación académica; no equivale a una certificación externa MCER, IELTS o TOEFL.",
        ],
        $updatedcoursesummary
    );
    if ($updatedcoursesummary !== (string)$englishcourse->summary) {
        $englishcourse->summary = $updatedcoursesummary;
        $coursechanges = true;
    }
    if ((int)$englishcourse->category !== $a1categoryid) {
        $englishcourse->category = $a1categoryid;
        $coursechanges = true;
    }
    if ((int)$englishcourse->visible !== 1) {
        $englishcourse->visible = 1;
        $coursechanges = true;
    }
    if ((int)$englishcourse->enablecompletion !== 1) {
        $englishcourse->enablecompletion = 1;
        $coursechanges = true;
    }
    if ($coursechanges) {
        $englishcourse->timemodified = time();
        $DB->update_record('course', $englishcourse);
        rebuild_course_cache($englishcourse->id, true);
    }
}

$unitpages = [
    0 => [
        'section' => 'Guía de estudio y ruta A1',
        'idnumber' => 'UDO-ENG-A1-GUIDE',
        'name' => 'Guía de estudio — Inglés A1',
        'intro' => 'Cómo recorrer el nivel A1 de Inglés de la Universidad del Oriente.',
        'html' => <<<'HTML'
<h2>Bienvenido al nivel A1</h2>
<p>Este curso reúne las seis unidades iniciales del programa de inglés A1 de la Universidad del Oriente. Está pensado para hispanohablantes que comienzan a desarrollar habilidades de comunicación en inglés.</p>
<ol>
<li><strong>Hello! Nice to meet you</strong> — saludos, presentaciones y datos personales.</li>
<li><strong>My family</strong> — familia, posesión y relaciones personales.</li>
<li><strong>My day</strong> — rutinas, horarios y presente simple.</li>
<li><strong>Food and shopping</strong> — comida, pedidos, cantidades y precios.</li>
<li><strong>Places and directions</strong> — lugares, ubicación y direcciones.</li>
<li><strong>I can… and my free time</strong> — habilidades, pasatiempos e invitaciones.</li>
</ol>
<h3>Cómo estudiar cada unidad</h3>
<ol>
<li>Lee los objetivos y el vocabulario.</li>
<li>Estudia las estructuras gramaticales y lee en voz alta los ejemplos.</li>
<li>Lee los diálogos y escucha los seis audios de práctica integrados. Primero escucha sin mirar el texto; después repite las frases en voz alta.</li>
<li>Resuelve los ejercicios antes de abrir la clave de respuestas.</li>
<li>Revisa tus errores y completa la tarea personal de escritura o pronunciación.</li>
</ol>
<h3>Ruta sugerida</h3>
<p>El índice curricular organiza seis unidades para A1. Puedes recorrer una unidad por semana y distribuir el trabajo entre vocabulario/gramática, lectura, práctica oral y escrita y repaso.</p>
<h3>Alcance del piloto</h3>
<p><strong>Este es un curso piloto de autoestudio.</strong> Cada unidad incluye una lección, un audio sintético de práctica, un cuestionario autocorregible, una entrega de Writing con retroalimentación docente y una página de Speaking para practicar en voz alta. Las páginas de práctica no se califican ni reciben grabaciones. La evaluación oral final sí requiere una grabación de audio entregada en Moodle; un docente la escucha y califica asincrónicamente mediante una rúbrica. No hace falta conectarse en directo. Las entregas de Writing también requieren revisión humana y no equivalen por sí solas a aprobación académica. Los umbrales y las reglas de certificación están sujetos a aprobación institucional. Los audios sintéticos son recursos de práctica, no una prueba estandarizada ni una certificación externa.</p>
HTML,
    ],
    1 => [
        'section' => 'A1.1 — Hello! Nice to meet you',
        'idnumber' => 'UDO-ENG-A1-U01',
        'name' => 'Unidad 1 — Hello! Nice to meet you',
        'intro' => 'Saludar, presentarse y compartir datos personales.',
        'html' => <<<'HTML'
<h2>Unit 1 — Hello! Nice to meet you</h2>
<p><strong>Tiempo guiado de referencia:</strong> 35 minutos. <strong>Destrezas:</strong> Listening, Reading, Writing y Speaking.</p>
<h3>Objetivos</h3>
<p>Al terminar podrás saludar y despedirte; decir tu nombre, país, edad y ocupación usando <em>to be</em>; deletrear tu nombre; decir números del 0 al 20; y comprender un formulario sencillo con datos personales.</p>
<h3>Vocabulario</h3>
<table><thead><tr><th>English</th><th>Español</th><th>Example</th></tr></thead><tbody>
<tr><td>hello / goodbye</td><td>hola / adiós</td><td>Hello, I'm Ana.</td></tr>
<tr><td>name / surname</td><td>nombre / apellido</td><td>My name is Carlos. My surname is Lopez.</td></tr>
<tr><td>country / city</td><td>país / ciudad</td><td>I'm from Colombia.</td></tr>
<tr><td>student / teacher</td><td>estudiante / profesor(a)</td><td>She is a student.</td></tr>
<tr><td>please / thank you / sorry</td><td>por favor / gracias / perdón</td><td>Thank you very much.</td></tr>
<tr><td>fine / spell</td><td>bien / deletrear</td><td>How do you spell it?</td></tr>
<tr><td>phone number</td><td>número de teléfono</td><td>What's your phone number?</td></tr>
</tbody></table>
<h3>Números del 0 al 20</h3>
<p><strong>zero, one, two, three, four, five, six, seven, eight, nine, ten, eleven, twelve, thirteen, fourteen, fifteen, sixteen, seventeen, eighteen, nineteen, twenty.</strong></p>
<h3>Gramática: el verbo <em>to be</em></h3>
<table><thead><tr><th>Subject</th><th>Affirmative</th><th>Negative</th><th>Question</th></tr></thead><tbody>
<tr><td>I</td><td>I am (I'm)</td><td>I am not (I'm not)</td><td>Am I…?</td></tr>
<tr><td>You / We / They</td><td>You are (you're)</td><td>You are not (aren't)</td><td>Are you…?</td></tr>
<tr><td>He / She / It</td><td>He is (he's)</td><td>He is not (isn't)</td><td>Is he…?</td></tr>
</tbody></table>
<p>Examples: <em>I'm Daniel. I'm from Colombia. She isn't a teacher. She's a student. Are you from Peru? Yes, I am. / No, I'm not.</em></p>
<p>Questions: <em>What's your name? Where are you from? How old are you?</em> La edad se dice con <em>to be</em>: <strong>I am 25 years old</strong>, no “I have 25 years”. Para ocupaciones usa <em>a/an</em>: <strong>I am a student</strong>.</p>
<h3>Dialogue — Meeting a new classmate</h3>
<p><em>Guion de práctica: léelo dos veces y después repite las frases en voz alta.</em></p>
<blockquote><p>A: Hello! I'm Sara. What's your name?<br>B: Hi, Sara. My name is Tom. Nice to meet you.<br>A: Nice to meet you, too. Where are you from?<br>B: I'm from Canada. And you?<br>A: I'm from Colombia. I'm a student.<br>B: I'm a teacher. How do you spell your name?<br>A: S-A-R-A.</p></blockquote>
<h3>Reading — Lena's profile</h3>
<blockquote><p>Hi! My name is Lena Fischer. I am 22 years old. I am from Germany, but I am in London now. I am a student. My teacher is Mr Brown. He is from Scotland.</p></blockquote>
<h3>Practice</h3>
<ol><li>Complete: We ___ friends. (is / am / are)</li><li>Complete: He ___ a doctor. (is / am / are)</li><li>Put in order: from / I / Colombia / am.</li><li>Write three sentences: your name, where you are from, and whether you are a student or work.</li><li>Spell your first name in English.</li></ol>
<details><summary><strong>Check your answers</strong></summary><ol><li>are</li><li>is</li><li>I am from Colombia.</li><li>Respuesta personal; revisa que uses “I am…”.</li><li>Respuesta personal, letra por letra.</li></ol></details>
<h3>Speaking and writing task</h3>
<p>Entrega tu texto de presentación en <strong>Writing — Unit 1: My introduction</strong>. Después abre <strong>Speaking practice — Unit 1: Meet me</strong> y practica en voz alta durante 30–45 segundos. Puedes grabarte de forma privada en tu dispositivo para escucharte, pero no subas grabaciones a Moodle en este piloto. Esta práctica no se califica. La evaluación oral final es una actividad independiente: sube un audio a Moodle para revisión docente asincrónica.</p>
HTML,
    ],
    2 => [
        'section' => 'A1.2 — My family',
        'idnumber' => 'UDO-ENG-A1-U02',
        'name' => 'Unidad 2 — My family',
        'intro' => 'Miembros de la familia, posesivos, plurales y have/has.',
        'html' => <<<'HTML'
<h2>Unit 2 — My family</h2>
<p><strong>Tiempo guiado de referencia:</strong> 35 minutos. <strong>Destrezas:</strong> Listening, Reading, Writing y Speaking.</p>
<h3>Objetivos</h3>
<p>Al terminar podrás nombrar miembros de la familia; usar adjetivos posesivos (<em>my, your, his, her, our, their</em>) y el posesivo <em>'s</em>; formar plurales; usar <em>a/an</em> y <em>have/has</em>; y distinguir True, False y Not Given en una lectura.</p>
<h3>Vocabulario</h3>
<table><thead><tr><th>English</th><th>Español</th><th>Example</th></tr></thead><tbody>
<tr><td>mother / father</td><td>madre / padre</td><td>My mother is a nurse.</td></tr>
<tr><td>brother / sister</td><td>hermano / hermana</td><td>I have one brother.</td></tr>
<tr><td>parents / children</td><td>padres / hijos</td><td>My parents are at home.</td></tr>
<tr><td>son / daughter</td><td>hijo / hija</td><td>Their daughter is a student.</td></tr>
<tr><td>husband / wife</td><td>esposo / esposa</td><td>Her husband is a driver.</td></tr>
<tr><td>friend / married</td><td>amigo(a) / casado(a)</td><td>Anna is my friend.</td></tr>
<tr><td>family / grandfather</td><td>familia / abuelo</td><td>I have a big family.</td></tr>
</tbody></table>
<h3>Gramática: posesivos y have/has</h3>
<table><thead><tr><th>Subject</th><th>Possessive</th><th>Affirmative</th><th>Negative</th><th>Question</th></tr></thead><tbody>
<tr><td>I</td><td>my</td><td>I have</td><td>I don't have</td><td>Do I have…?</td></tr>
<tr><td>You</td><td>your</td><td>You have</td><td>You don't have</td><td>Do you have…?</td></tr>
<tr><td>He / She</td><td>his / her</td><td>He / She has</td><td>He / She doesn't have</td><td>Does she have…?</td></tr>
<tr><td>We / They</td><td>our / their</td><td>We / They have</td><td>We / They don't have</td><td>Do they have…?</td></tr>
</tbody></table>
<ul><li><strong>Possessive 's:</strong> <em>Maria's mother</em> = la madre de María.</li><li><strong>Plurals:</strong> sister → sisters; watch → watches; child → children; man → men; woman → women.</li><li><strong>a/an:</strong> <em>an</em> antes de sonido vocal (<em>an engineer</em>); <em>a</em> antes de sonido consonante (<em>a doctor</em>).</li></ul>
<p>Examples: <em>My parents have two sons. She has a brother. This is Tom's sister, Anna.</em></p>
<h3>Dialogue — Daniel's family photo</h3>
<blockquote><p>A: Is this your family, Daniel?<br>B: Yes. This is my mother, Rosa, and this is my father, Luis.<br>A: Do you have brothers or sisters?<br>B: I have one brother and two sisters. My brother is twenty.<br>A: And who is this man?<br>B: He is my grandfather. He is seventy years old.</p></blockquote>
<h3>Reading — My family</h3>
<blockquote><p>My name is Emma. I have a small family. My father is a bus driver and my mother is a nurse. I have one brother, Jack. He is married and he has two children. Their names are Lily and Max. We have lunch together on Sundays.</p></blockquote>
<h3>Remember</h3>
<p><em>His</em> = de él; <em>her</em> = de ella; <em>their</em> = de ellos. <em>Parents</em> significa padres, no parientes; “relatives” significa parientes. Use <em>she has</em>, not “she have”.</p>
<h3>Practice</h3>
<ol><li>Tom is here. This is ___ sister. (his / her / my)</li><li>Anna and Leo are married. ___ children are small. (Their / His / Our)</li><li>Write the plural of “child”.</li><li>Complete: She ___ two sisters. (have / has)</li><li>Complete: He is ___ engineer. (a / an)</li><li>Write four sentences about a family. You may invent the people and details.</li></ol>
<details><summary><strong>Check your answers</strong></summary><ol><li>his</li><li>Their</li><li>children</li><li>has</li><li>an</li><li>Respuesta personal; revisa los posesivos y have/has.</li></ol></details>
<h3>Reading strategy — True / False / Not Given</h3>
<p><strong>True:</strong> el texto lo afirma. <strong>False:</strong> el texto afirma lo contrario. <strong>Not Given:</strong> el texto no proporciona esa información. No completes con lo que sabes del mundo; usa solamente el texto.</p>
HTML,
    ],
    3 => [
        'section' => 'A1.3 — My day',
        'idnumber' => 'UDO-ENG-A1-U03',
        'name' => 'Unidad 3 — My day',
        'intro' => 'Rutinas, días de la semana, horas y presente simple.',
        'html' => <<<'HTML'
<h2>Unit 3 — My day</h2>
<p><strong>Tiempo guiado de referencia:</strong> 35 minutos. <strong>Destrezas:</strong> Listening, Reading, Writing y Speaking.</p>
<h3>Objetivos</h3>
<p>Al terminar podrás hablar de tu rutina con el <em>present simple</em>; decir la hora y los días de la semana; formar preguntas y negativas con <em>do/does</em>; y comprender horas y datos de un horario.</p>
<h3>Vocabulario</h3>
<table><thead><tr><th>English</th><th>Español</th><th>Example</th></tr></thead><tbody>
<tr><td>wake up / get up</td><td>despertarse / levantarse</td><td>I wake up at six.</td></tr>
<tr><td>breakfast / lunch / dinner</td><td>desayuno / almuerzo / cena</td><td>We have lunch at noon.</td></tr>
<tr><td>start / finish</td><td>empezar / terminar</td><td>Class starts at nine.</td></tr>
<tr><td>work / study / sleep</td><td>trabajar / estudiar / dormir</td><td>I study English.</td></tr>
<tr><td>every day</td><td>todos los días</td><td>I walk every day.</td></tr>
<tr><td>morning / evening</td><td>mañana / tarde-noche</td><td>I study in the morning.</td></tr>
<tr><td>o'clock</td><td>en punto</td><td>It's seven o'clock.</td></tr>
</tbody></table>
<h3>La hora y los días</h3>
<table><thead><tr><th>Time</th><th>Expression</th><th>Days</th></tr></thead><tbody>
<tr><td>7:00</td><td>seven o'clock</td><td>Monday, Tuesday, Wednesday</td></tr>
<tr><td>7:15</td><td>quarter past seven</td><td>Thursday, Friday</td></tr>
<tr><td>7:30</td><td>half past seven</td><td>Saturday, Sunday (weekend)</td></tr>
<tr><td>7:45</td><td>quarter to eight</td><td>Use “on” with days: on Monday</td></tr>
</tbody></table>
<h3>Gramática: present simple</h3>
<p>El <em>present simple</em> expresa hábitos y rutinas. Con <em>he/she/it</em> el verbo normalmente lleva <strong>-s</strong>: <em>works, gets up</em>.</p>
<table><thead><tr><th>Type</th><th>I / You / We / They</th><th>He / She / It</th></tr></thead><tbody>
<tr><td>Affirmative</td><td>I work</td><td>She works</td></tr>
<tr><td>Negative</td><td>I don't work</td><td>She doesn't work</td></tr>
<tr><td>Question</td><td>Do you work?</td><td>Does she work?</td></tr>
<tr><td>Short answer</td><td>Yes, I do. / No, I don't.</td><td>Yes, she does. / No, she doesn't.</td></tr>
</tbody></table>
<p>Después de <em>does</em> y <em>doesn't</em>, el verbo vuelve a su forma base: <strong>She doesn't work</strong>, no “She doesn't works”. Usa <em>at</em> con la hora y <em>in</em> con una parte del día: <em>at 8:00; in the morning</em>.</p>
<h3>Dialogue — A normal day</h3>
<blockquote><p>A: What time do you get up, Mia?<br>B: I get up at six thirty. I have breakfast at seven. I start work at eight.<br>A: Do you work on Saturday?<br>B: No, I don't. I study English on Saturday.<br>A: Does your brother work?<br>B: Yes, he does. He works in a hotel.</p></blockquote>
<h3>Reading — Ben's Monday</h3>
<blockquote><p>Ben is a baker. He gets up at four o'clock. He starts work at five and finishes at one. He has lunch at home. In the evening he watches television. He goes to bed at nine because he wakes up very early.</p></blockquote>
<h3>Practice</h3>
<ol><li>She ___ at seven. (get up / gets up)</li><li>I ___ work on Sunday. (don't / doesn't)</li><li>Complete: He ___ (work) in a bank.</li><li>Complete: ___ she study at night?</li><li>8:30 is “half past eight” or “quarter to eight”?</li><li>Write five sentences about your day. Use at least two times.</li></ol>
<details><summary><strong>Check your answers</strong></summary><ol><li>gets up</li><li>don't</li><li>works</li><li>Does</li><li>half past eight</li><li>Respuesta personal; revisa la -s de he/she/it.</li></ol></details>
<p><strong>Pronunciation:</strong> al inicio de <em>study, school, start</em>, empieza directamente con /s/ + consonante; no agregues una “e” al principio.</p>
HTML,
    ],
    4 => [
        'section' => 'A1.4 — Food and shopping',
        'idnumber' => 'UDO-ENG-A1-U04',
        'name' => 'Unidad 4 — Food and shopping',
        'intro' => 'Pedir comida y bebida, cantidades y precios.',
        'html' => <<<'HTML'
<h2>Unit 4 — Food and shopping</h2>
<p><strong>Tiempo guiado de referencia:</strong> 35 minutos. <strong>Destrezas:</strong> Listening, Reading, Writing y Speaking.</p>
<h3>Objetivos</h3>
<p>Al terminar podrás pedir comida y bebida con <em>Can I have…?</em>; usar <em>a/an/some</em> y <em>how much/how many</em>; entender precios y números hasta 100; y reconocer datos de precio en un diálogo.</p>
<h3>Vocabulario</h3>
<table><thead><tr><th>English</th><th>Español</th><th>Example</th></tr></thead><tbody>
<tr><td>coffee / tea / water</td><td>café / té / agua</td><td>I'd like a coffee.</td></tr>
<tr><td>bread / cheese</td><td>pan / queso</td><td>We buy bread every day.</td></tr>
<tr><td>chicken / rice</td><td>pollo / arroz</td><td>Chicken and rice, please.</td></tr>
<tr><td>apple / milk</td><td>manzana / leche</td><td>I have an apple.</td></tr>
<tr><td>menu / price / pay</td><td>menú / precio / pagar</td><td>Can I see the menu? How much is it?</td></tr>
</tbody></table>
<h3>Gramática: contables e incontables</h3>
<table><thead><tr><th>Type</th><th>Affirmative</th><th>Question</th><th>Example</th></tr></thead><tbody>
<tr><td>Countable singular</td><td>a / an</td><td>How many…?</td><td>an apple</td></tr>
<tr><td>Countable plural</td><td>some</td><td>How many…?</td><td>some apples</td></tr>
<tr><td>Uncountable</td><td>some</td><td>How much…?</td><td>some water</td></tr>
<tr><td>Polite request</td><td>Can I have…?</td><td>Can I have some water?</td><td>Can I have a coffee, please?</td></tr>
</tbody></table>
<p><em>Bread, water, milk</em> y <em>rice</em> son incontables en estos ejemplos: usa <em>some bread</em> o <em>a glass of water</em>. Para pedir de forma cortés, usa <em>Can I have…?</em> o <em>I'd like…</em>.</p>
<h3>Dialogue — At the café</h3>
<blockquote><p>A: Hello. Can I help you?<br>B: Yes, can I have a coffee and a cheese sandwich, please?<br>A: Anything else?<br>B: A glass of water, please. How much is it?<br>A: It's seven dollars fifty.<br>B: Here you are.<br>A: Thank you.</p></blockquote>
<h3>Reading — Café Sol menu</h3>
<blockquote><p>Café Sol is open every day. Coffee costs three dollars. Tea costs two dollars. A cheese sandwich is five dollars. We have fresh bread and apple juice. Water is free.</p></blockquote>
<h3>Practice</h3>
<ol><li>I'd like ___ apple. (a / an / some)</li><li>How ___ milk do you want? (much / many)</li><li>Complete: Can I have ___ water, please?</li><li>Put in order: much / is / how / it.</li><li>How do you say 90 in English?</li><li>Write a short café order with one drink and one food.</li></ol>
<details><summary><strong>Check your answers</strong></summary><ol><li>an</li><li>much</li><li>some</li><li>How much is it?</li><li>ninety</li><li>Respuesta personal; usa “Can I have… please?”.</li></ol></details>
<p><strong>Pronunciation:</strong> distingue /tʃ/ (como “ch” de chico) y /ʃ/ (sonido “sh”): <em>cheap/sheep, chair/share, watch/wash</em>. También diferencia <em>thirteen</em> (13) y <em>thirty</em> (30).</p>
HTML,
    ],
    5 => [
        'section' => 'A1.5 — Places and directions',
        'idnumber' => 'UDO-ENG-A1-U05',
        'name' => 'Unidad 5 — Places and directions',
        'intro' => 'Lugares de la ciudad, ubicación y direcciones.',
        'html' => <<<'HTML'
<h2>Unit 5 — Places and directions</h2>
<p><strong>Tiempo guiado de referencia:</strong> 35 minutos. <strong>Destrezas:</strong> Listening, Reading, Writing y Speaking.</p>
<h3>Objetivos</h3>
<p>Al terminar podrás decir qué hay en una ciudad con <em>there is/there are</em>; usar preposiciones de lugar; pedir y dar direcciones con imperativos; y seguir un mapa sencillo.</p>
<h3>Vocabulario</h3>
<table><thead><tr><th>English</th><th>Español</th><th>Example</th></tr></thead><tbody>
<tr><td>bank / station</td><td>banco / estación</td><td>The bank is on Main Street.</td></tr>
<tr><td>library / park</td><td>biblioteca / parque</td><td>The library is near.</td></tr>
<tr><td>hospital / supermarket</td><td>hospital / supermercado</td><td>The supermarket is open.</td></tr>
<tr><td>street / corner</td><td>calle / esquina</td><td>Turn left at the corner.</td></tr>
<tr><td>left / right / straight</td><td>izquierda / derecha / recto</td><td>Go straight. Turn right.</td></tr>
<tr><td>near / next to / between / opposite</td><td>cerca / al lado / entre / enfrente</td><td>The bank is next to the library.</td></tr>
</tbody></table>
<h3>Gramática: there is / there are</h3>
<table><thead><tr><th>Form</th><th>Singular</th><th>Plural</th></tr></thead><tbody>
<tr><td>Affirmative</td><td>There is a park.</td><td>There are two banks.</td></tr>
<tr><td>Negative</td><td>There isn't a hotel.</td><td>There aren't any shops.</td></tr>
<tr><td>Question</td><td>Is there a bank?</td><td>Are there any parks?</td></tr>
</tbody></table>
<p>Prepositions: <em>next to, between, opposite, in front of, behind</em>. Imperatives for directions: <em>Go straight. Turn left at the corner. Take the second street on the right.</em></p>
<p>Useful questions: <em>Excuse me, where is the station?</em> / <em>How do I get to the library?</em></p>
<h3>Dialogue — Asking for directions</h3>
<blockquote><p>A: Excuse me. Is there a library near here?<br>B: Yes. Go straight on this street. Turn left at the corner. The library is next to the bank.<br>A: Thank you. Is there a supermarket too?<br>B: Yes, there is. It's between the park and the station.</p></blockquote>
<h3>Reading — My town</h3>
<blockquote><p>My town is small. There is a big park near the station. There are two banks and one library in the main street. There isn't a hospital, but there is a clinic. The supermarket is opposite the park.</p></blockquote>
<h3>Practice</h3>
<ol><li>___ a park near here. (There is / There are)</li><li>There ___ two banks in my street. (is / are)</li><li>Complete: ___ there a hospital? (Is / Are)</li><li>Put in order: left / turn / the corner / at.</li><li>Translate: next to, opposite, straight.</li><li>Describe your neighbourhood using “There is…”, “There are…” and “next to”.</li></ol>
<details><summary><strong>Check your answers</strong></summary><ol><li>There is</li><li>are</li><li>Is</li><li>Turn left at the corner.</li><li>al lado de; enfrente; recto.</li><li>Respuesta personal; diferencia singular y plural.</li></ol></details>
<p><strong>Listening strategy:</strong> para seguir direcciones en un mapa, escucha palabras clave: <em>next to, opposite, between, turn left/right</em>. Sigue el recorrido paso a paso y no inventes información que el diálogo no proporciona.</p>
HTML,
    ],
    6 => [
        'section' => 'A1.6 — I can… and my free time',
        'idnumber' => 'UDO-ENG-A1-U06',
        'name' => 'Unidad 6 — I can… and my free time',
        'intro' => 'Habilidades, pasatiempos e invitaciones sencillas.',
        'html' => <<<'HTML'
<h2>Unit 6 — I can… and my free time</h2>
<p><strong>Tiempo guiado de referencia:</strong> 35 minutos. <strong>Destrezas:</strong> Listening, Reading, Writing y Speaking.</p>
<h3>Objetivos</h3>
<p>Al terminar podrás decir lo que puedes y no puedes hacer con <em>can/can't</em>; hablar de tus pasatiempos con <em>like/love + -ing</em>; escribir una invitación de 3–5 frases; y comprender un plan sencillo para el fin de semana.</p>
<h3>Vocabulario</h3>
<table><thead><tr><th>English</th><th>Español</th><th>Example</th></tr></thead><tbody>
<tr><td>swim / cook / drive</td><td>nadar / cocinar / conducir</td><td>I can swim.</td></tr>
<tr><td>sing / dance</td><td>cantar / bailar</td><td>I like singing. They love dancing.</td></tr>
<tr><td>read / music</td><td>leer / música</td><td>I read in bed. I listen to music.</td></tr>
<tr><td>football / movie</td><td>fútbol / película</td><td>We play football. Let's watch a movie.</td></tr>
<tr><td>weekend / invite / free time</td><td>fin de semana / invitar / tiempo libre</td><td>Are you free at the weekend?</td></tr>
</tbody></table>
<h3>Gramática: can / can't</h3>
<table><thead><tr><th>Type</th><th>Example</th></tr></thead><tbody>
<tr><td>Affirmative</td><td>I can swim. She can sing.</td></tr>
<tr><td>Negative</td><td>I can't (cannot) drive.</td></tr>
<tr><td>Question</td><td>Can you cook?</td></tr>
<tr><td>Short answer</td><td>Yes, I can. / No, I can't.</td></tr>
</tbody></table>
<p><em>Can</em> es igual para todas las personas. Después de <em>can</em> no uses <em>to</em> ni <em>-s</em>: <strong>She can swim</strong>, no “She can to swim” ni “She cans”.</p>
<p><strong>Like / love + -ing:</strong> <em>I like swimming. She loves reading.</em> Para invitar: <em>Do you want to watch a movie on Saturday? Let's meet at 6.</em></p>
<h3>Dialogue — Weekend plans</h3>
<blockquote><p>A: What do you do in your free time, Alex?<br>B: I like playing football and listening to music. I can't sing, but I can dance.<br>A: Do you want to watch a movie on Saturday?<br>B: Yes, great! What time?<br>A: At seven o'clock.</p></blockquote>
<h3>Reading — A message from Sam</h3>
<blockquote><p>Hi Nina! This is Sam. I can cook and I love music. This Saturday I have a small party at my house. Can you come at six o'clock? You can bring a friend. Please write back.</p></blockquote>
<h3>Practice</h3>
<ol><li>She ___ swim very well. (can / cans / can to)</li><li>I ___ drive. I don't have a licence. (can / can't)</li><li>Complete: ___ you cook? Yes, I can.</li><li>Put in order: swimming / likes / she.</li><li>Which word means “invitar”: invite / weekend / read?</li><li>Write an invitation of 3–5 sentences. Include greeting, activity, day/time and farewell.</li></ol>
<details><summary><strong>Check your answers</strong></summary><ol><li>can</li><li>can't</li><li>Can</li><li>She likes swimming.</li><li>invite</li><li>Respuesta personal; usa can/Let's de manera correcta.</li></ol></details>
<p><strong>Writing and Speaking:</strong> entrega una invitación escrita en <strong>Writing — Unit 6: An invitation</strong>. Después abre <strong>Speaking practice — Unit 6: My free time</strong> y practica en voz alta durante 45–60 segundos. Puedes grabarte solo para escucharte, pero no subas grabaciones a Moodle en este piloto. La página de práctica no se califica. La evaluación oral final es una actividad independiente: sube un audio a Moodle para revisión docente asincrónica.</p>
HTML,
    ],
    7 => [
        'section' => 'Autoevaluación y cierre A1',
        'idnumber' => 'UDO-ENG-A1-CHECK',
        'name' => 'Autoevaluación — preparación para el logro A1',
        'intro' => 'Revisa si puedes aplicar lo trabajado en las seis unidades.',
        'html' => <<<'HTML'
<h2>A1 — Autoevaluación y cierre</h2>
<p>Marca cada objetivo cuando puedas demostrarlo sin mirar la lección.</p>
<ul>
<li>Puedo saludar, despedirme y presentarme con datos personales.</li>
<li>Puedo usar <em>am / is / are</em> en afirmaciones, negativas y preguntas.</li>
<li>Puedo hablar de mi familia con <em>my, your, his, her, our, their</em> y <em>have/has</em>.</li>
<li>Puedo describir mi rutina con <em>present simple</em>, días y horas.</li>
<li>Puedo pedir comida y preguntar precios con <em>Can I have…?</em>, <em>some</em>, <em>how much</em> y <em>how many</em>.</li>
<li>Puedo describir lugares y dar direcciones con <em>there is/are</em> y preposiciones.</li>
<li>Puedo hablar de habilidades y pasatiempos con <em>can/can't</em> y <em>like/love + -ing</em>.</li>
<li>Puedo escribir una presentación breve y una invitación de 3–5 frases.</li>
</ul>
<h3>Actividad integradora personal</h3>
<ol>
<li>Escribe una presentación de 30–45 palabras.</li>
<li>Describe una familia imaginaria con cuatro frases.</li>
<li>Escribe tres frases sobre tu rutina con horas.</li>
<li>Escribe un pedido en un café y pregunta cuánto cuesta.</li>
<li>Describe cómo llegar desde una estación a una biblioteca.</li>
<li>Escribe una invitación para el fin de semana.</li>
</ol>
<h3>Estado de las evaluaciones</h3>
<p>El curso incluye seis cuestionarios autocorregibles de unidad y evaluaciones integradoras en Moodle. Las tareas de Writing reciben revisión docente; las páginas de Speaking son de práctica oral personal y no recogen grabaciones. La evaluación oral final se entrega como archivo de audio y recibe revisión docente asincrónica mediante rúbrica, sin requerir sesión en vivo. Estas evaluaciones siguen siendo formativas y no constituyen por sí solas una acreditación ni una certificación externa.</p>
<p>El umbral curricular de referencia y las condiciones para la prueba A1 necesitan cierre de control de calidad y aprobación institucional antes de usarse como evaluación final. Esta página no asigna nota final ni emite certificados.</p>
<h3>Listening y Speaking</h3>
<p>El curso contiene seis audios de práctica con voz sintética en inglés estadounidense lento, alojados en Moodle. Son recursos de entrenamiento auditivo, no una prueba estandarizada ni una medición validada de Listening. Las seis páginas de Speaking permiten practicar oralmente sin subir grabaciones al campus. La evaluación oral final se presenta en un archivo de audio independiente que el docente califica asincrónicamente en Moodle; no requiere entrevista en directo.</p>
HTML,
    ],
];


/* Apply idempotent corrections to existing A1 content without replacing learner work. */
$existingsectionupdates = 0;
foreach ($DB->get_records('course_sections', ['course' => $englishcourse->id]) as $existingsection) {
    $updatedsectiontext = str_ireplace(
        'Universidad Masónica Virtual',
        'Universidad del Oriente',
        (string)$existingsection->summary
    );
    if ($updatedsectiontext !== (string)$existingsection->summary) {
        $existingsection->summary = $updatedsectiontext;
        $existingsection->timemodified = time();
        $DB->update_record('course_sections', $existingsection);
        $existingsectionupdates++;
    }
}
require_once(__DIR__ . '/udo-english-a1-audio.php');

$existingpageupdates = 0;
$oldassessment = 'El currículo A1 dispone de un banco de práctica y un banco de evaluación final en archivos de trabajo. No se han importado aquí como cuestionarios Moodle ni se ha completado su revisión y aceptación en la instancia UDO. Por eso, esta sección es una autoevaluación formativa y no una prueba oficial de logro.';
$newassessment = 'El curso incluye seis cuestionarios autocorregibles de unidad y evaluaciones integradoras en Moodle. Las tareas de Writing reciben revisión docente; las páginas de Speaking son de práctica oral personal y no recogen grabaciones. La evaluación oral final se entrega como audio y recibe calificación docente asincrónica en Moodle, sin sesión en directo. Estas evaluaciones siguen siendo formativas y no constituyen por sí solas una acreditación ni una certificación externa.';
$a1speakingcopyfixes = [
    "<p><strong>Este es un curso piloto de autoestudio.</strong> Las seis unidades incluyen lecciones escritas, diálogos de lectura y seis audios de práctica con voz sintética lenta. Cada unidad dispone de un cuestionario autocorregible y de dos actividades de entrega: Writing (texto) y Speaking (grabación de voz), revisadas por un docente mediante rúbricas formativas. La entrega registra evidencia, pero no equivale por sí sola a una aprobación académica; los criterios PASS, la validación CEFR y las reglas de acreditación requieren aprobación institucional. La prueba integradora actual es formativa y no es un examen IELTS/TOEFL ni una certificación externa. Este curso piloto no concede por sí mismo un certificado, título ni acreditación.</p>" => "<p><strong>Este es un curso piloto de autoestudio.</strong> Cada unidad incluye una lección, un audio sintético de práctica, un cuestionario autocorregible, una entrega de Writing con retroalimentación docente y una página de Speaking para practicar en voz alta. Las páginas de práctica no se califican ni reciben grabaciones. La evaluación oral final sí requiere una grabación de audio entregada en Moodle; un docente la escucha y califica asincrónicamente mediante una rúbrica. No hace falta conectarse en directo. Las entregas de Writing también requieren revisión humana y no equivalen por sí solas a aprobación académica. Los umbrales y las reglas de certificación están sujetos a aprobación institucional. Los audios sintéticos son recursos de práctica, no una prueba estandarizada ni una certificación externa.</p>",
    "<p>Entrega tu texto de presentación en la actividad <strong>Writing — Unit 1: My introduction</strong> y sube una grabación de 30–45 segundos en <strong>Speaking — Unit 1: Meet me</strong>. El docente revisará ambas evidencias con rúbricas formativas y comentarios. La entrega no se convierte automáticamente en una calificación aprobatoria.</p>" => "<p>Entrega tu texto de presentación en <strong>Writing — Unit 1: My introduction</strong>. Después abre <strong>Speaking practice — Unit 1: Meet me</strong> y practica en voz alta durante 30–45 segundos. Puedes grabarte de forma privada en tu dispositivo para escucharte, pero no subas grabaciones a Moodle en este piloto. Esta práctica no se califica. La evaluación oral final es una actividad independiente: sube un audio a Moodle para revisión docente asincrónica.</p>",
    "<p><strong>Writing and Speaking:</strong> entrega una invitación escrita en <strong>Writing — Unit 6: An invitation</strong> y una grabación de 45–60 segundos en <strong>Speaking — Unit 6: My free time</strong>. El docente revisará las evidencias con rúbricas formativas y comentarios. No se asigna un PASS institucional automático.</p>" => "<p><strong>Writing and Speaking:</strong> entrega una invitación escrita en <strong>Writing — Unit 6: An invitation</strong>. Después abre <strong>Speaking practice — Unit 6: My free time</strong> y practica en voz alta durante 45–60 segundos. Puedes grabarte solo para escucharte, pero no subas grabaciones a Moodle en este piloto. La página de práctica no se califica. La evaluación oral final es una actividad independiente: sube un audio a Moodle para revisión docente asincrónica.</p>",
    "<p>El curso contiene seis audios de práctica con voz sintética en inglés estadounidense lento, alojados en Moodle y probados en vista de estudiante. Son recursos de entrenamiento auditivo, no una prueba estandarizada ni una medición validada de Listening. Las entregas Speaking aceptan grabaciones de voz auténticas del estudiante y requieren revisión humana con la rúbrica formativa; no se califican automáticamente.</p>" => "<p>El curso contiene seis audios de práctica con voz sintética en inglés estadounidense lento, alojados en Moodle. Son recursos de entrenamiento auditivo, no una prueba estandarizada ni una medición validada de Listening. Las seis páginas de Speaking permiten practicar oralmente sin subir grabaciones al campus. La evaluación oral final se presenta en un archivo de audio independiente que el docente califica asincrónicamente en Moodle; no requiere entrevista en directo.</p>",
];

foreach ($unitpages as $unitpage) {
    $existingcm = $DB->get_record('course_modules', [
        'course' => $englishcourse->id,
        'idnumber' => $unitpage['idnumber'],
    ], 'id,instance', IGNORE_MISSING);
    if (!$existingcm) {
        continue;
    }
    $existingpage = $DB->get_record('page', [
        'id' => $existingcm->instance,
    ], 'id,intro,content', IGNORE_MISSING);
    if (!$existingpage) {
        continue;
    }
    if (udo_english_a1_page_has_historical_evidence($englishcourse, $existingcm)) {
        mtrace('udo: HOLD REVIEW — historical A1 lesson page content preserved; copy migration requires a versioned page; idnumber=' . $unitpage['idnumber'] . '.');
        continue;
    }
    $pagechanged = false;
    foreach (['intro', 'content'] as $field) {
        $updated = str_ireplace(
            'Universidad Masónica Virtual',
            'Universidad del Oriente',
            (string)$existingpage->{$field}
        );
        $updated = str_replace($oldassessment, $newassessment, $updated);
        foreach ($a1speakingcopyfixes as $oldcopy => $newcopy) {
            $updated = str_replace($oldcopy, $newcopy, $updated);
        }
        if ($updated !== (string)$existingpage->{$field}) {
            $existingpage->{$field} = $updated;
            $pagechanged = true;
        }
    }
    if ($pagechanged) {
        $DB->update_record('page', $existingpage);
        $existingpageupdates++;
    }
}
if ($existingsectionupdates > 0 || $existingpageupdates > 0) {
    rebuild_course_cache($englishcourse->id, true);
    mtrace('udo: A1 content migration applied; sections=' . $existingsectionupdates . '; pages=' . $existingpageupdates . '.');
}

course_create_sections_if_missing($englishcourse->id, [1, 2, 3, 4, 5, 6, 7]);
$englishsectionupdates = 0;

foreach ($unitpages as $sectionnumber => $unitpage) {
    $section = $DB->get_record('course_sections', [
        'course' => $englishcourse->id,
        'section' => $sectionnumber,
    ], '*', MUST_EXIST);

    $sectionchanged = false;
    if (trim((string)$section->name) === '' || ($sectionnumber === 0 && $section->name === 'General')) {
        $section->name = $unitpage['section'];
        $sectionchanged = true;
    }
    if (trim(strip_tags((string)$section->summary)) === '') {
        $section->summary = '<p>' . s($unitpage['intro']) . '</p>';
        $section->summaryformat = FORMAT_HTML;
        $sectionchanged = true;
    }
    if ($sectionchanged) {
        $section->timemodified = time();
        $DB->update_record('course_sections', $section);
        $englishsectionupdates++;
    }
}

/**
 * Require automatic completion on view for new/unused lesson pages only.
 * Existing module or course completion records are retained and sent for review.
 */
function udo_english_a1_ensure_lesson_view_completion(stdClass $course, stdClass $cm): bool {
    global $DB;

    $current = $DB->get_record('course_modules', ['id' => (int)$cm->id], '*', MUST_EXIST);
    if ((int)$current->completion === COMPLETION_TRACKING_AUTOMATIC
        && (int)$current->completionview === 1) {
        return true;
    }

    $historiccourse = $DB->record_exists('course_completions', ['course' => (int)$course->id]);
    $historicalmodule = $DB->record_exists('course_modules_completion', ['coursemoduleid' => (int)$cm->id]);
    if ($historiccourse || $historicalmodule) {
        mtrace('udo: HOLD REVIEW — lesson page view-completion policy preserved because historic course/module completion exists; idnumber=' . $current->idnumber);
        return false;
    }

    $DB->set_field('course_modules', 'completion', COMPLETION_TRACKING_AUTOMATIC, ['id' => (int)$cm->id]);
    $DB->set_field('course_modules', 'completionview', 1, ['id' => (int)$cm->id]);
    return true;
}

$englishcourse = get_course($englishcourse->id);
$PAGE->set_context(context_course::instance($englishcourse->id));
$englishpagemodule = $DB->get_record('modules', ['name' => 'page'], 'id', MUST_EXIST);
$englishpagescreated = 0;
$englishpageerrors = 0;

foreach ($unitpages as $sectionnumber => $unitpage) {
    $existingpagecm = $DB->get_record('course_modules', [
        'course' => $englishcourse->id,
        'idnumber' => $unitpage['idnumber'],
    ], '*', IGNORE_MISSING);
    if ($existingpagecm) {
        udo_english_a1_ensure_lesson_view_completion($englishcourse, $existingpagecm);
        continue;
    }

    $moduleinfo = (object)[
        'modulename' => 'page',
        'module' => (int)$englishpagemodule->id,
        'course' => (int)$englishcourse->id,
        'section' => (int)$sectionnumber,
        'name' => $unitpage['name'],
        'intro' => $unitpage['intro'],
        'introformat' => FORMAT_HTML,
        'content' => $unitpage['html'],
        'contentformat' => FORMAT_HTML,
        'display' => RESOURCELIB_DISPLAY_AUTO,
        'printintro' => 0,
        'printlastmodified' => 0,
        'revision' => 1,
        'legacyfiles' => 0,
        'visible' => 1,
        'visibleoncoursepage' => 1,
        'completion' => COMPLETION_TRACKING_AUTOMATIC,
        'completionview' => 1,
        'completionexpected' => 0,
        'cmidnumber' => $unitpage['idnumber'],
        'groupmode' => 0,
        'groupingid' => 0,
        'showdescription' => 0,
    ];

    try {
        add_moduleinfo($moduleinfo, $englishcourse);
        $englishpagescreated++;
    } catch (Throwable $e) {
        $englishpageerrors++;
        mtrace('udo: unable to create A1 page ' . $unitpage['idnumber'] . ': ' . $e->getMessage());
    }
}

if ($englishsectionupdates > 0 || $englishpagescreated > 0) {
    rebuild_course_cache($englishcourse->id, true);
}

// Enrol the existing site administrator as a student in this pilot so it appears
// on the administrator's Area personal page. Public self-enrolment stays disabled.
$englishadmin = $DB->get_record('user', [
    'username' => 'admin',
    'deleted' => 0,
], '*', IGNORE_MISSING);
$englishstudentroleid = $DB->get_field('role', 'id', ['shortname' => 'student'], IGNORE_MISSING);
$englishadminenrolled = false;

if ($englishadmin && $englishstudentroleid) {
    $manualplugin = enrol_get_plugin('manual');
    if ($manualplugin && enrol_is_enabled('manual')) {
        $manualinstance = $DB->get_record('enrol', [
            'courseid' => $englishcourse->id,
            'enrol' => 'manual',
        ], '*', IGNORE_MISSING);

        if (!$manualinstance) {
            $manualid = $manualplugin->add_instance($englishcourse, [
                'status' => ENROL_INSTANCE_ENABLED,
                'roleid' => $englishstudentroleid,
                'enrolperiod' => 0,
                'expirynotify' => 0,
                'notifyall' => 0,
                'expirythreshold' => DAYSECS,
                'customint1' => 0,
            ]);
            if ($manualid) {
                $manualinstance = $DB->get_record('enrol', ['id' => $manualid], '*', MUST_EXIST);
            }
        } else if ((int)$manualinstance->status !== ENROL_INSTANCE_ENABLED) {
            $manualinstance->status = ENROL_INSTANCE_ENABLED;
            $DB->update_record('enrol', $manualinstance);
        }

        if ($manualinstance) {
            $previoususer = $USER;
            $USER = $englishadmin;
            try {
                $manualplugin->enrol_user(
                    $manualinstance,
                    $englishadmin->id,
                    $englishstudentroleid,
                    0,
                    0,
                    ENROL_USER_ACTIVE
                );
                $englishadminenrolled = true;
            } catch (Throwable $e) {
                mtrace('udo: unable to enrol admin in A1 pilot: ' . $e->getMessage());
            } finally {
                $USER = $previoususer;
            }
        }
    }
}

mtrace('udo: English A1 pilot ' . ($englishcreated ? 'created' : ($englishmigrated ? 'migrated' : 'ensured'))
    . '; courseid=' . $englishcourse->id
    . '; pages created=' . $englishpagescreated
    . '; section updates=' . $englishsectionupdates
    . '; page errors=' . $englishpageerrors
    . '; admin enrolled=' . ($englishadminenrolled ? 'yes' : 'no') . '.');


// Add the six unit listening dialogues to Moodle's protected mod_page file areas.
require_once(__DIR__ . '/udo-english-a1-audio.php');
try {
    $audioresult = udo_english_a1_attach_listening_audio($englishcourse);
    mtrace('udo: A1 listening audio ensured; files created=' . $audioresult['filescreated']
        . '; pages updated=' . $audioresult['pagesupdated']
        . '; skipped=' . $audioresult['skipped'] . '.');
} catch (Throwable $e) {
    mtrace('udo: A1 listening audio attachment failed safely: ' . get_class($e) . ': ' . $e->getMessage());
}

// Make A1 a measurable self-study course with graded progression.
require_once(__DIR__ . '/udo-english-a1-assessments.php');
try {
    udo_english_build_a1_assessments($englishcourse);
} catch (Throwable $e) {
    mtrace('udo: A1 assessment builder failed safely: ' . get_class($e) . ': ' . $e->getMessage());
    mtrace($e->getTraceAsString());
}


// Add six Writing submissions with teacher rubrics and six Speaking self-practice pages; final oral achievement is submitted as audio for asynchronous teacher grading.
require_once(__DIR__ . '/udo-english-a1-open-assessments.php');
try {
    $openresult = udo_english_a1_build_open_assessments($englishcourse);
    mtrace('udo: A1 open evidence activities ensured; created=' . $openresult['created']
        . '; assignments=' . $openresult['assignments']
        . '; writing=' . $openresult['writing']
        . '; speaking=' . $openresult['speaking']
        . '; rubrics created=' . $openresult['rubricscreated']
        . '; legacy Speaking uploads retired=' . $openresult['legacySpeakingRetired']
        . '; new completion criteria=' . $openresult['newcriteria']
        . '; completion tracks submission only; no unapproved pass threshold applied.');
} catch (Throwable $e) {
    mtrace('udo: A1 open evidence builder failed safely: ' . get_class($e) . ': ' . $e->getMessage());
    mtrace($e->getTraceAsString());
}


// Build the source-aligned four-skills A1 achievement assessment after the
// formative unit quizzes and the six unit Writing activities have been ensured.
require_once(__DIR__ . '/udo-english-a1-final-assessment.php');
try {
    $finalskillresult = udo_english_a1_build_final_skill_assessment($englishcourse);
    mtrace('udo: A1 four-skills achievement assessment ensured; objective questions='
        . $finalskillresult['questions']
        . '; writing assignment=' . $finalskillresult['writingcmid']
        . '; Speaking audio assignment=' . $finalskillresult['speakingcmid']
        . '; new course completion criteria=' . $finalskillresult['criteriaadded']
        . '; integrity checks=' . $finalskillresult['verification']['passed'] . '/' . $finalskillresult['verification']['total']
        . '; asynchronous audio upload enabled; teacher grading required for open skills.');
} catch (Throwable $e) {
    mtrace('udo: A1 four-skills achievement assessment failed safely: ' . get_class($e) . ': ' . $e->getMessage());
    mtrace($e->getTraceAsString());
}


// Build the separate A2 pilot course after the shared A1 helpers are loaded.
// A2 stays explicitly formative while its official source package and academic
// approval are pending; this builder never issues certificates.
require_once(__DIR__ . '/udo-english-a2.php');
try {
    udo_english_a2_build_course();
} catch (Throwable $e) {
    mtrace('udo: A2 pilot builder failed safely: ' . get_class($e) . ': ' . $e->getMessage());
    mtrace($e->getTraceAsString());
}


// Build the separate B1 pilot course after the shared A1/A2 Moodle helpers are loaded.
// The B1 implementation is formative and does not issue certificates.
require_once(__DIR__ . '/udo-english-b1.php');
try {
    udo_english_b1_build_course();
} catch (Throwable $e) {
    mtrace('udo: B1 pilot builder failed safely: ' . get_class($e) . ': ' . $e->getMessage());
    mtrace($e->getTraceAsString());
}


// Build the separate B2 pilot course after the shared A1/A2/B1 helpers are loaded.
// B2 remains a formative pilot and does not issue a certificate.
require_once(__DIR__ . '/udo-english-b2.php');
try {
    udo_english_b2_build_course();
} catch (Throwable $e) {
    mtrace('udo: B2 pilot builder failed safely: ' . get_class($e) . ': ' . $e->getMessage());
    mtrace($e->getTraceAsString());
}


// Build the separate C1 pilot course after the shared A1–B2 helpers are loaded.
// The advanced level remains formative and does not issue institutional certificates.
require_once(__DIR__ . '/udo-english-c1.php');
try {
    udo_english_c1_build_course();
} catch (Throwable $e) {
    mtrace('udo: C1 pilot builder failed safely: ' . get_class($e) . ': ' . $e->getMessage());
    mtrace($e->getTraceAsString());
}


// Build the separate C2 pilot course after the shared A1–C1 helpers are loaded.
// C2 remains formative and does not issue institutional or external certificates.
require_once(__DIR__ . '/udo-english-c2.php');
try {
    udo_english_c2_build_course();
} catch (Throwable $e) {
    mtrace('udo: C2 pilot builder failed safely: ' . get_class($e) . ': ' . $e->getMessage());
    mtrace($e->getTraceAsString());
}

// Attach the supplemental locally generated A1-C2 listening and speaking-practice
// tracks after all six level builders have created their unit pages.
require_once(__DIR__ . '/udo-english-additional-audio.php');
try {
    $additionalAudio = umi_english_attach_supplemental_audio();
    $attachedcount = (int)$additionalAudio['tracksattached'] + (int)$additionalAudio['alreadyattached'];
    $accountedcount = $attachedcount + (int)$additionalAudio['held'];
    if ((int)$additionalAudio['expected'] !== 24
        || (int)$additionalAudio['skipped'] !== 0
        || $accountedcount !== (int)$additionalAudio['expected']) {
        throw new coding_exception(
            'Supplemental audio is incomplete: expected=' . (int)$additionalAudio['expected']
            . '; attached or already attached=' . $attachedcount
            . '; held for historical review=' . (int)$additionalAudio['held']
            . '; skipped due to errors=' . (int)$additionalAudio['skipped']
            . '. The setup must stop rather than silently publish missing required audio.'
        );
    }
    mtrace('udo: supplemental audio ensured; expected=' . $additionalAudio['expected']
        . '; attached=' . $additionalAudio['tracksattached']
        . '; already attached=' . $additionalAudio['alreadyattached']
        . '; held for historical review=' . $additionalAudio['held']
        . '; files created=' . $additionalAudio['filescreated']
        . '; pages updated=' . $additionalAudio['pagesupdated']
        . '; skipped due to errors=' . $additionalAudio['skipped']
        . '; formative practice only; no quiz or grade policy changed.');
} catch (Throwable $e) {
    mtrace('udo: supplemental audio attachment failed; setup aborted: ' . get_class($e) . ': ' . $e->getMessage());
    mtrace($e->getTraceAsString());
    throw $e;
}
