<?php
// A2 pilot course builder. It reuses the version-tested Moodle quiz, assignment,
// rubric and completion helpers shared with A1. All materials remain formative;
// this file does not issue certificates or claim externally validated CEFR results.

function udo_english_a2_unit_pages(): array {
    return [
        0 => [
            'section' => 'Guía de estudio y ruta A2',
            'idnumber' => 'UDO-ENG-A2-GUIDE',
            'name' => 'Guía de estudio — Inglés A2',
            'intro' => 'Cómo recorrer el nivel A2: experiencias, planes y gestiones cotidianas.',
            'html' => <<<'HTML'
<h2>Bienvenido al nivel A2 — Experiencias y gestiones</h2>
<p>Este nivel de práctica reúne seis unidades para ampliar el inglés cotidiano: narrar experiencias pasadas, hablar de planes y clima, resolver gestiones de viaje y salud, describir el trabajo y contar experiencias de vida.</p>
<ol>
<li><strong>Last weekend</strong> — pasado simple, verbos regulares e irregulares.</li>
<li><strong>Plans and weather</strong> — present continuous, going to, will, clima y fechas.</li>
<li><strong>Travel</strong> — comparativos, superlativos, aeropuerto y hotel.</li>
<li><strong>Health</strong> — síntomas, citas médicas, should y have to.</li>
<li><strong>Work</strong> — empleo, frecuencia y contraste entre present simple y continuous.</li>
<li><strong>Life experiences</strong> — present perfect, ever, never y already.</li>
</ol>
<h3>Cómo estudiar</h3>
<ol><li>Lee objetivos, vocabulario y gramática antes de empezar.</li><li>Escucha el diálogo sin mirar el texto; luego vuelve a escucharlo y repite.</li><li>Lee el texto modelo y resuelve el cuestionario de la unidad.</li><li>Entrega el texto Writing en Moodle para recibir comentarios del docente.</li><li>Practica Speaking en voz alta. Las páginas de práctica no solicitan archivos de voz.</li></ol>
<h3>Progresión</h3>
<p>Completa las seis unidades en orden. Cada cuestionario tiene una referencia formativa de 70%; las tareas escritas reciben retroalimentación docente. La prueba de logro final combina comprensión objetiva y Writing con una entrega de Speaking en un único archivo de audio, revisada asincrónicamente por un docente mediante rúbrica. Subir el audio no equivale a aprobación; las rúbricas y los umbrales siguen siendo provisionales.</p>
<p><strong>Estado académico:</strong> este curso está publicado como piloto formativo, basado en el documento curricular maestro disponible. La recepción de paquetes fuente oficiales A2 y su aprobación académica siguen pendientes. No constituye una certificación MCER, IELTS ni TOEFL y no emite certificados.</p>
HTML,
        ],
        1 => [
            'section' => 'A2.1 — Last weekend',
            'idnumber' => 'UDO-ENG-A2-U01',
            'name' => 'Unidad 7 — Last weekend',
            'intro' => 'Narrar experiencias pasadas con past simple, did y was/were.',
            'html' => <<<'HTML'
<h2>Unit 7 — Last weekend</h2>
<p><strong>Tiempo guiado:</strong> 35 minutos. <strong>Destrezas:</strong> Listening, Reading, Writing y Speaking.</p>
<h3>Objetivos</h3>
<ul><li>Contar lo que hiciste con verbos regulares e irregulares.</li><li>Hacer preguntas con <em>did</em> y <em>was/were</em>.</li><li>Usar <em>yesterday, last week</em> y <em>ago</em>.</li><li>Reconocer las terminaciones -ed /t/, /d/ e /ɪd/.</li></ul>
<h3>Vocabulario</h3>
<table><thead><tr><th>English</th><th>Español</th><th>Example</th></tr></thead><tbody>
<tr><td>visit / stay</td><td>visitar / alojarse</td><td>We visited my aunt. They stayed in a hotel.</td></tr>
<tr><td>clean / enjoy</td><td>limpiar / disfrutar</td><td>I cleaned my room. We enjoyed the trip.</td></tr>
<tr><td>concert / museum / beach</td><td>concierto / museo / playa</td><td>We went to a concert.</td></tr>
<tr><td>trip / wonderful / tired</td><td>viaje / maravilloso / cansado</td><td>It was a wonderful day. We were tired.</td></tr>
<tr><td>yesterday / ago / photo</td><td>ayer / hace / foto</td><td>I took a photo yesterday.</td></tr>
</tbody></table>
<h3>Grammar — Past simple</h3>
<p>Usa el pasado simple para acciones terminadas. Verbos regulares: <em>visit → visited</em>, <em>clean → cleaned</em>. Irregulares: <em>go → went</em>, <em>see → saw</em>, <em>eat → ate</em>, <em>buy → bought</em>, <em>take → took</em>, <em>write → wrote</em>.</p>
<table><thead><tr><th>Forma</th><th>Ejemplo</th></tr></thead><tbody><tr><td>Afirmativa</td><td>I visited / I went / She was at home.</td></tr><tr><td>Negativa</td><td>I didn't visit / I didn't go / They weren't tired.</td></tr><tr><td>Pregunta</td><td>Did you visit? / Did you go? / Was she there?</td></tr><tr><td>Respuesta corta</td><td>Yes, I did. / No, I didn't. / Yes, she was.</td></tr></tbody></table>
<p>Después de <em>did</em> o <em>didn't</em>, usa el verbo base: <strong>I didn't go</strong>, no “I didn't went”. Las terminaciones -ed suenan /t/ en <em>walked</em>, /d/ en <em>played</em> y /ɪd/ en <em>wanted</em>.</p>
<h3>Listening dialogue — How was your weekend?</h3>
<blockquote><p><strong>A:</strong> How was your weekend, Lucy?<br><strong>B:</strong> It was great! On Saturday I visited my grandmother. We cooked together.<br><strong>A:</strong> Nice. And on Sunday?<br><strong>B:</strong> I went to the beach with two friends. We swam and ate fish. The water was cold, but we enjoyed it.<br><strong>A:</strong> Did you take photos?<br><strong>B:</strong> Yes, I took a lot. I bought a hat too.</p></blockquote>
<h3>Reading — Sofia's weekend</h3>
<blockquote><p>Last weekend Sofia visited Cartagena with her family. They stayed in a small hotel near the beach. On Saturday they walked in the old city and ate fish. On Sunday it rained, so they went to a museum. Sofia bought a bag for her mother. They came home on Monday morning.</p></blockquote>
<h3>Exam tip</h3><p>Cuando escuches fechas y actividades, anota primero el día y luego la acción. En Speaking, organiza tu respuesta con <em>On Saturday…</em>, <em>On Sunday…</em> y una frase de opinión.</p>
<h3>Practice checklist</h3><ul><li>Puedo formar pasados regulares.</li><li>Puedo usar al menos diez verbos irregulares.</li><li>Puedo hacer preguntas con did y was/were.</li><li>Puedo narrar mi fin de semana en seis frases.</li></ul>
HTML,
        ],
        2 => [
            'section' => 'A2.2 — Plans and weather',
            'idnumber' => 'UDO-ENG-A2-U02',
            'name' => 'Unidad 8 — Plans and weather',
            'intro' => 'Expresar planes, predicciones, clima y fechas.',
            'html' => <<<'HTML'
<h2>Unit 8 — Plans and weather</h2>
<p><strong>Tiempo guiado:</strong> 35 minutos. <strong>Destrezas:</strong> Listening, Reading, Writing y Speaking.</p>
<h3>Objetivos</h3>
<ul><li>Describir lo que ocurre ahora con present continuous.</li><li>Expresar planes con <em>going to</em> y predicciones o decisiones con <em>will</em>.</li><li>Describir el clima y decir fechas.</li><li>Comprender notas sobre planes, horas y precios.</li></ul>
<h3>Vocabulario</h3>
<table><thead><tr><th>English</th><th>Español</th><th>Example</th></tr></thead><tbody>
<tr><td>plan / meeting / ticket</td><td>plan / reunión / boleto</td><td>I have two tickets.</td></tr>
<tr><td>tomorrow / probably / maybe</td><td>mañana / probablemente / quizás</td><td>It will probably rain.</td></tr>
<tr><td>weather / forecast / rain</td><td>clima / pronóstico / lluvia</td><td>The forecast says rain.</td></tr>
<tr><td>sunny / cloudy / cold / hot</td><td>soleado / nublado / frío / caluroso</td><td>It's sunny today.</td></tr>
</tbody></table>
<h3>Grammar — Present continuous, going to and will</h3>
<table><thead><tr><th>Forma</th><th>Uso</th><th>Ejemplo</th></tr></thead><tbody><tr><td>am/is/are + -ing</td><td>Ahora o plan fijo</td><td>I'm waiting for the bus. / Are you coming?</td></tr><tr><td>going to + base verb</td><td>Plan o intención</td><td>We're going to travel in July.</td></tr><tr><td>will + base verb</td><td>Predicción o decisión inmediata</td><td>It will rain. / I'll help you.</td></tr></tbody></table>
<p>Ortografía: <em>make → making</em>, <em>run → running</em>, <em>study → studying</em>. Después de <em>will</em> el verbo va en forma base: <strong>She will go</strong>, nunca “she wills to go”.</p>
<h3>Listening dialogue — Plans for Saturday</h3>
<blockquote><p><strong>A:</strong> Hi, Tom. What are you doing on Saturday?<br><strong>B:</strong> I'm going to visit my cousin in Leeds. I'm leaving at nine in the morning.<br><strong>A:</strong> What's the weather going to be like?<br><strong>B:</strong> The forecast says cloudy, but it won't rain.<br><strong>A:</strong> Great. Can I come with you?<br><strong>B:</strong> Of course! The train ticket costs eighteen pounds.</p></blockquote>
<h3>Reading — Weather forecast</h3>
<blockquote><p>Tomorrow will be sunny in the morning in the north. In the afternoon it will be cloudy and a little cold. On Thursday it will probably rain in the south, and the temperature will be twelve degrees. The weekend will be warm and dry, so it is a good time for a picnic.</p></blockquote>
<h3>Exam tip</h3><p>En ejercicios de Listening con notas, presta atención a los nombres de los meses, los días, las horas y las cifras. Distingue <em>eighteen</em> (18) de <em>eighty</em> (80).</p>
<h3>Practice checklist</h3><ul><li>Puedo describir lo que ocurre ahora.</li><li>Puedo hablar de tres planes con going to.</li><li>Puedo hacer una predicción con will.</li><li>Puedo decir fechas y describir el clima.</li></ul>
HTML,
        ],
        3 => [
            'section' => 'A2.3 — Travel',
            'idnumber' => 'UDO-ENG-A2-U03',
            'name' => 'Unidad 9 — Travel',
            'intro' => 'Comparar opciones y resolver gestiones en aeropuerto y hotel.',
            'html' => <<<'HTML'
<h2>Unit 9 — Travel</h2>
<p><strong>Tiempo guiado:</strong> 35 minutos. <strong>Destrezas:</strong> Listening, Reading, Writing y Speaking.</p>
<h3>Objetivos</h3>
<ul><li>Comparar con adjetivos: <em>cheaper than</em> y <em>the most expensive</em>.</li><li>Resolver gestiones básicas en aeropuerto y hotel.</li><li>Comprender datos de reserva, noches, tarifas y horarios.</li><li>Escribir un correo breve para reservar una habitación.</li></ul>
<h3>Vocabulario</h3>
<table><thead><tr><th>English</th><th>Español</th><th>Example</th></tr></thead><tbody>
<tr><td>airport / flight / passport</td><td>aeropuerto / vuelo / pasaporte</td><td>My flight leaves at six.</td></tr>
<tr><td>luggage / reservation / check in</td><td>equipaje / reserva / registrarse</td><td>I have a reservation.</td></tr>
<tr><td>check out / gate / delay</td><td>salida de hotel / puerta / retraso</td><td>Go to gate twelve.</td></tr>
<tr><td>journey / platform / return ticket</td><td>trayecto / andén / ida y vuelta</td><td>A return ticket, please.</td></tr>
<tr><td>double room / tourist</td><td>habitación doble / turista</td><td>A double room for two nights.</td></tr>
</tbody></table>
<h3>Grammar — Comparatives and superlatives</h3>
<table><thead><tr><th>Tipo</th><th>Comparativo</th><th>Superlativo</th></tr></thead><tbody><tr><td>Adjetivo corto</td><td>cheaper than</td><td>the cheapest</td></tr><tr><td>Termina en -y</td><td>easier than</td><td>the easiest</td></tr><tr><td>Adjetivo largo</td><td>more expensive than</td><td>the most expensive</td></tr><tr><td>Irregular</td><td>better / worse</td><td>the best / the worst</td></tr></tbody></table>
<p>Ejemplos: <em>A plane is faster than a train.</em> <em>This is the cheapest hotel in the city.</em> Duplica la consonante en <em>big → bigger → the biggest</em>. Usa <em>as cheap as</em> para expresar igualdad.</p>
<h3>Listening dialogue — At the hotel</h3>
<blockquote><p><strong>A:</strong> Good evening. Do you have a reservation?<br><strong>B:</strong> Yes, my name is Reyes. R-E-Y-E-S.<br><strong>A:</strong> A double room for three nights. It is eighty-five pounds per night.<br><strong>B:</strong> Is breakfast early?<br><strong>A:</strong> It's from seven to ten. We are the nearest hotel to the station, five minutes on foot.<br><strong>B:</strong> Perfect, thank you.</p></blockquote>
<h3>Reading — Hotel Marina</h3>
<blockquote><p>Hotel Marina is the best hotel in the old town. Its rooms are bigger and cheaper than rooms in the new city hotels. A single room costs sixty pounds and a double room costs eighty-five pounds. Check-in is after two o'clock and check-out is before eleven. The airport bus stops outside every thirty minutes.</p></blockquote>
<h3>Exam tip</h3><p>Al escuchar una reserva, confirma el apellido, el tipo de habitación, el número de noches y el precio por noche. En un correo incluye saludo, fechas, tipo de habitación, una pregunta y despedida.</p>
<h3>Practice checklist</h3><ul><li>Puedo comparar dos opciones de transporte.</li><li>Puedo usar the cheapest y the most expensive.</li><li>Puedo pedir una reserva y entender horarios.</li><li>Puedo redactar un correo corto de hotel.</li></ul>
HTML,
        ],
        4 => [
            'section' => 'A2.4 — Health',
            'idnumber' => 'UDO-ENG-A2-U04',
            'name' => 'Unidad 10 — Health',
            'intro' => 'Describir síntomas, pedir una cita y dar consejos de salud.',
            'html' => <<<'HTML'
<h2>Unit 10 — Health</h2>
<p><strong>Tiempo guiado:</strong> 35 minutos. <strong>Destrezas:</strong> Listening, Reading, Writing y Speaking.</p>
<h3>Objetivos</h3>
<ul><li>Describir síntomas comunes y pedir una cita médica.</li><li>Dar consejos con <em>should / shouldn't</em>.</li><li>Expresar obligación y ausencia de obligación con <em>have to / don't have to</em>.</li><li>Usar cuantificadores y sustantivos contables e incontables.</li></ul>
<h3>Vocabulario</h3>
<table><thead><tr><th>English</th><th>Español</th><th>Example</th></tr></thead><tbody>
<tr><td>headache / fever / cough</td><td>dolor de cabeza / fiebre / tos</td><td>I have a headache.</td></tr>
<tr><td>appointment / clinic / doctor</td><td>cita / clínica / médico</td><td>I'd like an appointment.</td></tr>
<tr><td>medicine / rest / symptom</td><td>medicina / descanso / síntoma</td><td>You should rest.</td></tr>
<tr><td>healthy / exercise / sleep</td><td>saludable / ejercicio / dormir</td><td>Adults need enough sleep.</td></tr>
<tr><td>advice / water / coffee</td><td>consejo / agua / café</td><td>Some advice can help.</td></tr>
</tbody></table>
<h3>Grammar — Should and have to</h3>
<table><thead><tr><th>Forma</th><th>Uso</th><th>Ejemplo</th></tr></thead><tbody><tr><td>should / shouldn't + base verb</td><td>Consejo</td><td>You should rest. You shouldn't drink coffee late.</td></tr><tr><td>have to / has to</td><td>Obligación</td><td>I have to take medicine. She has to call the clinic.</td></tr><tr><td>don't have to</td><td>No es necesario</td><td>You don't have to go today.</td></tr></tbody></table>
<p><em>Advice</em> es incontable: di <strong>some advice</strong>, no “an advice” ni “advices”. Para pedir cita: <em>I'd like an appointment, please. Can I come on Wednesday?</em></p>
<h3>Listening dialogue — Making an appointment</h3>
<blockquote><p><strong>A:</strong> Good morning, Sunrise Clinic.<br><strong>B:</strong> I'd like an appointment, please. I have a headache and a fever.<br><strong>A:</strong> Can you come at three thirty on Tuesday?<br><strong>B:</strong> Tuesday is difficult. Can I come on Wednesday?<br><strong>A:</strong> Yes, at ten fifteen. What's your name?<br><strong>B:</strong> Mark Hill. H-I-L-L.<br><strong>A:</strong> You should drink water and rest before the visit.</p></blockquote>
<h3>Reading — How to sleep well</h3>
<blockquote><p>Adults should sleep seven to nine hours every night. You shouldn't drink coffee after six o'clock. You don't have to go to bed early, but you have to keep a regular time. A short walk in the evening can help. Don't use your phone in bed.</p></blockquote>
<h3>Exam tip</h3><p>En una conversación de cita médica, anota síntomas, día, hora y apellido. Deletrea con cuidado y confirma la hora: <em>ten fifteen</em> no es <em>three thirty</em>.</p>
<h3>Practice checklist</h3><ul><li>Puedo nombrar síntomas comunes.</li><li>Puedo pedir una cita con educación.</li><li>Puedo dar cuatro consejos con should.</li><li>Puedo distinguir advice (incontable) de otros sustantivos contables.</li></ul>
HTML,
        ],
        5 => [
            'section' => 'A2.5 — Work',
            'idnumber' => 'UDO-ENG-A2-U05',
            'name' => 'Unidad 11 — Work',
            'intro' => 'Hablar del trabajo y la frecuencia; comparar hábitos con acciones actuales.',
            'html' => <<<'HTML'
<h2>Unit 11 — Work</h2>
<p><strong>Tiempo guiado:</strong> 35 minutos. <strong>Destrezas:</strong> Listening, Reading, Writing y Speaking.</p>
<h3>Objetivos</h3>
<ul><li>Hablar de trabajo y frecuencia usando always, usually, sometimes y never.</li><li>Contrastar present simple y present continuous.</li><li>Entender un anuncio de empleo y una entrevista corta.</li><li>Escribir un correo breve para postularse a un empleo.</li></ul>
<h3>Vocabulario</h3>
<table><thead><tr><th>English</th><th>Español</th><th>Example</th></tr></thead><tbody>
<tr><td>manager / office / colleague</td><td>gerente / oficina / compañero(a)</td><td>My colleague helps me.</td></tr>
<tr><td>salary / interview / meeting</td><td>sueldo / entrevista / reunión</td><td>I have a job interview.</td></tr>
<tr><td>customer / shift / full-time</td><td>cliente / turno / tiempo completo</td><td>She works full-time.</td></tr>
<tr><td>part-time / apply / experience</td><td>medio tiempo / postularse / experiencia</td><td>I want to apply for the job.</td></tr>
<tr><td>usually / sometimes</td><td>normalmente / a veces</td><td>I usually start at eight.</td></tr>
</tbody></table>
<h3>Grammar — Frequency and present tenses</h3>
<p>Los adverbios <em>always, usually, sometimes, never</em> van antes del verbo principal: <strong>I usually start at nine.</strong> Con <em>be</em> van después: <strong>I am always on time.</strong></p>
<table><thead><tr><th>Tiempo</th><th>Uso</th><th>Ejemplo</th></tr></thead><tbody><tr><td>Present simple</td><td>Rutinas y hechos</td><td>I work in a shop. She starts at nine.</td></tr><tr><td>Present continuous</td><td>Acción actual o temporal</td><td>I'm learning a new computer system this month.</td></tr></tbody></table>
<h3>Listening dialogue — A short job interview</h3>
<blockquote><p><strong>A:</strong> What do you do now?<br><strong>B:</strong> I work as a sales assistant in a shop. I usually start at nine.<br><strong>A:</strong> Do you work full-time?<br><strong>B:</strong> Yes, I do. This month I'm learning a new computer system.<br><strong>A:</strong> Why do you want this job?<br><strong>B:</strong> I like helping customers, and I have three years of experience.</p></blockquote>
<h3>Reading — Job advert</h3>
<blockquote><p>We need a part-time customer assistant at Blue Café. Hours: three days a week, usually from ten to four. You must speak English and be friendly. Experience isn't necessary. Salary: eleven pounds an hour. Please send your CV to the manager by Friday.</p></blockquote>
<h3>Exam tip</h3><p>En un anuncio de empleo identifica puesto, horas, salario, requisitos y fecha límite. En un correo de postulación explica el propósito, tu experiencia y tu disponibilidad.</p>
<h3>Practice checklist</h3><ul><li>Puedo describir mi trabajo o estudio.</li><li>Puedo colocar correctamente los adverbios de frecuencia.</li><li>Puedo diferenciar rutina y actividad temporal.</li><li>Puedo redactar un correo corto de postulación.</li></ul>
HTML,
        ],
        6 => [
            'section' => 'A2.6 — Life experiences',
            'idnumber' => 'UDO-ENG-A2-U06',
            'name' => 'Unidad 12 — Life experiences',
            'intro' => 'Hablar de experiencias con present perfect y distinguirlas del pasado simple.',
            'html' => <<<'HTML'
<h2>Unit 12 — Life experiences</h2>
<p><strong>Tiempo guiado:</strong> 40 minutos. <strong>Destrezas:</strong> Listening, Reading, Writing y Speaking.</p>
<h3>Objetivos</h3>
<ul><li>Hablar de experiencias con present perfect.</li><li>Preguntar con <em>Have you ever…?</em> y usar ever, never y already.</li><li>Distinguir present perfect y past simple.</li><li>Preparar una respuesta oral de un minuto sobre una experiencia.</li></ul>
<h3>Vocabulario</h3>
<table><thead><tr><th>English</th><th>Español</th><th>Example</th></tr></thead><tbody>
<tr><td>try / travel / abroad</td><td>probar / viajar / en el extranjero</td><td>Have you ever travelled abroad?</td></tr>
<tr><td>language / learn / climb</td><td>idioma / aprender / escalar</td><td>She has learned two languages.</td></tr>
<tr><td>ever / never / already</td><td>alguna vez / nunca / ya</td><td>I have never seen snow.</td></tr>
<tr><td>adventure / dream / famous</td><td>aventura / sueño / famoso</td><td>It is a famous place.</td></tr>
<tr><td>interesting / once</td><td>interesante / una vez</td><td>I went there once.</td></tr>
</tbody></table>
<h3>Grammar — Present perfect</h3>
<p>Present perfect = <em>have/has + past participle</em>. Se usa para hablar de experiencias sin decir cuándo: <strong>I have visited Peru.</strong> Pregunta: <strong>Have you ever eaten ceviche?</strong> Respuesta: <em>Yes, I have. / No, I haven't.</em></p>
<table><thead><tr><th>Base</th><th>Participio</th><th>Base</th><th>Participio</th></tr></thead><tbody><tr><td>be</td><td>been</td><td>write</td><td>written</td></tr><tr><td>go</td><td>gone / been</td><td>take</td><td>taken</td></tr><tr><td>see</td><td>seen</td><td>meet</td><td>met</td></tr><tr><td>eat</td><td>eaten</td><td>buy</td><td>bought</td></tr><tr><td>do</td><td>done</td><td>have</td><td>had</td></tr></tbody></table>
<p>Present perfect habla de una experiencia sin fecha: <em>I have been to Rome.</em> Past simple habla de un momento terminado y definido: <em>I went to Rome in 2022.</em> Con <em>yesterday</em> usa pasado simple, no present perfect.</p>
<h3>Listening dialogue — Have you ever…?</h3>
<blockquote><p><strong>A:</strong> Have you ever been to Mexico?<br><strong>B:</strong> No, I haven't. But I've been to Peru twice.<br><strong>A:</strong> Really? Have you ever tried ceviche?<br><strong>B:</strong> Yes, I have. I tried it in Lima in 2022. It was delicious.<br><strong>A:</strong> I've never eaten it. I'd like to try it one day.</p></blockquote>
<h3>Reading — Mia's adventures</h3>
<blockquote><p>Mia has travelled to six countries. She has climbed a volcano and she has learned two languages. She has never been to Asia, but she is going to visit Japan next year. It is her dream.</p></blockquote>
<h3>Exam tip</h3><p>Para contar una experiencia, abre con present perfect y luego añade detalles concretos con past simple: qué pasó, cuándo, con quién y cómo te sentiste.</p>
<h3>Practice checklist</h3><ul><li>Puedo formar have/has + participio.</li><li>Puedo hacer preguntas con Have you ever…?</li><li>Puedo distinguir experiencia y momento pasado definido.</li><li>Puedo hablar un minuto sobre una experiencia memorable.</li></ul>
HTML,
        ],
    ];
}

