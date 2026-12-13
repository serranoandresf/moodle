<?php
// B1 pilot course builder. It reuses the version-tested Moodle quiz, assignment,
// rubric and completion helpers shared with A1. All materials remain formative;
// this file does not issue certificates or claim externally validated CEFR results.

function udo_english_b1_unit_pages(): array {
    return [
        0 => [
            'section'=>'Guía de estudio y ruta B1','idnumber'=>'UDO-ENG-B1-GUIDE',
            'name'=>'Guía de estudio — Inglés B1','intro'=>'Ruta intermedia: expresar ideas, narrar, analizar información y comunicar opiniones.',
            'html'=> <<<'HTML'
<h2>Bienvenido al nivel B1 — Inglés independiente</h2>
<p>En B1 pasarás de comunicar necesidades y experiencias sencillas a explicar razones, narrar recuerdos, describir tendencias, expresar opiniones y entender información presentada en conversaciones, textos y procesos.</p>
<ol><li><strong>Unit 13 — Studying and learning:</strong> present perfect y past simple; for, since, just, yet y still.</li><li><strong>Unit 14 — Memories and childhood:</strong> past continuous, used to, when y while.</li><li><strong>Unit 15 — Technology and trends:</strong> first conditional, unless, may/might y descripción de tendencias.</li><li><strong>Unit 16 — Problems and opinions:</strong> second conditional, opiniones justificadas y ensayos.</li><li><strong>Unit 17 — How things are made:</strong> voz pasiva y descripción de procesos.</li><li><strong>Unit 18 — News and society:</strong> reported speech, say/tell y relative clauses.</li></ol>
<h3>Cómo estudiar</h3><ol><li>Repasa la unidad anterior y estudia los objetivos, vocabulario y gramática.</li><li>Escucha el diálogo, identifica datos y repite frases para trabajar ritmo e inteligibilidad.</li><li>Lee el texto modelo y resuelve los ejercicios antes de revisar las explicaciones.</li><li>Completa el cuestionario y vuelve a estudiar los puntos débiles.</li><li>Entrega el Writing y practica Speaking con las consignas de cada unidad.</li></ol>
<h3>Resultados esperados</h3><p>Al terminar podrás sostener conversaciones breves sobre temas conocidos, justificar una opinión, narrar recuerdos, describir tendencias y procesos, resumir información y escribir mensajes y ensayos cortos con estructura clara. Las últimas unidades introducen tareas de IELTS y TOEFL.</p>
<h3>Evaluación y alcance</h3><p>Las seis pruebas de unidad tienen una referencia formativa del 70%. La prueba de logro combina Listening, Reading y uso del idioma en el cuestionario, Writing mediante texto y Speaking mediante un archivo de audio revisado por un docente de forma asincrónica. Las rúbricas son instrumentos piloto y deben ser aprobadas y calibradas por coordinación académica antes de usarse como decisión formal de nivel. Este curso no emite certificados ni garantiza puntuaciones IELTS/TOEFL.</p>
HTML
        ],
        1 => [
            'section'=>'B1.1 — Studying and learning','idnumber'=>'UDO-ENG-B1-U01',
            'name'=>'Unidad 13 — Studying and learning','intro'=>'Present perfect frente a past simple; for, since, just, yet y still.',
            'html'=> <<<'HTML'
<h2>Unit 13 — Studying and learning</h2><p><strong>Tiempo guiado:</strong> 35 minutos. <strong>Destrezas:</strong> Listening, Reading, Writing y Speaking.</p>
<h3>Objetivos</h3><ul><li>Distinguir present perfect y past simple.</li><li>Usar for, since, just, yet y still.</li><li>Completar un formulario con nombres, fechas, horas y precios escuchados.</li><li>Responder preguntas sobre estudios y progreso.</li></ul>
<h3>Vocabulario académico</h3><table><thead><tr><th>English</th><th>Español</th><th>Collocation</th></tr></thead><tbody><tr><td>degree / graduate</td><td>título / graduarse</td><td>get a degree; graduate from university</td></tr><tr><td>subject / lecture</td><td>asignatura / clase magistral</td><td>favourite subject; attend a lecture</td></tr><tr><td>assignment / deadline</td><td>trabajo / fecha límite</td><td>hand in an assignment; meet a deadline</td></tr><tr><td>scholarship / tutor</td><td>beca / tutor</td><td>apply for a scholarship; a private tutor</td></tr><tr><td>research / knowledge</td><td>investigación / conocimiento</td><td>carry out research; general knowledge</td></tr><tr><td>progress / improve</td><td>progreso / mejorar</td><td>make progress; improve your skills</td></tr></tbody></table>
<h3>Grammar — Present perfect or past simple?</h3><table><thead><tr><th>Present perfect</th><th>Past simple</th></tr></thead><tbody><tr><td>Experiencia sin fecha: Have you ever failed an exam?</td><td>Detalle con fecha: I failed one in 2023.</td></tr><tr><td>Periodo que continúa: I have written two essays this week.</td><td>Momento terminado: I finished the essay yesterday.</td></tr><tr><td>Inicio hasta hoy: She has studied here since 2020.</td><td>Acción terminada: She graduated in 2024.</td></tr></tbody></table>
<p><strong>For</strong> indica duración (<em>for three years</em>); <strong>since</strong> señala el inicio (<em>since September</em>). <strong>Just</strong> = hace poco; <strong>yet</strong> va al final de preguntas y negativas; <strong>still</strong> indica que algo continúa: <em>He still hasn't finished.</em></p>
<h3>Listening dialogue — Joining an evening course</h3><blockquote><p><strong>A:</strong> Good morning, Greenfield Language Centre. How can I help you?<br><strong>B:</strong> I'd like to join the evening writing course. I have studied English for three years, but I haven't written many essays yet.<br><strong>A:</strong> Can I take your surname?<br><strong>B:</strong> It's Ortega. O-R-T-E-G-A.<br><strong>A:</strong> The course is on Tuesday evenings at half past six. It starts on the twelfth of October.<br><strong>B:</strong> How much is it?<br><strong>A:</strong> One hundred and eighty pounds for ten weeks.<br><strong>B:</strong> I'll pay on the first day, thank you.</p></blockquote>
<h3>Reading — Tomás's first year</h3><blockquote><p>Tomás has been a student at Northfield University since September. He chose Environmental Science because he has always loved nature. In his first month he attended twelve lectures and wrote his first essay. It was not easy: he failed his first quiz, but his tutor helped him and his grades have improved. He hasn't joined any clubs yet, although he is planning to join the hiking club. He lives on campus with two classmates.</p></blockquote>
<h3>Exam focus</h3><p>Antes de escuchar un formulario, mira qué tipo de dato falta: nombre, cifra, fecha o día. Escribe el apellido letra por letra. Para Listen and Repeat conserva el orden, las palabras y el ritmo de la frase.</p>
<h3>Practice</h3><ol><li>Correct: I live here since 2020.</li><li>Complete: I have studied English ___ three years.</li><li>Complete: She ___ (graduate) last June.</li><li>Write two sentences about what you have done this week and one thing you haven't done yet.</li></ol><p><strong>Respuestas:</strong> I have lived here since 2020; for; graduated.</p>
HTML
        ],
        2 => [
            'section'=>'B1.2 — Memories and childhood','idnumber'=>'UDO-ENG-B1-U02',
            'name'=>'Unidad 14 — Memories and childhood','intro'=>'Past continuous, used to, when y while; narrar recuerdos.',
            'html'=> <<<'HTML'
<h2>Unit 14 — Memories and childhood</h2><p><strong>Tiempo guiado:</strong> 35 minutos. <strong>Destrezas:</strong> Listening, Reading, Writing y Speaking.</p>
<h3>Objetivos</h3><ul><li>Describir acciones en progreso en el pasado con was/were + -ing.</li><li>Hablar de hábitos pasados con used to.</li><li>Unir acciones con when y while.</li><li>Desarrollar una narración oral de 1–2 minutos sobre un recuerdo.</li></ul>
<h3>Vocabulario</h3><table><thead><tr><th>English</th><th>Español</th><th>Example</th></tr></thead><tbody><tr><td>childhood / memory</td><td>infancia / recuerdo</td><td>a childhood memory; feel nostalgic</td></tr><tr><td>neighbourhood / countryside</td><td>barrio / campo</td><td>a quiet neighbourhood</td></tr><tr><td>strict / shy / curious</td><td>estricto / tímido / curioso</td><td>a strict teacher; a curious child</td></tr><tr><td>relative / generation</td><td>pariente / generación</td><td>a close relative; older generation</td></tr><tr><td>grow up / bring up</td><td>crecer / criar</td><td>grow up in Cali; bring up a child</td></tr><tr><td>look after / get along with</td><td>cuidar / llevarse bien</td><td>look after children; get along with cousins</td></tr></tbody></table>
<h3>Grammar — Past continuous and used to</h3><table><thead><tr><th>Structure</th><th>Example</th></tr></thead><tbody><tr><td>was/were + -ing</td><td>I was playing football. They were walking home.</td></tr><tr><td>Negative</td><td>She wasn't sleeping. We weren't watching TV.</td></tr><tr><td>Question</td><td>Were you studying? What was he doing?</td></tr><tr><td>used to + base verb</td><td>I used to live in a village.</td></tr><tr><td>didn't use to / Did…use to?</td><td>We didn't use to have a car. Did you use to play outside?</td></tr></tbody></table>
<p>Usa <em>when + past simple</em> para la acción corta y <em>while + past continuous</em> para la acción larga: <em>I was walking home when it started to rain.</em> Después de did/didn't escribe <strong>use to</strong>, sin -d. No confundas <em>used to</em> (hábito pasado) con <em>be used to</em> (estar acostumbrado).</p>
<!-- UDO_B1_U14_AUDIO_TRANSCRIPT_V1 --><h3>Listening — Growing up in a fishing village</h3><blockquote><p>Today I'd like to tell you about my childhood in a small fishing village on the coast. When I was a child, I used to get up very early because my father worked on a boat. Every morning my mother used to make fresh bread while we were washing our faces. After school we didn't use to watch television. There was only one in the whole village, in the cafe. Instead, we played football on the beach. One evening, while we were playing, a storm came suddenly, and everybody ran home. My grandmother still lives there, and I visit her every summer.</p></blockquote>
<h3>Reading — My first bicycle</h3><blockquote><p>When I was seven, I used to ride my cousin's old bicycle because I didn't have my own. One Saturday, while I was riding down the hill near my grandparents' house, I lost control and fell into a bush. I wasn't hurt, but the bicycle was damaged. My grandfather was working in the garden when it happened. He didn't shout; he laughed and said that every cyclist falls once. The next week he bought me a red bicycle. I still remember how happy I was, and I still keep it in his garage.</p></blockquote>
<h3>Speaking — IELTS Part 2</h3><p>Organiza una tarjeta de tema así: dónde y cuándo ocurrió → quién estaba contigo → qué pasó → por qué lo recuerdas. Prepara cinco palabras clave, no un texto memorizado.</p>
<h3>Practice</h3><ol><li>I ___ TV when the phone rang. (watch)</li><li>We ___ live in a small flat, but now we have a house.</li><li>While she ___ (cook), the lights went out.</li><li>Write three sentences about habits you used to have.</li></ol><p><strong>Respuestas:</strong> was watching; used to; was cooking.</p>
HTML
        ],
        3 => [
            'section'=>'B1.3 — Technology and trends','idnumber'=>'UDO-ENG-B1-U03',
            'name'=>'Unidad 15 — Technology and trends','intro'=>'First conditional, unless, may/might y lenguaje para tendencias.',
            'html'=> <<<'HTML'
<h2>Unit 15 — Technology and trends</h2><p><strong>Tiempo guiado:</strong> 35 minutos. <strong>Destrezas:</strong> Listening, Reading, Writing y Speaking.</p>
<h3>Objetivos</h3><ul><li>Expresar consecuencias futuras con first conditional.</li><li>Usar unless y may/might para condiciones y posibilidades.</li><li>Hablar de dispositivos, privacidad y tendencias tecnológicas.</li><li>Describir subidas, bajadas y estabilidad en un gráfico sencillo.</li></ul>
<h3>Vocabulario</h3><table><thead><tr><th>English</th><th>Español</th><th>Collocation</th></tr></thead><tbody><tr><td>device / download / install</td><td>dispositivo / descargar / instalar</td><td>mobile device; download a file; install software</td></tr><tr><td>website / password / screen</td><td>sitio web / contraseña / pantalla</td><td>visit a website; forget a password</td></tr><tr><td>battery / connection / privacy</td><td>batería / conexión / privacidad</td><td>run out of battery; reliable connection</td></tr><tr><td>update / reliable / addicted</td><td>actualizar / confiable / adicto</td><td>software update; addicted to a phone</td></tr><tr><td>rise / drop / double</td><td>subir / caer / duplicarse</td><td>rise sharply; drop gradually; double in five years</td></tr><tr><td>gradually / sharply / remain stable</td><td>gradualmente / bruscamente / mantenerse</td><td>increase gradually; fall sharply</td></tr></tbody></table>
<h3>Grammar — First conditional and possibility</h3><p><strong>If + present simple, will + base verb:</strong> <em>If you update the app, it will work.</em> Con <em>unless</em> (= if not): <em>The app won't work unless you update it.</em> <em>May/might + base verb</em> expresa posibilidad. Nunca uses will inmediatamente después de if en este patrón.</p>
<h3>Listening — A phone problem</h3><blockquote><p><strong>A:</strong> My phone keeps switching off. The battery is at five per cent.<br><strong>B:</strong> If you plug it in for an hour, it will probably work.<br><strong>A:</strong> I did that yesterday, but it died again.<br><strong>B:</strong> You may need a new battery. If it's still under guarantee, the shop will fix it for free.<br><strong>A:</strong> I bought it eight months ago. I'll take it to the shop tomorrow, unless it rains heavily.</p></blockquote>
<h3>Reading — Living online</h3><blockquote><p>A recent survey in a small town found that 70 per cent of teenagers check their phones within ten minutes of waking up. Experts warn that if young people sleep with their phones beside the bed, they will sleep less. However, technology also has clear advantages. If you have a reliable connection, you can study online or talk to relatives abroad. Some schools have introduced phone-free hours, and teachers report that students concentrate better. The experts suggest that families agree on simple rules, such as switching off devices at dinner.</p></blockquote>
<h3>Describing trends</h3><table><thead><tr><th>Trend</th><th>Language</th><th>Example</th></tr></thead><tbody><tr><td>Upward</td><td>rise, increase, go up</td><td>Smartphone ownership rose sharply.</td></tr><tr><td>Downward</td><td>drop, fall, decrease</td><td>Computer ownership fell gradually.</td></tr><tr><td>No change</td><td>remain stable, stay the same</td><td>The figure remained stable.</td></tr><tr><td>Twice as much</td><td>double</td><td>The number doubled in five years.</td></tr></tbody></table><p>Un gráfico breve se describe con introducción, resumen general (overall) y dos frases con datos. Usa únicamente las cifras mostradas en la fuente.</p>
<!-- UDO_B1_U15_FICTIONAL_DATASET_V1 -->
<h3>Fictional dataset — Technology use in a local survey</h3>
<p><strong>Datos completamente ficticios para práctica lingüística; no representan estadísticas nacionales ni una encuesta real.</strong> Share of surveyed households (%):</p>
<table><thead><tr><th>Technology</th><th>2010</th><th>2015</th><th>2020</th><th>2025</th></tr></thead><tbody>
<tr><td>Computer ownership</td><td>55</td><td>52</td><td>48</td><td>45</td></tr>
<tr><td>Smartphone ownership</td><td>20</td><td>45</td><td>70</td><td>85</td></tr>
<tr><td>Regular online study</td><td>10</td><td>25</td><td>40</td><td>60</td></tr>
</tbody></table>
<p>Describe the overall trends, compare at least two technologies and include at least three accurate figures. Remember that these figures are fictional classroom data.</p>
<h3>Practice</h3><ol><li>If you ___ (not charge) your phone, it will die.</li><li>I won't go ___ you come with me. (unless / if)</li><li>The number rose from 20 to 40. It ___ in five years.</li><li>Write one sentence with may and one with first conditional.</li></ol><p><strong>Respuestas:</strong> don't charge; unless; doubled.</p>
HTML
        ],
        4 => [
            'section'=>'B1.4 — Problems and opinions','idnumber'=>'UDO-ENG-B1-U04',
            'name'=>'Unidad 16 — Problems and opinions','intro'=>'Second conditional, opiniones justificadas y estructura de ensayo.',
            'html'=> <<<'HTML'
<h2>Unit 16 — Problems and opinions</h2><p><strong>Tiempo guiado:</strong> 35 minutos. <strong>Destrezas:</strong> Listening, Reading, Writing y Speaking.</p>
<h3>Objetivos</h3><ul><li>Hablar de situaciones imaginarias con second conditional.</li><li>Dar una opinión y justificarla con razones y ejemplos.</li><li>Organizar un ensayo de opinión en cuatro párrafos.</li><li>Distinguir Yes/No/Not Given de True/False/Not Given.</li></ul>
<h3>Vocabulario</h3><table><thead><tr><th>English</th><th>Español</th><th>Collocation</th></tr></thead><tbody><tr><td>pollution / waste / recycle</td><td>contaminación / residuos / reciclar</td><td>reduce pollution; household waste</td></tr><tr><td>energy / climate / damage</td><td>energía / clima / dañar</td><td>solar energy; climate change</td></tr><tr><td>protect / plastic / solution</td><td>proteger / plástico / solución</td><td>protect forests; single-use plastic</td></tr><tr><td>government / citizen</td><td>gobierno / ciudadano</td><td>local government; every citizen can help</td></tr><tr><td>advantage / disadvantage</td><td>ventaja / desventaja</td><td>a major advantage</td></tr><tr><td>cut down on / run out of</td><td>reducir / quedarse sin</td><td>cut down on plastic; run out of water</td></tr></tbody></table>
<h3>Grammar — Second conditional</h3><p><strong>If + past simple, would + base verb</strong> para situaciones imaginarias: <em>If I had more money, I would buy an electric car.</em> Con be se prefiere <em>were</em>: <em>If I were you, I would recycle more.</em> No uses would dentro de la cláusula con if.</p><p>Compara: <em>If I win the lottery, I will travel</em> (posible) y <em>If I won the lottery, I would travel</em> (imaginario).</p>
<!-- UDO_B1_U16_AUDIO_TRANSCRIPT_V1 --><h3>Listening — If I were mayor</h3><blockquote><p><strong>A:</strong> What would you do if you were the mayor?<br><strong>B:</strong> I would build more bike lanes. If people could cycle safely, they wouldn't need cars.<br><strong>A:</strong> I would ban cars in the city centre on Sundays.<br><strong>B:</strong> That might be difficult. Shop owners would complain.<br><strong>A:</strong> But the air would be cleaner, and families would have more space to walk.<br><strong>B:</strong> Let's use both ideas. We can start the talk with the bike lanes.</p></blockquote>
<h3>Reading — The bag rule</h3><blockquote><p>Last year, the city of Marlow stopped shops from giving away free plastic bags. At first I thought it was silly, but I have changed my mind. In my opinion, the new rule has made people think about waste. If everybody brought a cloth bag, we would use far fewer plastic ones. Bags are not the only problem: factories also cause pollution, and the government should act there too. However, I don't believe we can wait for others. If each citizen did a little, the result would be big.</p></blockquote>
<h3>Essay structure</h3><ol><li>Introduction: paraphrase the question and state your opinion.</li><li>Reason 1: develop an idea and add an example.</li><li>Reason 2 or other side: present another idea or a counterargument.</li><li>Conclusion: summarise and restate your position.</li></ol><p>Useful links: <em>In my opinion, First of all, For example, On the other hand, As a result, In conclusion.</em></p>
<h3>Practice</h3><ol><li>If I ___ (be) you, I would talk to the teacher.</li><li>If we ___ (have) more time, we would recycle more.</li><li>Choose: If I win / won the lottery, I would travel.</li><li>Write one opinion with a reason and one hypothetical solution.</li></ol><p><strong>Respuestas:</strong> were; had; won.</p>
HTML
        ],
        5 => [
            'section'=>'B1.5 — How things are made','idnumber'=>'UDO-ENG-B1-U05',
            'name'=>'Unidad 17 — How things are made','intro'=>'Passive voice en presente y pasado; procesos y secuencias.',
            'html'=> <<<'HTML'
<h2>Unit 17 — How things are made</h2><p><strong>Tiempo guiado:</strong> 35 minutos. <strong>Destrezas:</strong> Listening, Reading, Writing y Speaking.</p>
<h3>Objetivos</h3><ul><li>Formar la voz pasiva en presente y pasado.</li><li>Describir un proceso con first, then, next, after that y finally.</li><li>Seguir una charla y completar notas.</li><li>Escribir una descripción de proceso o una carta formal.</li></ul>
<h3>Vocabulario</h3><table><thead><tr><th>English</th><th>Español</th><th>Collocation</th></tr></thead><tbody><tr><td>produce / process / stage</td><td>producir / proceso / etapa</td><td>produce goods; a long process</td></tr><tr><td>harvest / roast / grind</td><td>cosechar / tostar / moler</td><td>harvest wheat; roast coffee</td></tr><tr><td>factory / machine / manufacture</td><td>fábrica / máquina / fabricar</td><td>factory worker; manufacture cars</td></tr><tr><td>material / raw / supply</td><td>material / en bruto / suministro</td><td>raw material; water supply</td></tr><tr><td>deliver / export / import</td><td>entregar / exportar / importar</td><td>deliver a parcel; export goods</td></tr><tr><td>carry out / turn into / afterwards</td><td>llevar a cabo / convertir / después</td><td>carry out a test; turn into</td></tr></tbody></table>
<h3>Grammar — Passive voice</h3><p>La pasiva se forma con <strong>be + past participle</strong> y se usa cuando importa la acción u objeto más que el agente.</p><table><thead><tr><th>Present</th><th>Past</th></tr></thead><tbody><tr><td>The beans are picked.</td><td>The beans were picked.</td></tr><tr><td>The cars aren't made here.</td><td>The bridge wasn't built in 1998.</td></tr><tr><td>Are the products packed?</td><td>Were the letters sent?</td></tr></tbody></table><p>Activa → pasiva: <em>Workers pick the beans</em> → <em>The beans are picked by workers</em>. El objeto pasa a ser sujeto. Usa by solo si el agente es importante.</p>
<h3>Process — How coffee is produced</h3><ol><li>The beans are picked by hand.</li><li>They are washed and dried in the sun.</li><li>They are roasted in large machines.</li><li>The roasted beans are ground.</li><li>The coffee is packed and sent to shops.</li></ol>
<!-- UDO_B1_U17_AUDIO_TRANSCRIPT_V1 --><h3>Listening — How glass is recycled</h3><blockquote><p>Today I'll explain how glass is recycled. First, bottles are collected from recycling points around the city. Then they are taken to a factory, where they are sorted by colour. Next, the bottles are washed and crushed into small pieces. After that, the pieces are melted in a very hot oven. Finally, the melted glass is shaped into new bottles, which are sent back to the shops. This process can be repeated many times, and it saves a lot of energy.</p></blockquote>
<h3>Reading — From cotton to T-shirt</h3><blockquote><p>Cotton is grown in warm countries. When the plants are ready, the cotton is harvested by large machines. In a factory, it is cleaned and made into thread. The thread is woven into cloth, and the cloth is dyed. Next, the cloth is cut and sewn into T-shirts. Finally, the T-shirts are packed in boxes and exported to shops around the world.</p></blockquote>
<h3>Exam focus</h3><p>Para un proceso, presenta el tema, resume el número de etapas y describe cada una en orden. En una carta formal usa <em>Dear Sir or Madam</em> y <em>Yours faithfully</em> cuando no conoces el nombre del destinatario.</p>
<h3>Practice</h3><ol><li>Coffee beans ___ in the sun. (dry)</li><li>The bridge ___ in 1998. (build, past passive)</li><li>Change to passive: Workers pick the beans.</li><li>Describe five stages using first, next and finally.</li></ol><p><strong>Respuestas:</strong> are dried; was built; The beans are picked by workers.</p>
HTML
        ],
        6 => [
            'section'=>'B1.6 — News and society','idnumber'=>'UDO-ENG-B1-U06',
            'name'=>'Unidad 18 — News and society','intro'=>'Reported speech, say/tell y relative clauses.',
            'html'=> <<<'HTML'
<h2>Unit 18 — News and society</h2><p><strong>Tiempo guiado:</strong> 40 minutos. <strong>Destrezas:</strong> Listening, Reading, Writing y Speaking.</p>
<h3>Objetivos</h3><ul><li>Contar lo que otras personas dijeron con reported speech básico.</li><li>Distinguir say y tell y aplicar el cambio de tiempos.</li><li>Usar who, which, that, where y whose en relative clauses.</li><li>Expresar opiniones sobre noticias, voluntariado y comunidad.</li></ul>
<h3>Vocabulario</h3><table><thead><tr><th>English</th><th>Español</th><th>Example</th></tr></thead><tbody><tr><td>claim / report / journalist</td><td>afirmar / reportar / periodista</td><td>make a claim; report an event</td></tr><tr><td>volunteer / charity / campaign</td><td>voluntario / organización benéfica / campaña</td><td>work as a volunteer; support a charity</td></tr><tr><td>community / neighbourhood / council</td><td>comunidad / barrio / concejo</td><td>community project; local council</td></tr><tr><td>event / interview / source</td><td>evento / entrevista / fuente</td><td>cover an event; reliable source</td></tr><tr><td>announce / explain / suggest</td><td>anunciar / explicar / sugerir</td><td>announce a plan; suggest an idea</td></tr></tbody></table>
<h3>Grammar — Reported speech and relative clauses</h3><p>Cuando contamos algo que alguien dijo en el pasado, los tiempos suelen retroceder: <em>am/is → was</em>, <em>will → would</em>, <em>can → could</em>, <em>present continuous → past continuous</em>. <strong>Say</strong> no lleva persona directamente: <em>She said that…</em>; <strong>tell</strong> sí: <em>She told me that…</em>.</p><table><thead><tr><th>Direct speech</th><th>Reported speech</th></tr></thead><tbody><tr><td>“I am tired.”</td><td>She said that she was tired.</td></tr><tr><td>“I will call you.”</td><td>He said that he would call me.</td></tr><tr><td>“I can swim.”</td><td>He said that he could swim.</td></tr></tbody></table><p>Relative clauses: <em>who</em> para personas; <em>which/that</em> para cosas; <em>where</em> para lugares; <em>whose</em> para posesión.</p>
<!-- UDO_B1_U18_AUDIO_TRANSCRIPT_V1 --><h3>Listening — A youth centre</h3><blockquote><p><strong>Journalist:</strong> The mayor said that the new youth centre would open in March.<br><strong>Volunteer:</strong> We needed people to teach music and help with homework.<br><strong>Journalist:</strong> The building was still empty last month.<br><strong>Volunteer:</strong> Now the council has given a small grant. We will meet there on Saturday.<br><strong>Journalist:</strong> Who will use the centre?<br><strong>Volunteer:</strong> Families and young people who live in the neighbourhood.</p></blockquote>
<h3>Reading — A community project</h3><blockquote><p>A local group has opened a youth centre in an empty building. The mayor said that the centre would open in March, and the council provided a small grant. Volunteers, who live in the neighbourhood, teach music and help students with homework. A teenager who joined the project wants to study social work. The building, which was empty for years, is now used by families and young people.</p></blockquote>
<h3>Exam focus — IELTS Speaking Part 3 / TOEFL Take an Interview</h3><p>Responde con opinión, razón y ejemplo. Añade contraste: <em>However, On the other hand, Although…</em> En una entrevista encadenada contesta cada pregunta con 2–4 frases y desarrolla una idea.</p>
<h3>Practice</h3><ol><li>She said, “I am tired.” → She said that she ___ tired.</li><li>He ___ me that he was busy. (said/told)</li><li>The man ___ lives next door is a journalist. (who/where)</li><li>Write two reported statements and one relative clause.</li></ol><p><strong>Respuestas:</strong> was; told; who.</p>
HTML
        ],
    ];
}
function udo_english_b1_question_sets(): array {
    return [
        1 => [
            ["I ___ at this university since September.", ["study","studied","have studied","am studying"], 2, "Since September links the past with now."],
            ["My sister ___ from university in 2023.", ["has graduated","graduated","graduates","was graduating"], 1, "A finished year needs past simple."],
            ["Have you finished the assignment ___?", ["already","yet","since","ago"], 1, "Yet commonly appears at the end of questions."],
            ["He has worked here ___ five years.", ["since","for","during","ago"], 1, "For + duration."],
            ["The course begins on the twelfth of ______.", ["October"], 0, "The call says the course starts on the twelfth of October.", "shortanswer"],
            ["What time is the evening course?", ["5:30","6:00","6:30","7:30"], 2, "The course is at half past six."],
            ["How much does the course cost?", ["£80","£100","£180","£280"], 2, "It costs one hundred and eighty pounds."],
            ["Tomás is studying ______.", ["Environmental Science"], 0, "The passage says Environmental Science.", "shortanswer"],
            ["Tomás failed his first quiz.", [], 1, "The passage says he failed his first quiz.", "truefalse"],
            ["Tomás has joined the hiking club.", [], 0, "He has not joined any clubs yet.", "truefalse"],
            ["A person who helps one student with learning is a ______.", ["tutor"], 0, "Tutor means a teacher who gives individual help.", "shortanswer"],
            ["Choose the correct sentence.", ["I have graduated in 2024.","I graduated in 2024.","I graduate in 2024 yesterday.","I have graduate in 2024."], 1, "A finished date takes past simple."]
        ],
        2 => [
            ["I ___ TV when the phone rang.", ["was watching","watched","am watching","have watched"], 0, "An action in progress was interrupted."],
            ["We ___ live in a small flat, but now we have a house.", ["were used to","use to","used to","using to"], 2, "Used to describes a past habit or state."],
            ["While she ___, the lights went out.", ["cooked","was cooking","is cooking","has cooked"], 1, "While introduces the longer action."],
            ["Did you ___ play outside every day?", ["use to","used to","using to","were use to"], 0, "After did, use the base form use to."],
            ["What did the speaker's father do?", ["He sold bread.","He worked on a boat.","He taught at school.","He ran a hotel."], 1, "The speaker says her father worked on a boat."],
            ["Where was the village's only television?", ["In the school","In the café","At the harbour","In the hotel"], 1, "The only television was in the café."],
            ["What happened while the children were playing?", ["A storm came.","A boat arrived.","The lights went out.","A visitor came."], 0, "A storm came suddenly."],
            ["What colour was the bicycle the grandfather bought?", ["Blue","Green","Red","Black"], 2, "He bought a red bicycle."],
            ["The writer's grandfather was angry.", [], 0, "He laughed and did not shout.", "truefalse"],
            ["The writer still keeps the bicycle.", [], 1, "The bicycle is still kept in the garage.", "truefalse"],
            ["Which phrase means 'take care of'?", ["look after","take after","hang out","grow up"], 0, "Look after means take care of."],
            ["Choose the correct form.", ["I didn't used to eat fish.","I didn't use to eat fish.","I wasn't use to eat fish.","I didn't using to eat fish."], 1, "Didn't + use to + base verb."]
        ],
        3 => [
            ["If you ___ the app, it will work.", ["updated","will update","update","would update"], 2, "First conditional: if + present simple."],
            ["The device won't work ___ you charge it.", ["unless","because","although","so"], 0, "Unless means if not."],
            ["She ___ need a new battery.", ["might","did","was","has"], 0, "Might expresses possibility."],
            ["The number of users rose from 20 to 40. It ______.", ["dropped","doubled","remained stable","decreased"], 1, "40 is twice 20: doubled."],
            ["What will the woman do tomorrow?", ["Buy a new phone","Take the phone to the shop","Call the manufacturer","Change her password"], 1, "She plans to take it to the shop."],
            ["Why might she need a new battery?", ["The phone is too old.","It keeps switching off.","The screen is broken.","She lost the charger."], 1, "The phone repeatedly switches off."],
            ["How many teenagers check phones within ten minutes of waking up?", ["30%","50%","70%","90%"], 2, "The survey gives 70 per cent."],
            ["What do experts suggest families do at dinner?", ["Buy new phones","Switch off devices","Watch videos","Study online"], 1, "They suggest switching off devices at dinner."],
            ["The experts say all phones must disappear.", [], 0, "The passage does not say this; it says technology has advantages.", "truefalse"],
            ["Computer ownership fell overall from 2010 to 2025.", [], 1, "It fell from 55% to 45%.", "truefalse"],
            ["A source that can be trusted is ______.", ["reliable"], 0, "Reliable means dependable.", "shortanswer"],
            ["Choose the correct sentence.", ["If it will rain, we will stay home.","If it rains, we will stay home.","If it rained, we will stay home tomorrow.","If it rain, we stay home."], 1, "Do not use will after if in a first conditional."]
        ],
        4 => [
            ["If I ___ you, I would talk to the teacher.", ["am","would be","were","will be"], 2, "If I were you is the standard advice form."],
            ["If we ___ more time, we would recycle more.", ["have","had","will have","would have"], 1, "Second conditional uses past simple after if."],
            ["What would you do if you ___ the mayor?", ["are","will be","were","would be"], 2, "Use were for an imaginary situation."],
            ["Which phrase introduces an opinion?", ["For example","As a result","In my opinion","On the other hand"], 2, "In my opinion introduces a personal view."],
            ["What would the man build if he were mayor?", ["More bike lanes","A new airport","More shops","A football stadium"], 0, "He says he would build more bike lanes."],
            ["Why might banning cars be difficult?", ["Shop owners would complain.","People cannot walk.","The city has no buses.","The air is clean."], 0, "The speaker says shop owners would complain."],
            ["What did the city stop shops from giving away?", ["Free bottles","Free plastic bags","Free newspapers","Free food"], 1, "The rule stopped free plastic bags."],
            ["The writer changed their opinion about the rule.", [], 1, "The writer says 'I have changed my mind'.", "truefalse"],
            ["The writer believes that only plastic bags cause pollution.", [], 0, "The writer says factories also cause pollution.", "truefalse"],
            ["The writer lives in Marlow.", ["True","False","Not Given"], 2, "The passage does not say where the writer lives."],
            ["Which phrase means 'reduce the amount of something'?", ["cut down on","run out of","give up","turn into"], 0, "Cut down on means reduce consumption."],
            ["Choose the correct second conditional.", ["If I would have money, I would travel.","If I had money, I would travel.","If I will have money, I travel.","If I have money, I would travel."], 1, "If + past simple, would + base verb."]
        ],
        5 => [
            ["Coffee beans ___ in the sun.", ["dry","dries","is dried","are dried"], 3, "Plural subject + are + past participle."],
            ["The bridge ___ in 1998.", ["built","was built","is built","were built"], 1, "Past simple passive: was built."],
            ["Change to passive: Workers pick the beans.", ["The beans are picked by workers.","The beans pick by workers.","The beans were picked by workers.","The beans is picked by workers."], 0, "Present passive: are + picked."],
            ["The product is sent ___ customers.", ["by","to","at","for"], 1, "Send to + recipient."],
            ["How are bottles sorted in the recycling process?", ["By size","By weight","By colour","By price"], 2, "The speaker says they are sorted by colour."],
            ["What happens after the glass pieces are crushed?", ["They are packed.","They are melted in an oven.","They are sent to shops.","They are painted."], 1, "After crushing, the pieces are melted."],
            ["What happens to cotton in the factory after it is cleaned?", ["It is made into thread.","It is exported immediately.","It is sold as raw cotton.","It is packed in boxes."], 0, "The passage says it is made into thread."],
            ["The cotton is harvested by hand.", [], 0, "It is harvested by large machines.", "truefalse"],
            ["The cloth is dyed after it is woven.", [], 1, "The passage says the cloth is woven and dyed.", "truefalse"],
            ["The T-shirts are exported to shops.", [], 1, "The final stage is packing and exporting.", "truefalse"],
            ["A factory worker may use a ______.", ["machine"], 0, "Machine means machine.", "shortanswer"],
            ["Choose the correct passive sentence.", ["Toys is made here.","The parcels are delivered daily.","The beans were roast yesterday.","The letters sends tomorrow."], 1, "Plural parcels + are delivered."]
        ],
        6 => [
            ["She said, 'I am tired.' → She said that she ___ tired.", ["is","has been","will be","was"], 3, "Am/is commonly changes to was in reported speech."],
            ["He said, 'I will call.' → He said that he ___ call.", ["will","would","can","did"], 1, "Will changes to would."],
            ["He ___ me that he was busy.", ["said","spoke","talked","told"], 3, "Tell is followed by a person."],
            ["The woman ___ lives next door is a nurse.", ["which","who","where","whose"], 1, "Who refers to people."],
            ["When will the youth centre open?", ["January","February","March","April"], 2, "The mayor said it would open in March."],
            ["What did the volunteers need?", ["People to teach music","Money for a new bus","A larger building","A sports team"], 0, "They needed people to teach music."],
            ["Who provided a small grant?", ["The police","The council","A local shop","The school"], 1, "The council provided a small grant."],
            ["What does the teenager want to study?", ["Social work"], 0, "The text says social work.", "shortanswer"],
            ["The building had been empty for years.", [], 1, "The reading says it was empty for years.", "truefalse"],
            ["The teenager lives near the youth centre.", ["True","False","Not Given"], 2, "The reading says what the teenager wants to study, but it does not state where the teenager lives.", "multichoice"],
            ["The building, ___ was empty for years, is now used by families.", ["who","which","where","whose"], 1, "Which refers to things."],
            ["Choose the correct reported sentence.", ["He told me he was late.","He told that me he was late.","He said me that he was late.","He told me that he is late yesterday."], 0, "Tell + person; reported tense agrees with the past reporting verb."]
        ]
    ];
}
function udo_english_b1_ensure_page(stdClass $course, int $section, array $page): bool {
    global $CFG, $DB, $USER;

    require_once($CFG->dirroot . '/course/modlib.php');
    $cm = $DB->get_record('course_modules', [
        'course' => $course->id,
        'idnumber' => $page['idnumber'],
    ], '*', IGNORE_MISSING);
    if ($cm) {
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
        'completion' => COMPLETION_VIEWED,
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

function udo_english_b1_ensure_page_block(
    stdClass $course,
    string $idnumber,
    string $marker,
    string $requiredtext,
    string $html
): bool {
    global $DB;

    $cm = $DB->get_record('course_modules', [
        'course' => $course->id,
        'idnumber' => $idnumber,
    ], '*', MUST_EXIST);
    $modulename = $DB->get_field('modules', 'name', ['id' => $cm->module], MUST_EXIST);
    if ($modulename !== 'page') {
        throw new coding_exception('Expected a Moodle page for supplemental curriculum content: ' . $idnumber);
    }
    $page = $DB->get_record('page', ['id' => $cm->instance], '*', MUST_EXIST);
    $content = (string)$page->content;
    $normalisehtml = static function(string $value): string {
        return trim((string)preg_replace('/\\s+/', ' ', $value));
    };
    $normalisedcontent = $normalisehtml($content);
    $normalisedrequiredtext = $normalisehtml($requiredtext);
    $normalisedhtml = $normalisehtml($html);
    if (str_contains($content, $marker)) {
        if (substr_count($content, $marker) !== 1
            || !str_contains($normalisedcontent, $normalisedrequiredtext)) {
            throw new coding_exception('Supplemental page marker exists but the complete required data is missing or duplicated: ' . $idnumber);
        }
        return false;
    }
    if (!str_contains($html, $marker) || !str_contains($normalisedhtml, $normalisedrequiredtext)) {
        throw new coding_exception('Supplemental page block is missing its marker or complete verification data: ' . $idnumber);
    }

    $page->content = rtrim($content) . "\n\n" . $html;
    $page->revision = (int)$page->revision + 1;
    $page->timemodified = time();
    $DB->update_record('page', $page);
    rebuild_course_cache($course->id, true);
    return true;
}

function udo_english_b1_ensure_transcript_version(
    stdClass $course,
    string $idnumber,
    string $marker,
    string $oldblock,
    string $newblock,
    string $requiredtext
): bool {
    global $DB;

    $cm = $DB->get_record('course_modules', [
        'course' => $course->id,
        'idnumber' => $idnumber,
    ], '*', MUST_EXIST);
    $modulename = $DB->get_field('modules', 'name', ['id' => $cm->module], MUST_EXIST);
    if ($modulename !== 'page') {
        throw new coding_exception('Expected a Moodle page for transcript synchronization: ' . $idnumber);
    }
    $page = $DB->get_record('page', ['id' => $cm->instance], '*', MUST_EXIST);
    $content = (string)$page->content;
    if (!str_contains($newblock, $marker) || !str_contains($newblock, $requiredtext)) {
        throw new coding_exception('New transcript version is missing its marker or required audio line: ' . $idnumber);
    }
    if (str_contains($content, $marker)) {
        if (substr_count($content, $marker) !== 1 || substr_count($content, $newblock) !== 1) {
            throw new coding_exception('Transcript marker exists but the full approved audio-matched block is missing or duplicated: ' . $idnumber);
        }
        return false;
    }
    if (substr_count($content, $oldblock) !== 1) {
        throw new coding_exception('Existing transcript differs from the known version; manual review required before updating ' . $idnumber);
    }

    $page->content = str_replace($oldblock, $newblock, $content);
    $page->revision = (int)$page->revision + 1;
    $page->timemodified = time();
    $DB->update_record('page', $page);
    rebuild_course_cache($course->id, true);
    return true;
}

function udo_english_b1_attach_unit_audio(stdClass $course): array {
    global $CFG, $DB;

    require_once($CFG->dirroot . '/lib/filelib.php');
    $items = [
        1 => ['idnumber' => 'UDO-ENG-B1-U01', 'filename' => 'udo_b1_u13_dialogue.mp3'],
        2 => ['idnumber' => 'UDO-ENG-B1-U02', 'filename' => 'udo_b1_u14_dialogue.mp3'],
        3 => ['idnumber' => 'UDO-ENG-B1-U03', 'filename' => 'udo_b1_u15_dialogue.mp3'],
        4 => ['idnumber' => 'UDO-ENG-B1-U04', 'filename' => 'udo_b1_u16_dialogue.mp3'],
        5 => ['idnumber' => 'UDO-ENG-B1-U05', 'filename' => 'udo_b1_u17_dialogue.mp3'],
        6 => ['idnumber' => 'UDO-ENG-B1-U06', 'filename' => 'udo_b1_u18_dialogue.mp3'],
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
        $marker = '<!-- UDO_B1_AUDIO_U' . sprintf('%02d', $unit) . ' -->';
        if (!str_contains((string)$page->content, $marker)) {
            $filename = s($item['filename']);
            $audiohtml = $marker
                . '<section class="udo-b1-listening-practice">'
                . '<h3>Listening practice — Unit ' . (12 + $unit) . '</h3>'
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

function udo_english_b1_writing_tasks(): array {
    return [
        1 => ['idnumber'=>'UDO-ENG-B1-U01-WRITING','name'=>'Writing — Unit 13: My learning journey','prompt'=>'<p><strong>Task:</strong> Write an email of 80–100 words to a course tutor. Explain what you have studied, how long you have studied it, one achievement completed in the past, and one thing you have not done yet. Use present perfect, past simple, for/since and yet.</p>'],
        2 => ['idnumber'=>'UDO-ENG-B1-U02-WRITING','name'=>'Writing — Unit 14: A childhood memory','prompt'=>'<p><strong>Task:</strong> Write 100–120 words about a childhood memory. Include the place, people, what you used to do, what was happening when a key event occurred and why you remember it. Use used to, past continuous, when and while.</p>'],
        3 => ['idnumber'=>'UDO-ENG-B1-U03-WRITING','name'=>'Writing — Unit 15: A technology trend','prompt'=>'<p><strong>Task:</strong> Describe the fictional trend data from the lesson in 100–120 words. Include an introduction, an overall summary, two comparisons and at least three accurate figures. Use rise, fall, remain stable, gradually and sharply. Do not add unsupported data.</p>'],
        4 => ['idnumber'=>'UDO-ENG-B1-U04-WRITING','name'=>'Writing — Unit 16: Opinion essay','prompt'=>'<p><strong>Task:</strong> Write an opinion essay of 120–140 words: “Should cities do more to reduce pollution, or are individuals mainly responsible?” Use four paragraphs, two reasons, one example, connectors and at least one second conditional sentence.</p>'],
        5 => ['idnumber'=>'UDO-ENG-B1-U05-WRITING','name'=>'Writing — Unit 17: Describe a process','prompt'=>'<p><strong>Task:</strong> Describe a familiar process in 100–120 words, such as how coffee, bread or a local product is made. Use passive voice in the present or past and at least four sequence expressions. Do not write instructions in the first person.</p>'],
        6 => ['idnumber'=>'UDO-ENG-B1-U06-WRITING','name'=>'Writing — Unit 18: Report a community story','prompt'=>'<p><strong>Task:</strong> Write a news summary of 100–120 words about a community project. Report what at least two people said using said that or told us that. Include two relative clauses with who, which, that or where.</p>'],
    ];
}
function udo_english_b1_speaking_pages(): array {
    return [
        1 => ['name'=>'Speaking practice — Unit 13: Learning and progress','prompt'=>'Habla durante 90 segundos sobre tus estudios o aprendizaje. Explica cuánto tiempo llevas estudiando, qué lograste en una fecha pasada, qué has mejorado y qué no has hecho todavía. Usa for/since, present perfect y past simple.'],
        2 => ['name'=>'Speaking practice — Unit 14: A childhood memory','prompt'=>'Habla durante 1–2 minutos sobre un recuerdo de infancia. Di dónde estabas, quién te acompañaba, qué solías hacer y qué ocurrió mientras hacías otra actividad. Usa used to, past continuous, when y while.'],
        3 => ['name'=>'Speaking practice — Unit 15: Technology and the future','prompt'=>'Explica cómo la tecnología ha cambiado una actividad y qué podría ocurrir en el futuro. Usa first conditional, unless y may/might. Da un ejemplo y una tendencia observada.'],
        4 => ['name'=>'Speaking practice — Unit 16: A problem and a solution','prompt'=>'Expresa una opinión sobre un problema de tu comunidad y propone una solución hipotética. Usa in my opinion, because, for example y second conditional. Responde una pregunta de seguimiento.'],
        5 => ['name'=>'Speaking practice — Unit 17: How a product is made','prompt'=>'Explica un proceso de 5–6 etapas de un producto que conozcas. Usa pasiva en presente o pasado y first, then, after that y finally.'],
        6 => ['name'=>'Speaking practice — Unit 18: News and society','prompt'=>'Resume una noticia o iniciativa comunitaria. Di qué anunciaron dos personas y comenta por qué importa. Usa reported speech y relative clauses. Añade una opinión con razón y ejemplo.'],
    ];
}
function udo_english_b1_ensure_speaking_practice(stdClass $course, int $unit, array $task): bool {
    global $CFG, $DB, $USER;

    require_once($CFG->dirroot . '/course/modlib.php');
    $idnumber = 'UDO-ENG-B1-U' . sprintf('%02d', $unit) . '-SPEAKING-PRACTICE';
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
        'intro' => 'Práctica oral autónoma del nivel B1.',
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

function udo_english_b1_final_questions(): array {
    return [
        ["What is the volunteer's first name?", ["Camila"], 0, "The caller spells C-A-M-I-L-A.", "shortanswer"],
        ["On which day will the volunteer come?", ["Friday","Saturday","Sunday","Monday"], 1, "She can only come on Saturday."],
        ["What will the charity give the volunteers?", ["A sandwich","Gloves","A bottle of water","A T-shirt"], 0, "Volunteers bring gloves and water; the charity gives a sandwich."],
        ["What changed in January?", ["The tickets became free.","The buses stopped at the park.","The old route closed on Sunday.","A new bus route was introduced."], 3, "The speaker says the new route was introduced in January."],
        ["The buses are cleaned every ______.", ["night"], 0, "The announcement says every night.", "shortanswer"],
        ["What did the neighbours create?", ["A community garden"], 0, "The passage says they created a community garden.", "shortanswer"],
        ["How many people have joined so far?", ["40","forty"], 0, "The passage says about forty people.", "shortanswer"],
        ["The volunteers meet on Sundays.", [], 1, "The reading says they meet on Sundays.", "truefalse"],
        ["If more people come, what will the group build?", ["A small greenhouse"], 0, "The text says a small greenhouse.", "shortanswer"],
        ["How many volunteers were there in 2025?", ["15","25","30","40"], 3, "The chart gives 40 in 2025."],
        ["I ___ in this town since 2020.", ["lived","have lived","was living","am living"], 1, "Since 2020 requires present perfect."],
        ["When I was a child, I ___ play in the river.", ["was playing","have played","used to","am used to"], 2, "Used to describes a former habit."],
        ["If I ___ more free time, I would do volunteer work.", ["have","will have","would have","had"], 3, "Second conditional: if + past simple."],
        ["Choose the correct passive sentence.", ["Coffee is grown in many countries.","Coffee grows by farmers.","Coffee is grow in many countries.","Coffee were grown in many countries."], 0, "Present passive uses be + past participle."],
        ["Build the reported sentence.", ["she told me that she was late","she told that me she was late","she said me that she was late","she told me she is late yesterday"], 0, "Tell + person + that + backshifted clause."]
    ];
}
function udo_english_b1_attach_question_audio(
    int $cmid,
    int $questionid,
    string $filename,
    string $marker,
    string $heading
): void {
    global $CFG, $DB;
    require_once($CFG->dirroot . '/lib/filelib.php');
    $source = '/usr/local/share/udo-audio/' . $filename;
    if (!is_readable($source) || filesize($source) < 1000) {
        throw new moodle_exception('B1 listening audio is missing or invalid: ' . $filename);
    }
    $context = context_module::instance($cmid);
    $fs = get_file_storage();
    if (!$fs->get_file($context->id, 'question', 'questiontext', $questionid, '/', $filename)) {
        $fs->create_file_from_pathname([
            'contextid'=>$context->id,'component'=>'question','filearea'=>'questiontext',
            'itemid'=>$questionid,'filepath'=>'/','filename'=>$filename,
        ], $source);
    }
    $question = $DB->get_record('question', ['id'=>$questionid], '*', MUST_EXIST);
    if (!str_contains((string)$question->questiontext, $marker)) {
        $html = $marker . '<section><h3>' . s($heading) . '</h3>'
            . '<p>Escucha el audio y responde las preguntas relacionadas. Puedes reproducirlo de nuevo en este cuestionario de autoestudio.</p>'
            . '<audio controls preload="none" style="width:100%;max-width:640px"><source src="@@PLUGINFILE@@/' . s($filename)
            . '" type="audio/mpeg">Tu navegador no admite audio HTML5.</audio>'
            . '<p><small>Audio de práctica generado con voz sintética; no es una grabación externa estandarizada ni sustituye voces y acentos auténticos.</small></p>'
            . '</section><hr>';
        $question->questiontext = $html . (string)$question->questiontext;
        $question->questiontextformat = FORMAT_HTML;
        $DB->update_record('question', $question);
    }
}
function udo_english_b1_attach_final_reading(int $questionid): void {
    global $DB;
    $question = $DB->get_record('question', ['id'=>$questionid], '*', MUST_EXIST);
    $marker = '<!-- UDO_B1_ACHIEVEMENT_READING -->';
    if (!str_contains((string)$question->questiontext, $marker)) {
        $html = $marker
            . '<section><h3>Reading — A garden for everyone</h3>'
            . '<blockquote><p>In Brookfield, a group of neighbours has turned an empty piece of land into a community garden. They started the project in March, and about forty people have joined so far. The garden is managed by volunteers, who meet on Sundays. Vegetables are grown there and given to families who need help. The group has not asked the council for money yet, but they plan to do so next year. If more people come, they will build a small greenhouse. According to a local survey, most residents think the garden has improved the neighbourhood.</p></blockquote>'
            . '<p><strong>Fictional chart data — Number of volunteers in Brookfield</strong></p>'
            . '<table><thead><tr><th>Year</th><th>2022</th><th>2023</th><th>2024</th><th>2025</th></tr></thead>'
            . '<tbody><tr><th>Volunteers</th><td>15</td><td>25</td><td>25</td><td>40</td></tr></tbody></table>'
            . '<p>Read the passage and use the chart to answer questions 6–10.</p></section><hr>';
        $question->questiontext = $html . (string)$question->questiontext;
        $question->questiontextformat = FORMAT_HTML;
        $DB->update_record('question', $question);
    }
}
function udo_english_b1_attach_final_language_heading(int $questionid): void {
    global $DB;

    $question = $DB->get_record('question', ['id' => $questionid], '*', MUST_EXIST);
    $marker = '<!-- UDO_B1_ACHIEVEMENT_LANGUAGE -->';
    if (!str_contains((string)$question->questiontext, $marker)) {
        $html = $marker
            . '<section class="udo-b1-achievement-language">'
            . '<h3>Language use — Grammar and everyday English</h3>'
            . '<p>Answer questions 11–15.</p></section><hr>';
        $question->questiontext = $html . (string)$question->questiontext;
        $question->questiontextformat = FORMAT_HTML;
        $DB->update_record('question', $question);
    }
}

function udo_english_b1_verify_integrity(stdClass $course, array $build): array {
    global $CFG, $DB;
    require_once($CFG->dirroot . '/grade/grading/lib.php');
    require_once($CFG->dirroot . '/grade/grading/form/rubric/lib.php');
    require_once($CFG->dirroot . '/completion/criteria/completion_criteria_activity.php');

    $checks = [];
    $assert = static function(string $name, bool $passed) use (&$checks): void {
        $checks[$name] = $passed;
        if (!$passed) throw new coding_exception('B1 course integrity check failed: ' . $name);
    };
    $getcm = static function(string $idnumber) use ($DB,$course): stdClass {
        return $DB->get_record('course_modules',['course'=>$course->id,'idnumber'=>$idnumber],'*',MUST_EXIST);
    };
    $rubricready = static function(int $cmid): bool {
        $manager = get_grading_manager(context_module::instance($cmid),'mod_assign','submissions');
        return (bool)$manager->get_controller('rubric')->get_definition(true);
    };
    $hasrequirements = static function(int $cmid,array $required): bool {
        global $DB;
        $cm=$DB->get_record('course_modules',['id'=>$cmid],'id,availability',MUST_EXIST);
        $availability=json_decode((string)$cm->availability,true);
        $actual=[];
        foreach(($availability['c']??[]) as $condition) {
            if(($condition['type']??'')==='completion' && (int)($condition['e']??0)===1) $actual[]=(int)$condition['cm'];
        }
        foreach($required as $id) if(!in_array((int)$id,$actual,true)) return false;
        return true;
    };
    $pluginvalue=static function(int $assignmentid,string $plugin,string $name='enabled') use ($DB): string {
        return (string)$DB->get_field('assign_plugin_config','value',[
            'assignment'=>$assignmentid,'subtype'=>'assignsubmission','plugin'=>$plugin,'name'=>$name,
        ],IGNORE_MISSING);
    };

    $assert('course is the separate UDO B1 pilot',(string)$course->idnumber==='UDO-ENG-B1');
    $admin=$DB->get_record('user',['username'=>'admin','deleted'=>0],'*',IGNORE_MISSING);
    $studentrole=$DB->get_field('role','id',['shortname'=>'student'],IGNORE_MISSING);
    $manual=$DB->get_record('enrol',['courseid'=>$course->id,'enrol'=>'manual','status'=>ENROL_INSTANCE_ENABLED],'*',IGNORE_MISSING);
    $enrolment=($admin && $manual)?$DB->get_record('user_enrolments',[
        'enrolid'=>$manual->id,'userid'=>$admin->id,'status'=>ENROL_USER_ACTIVE,
    ],'*',IGNORE_MISSING):false;
    $roleassigned=($admin && $studentrole)?$DB->record_exists('role_assignments',[
        'roleid'=>$studentrole,'contextid'=>context_course::instance($course->id)->id,'userid'=>$admin->id,
    ]):false;
    $assert('administrator has private student-role enrolment for preview',(bool)$enrolment && $roleassigned);

    $fs=get_file_storage();
    $unitquizcmids=[];$unitwritingcmids=[];$allcoursecmids=[];
    for($unit=1;$unit<=6;$unit++) {
        $unitid=sprintf('%02d',$unit);
        $pagecm=$getcm('UDO-ENG-B1-U'.$unitid);
        $page=$DB->get_record('page',['id'=>$pagecm->instance],'*',MUST_EXIST);
        $assert('unit '.$unit.' lesson page exists',str_contains((string)$page->name,'Unidad '.(12+$unit)));
        $pagecontext=context_module::instance((int)$pagecm->id);
        $filename='udo_b1_u'.sprintf('%02d',12+$unit).'_dialogue.mp3';
        $audio=$fs->get_file($pagecontext->id,'mod_page','content',0,'/',$filename);
        $assert('unit '.$unit.' audio player and MP3 exist',
            str_contains((string)$page->content,'UDO_B1_AUDIO_U'.$unitid) && (bool)$audio && !$audio->is_directory());

        $quizcm=$getcm('UDO-ENG-B1-Q-U'.$unitid);
        $quiz=$DB->get_record('quiz',['id'=>$quizcm->instance],'*',MUST_EXIST);
        $assert('unit '.$unit.' quiz has 12 questions',(int)$DB->count_records('quiz_slots',['quizid'=>$quiz->id])===12);
        $grade=grade_item::fetch(['itemtype'=>'mod','itemmodule'=>'quiz','iteminstance'=>$quiz->id,'itemnumber'=>0]);
        $assert('unit '.$unit.' quiz has formative 70 percent reference',
            $grade && abs((float)$grade->gradepass-70.0)<0.001
            && (int)$quizcm->completion===COMPLETION_TRACKING_AUTOMATIC
            && (int)$quizcm->completionpassgrade===1
            && (int)$quizcm->completiongradeitemnumber===0);
        $unitquizcmids[$unit]=(int)$quizcm->id;$allcoursecmids[]=(int)$quizcm->id;

        $writingcm=$getcm('UDO-ENG-B1-U'.$unitid.'-WRITING');
        $writing=$DB->get_record('assign',['id'=>$writingcm->instance],'*',MUST_EXIST);
        $assert('unit '.$unit.' Writing accepts online text only',
            $pluginvalue((int)$writing->id,'onlinetext')==='1'
            && $pluginvalue((int)$writing->id,'file')==='0'
            && (int)$writing->completionsubmit===1);
        $assert('unit '.$unit.' has active B1 rubric',$rubricready((int)$writingcm->id));
        $unitwritingcmids[$unit]=(int)$writingcm->id;$allcoursecmids[]=(int)$writingcm->id;

        $speakingcm=$getcm('UDO-ENG-B1-U'.$unitid.'-SPEAKING-PRACTICE');
        $speakingpage=$DB->get_record('page',['id'=>$speakingcm->instance],'*',MUST_EXIST);
        $assert('unit '.$unit.' Speaking is ungraded practice without voice uploads',
            str_contains((string)$speakingpage->content,'sin calificación')
            && str_contains((string)$speakingpage->content,'No se suben grabaciones de voz'));
        if($unit>1) {
            $assert('unit '.$unit.' lesson waits for previous quiz and Writing',
                $hasrequirements((int)$pagecm->id,[$unitquizcmids[$unit-1],$unitwritingcmids[$unit-1]]));
            $assert('unit '.$unit.' quiz waits for previous quiz and Writing',
                $hasrequirements((int)$quizcm->id,[$unitquizcmids[$unit-1],$unitwritingcmids[$unit-1]]));
        }
        $assert('unit '.$unit.' Writing waits for its quiz',$hasrequirements((int)$writingcm->id,[(int)$quizcm->id]));
    }

    $finalcm=$getcm('UDO-ENG-B1-Q-ACHIEVEMENT');
    $finalquiz=$DB->get_record('quiz',['id'=>$finalcm->instance],'*',MUST_EXIST);
    $assert('B1 achievement quiz has 15 objective questions',(int)$DB->count_records('quiz_slots',['quizid'=>$finalquiz->id])===15);
    $assert('B1 achievement quiz is 25 minutes, one page and unlimited attempts',
        (int)$finalquiz->timelimit===1500 && (int)$finalquiz->questionsperpage===0 && (int)$finalquiz->attempts===0);
    $assert('B1 objective capstone completes on attempt, not an unapproved pass grade',
        (int)$finalquiz->completionminattempts===1 && $finalcm->completiongradeitemnumber===null && (int)$finalcm->completionpassgrade===0);

    $question=static function(string $name) use ($DB,$build): stdClass {
        return $DB->get_record_sql(
            "SELECT q.* FROM {question} q JOIN {question_versions} qv ON qv.questionid=q.id
             JOIN {question_bank_entries} qbe ON qbe.id=qv.questionbankentryid
             WHERE qbe.questioncategoryid=:categoryid AND qv.version=1 AND q.name=:questionname",
            ['categoryid'=>(int)$build['categoryid'],'questionname'=>$name],MUST_EXIST);
    };
    foreach([
        ['Q01','udo_b1_achievement_volunteer.mp3','UDO_B1_ACHIEVEMENT_LISTENING_ONE'],
        ['Q04','udo_b1_achievement_bus.mp3','UDO_B1_ACHIEVEMENT_LISTENING_TWO'],
    ] as [$number,$filename,$marker]) {
        $q=$question('UDO-ENG-B1-Q-ACHIEVEMENT_'.$number);
        $file=$fs->get_file(context_module::instance((int)$finalcm->id)->id,'question','questiontext',(int)$q->id,'/',$filename);
        $assert('final '.$number.' contains Listening audio',
            (bool)$file && str_contains((string)$q->questiontext,$marker));
    }
    $q06=$question('UDO-ENG-B1-Q-ACHIEVEMENT_Q06');
    $assert('final Reading text and chart are embedded in question 6',
        str_contains((string)$q06->questiontext,'UDO_B1_ACHIEVEMENT_READING'));

    $types=$DB->get_records_sql(
        "SELECT q.qtype, COUNT(1) AS total FROM {question} q
         JOIN {question_versions} qv ON qv.questionid=q.id
         JOIN {question_bank_entries} qbe ON qbe.id=qv.questionbankentryid
         WHERE qbe.questioncategoryid=:categoryid AND qv.version=1 GROUP BY q.qtype",
        ['categoryid'=>(int)$build['categoryid']]);
    $typed=[];foreach($types as $type)$typed[$type->qtype]=(int)$type->total;
    $assert('B1 final has short-answer items',!empty($typed['shortanswer']));
    $assert('B1 final has true/false items',!empty($typed['truefalse']));
    $assert('B1 final has multiple-choice items',!empty($typed['multichoice']));

    $core=array_merge(array_values($unitquizcmids),array_values($unitwritingcmids));
    $assert('final quiz waits for all six unit quizzes and all six Writing submissions',
        $hasrequirements((int)$finalcm->id,$core));

    $finalwritingcm=$getcm('UDO-ENG-B1-FINAL-WRITING');
    $finalwriting=$DB->get_record('assign',['id'=>$finalwritingcm->instance],'*',MUST_EXIST);
    $assert('final Writing accepts online text only',
        $pluginvalue((int)$finalwriting->id,'onlinetext')==='1'
        && $pluginvalue((int)$finalwriting->id,'file')==='0'
        && (int)$finalwriting->nosubmissions===0);
    $assert('final Writing has active B1 rubric and grading completion',
        $rubricready((int)$finalwritingcm->id) && $finalwritingcm->completiongradeitemnumber!==null);
    $assert('final Writing waits for all unit evidence and objective quiz',
        $hasrequirements((int)$finalwritingcm->id,array_merge($core,[(int)$finalcm->id])));

    $finalspeakingcm=$getcm('UDO-ENG-B1-FINAL-SPEAKING');
    $finalspeaking=$DB->get_record('assign',['id'=>$finalspeakingcm->instance],'*',MUST_EXIST);
    $assert('final Speaking accepts one audio upload for asynchronous teacher grading',
        (int)$finalspeaking->nosubmissions===0
        && $pluginvalue((int)$finalspeaking->id,'onlinetext')==='0'
        && $pluginvalue((int)$finalspeaking->id,'file')==='1'
        && $pluginvalue((int)$finalspeaking->id,'file','maxfilesubmissions')==='1'
        && $pluginvalue((int)$finalspeaking->id,'file','filetypeslist')==='.mp3,.m4a,.ogg'
        && $pluginvalue((int)$finalspeaking->id,'file','maxsubmissionsizebytes')===(string)udo_english_a1_speaking_file_limit_bytes($course));
    $assert('final Speaking has active B1 rubric and grading completion',
        $rubricready((int)$finalspeakingcm->id) && $finalspeakingcm->completiongradeitemnumber!==null);
    $assert('final Speaking waits for final Writing grading',
        $hasrequirements((int)$finalspeakingcm->id,array_merge($core,[(int)$finalcm->id,(int)$finalwritingcm->id])));

    $allcoursecmids=array_merge($allcoursecmids,[(int)$finalcm->id,(int)$finalwritingcm->id,(int)$finalspeakingcm->id]);
    foreach($allcoursecmids as $cmid) {
        $assert('B1 activity has course completion criterion '.$cmid,
            (bool)completion_criteria_activity::fetch(['course'=>$course->id,'moduleinstance'=>$cmid]));
    }
    return ['passed'=>count(array_filter($checks)),'total'=>count($checks),'questiontypes'=>$typed,'checks'=>$checks];
}
function udo_english_b1_build_course(): void {
    global $CFG,$DB,$USER;
    require_once($CFG->dirroot.'/course/lib.php');
    require_once($CFG->dirroot.'/course/modlib.php');
    require_once($CFG->dirroot.'/lib/gradelib.php');
    require_once($CFG->dirroot.'/mod/quiz/lib.php');
    require_once($CFG->dirroot.'/mod/quiz/locallib.php');

    if (!function_exists('udo_english_a1_build_one_quiz')
        || !function_exists('udo_english_a1_ensure_open_assignment')
        || !function_exists('udo_english_a1_ensure_final_skill_assignment')) {
        throw new coding_exception('Shared Moodle assessment helpers are not available for B1.');
    }

    $language=$DB->get_record('course_categories',['idnumber'=>'UDO-ENG'],'id',MUST_EXIST);
    $categoryid=udo_english_ensure_category(
        'Nivel B1',(int)$language->id,'UDO-ENG-B1',
        'Curso piloto B1: unidades 13–18 sobre aprendizaje, recuerdos, tecnología, opiniones, procesos y sociedad. Pendiente de aprobación y calibración académica.'
    );
    $course=$DB->get_record('course',['idnumber'=>'UDO-ENG-B1'],'*',IGNORE_MISSING);
    $created=false;
    if(!$course) {
        $course=create_course((object)[
            'category'=>$categoryid,'fullname'=>'Inglés B1 — Comunicación independiente (piloto)',
            'shortname'=>'UDO-ENG-B1','idnumber'=>'UDO-ENG-B1',
            'summary'=>'<p>Curso piloto B1 con seis unidades completas, audios de práctica, seis cuestionarios, seis tareas Writing con rúbricas B1, seis páginas de práctica Speaking y una prueba de logro de cuatro destrezas.</p><p>Writing y el audio final de Speaking se entregan en Moodle y reciben calificación docente asincrónica mediante rúbricas. No se requiere una sesión en directo. Las rúbricas son provisionales; el curso no acredita oficialmente nivel MCER, IELTS o TOEFL.</p>',
            'summaryformat'=>FORMAT_HTML,'format'=>'topics','numsections'=>7,
            'visible'=>1,'enablecompletion'=>1,'showcompletionconditions'=>1,
        ]);
        $created=true;
    } else {
        $changed=false;
        foreach(['category'=>$categoryid,'visible'=>1,'enablecompletion'=>1] as $field=>$value) {
            if((int)$course->{$field}!==(int)$value){$course->{$field}=$value;$changed=true;}
        }
        if($changed){$course->timemodified=time();$DB->update_record('course',$course);}
    }
    $course=get_course($course->id);
    course_create_sections_if_missing($course->id,[1,2,3,4,5,6,7]);

    // Private student-role enrolment for the site's admin; public self-registration remains disabled.
    $admin=$DB->get_record('user',['username'=>'admin','deleted'=>0],'*',IGNORE_MISSING);
    $studentrole=$DB->get_field('role','id',['shortname'=>'student'],IGNORE_MISSING);
    $adminenrolled=false;
    if($admin && $studentrole) {
        $plugin=enrol_get_plugin('manual');
        if($plugin && enrol_is_enabled('manual')) {
            $instance=$DB->get_record('enrol',['courseid'=>$course->id,'enrol'=>'manual'],'*',IGNORE_MISSING);
            if(!$instance) {
                $id=$plugin->add_instance($course,[
                    'status'=>ENROL_INSTANCE_ENABLED,'roleid'=>$studentrole,'enrolperiod'=>0,
                    'expirynotify'=>0,'notifyall'=>0,'expirythreshold'=>DAYSECS,'customint1'=>0,
                ]);
                if($id)$instance=$DB->get_record('enrol',['id'=>$id],'*',MUST_EXIST);
            } else if((int)$instance->status!==ENROL_INSTANCE_ENABLED) {
                $instance->status=ENROL_INSTANCE_ENABLED;$DB->update_record('enrol',$instance);
            }
            if($instance) {
                $previous=$USER;$USER=$admin;
                try{$plugin->enrol_user($instance,$admin->id,$studentrole,0,0,ENROL_USER_ACTIVE);$adminenrolled=true;}
                finally{$USER=$previous;}
            }
        }
    }

    $pages=udo_english_b1_unit_pages();$pagescreated=0;
    $previous=$USER;$USER=get_admin();
    try {
        foreach($pages as $number=>$page) {
            $section=$DB->get_record('course_sections',['course'=>$course->id,'section'=>$number],'*',MUST_EXIST);
            if(trim((string)$section->name)==='' || ($number===0 && $section->name==='General')) {
                $section->name=$page['section'];$section->summary='<p>'.s($page['intro']).'</p>';
                $section->summaryformat=FORMAT_HTML;$section->timemodified=time();$DB->update_record('course_sections',$section);
            }
            if(udo_english_b1_ensure_page($course,(int)$number,$page))$pagescreated++;
        }
    } finally{$USER=$previous;}

    $pageblocksupdated = 0;
    $datasetblock = '<!-- UDO_B1_U15_FICTIONAL_DATASET_V1 -->'
        . '<h3>Fictional dataset — Technology use in a local survey</h3>'
        . '<p><strong>Datos completamente ficticios para práctica lingüística; no representan estadísticas nacionales ni una encuesta real.</strong> Share of surveyed households (%):</p>'
        . '<table><thead><tr><th>Technology</th><th>2010</th><th>2015</th><th>2020</th><th>2025</th></tr></thead><tbody>'
        . '<tr><td>Computer ownership</td><td>55</td><td>52</td><td>48</td><td>45</td></tr>'
        . '<tr><td>Smartphone ownership</td><td>20</td><td>45</td><td>70</td><td>85</td></tr>'
        . '<tr><td>Regular online study</td><td>10</td><td>25</td><td>40</td><td>60</td></tr>'
        . '</tbody></table>'
        . '<p>Describe the overall trends, compare at least two technologies and include at least three accurate figures. Remember that these figures are fictional classroom data.</p>';
    if (udo_english_b1_ensure_page_block(
        $course,
        'UDO-ENG-B1-U03',
        '<!-- UDO_B1_U15_FICTIONAL_DATASET_V1 -->',
        '<tr><td>Computer ownership</td><td>55</td><td>52</td><td>48</td><td>45</td></tr> <tr><td>Smartphone ownership</td><td>20</td><td>45</td><td>70</td><td>85</td></tr> <tr><td>Regular online study</td><td>10</td><td>25</td><td>40</td><td>60</td></tr>',
        $datasetblock
    )) {
        $pageblocksupdated++;
    }

    $transcripts = [
        [
            'UDO-ENG-B1-U02',
            '<!-- UDO_B1_U14_AUDIO_TRANSCRIPT_V1 -->',
            '<h3>Listening — Growing up in a fishing village</h3><blockquote><p>When I was a child, I used to get up very early because my father worked on a boat. Every morning my mother used to make fresh bread while we were washing our faces. After school we didn\'t use to watch television; there was only one in the whole village, in the café. Instead, we played football on the beach. One evening, while we were playing, a storm came suddenly, and everybody ran home. My grandmother still lives there, and I visit her every summer.</p></blockquote>',
            '<!-- UDO_B1_U14_AUDIO_TRANSCRIPT_V1 --><h3>Listening — Growing up in a fishing village</h3><blockquote><p>Today I\'d like to tell you about my childhood in a small fishing village on the coast. When I was a child, I used to get up very early because my father worked on a boat. Every morning my mother used to make fresh bread while we were washing our faces. After school we didn\'t use to watch television. There was only one in the whole village, in the cafe. Instead, we played football on the beach. One evening, while we were playing, a storm came suddenly, and everybody ran home. My grandmother still lives there, and I visit her every summer.</p></blockquote>',
            'Today I\'d like to tell you about my childhood in a small fishing village on the coast.',
        ],
        [
            'UDO-ENG-B1-U04',
            '<!-- UDO_B1_U16_AUDIO_TRANSCRIPT_V1 -->',
            '<h3>Listening — If I were mayor</h3><blockquote><p><strong>A:</strong> What would you do if you were the mayor?<br><strong>B:</strong> I would build more bike lanes. If people could cycle safely, they wouldn\'t need cars.<br><strong>A:</strong> I would ban cars in the city centre on Sundays.<br><strong>B:</strong> That might be difficult. Shop owners would complain.<br><strong>A:</strong> But the air would be cleaner, and families would have more space to walk.</p></blockquote>',
            '<!-- UDO_B1_U16_AUDIO_TRANSCRIPT_V1 --><h3>Listening — If I were mayor</h3><blockquote><p><strong>A:</strong> What would you do if you were the mayor?<br><strong>B:</strong> I would build more bike lanes. If people could cycle safely, they wouldn\'t need cars.<br><strong>A:</strong> I would ban cars in the city centre on Sundays.<br><strong>B:</strong> That might be difficult. Shop owners would complain.<br><strong>A:</strong> But the air would be cleaner, and families would have more space to walk.<br><strong>B:</strong> Let\'s use both ideas. We can start the talk with the bike lanes.</p></blockquote>',
            'Let\'s use both ideas. We can start the talk with the bike lanes.',
        ],
        [
            'UDO-ENG-B1-U05',
            '<!-- UDO_B1_U17_AUDIO_TRANSCRIPT_V1 -->',
            '<h3>Listening — How glass is recycled</h3><blockquote><p>First, bottles are collected from recycling points around the city. Then they are taken to a factory, where they are sorted by colour. Next, the bottles are washed and crushed into small pieces. After that, the pieces are melted in a very hot oven. Finally, the melted glass is shaped into new bottles, which are sent back to the shops. This process can be repeated many times and saves energy.</p></blockquote>',
            '<!-- UDO_B1_U17_AUDIO_TRANSCRIPT_V1 --><h3>Listening — How glass is recycled</h3><blockquote><p>Today I\'ll explain how glass is recycled. First, bottles are collected from recycling points around the city. Then they are taken to a factory, where they are sorted by colour. Next, the bottles are washed and crushed into small pieces. After that, the pieces are melted in a very hot oven. Finally, the melted glass is shaped into new bottles, which are sent back to the shops. This process can be repeated many times, and it saves a lot of energy.</p></blockquote>',
            'This process can be repeated many times, and it saves a lot of energy.',
        ],
        [
            'UDO-ENG-B1-U06',
            '<!-- UDO_B1_U18_AUDIO_TRANSCRIPT_V1 -->',
            '<h3>Listening — A youth centre</h3><blockquote><p><strong>Journalist:</strong> The mayor said that the new youth centre would open in March.<br><strong>Volunteer:</strong> We needed people to teach music and help with homework.<br><strong>Journalist:</strong> The building was still empty last month.<br><strong>Volunteer:</strong> Now the council has given a small grant. We will meet there on Saturday.</p></blockquote>',
            '<!-- UDO_B1_U18_AUDIO_TRANSCRIPT_V1 --><h3>Listening — A youth centre</h3><blockquote><p><strong>Journalist:</strong> The mayor said that the new youth centre would open in March.<br><strong>Volunteer:</strong> We needed people to teach music and help with homework.<br><strong>Journalist:</strong> The building was still empty last month.<br><strong>Volunteer:</strong> Now the council has given a small grant. We will meet there on Saturday.<br><strong>Journalist:</strong> Who will use the centre?<br><strong>Volunteer:</strong> Families and young people who live in the neighbourhood.</p></blockquote>',
            'Who will use the centre?',
        ],
    ];
    foreach ($transcripts as [$idnumber, $marker, $oldblock, $newblock, $requiredtext]) {
        if (udo_english_b1_ensure_transcript_version($course, $idnumber, $marker, $oldblock, $newblock, $requiredtext)) {
            $pageblocksupdated++;
        }
    }

    $audio=udo_english_b1_attach_unit_audio($course);
    $writingtasks=udo_english_b1_writing_tasks();$speakingtasks=udo_english_b1_speaking_pages();
    $writingcmids=[];$assignmentscreated=0;$rubricscreated=0;$speakingcreated=0;
    foreach($writingtasks as $unit=>$task) {
        $writingcmids[$unit]=udo_english_a1_ensure_open_assignment(
            $course,$unit,$unit,$task,'writing',$assignmentscreated,$rubricscreated,'B1'
        );
        if(udo_english_b1_ensure_speaking_practice($course,$unit,$speakingtasks[$unit]))$speakingcreated++;
    }

    $sets=udo_english_b1_question_sets();$quizcmids=[];
    $previous=$USER;$USER=get_admin();
    try {
        foreach($sets as $unit=>$questions) {
            $quiz=udo_english_a1_build_one_quiz(
                $course,$unit,'UDO-ENG-B1-Q-U'.sprintf('%02d',$unit),
                'Evaluación autocorregible — B1 Unidad '.(12+$unit),
                '<p>Responde las 12 preguntas después de estudiar la lección. Tienes intentos ilimitados para practicar. La referencia formativa para completar la unidad es 70%. Revisa las explicaciones y entrega el Writing para recibir comentarios docentes.</p>',
                $questions,70
            );
            if((int)$quiz['questions']!==12)throw new coding_exception('B1 unit '.(12+$unit).' quiz must have 12 questions.');
            $quizcmids[$unit]=(int)$quiz['cmid'];
            mtrace('udo: B1 unit '.(12+$unit).' assessment ready; questions=12; pass=70% formative.');
        }
        foreach($sets as $unit=>$questions) {
            if($unit>1) {
                $pagecm=$DB->get_record('course_modules',['course'=>$course->id,'idnumber'=>'UDO-ENG-B1-U'.sprintf('%02d',$unit)],'id',MUST_EXIST);
                udo_english_a1_apply_completion_restriction((int)$pagecm->id,[$quizcmids[$unit-1],$writingcmids[$unit-1]]);
                udo_english_a1_apply_completion_restriction($quizcmids[$unit],[$quizcmids[$unit-1],$writingcmids[$unit-1]]);
            }
            udo_english_a1_apply_completion_restriction($writingcmids[$unit],[$quizcmids[$unit]]);
        }

        $finalquestions=udo_english_b1_final_questions();
        $final=udo_english_a1_build_one_quiz(
            $course,7,'UDO-ENG-B1-Q-ACHIEVEMENT','Prueba de logro B1 — Listening, Reading y Language',
            '<p>Prueba de logro piloto: cinco preguntas de Listening (dos audios), cinco de Reading y gráfico, y cinco de uso del idioma. Tiempo de referencia: 25 minutos. El audio 1 aparece en la pregunta 1, el audio 2 en la pregunta 4 y la lectura con gráfico en la pregunta 6.</p><p>El cuestionario permite intentos de práctica y registra su realización. La producción escrita y la respuesta oral grabada se completan después con revisión docente asincrónica.</p>',
            $finalquestions,null,0
        );
        if((int)$final['questions']!==15)throw new coding_exception('B1 achievement quiz must have 15 questions.');
        $quizrecord=$DB->get_record('quiz',['id'=>$final['quizid']],'*',MUST_EXIST);
        $quizrecord->timelimit=25*60;$quizrecord->attempts=0;$quizrecord->questionsperpage=0;$quizrecord->timemodified=time();
        $DB->update_record('quiz',$quizrecord);

        foreach([
            ['UDO-ENG-B1-Q-ACHIEVEMENT_Q01','udo_b1_achievement_volunteer.mp3','<!-- UDO_B1_ACHIEVEMENT_LISTENING_ONE -->','Listening — Joining a beach clean-up'],
            ['UDO-ENG-B1-Q-ACHIEVEMENT_Q04','udo_b1_achievement_bus.mp3','<!-- UDO_B1_ACHIEVEMENT_LISTENING_TWO -->','Listening — The new bus route'],
        ] as [$name,$filename,$marker,$heading]) {
            $question=$DB->get_record_sql(
                "SELECT q.* FROM {question} q JOIN {question_versions} qv ON qv.questionid=q.id
                 JOIN {question_bank_entries} qbe ON qbe.id=qv.questionbankentryid
                 WHERE qbe.questioncategoryid=:categoryid AND qv.version=1 AND q.name=:questionname",
                ['categoryid'=>$final['categoryid'],'questionname'=>$name],MUST_EXIST);
            udo_english_b1_attach_question_audio((int)$final['cmid'],(int)$question->id,$filename,$marker,$heading);
        }
        $readingquestion=$DB->get_record_sql(
            "SELECT q.* FROM {question} q JOIN {question_versions} qv ON qv.questionid=q.id
             JOIN {question_bank_entries} qbe ON qbe.id=qv.questionbankentryid
             WHERE qbe.questioncategoryid=:categoryid AND qv.version=1 AND q.name=:questionname",
            ['categoryid'=>$final['categoryid'],'questionname'=>'UDO-ENG-B1-Q-ACHIEVEMENT_Q06'],MUST_EXIST);
        udo_english_b1_attach_final_reading((int)$readingquestion->id);
        $languagequestion=$DB->get_record_sql(
            "SELECT q.* FROM {question} q JOIN {question_versions} qv ON qv.questionid=q.id
             JOIN {question_bank_entries} qbe ON qbe.id=qv.questionbankentryid
             WHERE qbe.questioncategoryid=:categoryid AND qv.version=1 AND q.name=:questionname",
            ['categoryid'=>$final['categoryid'],'questionname'=>'UDO-ENG-B1-Q-ACHIEVEMENT_Q11'],MUST_EXIST);
        udo_english_b1_attach_final_language_heading((int)$languagequestion->id);

        $core=array_merge(array_values($quizcmids),array_values($writingcmids));
        udo_english_a1_apply_completion_restriction((int)$final['cmid'],$core);

        $finalwriting=udo_english_a1_ensure_final_skill_assignment(
            $course,7,'writing','UDO-ENG-B1-FINAL-WRITING','Writing — Prueba de logro B1',
            '<h2>Writing — B1 achievement task</h2><p><strong>Tiempo de referencia:</strong> 25 minutos. Escribe un ensayo de 120–150 palabras: “Should young people do volunteer work while they study, or should they concentrate only on education?” Presenta una opinión, desarrolla dos razones, añade ejemplos y concluye. Usa conectores, al menos una relative clause y una estructura condicional apropiada.</p><p>Entrega el texto en el editor de Moodle. El docente revisará la respuesta con la rúbrica B1 piloto y dejará comentarios. No adjuntes archivos. La rúbrica no es una certificación MCER oficial.</p>',
            'B1'
        );
        udo_english_a1_apply_completion_restriction((int)$finalwriting['cmid'],array_merge($core,[(int)$final['cmid']]));
        $finalspeaking=udo_english_a1_ensure_final_skill_assignment(
            $course,7,'speaking','UDO-ENG-B1-FINAL-SPEAKING','Speaking — Prueba oral B1 (audio asincrónico)',
            '<h2>Speaking — B1 asynchronous audio assessment</h2><p><strong>Tiempo de referencia:</strong> 3 minutos. Graba una sola respuesta de audio en inglés sobre una persona que te ayudó cuando eras más joven. Explica quién era, qué solía hacer, un recuerdo concreto y por qué lo recuerdas. Después responde en la misma grabación: Why is volunteering useful for a community? What could a young person do to help?</p><p>Organiza tus ideas con claridad y usa estructuras B1, conectores y vocabulario específico. Puedes usar nombres y detalles ficticios. El docente escuchará el audio después de la entrega y aplicará la rúbrica B1 en Moodle; no se requiere sesión en directo.</p><p>Sube solo un archivo MP3, M4A u OGG de máximo 10 MB; Moodle puede mostrar un límite menor según la configuración del sitio. No envíes video, transcripciones ni datos personales sensibles. La entrega no equivale por sí sola a aprobación: se necesita la calificación mínima de la rúbrica. La rúbrica es piloto y no constituye una certificación oficial.</p>',
            'B1'
        );
        udo_english_a1_apply_completion_restriction((int)$finalspeaking['cmid'],
            array_merge($core,[(int)$final['cmid'],(int)$finalwriting['cmid']]));

        $allcriteria=array_merge(array_values($quizcmids),array_values($writingcmids),[
            (int)$final['cmid'],(int)$finalwriting['cmid'],(int)$finalspeaking['cmid']
        ]);
        $criteriaadded=udo_english_a1_add_final_completion_criteria($course,$allcriteria);
        $verification=udo_english_b1_verify_integrity($course,['categoryid'=>(int)$final['categoryid']]);
        mtrace('udo: B1 integrity checks passed='.$verification['passed'].'/'.$verification['total']
            .'; qtypes='.json_encode($verification['questiontypes']));
    } finally {$USER=$previous;}

    rebuild_course_cache($course->id,true);
    mtrace('udo: B1 pilot course '.($created?'created':'ensured')
        .'; courseid='.$course->id
        .'; lesson pages created='.$pagescreated
        .'; additive source page blocks updated='.$pageblocksupdated
        .'; unit audio files created='.$audio['created']
        .'; audio pages updated='.$audio['updated']
        .'; audio skipped='.$audio['skipped']
        .'; Writing assignments created='.$assignmentscreated
        .'; B1 rubrics created='.$rubricscreated
        .'; Speaking practice pages created='.$speakingcreated
        .'; six unit quizzes x 12 questions; final quiz=15 questions'
        .'; final Writing cmid='.$finalwriting['cmid']
        .'; final Speaking cmid='.$finalspeaking['cmid']
        .'; completion criteria='.count($allcriteria)
        .'; new criteria='.$criteriaadded
        .'; admin enrolled as student='.($adminenrolled?'yes':'no')
        .'; integrity checks='.$verification['passed'].'/'.$verification['total']
        .'; provisional pilot; no certificate issued.');
}
