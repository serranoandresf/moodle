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
            . '<p>Contiene seis lecciones, diálogos escritos, seis audios de práctica con voz sintética, seis cuestionarios de unidad, una prueba integradora formativa y seis entregas de Writing con rúbricas y seis páginas de Speaking para práctica oral autónoma. Las páginas de Speaking no aceptan grabaciones. La evaluación oral final requiere observación en vivo por un docente; las entregas de Writing registran evidencia y requieren revisión humana.</p>'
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
            "seis entregas de Writing con rúbricas y seis páginas de Speaking para práctica oral autónoma. Las páginas de Speaking no aceptan grabaciones. La evaluación oral final requiere observación en vivo por un docente; las entregas de Writing registran evidencia y requieren revisión humana.",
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
<p><strong>Este es un curso piloto de autoestudio.</strong> Cada unidad incluye una lección, un audio sintético de práctica, un cuestionario autocorregible, una entrega de Writing con retroalimentación docente y una página de Speaking para practicar en voz alta. Las páginas de Speaking no reciben grabaciones. La evaluación oral de cierre se realiza mediante observación en vivo por un docente. Las entregas de Writing requieren revisión humana y no equivalen por sí solas a aprobación académica. Los umbrales y las reglas de certificación están sujetos a aprobación institucional. Los audios sintéticos son recursos de práctica, no una prueba estandarizada ni una certificación externa.</p>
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
<p>Entrega tu texto de presentación en <strong>Writing — Unit 1: My introduction</strong>. Después abre <strong>Speaking practice — Unit 1: Meet me</strong> y practica en voz alta durante 30–45 segundos. Puedes grabarte de forma privada en tu dispositivo para escucharte, pero no subas grabaciones a Moodle en este piloto. Esta práctica no se califica; la evaluación oral de cierre requiere observación en vivo por un docente.</p>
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
<blockquote><p>A: Hello. Can I help you?<br>B: Yes, can I have a coffee and a cheese sandwich, please?<br>A: Anything else?<br>B: A glass of water, please. How much is it?<br>A: It's eight dollars.<br>B: Here you are.<br>A: Thank you.</p></blockquote>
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
<p><strong>Writing and Speaking:</strong> entrega una invitación escrita en <strong>Writing — Unit 6: An invitation</strong>. Después abre <strong>Speaking practice — Unit 6: My free time</strong> y practica en voz alta durante 45–60 segundos. Puedes grabarte solo para escucharte, pero no subas grabaciones a Moodle en este piloto. La página de práctica no se califica; la evaluación oral de cierre requiere observación en vivo por un docente.</p>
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
<p>El curso incluye seis cuestionarios autocorregibles de unidad y evaluaciones integradoras en Moodle. Las tareas de Writing reciben revisión docente; las páginas de Speaking son de práctica oral personal y no recogen grabaciones. La evaluación oral final requiere observación en vivo por un docente. Estas evaluaciones siguen siendo formativas y no constituyen por sí solas una acreditación ni una certificación externa.</p>
<p>El umbral curricular de referencia y las condiciones para la prueba A1 necesitan cierre de control de calidad y aprobación institucional antes de usarse como evaluación final. Esta página no asigna nota final ni emite certificados.</p>
<h3>Listening y Speaking</h3>
<p>El curso contiene seis audios de práctica con voz sintética en inglés estadounidense lento, alojados en Moodle. Son recursos de entrenamiento auditivo, no una prueba estandarizada ni una medición validada de Listening. Las seis páginas de Speaking permiten practicar oralmente sin subir grabaciones al campus. La evaluación oral de cierre exige una observación en vivo por un docente y una valoración registrada en Moodle.</p>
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
$existingpageupdates = 0;
$oldassessment = 'El currículo A1 dispone de un banco de práctica y un banco de evaluación final en archivos de trabajo. No se han importado aquí como cuestionarios Moodle ni se ha completado su revisión y aceptación en la instancia UDO. Por eso, esta sección es una autoevaluación formativa y no una prueba oficial de logro.';
$newassessment = 'El curso mantiene seis cuestionarios de avance (uno por unidad) y una evaluación integradora A1; además, cada unidad dispone de un banco de práctica y una evaluación complementaria. Las pruebas complementarias no sustituyen ni modifican los cuestionarios que controlan los desbloqueos. Las tareas de Writing requieren revisión docente; las páginas de Speaking son de auto-práctica y no reciben grabaciones. La evaluación oral de cierre exige observación en vivo y registro docente. Las referencias de aprobación son provisionales y no equivalen a acreditación ni certificación externa.';
$a1speakingcopyfixes = [
    "<p><strong>Este es un curso piloto de autoestudio.</strong> Cada una de las seis unidades se organiza en siete lecciones secuenciadas, un audio sintético de práctica, un cuestionario de avance autocorregible, un banco de práctica y una evaluación complementaria. Las pruebas complementarias no sustituyen ni cambian los criterios de desbloqueo. Cada unidad conserva su actividad de Writing, que requiere revisión humana, y su página de Speaking para auto-práctica; estas páginas no reciben grabaciones ni asignan una calificación oral. La evaluación oral de cierre requiere observación en vivo y registro por un docente. Los umbrales y las reglas de certificación están sujetos a aprobación institucional. Los audios son recursos de práctica, no pruebas estandarizadas.</p>" => "<p><strong>Este es un curso piloto de autoestudio.</strong> Cada unidad incluye una lección, un audio sintético de práctica, un cuestionario autocorregible, una entrega de Writing con retroalimentación docente y una página de Speaking para practicar en voz alta. Las páginas de Speaking no reciben grabaciones. La evaluación oral de cierre se realiza mediante observación en vivo por un docente. Las entregas de Writing requieren revisión humana y no equivalen por sí solas a aprobación académica. Los umbrales y las reglas de certificación están sujetos a aprobación institucional. Los audios sintéticos son recursos de práctica, no una prueba estandarizada ni una certificación externa.</p>",
    "<p>Entrega tu texto de presentación en la actividad <strong>Writing — Unit 1: My introduction</strong> y sube una grabación de 30–45 segundos en <strong>Speaking — Unit 1: Meet me</strong>. El docente revisará ambas evidencias con rúbricas formativas y comentarios. La entrega no se convierte automáticamente en una calificación aprobatoria.</p>" => "<p>Entrega tu texto de presentación en <strong>Writing — Unit 1: My introduction</strong>. Después abre <strong>Speaking practice — Unit 1: Meet me</strong> y practica en voz alta durante 30–45 segundos. Puedes grabarte de forma privada en tu dispositivo para escucharte, pero no subas grabaciones a Moodle en este piloto. Esta práctica no se califica; la evaluación oral de cierre requiere observación en vivo por un docente.</p>",
    "<p><strong>Writing and Speaking:</strong> entrega una invitación escrita en <strong>Writing — Unit 6: An invitation</strong> y una grabación de 45–60 segundos en <strong>Speaking — Unit 6: My free time</strong>. El docente revisará las evidencias con rúbricas formativas y comentarios. No se asigna un PASS institucional automático.</p>" => "<p><strong>Writing and Speaking:</strong> entrega una invitación escrita en <strong>Writing — Unit 6: An invitation</strong>. Después abre <strong>Speaking practice — Unit 6: My free time</strong> y practica en voz alta durante 45–60 segundos. Puedes grabarte solo para escucharte, pero no subas grabaciones a Moodle en este piloto. La página de práctica no se califica; la evaluación oral de cierre requiere observación en vivo por un docente.</p>",
    "<p>El curso contiene seis audios de práctica con voz sintética en inglés estadounidense lento, alojados en Moodle y probados en vista de estudiante. Son recursos de entrenamiento auditivo, no una prueba estandarizada ni una medición validada de Listening. Las entregas Speaking aceptan grabaciones de voz auténticas del estudiante y requieren revisión humana con la rúbrica formativa; no se califican automáticamente.</p>" => "<p>El curso contiene seis audios de práctica con voz sintética en inglés estadounidense lento, alojados en Moodle. Son recursos de entrenamiento auditivo, no una prueba estandarizada ni una medición validada de Listening. Las seis páginas de Speaking permiten practicar oralmente sin subir grabaciones al campus. La evaluación oral de cierre exige una observación en vivo por un docente y una valoración registrada en Moodle.</p>",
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

$englishcourse = get_course($englishcourse->id);
$PAGE->set_context(context_course::instance($englishcourse->id));
$englishpagemodule = $DB->get_record('modules', ['name' => 'page'], 'id', MUST_EXIST);
$englishpagescreated = 0;
$englishpageerrors = 0;

foreach ($unitpages as $sectionnumber => $unitpage) {
    if ($DB->record_exists('course_modules', [
        'course' => $englishcourse->id,
        'idnumber' => $unitpage['idnumber'],
    ])) {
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
        'completion' => COMPLETION_VIEWED,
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

/*
 * Full source-aligned A1.2 learning sequence.
 * The existing UDO-ENG-A1-U02 activity remains unchanged; these seven stable,
 * additive Page activities expand the unit without deleting or recreating it.
 */
$a12lessonpages = [
    [
        'idnumber' => 'UDO-ENG-A1-U02-L01',
        'name' => 'A1.2 · Lección 1 — Family members',
        'intro' => 'Vocabulario familiar, relaciones y plurales.',
        'html' => <<<'HTML'
<h2>Lesson 1 — Family members</h2>
<p><strong>Tiempo orientativo:</strong> 60–75 minutos. <strong>Resultado:</strong> nombrar familiares y explicar relaciones básicas.</p>
<h3>1. Una familia puede tener muchas formas</h3>
<p>Algunas personas viven con sus padres; otras con un solo padre o madre, abuelos, pareja, hijos, hermanos, tutores o personas que consideran parte de su familia. Puedes describir tu realidad o utilizar una familia ficticia. No hay un único modelo de familia que debas copiar.</p>
<h3>2. Vocabulario esencial</h3>
<table><thead><tr><th>English</th><th>Español</th><th>Example</th></tr></thead><tbody>
<tr><td>mother / father</td><td>madre / padre</td><td>My mother is Ana. My father is Luis.</td></tr>
<tr><td>parent / parents</td><td>padre o madre / padres</td><td>My parents are kind.</td></tr>
<tr><td>brother / sister</td><td>hermano / hermana</td><td>I have one brother.</td></tr>
<tr><td>son / daughter</td><td>hijo / hija</td><td>Their daughter is ten.</td></tr>
<tr><td>child / children</td><td>hijo o niño / hijos o niños</td><td>They have two children.</td></tr>
<tr><td>husband / wife / partner</td><td>esposo / esposa / pareja</td><td>Her husband is a teacher. My partner is Alex.</td></tr>
<tr><td>grandmother / grandfather</td><td>abuela / abuelo</td><td>My grandmother is 70.</td></tr>
<tr><td>grandparents</td><td>abuelos</td><td>Our grandparents live nearby.</td></tr>
<tr><td>aunt / uncle</td><td>tía / tío</td><td>My aunt is friendly.</td></tr>
<tr><td>cousin</td><td>primo o prima</td><td>My cousin is 18.</td></tr>
<tr><td>niece / nephew</td><td>sobrina / sobrino</td><td>His nephew is five.</td></tr>
<tr><td>relative / relatives</td><td>familiar / familiares</td><td>I have many relatives.</td></tr>
<tr><td>family</td><td>familia</td><td>My family is small.</td></tr>
</tbody></table>
<p><strong>Atención:</strong> parents significa padres (madre y/o padre), no parientes. Relatives significa familiares o parientes. Children puede significar hijos o niños; el contexto indica cuál sentido corresponde.</p>
<h3>3. Aprende las palabras por relaciones</h3>
<table><thead><tr><th>Word</th><th>Relationship</th><th>Example</th></tr></thead><tbody>
<tr><td>parents</td><td>mother + father</td><td>My parents are at home.</td></tr>
<tr><td>grandparents</td><td>grandmother + grandfather</td><td>My grandparents are kind.</td></tr>
<tr><td>siblings</td><td>brothers and sisters</td><td>I have two siblings.</td></tr>
<tr><td>aunt / uncle</td><td>brother or sister of a parent</td><td>My uncle is Pedro.</td></tr>
<tr><td>cousin</td><td>child of an aunt or uncle</td><td>My cousin is Sara.</td></tr>
</tbody></table>
<p><em>Siblings</em> permite hablar de hermanos y hermanas sin especificar el género. También puedes decir <em>brothers and sisters</em>.</p>
<h3>4. Singular and plural</h3>
<table><thead><tr><th>Singular</th><th>Plural</th><th>Rule</th></tr></thead><tbody>
<tr><td>brother / parent</td><td>brothers / parents</td><td>Normalmente se añade -s.</td></tr>
<tr><td>watch</td><td>watches</td><td>Después de ciertos sonidos se añade -es.</td></tr>
<tr><td>family</td><td>families</td><td>Consonante + y cambia a -ies.</td></tr>
<tr><td>child</td><td>children</td><td>Plural irregular: se aprende como una palabra distinta.</td></tr>
<tr><td>person</td><td>people</td><td>Plural irregular frecuente.</td></tr>
<tr><td>man / woman</td><td>men / women</td><td>Plurales irregulares frecuentes.</td></tr>
</tbody></table>
<p><strong>No escribas:</strong> childs, childrens, familys ni womans. Las formas correctas son children, families y women.</p>
<h3>5. Práctica guiada</h3>
<ol>
<li>Complete: My mother and father are my ______.</li>
<li>Choose: The child of your aunt is your (cousin / niece / grandfather).</li>
<li>Change to plural: one sister → two ______.</li>
<li>Correct the phrase: two childs.</li>
<li>Classify: mother, uncle and cousin — immediate family or extended family?</li>
</ol>
<h3>6. Práctica independiente</h3>
<p>Escribe seis palabras de familiares que sean importantes para ti o para una familia ficticia. Después escribe tres frases: <em>I have…</em>, <em>My … is…</em> y <em>My … are…</em>. Comprueba que el sustantivo sea singular o plural según corresponda.</p>
<h3>7. Reto de ampliación</h3>
<p>Escribe cuatro frases sobre una familia que tenga una composición distinta de la tuya. Incluye <em>partner</em>, <em>grandparents</em>, <em>relatives</em> o <em>children</em> si son apropiadas. El objetivo es ampliar vocabulario sin asumir que todas las familias son iguales.</p>
HTML,
    ],
    [
        'idnumber' => 'UDO-ENG-A1-U02-L02',
        'name' => 'A1.2 · Lección 2 — Who does it belong to?',
        'intro' => 'Adjetivos posesivos: my, your, his, her, its, our y their.',
        'html' => <<<'HTML'
<h2>Lesson 2 — Who does it belong to?</h2>
<p><strong>Tiempo orientativo:</strong> 60–75 minutos. <strong>Resultado:</strong> identificar a quién pertenece una relación o cosa mediante adjetivos posesivos.</p>
<h3>1. La idea sencilla</h3>
<p>En español decimos mi madre, tu hermano, su hermana o nuestra familia. En inglés, el posesivo va antes del sustantivo y cambia según la persona de la que hablamos.</p>
<table><thead><tr><th>Subject</th><th>Possessive</th><th>Example</th><th>Traducción</th></tr></thead><tbody>
<tr><td>I</td><td>my</td><td>My sister is kind.</td><td>Mi hermana es amable.</td></tr>
<tr><td>you</td><td>your</td><td>Your brother is tall.</td><td>Tu hermano es alto.</td></tr>
<tr><td>he</td><td>his</td><td>His mother is a doctor.</td><td>Su madre (de él) es médica.</td></tr>
<tr><td>she</td><td>her</td><td>Her father is 50.</td><td>Su padre (de ella) tiene 50 años.</td></tr>
<tr><td>it</td><td>its</td><td>The dog is with its owner.</td><td>El perro está con su dueño.</td></tr>
<tr><td>we</td><td>our</td><td>Our family is small.</td><td>Nuestra familia es pequeña.</td></tr>
<tr><td>they</td><td>their</td><td>Their children are happy.</td><td>Sus hijos (de ellos) están felices.</td></tr>
</tbody></table>
<h3>2. Elige el posesivo según quién tiene la relación</h3>
<p>No elijas <em>his</em> o <em>her</em> por la persona que aparece después del sustantivo. El posesivo depende de quién es el dueño o de quién estamos hablando:</p>
<ul><li>Daniel loves <strong>his</strong> sister. <em>His</em> se refiere a Daniel.</li><li>Sofía loves <strong>her</strong> brother. <em>Her</em> se refiere a Sofía.</li><li>Daniel and Sofía are here. <strong>Their</strong> parents are here. <em>Their</em> se refiere a ambos.</li><li>My brother and I live here. <strong>Our</strong> parents are here. <em>Our</em> se refiere a nosotros.</li></ul>
<p><strong>Error común:</strong> no escribas “she sister” ni “he mother”. El sustantivo necesita el posesivo: <em>her sister</em>, <em>his mother</em>.</p>
<h3>3. No confundas he / his ni she / her</h3>
<table><thead><tr><th>Subject pronoun</th><th>Possessive</th><th>Example</th></tr></thead><tbody>
<tr><td>he = él</td><td>his = su / de él</td><td>He is Tom. His sister is Ana.</td></tr>
<tr><td>she = ella</td><td>her = su / de ella</td><td>She is Ana. Her brother is Tom.</td></tr>
</tbody></table>
<p><em>He</em> y <em>she</em> funcionan como sujeto. <em>His</em> y <em>her</em> se colocan antes de un sustantivo para indicar relación o pertenencia.</p>
<h3>4. Práctica guiada</h3>
<ol><li>Daniel has a sister. ______ sister is 12.</li><li>Maya has two brothers. ______ brothers are students.</li><li>My parents are here. ______ car is outside.</li><li>Change the person: I love my family. (we) → ______ love ______ family.</li><li>Correct: Tom is my friend. Her mother is a nurse.</li></ol>
<h3>5. Práctica independiente</h3>
<p>Escribe cinco frases sobre una familia ficticia. Usa, al menos una vez, <em>my</em>, <em>his</em>, <em>her</em>, <em>our</em> y <em>their</em>. Subraya el nombre o pronombre que indica quién tiene la relación. Si el referente no está claro, añade el nombre de la persona.</p>
<h3>6. Reto de ampliación</h3>
<p>Compara estas frases y explica quién tiene la hermana: <em>Daniel is with his sister</em> y <em>Sofía is with her sister</em>. Después crea dos ejemplos propios que incluyan dos personas en la misma oración.</p>
HTML,
    ],
    [
        'idnumber' => 'UDO-ENG-A1-U02-L03',
        'name' => 'A1.2 · Lección 3 — Have and has',
        'intro' => 'Afirmaciones, negaciones, preguntas y respuestas cortas con have / has.',
        'html' => <<<'HTML'
<h2>Lesson 3 — Have and has</h2>
<p><strong>Tiempo orientativo:</strong> 75–90 minutos. <strong>Resultado:</strong> decir qué familiares tiene una persona, negarlo y preguntar por ello.</p>
<h3>1. ¿Qué significa have?</h3>
<p><em>Have</em> puede significar tener. Se usa para hablar de familiares: <em>I have one sister</em> = Tengo una hermana. No uses el verbo <em>be</em> para expresar esta relación: <em>I am one sister</em> no significa “Tengo una hermana”.</p>
<h3>2. Construye una afirmación</h3>
<table><thead><tr><th>Subject</th><th>Verb</th><th>Example</th></tr></thead><tbody><tr><td>I / you / we / they</td><td>have</td><td>I have two cousins.</td></tr><tr><td>he / she / it</td><td>has</td><td>She has one brother.</td></tr></tbody></table>
<p>Patrón: <strong>SUJETO + HAVE/HAS + CANTIDAD + FAMILIAR</strong>. Ejemplo: <em>My brother has two children.</em> “My brother” equivale a <em>he</em>; por eso usamos <em>has</em>. “My parents” equivale a <em>they</em>; por eso usamos <em>have</em>.</p>
<h3>3. Cómo negar</h3>
<table><thead><tr><th>Subject</th><th>Negative</th><th>Example</th></tr></thead><tbody><tr><td>I / you / we / they</td><td>do not have / don’t have</td><td>I don’t have a sister.</td></tr><tr><td>he / she / it</td><td>does not have / doesn’t have</td><td>He doesn’t have children.</td></tr></tbody></table>
<p><strong>Regla esencial:</strong> después de <em>doesn’t</em> se escribe <em>have</em>, no <em>has</em>. <em>She doesn’t have…</em> es correcto; <em>She doesn’t has…</em> es incorrecto. <em>Any</em> suele aparecer en preguntas y negaciones: <em>Do you have any brothers?</em> / <em>I don’t have any brothers.</em></p>
<h3>4. Cómo preguntar</h3>
<table><thead><tr><th>Subject</th><th>Question</th><th>Short answer</th></tr></thead><tbody><tr><td>you</td><td>Do you have a brother?</td><td>Yes, I do. / No, I don’t.</td></tr><tr><td>they</td><td>Do they have children?</td><td>Yes, they do. / No, they don’t.</td></tr><tr><td>he / she</td><td>Does she have a sister?</td><td>Yes, she does. / No, she doesn’t.</td></tr><tr><td>your father</td><td>Does your father have a brother?</td><td>Yes, he does. / No, he doesn’t.</td></tr></tbody></table>
<p>Construye la pregunta paso a paso: (1) Do para I, you, we, they; Does para he, she, it. (2) Coloca el sujeto. (3) Usa <em>have</em>, nunca <em>has</em> después de Does. (4) Añade lo que preguntas: <em>Does your sister have a son?</em></p>
<h3>5. No confundas be con do / does</h3>
<table><thead><tr><th>Question</th><th>Qué pregunta</th><th>Respuesta modelo</th></tr></thead><tbody>
<tr><td>Is she your sister?</td><td>Identidad o relación.</td><td>Yes, she is.</td></tr>
<tr><td>Does she have a sister?</td><td>Si ella tiene una hermana.</td><td>Yes, she does.</td></tr>
<tr><td>Is your brother friendly?</td><td>Una característica.</td><td>Yes, he is.</td></tr>
<tr><td>Does your brother have children?</td><td>Si él tiene hijos.</td><td>No, he doesn’t.</td></tr>
</tbody></table>
<h3>6. Práctica guiada e independiente</h3>
<ol><li>My aunt ______ two children.</li><li>My cousins ______ a dog.</li><li>Correct: He doesn’t has a brother.</li><li>Turn into a question: Your sister has a son.</li><li>Answer: Do they have children? (no)</li></ol>
<p>Escribe cuatro frases: dos afirmativas, una negativa y una pregunta. Usa al menos tres sujetos distintos (I, she, they, my uncle). Después escribe la respuesta corta a tu pregunta.</p>
<h3>7. Reto de ampliación</h3>
<p>Imagina que entrevistas a una persona sobre su familia. Escribe cinco preguntas distintas, incluyendo <em>How many…?</em> y dos preguntas con <em>Does</em>. Responde como si fueras esa persona.</p>
HTML,
    ],
    [
        'idnumber' => 'UDO-ENG-A1-U02-L04',
        'name' => 'A1.2 · Lección 4 — Family relationships with ’s',
        'intro' => 'Posesivo singular, plural y diferencia entre ’s posesivo y contracción.',
        'html' => <<<'HTML'
<h2>Lesson 4 — Family relationships with ’s</h2>
<p><strong>Tiempo orientativo:</strong> 60–75 minutos. <strong>Resultado:</strong> expresar de quién es una relación o cosa usando el posesivo apostrophe + s.</p>
<h3>1. La idea sencilla</h3>
<p>En inglés puedes decir “el hermano de Ana” así: <em>Ana’s brother</em>. Primero escribes el nombre de la persona y después <em>’s</em> y el familiar u objeto.</p>
<h3>2. Regla básica</h3>
<p>Con una persona singular normalmente añadimos apóstrofo + s: <em>Ana’s</em>, <em>Daniel’s</em>, <em>my brother’s</em>. El apóstrofo es importante: “Anas brother” no es la forma correcta.</p>
<p><strong>Estructura:</strong> POSEEDOR + ’s + PERSONA / COSA. <em>Daniel’s mother</em> = la madre de Daniel.</p>
<h3>3. Cuando el dueño es plural y termina en -s</h3>
<p>Si el dueño es plural y ya termina en s, normalmente se añade solo el apóstrofo: <em>my parents’ house</em> = la casa de mis padres. En este nivel basta reconocer y utilizar esta forma frecuente.</p>
<table><thead><tr><th>Form</th><th>Meaning</th></tr></thead><tbody><tr><td>my mother’s name</td><td>el nombre de mi madre</td></tr><tr><td>my parents’ house</td><td>la casa de mis padres</td></tr><tr><td>the children’s room</td><td>la habitación de los niños</td></tr></tbody></table>
<h3>4. No confundas ’s con una contracción</h3>
<table><thead><tr><th>Phrase</th><th>Meaning</th><th>Clue</th></tr></thead><tbody>
<tr><td>She’s my sister.</td><td>She is my sister.</td><td>’s reemplaza is.</td></tr>
<tr><td>Her sister is kind.</td><td>La hermana de ella es amable.</td><td>Her es posesivo antes del sustantivo.</td></tr>
<tr><td>Ana’s sister is kind.</td><td>La hermana de Ana es amable.</td><td>Ana’s expresa relación o posesión.</td></tr>
</tbody></table>
<p>Truco: si puedes sustituir <em>She’s</em> por <em>She is</em>, es una contracción. En <em>Ana’s sister</em>, el ’s muestra la relación; no significa <em>Ana is</em>.</p>
<h3>5. Práctica guiada</h3>
<ol><li>Translate: el hermano de Laura.</li><li>Correct: my parents house.</li><li>Choose: “He’s my uncle” means (He is my uncle / His uncle).</li><li>Complete: Emma___ mother is a doctor.</li><li>Rewrite: the room of the children.</li></ol>
<h3>6. Práctica independiente</h3>
<p>Escribe cinco relaciones: nombre de una persona + <em>’s</em> + familiar. Incluye una con <em>parents’</em> o <em>children’s</em> si puedes. Después convierte dos frases en oraciones completas.</p>
<h3>7. Reto de ampliación</h3>
<p>Explica la diferencia entre <em>She’s Tom’s sister</em> y <em>Her sister is Tom</em>. Revisa quién es el sujeto, qué expresa el posesivo y quién es la persona relacionada.</p>
HTML,
    ],
    [
        'idnumber' => 'UDO-ENG-A1-U02-L05',
        'name' => 'A1.2 · Lección 5 — Describing people',
        'intro' => 'Describir personas usando be + adjective y have / has para rasgos.',
        'html' => <<<'HTML'
<h2>Lesson 5 — Describing people</h2>
<p><strong>Tiempo orientativo:</strong> 60–75 minutos. <strong>Resultado:</strong> describir características básicas utilizando <em>be</em> y adjetivos.</p>
<h3>1. Describe sin complicarte</h3>
<p>Para decir cómo es una persona, puedes usar <em>be + adjective</em>. En inglés el adjetivo no cambia a plural o femenino: <em>My brother is friendly</em> y <em>My sisters are friendly</em>.</p>
<h3>2. Vocabulary</h3>
<table><thead><tr><th>English</th><th>Español</th><th>Example</th></tr></thead><tbody>
<tr><td>kind</td><td>amable</td><td>My aunt is kind.</td></tr>
<tr><td>friendly</td><td>amigable</td><td>My cousins are friendly.</td></tr>
<tr><td>quiet</td><td>tranquilo/a, callado/a</td><td>My brother is quiet.</td></tr>
<tr><td>funny</td><td>gracioso/a</td><td>My sister is funny.</td></tr>
<tr><td>helpful</td><td>servicial</td><td>My parents are helpful.</td></tr>
<tr><td>young / old</td><td>joven / mayor</td><td>My nephew is young. My grandfather is old.</td></tr>
<tr><td>tall / short</td><td>alto/a / bajo/a o corto/a</td><td>My uncle is tall.</td></tr>
<tr><td>curly hair</td><td>cabello rizado</td><td>She has curly hair.</td></tr>
<tr><td>straight hair</td><td>cabello liso</td><td>He has straight hair.</td></tr>
<tr><td>glasses</td><td>gafas</td><td>My mother wears glasses.</td></tr>
</tbody></table>
<h3>3. Be + adjective</h3>
<table><thead><tr><th>Subject</th><th>Structure</th><th>Example</th></tr></thead><tbody><tr><td>I</td><td>am + adjective</td><td>I am friendly.</td></tr><tr><td>he / she / it</td><td>is + adjective</td><td>She is kind.</td></tr><tr><td>you / we / they</td><td>are + adjective</td><td>They are helpful.</td></tr></tbody></table>
<h3>4. Adjective before a noun</h3>
<p>También puedes describir un sustantivo: <em>a friendly person</em>, <em>a kind grandmother</em>, <em>a quiet child</em>. El adjetivo va normalmente antes del sustantivo. Con un sustantivo contable singular, recuerda <em>a/an</em>: <em>a kind person</em>.</p>
<h3>5. Have para características</h3>
<p>Para hablar del pelo u otros rasgos que una persona tiene, puedes utilizar <em>have/has</em>: <em>She has curly hair.</em> / <em>He has glasses.</em> No digas “She is curly hair”.</p>
<h3>6. Lenguaje respetuoso</h3>
<p>Describe solo lo que sea relevante para la tarea. Evita burlas, juicios sobre el cuerpo o etiquetas negativas. Puedes describir personalidad, intereses o características neutrales. El propósito es comunicar información, no juzgar a nadie.</p>
<h3>7. Práctica guiada e independiente</h3>
<ol><li>My grandmother ______ kind.</li><li>My brothers ______ funny.</li><li>Order: friendly / is / my / cousin.</li><li>Choose: She (is / has) curly hair.</li><li>Correct: My sisters is helpful.</li></ol>
<p>Elige tres personas de una familia real o ficticia. Escribe dos frases sobre cada una: una con <em>be + adjective</em> y otra con <em>have/has</em> si corresponde. Usa al menos cuatro adjetivos distintos.</p>
<h3>8. Reto de ampliación</h3>
<p>Describe a una persona sin decir su nombre. Incluye relación familiar, edad aproximada, dos características y una cosa que tiene. Otra persona debe poder identificarla con las pistas.</p>
HTML,
    ],
    [
        'idnumber' => 'UDO-ENG-A1-U02-L06',
        'name' => 'A1.2 · Lección 6 — Ask about family',
        'intro' => 'Preguntas con who, how many, do / does, is / are y respuestas cortas.',
        'html' => <<<'HTML'
<h2>Lesson 6 — Ask about family</h2>
<p><strong>Tiempo orientativo:</strong> 60–75 minutos. <strong>Resultado:</strong> preguntar y responder quién es una persona, cómo es y qué familiares tiene.</p>
<h3>1. Pregunta quién es una persona</h3>
<table><thead><tr><th>Question</th><th>Meaning</th><th>Model answer</th></tr></thead><tbody><tr><td>Who is she?</td><td>¿Quién es ella?</td><td>She is my aunt.</td></tr><tr><td>Who is he?</td><td>¿Quién es él?</td><td>He is my cousin.</td></tr><tr><td>Who are they?</td><td>¿Quiénes son ellos?</td><td>They are my grandparents.</td></tr><tr><td>Who is this?</td><td>¿Quién es esta persona?</td><td>This is my brother.</td></tr></tbody></table>
<h3>2. Pregunta por relaciones con have</h3>
<p>Usa <em>Do / Does + subject + have…?</em> para preguntar si alguien tiene familiares. Usa <em>How many</em> para preguntar por una cantidad:</p>
<ul><li>Do you have a sister? — Yes, I do. / No, I don’t.</li><li>Does she have children? — Yes, she does. / No, she doesn’t.</li><li>How many cousins do you have? — I have three cousins.</li></ul>
<h3>3. Pregunta por características con be</h3>
<ul><li>Is your uncle friendly? — Yes, he is.</li><li>Are your parents at home? — No, they aren’t.</li><li>How old is your sister? — She is 19 years old.</li><li>What is your cousin like? — She is quiet and helpful.</li></ul>
<p><strong>Recuerda:</strong> <em>Does your sister have a child?</em> pregunta si tiene un hijo. <em>Is your sister kind?</em> pregunta cómo es. La primera necesita <em>do/does</em>; la segunda necesita <em>be</em>.</p>
<h3>4. Una conversación modelo</h3>
<table><thead><tr><th>Speaker</th><th>Dialogue</th></tr></thead><tbody>
<tr><td>A</td><td>Do you have any brothers or sisters?</td></tr>
<tr><td>B</td><td>Yes, I do. I have one brother and two sisters.</td></tr>
<tr><td>A</td><td>What is your brother’s name?</td></tr>
<tr><td>B</td><td>His name is Mateo. He is 16 years old.</td></tr>
<tr><td>A</td><td>Is he friendly?</td></tr>
<tr><td>B</td><td>Yes, he is. He is very helpful.</td></tr>
<tr><td>A</td><td>Does he have children?</td></tr>
<tr><td>B</td><td>No, he doesn’t. He is still a student.</td></tr>
</tbody></table>
<p>La conversación combina <em>have/has</em>, posesivos, <em>be</em>, edad, preguntas y respuestas cortas.</p>
<h3>5. Práctica guiada</h3>
<ol><li>Who ______ they?</li><li>How many sisters ______ you have?</li><li>______ your aunt friendly? (Is / Does)</li><li>Answer: Does your brother have a son? (no)</li><li>Correct: How many cousins does you have?</li></ol>
<h3>6. Práctica independiente</h3>
<p>Escribe un diálogo de ocho intervenciones entre dos personas que se conocen. Debe incluir: una pregunta con <em>Who</em>, una con <em>Do</em> o <em>Does</em>, una con <em>Is</em> o <em>Are</em>, una respuesta corta y una frase con <em>his</em>, <em>her</em>, <em>our</em> o <em>their</em>.</p>
<h3>7. Reto de ampliación</h3>
<p>Crea una conversación con preguntas de seguimiento. Si la persona responde “I have two sisters”, pregunta sus nombres, edades o cómo son. El objetivo es mantener el intercambio, no solo formular preguntas aisladas.</p>
HTML,
    ],
    [
        'idnumber' => 'UDO-ENG-A1-U02-L07',
        'name' => 'A1.2 · Lección 7 — Read, write and integrate',
        'intro' => 'Lectura comprensiva, perfil escrito y práctica oral individual.',
        'html' => <<<'HTML'
<h2>Lesson 7 — Read, write and integrate</h2>
<p><strong>Tiempo orientativo:</strong> 90–110 minutos. <strong>Resultado:</strong> comprender un perfil familiar y producir uno propio.</p>
<h3>1. Reading — A family profile</h3>
<blockquote>
<p>Hello! My name is Emma Rivera and I live in Cali. I have a small but close family. My mother’s name is Julia and my father’s name is Andrés. They are friendly and helpful. I have one younger brother, Mateo, and one older sister, Paula. Mateo is 13 and Paula is 22. My sister has a daughter. Her name is Luna and she is three years old. Luna is my niece. My grandparents live in Palmira. Their house is near a park, and we visit them on Sundays. I love my family, but I also have close friends who feel like family to me.</p>
</blockquote>
<h3>2. Comprende el texto</h3>
<ol>
<li>Where does Emma live? Answer in English.</li>
<li>What are her parents’ names?</li>
<li>How many siblings does Emma have?</li>
<li>How old is Mateo?</li>
<li>Who is Luna?</li>
<li>Where do the grandparents live?</li>
<li>When does the family visit the grandparents?</li>
<li>Does the text say Emma has three brothers?</li>
</ol>
<p>Busca en el texto la frase que respalda cada respuesta. No añadas información que el texto no proporciona.</p>
<h3>3. Writing — My family or my people</h3>
<p>Escribe un texto de <strong>50–70 palabras</strong>. Puedes describir tu familia real, una familia ficticia o las personas que consideras cercanas. Incluye:</p>
<ul><li>Quiénes son al menos tres personas y qué relación tienen contigo.</li><li>Al menos dos frases con <em>have/has</em>.</li><li>Al menos dos posesivos entre <em>my, his, her, our</em> y <em>their</em>.</li><li>Una frase con <em>’s</em> para expresar una relación.</li><li>Dos adjetivos para describir personas.</li></ul>
<h3>4. Revisión de tu texto</h3>
<ul><li>¿Escribí entre 50 y 70 palabras?</li><li>¿Usé have/has correctamente?</li><li>¿Elegí my/his/her/our/their según la persona?</li><li>¿Incluí correctamente ’s o parents’ si los utilicé?</li><li>¿Revisé plurales como children, families o people?</li><li>¿Cada oración tiene sujeto y verbo?</li><li>¿Usé mayúsculas en nombres y ciudades?</li></ul>
<h3>5. Speaking — práctica individual no calificada</h3>
<p>Sin leer el texto completo, describe una familia durante 45–60 segundos. Mira solo cinco palabras clave. Luego responde en voz alta: <em>Who is this person?</em> <em>How many brothers or sisters do you have?</em> <em>What is your mother like?</em> <em>Does your cousin have children?</em></p>
<p>Esta actividad es de auto-práctica. No subas una grabación de voz a Moodle en este piloto y no se registra como una calificación oral certificable.</p>
<h3>6. Proyecto final</h3>
<p>Crea un perfil de una familia de cuatro a seis personas. Incluye nombres, relaciones, edades, características y una actividad que realizan juntos. Puede ser una familia ficticia. Entrega un texto de 50–70 palabras y prepara una descripción oral breve para practicar.</p>
<h3>7. Evaluación complementaria de la unidad</h3>
<p>Después de estudiar las siete lecciones, realiza el banco de práctica A1.2 y la evaluación objetiva final. La evaluación objetiva tiene una referencia provisional de 16/20 (80 %). Además, la entrega de Writing requiere revisión docente. Esta unidad no mide por sí sola Listening ni Speaking y no constituye una certificación completa del nivel A1.</p>
HTML,
    ],
];


$a13lessonpages = [
    [
        'idnumber' => 'UDO-ENG-A1-U03-L01',
        'name' => 'A1.3 · Lección 1 — Daily routine vocabulary',
        'intro' => 'Vocabulario de rutinas y acciones cotidianas.',
        'html' => <<<'HTML'
<h2>Lesson 1 — Daily routine vocabulary</h2>
<p><strong>Tiempo orientativo:</strong> 60–75 minutos. <strong>Resultado:</strong> reconocer y describir actividades habituales y ordenar una rutina sencilla.</p>
<h3>1. Everyday actions</h3>
<table><thead><tr><th>English</th><th>Español</th><th>Example</th></tr></thead><tbody>
<tr><td>wake up</td><td>despertarse</td><td>I wake up at six.</td></tr>
<tr><td>get up</td><td>levantarse de la cama</td><td>I get up at six fifteen.</td></tr>
<tr><td>get dressed</td><td>vestirse</td><td>She gets dressed quickly.</td></tr>
<tr><td>brush my teeth</td><td>cepillarme los dientes</td><td>I brush my teeth after breakfast.</td></tr>
<tr><td>have breakfast</td><td>desayunar</td><td>We have breakfast at seven.</td></tr>
<tr><td>leave home</td><td>salir de casa</td><td>They leave home at eight.</td></tr>
<tr><td>start work / class</td><td>empezar a trabajar / clase</td><td>Class starts at nine.</td></tr>
<tr><td>have lunch</td><td>almorzar</td><td>He has lunch at noon.</td></tr>
<tr><td>finish work</td><td>terminar de trabajar</td><td>I finish work at five.</td></tr>
<tr><td>get home</td><td>llegar a casa</td><td>She gets home at six.</td></tr>
<tr><td>relax</td><td>descansar</td><td>We relax in the evening.</td></tr>
<tr><td>go to bed</td><td>irse a dormir</td><td>They go to bed at ten.</td></tr>
</tbody></table>
<h3>2. Wake up and get up are different</h3>
<p><em>Wake up</em> is the moment you stop sleeping. <em>Get up</em> is the moment you leave your bed. You can say: <em>I wake up at 6:00, but I get up at 6:15.</em></p>
<h3>3. Build a simple routine</h3>
<p>Use a subject + action + extra information: <em>I have breakfast at seven.</em> Add a time with <em>at</em> or a part of the day with <em>in</em>: <em>She studies at 8:00. He exercises in the evening.</em></p>
<table><thead><tr><th>Time</th><th>Person</th><th>Routine</th></tr></thead><tbody>
<tr><td>6:00</td><td>Leo</td><td>wakes up</td></tr>
<tr><td>6:30</td><td>Leo</td><td>has breakfast</td></tr>
<tr><td>7:15</td><td>Leo</td><td>leaves home</td></tr>
<tr><td>8:00</td><td>Leo</td><td>starts work</td></tr>
<tr><td>5:00</td><td>Leo</td><td>finishes work</td></tr>
<tr><td>10:00</td><td>Leo</td><td>goes to bed</td></tr>
</tbody></table>
<h3>4. Guided practice</h3>
<ol><li>Which action means to stop sleeping: wake up or get dressed?</li><li>Complete: I have ______ at 7:00. (breakfast / bed)</li><li>Put in order: go to bed / wake up / have lunch.</li><li>Choose: She (get / gets) home at six.</li><li>Write the time you usually wake up and the time you go to bed.</li></ol>
<h3>5. Independent practice</h3>
<p>Create a six-step timetable for a typical weekday. Include six action verbs and at least four times. Write complete sentences, for example: <em>First, I get up at 6:30. Then I have breakfast.</em> You may invent the routine.</p>
<h3>6. Check your learning</h3>
<p>Can you distinguish <em>wake up</em> from <em>get up</em>? Can you use at least eight routine verbs? Can you say when three activities happen? Return to the vocabulary table and practise aloud if you are unsure.</p>
HTML,
    ],
    [
        'idnumber' => 'UDO-ENG-A1-U03-L02',
        'name' => 'A1.3 · Lección 2 — Present simple: I, you, we and they',
        'intro' => 'Oraciones afirmativas con sujetos I, you, we y they.',
        'html' => <<<'HTML'
<h2>Lesson 2 — Present simple: I, you, we and they</h2>
<p><strong>Tiempo orientativo:</strong> 60–75 minutos. <strong>Resultado:</strong> construir afirmaciones sencillas sobre hábitos con I, you, we y they.</p>
<h3>1. When do we use the present simple?</h3>
<p>Usamos el <em>present simple</em> para hábitos, rutinas y hechos que se repiten. No describe necesariamente lo que ocurre en este mismo segundo.</p>
<ul><li><em>I study English every day.</em></li><li><em>We have lunch at one.</em></li><li><em>They work from Monday to Friday.</em></li></ul>
<h3>2. Affirmative structure</h3>
<table><thead><tr><th>Subject</th><th>Verb</th><th>Example</th></tr></thead><tbody>
<tr><td>I</td><td>base form</td><td>I work in the morning.</td></tr>
<tr><td>You</td><td>base form</td><td>You study after lunch.</td></tr>
<tr><td>We</td><td>base form</td><td>We walk to school.</td></tr>
<tr><td>They</td><td>base form</td><td>They finish at five.</td></tr>
</tbody></table>
<p>Con <em>I, you, we</em> y <em>they</em>, el verbo principal conserva su forma base: <em>work, study, have, go, watch</em>. No agregues <em>-s</em> en estos sujetos.</p>
<h3>3. Sentence order</h3>
<p>El orden básico es <strong>subject + verb + complement + time</strong>: <em>We study English at night.</em> También puedes empezar con una expresión de tiempo: <em>On Saturdays, I play football.</em></p>
<h3>4. Useful time expressions</h3>
<table><thead><tr><th>Expression</th><th>Meaning</th><th>Example</th></tr></thead><tbody>
<tr><td>every day</td><td>todos los días</td><td>I read every day.</td></tr>
<tr><td>on weekdays</td><td>entre semana</td><td>We work on weekdays.</td></tr>
<tr><td>on weekends</td><td>los fines de semana</td><td>They relax on weekends.</td></tr>
<tr><td>after breakfast</td><td>después del desayuno</td><td>You study after breakfast.</td></tr>
<tr><td>at night</td><td>por la noche</td><td>I read at night.</td></tr>
</tbody></table>
<h3>5. Guided practice</h3>
<ol><li>Choose: I (work / works) at home.</li><li>Complete: We ______ English on Mondays. (study)</li><li>Choose: They (has / have) lunch at noon.</li><li>Order: every day / I / English / study.</li><li>Correct: You goes to school by bus.</li></ol>
<h3>6. Independent practice</h3>
<p>Write six true or imaginary sentences about a weekday. Use <em>I</em> at least three times and include <em>we</em> or <em>they</em> in two sentences. Include two time expressions such as <em>every day</em>, <em>on weekdays</em> or <em>at night</em>.</p>
<h3>7. Self-check</h3>
<p>Underline each subject and circle the main verb. Check that verbs after <em>I, you, we</em> and <em>they</em> do not have an unnecessary <em>-s</em>. Read your six sentences aloud at a steady pace.</p>
HTML,
    ],
    [
        'idnumber' => 'UDO-ENG-A1-U03-L03',
        'name' => 'A1.3 · Lección 3 — He, she and it: the third-person -s',
        'intro' => 'Cambios ortográficos del presente simple en tercera persona.',
        'html' => <<<'HTML'
<h2>Lesson 3 — He, she and it: the third-person -s</h2>
<p><strong>Tiempo orientativo:</strong> 60–75 minutos. <strong>Resultado:</strong> describir las rutinas de otra persona usando correctamente la tercera persona singular.</p>
<h3>1. The basic rule</h3>
<p>Con <em>he, she</em> e <em>it</em> (o un nombre singular como <em>Mia</em>), normalmente añadimos <strong>-s</strong> al verbo: <em>I work</em> → <em>She works</em>; <em>they read</em> → <em>He reads</em>.</p>
<h3>2. Spelling rules</h3>
<table><thead><tr><th>Verb ending</th><th>Rule</th><th>Example</th></tr></thead><tbody>
<tr><td>Most verbs</td><td>add -s</td><td>work → works; read → reads</td></tr>
<tr><td>-s, -sh, -ch, -x, -z</td><td>add -es</td><td>watch → watches; finish → finishes</td></tr>
<tr><td>consonant + y</td><td>change y to -ies</td><td>study → studies; try → tries</td></tr>
<tr><td>vowel + y</td><td>add -s</td><td>play → plays; enjoy → enjoys</td></tr>
<tr><td>irregular forms</td><td>learn the form</td><td>have → has; go → goes; do → does</td></tr>
</tbody></table>
<h3>3. Compare the subjects</h3>
<table><thead><tr><th>I / We / They</th><th>He / She</th></tr></thead><tbody>
<tr><td>I get up at six.</td><td>She gets up at six.</td></tr>
<tr><td>We study English.</td><td>He studies English.</td></tr>
<tr><td>They watch television.</td><td>She watches television.</td></tr>
<tr><td>I have breakfast.</td><td>He has breakfast.</td></tr>
<tr><td>We go to work.</td><td>She goes to work.</td></tr>
</tbody></table>
<h3>4. Pronunciation of the ending</h3>
<p>La terminación escrita <em>-s</em> puede sonar de distintas maneras: /s/ en <em>works</em>, /z/ en <em>plays</em> y /ɪz/ en <em>watches</em>. Escucha o lee cada palabra en voz alta sin añadir una sílaba innecesaria a <em>works</em> o <em>plays</em>.</p>
<h3>5. Guided practice</h3>
<ol><li>She ______ (work) in a school.</li><li>My brother ______ (study) at night.</li><li>He ______ (watch) a film on Friday.</li><li>Mia ______ (go) to bed at ten.</li><li>Choose: My father (have / has) breakfast at seven.</li><li>Correct: Ana play tennis every Saturday.</li></ol>
<h3>6. Independent practice</h3>
<p>Choose a fictional person and write eight sentences about the person's routine. Use at least five different verbs, including one verb ending in <em>-ch</em> or <em>-sh</em>, one ending in consonant + <em>y</em>, and <em>have</em> or <em>go</em>.</p>
<h3>7. Check before you continue</h3>
<p>Review the subject first. If the subject is <em>he, she, it</em> or one person's name, check the verb ending. Do not apply the third-person <em>-s</em> to <em>I, you, we</em> or <em>they</em>.</p>
HTML,
    ],
    [
        'idnumber' => 'UDO-ENG-A1-U03-L04',
        'name' => 'A1.3 · Lección 4 — Negative routines with do not and does not',
        'intro' => 'Negaciones con do not / does not y verbo base.',
        'html' => <<<'HTML'
<h2>Lesson 4 — Negative routines with do not and does not</h2>
<p><strong>Tiempo orientativo:</strong> 60–75 minutos. <strong>Resultado:</strong> expresar hábitos que no ocurren usando <em>don't</em> y <em>doesn't</em>.</p>
<h3>1. Make a negative sentence</h3>
<p>Para negar una rutina usamos <strong>subject + don't / doesn't + base verb</strong>. <em>Don't</em> acompaña a <em>I, you, we, they</em>; <em>doesn't</em> acompaña a <em>he, she, it</em>.</p>
<table><thead><tr><th>Subject</th><th>Negative</th><th>Example</th></tr></thead><tbody>
<tr><td>I / you</td><td>don't + base verb</td><td>I don't work on Sunday.</td></tr>
<tr><td>we / they</td><td>don't + base verb</td><td>They don't eat breakfast late.</td></tr>
<tr><td>he / she / it</td><td>doesn't + base verb</td><td>She doesn't drive to work.</td></tr>
</tbody></table>
<h3>2. The verb returns to its base form</h3>
<p>La marca de tercera persona está en <em>doesn't</em>, no en el verbo principal. Por eso decimos <strong>He doesn't work</strong>, no “He doesn't works”. Del mismo modo: <em>She doesn't study</em>, <em>My brother doesn't go</em> y <em>It doesn't rain</em>.</p>
<h3>3. Full and contracted forms</h3>
<table><thead><tr><th>Full form</th><th>Contraction</th><th>Example</th></tr></thead><tbody>
<tr><td>do not</td><td>don't</td><td>We don't work at night.</td></tr>
<tr><td>does not</td><td>doesn't</td><td>He doesn't work at night.</td></tr>
</tbody></table>
<p>Las dos formas son correctas. Las contracciones son habituales en conversaciones y escritura informal. En un texto formal sencillo puedes usar <em>do not</em> o <em>does not</em>.</p>
<h3>4. Correct the common mistakes</h3>
<ul><li>Incorrect: <em>She doesn't gets up early.</em> Correct: <em>She doesn't get up early.</em></li><li>Incorrect: <em>They doesn't study.</em> Correct: <em>They don't study.</em></li><li>Incorrect: <em>He don't work.</em> Correct: <em>He doesn't work.</em></li></ul>
<h3>5. Guided practice</h3>
<ol><li>Make negative: I watch television in the morning.</li><li>Complete: She ______ (not / get up) late.</li><li>Complete: We ______ (not / have) lunch at ten.</li><li>Choose: My sister (don't / doesn't) work on Sundays.</li><li>Correct: He doesn't goes to school by bus.</li></ol>
<h3>6. Independent practice</h3>
<p>Write five positive routine sentences and then change each one into a negative sentence. Use at least two sentences with <em>doesn't</em> and three with <em>don't</em>. Make sure the main verb is in the base form after both auxiliaries.</p>
<h3>7. Self-check</h3>
<p>Before submitting your practice, ask: Who is the subject? Do I need <em>don't</em> or <em>doesn't</em>? Is the main verb in its base form? Read each negative sentence aloud.</p>
HTML,
    ],
    [
        'idnumber' => 'UDO-ENG-A1-U03-L05',
        'name' => 'A1.3 · Lección 5 — Questions and short answers with do and does',
        'intro' => 'Preguntas yes/no y preguntas de información sobre rutinas.',
        'html' => <<<'HTML'
<h2>Lesson 5 — Questions and short answers with do and does</h2>
<p><strong>Tiempo orientativo:</strong> 60–75 minutos. <strong>Resultado:</strong> preguntar por hábitos y responder con frases cortas y claras.</p>
<h3>1. Yes / no questions</h3>
<p>Para preguntar sobre rutinas, coloca <em>do</em> o <em>does</em> antes del sujeto:</p>
<table><thead><tr><th>Question</th><th>Short answer: yes</th><th>Short answer: no</th></tr></thead><tbody>
<tr><td>Do you study English?</td><td>Yes, I do.</td><td>No, I don't.</td></tr>
<tr><td>Do they work on Friday?</td><td>Yes, they do.</td><td>No, they don't.</td></tr>
<tr><td>Does she get up early?</td><td>Yes, she does.</td><td>No, she doesn't.</td></tr>
<tr><td>Does he have lunch at home?</td><td>Yes, he does.</td><td>No, he doesn't.</td></tr>
</tbody></table>
<h3>2. Remember the base form</h3>
<p>Después de <em>does</em>, el verbo principal no lleva <em>-s</em>: <em>Does he work?</em>, no “Does he works?”. Después de <em>doesn't</em> ocurre lo mismo. El auxiliar ya indica la tercera persona.</p>
<h3>3. Ask for information</h3>
<table><thead><tr><th>Question word</th><th>Use</th><th>Example</th></tr></thead><tbody>
<tr><td>What time</td><td>hora exacta</td><td>What time do you start work?</td></tr>
<tr><td>When</td><td>momento o día</td><td>When does she study?</td></tr>
<tr><td>How often</td><td>frecuencia</td><td>How often do they exercise?</td></tr>
<tr><td>Where</td><td>lugar</td><td>Where does he work?</td></tr>
</tbody></table>
<h3>4. A short conversation</h3>
<table><thead><tr><th>Speaker</th><th>Dialogue</th></tr></thead><tbody>
<tr><td>A</td><td>What time do you get up, Sara?</td></tr>
<tr><td>B</td><td>I get up at six thirty.</td></tr>
<tr><td>A</td><td>Do you have breakfast at home?</td></tr>
<tr><td>B</td><td>Yes, I do. I have breakfast at seven.</td></tr>
<tr><td>A</td><td>Does your brother get up early?</td></tr>
<tr><td>B</td><td>No, he doesn't. He gets up at eight.</td></tr>
<tr><td>A</td><td>When does he start work?</td></tr>
<tr><td>B</td><td>He starts at nine.</td></tr>
</tbody></table>
<h3>5. Guided practice</h3>
<ol><li>______ you work on Saturday? (Do / Does)</li><li>______ your sister study English? (Do / Does)</li><li>Answer: Does he work at night? (no)</li><li>Complete: What time ______ they finish?</li><li>Correct: Does she gets up at seven?</li></ol>
<h3>6. Independent practice</h3>
<p>Write six questions to interview a fictional classmate about a normal day. Include two yes/no questions, one <em>What time</em> question, one <em>When</em> question and one <em>How often</em> question. Write a short answer after each one.</p>
<h3>7. Check your questions</h3>
<p>Check the order: question word (when needed) + do/does + subject + base verb. In short answers, repeat the correct auxiliary: <em>Yes, she does</em> or <em>No, they don't</em>.</p>
HTML,
    ],
    [
        'idnumber' => 'UDO-ENG-A1-U03-L06',
        'name' => 'A1.3 · Lección 6 — Time, frequency and sequence',
        'intro' => 'La hora, expresiones de frecuencia, preposiciones y conectores.',
        'html' => <<<'HTML'
<h2>Lesson 6 — Time, frequency and sequence</h2>
<p><strong>Tiempo orientativo:</strong> 60–75 minutos. <strong>Resultado:</strong> indicar cuándo ocurre una rutina, con qué frecuencia y en qué orden.</p>
<h3>1. Tell the time</h3>
<table><thead><tr><th>Digital time</th><th>English</th></tr></thead><tbody>
<tr><td>6:00</td><td>six o'clock</td></tr>
<tr><td>6:15</td><td>quarter past six</td></tr>
<tr><td>6:30</td><td>half past six</td></tr>
<tr><td>6:45</td><td>quarter to seven</td></tr>
<tr><td>7:10</td><td>ten past seven</td></tr>
<tr><td>7:50</td><td>ten to eight</td></tr>
</tbody></table>
<p>En inglés cotidiano también puedes decir <em>six fifteen</em> o <em>six forty-five</em>. Asegúrate de distinguir <em>quarter past</em> (15 minutos después) de <em>quarter to</em> (15 minutos antes de la hora siguiente).</p>
<h3>2. At, on and in</h3>
<table><thead><tr><th>Preposition</th><th>Use</th><th>Example</th></tr></thead><tbody>
<tr><td>at</td><td>hora exacta y momentos fijados</td><td>at 7:30; at noon; at night</td></tr>
<tr><td>on</td><td>días y fechas</td><td>on Monday; on Fridays</td></tr>
<tr><td>in</td><td>partes del día y meses</td><td>in the morning; in the evening</td></tr>
</tbody></table>
<h3>3. Adverbs of frequency</h3>
<table><thead><tr><th>Adverb</th><th>Meaning</th><th>Example</th></tr></thead><tbody>
<tr><td>always</td><td>siempre</td><td>I always have breakfast.</td></tr>
<tr><td>usually</td><td>normalmente</td><td>She usually walks to work.</td></tr>
<tr><td>often</td><td>a menudo</td><td>We often study together.</td></tr>
<tr><td>sometimes</td><td>a veces</td><td>They sometimes cook at home.</td></tr>
<tr><td>never</td><td>nunca</td><td>He never works on Sunday.</td></tr>
</tbody></table>
<p>Los adverbios de frecuencia suelen ir antes del verbo principal: <em>I usually study at night.</em> Con el verbo <em>be</em>, normalmente van después: <em>She is always busy.</em></p>
<h3>4. How often?</h3>
<p>Para responder puedes usar <em>every day</em>, <em>once a week</em>, <em>twice a month</em> o <em>three times a week</em>: <em>How often do you exercise? — I exercise three times a week.</em></p>
<h3>5. Put activities in order</h3>
<ul><li><em>First</em> — primero.</li><li><em>Then</em> — luego.</li><li><em>After that</em> — después de eso.</li><li><em>Finally</em> — finalmente.</li></ul>
<p>Ejemplo: <em>First, I get up. Then I take a shower. After that, I have breakfast. Finally, I leave home.</em></p>
<h3>6. Guided practice</h3>
<ol><li>Choose: My class starts (at / on) 8:00.</li><li>Choose: We study English (in / on) Tuesday.</li><li>Choose: I brush my teeth every day / never. Select the phrase that means todos los días.</li><li>Put in order: finally / first / then.</li><li>Complete: She ______ reads before bed. (usually / usual)</li><li>Write one sentence with <em>twice a week</em>.</li></ol>
<h3>7. Independent practice</h3>
<p>Write a short paragraph of six sentences about your week. Include an exact time, one day with <em>on</em>, one part of the day with <em>in</em>, two frequency expressions and at least two sequence words.</p>
HTML,
    ],
    [
        'idnumber' => 'UDO-ENG-A1-U03-L07',
        'name' => 'A1.3 · Lección 7 — Read, listen, write and speak',
        'intro' => 'Integración de las cuatro destrezas con una rutina diaria.',
        'html' => <<<'HTML'
<h2>Lesson 7 — Read, listen, write and speak</h2>
<p><strong>Tiempo orientativo:</strong> 90–110 minutos. <strong>Resultado:</strong> comprender y describir una rutina completa utilizando el presente simple.</p>
<h3>1. Reading — Rosa's weekday</h3>
<blockquote><p>On weekdays, Rosa gets up at six. First, she drinks some water and gets dressed. She has breakfast at six thirty and leaves home at seven. She works in a small library. Her shift starts at eight and finishes at four. At lunch, she talks with her colleagues. She usually studies English for thirty minutes after dinner. She doesn't study on Tuesday because she visits her grandmother. On Saturday, she gets up later and goes for a walk. She never works on Sunday.</p></blockquote>
<h3>2. Reading comprehension</h3>
<ol><li>What time does Rosa get up?</li><li>What does she do before breakfast?</li><li>Where does she work?</li><li>What time does her shift finish?</li><li>How long does she usually study English?</li><li>Why doesn't she study on Tuesday?</li><li>What does she do on Saturday?</li><li>Does she work on Sunday?</li></ol>
<p>Responde con oraciones cortas en inglés y vuelve al texto para localizar la evidencia de cada respuesta.</p>
<h3>3. Listening — A normal day</h3>
<p>Abre la página principal de la unidad 3 y reproduce el diálogo de audio. Escucha una vez sin leer; en la segunda escucha, anota horas y actividades; en la tercera, pausa después de cada intervención y repite en voz alta. Después responde: What time does Mia get up? What time does she have breakfast? Does she work on Saturday? Where does her brother work?</p>
<p><!-- UDO_A13_OVERVIEW_LINK --></p>
<p>El audio es material de práctica. La reproducción por sí sola no constituye una calificación ni demuestra dominio de Listening.</p>
<h3>4. Writing — My normal day</h3>
<p>Escribe un texto de <strong>50–70 palabras</strong> sobre un día normal. Incluye al menos cuatro actividades y tres horas o expresiones de frecuencia. Utiliza el presente simple y conectores como <em>first, then</em> y <em>after that</em>. Puedes inventar la rutina para proteger tu privacidad.</p>
<h3>5. Revising your writing</h3>
<ul><li>¿Mi texto tiene entre 50 y 70 palabras?</li><li>¿Usé el presente simple?</li><li>¿Añadí -s o -es con he/she/it?</li><li>¿Usé don't/doesn't con el verbo base?</li><li>¿Incluí tres horas o expresiones de frecuencia?</li><li>¿Utilicé conectores para ordenar las actividades?</li></ul>
<h3>6. Speaking — individual practice</h3>
<p>Habla durante 45–60 segundos sobre una rutina real o inventada. Incluye la hora a la que te levantas, cuatro actividades, dos expresiones de tiempo y una frase negativa. Practica primero con cinco palabras clave; después intenta hablar sin leer un texto completo. Esta es una práctica de autoestudio, no una evaluación oral calificada.</p>
<h3>7. Unit project</h3>
<p>Prepara una pequeña agenda de lunes a viernes con hora de inicio, dos actividades y hora de finalización. Escribe una descripción de 50–70 palabras y practica presentarla oralmente. Después realiza el banco de práctica A1.3 y la evaluación objetiva complementaria. El logro integral A1 sigue requiriendo las evidencias de Listening, Reading, Writing y Speaking previstas en la evaluación de nivel.</p>
HTML,
    ],
];

$englisha13overviewcm = $DB->get_record('course_modules', [
    'course' => $englishcourse->id,
    'idnumber' => 'UDO-ENG-A1-U03',
], 'id', IGNORE_MISSING);
if ($englisha13overviewcm) {
    $englisha13url = $CFG->wwwroot . '/mod/page/view.php?id=' . (int)$englisha13overviewcm->id;
    $englisha13link = '<p><a href="' . s($englisha13url) . '">Abrir la página principal de A1.3 y escuchar el diálogo de Listening</a>.</p>';
    $a13lessonpages[6]['html'] = str_replace('<!-- UDO_A13_OVERVIEW_LINK -->', $englisha13link, $a13lessonpages[6]['html']);
}

$englisha12pagescreated = 0;
$englisha12pagesupdated = 0;
$englisha12pageerrors = 0;
foreach ($a12lessonpages as $lesson) {
    $idnumber = $lesson['idnumber'];
    $marker = '<!-- UDO_A12_CONTENT_' . substr($idnumber, -3) . '_V1 -->';
    $existingcm = $DB->get_record('course_modules', [
        'course' => $englishcourse->id,
        'idnumber' => $idnumber,
    ], 'id,instance', IGNORE_MISSING);

    if (!$existingcm) {
        $moduleinfo = (object)[
            'modulename' => 'page',
            'module' => (int)$englishpagemodule->id,
            'course' => (int)$englishcourse->id,
            'section' => 2,
            'name' => $lesson['name'],
            'intro' => $lesson['intro'],
            'introformat' => FORMAT_HTML,
            'content' => $marker . "\n" . $lesson['html'],
            'contentformat' => FORMAT_HTML,
            'display' => RESOURCELIB_DISPLAY_AUTO,
            'printintro' => 0,
            'printlastmodified' => 0,
            'revision' => 1,
            'legacyfiles' => 0,
            'visible' => 1,
            'visibleoncoursepage' => 1,
            'completion' => COMPLETION_VIEWED,
            'completionview' => 1,
            'completionexpected' => 0,
            'cmidnumber' => $idnumber,
            'groupmode' => 0,
            'groupingid' => 0,
            'showdescription' => 0,
        ];
        try {
            add_moduleinfo($moduleinfo, $englishcourse);
            $englisha12pagescreated++;
        } catch (Throwable $e) {
            $englisha12pageerrors++;
            mtrace('udo: unable to create A1.2 lesson page ' . $idnumber . ': ' . $e->getMessage());
            continue;
        }
    } else {
        $existingpage = $DB->get_record('page', ['id' => $existingcm->instance], '*', IGNORE_MISSING);
        if ($existingpage && strpos((string)$existingpage->content, $marker) === false) {
            // Append the versioned lesson; keep any material already authored on this activity.
            $existingpage->content = rtrim((string)$existingpage->content) . "\n\n" . $marker . "\n" . $lesson['html'];
            $existingpage->revision = (int)$existingpage->revision + 1;
            $existingpage->timemodified = time();
            $DB->update_record('page', $existingpage);
            $englisha12pagesupdated++;
        }
    }
}

$englisha12indexmarker = '<!-- UDO_A1_2_LESSON_INDEX_V1 -->';
$englisha12basecm = $DB->get_record('course_modules', [
    'course' => $englishcourse->id,
    'idnumber' => 'UDO-ENG-A1-U02',
], 'id,instance', IGNORE_MISSING);
if ($englisha12basecm) {
    $englisha12basepage = $DB->get_record('page', ['id' => $englisha12basecm->instance], '*', IGNORE_MISSING);
    if ($englisha12basepage && strpos((string)$englisha12basepage->content, $englisha12indexmarker) === false) {
        $links = '';
        foreach ($a12lessonpages as $lesson) {
            $lessoncm = $DB->get_record('course_modules', [
                'course' => $englishcourse->id,
                'idnumber' => $lesson['idnumber'],
            ], 'id', IGNORE_MISSING);
            if ($lessoncm) {
                $url = $CFG->wwwroot . '/mod/page/view.php?id=' . (int)$lessoncm->id;
                $links .= '<li><a href="' . s($url) . '">' . format_string($lesson['name']) . '</a></li>';
            }
        }
        if ($links !== '') {
            $englisha12basepage->content = rtrim((string)$englisha12basepage->content)
                . "\n\n" . $englisha12indexmarker
                . '<h3>Ruta completa de la unidad A1.2</h3><p>Estudia las siete lecciones en orden y después completa las actividades de práctica y evaluación.</p><ol>'
                . $links . '</ol>';
            $englisha12basepage->revision = (int)$englisha12basepage->revision + 1;
            $englisha12basepage->timemodified = time();
            $DB->update_record('page', $englisha12basepage);
            $englisha12pagesupdated++;
        }
    }
}
if ($englisha12pagescreated > 0 || $englisha12pagesupdated > 0) {
    rebuild_course_cache($englishcourse->id, true);
}
mtrace('udo: A1.2 seven-lesson sequence ensured; created=' . $englisha12pagescreated
    . '; appended=' . $englisha12pagesupdated
    . '; errors=' . $englisha12pageerrors . '.');


$englisha13pagescreated = 0;
$englisha13pagesupdated = 0;
$englisha13pageerrors = 0;
foreach ($a13lessonpages as $lesson) {
    $idnumber = $lesson['idnumber'];
    $marker = '<!-- UDO_A13_CONTENT_' . substr($idnumber, -3) . '_V1 -->';
    $existingcm = $DB->get_record('course_modules', [
        'course' => $englishcourse->id,
        'idnumber' => $idnumber,
    ], 'id,instance', IGNORE_MISSING);

    if (!$existingcm) {
        $moduleinfo = (object)[
            'modulename' => 'page',
            'module' => (int)$englishpagemodule->id,
            'course' => (int)$englishcourse->id,
            'section' => 3,
            'name' => $lesson['name'],
            'intro' => $lesson['intro'],
            'introformat' => FORMAT_HTML,
            'content' => $marker . "\n" . $lesson['html'],
            'contentformat' => FORMAT_HTML,
            'display' => RESOURCELIB_DISPLAY_AUTO,
            'printintro' => 0,
            'printlastmodified' => 0,
            'revision' => 1,
            'legacyfiles' => 0,
            'visible' => 1,
            'visibleoncoursepage' => 1,
            'completion' => COMPLETION_VIEWED,
            'completionview' => 1,
            'completionexpected' => 0,
            'cmidnumber' => $idnumber,
            'groupmode' => 0,
            'groupingid' => 0,
            'showdescription' => 0,
        ];
        try {
            add_moduleinfo($moduleinfo, $englishcourse);
            $englisha13pagescreated++;
        } catch (Throwable $e) {
            $englisha13pageerrors++;
            mtrace('udo: unable to create A1.3 lesson page ' . $idnumber . ': ' . $e->getMessage());
            continue;
        }
    } else {
        $existingpage = $DB->get_record('page', ['id' => $existingcm->instance], '*', IGNORE_MISSING);
        if ($existingpage && strpos((string)$existingpage->content, $marker) === false) {
            // Append the versioned lesson; preserve any previously authored page content.
            $existingpage->content = rtrim((string)$existingpage->content) . "\n\n" . $marker . "\n" . $lesson['html'];
            $existingpage->revision = (int)$existingpage->revision + 1;
            $existingpage->timemodified = time();
            $DB->update_record('page', $existingpage);
            $englisha13pagesupdated++;
        }
    }
}

$englisha13indexmarker = '<!-- UDO_A1_3_LESSON_INDEX_V1 -->';
$englisha13basecm = $DB->get_record('course_modules', [
    'course' => $englishcourse->id,
    'idnumber' => 'UDO-ENG-A1-U03',
], 'id,instance', IGNORE_MISSING);
if ($englisha13basecm) {
    $englisha13basepage = $DB->get_record('page', ['id' => $englisha13basecm->instance], '*', IGNORE_MISSING);
    if ($englisha13basepage && strpos((string)$englisha13basepage->content, $englisha13indexmarker) === false) {
        $links = '';
        foreach ($a13lessonpages as $lesson) {
            $lessoncm = $DB->get_record('course_modules', [
                'course' => $englishcourse->id,
                'idnumber' => $lesson['idnumber'],
            ], 'id', IGNORE_MISSING);
            if ($lessoncm) {
                $url = $CFG->wwwroot . '/mod/page/view.php?id=' . (int)$lessoncm->id;
                $links .= '<li><a href="' . s($url) . '">' . format_string($lesson['name']) . '</a></li>';
            }
        }
        if ($links !== '') {
            $englisha13basepage->content = rtrim((string)$englisha13basepage->content)
                . "\n\n" . $englisha13indexmarker
                . '<h3>Ruta completa de la unidad A1.3</h3><p>Estudia las siete lecciones en orden, escucha el diálogo y completa las actividades de práctica y evaluación.</p><ol>'
                . $links . '</ol>';
            $englisha13basepage->revision = (int)$englisha13basepage->revision + 1;
            $englisha13basepage->timemodified = time();
            $DB->update_record('page', $englisha13basepage);
            $englisha13pagesupdated++;
        }
    }
}
if ($englisha13pagescreated > 0 || $englisha13pagesupdated > 0) {
    rebuild_course_cache($englishcourse->id, true);
}
mtrace('udo: A1.3 seven-lesson sequence ensured; created=' . $englisha13pagescreated
    . '; appended=' . $englisha13pagesupdated
    . '; errors=' . $englisha13pageerrors . '.');



$a14lessonpages = [
    [
        'idnumber' => 'UDO-ENG-A1-U04-L01',
        'name' => 'A1.4 · Lección 1 — Food and drink vocabulary',
        'intro' => 'Vocabulario de alimentos, bebidas y comidas.',
        'html' => <<<'HTML'
<h2>Lesson 1 — Food and drink vocabulary</h2>
<p><strong>Tiempo orientativo:</strong> 60–75 minutos. <strong>Resultado:</strong> reconocer alimentos y bebidas frecuentes y hablar de comidas sencillas.</p>
<h3>1. Food groups</h3>
<table><thead><tr><th>Group</th><th>English examples</th><th>Spanish</th></tr></thead><tbody>
<tr><td>Fruit</td><td>apple, banana, orange, pear</td><td>manzana, banano, naranja, pera</td></tr>
<tr><td>Vegetables</td><td>carrot, tomato, potato, onion</td><td>zanahoria, tomate, papa, cebolla</td></tr>
<tr><td>Protein</td><td>chicken, fish, egg, beans</td><td>pollo, pescado, huevo, fríjoles</td></tr>
<tr><td>Grains</td><td>bread, rice, pasta</td><td>pan, arroz, pasta</td></tr>
<tr><td>Dairy</td><td>milk, cheese, yogurt</td><td>leche, queso, yogur</td></tr>
<tr><td>Drinks</td><td>water, coffee, tea, juice</td><td>agua, café, té, jugo</td></tr>
</tbody></table>
<h3>2. Meals</h3>
<table><thead><tr><th>Meal</th><th>Meaning</th><th>Example</th></tr></thead><tbody>
<tr><td>breakfast</td><td>desayuno</td><td>I have eggs for breakfast.</td></tr>
<tr><td>lunch</td><td>almuerzo</td><td>We eat rice for lunch.</td></tr>
<tr><td>dinner</td><td>cena</td><td>They have soup for dinner.</td></tr>
<tr><td>snack</td><td>refrigerio</td><td>I have a banana as a snack.</td></tr>
</tbody></table>
<h3>3. Useful food adjectives</h3>
<p><em>sweet</em> = dulce; <em>salty</em> = salado; <em>spicy</em> = picante; <em>hot</em> = caliente; <em>cold</em> = frío; <em>fresh</em> = fresco; <em>delicious</em> = delicioso. Examples: <em>The tea is hot. The apple is sweet. The soup is spicy.</em></p>
<h3>4. Say what you like</h3>
<ul><li><em>I like rice and chicken.</em></li><li><em>She likes apples.</em></li><li><em>We don't like very spicy food.</em></li></ul>
<p>Para este nivel, puedes usar frases cortas: <em>I like…</em>, <em>I don't like…</em>, <em>My favourite food is…</em>. No necesitas explicar dietas ni información médica personal.</p>
<h3>5. Guided practice</h3>
<ol><li>Name two fruits and two vegetables in English.</li><li>Which meal is usually eaten in the morning: breakfast or dinner?</li><li>Complete: Water is a ______. (drink / vegetable)</li><li>Choose the adjective for food with a lot of chilli: sweet / spicy / cold.</li><li>Write one sentence about a food you like.</li></ol>
<h3>6. Independent practice</h3>
<p>Make a simple menu for one day. Write one food and one drink for breakfast, lunch and dinner. Add three adjectives, for example <em>fresh, hot</em> and <em>sweet</em>. You may invent the menu.</p>
<h3>7. Check your learning</h3>
<p>Can you name at least ten foods and four drinks? Can you name the three main meals? Practise saying the words aloud and mark any words you need to review.</p>
HTML,
    ],
    [
        'idnumber' => 'UDO-ENG-A1-U04-L02',
        'name' => 'A1.4 · Lección 2 — Countable and uncountable nouns',
        'intro' => 'Diferenciar nombres contables e incontables.',
        'html' => <<<'HTML'
<h2>Lesson 2 — Countable and uncountable nouns</h2>
<p><strong>Tiempo orientativo:</strong> 60–75 minutos. <strong>Resultado:</strong> reconocer si un alimento se cuenta como unidades o se expresa como una cantidad no individualizada.</p>
<h3>1. Countable nouns</h3>
<p>Los sustantivos contables pueden contarse como unidades. Tienen singular y plural: <em>one apple, two apples; one egg, three eggs; a sandwich, two sandwiches</em>.</p>
<table><thead><tr><th>Singular</th><th>Plural</th><th>Example</th></tr></thead><tbody>
<tr><td>apple</td><td>apples</td><td>one apple, two apples</td></tr>
<tr><td>banana</td><td>bananas</td><td>three bananas</td></tr>
<tr><td>egg</td><td>eggs</td><td>six eggs</td></tr>
<tr><td>sandwich</td><td>sandwiches</td><td>two sandwiches</td></tr>
<tr><td>tomato</td><td>tomatoes</td><td>four tomatoes</td></tr>
</tbody></table>
<h3>2. Uncountable nouns</h3>
<p>Los sustantivos incontables se presentan como una sustancia o cantidad general y normalmente no llevan plural en estos usos: <em>water, milk, rice, bread, cheese, coffee</em>. Decimos <em>some water</em>, no “two waters” cuando hablamos de agua en general.</p>
<table><thead><tr><th>Uncountable noun</th><th>Correct phrase</th><th>Not for general quantity</th></tr></thead><tbody>
<tr><td>water</td><td>some water</td><td>two waters</td></tr>
<tr><td>rice</td><td>some rice</td><td>three rices</td></tr>
<tr><td>bread</td><td>some bread</td><td>two breads</td></tr>
<tr><td>milk</td><td>some milk</td><td>many milk</td></tr>
<tr><td>cheese</td><td>some cheese</td><td>many cheese</td></tr>
</tbody></table>
<h3>3. Count a portion or container</h3>
<p>Para contar una cantidad de algo incontable, podemos contar el recipiente o la porción: <em>a glass of water</em>, <em>two bottles of milk</em>, <em>a cup of coffee</em>, <em>a piece of cheese</em>, <em>two slices of bread</em>.</p>
<h3>4. A / an with singular countable nouns</h3>
<p>Usa <em>a</em> o <em>an</em> con un sustantivo contable singular: <em>a banana</em>, <em>an apple</em>, <em>a sandwich</em>, <em>an egg</em>. La elección depende del sonido inicial, no solo de la letra.</p>
<h3>5. Guided practice</h3>
<ol><li>Is rice countable or uncountable in “some rice”?</li><li>Choose: one apple / one apples.</li><li>Choose: a milk / some milk.</li><li>Complete: two ______ of bread. (slices / milks)</li><li>Complete: ______ orange. (a / an)</li></ol>
<h3>6. Independent practice</h3>
<p>Divide these words into two columns: <em>apple, water, egg, rice, bread, banana, milk, sandwich, cheese, tomato</em>. Then write five correct phrases, including two container phrases such as <em>a glass of water</em>.</p>
HTML,
    ],
    [
        'idnumber' => 'UDO-ENG-A1-U04-L03',
        'name' => 'A1.4 · Lección 3 — A, an and some',
        'intro' => 'Artículos a/an y cuantificador some para pedir y describir comida.',
        'html' => <<<'HTML'
<h2>Lesson 3 — A, an and some</h2>
<p><strong>Tiempo orientativo:</strong> 60–75 minutos. <strong>Resultado:</strong> elegir <em>a</em>, <em>an</em> o <em>some</em> en expresiones frecuentes de alimentos y bebidas.</p>
<h3>1. A and an</h3>
<p>Usa <em>a</em> delante de un sonido consonántico: <em>a banana, a sandwich, a coffee</em>. Usa <em>an</em> delante de un sonido vocálico: <em>an apple, an egg, an orange</em>.</p>
<table><thead><tr><th>A</th><th>An</th></tr></thead><tbody>
<tr><td>a tomato</td><td>an apple</td></tr>
<tr><td>a banana</td><td>an orange</td></tr>
<tr><td>a sandwich</td><td>an egg</td></tr>
<tr><td>a glass</td><td>an onion</td></tr>
</tbody></table>
<h3>2. Some with plural countable nouns</h3>
<p>Usa <em>some</em> con sustantivos contables plurales cuando no indicas el número exacto: <em>some apples, some eggs, some bananas</em>.</p>
<h3>3. Some with uncountable nouns</h3>
<p>Usa también <em>some</em> con sustantivos incontables: <em>some water, some rice, some bread, some milk</em>. No agregues una terminación plural a estos sustantivos en este uso.</p>
<h3>4. Requests and offers</h3>
<p>En peticiones corteses afirmativas, <em>some</em> es habitual: <em>Can I have some water, please?</em> También puedes pedir una unidad: <em>Can I have an apple?</em> o <em>I'd like a sandwich, please.</em></p>
<h3>5. Quick comparison</h3>
<table><thead><tr><th>Phrase</th><th>Why?</th></tr></thead><tbody>
<tr><td>a banana</td><td>one singular countable noun</td></tr>
<tr><td>an orange</td><td>one singular countable noun with a vowel sound</td></tr>
<tr><td>some bananas</td><td>plural countable noun, number not specified</td></tr>
<tr><td>some juice</td><td>uncountable noun</td></tr>
</tbody></table>
<h3>6. Guided practice</h3>
<ol><li>Choose: a / an egg.</li><li>Choose: a / an tomato.</li><li>Complete: Can I have ______ water, please?</li><li>Complete: There are ______ apples on the table.</li><li>Correct: I'd like an sandwich.</li></ol>
<h3>7. Independent practice</h3>
<p>Write eight shopping-list phrases: three with <em>a</em>, two with <em>an</em> and three with <em>some</em>. Include at least two plural countable nouns and two uncountable nouns.</p>
HTML,
    ],
    [
        'idnumber' => 'UDO-ENG-A1-U04-L04',
        'name' => 'A1.4 · Lección 4 — How much and how many',
        'intro' => 'Preguntas por cantidades y precios.',
        'html' => <<<'HTML'
<h2>Lesson 4 — How much and how many</h2>
<p><strong>Tiempo orientativo:</strong> 60–75 minutos. <strong>Resultado:</strong> preguntar por la cantidad de alimentos y por el precio de un producto.</p>
<h3>1. How many with countable plural nouns</h3>
<p>Usa <em>How many</em> para preguntar por un número de unidades: <em>How many apples do you need?</em> — <em>Three apples.</em> / <em>How many eggs are there?</em> — <em>Six.</em></p>
<h3>2. How much with uncountable nouns</h3>
<p>Usa <em>How much</em> para preguntar por una cantidad de algo incontable: <em>How much rice do you want?</em> — <em>A little, please.</em> / <em>How much water do we need?</em> — <em>Some water.</em></p>
<table><thead><tr><th>Question</th><th>Word</th><th>Reason</th></tr></thead><tbody>
<tr><td>How many apples?</td><td>many</td><td>apples can be counted</td></tr>
<tr><td>How many sandwiches?</td><td>many</td><td>sandwiches can be counted</td></tr>
<tr><td>How much milk?</td><td>much</td><td>milk is uncountable here</td></tr>
<tr><td>How much bread?</td><td>much</td><td>bread is uncountable here</td></tr>
</tbody></table>
<h3>3. How much for a price</h3>
<p><em>How much is it?</em> pregunta el precio de un producto singular. <em>How much are they?</em> pregunta el precio de varios productos. Ejemplos: <em>How much is the coffee? It's three dollars.</em> — <em>How much are the apples? They're two dollars.</em></p>
<h3>4. Answer with quantities</h3>
<p>En respuestas sencillas puedes usar un número para contables: <em>How many eggs? — Four.</em> Para incontables puedes responder con una cantidad general: <em>How much juice? — Some, please.</em> También puedes indicar un recipiente: <em>A glass of water, please.</em></p>
<h3>5. Guided practice</h3>
<ol><li>How ______ oranges are there? (much / many)</li><li>How ______ milk do you want? (much / many)</li><li>Complete: How much ______ the sandwich?</li><li>Choose: How much are it? / How much is it?</li><li>Write one question about apples and one about rice.</li></ol>
<h3>6. Independent practice</h3>
<p>Imagine you are shopping. Write six questions: two with <em>How many</em>, two with <em>How much</em> for quantities, and two about prices. Add a short answer to each question. Use fictional prices.</p>
HTML,
    ],
    [
        'idnumber' => 'UDO-ENG-A1-U04-L05',
        'name' => 'A1.4 · Lección 5 — Ordering politely',
        'intro' => 'Pedir alimentos y bebidas con fórmulas corteses.',
        'html' => <<<'HTML'
<h2>Lesson 5 — Ordering politely</h2>
<p><strong>Tiempo orientativo:</strong> 60–75 minutos. <strong>Resultado:</strong> pedir comida y bebida, preguntar qué ofrece un lugar y agradecer de manera cortés.</p>
<h3>1. Useful expressions</h3>
<table><thead><tr><th>Expression</th><th>Use</th><th>Example</th></tr></thead><tbody>
<tr><td>Can I have…?</td><td>ask for something</td><td>Can I have a tea, please?</td></tr>
<tr><td>I'd like…</td><td>say what you want politely</td><td>I'd like a sandwich, please.</td></tr>
<tr><td>Anything else?</td><td>ask if the customer wants more</td><td>Anything else? — Some water, please.</td></tr>
<tr><td>How much is it?</td><td>ask for the price</td><td>How much is it? — Five dollars.</td></tr>
<tr><td>Here you are.</td><td>give an item or payment</td><td>Here you are. — Thank you.</td></tr>
<tr><td>Thank you / You're welcome</td><td>show politeness</td><td>Thank you. — You're welcome.</td></tr>
</tbody></table>
<h3>2. A café conversation</h3>
<table><thead><tr><th>Speaker</th><th>Dialogue</th></tr></thead><tbody>
<tr><td>Server</td><td>Hello. Can I help you?</td></tr>
<tr><td>Customer</td><td>Yes, can I have a coffee and a cheese sandwich, please?</td></tr>
<tr><td>Server</td><td>Of course. Anything else?</td></tr>
<tr><td>Customer</td><td>A glass of water, please. How much is it?</td></tr>
<tr><td>Server</td><td>It's eight dollars.</td></tr>
<tr><td>Customer</td><td>Here you are.</td></tr>
<tr><td>Server</td><td>Thank you. Have a nice day!</td></tr>
</tbody></table>
<h3>3. Can I have or I'd like?</h3>
<p>Las dos expresiones sirven para pedir de manera cortés. <em>Can I have a tea, please?</em> pregunta si puedes recibirlo. <em>I'd like a tea, please.</em> expresa lo que deseas. Añadir <em>please</em> ayuda a que la petición suene amable.</p>
<h3>4. Clarify an order</h3>
<ul><li><em>Anything else?</em> — <em>No, thank you.</em></li><li><em>For here or to go?</em> — <em>To go, please.</em></li><li><em>Would you like water?</em> — <em>Yes, please.</em></li></ul>
<p>En este nivel, concéntrate en entender las expresiones principales y responder con frases breves.</p>
<h3>5. Guided practice</h3>
<ol><li>Complete: Can I ______ a coffee, please?</li><li>What can the server say to ask if the customer wants more?</li><li>Choose the polite request: Give me water / Can I have some water, please?</li><li>Complete: Here you are. — ______ you.</li><li>Write a two-line exchange ordering a drink.</li></ol>
<h3>6. Independent practice</h3>
<p>Write a dialogue of six to eight lines. Include a greeting, one drink, one food item, a question about the price, a payment or delivery phrase, and a thank-you. You can invent all menu items and prices.</p>
HTML,
    ],
    [
        'idnumber' => 'UDO-ENG-A1-U04-L06',
        'name' => 'A1.4 · Lección 6 — Menus, numbers and prices',
        'intro' => 'Leer menús sencillos, números y precios.',
        'html' => <<<'HTML'
<h2>Lesson 6 — Menus, numbers and prices</h2>
<p><strong>Tiempo orientativo:</strong> 60–75 minutos. <strong>Resultado:</strong> localizar alimentos, bebidas y precios en un menú sencillo.</p>
<h3>1. Numbers and prices</h3>
<table><thead><tr><th>Number</th><th>English</th><th>Number</th><th>English</th></tr></thead><tbody>
<tr><td>13</td><td>thirteen</td><td>30</td><td>thirty</td></tr>
<tr><td>14</td><td>fourteen</td><td>40</td><td>forty</td></tr>
<tr><td>15</td><td>fifteen</td><td>50</td><td>fifty</td></tr>
<tr><td>16</td><td>sixteen</td><td>60</td><td>sixty</td></tr>
<tr><td>17</td><td>seventeen</td><td>70</td><td>seventy</td></tr>
<tr><td>18</td><td>eighteen</td><td>80</td><td>eighty</td></tr>
<tr><td>19</td><td>nineteen</td><td>90</td><td>ninety</td></tr>
<tr><td>20</td><td>twenty</td><td>100</td><td>one hundred</td></tr>
</tbody></table>
<p>Presta atención a la diferencia entre <em>thirteen</em> (13) y <em>thirty</em> (30), y entre <em>fifteen</em> (15) y <em>fifty</em> (50). La sílaba tónica suele ayudarte a distinguirlos.</p>
<h3>2. Read a menu</h3>
<table><thead><tr><th>Café Sol</th><th>Price</th></tr></thead><tbody>
<tr><td>Coffee</td><td>$3.00</td></tr>
<tr><td>Tea</td><td>$2.00</td></tr>
<tr><td>Cheese sandwich</td><td>$5.00</td></tr>
<tr><td>Chicken soup</td><td>$4.50</td></tr>
<tr><td>Apple juice</td><td>$2.50</td></tr>
<tr><td>Water</td><td>Free</td></tr>
</tbody></table>
<h3>3. Ask and answer about the menu</h3>
<ul><li><em>How much is the tea?</em> — <em>It's two dollars.</em></li><li><em>How much is the soup?</em> — <em>It's four dollars fifty.</em></li><li><em>Is the water free?</em> — <em>Yes, it is.</em></li><li><em>Can I have the cheese sandwich, please?</em> — <em>Of course.</em></li></ul>
<h3>4. Read for details</h3>
<p>Primero localiza el nombre del producto. Después busca su precio en la misma fila. No confundas el precio de una bebida con el de un plato. Si el menú dice <em>free</em>, el producto no tiene costo.</p>
<h3>5. Guided practice</h3>
<ol><li>How much is the coffee?</li><li>Which item costs four dollars fifty?</li><li>Is water free or five dollars?</li><li>Write 30 and 13 in English.</li><li>Which is more expensive: tea or a cheese sandwich?</li></ol>
<h3>6. Independent practice</h3>
<p>Create a menu with five items and realistic fictional prices. Write three questions and answers about the menu. Include one item that is free and one price with fifty cents.</p>
HTML,
    ],
    [
        'idnumber' => 'UDO-ENG-A1-U04-L07',
        'name' => 'A1.4 · Lección 7 — Read, listen, order and integrate',
        'intro' => 'Integración de vocabulario, cantidades, precios y conversación en un café.',
        'html' => <<<'HTML'
<h2>Lesson 7 — Read, listen, order and integrate</h2>
<p><strong>Tiempo orientativo:</strong> 90–110 minutos. <strong>Resultado:</strong> comprender un menú y realizar un pedido sencillo utilizando cantidades y precios.</p>
<h3>1. Reading — The Green Café</h3>
<blockquote><p>The Green Café opens at seven in the morning. It serves breakfast and lunch. For breakfast, customers can have eggs, bread, fruit and coffee. A cup of coffee costs three dollars. Tea costs two dollars. A cheese sandwich costs five dollars, and a bowl of soup costs four dollars fifty. The café also has water. Water is free. The menu has some vegetarian options, but customers can ask the staff about the ingredients. On Saturdays, the café is busy, so customers sometimes wait for a table.</p></blockquote>
<h3>2. Reading comprehension</h3>
<ol><li>What time does the café open?</li><li>Which meals does it serve?</li><li>How much is a cup of coffee?</li><li>How much is a cheese sandwich?</li><li>Is water free?</li><li>When is the café busy?</li><li>Can customers ask about ingredients?</li></ol>
<p>Responde con oraciones breves en inglés y verifica cada respuesta en el texto.</p>
<h3>3. Listening — At the café</h3>
<p>Abre la página principal de la unidad A1.4 y reproduce el diálogo de audio. Escucha una vez sin leer, luego anota los productos y el precio. En la tercera escucha repite las peticiones corteses y las respuestas del servidor.</p>
<p><!-- UDO_A14_OVERVIEW_LINK --></p>
<p>El audio es una práctica de comprensión, no una evaluación calificada por sí solo.</p>
<h3>4. Writing — A café order</h3>
<p>Escribe un diálogo de <strong>6–8 líneas</strong>. Pide una bebida y un alimento, pregunta el precio y agradece. Usa al menos una petición cortés (<em>Can I have…?</em> o <em>I'd like…</em>), una forma entre <em>a/an/some</em> y una cantidad o precio. Puedes inventar el menú y los precios.</p>
<h3>5. Revising your dialogue</h3>
<ul><li>¿Tiene entre seis y ocho líneas?</li><li>¿Incluí un saludo y una petición cortés?</li><li>¿Pedí una bebida y un alimento?</li><li>¿Usé a/an/some correctamente?</li><li>¿Pregunté el precio y agradecí?</li><li>¿Los precios y números se entienden?</li></ul>
<h3>6. Speaking — individual practice</h3>
<p>Practica un juego de roles de 45–60 segundos. Actúa como cliente: saluda, pide una bebida y un alimento, pregunta cuánto cuesta y agradece. Puedes imaginar las respuestas del camarero. Esta práctica oral es de autoestudio y no una calificación oral certificable.</p>
<h3>7. Unit project and assessment</h3>
<p>Crea un menú pequeño con cinco productos y sus precios. Después escribe un pedido de seis a ocho líneas y practícalo oralmente. Completa el banco de práctica A1.4 y la evaluación objetiva complementaria. El logro integral A1 sigue dependiendo de las evidencias de las cuatro destrezas en la evaluación final del nivel.</p>
HTML,
    ],
];

$englisha14overviewcm = $DB->get_record('course_modules', [
    'course' => $englishcourse->id,
    'idnumber' => 'UDO-ENG-A1-U04',
], 'id', IGNORE_MISSING);
if ($englisha14overviewcm) {
    $englisha14url = $CFG->wwwroot . '/mod/page/view.php?id=' . (int)$englisha14overviewcm->id;
    $englisha14link = '<p><a href="' . s($englisha14url) . '">Abrir la página principal de A1.4 y escuchar el diálogo de Listening</a>.</p>';
    $a14lessonpages[6]['html'] = str_replace('<!-- UDO_A14_OVERVIEW_LINK -->', $englisha14link, $a14lessonpages[6]['html']);
}

$englisha14pagescreated = 0;
$englisha14pagesupdated = 0;
$englisha14pageerrors = 0;
foreach ($a14lessonpages as $lesson) {
    $idnumber = $lesson['idnumber'];
    $marker = '<!-- UDO_A14_CONTENT_' . substr($idnumber, -3) . '_V1 -->';
    $existingcm = $DB->get_record('course_modules', [
        'course' => $englishcourse->id,
        'idnumber' => $idnumber,
    ], 'id,instance', IGNORE_MISSING);

    if (!$existingcm) {
        $moduleinfo = (object)[
            'modulename' => 'page',
            'module' => (int)$englishpagemodule->id,
            'course' => (int)$englishcourse->id,
            'section' => 4,
            'name' => $lesson['name'],
            'intro' => $lesson['intro'],
            'introformat' => FORMAT_HTML,
            'content' => $marker . "\n" . $lesson['html'],
            'contentformat' => FORMAT_HTML,
            'display' => RESOURCELIB_DISPLAY_AUTO,
            'printintro' => 0,
            'printlastmodified' => 0,
            'revision' => 1,
            'legacyfiles' => 0,
            'visible' => 1,
            'visibleoncoursepage' => 1,
            'completion' => COMPLETION_VIEWED,
            'completionview' => 1,
            'completionexpected' => 0,
            'cmidnumber' => $idnumber,
            'groupmode' => 0,
            'groupingid' => 0,
            'showdescription' => 0,
        ];
        try {
            add_moduleinfo($moduleinfo, $englishcourse);
            $englisha14pagescreated++;
        } catch (Throwable $e) {
            $englisha14pageerrors++;
            mtrace('udo: unable to create A1.4 lesson page ' . $idnumber . ': ' . $e->getMessage());
            continue;
        }
    } else {
        $existingpage = $DB->get_record('page', ['id' => $existingcm->instance], '*', IGNORE_MISSING);
        if ($existingpage && strpos((string)$existingpage->content, $marker) === false) {
            // Preserve any previously authored page content and append this version once.
            $existingpage->content = rtrim((string)$existingpage->content) . "\n\n" . $marker . "\n" . $lesson['html'];
            $existingpage->revision = (int)$existingpage->revision + 1;
            $existingpage->timemodified = time();
            $DB->update_record('page', $existingpage);
            $englisha14pagesupdated++;
        }
    }
}

$englisha14indexmarker = '<!-- UDO_A1_4_LESSON_INDEX_V1 -->';
$englisha14basecm = $DB->get_record('course_modules', [
    'course' => $englishcourse->id,
    'idnumber' => 'UDO-ENG-A1-U04',
], 'id,instance', IGNORE_MISSING);
if ($englisha14basecm) {
    $englisha14basepage = $DB->get_record('page', ['id' => $englisha14basecm->instance], '*', IGNORE_MISSING);
    if ($englisha14basepage && strpos((string)$englisha14basepage->content, $englisha14indexmarker) === false) {
        $links = '';
        foreach ($a14lessonpages as $lesson) {
            $lessoncm = $DB->get_record('course_modules', [
                'course' => $englishcourse->id,
                'idnumber' => $lesson['idnumber'],
            ], 'id', IGNORE_MISSING);
            if ($lessoncm) {
                $url = $CFG->wwwroot . '/mod/page/view.php?id=' . (int)$lessoncm->id;
                $links .= '<li><a href="' . s($url) . '">' . format_string($lesson['name']) . '</a></li>';
            }
        }
        if ($links !== '') {
            $englisha14basepage->content = rtrim((string)$englisha14basepage->content)
                . "\n\n" . $englisha14indexmarker
                . '<h3>Ruta completa de la unidad A1.4</h3><p>Estudia las siete lecciones en orden, escucha el diálogo y completa las actividades de práctica y evaluación.</p><ol>'
                . $links . '</ol>';
            $englisha14basepage->revision = (int)$englisha14basepage->revision + 1;
            $englisha14basepage->timemodified = time();
            $DB->update_record('page', $englisha14basepage);
            $englisha14pagesupdated++;
        }
    }
}
if ($englisha14pagescreated > 0 || $englisha14pagesupdated > 0) {
    rebuild_course_cache($englishcourse->id, true);
}
mtrace('udo: A1.4 seven-lesson sequence ensured; created=' . $englisha14pagescreated
    . '; appended=' . $englisha14pagesupdated
    . '; errors=' . $englisha14pageerrors . '.');



$a15lessonpages = [
    [
        'idnumber' => 'UDO-ENG-A1-U05-L01',
        'name' => 'A1.5 · Lección 1 — Places in town',
        'intro' => 'Vocabulario de lugares y servicios de la ciudad.',
        'html' => <<<'HTML'
<h2>Lesson 1 — Places in town</h2>
<p><strong>Tiempo orientativo:</strong> 60–75 minutos. <strong>Resultado:</strong> reconocer lugares públicos y decir dónde están en una ciudad imaginaria.</p>
<h3>1. Places and services</h3>
<table><thead><tr><th>English</th><th>Español</th><th>Example</th></tr></thead><tbody>
<tr><td>bank</td><td>banco</td><td>The bank is on Main Street.</td></tr>
<tr><td>train station / bus station</td><td>estación de tren / autobús</td><td>The station is near the park.</td></tr>
<tr><td>library</td><td>biblioteca</td><td>I read books at the library.</td></tr>
<tr><td>park</td><td>parque</td><td>There is a park in the town.</td></tr>
<tr><td>hospital / clinic</td><td>hospital / clínica</td><td>The clinic is next to the bank.</td></tr>
<tr><td>supermarket</td><td>supermercado</td><td>We buy food at the supermarket.</td></tr>
<tr><td>school</td><td>escuela</td><td>The school is opposite the park.</td></tr>
<tr><td>restaurant / café</td><td>restaurante / café</td><td>There is a café near the station.</td></tr>
<tr><td>museum</td><td>museo</td><td>The museum is on King Street.</td></tr>
<tr><td>pharmacy</td><td>farmacia</td><td>The pharmacy is between the bank and the café.</td></tr>
</tbody></table>
<h3>2. Street words</h3>
<p><em>street</em> = calle; <em>road</em> = vía/carretera; <em>corner</em> = esquina; <em>traffic lights</em> = semáforo; <em>crossroads</em> = cruce; <em>bridge</em> = puente; <em>square</em> = plaza. Example: <em>Turn left at the corner.</em></p>
<h3>3. Ask what is in a town</h3>
<ul><li><em>Is there a library?</em> — <em>Yes, there is.</em></li><li><em>Are there any banks?</em> — <em>Yes, there are two.</em></li><li><em>Is there a hospital?</em> — <em>No, there isn't. There is a clinic.</em></li></ul>
<h3>4. Read a simple town description</h3>
<blockquote><p>Green Town is small. There is a park near the station. There is a library on Main Street. There are two banks. There is a supermarket opposite the park. There isn't a hospital, but there is a clinic.</p></blockquote>
<h3>5. Guided practice</h3>
<ol><li>Name three places where people can go in a town.</li><li>Which place has books: a library or a bank?</li><li>Which place sells food: a supermarket or a station?</li><li>Complete: There is a ______ near the station. (park / parks)</li><li>Write one sentence about an imaginary town.</li></ol>
<h3>6. Independent practice</h3>
<p>Choose a fictional town name. List six public places in it and write three simple sentences describing the places. Do not use your real address or describe how to reach your home.</p>
<h3>7. Check your learning</h3>
<p>Can you recognize at least eight places in town? Can you say which place has books, sells food or provides medical help? Review the table and repeat each word aloud.</p>
HTML,
    ],
    [
        'idnumber' => 'UDO-ENG-A1-U05-L02',
        'name' => 'A1.5 · Lección 2 — There is and there are',
        'intro' => 'Describir la existencia de lugares con there is/there are.',
        'html' => <<<'HTML'
<h2>Lesson 2 — There is and there are</h2>
<p><strong>Tiempo orientativo:</strong> 60–75 minutos. <strong>Resultado:</strong> describir los lugares que existen en una ciudad usando singular y plural.</p>
<h3>1. There is with one place</h3>
<p>Usa <em>there is</em> con un sustantivo singular: <em>There is a library. There is a park near the station. There is an old museum.</em> La forma corta es <em>there's</em>.</p>
<h3>2. There are with two or more places</h3>
<p>Usa <em>there are</em> con sustantivos plurales: <em>There are two banks. There are three cafés on this street.</em></p>
<table><thead><tr><th>Singular</th><th>Plural</th></tr></thead><tbody>
<tr><td>There is a park.</td><td>There are two parks.</td></tr>
<tr><td>There is a bank.</td><td>There are three banks.</td></tr>
<tr><td>There is a library.</td><td>There are two libraries.</td></tr>
</tbody></table>
<h3>3. Negative forms</h3>
<p>Para decir que algo no existe en el lugar, usa <em>there isn't</em> con singular y <em>there aren't</em> con plural: <em>There isn't a hospital. There aren't any cinemas.</em></p>
<h3>4. Any in negative plural statements</h3>
<p>En frases negativas plurales, <em>any</em> es frecuente: <em>There aren't any banks near the park.</em> La frase <em>There are no banks near the park</em> también es correcta, pero practica primero la estructura con <em>aren't any</em>.</p>
<h3>5. Compare the subject</h3>
<p>No uses <em>there is</em> con un plural ni <em>there are</em> con un singular: <em>There is a school</em>; <em>There are two schools</em>.</p>
<h3>6. Guided practice</h3>
<ol><li>______ a library near here. (There is / There are)</li><li>There ______ two parks in the town. (is / are)</li><li>Complete: There ______ a hospital. (isn't / aren't)</li><li>Complete: There aren't ______ banks on this street. (any / a)</li><li>Correct: There is two supermarkets.</li></ol>
<h3>7. Independent practice</h3>
<p>Describe an imaginary town in five sentences. Include at least three affirmative sentences and one negative sentence. Use <em>there is</em> once, <em>there are</em> twice, and <em>there isn't</em> or <em>there aren't</em> once.</p>
HTML,
    ],
    [
        'idnumber' => 'UDO-ENG-A1-U05-L03',
        'name' => 'A1.5 · Lección 3 — Questions with is there and are there',
        'intro' => 'Preguntar por la existencia y responder brevemente.',
        'html' => <<<'HTML'
<h2>Lesson 3 — Questions with Is there and Are there?</h2>
<p><strong>Tiempo orientativo:</strong> 60–75 minutos. <strong>Resultado:</strong> preguntar si un lugar existe y responder con yes/no short answers.</p>
<h3>1. Questions with a singular noun</h3>
<p>Coloca <em>is</em> al inicio: <em>Is there a bank near here?</em> — <em>Yes, there is.</em> / <em>No, there isn't.</em></p>
<h3>2. Questions with plural nouns</h3>
<p>Coloca <em>are</em> al inicio: <em>Are there any parks in the town?</em> — <em>Yes, there are.</em> / <em>No, there aren't.</em></p>
<table><thead><tr><th>Question</th><th>Yes</th><th>No</th></tr></thead><tbody>
<tr><td>Is there a library?</td><td>Yes, there is.</td><td>No, there isn't.</td></tr>
<tr><td>Are there any banks?</td><td>Yes, there are.</td><td>No, there aren't.</td></tr>
</tbody></table>
<h3>3. Ask where a place is</h3>
<p>Usa <em>Where is the station?</em> para preguntar por un lugar conocido. Usa <em>Where are the shops?</em> para preguntar por varios. La palabra interrogativa va antes del verbo <em>be</em>.</p>
<h3>4. Polite questions</h3>
<ul><li><em>Excuse me, is there a library near here?</em></li><li><em>Excuse me, are there any cafés on this street?</em></li><li><em>Can you help me, please?</em></li></ul>
<p>Comienza con <em>Excuse me</em> cuando necesitas llamar la atención de una persona desconocida de manera amable.</p>
<h3>5. Guided practice</h3>
<ol><li>______ there a supermarket? (Is / Are)</li><li>______ there any parks? (Is / Are)</li><li>Answer: Is there a library? (yes)</li><li>Answer: Are there any hospitals? (no)</li><li>Put in order: there / a bank / is / near here?</li></ol>
<h3>6. Independent practice</h3>
<p>Write six questions about an imaginary town: three with <em>Is there</em> and three with <em>Are there</em>. Add a short answer to each one. Use fictional public places.</p>
<h3>7. Self-check</h3>
<p>For one place, start with <em>Is there</em>. For two or more places, start with <em>Are there</em>. Check that your short answer repeats the same form: <em>Yes, there is</em> or <em>No, there aren't</em>.</p>
HTML,
    ],
    [
        'idnumber' => 'UDO-ENG-A1-U05-L04',
        'name' => 'A1.5 · Lección 4 — Prepositions of place',
        'intro' => 'Ubicar lugares con next to, between, opposite y otras preposiciones.',
        'html' => <<<'HTML'
<h2>Lesson 4 — Prepositions of place</h2>
<p><strong>Tiempo orientativo:</strong> 60–75 minutos. <strong>Resultado:</strong> explicar la ubicación de un lugar con preposiciones frecuentes.</p>
<h3>1. Key prepositions</h3>
<table><thead><tr><th>English</th><th>Español</th><th>Example</th></tr></thead><tbody>
<tr><td>next to</td><td>al lado de</td><td>The bank is next to the library.</td></tr>
<tr><td>between</td><td>entre dos lugares</td><td>The café is between the bank and the park.</td></tr>
<tr><td>opposite</td><td>enfrente de</td><td>The supermarket is opposite the station.</td></tr>
<tr><td>in front of</td><td>delante de</td><td>The bus is in front of the school.</td></tr>
<tr><td>behind</td><td>detrás de</td><td>The garden is behind the library.</td></tr>
<tr><td>near</td><td>cerca de</td><td>The park is near the station.</td></tr>
<tr><td>on the corner</td><td>en la esquina</td><td>The pharmacy is on the corner.</td></tr>
</tbody></table>
<h3>2. Use is with a singular place</h3>
<p>El modelo es <strong>place + is + preposition + place</strong>: <em>The library is next to the bank.</em> / <em>The café is opposite the park.</em></p>
<h3>3. Use are with plural places</h3>
<p>Con un sujeto plural, usa <em>are</em>: <em>The shops are near the station.</em> / <em>The banks are on Main Street.</em></p>
<h3>4. Between needs two reference points</h3>
<p><em>Between</em> normalmente presenta los dos lugares de referencia con <em>and</em>: <em>The café is between the park and the station.</em></p>
<h3>5. Guided practice</h3>
<ol><li>The library is ______ the bank and the park. (between / under)</li><li>The supermarket is ______ the school. It is on the other side of the street. (opposite / behind)</li><li>The café is ______ to the station. (next / between)</li><li>Complete: The shops ______ near the park. (is / are)</li><li>Write a sentence using behind.</li></ol>
<h3>6. Independent practice</h3>
<p>Imagine a simple street with a library, a bank, a park, a café and a station. Write five sentences describing where the places are. Use five different prepositions and keep all locations fictional and public.</p>
HTML,
    ],
    [
        'idnumber' => 'UDO-ENG-A1-U05-L05',
        'name' => 'A1.5 · Lección 5 — Imperatives for directions',
        'intro' => 'Dar instrucciones sencillas para caminar por la ciudad.',
        'html' => <<<'HTML'
<h2>Lesson 5 — Imperatives for directions</h2>
<p><strong>Tiempo orientativo:</strong> 60–75 minutos. <strong>Resultado:</strong> dar instrucciones sencillas usando imperativos para guiar a una persona entre lugares públicos.</p>
<h3>1. Direction verbs</h3>
<table><thead><tr><th>Expression</th><th>Español</th><th>Example</th></tr></thead><tbody>
<tr><td>Go straight.</td><td>Sigue derecho.</td><td>Go straight for one block.</td></tr>
<tr><td>Turn left.</td><td>Gira a la izquierda.</td><td>Turn left at the corner.</td></tr>
<tr><td>Turn right.</td><td>Gira a la derecha.</td><td>Turn right at the traffic lights.</td></tr>
<tr><td>Cross the street.</td><td> cruza la calle.</td><td>Cross the street carefully.</td></tr>
<tr><td>Take the first street.</td><td>Toma la primera calle.</td><td>Take the first street on the left.</td></tr>
<tr><td>Stop here.</td><td>Detente aquí.</td><td>Stop in front of the library.</td></tr>
</tbody></table>
<h3>2. Imperative form</h3>
<p>Para dar una instrucción, usa el verbo en forma base al comienzo: <em>Go straight. Turn left. Cross the street.</em> No agregues <em>-s</em> ni uses <em>to</em> después del verbo en estas instrucciones.</p>
<h3>3. Add a landmark</h3>
<p>Una referencia pública facilita la ruta: <em>Turn left at the bank.</em> / <em>Go straight to the station.</em> / <em>The library is next to the park.</em></p>
<h3>4. Make the route clear</h3>
<p>Divide la ruta en pasos cortos y en orden. Usa primero una instrucción y después la siguiente: <em>Go straight. Turn right at the corner. The bank is on your left.</em></p>
<h3>5. Guided practice</h3>
<ol><li>Choose: Go straight / Goes straight.</li><li>Complete: Turn ______ at the corner. (left / between)</li><li>Put in order: left / turn / at / the bank.</li><li>Correct: To turn right at the station.</li><li>Write two instructions to reach a library from a park.</li></ol>
<h3>6. Independent practice</h3>
<p>Draw a small imaginary map with four public places. Write four numbered directions from the station to the library. Use <em>go straight</em>, <em>turn left/right</em> and at least one landmark. Do not draw or describe your real home route.</p>
HTML,
    ],
    [
        'idnumber' => 'UDO-ENG-A1-U05-L06',
        'name' => 'A1.5 · Lección 6 — Asking for and giving directions',
        'intro' => 'Conversaciones breves para pedir y dar indicaciones.',
        'html' => <<<'HTML'
<h2>Lesson 6 — Asking for and giving directions</h2>
<p><strong>Tiempo orientativo:</strong> 60–75 minutos. <strong>Resultado:</strong> pedir indicaciones de manera cortés y comprender una ruta con referencias públicas.</p>
<h3>1. Ask for help</h3>
<ul><li><em>Excuse me, where is the library?</em></li><li><em>Is there a supermarket near here?</em></li><li><em>How do I get to the station?</em></li><li><em>Can you help me, please?</em></li></ul>
<h3>2. Give a simple route</h3>
<ul><li><em>Go straight on this street.</em></li><li><em>Turn left at the corner.</em></li><li><em>Take the second street on the right.</em></li><li><em>It's next to the bank.</em></li></ul>
<h3>3. Model dialogue</h3>
<table><thead><tr><th>Speaker</th><th>Dialogue</th></tr></thead><tbody>
<tr><td>A</td><td>Excuse me. Is there a library near here?</td></tr>
<tr><td>B</td><td>Yes. Go straight on this street. Turn left at the corner. The library is next to the bank.</td></tr>
<tr><td>A</td><td>Thank you. Is there a supermarket too?</td></tr>
<tr><td>B</td><td>Yes, there is. It's between the park and the station.</td></tr>
</tbody></table>
<h3>4. Listen for landmarks and turns</h3>
<p>Al escuchar, identifica primero el destino (library, supermarket), luego las instrucciones (go straight, turn left) y finalmente el punto de referencia (bank, park, station). No supongas calles o pasos que el hablante no menciona.</p>
<h3>5. Guided practice</h3>
<ol><li>What place does the visitor ask for?</li><li>Which direction does the speaker give first?</li><li>Where is the library?</li><li>What two places is the supermarket between?</li><li>Which phrase is polite at the beginning of a request?</li></ol>
<h3>6. Independent practice</h3>
<p>Write a conversation of six to eight lines. One person asks how to get to a library; the other gives three simple instructions and one landmark. Add a polite opening and a thank-you. Use an imaginary town only.</p>
HTML,
    ],
    [
        'idnumber' => 'UDO-ENG-A1-U05-L07',
        'name' => 'A1.5 · Lección 7 — Read, listen and navigate an imaginary town',
        'intro' => 'Integración de lectura, escucha, instrucciones y descripción de lugares.',
        'html' => <<<'HTML'
<h2>Lesson 7 — Read, listen and navigate an imaginary town</h2>
<p><strong>Tiempo orientativo:</strong> 90–110 minutos. <strong>Resultado:</strong> comprender una descripción de ciudad y explicar una ruta sencilla entre lugares públicos.</p>
<h3>1. Reading — A walk in River Town</h3>
<blockquote><p>River Town is a small town. There is a train station on King Street. There is a park opposite the station. There are two banks next to the library. There is a supermarket between the park and the bus station. There isn't a hospital, but there is a clinic behind the library. The museum is on the corner of King Street and Green Road. On Saturday, visitors walk to the park and buy food at the supermarket.</p></blockquote>
<h3>2. Reading comprehension</h3>
<ol><li>Where is the train station?</li><li>What is opposite the station?</li><li>How many banks are there?</li><li>Where is the supermarket?</li><li>Is there a hospital?</li><li>Where is the clinic?</li><li>Where is the museum?</li></ol>
<p>Responde en inglés con frases cortas y usa la lectura para verificar cada dato.</p>
<h3>3. Listening — Asking for directions</h3>
<p>Abre la página principal de A1.5 y reproduce el diálogo. Escucha una vez para identificar el destino. En la segunda escucha, anota las instrucciones en orden. En la tercera escucha, repite las expresiones de dirección y los lugares de referencia.</p>
<p><!-- UDO_A15_OVERVIEW_LINK --></p>
<p>La reproducción del audio es práctica formativa; no constituye por sí sola una calificación de Listening.</p>
<h3>4. Writing — Directions in an imaginary town</h3>
<p>Escribe <strong>5–7 oraciones sencillas</strong> dando direcciones en una ciudad imaginaria. Empieza en un lugar público, por ejemplo la estación, indica cómo llegar a una biblioteca y describe dónde está un segundo lugar. Usa <em>there is/there are</em>, preposiciones de lugar e imperativos. No incluyas tu dirección real ni una ruta hacia tu casa.</p>
<h3>5. Revising your directions</h3>
<ul><li>¿Escribí entre cinco y siete oraciones?</li><li>¿Usé there is con singular y there are con plural?</li><li>¿Incluí al menos dos preposiciones?</li><li>¿Usé imperativos como Go straight o Turn left?</li><li>¿Mi mapa y mis instrucciones usan lugares ficticios?</li></ul>
<h3>6. Speaking — individual practice</h3>
<p>Practica durante 45–60 segundos dando indicaciones desde un lugar público hasta una biblioteca y después hasta otro lugar público imaginario. Utiliza <em>Go straight, turn left/right, next to, opposite</em> o <em>between</em>. Esta es una práctica de autoestudio, no una evaluación oral calificada.</p>
<h3>7. Unit project and assessment</h3>
<p>Dibuja un mapa pequeño de una ciudad imaginaria con seis lugares públicos. Escribe una descripción de cinco a siete oraciones y una ruta desde la estación a la biblioteca. Practica explicar la ruta en voz alta. Después completa el banco de práctica A1.5 y la evaluación objetiva complementaria. El logro integral A1 sigue dependiendo de las evidencias de las cuatro destrezas en la evaluación final del nivel.</p>
HTML,
    ],
];

$englisha15overviewcm = $DB->get_record('course_modules', [
    'course' => $englishcourse->id,
    'idnumber' => 'UDO-ENG-A1-U05',
], 'id', IGNORE_MISSING);
if ($englisha15overviewcm) {
    $englisha15url = $CFG->wwwroot . '/mod/page/view.php?id=' . (int)$englisha15overviewcm->id;
    $englisha15link = '<p><a href="' . s($englisha15url) . '">Abrir la página principal de A1.5 y escuchar el diálogo de Listening</a>.</p>';
    $a15lessonpages[6]['html'] = str_replace('<!-- UDO_A15_OVERVIEW_LINK -->', $englisha15link, $a15lessonpages[6]['html']);
}

$englisha15pagescreated = 0;
$englisha15pagesupdated = 0;
$englisha15pageerrors = 0;
foreach ($a15lessonpages as $lesson) {
    $idnumber = $lesson['idnumber'];
    $marker = '<!-- UDO_A15_CONTENT_' . substr($idnumber, -3) . '_V1 -->';
    $existingcm = $DB->get_record('course_modules', [
        'course' => $englishcourse->id,
        'idnumber' => $idnumber,
    ], 'id,instance', IGNORE_MISSING);

    if (!$existingcm) {
        $moduleinfo = (object)[
            'modulename' => 'page',
            'module' => (int)$englishpagemodule->id,
            'course' => (int)$englishcourse->id,
            'section' => 5,
            'name' => $lesson['name'],
            'intro' => $lesson['intro'],
            'introformat' => FORMAT_HTML,
            'content' => $marker . "\n" . $lesson['html'],
            'contentformat' => FORMAT_HTML,
            'display' => RESOURCELIB_DISPLAY_AUTO,
            'printintro' => 0,
            'printlastmodified' => 0,
            'revision' => 1,
            'legacyfiles' => 0,
            'visible' => 1,
            'visibleoncoursepage' => 1,
            'completion' => COMPLETION_VIEWED,
            'completionview' => 1,
            'completionexpected' => 0,
            'cmidnumber' => $idnumber,
            'groupmode' => 0,
            'groupingid' => 0,
            'showdescription' => 0,
        ];
        try {
            add_moduleinfo($moduleinfo, $englishcourse);
            $englisha15pagescreated++;
        } catch (Throwable $e) {
            $englisha15pageerrors++;
            mtrace('udo: unable to create A1.5 lesson page ' . $idnumber . ': ' . $e->getMessage());
            continue;
        }
    } else {
        $existingpage = $DB->get_record('page', ['id' => $existingcm->instance], '*', IGNORE_MISSING);
        if ($existingpage && strpos((string)$existingpage->content, $marker) === false) {
            // Preserve any previously authored page content and append this version once.
            $existingpage->content = rtrim((string)$existingpage->content) . "\n\n" . $marker . "\n" . $lesson['html'];
            $existingpage->revision = (int)$existingpage->revision + 1;
            $existingpage->timemodified = time();
            $DB->update_record('page', $existingpage);
            $englisha15pagesupdated++;
        }
    }
}

$englisha15indexmarker = '<!-- UDO_A1_5_LESSON_INDEX_V1 -->';
$englisha15basecm = $DB->get_record('course_modules', [
    'course' => $englishcourse->id,
    'idnumber' => 'UDO-ENG-A1-U05',
], 'id,instance', IGNORE_MISSING);
if ($englisha15basecm) {
    $englisha15basepage = $DB->get_record('page', ['id' => $englisha15basecm->instance], '*', IGNORE_MISSING);
    if ($englisha15basepage && strpos((string)$englisha15basepage->content, $englisha15indexmarker) === false) {
        $links = '';
        foreach ($a15lessonpages as $lesson) {
            $lessoncm = $DB->get_record('course_modules', [
                'course' => $englishcourse->id,
                'idnumber' => $lesson['idnumber'],
            ], 'id', IGNORE_MISSING);
            if ($lessoncm) {
                $url = $CFG->wwwroot . '/mod/page/view.php?id=' . (int)$lessoncm->id;
                $links .= '<li><a href="' . s($url) . '">' . format_string($lesson['name']) . '</a></li>';
            }
        }
        if ($links !== '') {
            $englisha15basepage->content = rtrim((string)$englisha15basepage->content)
                . "\n\n" . $englisha15indexmarker
                . '<h3>Ruta completa de la unidad A1.5</h3><p>Estudia las siete lecciones en orden, escucha el diálogo y completa las actividades de práctica y evaluación.</p><ol>'
                . $links . '</ol>';
            $englisha15basepage->revision = (int)$englisha15basepage->revision + 1;
            $englisha15basepage->timemodified = time();
            $DB->update_record('page', $englisha15basepage);
            $englisha15pagesupdated++;
        }
    }
}
if ($englisha15pagescreated > 0 || $englisha15pagesupdated > 0) {
    rebuild_course_cache($englishcourse->id, true);
}
mtrace('udo: A1.5 seven-lesson sequence ensured; created=' . $englisha15pagescreated
    . '; appended=' . $englisha15pagesupdated
    . '; errors=' . $englisha15pageerrors . '.');



$a16lessonpages = [
    [
        'idnumber' => 'UDO-ENG-A1-U06-L01',
        'name' => 'A1.6 · Lección 1 — Free-time activities',
        'intro' => 'Vocabulario de pasatiempos, deportes y actividades recreativas.',
        'html' => <<<'HTML'
<h2>Lesson 1 — Free-time activities</h2>
<p><strong>Tiempo orientativo:</strong> 60–75 minutos. <strong>Resultado:</strong> nombrar actividades de tiempo libre y expresar preferencias sencillas.</p>
<h3>1. Hobbies and activities</h3>
<table><thead><tr><th>English</th><th>Español</th><th>Example</th></tr></thead><tbody>
<tr><td>play football</td><td>jugar fútbol</td><td>I play football on Saturday.</td></tr>
<tr><td>play chess</td><td>jugar ajedrez</td><td>We play chess after class.</td></tr>
<tr><td>listen to music</td><td>escuchar música</td><td>She listens to music at home.</td></tr>
<tr><td>read books</td><td>leer libros</td><td>I read books in my free time.</td></tr>
<tr><td>watch movies</td><td>ver películas</td><td>They watch movies at the weekend.</td></tr>
<tr><td>dance</td><td>bailar</td><td>He likes dancing.</td></tr>
<tr><td>sing</td><td>cantar</td><td>She can sing.</td></tr>
<tr><td>swim</td><td>nadar</td><td>I swim on Sundays.</td></tr>
<tr><td>cook</td><td>cocinar</td><td>We cook together.</td></tr>
<tr><td>take photos</td><td>tomar fotografías</td><td>He takes photos in the park.</td></tr>
<tr><td>ride a bicycle</td><td>montar bicicleta</td><td>They ride bicycles at the weekend.</td></tr>
<tr><td>go for a walk</td><td>salir a caminar</td><td>We go for a walk in the afternoon.</td></tr>
</tbody></table>
<h3>2. Free time and the weekend</h3>
<p><em>Free time</em> is time when you are not working or studying. The <em>weekend</em> is Saturday and Sunday. Useful phrases include <em>after school</em>, <em>in the evening</em>, <em>on Saturday</em> and <em>at the weekend</em>.</p>
<h3>3. Say what you like</h3>
<ul><li><em>I like music.</em></li><li><em>I love football.</em></li><li><em>She likes movies.</em></li><li><em>They don't like chess.</em></li></ul>
<p>En la siguiente lección aprenderás la estructura <em>like/love + verb-ing</em>, por ejemplo <em>I like swimming</em>.</p>
<h3>4. Ask about free time</h3>
<p><em>What do you do in your free time?</em> — <em>I listen to music and read books.</em> / <em>What does Alex like?</em> — <em>He likes playing football.</em></p>
<h3>5. Guided practice</h3>
<ol><li>Name two activities you can do at home.</li><li>Which phrase means escuchar música?</li><li>Which two days are the weekend?</li><li>Complete: I play ______. (football / music)</li><li>Write one activity you like and one you do not like.</li></ol>
<h3>6. Independent practice</h3>
<p>Create a list of six free-time activities. Put a star next to two activities you like and a circle around one activity you do not like. Write three simple sentences about your choices.</p>
HTML,
    ],
    [
        'idnumber' => 'UDO-ENG-A1-U06-L02',
        'name' => 'A1.6 · Lección 2 — Can and can't for ability',
        'intro' => 'Expresar habilidades y limitaciones con can/can’t.',
        'html' => <<<'HTML'
<h2>Lesson 2 — Can and can't for ability</h2>
<p><strong>Tiempo orientativo:</strong> 60–75 minutos. <strong>Resultado:</strong> decir qué habilidades tienes o no tienes y preguntar por las habilidades de otra persona.</p>
<h3>1. Affirmative form</h3>
<p>Usa <em>can</em> para expresar una habilidad: <strong>subject + can + base verb</strong>. La forma es igual para todas las personas: <em>I can swim. She can sing. They can cook.</em></p>
<h3>2. Negative form</h3>
<p>Usa <em>can't</em> (cannot) para decir que no puedes hacer algo: <em>I can't drive. He can't dance. We can't speak Japanese.</em></p>
<table><thead><tr><th>Subject</th><th>Affirmative</th><th>Negative</th></tr></thead><tbody>
<tr><td>I</td><td>I can swim.</td><td>I can't drive.</td></tr>
<tr><td>She</td><td>She can sing.</td><td>She can't cook.</td></tr>
<tr><td>They</td><td>They can dance.</td><td>They can't fly.</td></tr>
</tbody></table>
<h3>3. Important: use the base verb</h3>
<p>Después de <em>can</em> o <em>can't</em>, usa el verbo en su forma base. No agregues <em>to</em> ni <em>-s</em>: <em>She can swim</em>, no “She can to swim” ni “She cans swim”.</p>
<h3>4. Questions and short answers</h3>
<p>Coloca <em>can</em> antes del sujeto: <em>Can you cook?</em> — <em>Yes, I can.</em> / <em>No, I can't.</em> / <em>Can Alex dance?</em> — <em>Yes, he can.</em></p>
<h3>5. Be positive and respectful</h3>
<p>Las habilidades son distintas para cada persona. Puedes responder con sinceridad: <em>I can draw, but I can't sing.</em> No necesitas revelar información personal; puedes inventar las respuestas para practicar.</p>
<h3>6. Guided practice</h3>
<ol><li>She ______ swim. (can / cans)</li><li>I ______ drive. I don't have a licence. (can / can't)</li><li>Complete: Can you ______? (cook / to cook)</li><li>Answer: Can they dance? (yes)</li><li>Correct: He can to play chess.</li></ol>
<h3>7. Independent practice</h3>
<p>Write six sentences about fictional or real abilities: three with <em>can</em> and three with <em>can't</em>. Use at least five different base verbs. Then write two questions beginning with <em>Can you…?</em></p>
HTML,
    ],
    [
        'idnumber' => 'UDO-ENG-A1-U06-L03',
        'name' => 'A1.6 · Lección 3 — Like and love + verb-ing',
        'intro' => 'Hablar de preferencias con verbos terminados en -ing.',
        'html' => <<<'HTML'
<h2>Lesson 3 — Like and love + verb-ing</h2>
<p><strong>Tiempo orientativo:</strong> 60–75 minutos. <strong>Resultado:</strong> expresar actividades favoritas con <em>like/love + verb-ing</em>.</p>
<h3>1. The basic structure</h3>
<p>Después de <em>like</em> o <em>love</em>, puedes usar un verbo terminado en <em>-ing</em>: <em>I like swimming. She loves reading. We like playing football.</em></p>
<table><thead><tr><th>Base verb</th><th>-ing form</th><th>Example</th></tr></thead><tbody>
<tr><td>play</td><td>playing</td><td>I like playing chess.</td></tr>
<tr><td>read</td><td>reading</td><td>He loves reading.</td></tr>
<tr><td>listen</td><td>listening</td><td>They like listening to music.</td></tr>
<tr><td>swim</td><td>swimming</td><td>She likes swimming.</td></tr>
<tr><td>dance</td><td>dancing</td><td>We love dancing.</td></tr>
<tr><td>cook</td><td>cooking</td><td>I like cooking.</td></tr>
</tbody></table>
<h3>2. Spelling reminders</h3>
<ul><li>Usually add <em>-ing</em>: read → reading; play → playing; listen → listening.</li><li>For many verbs ending in silent <em>-e</em>, remove the <em>e</em>: dance → dancing; write → writing.</li><li>For some short consonant-vowel-consonant verbs, double the final consonant: swim → swimming.</li></ul>
<h3>3. He, she and it</h3>
<p>Con <em>he, she</em> o un nombre singular, añade <em>-s</em> a <em>like/love</em>: <em>I like reading</em> pero <em>She likes reading</em>; <em>They love dancing</em> pero <em>He loves dancing</em>.</p>
<h3>4. Negative preferences</h3>
<p>Usa <em>don't like</em> con I/you/we/they y <em>doesn't like</em> con he/she/it: <em>I don't like running.</em> / <em>She doesn't like cooking.</em></p>
<h3>5. Ask about preferences</h3>
<p><em>Do you like swimming?</em> — <em>Yes, I do.</em> / <em>No, I don't.</em> — <em>Does he like football?</em> — <em>Yes, he does.</em></p>
<h3>6. Guided practice</h3>
<ol><li>Complete: I like ______ (read).</li><li>Complete: She likes ______ (dance).</li><li>Choose: He (like / likes) listening to music.</li><li>Choose: They (love / loves) playing football.</li><li>Correct: I like swim.</li></ol>
<h3>7. Independent practice</h3>
<p>Write five sentences about free-time activities. Use <em>like</em> twice, <em>love</em> once, and one negative sentence. Include at least three different <em>-ing</em> forms.</p>
HTML,
    ],
    [
        'idnumber' => 'UDO-ENG-A1-U06-L04',
        'name' => 'A1.6 · Lección 4 — Invitations and suggestions',
        'intro' => 'Invitar, aceptar y rechazar planes de forma amable.',
        'html' => <<<'HTML'
<h2>Lesson 4 — Invitations and suggestions</h2>
<p><strong>Tiempo orientativo:</strong> 60–75 minutos. <strong>Resultado:</strong> invitar a alguien a una actividad de tiempo libre y responder de manera amable.</p>
<h3>1. Make an invitation</h3>
<table><thead><tr><th>Expression</th><th>Use</th><th>Example</th></tr></thead><tbody>
<tr><td>Do you want to…?</td><td>invite someone</td><td>Do you want to watch a movie?</td></tr>
<tr><td>Would you like to…?</td><td>polite invitation</td><td>Would you like to play chess?</td></tr>
<tr><td>Let's…</td><td>suggest an activity together</td><td>Let's go for a walk.</td></tr>
<tr><td>Are you free…?</td><td>ask about availability</td><td>Are you free on Saturday?</td></tr>
</tbody></table>
<h3>2. Accept an invitation</h3>
<ul><li><em>Yes, great!</em></li><li><em>That sounds fun.</em></li><li><em>Sure. What time?</em></li><li><em>I'd love to.</em></li></ul>
<h3>3. Decline politely</h3>
<ul><li><em>Sorry, I can't.</em></li><li><em>I'm busy on Saturday.</em></li><li><em>Maybe another day.</em></li></ul>
<p>No necesitas explicar motivos personales. Una respuesta breve y amable es suficiente.</p>
<h3>4. Use the infinitive after want to</h3>
<p>Después de <em>want to</em>, usa el verbo base: <em>Do you want to watch a movie?</em> No digas “Do you want watching a movie?” en esta estructura.</p>
<h3>5. Mini-dialogue</h3>
<table><thead><tr><th>Speaker</th><th>Dialogue</th></tr></thead><tbody>
<tr><td>A</td><td>Are you free on Saturday?</td></tr>
<tr><td>B</td><td>Yes, I am. Why?</td></tr>
<tr><td>A</td><td>Do you want to watch a movie?</td></tr>
<tr><td>B</td><td>Yes, great! What time?</td></tr>
<tr><td>A</td><td>At seven o'clock.</td></tr>
</tbody></table>
<h3>6. Guided practice</h3>
<ol><li>Complete: Do you want ___ play football? (to / at)</li><li>Choose a polite acceptance: That sounds fun / Go away.</li><li>Choose a polite decline: Sorry, I can't / No, never speak to me.</li><li>Complete: Let's ______ a walk. (go / goes)</li><li>Write one invitation for Saturday.</li></ol>
<h3>7. Independent practice</h3>
<p>Write a conversation of six lines. Invite a friend to one activity, ask about a day and time, and include an acceptance or polite decline. You may invent the friend and plan.</p>
HTML,
    ],
    [
        'idnumber' => 'UDO-ENG-A1-U06-L05',
        'name' => 'A1.6 · Lección 5 — Days, times and weekend plans',
        'intro' => 'Organizar actividades y expresar días y horas.',
        'html' => <<<'HTML'
<h2>Lesson 5 — Days, times and weekend plans</h2>
<p><strong>Tiempo orientativo:</strong> 60–75 minutos. <strong>Resultado:</strong> indicar cuándo se realiza una actividad y confirmar un plan sencillo.</p>
<h3>1. Days and weekend expressions</h3>
<table><thead><tr><th>Expression</th><th>Meaning</th><th>Example</th></tr></thead><tbody>
<tr><td>on Monday</td><td>el lunes</td><td>I study on Monday.</td></tr>
<tr><td>on Saturday</td><td>el sábado</td><td>We play football on Saturday.</td></tr>
<tr><td>on Sunday</td><td>el domingo</td><td>She reads on Sunday.</td></tr>
<tr><td>at the weekend</td><td>el fin de semana (uso británico)</td><td>They go swimming at the weekend.</td></tr>
<tr><td>on the weekend</td><td>el fin de semana (uso estadounidense)</td><td>We watch movies on the weekend.</td></tr>
</tbody></table>
<h3>2. Use at for a clock time</h3>
<p>Usa <em>at</em> antes de la hora: <em>at six o'clock, at half past seven, at 8:15</em>. Ejemplo: <em>Let's meet at seven o'clock.</em></p>
<h3>3. Ask about a plan</h3>
<ul><li><em>What day?</em> — <em>On Saturday.</em></li><li><em>What time?</em> — <em>At seven o'clock.</em></li><li><em>Where?</em> — <em>At the cinema.</em></li></ul>
<h3>4. Confirm the plan</h3>
<p>Repite la información importante: <em>Great. Saturday at seven. See you then!</em> Si necesitas cambiar el plan, puedes decir: <em>Sorry, can we meet on Sunday?</em></p>
<h3>5. Simple weekly plan</h3>
<table><thead><tr><th>Day</th><th>Plan</th><th>Time</th></tr></thead><tbody>
<tr><td>Friday</td><td>read a book</td><td>at 6:00</td></tr>
<tr><td>Saturday</td><td>watch a movie</td><td>at 7:00</td></tr>
<tr><td>Sunday</td><td>go for a walk</td><td>at 9:00</td></tr>
</tbody></table>
<h3>6. Guided practice</h3>
<ol><li>Choose: We meet (at / on) seven o'clock.</li><li>Choose: She plays football (at / on) Saturday.</li><li>Complete: What ______? — At six o'clock. (time / day)</li><li>Complete: Let's meet ______ the weekend. (at / in)</li><li>Write a day and time for an imaginary plan.</li></ol>
<h3>7. Independent practice</h3>
<p>Create a three-day weekend plan with one activity and one time for each day. Write four sentences using <em>on</em> with days and <em>at</em> with clock times.</p>
HTML,
    ],
    [
        'idnumber' => 'UDO-ENG-A1-U06-L06',
        'name' => 'A1.6 · Lección 6 — Understand a message and a plan',
        'intro' => 'Leer mensajes breves, identificar planes y responder invitaciones.',
        'html' => <<<'HTML'
<h2>Lesson 6 — Understand a message and a plan</h2>
<p><strong>Tiempo orientativo:</strong> 60–75 minutos. <strong>Resultado:</strong> identificar actividad, día, hora y respuesta en una invitación sencilla.</p>
<h3>1. Read a short message</h3>
<blockquote><p>Hi Nina! This is Sam. I can cook and I love music. This Saturday I have a small party at my house. Can you come at six o'clock? You can bring a friend. Please write back.</p></blockquote>
<h3>2. Find the key information</h3>
<table><thead><tr><th>Question</th><th>Answer</th></tr></thead><tbody>
<tr><td>Who writes the message?</td><td>Sam</td></tr>
<tr><td>Who receives it?</td><td>Nina</td></tr>
<tr><td>When is the party?</td><td>This Saturday</td></tr>
<tr><td>What time?</td><td>At six o'clock</td></tr>
<tr><td>Can Nina bring a friend?</td><td>Yes, she can.</td></tr>
</tbody></table>
<h3>3. Reply to the invitation</h3>
<p>Una respuesta breve puede aceptar o rechazar amablemente: <em>Hi Sam. Thanks for the invitation. Yes, I can come on Saturday at six. See you!</em> / <em>Sorry, I can't come on Saturday. Maybe another day.</em></p>
<h3>4. Listening — Weekend plans</h3>
<p>Abre la página principal de A1.6 y reproduce el diálogo de audio. Escucha para identificar qué actividades le gustan a Alex, qué puede hacer y qué plan propone su amigo. En una segunda escucha, anota el día y la hora.</p>
<p><!-- UDO_A16_OVERVIEW_LINK --></p>
<p>El audio es una práctica de comprensión. Escucharlo no genera por sí solo una calificación ni demuestra el dominio oral.</p>
<h3>5. Guided practice</h3>
<ol><li>Who sends the message?</li><li>What day is the party?</li><li>What time does Sam invite Nina?</li><li>Can Nina bring a friend?</li><li>In the audio, what does Alex like doing?</li><li>At what time do the speakers plan to watch a movie?</li></ol>
<h3>6. Independent practice</h3>
<p>Write a short reply to Sam. Accept the invitation and repeat the day and time, or decline politely and suggest another day. Use a greeting and a closing.</p>
HTML,
    ],
    [
        'idnumber' => 'UDO-ENG-A1-U06-L07',
        'name' => 'A1.6 · Lección 7 — Read, listen, write and speak',
        'intro' => 'Integración de habilidades, preferencias e invitaciones de fin de semana.',
        'html' => <<<'HTML'
<h2>Lesson 7 — Read, listen, write and speak</h2>
<p><strong>Tiempo orientativo:</strong> 90–110 minutos. <strong>Resultado:</strong> describir actividades favoritas, expresar habilidades e invitar a una persona a un plan sencillo.</p>
<h3>1. Reading — A weekend with Alex</h3>
<blockquote><p>Alex has free time on Saturday and Sunday. He likes playing football and listening to music. He can dance, but he can't sing. On Saturday morning, he plays football with two friends. In the evening, he wants to watch a movie. His friend Maya loves reading and can cook very well. Alex sends her a message: “Do you want to watch a movie on Saturday at seven?” Maya replies: “Yes, great! See you at the cinema.”</p></blockquote>
<h3>2. Reading comprehension</h3>
<ol><li>When does Alex have free time?</li><li>Which two activities does he like?</li><li>What can he do?</li><li>What can't he do?</li><li>What does Maya love?</li><li>What time is the movie plan?</li><li>Where will they meet?</li></ol>
<p>Responde en inglés con frases breves y vuelve al texto para encontrar la evidencia.</p>
<h3>3. Listening — Weekend plans</h3>
<p>Reproduce el diálogo desde la página principal de A1.6. Primero escucha sin leer; después anota dos actividades que le gustan a Alex, una habilidad y la hora del plan. Escucha una vez más y repite las frases de invitación.</p>
<p><!-- UDO_A16_OVERVIEW_LINK --></p>
<h3>4. Writing — An invitation</h3>
<p>Escribe un mensaje corto de <strong>40–60 palabras</strong> invitando a un amigo a una actividad de tiempo libre durante el fin de semana. Di qué te gusta hacer, qué puedes o no puedes hacer, el día y la hora, y formula una pregunta. Puedes inventar el amigo y el plan.</p>
<h3>5. Revising your message</h3>
<ul><li>¿Mi mensaje tiene entre 40 y 60 palabras?</li><li>¿Incluí saludo e invitación?</li><li>¿Dije una actividad que me gusta?</li><li>¿Usé can o can't con el verbo base?</li><li>¿Incluí día y hora?</li><li>¿Terminé con una pregunta o una despedida?</li></ul>
<h3>6. Speaking — individual practice</h3>
<p>Habla durante 45–60 segundos sobre dos actividades de tiempo libre. Di qué te gusta, qué puedes o no puedes hacer y cómo invitarías a un amigo a realizar algo el fin de semana. Puedes usar notas propias; esta práctica es de autoestudio y no constituye una nota oral certificable.</p>
<h3>7. Unit project and assessment</h3>
<p>Prepara un plan imaginario para el sábado o domingo. Escribe una invitación de 40–60 palabras y practica presentarla en voz alta. Después realiza el banco de práctica A1.6 y la evaluación objetiva complementaria. El logro integral A1 todavía requiere las evidencias de Reading, Listening, Writing y Speaking en la evaluación final de nivel.</p>
HTML,
    ],
];

$englisha16overviewcm = $DB->get_record('course_modules', [
    'course' => $englishcourse->id,
    'idnumber' => 'UDO-ENG-A1-U06',
], 'id', IGNORE_MISSING);
if ($englisha16overviewcm) {
    $englisha16url = $CFG->wwwroot . '/mod/page/view.php?id=' . (int)$englisha16overviewcm->id;
    $englisha16link = '<p><a href="' . s($englisha16url) . '">Abrir la página principal de A1.6 y escuchar el diálogo de Listening</a>.</p>';
    $a16lessonpages[5]['html'] = str_replace('<!-- UDO_A16_OVERVIEW_LINK -->', $englisha16link, $a16lessonpages[5]['html']);
    $a16lessonpages[6]['html'] = str_replace('<!-- UDO_A16_OVERVIEW_LINK -->', $englisha16link, $a16lessonpages[6]['html']);
}

$englisha16pagescreated = 0;
$englisha16pagesupdated = 0;
$englisha16pageerrors = 0;
foreach ($a16lessonpages as $lesson) {
    $idnumber = $lesson['idnumber'];
    $marker = '<!-- UDO_A16_CONTENT_' . substr($idnumber, -3) . '_V1 -->';
    $existingcm = $DB->get_record('course_modules', [
        'course' => $englishcourse->id,
        'idnumber' => $idnumber,
    ], 'id,instance', IGNORE_MISSING);

    if (!$existingcm) {
        $moduleinfo = (object)[
            'modulename' => 'page',
            'module' => (int)$englishpagemodule->id,
            'course' => (int)$englishcourse->id,
            'section' => 6,
            'name' => $lesson['name'],
            'intro' => $lesson['intro'],
            'introformat' => FORMAT_HTML,
            'content' => $marker . "\n" . $lesson['html'],
            'contentformat' => FORMAT_HTML,
            'display' => RESOURCELIB_DISPLAY_AUTO,
            'printintro' => 0,
            'printlastmodified' => 0,
            'revision' => 1,
            'legacyfiles' => 0,
            'visible' => 1,
            'visibleoncoursepage' => 1,
            'completion' => COMPLETION_VIEWED,
            'completionview' => 1,
            'completionexpected' => 0,
            'cmidnumber' => $idnumber,
            'groupmode' => 0,
            'groupingid' => 0,
            'showdescription' => 0,
        ];
        try {
            add_moduleinfo($moduleinfo, $englishcourse);
            $englisha16pagescreated++;
        } catch (Throwable $e) {
            $englisha16pageerrors++;
            mtrace('udo: unable to create A1.6 lesson page ' . $idnumber . ': ' . $e->getMessage());
            continue;
        }
    } else {
        $existingpage = $DB->get_record('page', ['id' => $existingcm->instance], '*', IGNORE_MISSING);
        if ($existingpage && strpos((string)$existingpage->content, $marker) === false) {
            // Preserve previously authored page content and append this version once.
            $existingpage->content = rtrim((string)$existingpage->content) . "\n\n" . $marker . "\n" . $lesson['html'];
            $existingpage->revision = (int)$existingpage->revision + 1;
            $existingpage->timemodified = time();
            $DB->update_record('page', $existingpage);
            $englisha16pagesupdated++;
        }
    }
}

$englisha16indexmarker = '<!-- UDO_A1_6_LESSON_INDEX_V1 -->';
$englisha16basecm = $DB->get_record('course_modules', [
    'course' => $englishcourse->id,
    'idnumber' => 'UDO-ENG-A1-U06',
], 'id,instance', IGNORE_MISSING);
if ($englisha16basecm) {
    $englisha16basepage = $DB->get_record('page', ['id' => $englisha16basecm->instance], '*', IGNORE_MISSING);
    if ($englisha16basepage && strpos((string)$englisha16basepage->content, $englisha16indexmarker) === false) {
        $links = '';
        foreach ($a16lessonpages as $lesson) {
            $lessoncm = $DB->get_record('course_modules', [
                'course' => $englishcourse->id,
                'idnumber' => $lesson['idnumber'],
            ], 'id', IGNORE_MISSING);
            if ($lessoncm) {
                $url = $CFG->wwwroot . '/mod/page/view.php?id=' . (int)$lessoncm->id;
                $links .= '<li><a href="' . s($url) . '">' . format_string($lesson['name']) . '</a></li>';
            }
        }
        if ($links !== '') {
            $englisha16basepage->content = rtrim((string)$englisha16basepage->content)
                . "\n\n" . $englisha16indexmarker
                . '<h3>Ruta completa de la unidad A1.6</h3><p>Estudia las siete lecciones en orden, escucha el diálogo y completa las actividades de práctica y evaluación.</p><ol>'
                . $links . '</ol>';
            $englisha16basepage->revision = (int)$englisha16basepage->revision + 1;
            $englisha16basepage->timemodified = time();
            $DB->update_record('page', $englisha16basepage);
            $englisha16pagesupdated++;
        }
    }
}
if ($englisha16pagescreated > 0 || $englisha16pagesupdated > 0) {
    rebuild_course_cache($englishcourse->id, true);
}
mtrace('udo: A1.6 seven-lesson sequence ensured; created=' . $englisha16pagescreated
    . '; appended=' . $englisha16pagesupdated
    . '; errors=' . $englisha16pageerrors . '.');



$a11lessonpages = [
    [
        'idnumber' => 'UDO-ENG-A1-U01-L01',
        'name' => 'A1.1 · Lección 1 — Greetings and classroom English',
        'intro' => 'Saludar, despedirse y utilizar expresiones básicas de clase.',
        'html' => <<<'HTML'
<h2>Lesson 1 — Greetings and classroom English</h2>
<p><strong>Tiempo orientativo:</strong> 45–60 minutos. <strong>Resultado:</strong> saludar, despedirte y utilizar expresiones sencillas para participar en una clase de inglés.</p>
<h3>1. Greetings</h3>
<table><thead><tr><th>English</th><th>Español</th><th>When to use it</th></tr></thead><tbody>
<tr><td>Hello! / Hi!</td><td>¡Hola!</td><td>greeting someone</td></tr>
<tr><td>Good morning.</td><td>Buenos días.</td><td>in the morning</td></tr>
<tr><td>Good afternoon.</td><td>Buenas tardes.</td><td>in the afternoon</td></tr>
<tr><td>Good evening.</td><td>Buenas noches (al saludar).</td><td>in the evening</td></tr>
<tr><td>How are you?</td><td>¿Cómo estás?</td><td>asking about someone</td></tr>
<tr><td>I'm fine, thanks.</td><td>Estoy bien, gracias.</td><td>answering politely</td></tr>
<tr><td>Nice to meet you.</td><td>Mucho gusto.</td><td>meeting someone for the first time</td></tr>
<tr><td>Goodbye. / See you.</td><td>Adiós. / Hasta luego.</td><td>saying goodbye</td></tr>
</tbody></table>
<h3>2. Polite words</h3>
<ul><li><em>Please</em> — por favor.</li><li><em>Thank you</em> — gracias.</li><li><em>You're welcome</em> — de nada.</li><li><em>Excuse me</em> — disculpe / con permiso.</li><li><em>Sorry</em> — lo siento / perdón.</li></ul>
<h3>3. Classroom English</h3>
<table><thead><tr><th>Expression</th><th>Meaning</th></tr></thead><tbody>
<tr><td>Open your book.</td><td>Abre tu libro.</td></tr>
<tr><td>Listen and repeat.</td><td>Escucha y repite.</td></tr>
<tr><td>Read the text.</td><td>Lee el texto.</td></tr>
<tr><td>Write your name.</td><td>Escribe tu nombre.</td></tr>
<tr><td>Work in pairs.</td><td>Trabajen en parejas.</td></tr>
<tr><td>Can you repeat, please?</td><td>¿Puede repetir, por favor?</td></tr>
<tr><td>How do you say ... in English?</td><td>¿Cómo se dice ... en inglés?</td></tr>
<tr><td>I don't understand.</td><td>No entiendo.</td></tr>
</tbody></table>
<h3>4. A first conversation</h3>
<table><thead><tr><th>Speaker</th><th>Dialogue</th></tr></thead><tbody>
<tr><td>A</td><td>Hello! Good morning.</td></tr>
<tr><td>B</td><td>Good morning. How are you?</td></tr>
<tr><td>A</td><td>I'm fine, thank you. And you?</td></tr>
<tr><td>B</td><td>Very well, thanks. Nice to meet you.</td></tr>
<tr><td>A</td><td>Nice to meet you, too. Goodbye!</td></tr>
</tbody></table>
<h3>5. Guided practice</h3>
<ol><li>Which greeting is common in the morning?</li><li>Complete: How are ______? (you / your)</li><li>Choose a polite word before asking for help: please / goodbye.</li><li>How do you say “No entiendo” in English?</li><li>Write a greeting and a polite goodbye.</li></ol>
<h3>6. Independent practice</h3>
<p>Write a six-line conversation between two new classmates. Include a greeting, a question about how someone is, a polite expression and a goodbye. You may invent both names.</p>
HTML,
    ],
    [
        'idnumber' => 'UDO-ENG-A1-U01-L02',
        'name' => 'A1.1 · Lección 2 — The alphabet and spelling names',
        'intro' => 'Reconocer las letras y deletrear nombres de forma clara.',
        'html' => <<<'HTML'
<h2>Lesson 2 — The alphabet and spelling names</h2>
<p><strong>Tiempo orientativo:</strong> 45–60 minutos. <strong>Resultado:</strong> reconocer las letras del alfabeto inglés y pedir o dar el deletreo de un nombre.</p>
<h3>1. The English alphabet</h3>
<p><strong>A B C D E F G H I J K L M N O P Q R S T U V W X Y Z</strong></p>
<table><thead><tr><th>Letter</th><th>Letter name (approximate guide)</th><th>Letter</th><th>Letter name (approximate guide)</th></tr></thead><tbody>
<tr><td>A</td><td>/eɪ/</td><td>N</td><td>/en/</td></tr>
<tr><td>B</td><td>/biː/</td><td>O</td><td>/əʊ/ (UK), /oʊ/ (US)</td></tr>
<tr><td>C</td><td>/siː/</td><td>P</td><td>/piː/</td></tr>
<tr><td>D</td><td>/diː/</td><td>Q</td><td>/kjuː/</td></tr>
<tr><td>E</td><td>/iː/</td><td>R</td><td>/ɑːr/ (US)</td></tr>
<tr><td>F</td><td>/ef/</td><td>S</td><td>/es/</td></tr>
<tr><td>G</td><td>/dʒiː/</td><td>T</td><td>/tiː/</td></tr>
<tr><td>H</td><td>/eɪtʃ/</td><td>U</td><td>/juː/</td></tr>
<tr><td>I</td><td>/aɪ/</td><td>V</td><td>/viː/</td></tr>
<tr><td>J</td><td>/dʒeɪ/</td><td>W</td><td>/ˈdʌbəljuː/</td></tr>
<tr><td>K</td><td>/keɪ/</td><td>X</td><td>/eks/</td></tr>
<tr><td>L</td><td>/el/</td><td>Y</td><td>/waɪ/</td></tr>
<tr><td>M</td><td>/em/</td><td>Z</td><td>/zed/ (UK), /ziː/ (US)</td></tr>
</tbody></table>
<p>Las pronunciaciones entre barras son una guía fonética, no una transcripción de sonidos del español. Escucha el audio del alfabeto si está disponible y repite cada letra.</p>
<h3>2. Ask someone to spell a name</h3>
<ul><li><em>How do you spell your name?</em></li><li><em>Can you spell that, please?</em></li><li><em>It's A-N-A.</em></li><li><em>How do you spell your surname?</em></li></ul>
<h3>3. Useful pairs to distinguish</h3>
<p>Practica pares que pueden sonar parecidos: <em>B / V</em>, <em>E / I</em>, <em>G / J</em>, <em>A / H</em> y <em>M / N</em>. Pronuncia la letra por su nombre y deja una pequeña pausa entre letras.</p>
<h3>4. Spelling a sample name</h3>
<p><em>My name is Sara. S-A-R-A.</em> — <em>My surname is Brown. B-R-O-W-N.</em></p>
<h3>5. Guided practice</h3>
<ol><li>Which letter comes after C?</li><li>Which letter is pronounced /aɪ/?</li><li>Choose the correct question: How do you spell your name? / How you spell name?</li><li>Spell the sample name TOM.</li><li>Write the letters in the word BOOK.</li></ol>
<h3>6. Independent practice</h3>
<p>Choose a fictional first name and surname. Write each one in normal spelling and then in capital letters separated by hyphens. Practise spelling both aloud, slowly and clearly.</p>
HTML,
    ],
    [
        'idnumber' => 'UDO-ENG-A1-U01-L03',
        'name' => 'A1.1 · Lección 3 — Personal information and introductions',
        'intro' => 'Vocabulario y preguntas para compartir datos personales básicos.',
        'html' => <<<'HTML'
<h2>Lesson 3 — Personal information and introductions</h2>
<p><strong>Tiempo orientativo:</strong> 45–60 minutos. <strong>Resultado:</strong> comprender y formular preguntas básicas sobre nombre, procedencia, ocupación y edad.</p>
<h3>1. Key words</h3>
<table><thead><tr><th>English</th><th>Español</th><th>Example</th></tr></thead><tbody>
<tr><td>first name</td><td>nombre</td><td>My first name is Ana.</td></tr>
<tr><td>surname / last name</td><td>apellido</td><td>My surname is Lopez.</td></tr>
<tr><td>country</td><td>país</td><td>Colombia is a country.</td></tr>
<tr><td>city</td><td>ciudad</td><td>I am from Bogotá.</td></tr>
<tr><td>nationality</td><td>nacionalidad</td><td>I am Colombian.</td></tr>
<tr><td>student</td><td>estudiante</td><td>I'm a student.</td></tr>
<tr><td>teacher</td><td>profesor/a</td><td>She is a teacher.</td></tr>
<tr><td>job / occupation</td><td>trabajo / ocupación</td><td>What is your job?</td></tr>
<tr><td>age</td><td>edad</td><td>How old are you?</td></tr>
</tbody></table>
<h3>2. Questions for an introduction</h3>
<table><thead><tr><th>Question</th><th>Possible answer</th></tr></thead><tbody>
<tr><td>What's your name?</td><td>My name is Daniel.</td></tr>
<tr><td>Where are you from?</td><td>I'm from Colombia.</td></tr>
<tr><td>What city are you from?</td><td>I'm from Cali.</td></tr>
<tr><td>What do you do?</td><td>I'm a student.</td></tr>
<tr><td>How old are you?</td><td>I'm 22 years old.</td></tr>
</tbody></table>
<h3>3. Share only what is appropriate</h3>
<p>En actividades de clase puedes utilizar un nombre y datos ficticios. La edad es opcional. No escribas números de identificación, teléfonos personales, direcciones ni información sensible en el ejercicio.</p>
<h3>4. A short profile</h3>
<blockquote><p>Hello! My name is Lena Fischer. I am 22 years old. I am from Germany, but I am in London now. I am a student. My teacher is Mr Brown. He is from Scotland.</p></blockquote>
<h3>5. Guided practice</h3>
<ol><li>Which question asks for a name?</li><li>Complete: I am ______ Colombia. (from / at)</li><li>Choose: How old are you? / How many are you?</li><li>Complete: I'm ______ student. (a / an)</li><li>Write one question and one answer about someone's country.</li></ol>
<h3>6. Independent practice</h3>
<p>Create a fictional profile with a first name, surname, country or city, and occupation. Add an age only if you wish. Write four short sentences using <em>My name is…</em>, <em>I am from…</em> and <em>I am a…</em>.</p>
HTML,
    ],
    [
        'idnumber' => 'UDO-ENG-A1-U01-L04',
        'name' => 'A1.1 · Lección 4 — Verb to be: affirmative forms',
        'intro' => 'Construir oraciones afirmativas con am, is y are.',
        'html' => <<<'HTML'
<h2>Lesson 4 — Verb to be: affirmative forms</h2>
<p><strong>Tiempo orientativo:</strong> 60–75 minutos. <strong>Resultado:</strong> utilizar <em>am, is</em> y <em>are</em> para presentarse y describir información básica.</p>
<h3>1. Subject pronouns</h3>
<table><thead><tr><th>Pronoun</th><th>Español</th><th>Form of be</th><th>Example</th></tr></thead><tbody>
<tr><td>I</td><td>yo</td><td>am</td><td>I am Ana.</td></tr>
<tr><td>you</td><td>tú / usted / ustedes</td><td>are</td><td>You are a student.</td></tr>
<tr><td>he</td><td>él</td><td>is</td><td>He is from Peru.</td></tr>
<tr><td>she</td><td>ella</td><td>is</td><td>She is a teacher.</td></tr>
<tr><td>it</td><td>eso / ello</td><td>is</td><td>It is a book.</td></tr>
<tr><td>we</td><td>nosotros</td><td>are</td><td>We are classmates.</td></tr>
<tr><td>they</td><td>ellos</td><td>are</td><td>They are from Brazil.</td></tr>
</tbody></table>
<h3>2. Affirmative structure</h3>
<p>El orden es <strong>subject + am/is/are + complement</strong>: <em>I am a student.</em> / <em>She is from Colombia.</em> / <em>They are friends.</em></p>
<h3>3. Contractions</h3>
<table><thead><tr><th>Full form</th><th>Contraction</th></tr></thead><tbody>
<tr><td>I am</td><td>I'm</td></tr>
<tr><td>You are</td><td>You're</td></tr>
<tr><td>He is</td><td>He's</td></tr>
<tr><td>She is</td><td>She's</td></tr>
<tr><td>It is</td><td>It's</td></tr>
<tr><td>We are</td><td>We're</td></tr>
<tr><td>They are</td><td>They're</td></tr>
</tbody></table>
<h3>4. Occupations and nationalities</h3>
<p>Use <em>a/an</em> before a singular job: <em>I'm a teacher. She's a student. He is an engineer.</em> Nationalities use capital letters: <em>Colombian, Brazilian, German, Canadian</em>.</p>
<h3>5. Guided practice</h3>
<ol><li>I ______ from Colombia. (am / is / are)</li><li>She ______ a teacher. (am / is / are)</li><li>They ______ students. (am / is / are)</li><li>Write the contraction for we are.</li><li>Correct: He are from Canada.</li></ol>
<h3>6. Independent practice</h3>
<p>Write six affirmative sentences. Use at least four different subject pronouns and include a name, a country, an occupation and a simple description.</p>
HTML,
    ],
    [
        'idnumber' => 'UDO-ENG-A1-U01-L05',
        'name' => 'A1.1 · Lección 5 — Verb to be: negatives and contractions',
        'intro' => 'Negar información con am not, isn’t y aren’t.',
        'html' => <<<'HTML'
<h2>Lesson 5 — Verb to be: negatives and contractions</h2>
<p><strong>Tiempo orientativo:</strong> 45–60 minutos. <strong>Resultado:</strong> negar una información sencilla y elegir la forma correcta de <em>to be</em>.</p>
<h3>1. Negative forms</h3>
<table><thead><tr><th>Subject</th><th>Full negative</th><th>Contraction</th></tr></thead><tbody>
<tr><td>I</td><td>I am not</td><td>I'm not</td></tr>
<tr><td>you / we / they</td><td>are not</td><td>aren't</td></tr>
<tr><td>he / she / it</td><td>is not</td><td>isn't</td></tr>
</tbody></table>
<h3>2. Examples</h3>
<ul><li><em>I'm not a teacher. I'm a student.</em></li><li><em>He isn't from Brazil. He's from Canada.</em></li><li><em>They aren't classmates. They are teachers.</em></li></ul>
<h3>3. Do not use do or does with be</h3>
<p>Para negar con <em>to be</em>, no agregues <em>don't</em> o <em>doesn't</em>: <em>She isn't a student</em>, no “She doesn't be a student”.</p>
<h3>4. Correct the information</h3>
<p><em>I'm not from Italy. I'm from Colombia.</em> — <em>He isn't 30. He is 20.</em> Una oración negativa puede ir seguida de una corrección afirmativa.</p>
<h3>5. Guided practice</h3>
<ol><li>She ______ a doctor. (isn't / aren't)</li><li>We ______ from Spain. (isn't / aren't)</li><li>Choose: I'm not / I aren't a teacher.</li><li>Correct: They isn't students.</li><li>Change to negative: He is from Peru.</li></ol>
<h3>6. Independent practice</h3>
<p>Write four pairs of sentences. In each pair, write one negative sentence and then correct the information with an affirmative sentence. Use <em>I'm not, isn't</em> and <em>aren't</em>.</p>
HTML,
    ],
    [
        'idnumber' => 'UDO-ENG-A1-U01-L06',
        'name' => 'A1.1 · Lección 6 — Questions and short answers with be',
        'intro' => 'Formar preguntas con am/is/are y responder brevemente.',
        'html' => <<<'HTML'
<h2>Lesson 6 — Questions and short answers with be</h2>
<p><strong>Tiempo orientativo:</strong> 60–75 minutos. <strong>Resultado:</strong> preguntar por identidad, procedencia y ocupación y responder de forma breve.</p>
<h3>1. Change the word order</h3>
<p>En una pregunta de sí/no, coloca <em>am/is/are</em> antes del sujeto: <em>You are from Colombia.</em> → <em>Are you from Colombia?</em> / <em>She is a teacher.</em> → <em>Is she a teacher?</em></p>
<table><thead><tr><th>Question</th><th>Yes answer</th><th>No answer</th></tr></thead><tbody>
<tr><td>Are you a student?</td><td>Yes, I am.</td><td>No, I'm not.</td></tr>
<tr><td>Is he from Canada?</td><td>Yes, he is.</td><td>No, he isn't.</td></tr>
<tr><td>Is she a teacher?</td><td>Yes, she is.</td><td>No, she isn't.</td></tr>
<tr><td>Are they friends?</td><td>Yes, they are.</td><td>No, they aren't.</td></tr>
</tbody></table>
<h3>2. Information questions</h3>
<table><thead><tr><th>Question word</th><th>Question</th><th>Answer</th></tr></thead><tbody>
<tr><td>What</td><td>What's your name?</td><td>My name is Ana.</td></tr>
<tr><td>Where</td><td>Where are you from?</td><td>I'm from Colombia.</td></tr>
<tr><td>How old</td><td>How old are you?</td><td>I'm 22 years old.</td></tr>
<tr><td>Who</td><td>Who is she?</td><td>She's my teacher.</td></tr>
</tbody></table>
<h3>3. Short answers</h3>
<p>En una respuesta corta, repite el verbo auxiliar adecuado: <em>Are you ready? — Yes, I am.</em> / <em>Is he a student? — No, he isn't.</em> Evita responder “Yes, I are” o “No, she don't”.</p>
<h3>4. Be careful with the subject</h3>
<p>En la pregunta <em>Are you from Brazil?</em>, la respuesta personal normalmente usa <em>I</em>: <em>Yes, I am</em> o <em>No, I'm not</em>.</p>
<h3>5. Guided practice</h3>
<ol><li>______ you a student? (Am / Is / Are)</li><li>______ she from Germany? (Am / Is / Are)</li><li>Answer: Are they teachers? (yes)</li><li>Answer: Is he from Peru? (no)</li><li>Put in order: old / how / you / are?</li></ol>
<h3>6. Independent practice</h3>
<p>Write five questions for a new classmate. Include name, country, city, age (optional) and occupation. Write a short answer after each question using the correct form of <em>to be</em>.</p>
HTML,
    ],
    [
        'idnumber' => 'UDO-ENG-A1-U01-L07',
        'name' => 'A1.1 · Lección 7 — Numbers and a complete introduction',
        'intro' => 'Números del 0 al 20, formulario sencillo y presentación integrada.',
        'html' => <<<'HTML'
<h2>Lesson 7 — Numbers and a complete introduction</h2>
<p><strong>Tiempo orientativo:</strong> 75–90 minutos. <strong>Resultado:</strong> reconocer números del 0 al 20, completar un perfil ficticio y realizar una presentación básica.</p>
<h3>1. Numbers from 0 to 20</h3>
<table><thead><tr><th>Number</th><th>Word</th><th>Number</th><th>Word</th></tr></thead><tbody>
<tr><td>0</td><td>zero</td><td>11</td><td>eleven</td></tr>
<tr><td>1</td><td>one</td><td>12</td><td>twelve</td></tr>
<tr><td>2</td><td>two</td><td>13</td><td>thirteen</td></tr>
<tr><td>3</td><td>three</td><td>14</td><td>fourteen</td></tr>
<tr><td>4</td><td>four</td><td>15</td><td>fifteen</td></tr>
<tr><td>5</td><td>five</td><td>16</td><td>sixteen</td></tr>
<tr><td>6</td><td>six</td><td>17</td><td>seventeen</td></tr>
<tr><td>7</td><td>seven</td><td>18</td><td>eighteen</td></tr>
<tr><td>8</td><td>eight</td><td>19</td><td>nineteen</td></tr>
<tr><td>9</td><td>nine</td><td>20</td><td>twenty</td></tr>
<tr><td>10</td><td>ten</td><td></td><td></td></tr>
</tbody></table>
<p>Escucha y repite los números. Presta atención a <em>thirteen</em> y <em>fifteen</em>, que pueden confundirse al principio.</p>
<h3>2. Read a simple profile</h3>
<table><thead><tr><th>Field</th><th>Sample information</th></tr></thead><tbody>
<tr><td>First name</td><td>Lena</td></tr>
<tr><td>Surname</td><td>Fischer</td></tr>
<tr><td>Country</td><td>Germany</td></tr>
<tr><td>City now</td><td>London</td></tr>
<tr><td>Occupation</td><td>Student</td></tr>
<tr><td>Age</td><td>22 (optional practice)</td></tr>
</tbody></table>
<h3>3. Reading comprehension</h3>
<ol><li>What is her first name?</li><li>What is her surname?</li><li>Where is she from?</li><li>Where is she now?</li><li>Is she a teacher?</li><li>How old is she?</li></ol>
<p>Responde usando el perfil anterior. La respuesta debe poder comprobarse con la información escrita.</p>
<h3>4. Listening — Meeting a new classmate</h3>
<p>Abre la página principal de A1.1 y reproduce el diálogo. En la primera escucha identifica los nombres. En la segunda, anota los países y ocupaciones. En la tercera, repite el deletreo de S-A-R-A.</p>
<p><!-- UDO_A11_OVERVIEW_LINK --></p>
<p>El audio es un apoyo de práctica; escucharlo no genera por sí solo una calificación de Listening.</p>
<h3>5. Writing — My introduction</h3>
<p>Escribe una presentación de <strong>40–50 palabras</strong>. Incluye tu nombre, país o ciudad, edad (opcional) y si eres estudiante o cuál es tu ocupación. Usa un saludo y una frase de despedida. Puedes utilizar datos ficticios. No incluyas teléfono, dirección, número de identidad ni información personal sensible.</p>
<h3>6. Speaking — individual practice</h3>
<p>Practica una presentación de 30–45 segundos. Di hola, presenta tu nombre, di de dónde eres y que eres estudiante o describe tu ocupación. Termina de forma amable. Puedes leer tus notas primero y después hablar usando solo palabras clave. Esta es una práctica de autoestudio, no una calificación oral.</p>
<h3>7. Unit project and assessment</h3>
<p>Completa un perfil ficticio, deletrea un nombre, escribe una presentación de 40–50 palabras y practícala en voz alta. Después realiza el banco de práctica A1.1 y su evaluación objetiva complementaria. El logro integral del nivel A1 requiere además las evidencias de las cuatro destrezas y la evaluación final prevista para todo el nivel.</p>
HTML,
    ],
];

$englisha11overviewcm = $DB->get_record('course_modules', [
    'course' => $englishcourse->id,
    'idnumber' => 'UDO-ENG-A1-U01',
], 'id', IGNORE_MISSING);
if ($englisha11overviewcm) {
    $englisha11url = $CFG->wwwroot . '/mod/page/view.php?id=' . (int)$englisha11overviewcm->id;
    $englisha11link = '<p><a href="' . s($englisha11url) . '">Abrir la página principal de A1.1 y escuchar el diálogo de presentación</a>.</p>';
    $a11lessonpages[6]['html'] = str_replace('<!-- UDO_A11_OVERVIEW_LINK -->', $englisha11link, $a11lessonpages[6]['html']);
}
$englisha11pagescreated = 0;
$englisha11pagesupdated = 0;
$englisha11pageerrors = 0;
foreach ($a11lessonpages as $lesson) {
    $idnumber = $lesson['idnumber'];
    $marker = '<!-- UDO_A11_CONTENT_' . substr($idnumber, -3) . '_V1 -->';
    $existingcm = $DB->get_record('course_modules', [
        'course' => $englishcourse->id,
        'idnumber' => $idnumber,
    ], 'id,instance', IGNORE_MISSING);
    if (!$existingcm) {
        $moduleinfo = (object)[
            'modulename' => 'page',
            'module' => (int)$englishpagemodule->id,
            'course' => (int)$englishcourse->id,
            'section' => 1,
            'name' => $lesson['name'],
            'intro' => $lesson['intro'],
            'introformat' => FORMAT_HTML,
            'content' => $marker . "\n" . $lesson['html'],
            'contentformat' => FORMAT_HTML,
            'display' => RESOURCELIB_DISPLAY_AUTO,
            'printintro' => 0,
            'printlastmodified' => 0,
            'revision' => 1,
            'legacyfiles' => 0,
            'visible' => 1,
            'visibleoncoursepage' => 1,
            'completion' => COMPLETION_VIEWED,
            'completionview' => 1,
            'completionexpected' => 0,
            'cmidnumber' => $idnumber,
            'groupmode' => 0,
            'groupingid' => 0,
            'showdescription' => 0,
        ];
        try {
            add_moduleinfo($moduleinfo, $englishcourse);
            $englisha11pagescreated++;
        } catch (Throwable $e) {
            $englisha11pageerrors++;
            mtrace('udo: unable to create A1.1 lesson page ' . $idnumber . ': ' . $e->getMessage());
            continue;
        }
    } else {
        $existingpage = $DB->get_record('page', ['id' => $existingcm->instance], '*', IGNORE_MISSING);
        if ($existingpage && strpos((string)$existingpage->content, $marker) === false) {
            $existingpage->content = rtrim((string)$existingpage->content) . "\n\n" . $marker . "\n" . $lesson['html'];
            $existingpage->revision = (int)$existingpage->revision + 1;
            $existingpage->timemodified = time();
            $DB->update_record('page', $existingpage);
            $englisha11pagesupdated++;
        }
    }
}
$englisha11indexmarker = '<!-- UDO_A1_1_LESSON_INDEX_V1 -->';
if ($englisha11overviewcm) {
    $englisha11basepage = $DB->get_record('page', ['id' => $englisha11overviewcm->instance], '*', IGNORE_MISSING);
    if ($englisha11basepage && strpos((string)$englisha11basepage->content, $englisha11indexmarker) === false) {
        $links = '';
        foreach ($a11lessonpages as $lesson) {
            $lessoncm = $DB->get_record('course_modules', [
                'course' => $englishcourse->id,
                'idnumber' => $lesson['idnumber'],
            ], 'id', IGNORE_MISSING);
            if ($lessoncm) {
                $url = $CFG->wwwroot . '/mod/page/view.php?id=' . (int)$lessoncm->id;
                $links .= '<li><a href="' . s($url) . '">' . format_string($lesson['name']) . '</a></li>';
            }
        }
        if ($links !== '') {
            $englisha11basepage->content = rtrim((string)$englisha11basepage->content)
                . "\n\n" . $englisha11indexmarker
                . '<h3>Ruta completa de la unidad A1.1</h3><p>Estudia las siete lecciones en orden, escucha el diálogo y completa las actividades de práctica y evaluación.</p><ol>'
                . $links . '</ol>';
            $englisha11basepage->revision = (int)$englisha11basepage->revision + 1;
            $englisha11basepage->timemodified = time();
            $DB->update_record('page', $englisha11basepage);
            $englisha11pagesupdated++;
        }
    }
}
if ($englisha11pagescreated > 0 || $englisha11pagesupdated > 0) {
    rebuild_course_cache($englishcourse->id, true);
}
mtrace('udo: A1.1 seven-lesson sequence ensured; created=' . $englisha11pagescreated
    . '; appended=' . $englisha11pagesupdated
    . '; errors=' . $englisha11pageerrors . '.');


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

try {
    $a11assessmentresult = udo_english_a1_build_a11_assessments($englishcourse);
    mtrace('udo: A1.1 supplementary quizzes ensured; practice=' . $a11assessmentresult['practice']['questions']
        . '; final=' . $a11assessmentresult['final']['questions'] . '.');
} catch (Throwable $e) {
    mtrace('udo: A1.1 assessment builder failed safely: ' . get_class($e) . ': ' . $e->getMessage());
    mtrace($e->getTraceAsString());
}

try {
    $a12assessmentresult = udo_english_a1_build_a12_assessments($englishcourse);
    mtrace('udo: A1.2 source-aligned quizzes ensured; practice=' . $a12assessmentresult['practice']['questions']
        . '; final=' . $a12assessmentresult['final']['questions'] . '.');
} catch (Throwable $e) {
    mtrace('udo: A1.2 assessment builder failed safely: ' . get_class($e) . ': ' . $e->getMessage());
    mtrace($e->getTraceAsString());
}



try {
    $a13assessmentresult = udo_english_a1_build_a13_assessments($englishcourse);
    mtrace('udo: A1.3 supplementary quizzes ensured; practice=' . $a13assessmentresult['practice']['questions']
        . '; final=' . $a13assessmentresult['final']['questions'] . '.');
} catch (Throwable $e) {
    mtrace('udo: A1.3 assessment builder failed safely: ' . get_class($e) . ': ' . $e->getMessage());
    mtrace($e->getTraceAsString());
}



try {
    $a14assessmentresult = udo_english_a1_build_a14_assessments($englishcourse);
    mtrace('udo: A1.4 supplementary quizzes ensured; practice=' . $a14assessmentresult['practice']['questions']
        . '; final=' . $a14assessmentresult['final']['questions'] . '.');
} catch (Throwable $e) {
    mtrace('udo: A1.4 assessment builder failed safely: ' . get_class($e) . ': ' . $e->getMessage());
    mtrace($e->getTraceAsString());
}



try {
    $a15assessmentresult = udo_english_a1_build_a15_assessments($englishcourse);
    mtrace('udo: A1.5 supplementary quizzes ensured; practice=' . $a15assessmentresult['practice']['questions']
        . '; final=' . $a15assessmentresult['final']['questions'] . '.');
} catch (Throwable $e) {
    mtrace('udo: A1.5 assessment builder failed safely: ' . get_class($e) . ': ' . $e->getMessage());
    mtrace($e->getTraceAsString());
}


try {
    $a16assessmentresult = udo_english_a1_build_a16_assessments($englishcourse);
    mtrace('udo: A1.6 supplementary quizzes ensured; practice=' . $a16assessmentresult['practice']['questions']
        . '; final=' . $a16assessmentresult['final']['questions'] . '.');
} catch (Throwable $e) {
    mtrace('udo: A1.6 assessment builder failed safely: ' . get_class($e) . ': ' . $e->getMessage());
    mtrace($e->getTraceAsString());
}

// Add six Writing submissions with teacher rubrics and six Speaking self-practice pages; final oral achievement requires live teacher observation.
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
        . '; speaking observation=' . $finalskillresult['speakingcmid']
        . '; new course completion criteria=' . $finalskillresult['criteriaadded']
        . '; integrity checks=' . $finalskillresult['verification']['passed'] . '/' . $finalskillresult['verification']['total']
        . '; no voice upload; teacher grading required for open skills.');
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