function udo_english_a2_question_sets(): array {
    return [
        1 => [
            ["Yesterday I ___ to the park.", ["go", "goed", "went", "gone"], 2, "The past of go is went."],
            ["She ___ TV last night.", ["didn't watched", "didn't watch", "not watch", "wasn't watch"], 1, "After didn't, use the base verb."],
            ["We ___ at home yesterday.", ["were"], 0, "Use were with we.", "shortanswer"],
            ["Choose the correct question.", ["Where did you go?", "Where you did go?", "Where went you?", "Did where you go?"], 0, "Wh-word + did + subject + base verb."],
            ["Which word ends with /ɪd/?", ["walked", "played", "wanted", "cooked"], 2, "Wanted has /ɪd/ after a /d/ sound."],
            ["Who did Lucy visit on Saturday?", ["Her sister", "Her grandmother", "Her teacher", "A friend"], 1, "Lucy says she visited her grandmother."],
            ["On Sunday Lucy went to the ______.", ["beach", "shore"], 0, "The dialogue says she went to the beach.", "shortanswer"],
            ["The water was warm.", [], 0, "The water was cold.", "truefalse"],
            ["They stayed in a big hotel.", [], 0, "The reading says small hotel.", "truefalse"],
            ["Why did Sofia go to a museum on Sunday?", ["it rained", "because it rained"], 0, "It rained, so they went to a museum.", "shortanswer"],
            ["The past of write is:", ["writed", "wrote", "written", "writen"], 1, "Write → wrote; written is the past participle."],
            ["Sofia travelled by plane.", ["True", "False", "Not Given"], 2, "The text does not mention the transport."]
        ],
        2 => [
            ["Look! It ___.", ["rains", "is raining", "will rains", "rained"], 1, "Present continuous describes what is happening now."],
            ["We ___ visit Rome next summer.", ["are going to", "will to", "going", "are go"], 0, "A plan uses be going to + base verb."],
            ["She ___ today.", ["isn't working", "is not working"], 0, "The negative present continuous is isn't working.", "shortanswer"],
            ["Choose the correct sentence.", ["It will rain tomorrow.", "It rain will tomorrow.", "It will rains tomorrow.", "It is will rain tomorrow."], 0, "Use subject + will + base verb."],
            ["I'm cold. — I ___ close the window.", ["will", "am going to", "closing", "am"], 0, "Will can express an immediate decision."],
            ["Which pair has a different final sound?", ["sing / sin", "thing / thing", "king / king", "long / long"], 0, "Sing ends in /ŋ/; sin ends in /n/."],
            ["Where is Tom going on Saturday?", ["London", "Leeds", "Liverpool", "Leicester"], 1, "Tom is going to visit his cousin in Leeds."],
            ["Tom is leaving at ______ in the morning.", ["nine", "9"], 0, "He says nine in the morning.", "shortanswer"],
            ["The train ticket costs £______.", ["18", "eighteen"], 0, "The ticket costs eighteen pounds.", "shortanswer"],
            ["It will rain on Saturday.", [], 0, "Tom says it won't rain.", "truefalse"],
            ["Tomorrow will be sunny in the morning in the north.", [], 1, "The forecast says it will be sunny.", "truefalse"],
            ["What will the temperature be in the south on Thursday?", ["12", "twelve"], 0, "The forecast says twelve degrees.", "shortanswer"]
        ],
        3 => [
            ["A plane is ___ than a train.", ["fast", "faster", "the fastest", "more fast"], 1, "Use faster than for a comparison."],
            ["This is ___ hotel in the city.", ["cheaper", "the cheapest", "more cheap", "cheap"], 1, "Use the + superlative."],
            ["A double room is ___ than a single room.", ["more expensive", "expensiver", "the most expensive", "expensive"], 0, "Use more + long adjective + than."],
            ["The comparative of good is:", ["gooder", "best", "better", "more good"], 2, "Good has the irregular comparative better."],
            ["How many nights is the reservation?", ["One", "Two", "Three", "Four"], 2, "The guest books a double room for three nights."],
            ["How much is the double room per night?", ["£60", "£75", "£85", "£95"], 2, "The price is eighty-five pounds per night."],
            ["Check-in is after ______ o'clock.", ["two"], 0, "The reading says after two o'clock.", "shortanswer"],
            ["Check-out is before eleven.", [], 1, "The hotel text says check-out is before eleven.", "truefalse"],
            ["A single room costs £______.", ["60", "sixty"], 0, "The single room costs sixty pounds.", "shortanswer"],
            ["When is breakfast served?", ["6 to 9", "7 to 10", "8 to 11", "9 to 12"], 1, "The receptionist says seven to ten."],
            ["The hotel is five minutes on foot from the station.", [], 1, "The hotel is five minutes from the station.", "truefalse"],
            ["How often does the airport bus stop outside?", ["every 10 minutes", "every 20 minutes", "every 30 minutes", "every hour"], 2, "The bus stops every thirty minutes."]
        ],
        4 => [
            ["You ___ rest when you have a fever.", ["should", "should to", "have", "are"], 0, "Use should + base verb for advice."],
            ["She ___ take this medicine every day.", ["have to", "has to", "should to", "having"], 1, "Use has to with she."],
            ["Choose the correct expression.", ["an advice", "some advice", "advices", "many advice"], 1, "Advice is uncountable."],
            ["You ___ drink coffee late at night.", ["shouldn't", "should to", "don't should", "aren't"], 0, "Shouldn't gives negative advice."],
            ["What symptoms does Mark have?", ["A cough and a sore throat", "A headache and a fever", "A stomach ache only", "A broken arm"], 1, "Mark says he has a headache and a fever."],
            ["When is Mark's appointment?", ["Tuesday at 3:30", "Wednesday at 10:15", "Wednesday at 3:30", "Thursday at 10:15"], 1, "The clinic offers Wednesday at ten fifteen."],
            ["Mark's surname is ______.", ["Hill"], 0, "He spells H-I-L-L.", "shortanswer"],
            ["Adults should sleep seven to nine hours every night.", [], 1, "The reading gives seven to nine hours.", "truefalse"],
            ["You should drink coffee after six o'clock.", [], 0, "The passage says you shouldn't drink coffee after six.", "truefalse"],
            ["Adults have to keep a regular time.", [], 1, "The reading says you have to keep a regular time.", "truefalse"],
            ["Children need ten hours of sleep.", ["True", "False", "Not Given"], 2, "The text is about adults and says nothing about children."],
            ["What shouldn't you use in bed?", ["A book", "Your phone", "A blanket", "A pillow"], 1, "The reading says don't use your phone in bed."]
        ],
        5 => [
            ["She ___ on time.", ["always is", "is always", "always are", "are always"], 1, "With be, the frequency adverb goes after the verb."],
            ["Look! The manager ___ a call.", ["makes", "make", "made", "is making"], 3, "Present continuous describes what is happening now."],
            ["I ___ this week. I'm on holiday.", ["am not working", "don't working", "not work", "doesn't work"], 0, "Use am not working for a temporary situation.", "shortanswer"],
            ["Choose the correct sentence.", ["I am never late.", "I never am late.", "I late never am.", "Never I am late."], 0, "The adverb follows be."],
            ["What job does the woman do?", ["Teacher", "Sales assistant", "Manager", "Nurse"], 1, "She says she works as a sales assistant."],
            ["She usually starts at ______ o'clock.", ["nine", "9"], 0, "She usually starts at nine.", "shortanswer"],
            ["The woman works part-time.", [], 0, "She answers yes to full-time.", "truefalse"],
            ["How many days a week is the Blue Café job?", ["Two", "Three", "Four", "Five"], 1, "The job advert says three days a week."],
            ["What is the salary?", ["£9 an hour", "£10 an hour", "£11 an hour", "£12 an hour"], 2, "The advert gives eleven pounds an hour."],
            ["Experience is necessary for the Blue Café job.", [], 0, "The advert says experience isn't necessary.", "truefalse"],
            ["The woman has three years of experience.", [], 1, "She says she has three years of experience.", "truefalse"],
            ["She likes her boss.", ["True", "False", "Not Given"], 2, "The dialogue does not mention her boss."]
        ],
        6 => [
            ["I have ___ to Japan.", ["go", "went", "been", "being"], 2, "Present perfect uses have + past participle."],
            ["She ___ seen that film.", ["has", "have", "is", "did"], 0, "Use has with she."],
            ["They ___ three countries.", ["have visited"], 0, "They takes have + past participle.", "shortanswer"],
            ["Choose the correct question.", ["Have you ever been to Peru?", "Have ever you been to Peru?", "Did you ever been to Peru?", "Have you ever went to Peru?"], 0, "Use have + subject + ever + past participle."],
            ["I ___ eaten ceviche. I love it.", ["have", "has", "did", "am"], 0, "Use have with I."],
            ["Which word has a silent b?", ["bike", "climb", "bag", "bed"], 1, "The b in climb is silent."],
            ["Choose the correct sentence.", ["I have seen it yesterday.", "I saw it yesterday.", "I have saw it yesterday.", "I seen it yesterday."], 1, "Yesterday is a finished time; use past simple."],
            ["Where has the man been twice?", ["Mexico", "Chile", "Spain", "Peru"], 3, "He says he has been to Peru twice."],
            ["He tried ceviche in ______.", ["Lima"], 0, "He tried ceviche in Lima.", "shortanswer"],
            ["The woman has eaten ceviche.", [], 0, "She says she has never eaten it.", "truefalse"],
            ["Mia has climbed a volcano.", [], 1, "The passage says she has climbed a volcano.", "truefalse"],
            ["Mia has never been to Asia.", [], 1, "The passage says she has never been to Asia.", "truefalse"]
        ]
    ];
}

function udo_english_a2_ensure_page(stdClass $course, int $section, array $page): bool {
    global $CFG, $DB, $USER;

    require_once($CFG->dirroot . '/course/modlib.php');
    $cm = $DB->get_record('course_modules', [
        'course' => $course->id,
        'idnumber' => $page['idnumber'],
    ], '*', IGNORE_MISSING);
    if ($cm) {
        udo_english_a1_ensure_lesson_view_completion($course, $cm);
        if ($page['idnumber'] === 'UDO-ENG-A2-GUIDE') {
            udo_english_a1_open_update_page_copy($course, $cm, [
                'content' => [
                    'La prueba de logro final combina comprensión objetiva con Writing y una observación oral docente. Las rúbricas y los umbrales siguen siendo provisionales.'
                    => 'La prueba de logro final combina comprensión objetiva y Writing con una entrega de Speaking en un único archivo de audio, revisada asincrónicamente por un docente mediante rúbrica. Subir el audio no equivale a aprobación; las rúbricas y los umbrales siguen siendo provisionales.',
                ],
            ]);
        }
        return false;
    }

    $module = $DB->get_record('modules', ['name' => 'page'], 'id', MUST_EXIST);
    $moduleinfo = (object)[
        'modulename' => 'page',
        'module' => (int)$module->id,
        'course' => (int)$course->id,
        'section' => $section,
        'name' => $page['name'],
        'intro' => $page['intro'],
        'introformat' => FORMAT_HTML,
        'content' => $page['html'],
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
        'cmidnumber' => $page['idnumber'],
        'groupmode' => 0,
        'groupingid' => 0,
        'showdescription' => 0,
    ];

    $previoususer = $USER;
    $USER = get_admin();
    try {
        add_moduleinfo($moduleinfo, $course);
    } finally {
        $USER = $previoususer;
    }
    return true;
}

function udo_english_a2_attach_unit_audio(stdClass $course): array {
    global $CFG, $DB;

    require_once($CFG->dirroot . '/lib/filelib.php');
    $items = [
        1 => ['idnumber' => 'UDO-ENG-A2-U01', 'filename' => 'udo_a2_u07_dialogue.mp3'],
        2 => ['idnumber' => 'UDO-ENG-A2-U02', 'filename' => 'udo_a2_u08_dialogue.mp3'],
        3 => ['idnumber' => 'UDO-ENG-A2-U03', 'filename' => 'udo_a2_u09_dialogue.mp3'],
        4 => ['idnumber' => 'UDO-ENG-A2-U04', 'filename' => 'udo_a2_u10_dialogue.mp3'],
        5 => ['idnumber' => 'UDO-ENG-A2-U05', 'filename' => 'udo_a2_u11_dialogue.mp3'],
        6 => ['idnumber' => 'UDO-ENG-A2-U06', 'filename' => 'udo_a2_u12_dialogue.mp3'],
    ];

    $fs = get_file_storage();
    $created = 0;
    $updated = 0;
    $skipped = 0;
    foreach ($items as $unit => $item) {
        $source = '/usr/local/share/udo-audio/' . $item['filename'];
        $cm = $DB->get_record('course_modules', [
            'course' => $course->id,
            'idnumber' => $item['idnumber'],
        ], '*', IGNORE_MISSING);
        if (!is_readable($source) || filesize($source) < 1000 || !$cm) {
            $skipped++;
            continue;
        }
        $page = $DB->get_record('page', ['id' => $cm->instance], '*', IGNORE_MISSING);
        if (!$page) {
            $skipped++;
            continue;
        }
        $context = context_module::instance((int)$cm->id);
        $marker = '<!-- UDO_A2_AUDIO_U' . sprintf('%02d', $unit) . ' -->';
        if (udo_english_a1_page_has_historical_evidence($course, $cm)) {
            $storedhistoricalfile = $fs->get_file($context->id, 'mod_page', 'content', 0, '/', $item['filename']);
            $expectedfilename = s($item['filename']);
            if (!str_contains((string)$page->content, $marker)
                    || !str_contains((string)$page->content, '<source src="@@PLUGINFILE@@/' . $expectedfilename . '"')
                    || !str_contains((string)$page->content, '<a href="@@PLUGINFILE@@/' . $expectedfilename . '">')
                    || !$storedhistoricalfile
                    || $storedhistoricalfile->is_directory()) {
                mtrace('udo: HOLD REVIEW — historical A2 lesson page preserved; missing audio/content requires a versioned page migration; unit=' . $unit . '.');
                $skipped++;
            }
            continue;
        }
        if (!$fs->get_file($context->id, 'mod_page', 'content', 0, '/', $item['filename'])) {
            $fs->create_file_from_pathname([
                'contextid' => $context->id,
                'component' => 'mod_page',
                'filearea' => 'content',
                'itemid' => 0,
                'filepath' => '/',
                'filename' => $item['filename'],
            ], $source);
            $created++;
        }
        if (!str_contains((string)$page->content, $marker)) {
            $filename = s($item['filename']);
            $audiohtml = $marker
                . '<section class="udo-a2-listening-practice">'
                . '<h3>Listening practice — Unit ' . (6 + $unit) . '</h3>'
                . '<p>Primero escucha sin leer. Después sigue el diálogo y repite cada frase. Puedes reproducirlo de nuevo para practicar.</p>'
                . '<audio controls preload="none" style="width:100%;max-width:640px">'
                . '<source src="@@PLUGINFILE@@/' . $filename . '" type="audio/mpeg">'
                . 'Tu navegador no admite audio HTML5. <a href="@@PLUGINFILE@@/' . $filename . '">Abrir audio</a>.'
                . '</audio>'
                . '<p><small>Audio de práctica generado con voz sintética en inglés. No es una grabación externa validada ni una prueba de acento.</small></p>'
                . '</section>';
            $page->content = rtrim((string)$page->content) . "\n\n" . $audiohtml;
            $page->revision = (int)$page->revision + 1;
            $page->timemodified = time();
            $DB->update_record('page', $page);
            $updated++;
        }
    }

    if ($created || $updated) {
        rebuild_course_cache($course->id, true);
    }
    return ['created' => $created, 'updated' => $updated, 'skipped' => $skipped];
}

function udo_english_a2_writing_tasks(): array {
    return [
        1 => [
            'idnumber' => 'UDO-ENG-A2-U01-WRITING',
            'name' => 'Writing — Unit 7: My last weekend',
            'prompt' => '<p><strong>Task:</strong> Write 6–8 sentences (at least 50 words) about your last weekend. Use at least three regular and three irregular past verbs, time expressions and a closing opinion.</p><p>You may describe an imaginary weekend. Do not include private information.</p>',
        ],
        2 => [
            'idnumber' => 'UDO-ENG-A2-U02-WRITING',
            'name' => 'Writing — Unit 8: Weekend plans and weather',
            'prompt' => '<p><strong>Task:</strong> Write a message of 50–60 words to a friend about your plans for next weekend. Use <em>going to</em> for two plans and <em>will</em> for one weather prediction. Include a day, a place and one question.</p>',
        ],
        3 => [
            'idnumber' => 'UDO-ENG-A2-U03-WRITING',
            'name' => 'Writing — Unit 9: Hotel reservation email',
            'prompt' => '<p><strong>Task:</strong> Write a 50–60 word email to a hotel. Include the dates, room type, number of nights, one question about price or breakfast, a greeting and a closing.</p><p>You may invent the hotel, dates and booking details.</p>',
        ],
        4 => [
            'idnumber' => 'UDO-ENG-A2-U04-WRITING',
            'name' => 'Writing — Unit 10: Health advice',
            'prompt' => '<p><strong>Task:</strong> Give a friend with a cold four pieces of advice. Write at least 30 words and use <em>should</em> and <em>shouldn\'t</em>. Include rest, fluids and one other healthy action.</p><p>This is a language exercise, not medical advice.</p>',
        ],
        5 => [
            'idnumber' => 'UDO-ENG-A2-U05-WRITING',
            'name' => 'Writing — Unit 11: Job application email',
            'prompt' => '<p><strong>Task:</strong> Write a 50–60 word email applying for the part-time customer assistant job in the Blue Café advert. Explain why you are writing, your experience and your availability. Include an appropriate greeting and closing.</p><p>Use invented employment details if preferred.</p>',
        ],
        6 => [
            'idnumber' => 'UDO-ENG-A2-U06-WRITING',
            'name' => 'Writing — Unit 12: An experience I have had',
            'prompt' => '<p><strong>Task:</strong> Write 5–7 sentences (at least 50 words) about an interesting experience. Use at least two present perfect sentences and past simple to say when it happened, who was with you and how you felt.</p><p>You may invent the experience and people.</p>',
        ],
    ];
}

function udo_english_a2_speaking_pages(): array {
    return [
        1 => ['name' => 'Speaking practice — Unit 7: My last weekend', 'prompt' => 'Habla durante 60 segundos de tu último fin de semana. Incluye tres verbos regulares y tres irregulares, dónde estuviste, con quién y cómo te sentiste.'],
        2 => ['name' => 'Speaking practice — Unit 8: Plans and weather', 'prompt' => 'Habla durante 60 segundos de tus planes para el próximo fin de semana. Usa going to para planes y will para una predicción del clima.'],
        3 => ['name' => 'Speaking practice — Unit 9: Travel choices', 'prompt' => 'Compara dos medios de transporte o dos hoteles. Usa cheaper, faster, more comfortable y the best. Después explica cuál elegirías y por qué.'],
        4 => ['name' => 'Speaking practice — Unit 10: At the clinic', 'prompt' => 'Practica una llamada a una clínica. Describe dos síntomas, pide una cita para un día y hora, deletrea un apellido ficticio y da tres consejos con should.'],
        5 => ['name' => 'Speaking practice — Unit 11: My work or studies', 'prompt' => 'Habla durante 60 segundos de tu trabajo o estudios. Explica qué haces normalmente y qué estás haciendo este mes. Usa always, usually o sometimes.'],
        6 => ['name' => 'Speaking practice — Unit 12: A life experience', 'prompt' => 'Habla durante 60–90 segundos de una experiencia interesante. Usa present perfect para introducirla y past simple para contar cuándo ocurrió y cómo te sentiste.'],
    ];
}

function udo_english_a2_ensure_speaking_practice(stdClass $course, int $unit, array $task): bool {
    global $CFG, $DB, $USER;

    require_once($CFG->dirroot . '/course/modlib.php');
    $idnumber = 'UDO-ENG-A2-U' . sprintf('%02d', $unit) . '-SPEAKING-PRACTICE';
    if ($DB->record_exists('course_modules', ['course' => $course->id, 'idnumber' => $idnumber])) {
        return false;
    }
    $module = $DB->get_record('modules', ['name' => 'page'], 'id', MUST_EXIST);
    $html = '<h2>' . s($task['name']) . '</h2>'
        . '<p><strong>Actividad de práctica oral, sin calificación.</strong></p>'
        . '<p>' . s($task['prompt']) . '</p>'
        . '<ol><li>Lee la consigna y prepara palabras clave, no un texto para memorizar.</li>'
        . '<li>Habla en voz alta y escucha tu propia pronunciación.</li>'
        . '<li>Vuelve a practicar intentando usar las estructuras de la unidad.</li>'
        . '<li>Compara tu respuesta con la rúbrica orientativa de la lección.</li></ol>'
        . '<p>No se suben grabaciones de voz a Moodle en estas prácticas. Puedes grabarte para uso privado en tu dispositivo, sin compartir información personal.</p>';
    $moduleinfo = (object)[
        'modulename' => 'page',
        'module' => (int)$module->id,
        'course' => (int)$course->id,
        'section' => $unit,
        'name' => $task['name'],
        'intro' => 'Práctica oral autónoma del nivel A2.',
        'introformat' => FORMAT_HTML,
        'content' => $html,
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
    $previoususer = $USER;
    $USER = get_admin();
    try {
        add_moduleinfo($moduleinfo, $course);
    } finally {
        $USER = $previoususer;
    }
    return true;
}

function udo_english_a2_final_questions(): array {
    return [
        ["What is the destination in the phone call?", ["London", "Leeds", "Lima", "Rome"], 0, "The caller says she wants to book a trip to London."],
        ["The caller wants to travel on Friday the ______.", ["fourteenth", "14th"], 0, "The date is Friday the fourteenth.", "shortanswer"],
        ["What time does the train leave?", ["9:20", "10:20", "10:40", "11:20"], 1, "The train leaves at ten twenty."],
        ["The caller asks for a return ticket.", [], 1, "The caller says yes to a return ticket.", "truefalse"],
        ["How much is the ticket before discount?", ["£38", "£40", "£48", "£58"], 2, "The ticket costs forty-eight pounds."],
        ["Where is Emma staying?", ["At a hotel near the station", "At her cousin's home", "At a hotel by the beach", "At a hostel in the city"], 0, "The message says she is staying at a hotel near the station."],
        ["Why is Emma travelling?", ["For a job interview", "For a holiday", "To visit a hospital", "For a wedding"], 1, "Emma says she is visiting the city for a short holiday."],
        ["Emma has already booked the room.", [], 1, "The reading says she has already booked a room.", "truefalse"],
        ["How many nights is Emma staying?", ["Two", "Three", "Four", "Five"], 1, "The message says three nights."],
        ["What time does Emma plan to check out?", ["Before 8:00", "At 9:00", "Before 11:00", "After 12:00"], 2, "The passage says she plans to check out before eleven."],
        ["Yesterday I ___ to the station.", ["go", "went", "gone", "going"], 1, "Use past simple with yesterday."],
        ["We ___ visit our friends next month.", ["are going to", "going", "will to", "are go"], 0, "Use be going to + base verb for a plan."],
        ["A train is usually ___ than a plane.", ["slow", "slower", "the slowest", "more slow"], 1, "Use slower than for a comparison."],
        ["You ___ drink water when you have a fever.", ["should", "should to", "has", "are"], 0, "Use should + base verb for advice."],
        ["Have you ever ___ to Peru?", ["go", "went", "been", "being"], 2, "Present perfect uses have + past participle."]
    ];
}

function udo_english_a2_attach_final_audio(int $cmid, int $questionid): void {
    global $CFG, $DB;
    require_once($CFG->dirroot . '/lib/filelib.php');
    if (udo_english_a1_question_source_change_blocked($cmid, $questionid, '<!-- UDO_A2_ACHIEVEMENT_LISTENING -->', 'A2 Listening audio')) {
        return;
    }
    $source = '/usr/local/share/udo-audio/udo_a2_achievement_travel_booking.mp3';
    if (!is_readable($source) || filesize($source) < 1000) {
        throw new moodle_exception('A2 achievement listening audio is missing or invalid.');
    }
    $context = context_module::instance($cmid);
    $filename = basename($source);
    $fs = get_file_storage();
    if (!$fs->get_file($context->id, 'question', 'questiontext', $questionid, '/', $filename)) {
        $fs->create_file_from_pathname([
            'contextid' => $context->id,
            'component' => 'question',
            'filearea' => 'questiontext',
            'itemid' => $questionid,
            'filepath' => '/',
            'filename' => $filename,
        ], $source);
    }
    $question = $DB->get_record('question', ['id' => $questionid], '*', MUST_EXIST);
    $marker = '<!-- UDO_A2_ACHIEVEMENT_LISTENING -->';
    if (!str_contains((string)$question->questiontext, $marker)) {
        $html = $marker . '<section><h3>Listening — travel booking phone call</h3>'
            . '<p>Escucha el diálogo y responde las preguntas 1–5. En este cuestionario de autoestudio puedes volver a reproducir el audio.</p>'
            . '<audio controls preload="none" style="width:100%;max-width:640px"><source src="@@PLUGINFILE@@/' . s($filename)
            . '" type="audio/mpeg">Tu navegador no admite audio HTML5.</audio>'
            . '<p><small>Audio sintético para práctica formativa; no representa una grabación de examen externo ni distintos acentos.</small></p></section><hr>';
        $question->questiontext = $html . (string)$question->questiontext;
        $question->questiontextformat = FORMAT_HTML;
        $DB->update_record('question', $question);
    }
}

function udo_english_a2_attach_final_reading(int $cmid, int $questionid): void {
    global $DB;
    $question = $DB->get_record('question', ['id' => $questionid], '*', MUST_EXIST);
    $marker = '<!-- UDO_A2_ACHIEVEMENT_READING -->';
    if (!str_contains((string)$question->questiontext, $marker)) {
        if (udo_english_a1_question_source_change_blocked($cmid, $questionid, $marker, 'A2 Reading passage')) {
            return;
        }
        $html = $marker . '<section><h3>Reading — Emma\'s travel message</h3>'
            . '<blockquote><p>Hi! I am in London for a short holiday. I am staying at a hotel near the station. I have already booked a room for three nights. Yesterday I visited two museums and tried a new restaurant. I have never travelled alone before, but I am enjoying the trip. Tomorrow I am going to visit my cousin. I plan to check out before eleven on Friday.</p></blockquote>'
            . '<p>Read the message and answer questions 6–10.</p></section><hr>';
        $question->questiontext = $html . (string)$question->questiontext;
        $question->questiontextformat = FORMAT_HTML;
        $DB->update_record('question', $question);
    }
}

function udo_english_a2_attach_final_language_heading(int $cmid, int $questionid): void {
    global $DB;

    $question = $DB->get_record('question', ['id' => $questionid], '*', MUST_EXIST);
    $marker = '<!-- UDO_A2_ACHIEVEMENT_LANGUAGE -->';
    if (!str_contains((string)$question->questiontext, $marker)) {
        if (udo_english_a1_question_source_change_blocked($cmid, $questionid, $marker, 'A2 Language heading')) {
            return;
        }
        $html = $marker
            . '<section class="udo-a2-achievement-language">'
            . '<h3>Language use — Grammar and everyday English</h3>'
            . '<p>Answer questions 11–15.</p></section><hr>';
        $question->questiontext = $html . (string)$question->questiontext;
        $question->questiontextformat = FORMAT_HTML;
        $DB->update_record('question', $question);
    }
}

function udo_english_a2_verify_integrity(stdClass $course, array $build): array {
    global $CFG, $DB;

    require_once($CFG->dirroot . '/grade/grading/lib.php');
    require_once($CFG->dirroot . '/grade/grading/form/rubric/lib.php');
    require_once($CFG->dirroot . '/completion/criteria/completion_criteria_activity.php');

    $checks = [];
    $assert = static function(string $name, bool $passed) use (&$checks): void {
        $checks[$name] = $passed;
        if (!$passed) {
            throw new coding_exception('A2 course integrity check failed: ' . $name);
        }
    };

    $getcm = static function(string $idnumber) use ($DB, $course): stdClass {
        return $DB->get_record('course_modules', [
            'course' => $course->id,
            'idnumber' => $idnumber,
        ], '*', MUST_EXIST);
    };
    $rubricready = static function(int $cmid): bool {
        $manager = get_grading_manager(context_module::instance($cmid), 'mod_assign', 'submissions');
        $controller = $manager->get_controller('rubric');
        return (bool)$controller->get_definition(true);
    };
    $hasrequirements = static function(int $cmid, array $required): bool {
        global $DB;
        $cm = $DB->get_record('course_modules', ['id' => $cmid], 'id,availability', MUST_EXIST);
        $availability = json_decode((string)$cm->availability, true);
        $conditions = $availability['c'] ?? [];
        $actual = [];
        foreach ($conditions as $condition) {
            if (($condition['type'] ?? '') === 'completion' && (int)($condition['e'] ?? 0) === 1) {
                $actual[] = (int)$condition['cm'];
            }
        }
        foreach ($required as $id) {
            if (!in_array((int)$id, $actual, true)) {
                return false;
            }
        }
        return true;
    };
    $pluginvalue = static function(int $assignmentid, string $plugin, string $name = 'enabled') use ($DB): string {
        return (string)$DB->get_field('assign_plugin_config', 'value', [
            'assignment' => $assignmentid,
            'subtype' => 'assignsubmission',
            'plugin' => $plugin,
            'name' => $name,
        ], IGNORE_MISSING);
    };

    $assert('course is the separate UDO A2 pilot', (string)$course->idnumber === 'UDO-ENG-A2');
    $admin = $DB->get_record('user', ['username' => 'admin', 'deleted' => 0], '*', IGNORE_MISSING);
    $studentroleid = $DB->get_field('role', 'id', ['shortname' => 'student'], IGNORE_MISSING);
    $manualinstance = $DB->get_record('enrol', [
        'courseid' => $course->id,
        'enrol' => 'manual',
        'status' => ENROL_INSTANCE_ENABLED,
    ], '*', IGNORE_MISSING);
    $adminenrolment = ($admin && $manualinstance) ? $DB->get_record('user_enrolments', [
        'enrolid' => $manualinstance->id,
        'userid' => $admin->id,
        'status' => ENROL_USER_ACTIVE,
    ], '*', IGNORE_MISSING) : false;
    $coursecontext = context_course::instance($course->id);
    $adminstudentrole = ($admin && $studentroleid) ? $DB->record_exists('role_assignments', [
        'roleid' => $studentroleid,
        'contextid' => $coursecontext->id,
        'userid' => $admin->id,
    ]) : false;
    $assert('administrator has private student-role enrolment for learner preview',
        (bool)$adminenrolment && $adminstudentrole);
    $fs = get_file_storage();
    $unitquizcmids = [];
    $unitwritingcmids = [];
    $allcoursecmids = [];

    for ($unit = 1; $unit <= 6; $unit++) {
        $unitid = sprintf('%02d', $unit);
        $pagecm = $getcm('UDO-ENG-A2-U' . $unitid);
        $page = $DB->get_record('page', ['id' => $pagecm->instance], '*', MUST_EXIST);
        $assert('unit ' . $unit . ' lesson page exists', (bool)$page);
        $pagecontext = context_module::instance((int)$pagecm->id);
        $filename = 'udo_a2_u' . sprintf('%02d', 6 + $unit) . '_dialogue.mp3';
        $audiofile = $fs->get_file($pagecontext->id, 'mod_page', 'content', 0, '/', $filename);
        $audiomarker = '<!-- UDO_A2_AUDIO_U' . $unitid . ' -->';
        $assert('unit ' . $unit . ' audio player and MP3 exist',
            str_contains((string)$page->content, $audiomarker)
            && (bool)$audiofile && !$audiofile->is_directory());

        $quizcm = $getcm('UDO-ENG-A2-Q-U' . $unitid);
        $quiz = $DB->get_record('quiz', ['id' => $quizcm->instance], '*', MUST_EXIST);
        $slots = (int)$DB->count_records('quiz_slots', ['quizid' => $quiz->id]);
        $assert('unit ' . $unit . ' quiz has 12 questions', $slots === 12);
        $gradeitem = grade_item::fetch([
            'itemtype' => 'mod',
            'itemmodule' => 'quiz',
            'iteminstance' => $quiz->id,
            'itemnumber' => 0,
        ]);
        $assert('unit ' . $unit . ' quiz has formative 70 percent grade reference',
            $gradeitem && abs((float)$gradeitem->gradepass - 70.0) < 0.001
            && (int)$quizcm->completion === COMPLETION_TRACKING_AUTOMATIC
            && (int)$quizcm->completionpassgrade === 1
            && (int)$quizcm->completiongradeitemnumber === 0);
        $unitquizcmids[$unit] = (int)$quizcm->id;
        $allcoursecmids[] = (int)$quizcm->id;

        $writingcm = $getcm('UDO-ENG-A2-U' . $unitid . '-WRITING');
        // The post-build quality gate switches completion from receipt to teacher-awarded grade.
        $writing = $DB->get_record('assign', ['id' => $writingcm->instance], '*', MUST_EXIST);
        $assert('unit ' . $unit . ' Writing accepts online text only',
            $pluginvalue((int)$writing->id, 'onlinetext') === '1'
            && $pluginvalue((int)$writing->id, 'file') === '0');
        $assert('unit ' . $unit . ' Writing has active A2 rubric', $rubricready((int)$writingcm->id));
        $unitwritingcmids[$unit] = (int)$writingcm->id;
        $allcoursecmids[] = (int)$writingcm->id;

        $speakingid = 'UDO-ENG-A2-U' . $unitid . '-SPEAKING-PRACTICE';
        $speakingcm = $getcm($speakingid);
        $speakingpage = $DB->get_record('page', ['id' => $speakingcm->instance], '*', MUST_EXIST);
        $assert('unit ' . $unit . ' Speaking is ungraded no-upload practice',
            str_contains((string)$speakingpage->content, 'sin calificación')
            && str_contains((string)$speakingpage->content, 'No se suben grabaciones de voz'));
        
        if ($unit > 1) {
            $assert('unit ' . $unit . ' lesson unlocks after prior quiz and Writing',
                $hasrequirements((int)$pagecm->id, [$unitquizcmids[$unit - 1], $unitwritingcmids[$unit - 1]]));
            $assert('unit ' . $unit . ' quiz unlocks after prior quiz and Writing',
                $hasrequirements((int)$quizcm->id, [$unitquizcmids[$unit - 1], $unitwritingcmids[$unit - 1]]));
        }
        $assert('unit ' . $unit . ' Writing unlocks after its quiz',
            $hasrequirements((int)$writingcm->id, [(int)$quizcm->id]));
    }

    $finalquizcm = $getcm('UDO-ENG-A2-Q-ACHIEVEMENT');
    $finalquiz = $DB->get_record('quiz', ['id' => $finalquizcm->instance], '*', MUST_EXIST);
    $assert('A2 provisional objective practice has 15 questions',
        (int)$DB->count_records('quiz_slots', ['quizid' => $finalquiz->id]) === 15);
    $assert('A2 objective quiz is labelled provisional against the 60-item source cumulative exam',
        str_contains((string)$finalquiz->name, 'provisional')
        && str_contains((string)$finalquiz->intro, 'NO ES EL ACUMULATIVO FUENTE')
        && str_contains((string)$finalquiz->intro, '60 preguntas'));
    $historicalattempts = $DB->count_records('quiz_attempts', ['quiz' => $finalquiz->id]);
    $assert('A2 objective defaults apply before first use; historical settings are preserved',
        $historicalattempts > 0 || ((int)$finalquiz->timelimit === 1200
            && (int)$finalquiz->questionsperpage === 0 && (int)$finalquiz->attempts <= 1));
    $historicalattempts = $DB->count_records('quiz_attempts', ['quiz' => $finalquiz->id]);
    $assert('A2 completion defaults apply before first use; existing completion policy is preserved',
        $historicalattempts > 0 || ((int)$finalquiz->completionminattempts === 1
            && $finalquizcm->completiongradeitemnumber === null
            && (int)$finalquizcm->completionpassgrade === 0));

    $questionbyname = static function(string $name) use ($DB, $build): stdClass {
        return $DB->get_record_sql(
            "SELECT q.*
               FROM {question} q
               JOIN {question_versions} qv ON qv.questionid = q.id
               JOIN {question_bank_entries} qbe ON qbe.id = qv.questionbankentryid
              WHERE qbe.questioncategoryid = :categoryid
                AND qv.version = 1
                AND q.name = :questionname",
            [
                'categoryid' => (int)$build['categoryid'],
                'questionname' => $name,
            ],
            MUST_EXIST
        );
    };
    $q01 = $questionbyname('UDO-ENG-A2-Q-ACHIEVEMENT_Q01');
    $q06 = $questionbyname('UDO-ENG-A2-Q-ACHIEVEMENT_Q06');
    $q11 = $questionbyname('UDO-ENG-A2-Q-ACHIEVEMENT_Q11');
    $audiofile = $fs->get_file(
        context_module::instance((int)$finalquizcm->id)->id,
        'question',
        'questiontext',
        (int)$q01->id,
        '/',
        'udo_a2_achievement_travel_booking.mp3'
    );
    $assert('final Listening MP3 is attached inside question 1',
        (bool)$audiofile && !$audiofile->is_directory()
        && str_contains((string)$q01->questiontext, 'UDO_A2_ACHIEVEMENT_LISTENING'));
    $assert('final Reading passage is attached inside question 6',
        str_contains((string)$q06->questiontext, 'UDO_A2_ACHIEVEMENT_READING'));
    $assert('final Language section is attached inside question 11',
        str_contains((string)$q11->questiontext, 'UDO_A2_ACHIEVEMENT_LANGUAGE'));

    $types = $DB->get_records_sql(
        "SELECT q.qtype, COUNT(1) AS total
           FROM {question} q
           JOIN {question_versions} qv ON qv.questionid = q.id
           JOIN {question_bank_entries} qbe ON qbe.id = qv.questionbankentryid
          WHERE qbe.questioncategoryid = :categoryid
            AND qv.version = 1
          GROUP BY q.qtype",
        ['categoryid' => (int)$build['categoryid']]
    );
    $typed = [];
    foreach ($types as $type) {
        $typed[$type->qtype] = (int)$type->total;
    }
    $assert('A2 achievement quiz has short-answer items', !empty($typed['shortanswer']));
    $assert('A2 achievement quiz has true/false items', !empty($typed['truefalse']));
    $assert('A2 achievement quiz has multiple-choice items', !empty($typed['multichoice']));

    $core = array_merge(array_values($unitquizcmids), array_values($unitwritingcmids));
    $assert('final quiz waits for all six unit quizzes and six Writing submissions',
        $hasrequirements((int)$finalquizcm->id, $core));

    $finalwritingcm = $getcm('UDO-ENG-A2-FINAL-WRITING');
    $finalwriting = $DB->get_record('assign', ['id' => $finalwritingcm->instance], '*', MUST_EXIST);
    $writinghistory = udo_english_a1_cm_has_historical_evidence($finalwritingcm);
    $assert('final Writing accepts online text for new cohorts; historical task mode is preserved',
        $writinghistory || ($pluginvalue((int)$finalwriting->id, 'onlinetext') === '1'
            && $pluginvalue((int)$finalwriting->id, 'file') === '0'
            && (int)$finalwriting->nosubmissions === 0));
    $assert('final Writing has an active rubric; historic completion policy is preserved',
        $rubricready((int)$finalwritingcm->id)
        && ($writinghistory || $finalwritingcm->completiongradeitemnumber !== null));
    $assert('final Writing waits for all unit evidence and the objective capstone',
        $hasrequirements((int)$finalwritingcm->id, array_merge($core, [(int)$finalquizcm->id])));

    $finalspeakingcm = $getcm('UDO-ENG-A2-FINAL-SPEAKING');
    $finalspeaking = $DB->get_record('assign', ['id' => $finalspeakingcm->instance], '*', MUST_EXIST);
    $speakinghistory = udo_english_a1_cm_has_historical_evidence($finalspeakingcm);
    $speakingfiles = $pluginvalue((int)$finalspeaking->id, 'file', 'maxfilesubmissions');
    $speakingtypes = $pluginvalue((int)$finalspeaking->id, 'file', 'filetypeslist');
    $speakingsize = $pluginvalue((int)$finalspeaking->id, 'file', 'maxsubmissionsizebytes');
    $asyncspeaking = (int)$finalspeaking->nosubmissions === 0
        && $pluginvalue((int)$finalspeaking->id, 'onlinetext') === '0'
        && $pluginvalue((int)$finalspeaking->id, 'file') === '1'
        && $speakingfiles === '1'
        && $speakingtypes === '.mp3,.m4a,.ogg'
        && (int)$speakingsize > 0
        && (int)$speakingsize <= 10 * 1024 * 1024;
    if (!$speakinghistory && $asyncspeaking) {
        $asyncspeaking = $speakingsize === (string)udo_english_a1_speaking_file_limit_bytes($course);
    }
    $legacyspeaking = (int)$finalspeaking->nosubmissions === 1
        && $pluginvalue((int)$finalspeaking->id, 'onlinetext') === '0'
        && $pluginvalue((int)$finalspeaking->id, 'file') === '0';
    $assert('final Speaking accepts one audio file for new cohorts; historical task modality is preserved',
        $speakinghistory ? ($asyncspeaking || $legacyspeaking) : $asyncspeaking);
    $assert('final Speaking has an active rubric; historical completion policy is preserved',
        $rubricready((int)$finalspeakingcm->id)
        && ($speakinghistory || $finalspeakingcm->completiongradeitemnumber !== null));
    $assert('final Speaking waits for final Writing to be graded',
        $hasrequirements((int)$finalspeakingcm->id,
            array_merge($core, [(int)$finalquizcm->id, (int)$finalwritingcm->id])));

    $allcoursecmids = array_merge($allcoursecmids, [
        (int)$finalquizcm->id,
        (int)$finalwritingcm->id,
        (int)$finalspeakingcm->id,
    ]);
    foreach ($allcoursecmids as $cmid) {
        $criterion = completion_criteria_activity::fetch([
            'course' => $course->id,
            'moduleinstance' => $cmid,
        ]);
        $activitycm = $DB->get_record('course_modules', ['id' => $cmid], '*', MUST_EXIST);
        $historicalactivity = udo_english_a1_cm_has_historical_evidence($activitycm);
        $assert('A2 activity has a completion criterion or is held with historical evidence (' . $cmid . ')',
            (bool)$criterion || $historicalactivity);
    }

    return [
        'passed' => count(array_filter($checks)),
        'total' => count($checks),
        'questiontypes' => $typed,
        'checks' => $checks,
    ];
}

function udo_english_a2_build_course(): void {
    global $CFG, $DB, $USER, $PAGE;

    require_once($CFG->dirroot . '/course/lib.php');
    require_once($CFG->dirroot . '/course/modlib.php');
    require_once($CFG->dirroot . '/lib/gradelib.php');
    require_once($CFG->dirroot . '/mod/quiz/lib.php');
    require_once($CFG->dirroot . '/mod/quiz/locallib.php');

    if (!function_exists('udo_english_a1_build_one_quiz')
            || !function_exists('udo_english_a1_ensure_open_assignment')
            || !function_exists('udo_english_a1_ensure_final_skill_assignment')) {
        throw new coding_exception('Shared A1 Moodle assessment helpers are not available for A2 build.');
    }

    $languagecategory = $DB->get_record('course_categories', ['idnumber' => 'UDO-ENG'], 'id', MUST_EXIST);
    $a2categoryid = udo_english_ensure_category(
        'Nivel A2',
        (int)$languagecategory->id,
        'UDO-ENG-A2',
        'Curso piloto A2: seis unidades sobre experiencias, planes, viajes, salud, trabajo y experiencias de vida. Pendiente de recepción y aprobación del expediente académico oficial.'
    );

    $course = $DB->get_record('course', ['idnumber' => 'UDO-ENG-A2'], '*', IGNORE_MISSING);
    $createdcourse = false;
    if (!$course) {
        $course = create_course((object)[
            'category' => $a2categoryid,
            'fullname' => 'Inglés A2 — Experiencias y gestiones (piloto)',
            'shortname' => 'UDO-ENG-A2',
            'idnumber' => 'UDO-ENG-A2',
            'summary' => '<p>Curso piloto de autoestudio para desarrollar recursos de inglés A2. Incluye seis unidades de 35–40 minutos, audios de práctica sintéticos, seis cuestionarios, seis entregas Writing con rúbricas y seis páginas de Speaking autónomo sin subir grabaciones.</p>'
                . '<p>La evaluación oral final se entrega como un único archivo de audio y recibe revisión docente asincrónica mediante rúbrica; la carga por sí sola no aprueba. Las rúbricas y umbrales son provisionales; la recepción de los paquetes fuente oficiales A2 y su aprobación académica siguen pendientes. No se emiten certificados ni se declara acreditación MCER, IELTS o TOEFL.</p>',
            'summaryformat' => FORMAT_HTML,
            'format' => 'topics',
            'numsections' => 7,
            'visible' => 1,
            'enablecompletion' => 1,
            'showcompletionconditions' => 1,
        ]);
        $createdcourse = true;
    } else {
        $changed = false;
        foreach (['category' => $a2categoryid, 'visible' => 1, 'enablecompletion' => 1] as $field => $value) {
            if ((int)$course->{$field} !== (int)$value) {
                $course->{$field} = $value;
                $changed = true;
            }
        }
        if ($changed) {
            $course->timemodified = time();
            $DB->update_record('course', $course);
        }
    }
    $course = get_course($course->id);
    udo_english_a1_open_update_course_summary_copy($course, [
        'La prueba de logro combina un cuestionario objetivo, una producción escrita y una observación oral docente.'
            => 'La evaluación oral final se entrega como un único archivo de audio y recibe revisión docente asincrónica mediante rúbrica; la carga por sí sola no aprueba.',
    ]);
    course_create_sections_if_missing($course->id, [1, 2, 3, 4, 5, 6, 7]);

    // Enrol the site administrator in this private pilot as a student for a
    // genuine learner-role walkthrough. This does not enable public enrolment.
    $a2admin = $DB->get_record('user', [
        'username' => 'admin',
        'deleted' => 0,
    ], '*', IGNORE_MISSING);
    $a2studentroleid = $DB->get_field('role', 'id', ['shortname' => 'student'], IGNORE_MISSING);
    $a2adminenrolled = false;

    if ($a2admin && $a2studentroleid) {
        $manualplugin = enrol_get_plugin('manual');
        if ($manualplugin && enrol_is_enabled('manual')) {
            $manualinstance = $DB->get_record('enrol', [
                'courseid' => $course->id,
                'enrol' => 'manual',
            ], '*', IGNORE_MISSING);

            if (!$manualinstance) {
                $manualid = $manualplugin->add_instance($course, [
                    'status' => ENROL_INSTANCE_ENABLED,
                    'roleid' => $a2studentroleid,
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
                $USER = $a2admin;
                try {
                    $manualplugin->enrol_user(
                        $manualinstance,
                        $a2admin->id,
                        $a2studentroleid,
                        0,
                        0,
                        ENROL_USER_ACTIVE
                    );
                    $a2adminenrolled = true;
                } catch (Throwable $e) {
                    mtrace('udo: unable to enrol admin in A2 pilot: ' . $e->getMessage());
                } finally {
                    $USER = $previoususer;
                }
            }
        }
    }


    $pages = udo_english_a2_unit_pages();
    $sectionupdates = 0;
    $pagescreated = 0;
    $previoususer = $USER;
    $USER = get_admin();
    try {
        foreach ($pages as $sectionnumber => $page) {
            $section = $DB->get_record('course_sections', [
                'course' => $course->id,
                'section' => $sectionnumber,
            ], '*', MUST_EXIST);
            if (trim((string)$section->name) === ''
                    || ($sectionnumber === 0 && $section->name === 'General')) {
                $section->name = $page['section'];
                $section->summary = '<p>' . s($page['intro']) . '</p>';
                $section->summaryformat = FORMAT_HTML;
                $section->timemodified = time();
                $DB->update_record('course_sections', $section);
                $sectionupdates++;
            }
            if (udo_english_a2_ensure_page($course, (int)$sectionnumber, $page)) {
                $pagescreated++;
            }
        }
    } finally {
        $USER = $previoususer;
    }

    $audio = udo_english_a2_attach_unit_audio($course);

    $writingtasks = udo_english_a2_writing_tasks();
    $speakingtasks = udo_english_a2_speaking_pages();
    $writingcmids = [];
    $speakingpagescreated = 0;
    $assignmentscreated = 0;
    $rubricscreated = 0;

    foreach ($writingtasks as $unit => $task) {
        $writingcmids[$unit] = udo_english_a1_ensure_open_assignment(
            $course,
            $unit,
            $unit,
            $task,
            'writing',
            $assignmentscreated,
            $rubricscreated,
            'A2'
        );
        if (udo_english_a2_ensure_speaking_practice($course, $unit, $speakingtasks[$unit])) {
            $speakingpagescreated++;
        }
    }

    $questionsets = udo_english_a2_question_sets();
    $quizcmids = [];
    $previoususer = $USER;
    $USER = get_admin();
    try {
        foreach ($questionsets as $unit => $questions) {
            $idnumber = 'UDO-ENG-A2-Q-U' . sprintf('%02d', $unit);
            $quizinfo = udo_english_a1_build_one_quiz(
                $course,
                $unit,
                $idnumber,
                'Evaluación autocorregible — A2 Unidad ' . (6 + $unit),
                '<p>Responde las 12 preguntas después de estudiar la lección. Tienes intentos ilimitados para practicar. La referencia formativa del curso es 70%; la calificación registra progreso, no una certificación ni una decisión institucional sobre nivel MCER.</p>',
                $questions,
                70
            );
            if ((int)$quizinfo['questions'] !== 12) {
                throw new coding_exception('A2 unit ' . (6 + $unit) . ' quiz has ' . $quizinfo['questions'] . ' questions; expected 12.');
            }
            $quizcmids[$unit] = (int)$quizinfo['cmid'];
            mtrace('udo: A2 unit ' . (6 + $unit) . ' assessment ready; questions=' . $quizinfo['questions'] . '; pass=70% formative.');
        }

        foreach ($writingtasks as $unit => $task) {
            if ($unit > 1) {
                $pagecm = $DB->get_record('course_modules', [
                    'course' => $course->id,
                    'idnumber' => 'UDO-ENG-A2-U' . sprintf('%02d', $unit),
                ], 'id', MUST_EXIST);
                udo_english_a1_apply_completion_restriction((int)$pagecm->id, [
                    $quizcmids[$unit - 1],
                    $writingcmids[$unit - 1],
                ]);
                udo_english_a1_apply_completion_restriction($quizcmids[$unit], [
                    $quizcmids[$unit - 1],
                    $writingcmids[$unit - 1],
                ]);
            }
            udo_english_a1_apply_completion_restriction($writingcmids[$unit], [$quizcmids[$unit]]);
        }

        $finalquestions = udo_english_a2_final_questions();
        $finalquizinfo = udo_english_a1_build_one_quiz(
            $course,
            7,
            'UDO-ENG-A2-Q-ACHIEVEMENT',
            'Prueba de logro A2 — Listening, Reading y Language',
            '<p>Prueba de logro piloto: 5 preguntas de Listening, 5 de Reading y 5 de uso del idioma. Tiempo de referencia: 20 minutos. El audio está en la pregunta 1 y la lectura en la pregunta 6. La actividad de Writing y la evaluación oral final se completan en actividades separadas; Speaking se entrega como audio y recibe revisión docente asincrónica.</p><p>El cuestionario permite intentos de práctica. Su finalización registra que se realizó la prueba, no una aprobación automática del nivel A2.</p>',
            $finalquestions,
            null,
            0
        );
        if ((int)$finalquizinfo['questions'] !== 15) {
            throw new coding_exception('A2 achievement quiz must have 15 questions.');
        }
        $finalquiz = $DB->get_record('quiz', ['id' => $finalquizinfo['quizid']], '*', MUST_EXIST);
        $finalquiz->name = 'Práctica objetiva A2 provisional — pendiente del acumulativo fuente';
        $finalquiz->intro = '<p><strong>PRÁCTICA OBJETIVA A2 PROVISIONAL — NO ES EL ACUMULATIVO FUENTE.</strong> Este cuestionario contiene 15 preguntas. El paquete curricular define una prueba acumulativa de 60 preguntas y dos tareas de escritura diferenciadas. Listening y Speaking pertenecen a una fase posterior y no pueden darse por demostrados mediante un audio sintético o una página de auto-práctica.</p><p>Este bloque sirve como práctica escrita; no es una prueba estandarizada de dominio integral A2. La calificación docente de las tareas abiertas y la aprobación académica siguen siendo obligatorias.</p>';
        $finalquiz->introformat = FORMAT_HTML;
        $objectiveattemptcount = $DB->count_records('quiz_attempts', ['quiz' => $finalquiz->id]);
        if ($objectiveattemptcount === 0) {
            $finalquiz->timelimit = 20 * 60;
            $finalquiz->questionsperpage = 0;
        } else if ((int)$finalquiz->timelimit !== 20 * 60 || (int)$finalquiz->questionsperpage !== 0) {
            mtrace('udo: A2 objective quiz timing/pagination preserved because historical attempts exist.');
        }
        $finalquiz->timemodified = time();
        $DB->update_record('quiz', $finalquiz);

        $firstquestion = $DB->get_record_sql(
            "SELECT q.* FROM {question} q
              JOIN {question_versions} qv ON qv.questionid = q.id
              JOIN {question_bank_entries} qbe ON qbe.id = qv.questionbankentryid
             WHERE qbe.questioncategoryid = :categoryid AND qv.version = 1 AND q.name = :questionname",
            ['categoryid' => $finalquizinfo['categoryid'], 'questionname' => 'UDO-ENG-A2-Q-ACHIEVEMENT_Q01'],
            MUST_EXIST
        );
        $sixthquestion = $DB->get_record_sql(
            "SELECT q.* FROM {question} q
              JOIN {question_versions} qv ON qv.questionid = q.id
              JOIN {question_bank_entries} qbe ON qbe.id = qv.questionbankentryid
             WHERE qbe.questioncategoryid = :categoryid AND qv.version = 1 AND q.name = :questionname",
            ['categoryid' => $finalquizinfo['categoryid'], 'questionname' => 'UDO-ENG-A2-Q-ACHIEVEMENT_Q06'],
            MUST_EXIST
        );
        udo_english_a2_attach_final_audio((int)$finalquizinfo['cmid'], (int)$firstquestion->id);
        udo_english_a2_attach_final_reading((int)$finalquizinfo['cmid'], (int)$sixthquestion->id);
        $eleventhquestion = $DB->get_record_sql(
            "SELECT q.* FROM {question} q
              JOIN {question_versions} qv ON qv.questionid = q.id
              JOIN {question_bank_entries} qbe ON qbe.id = qv.questionbankentryid
             WHERE qbe.questioncategoryid = :categoryid AND qv.version = 1 AND q.name = :questionname",
            ['categoryid' => $finalquizinfo['categoryid'], 'questionname' => 'UDO-ENG-A2-Q-ACHIEVEMENT_Q11'],
            MUST_EXIST
        );
        udo_english_a2_attach_final_language_heading((int)$finalquizinfo['cmid'], (int)$eleventhquestion->id);

        $coreprerequisites = array_merge(array_values($quizcmids), array_values($writingcmids));
        udo_english_a1_apply_completion_restriction((int)$finalquizinfo['cmid'], $coreprerequisites);

        $finalwriting = udo_english_a1_ensure_final_skill_assignment(
            $course,
            7,
            'writing',
            'UDO-ENG-A2-FINAL-WRITING',
            'Writing — Prueba de logro A2',
            '<h2>Writing — A2 achievement task</h2><p><strong>Tiempo de referencia:</strong> 15 minutos. Escribe un correo de 60–80 palabras a un amigo contando un viaje o una experiencia reciente. Incluye cuándo ocurrió, dónde fuiste, qué hiciste, una comparación y una pregunta sobre un próximo plan.</p><p>Usa pasado simple, al menos una frase con present perfect o going to y conectores sencillos (first, then, because, but). Entrega el texto en el editor en línea. El docente calificará con la rúbrica A2 piloto y dejará comentarios. No adjuntes archivos.</p><p>La rúbrica es formativa y no constituye una certificación MCER oficial.</p>',
            'A2'
        );
        udo_english_a1_apply_completion_restriction(
            (int)$finalwriting['cmid'],
            array_merge($coreprerequisites, [(int)$finalquizinfo['cmid']])
        );

        $finalspeaking = udo_english_a1_ensure_final_skill_assignment(
            $course,
            7,
            'speaking',
            'UDO-ENG-A2-FINAL-SPEAKING',
            'Speaking — Prueba oral A2 (audio asincrónico)',
            '<h2>Speaking — A2 asynchronous audio assessment</h2><p><strong>Tiempo de referencia:</strong> 2 minutos. Graba un solo archivo de audio en inglés: cuenta un viaje o una experiencia que hayas tenido. Explica cuándo ocurrió, dónde fuiste, qué hiciste, con quién estabas y cómo te sentiste. Después responde en la misma grabación: Have you ever had a similar experience? What would you like to do differently next time?</p><p>Usa pasado simple, present perfect, comparativos y conectores básicos. Puedes usar nombres y detalles ficticios. El docente escuchará el archivo después de la entrega y aplicará la rúbrica A2 en Moodle; no necesitas conectarte en directo.</p><p>Entrega solo audio en formato MP3, M4A u OGG de máximo 10 MB; Moodle puede mostrar un límite menor según la configuración del sitio. No envíes video, transcripciones ni datos personales sensibles. Subir el archivo no concede aprobación automática. La rúbrica es un instrumento piloto y no constituye un certificado oficial.</p>',
            'A2'
        );
        udo_english_a1_apply_completion_restriction(
            (int)$finalspeaking['cmid'],
            array_merge($coreprerequisites, [(int)$finalquizinfo['cmid'], (int)$finalwriting['cmid']])
        );

        $allcriteria = array_merge(
            array_values($quizcmids),
            array_values($writingcmids),
            [(int)$finalquizinfo['cmid'], (int)$finalwriting['cmid'], (int)$finalspeaking['cmid']]
        );
        $criteriaadded = udo_english_a1_add_final_completion_criteria($course, $allcriteria);
        $verification = udo_english_a2_verify_integrity($course, [
            'categoryid' => (int)$finalquizinfo['categoryid'],
        ]);
        mtrace('udo: A2 integrity checks passed=' . $verification['passed']
            . '/' . $verification['total'] . '; qtypes=' . json_encode($verification['questiontypes']));
    } finally {
        $USER = $previoususer;
    }

    rebuild_course_cache($course->id, true);
    mtrace('udo: A2 pilot course ' . ($createdcourse ? 'created' : 'ensured')
        . '; courseid=' . $course->id
        . '; lesson pages created=' . $pagescreated
        . '; audio files created=' . $audio['created']
        . '; pages updated with audio=' . $audio['updated']
        . '; audio skipped=' . $audio['skipped']
        . '; unit Writing assignments created=' . $assignmentscreated
        . '; A2 rubrics created=' . $rubricscreated
        . '; Speaking practice pages created=' . $speakingpagescreated
        . '; 6 unit quizzes x 12 questions; final objective quiz=15 questions'
        . '; final Writing cmid=' . $finalwriting['cmid']
        . '; final Speaking cmid=' . $finalspeaking['cmid']
        . '; course completion criteria=' . count($allcriteria)
        . '; new criteria=' . $criteriaadded
        . '; admin enrolled as student=' . ($a2adminenrolled ? 'yes' : 'no')
        . '; integrity checks=' . $verification['passed'] . '/' . $verification['total']
        . '; provisional pilot; no certificate issued.');
}
