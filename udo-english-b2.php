<?php
// B2 pilot course builder. It reuses the version-tested Moodle quiz, assignment,
// rubric and completion helpers shared with A1. All materials remain formative;
// this file does not issue certificates or claim externally validated CEFR results.

function udo_english_b2_unit_pages(): array {
    return [
        0 => [
            'section'=>'Guía de estudio y ruta B2','idnumber'=>'UDO-ENG-B2-GUIDE',
            'name'=>'Guía de estudio — Inglés B2','intro'=>'Ruta intermedia alta: argumentar, analizar, deducir y comunicar con precisión.',
            'html'=> <<<'HTML'
<h2>Bienvenido al nivel B2 — Argumentar, analizar y practicar el examen</h2>
<p>Este nivel profundiza en estructuras complejas y comunicación académica y profesional. Trabajarás con textos, conversaciones, procesos, mapas, datos y avisos, además de tareas de IELTS Academic/General y TOEFL.</p>
<ol>
<li><strong>Unit 19 — Environment and responsibility:</strong> third and mixed conditionals, causa y consecuencia, IELTS Listening Section 2 con mapas.</li>
<li><strong>Unit 20 — Work and careers:</strong> wish / if only, deducciones del pasado con must have, might have y can't have; IELTS Reading matching headings y Speaking Part 2.</li>
<li><strong>Unit 21 — Science and technology:</strong> passive voice en todos los tiempos y pasiva de reporte; procesos IELTS Task 1, resumen de lectura y lecture notes.</li>
<li><strong>Unit 22 — Health and lifestyle:</strong> gerund/infinitive, verbos que cambian de significado, IELTS Listening Section 3 y Speaking Part 3.</li>
<li><strong>Unit 23 — Society and education:</strong> reported speech completo, reporting verbs, conectores de concesión, formularios y matching information.</li>
<li><strong>Unit 24 — Travel, culture and globalisation:</strong> paráfrasis, collocations, descripción de gráficos y gestión del tiempo del examen.</li>
</ol>
<h3>Cómo estudiar cada unidad</h3>
<ol><li>Estudia el objetivo y repasa las estructuras de la unidad anterior.</li><li>Aprende el vocabulario en colocaciones, no como palabras aisladas.</li><li>Escucha el audio a velocidad normal y toma notas de nombres, cifras, lugares y decisiones.</li><li>Lee el texto modelo y localiza evidencias antes de responder.</li><li>Resuelve el cuestionario de unidad y entrega el Writing para recibir comentarios.</li><li>Practica Speaking en voz alta; las páginas de práctica no reciben grabaciones.</li></ol>
<h3>Evaluación B2</h3>
<p>Las seis evaluaciones de unidad usan una referencia formativa del 70%. La prueba de logro tiene 45 minutos de referencia: Listening, Reading y gramática en el cuestionario; Writing y Speaking se completan en actividades separadas con revisión docente. Speaking final consiste en una grabación de audio de aproximadamente cuatro minutos que el docente escucha y califica después mediante rúbrica. La entrega no concede aprobación automática. Las rúbricas de esta versión son piloto y requieren aprobación y calibración académica. No se emiten certificados ni se garantizan puntuaciones IELTS/TOEFL.</p>
HTML
        ],
        1 => [
            'section'=>'B2.1 — Environment and responsibility','idnumber'=>'UDO-ENG-B2-U01',
            'name'=>'Unidad 19 — Environment and responsibility','intro'=>'Third and mixed conditionals; cause and result; IELTS map labelling.',
            'html'=> <<<'HTML'
<h2>Unit 19 — Environment and responsibility</h2>
<p><strong>Tiempo guiado:</strong> 35 minutos. <strong>Destrezas:</strong> Listening, Reading, Writing y Speaking.</p>
<h3>Objetivos</h3><ul><li>Usar third conditional y mixed conditionals para hablar de arrepentimientos y resultados presentes.</li><li>Enlazar causas y consecuencias con because of, due to, as a result y consequently.</li><li>Seguir un mapa mientras escuchas indicaciones de un parque ecológico.</li><li>Planear un ensayo de opinión IELTS Task 2.</li></ul>
<h3>Vocabulario</h3><table><thead><tr><th>English</th><th>Español</th><th>Collocation</th></tr></thead><tbody>
<tr><td>sustainable / emission</td><td>sostenible / emisión</td><td>sustainable development; reduce emissions</td></tr>
<tr><td>greenhouse gas / carbon footprint</td><td>gas de efecto invernadero / huella de carbono</td><td>release greenhouse gases; reduce your footprint</td></tr>
<tr><td>fossil fuel / deforestation</td><td>combustible fósil / deforestación</td><td>burn fossil fuels; rapid deforestation</td></tr>
<tr><td>habitat / endangered / biodiversity</td><td>hábitat / en peligro / biodiversidad</td><td>natural habitat; endangered species</td></tr>
<tr><td>drought / landfill / consumption</td><td>sequía / vertedero / consumo</td><td>severe drought; landfill site; reduce consumption</td></tr>
<tr><td>tackle / contribute to / raise awareness</td><td>abordar / contribuir a / concienciar</td><td>tackle a problem; contribute to pollution</td></tr>
</tbody></table>
<h3>Grammar — Third and mixed conditionals</h3>
<p><strong>Third conditional:</strong> if + past perfect, would have + past participle. Se refiere a una situación pasada que ya no se puede cambiar: <em>If we had acted earlier, the forest would have survived.</em></p>
<table><thead><tr><th>Tipo</th><th>Estructura</th><th>Ejemplo</th></tr></thead><tbody>
<tr><td>Third</td><td>If + had + participle; would have + participle</td><td>If they hadn't built the road, the animals wouldn't have left.</td></tr>
<tr><td>Mixed: past → present</td><td>If + past perfect; would + base</td><td>If I had studied biology, I would be a scientist now.</td></tr>
<tr><td>Mixed: present → past</td><td>If + past simple; would have + participle</td><td>If I were more careful, I would have noticed the leak.</td></tr>
</tbody></table>
<p>También puedes usar <em>could have</em> o <em>might have</em> para posibilidad. <strong>Because of / due to</strong> van seguidos de sustantivo; <strong>as a result / consequently / therefore</strong> conectan una consecuencia completa.</p>
<h3>Listening — A visit to Greenfield Eco-Park</h3><blockquote><p>Welcome to Greenfield Eco-Park. You enter through the main gate at the bottom of the map. Straight ahead, the visitor centre is the large building on the left of the path. The recycling workshop is opposite the visitor centre, on the right. Behind the workshop there is a vegetable garden, and next to the garden you will find the café, which uses only local food. If you continue to the end of the path, you will reach the lake. Our solar panels are in the field in the top right corner, beyond the café. Please do not walk across that field; it is a protected area for wildlife.</p></blockquote>
<h3>Reading — A town that said no to landfill</h3><blockquote><p>In 2015 the town of Marlow sent almost all household waste to a landfill site. Rather than build a bigger one, the council introduced three bins, banned single-use plastic bags and opened a repair café in the library. Within five years, the amount of waste going to landfill had fallen by 70 per cent. Some residents were unhappy at first, but sales did not change. Environmental experts say the success depended on clear rules and constant communication. Other towns are studying the model, although it cannot be copied without adapting it to local conditions.</p></blockquote>
<h3>Exam focus — IELTS Listening Section 2 and Task 2</h3><p>Antes de escuchar, identifica entrada, camino y orientación del mapa. Sigue las instrucciones espaciales: <em>opposite, next to, behind, beyond</em>. En Task 2 planifica una introducción con tesis, dos párrafos con razón y ejemplo y una conclusión que responda a todos los aspectos.</p>
<h3>Practice</h3><ol><li>If the council ___ the factory earlier, the river would have stayed clean. (close)</li><li>If we hadn't wasted so much water, we ___ (not have) a drought now.</li><li>The drought was severe. ___, prices rose. (As a result / Because of)</li><li>Write one third conditional and one mixed conditional.</li></ol><p><strong>Respuestas:</strong> had closed; wouldn't have; As a result.</p>
HTML
        ],
        2 => [
            'section'=>'B2.2 — Work and careers','idnumber'=>'UDO-ENG-B2-U02',
            'name'=>'Unidad 20 — Work and careers','intro'=>'Wish / if only; deductions about the past; formal letters and IELTS Speaking Part 2.',
            'html'=> <<<'HTML'
<h2>Unit 20 — Work and careers</h2>
<p><strong>Tiempo guiado:</strong> 35 minutos. <strong>Destrezas:</strong> Listening, Reading, Writing y Speaking.</p>
<h3>Objetivos</h3><ul><li>Expresar deseos y arrepentimientos con wish e if only.</li><li>Hacer deducciones del pasado con must have, might have y can't have.</li><li>Emparejar títulos con párrafos en IELTS Reading.</li><li>Desarrollar un monólogo de dos minutos y escribir una carta formal o TOEFL email.</li></ul>
<h3>Vocabulario de empleo</h3><table><thead><tr><th>English</th><th>Español</th><th>Collocation</th></tr></thead><tbody>
<tr><td>career / qualification</td><td>carrera profesional / titulación</td><td>a career in medicine; gain a qualification</td></tr>
<tr><td>workload / promotion / resign</td><td>carga de trabajo / ascenso / renunciar</td><td>a heavy workload; win a promotion; resign from a post</td></tr>
<tr><td>applicant / vacancy / redundancy</td><td>candidato / vacante / despido por reestructuración</td><td>job applicant; fill a vacancy</td></tr>
<tr><td>remote / commute / rewarding</td><td>remoto / desplazarse / gratificante</td><td>remote working; a long commute; a rewarding job</td></tr>
<tr><td>income / cope with / burn out</td><td>ingresos / afrontar / agotarse</td><td>regular income; cope with pressure; burn out</td></tr>
<tr><td>work-life balance / take on</td><td>equilibrio vida-trabajo / asumir</td><td>healthy work-life balance; take on responsibility</td></tr>
</tbody></table>
<h3>Grammar — Wish, if only and past deduction</h3>
<table><thead><tr><th>Situación</th><th>Estructura</th><th>Ejemplo</th></tr></thead><tbody>
<tr><td>Deseo presente</td><td>wish + past simple</td><td>I wish I had more free time.</td></tr>
<tr><td>Arrepentimiento pasado</td><td>wish + past perfect</td><td>I wish I had studied law.</td></tr>
<tr><td>Queja por conducta ajena</td><td>wish + would + base</td><td>I wish my manager would listen.</td></tr>
<tr><td>Deducción casi segura</td><td>must have + participle</td><td>He must have missed the train.</td></tr>
<tr><td>Posibilidad</td><td>might/may/could have + participle</td><td>She might have forgotten.</td></tr>
<tr><td>Casi imposible</td><td>can't/couldn't have + participle</td><td>They can't have left; the lights are on.</td></tr>
</tbody></table>
<p>Con <em>be</em> usa <em>were</em> en deseos irreales. No uses <em>would</em> para tus propios deseos: <em>I wish I had more time</em>. Para deducir, no uses <em>mustn't have</em>; usa <em>can't have</em>.</p>
<h3>Listening — Where is Daniel?</h3><blockquote><p>Daniel didn't come to the meeting this morning. That's strange. He must have forgotten; he was very busy last week. I don't think so. He can't have forgotten; he wrote it in his diary on Friday. Then he might have been stuck in traffic. The main road was closed after the accident. Maybe he went to see a customer. Look, he says he has a fever and is working from home. He must have caught it from his daughter.</p></blockquote>
<h3>Reading — Flexible working at Northway Ltd</h3><blockquote><p>Northway Ltd offers flexible working to employees who have completed six months of service. Staff may start between 7.30 and 10.00 and finish eight hours later. Employees may work from home up to two days a week if their manager agrees. Extra hours must be approved in advance; overtime without permission will not be paid. Anyone unhappy with these arrangements should speak first to their line manager and then to Human Resources within 14 days.</p></blockquote>
<h3>Exam focus — IELTS Reading and Speaking Part 2</h3><p>En matching headings, lee los títulos y luego identifica la idea principal de cada párrafo, no una palabra suelta. En Speaking Part 2, prepara durante un minuto palabras clave y desarrolla el tema durante uno o dos minutos.</p>
<h3>Practice</h3><ol><li>I wish I ___ more free time. (have)</li><li>I wish I ___ (study) law when I was younger.</li><li>The lights are off and the door is locked. They ___ left already. (must)</li><li>Write one wish about the present and one regret about the past.</li></ol><p><strong>Respuestas:</strong> had; had studied; must have.</p>
HTML
        ],
        3 => [
            'section'=>'B2.3 — Science and technology','idnumber'=>'UDO-ENG-B2-U03',
            'name'=>'Unidad 21 — Science and technology','intro'=>'Passive voice in all tenses, modals and reporting structures; academic processes.',
            'html'=> <<<'HTML'
<h2>Unit 21 — Science and technology</h2>
<p><strong>Tiempo guiado:</strong> 40 minutos. <strong>Destrezas:</strong> Listening, Reading, Writing y Speaking.</p>
<h3>Objetivos</h3><ul><li>Usar pasiva en presente, pasado, present perfect, futuro, continuo y con modales.</li><li>Reportar creencias con It is said that… y X is believed to…</li><li>Describir un proceso en IELTS Academic Task 1.</li><li>Completar resúmenes de lectura y tomar notas de una conferencia.</li></ul>
<h3>Vocabulario científico</h3><table><thead><tr><th>English</th><th>Español</th><th>Collocation</th></tr></thead><tbody>
<tr><td>innovation / breakthrough</td><td>innovación / avance decisivo</td><td>technological innovation; major breakthrough</td></tr>
<tr><td>artificial intelligence / automation</td><td>IA / automatización</td><td>develop artificial intelligence; factory automation</td></tr>
<tr><td>experiment / evidence / analyse</td><td>experimento / evidencia / analizar</td><td>carry out an experiment; strong evidence; analyse results</td></tr>
<tr><td>laboratory / discovery / prototype</td><td>laboratorio / descubrimiento / prototipo</td><td>research laboratory; make a discovery; build a prototype</td></tr>
<tr><td>outdated / cutting-edge</td><td>obsoleto / de vanguardia</td><td>outdated technology; cutting-edge research</td></tr>
<tr><td>rely on / surveillance / enable</td><td>depender de / vigilancia / permitir</td><td>rely heavily on; under surveillance; enable someone to do</td></tr>
</tbody></table>
<h3>Grammar — Passive voice and reporting passive</h3>
<table><thead><tr><th>Tiempo / forma</th><th>Ejemplo</th></tr></thead><tbody><tr><td>Present simple</td><td>The data is analysed daily.</td></tr><tr><td>Past simple</td><td>The vaccine was approved in 2020.</td></tr><tr><td>Present perfect</td><td>A new prototype has been built.</td></tr><tr><td>Future</td><td>Results will be published next year.</td></tr><tr><td>Modal</td><td>Waste must be reduced.</td></tr><tr><td>Continuous</td><td>The test is being repeated.</td></tr></tbody></table>
<p>Pasiva de reporte: <em>It is said that robots will replace workers</em> o <em>Robots are said to replace workers</em>. Para un hecho pasado: <em>The drug is believed to have been discovered by accident</em>. Usa <em>by</em> si el agente importa; omítelo si es desconocido u obvio.</p>
<h3>Listening — Artificial intelligence in medicine</h3><blockquote><p>Today I'd like to talk about how artificial intelligence is used in hospitals. Computer systems are trained on thousands of medical scans, so they learn to recognise early signs of disease. In one study, a system detected tumours in nine out of ten cases. Doctors are being helped to write reports faster, which gives them more time with patients. It is believed that these tools work best when a doctor checks every result. Finally, patient privacy must be protected because scans contain personal information.</p></blockquote>
<h3>Process — How a wind turbine produces electricity</h3><ol><li>Wind turns the blades.</li><li>The blades turn a shaft inside the housing.</li><li>A gearbox increases the speed of the shaft.</li><li>A generator changes the movement into electricity.</li><li>A transformer raises the voltage for transport.</li><li>Power lines carry the electricity to homes and factories.</li></ol>
<h3>Reading — Growing food without soil</h3><blockquote><p>Vertical farming grows crops in stacked layers inside buildings. Plants are placed on shelves under LED lights and fed with water containing nutrients, so no soil is needed. Since conditions are computer-controlled, vegetables can be harvested all year. The method uses much less water than traditional farming and reduces transport distances. However, lights and climate systems require considerable electricity, and start-up costs are high. At present, leafy vegetables and herbs are grown profitably, while staple crops such as wheat and rice are not suitable. Experts believe vertical farming will complement rather than replace conventional agriculture.</p></blockquote>
<h3>Exam focus — IELTS Academic Task 1 process and TOEFL</h3><p>En un proceso, incluye introducción, overview con el número de etapas y dos párrafos describiendo las etapas en orden. No des opiniones. En un resumen, lee primero los espacios y decide qué clase de palabra falta; las respuestas aparecen en el mismo orden que el texto.</p>
<h3>Practice</h3><ol><li>A new vaccine ___ (develop) in our laboratory last year.</li><li>The results ___ (publish) next month.</li><li>Rewrite: They are repairing the machine.</li><li>Complete: It ___ (believe) that robots will replace some jobs.</li></ol><p><strong>Respuestas:</strong> was developed; will be published; The machine is being repaired; is believed.</p>
HTML
        ],
        4 => [
            'section'=>'B2.4 — Health and lifestyle','idnumber'=>'UDO-ENG-B2-U04',
            'name'=>'Unidad 22 — Health and lifestyle','intro'=>'Gerund and infinitive, meaning changes, health and lifestyle.',
            'html'=> <<<'HTML'
<h2>Unit 22 — Health and lifestyle</h2>
<p><strong>Tiempo guiado:</strong> 35 minutos. <strong>Destrezas:</strong> Listening, Reading, Writing y Speaking.</p>
<h3>Objetivos</h3><ul><li>Elegir gerund o infinitive después de verbos comunes.</li><li>Distinguir stop doing / stop to do, remember doing / remember to do y try doing / try to do.</li><li>Responder preguntas de opción múltiple en una conversación de IELTS Listening Section 3.</li><li>Debatir causas y soluciones en Speaking Part 3 y Task 2.</li></ul>
<h3>Vocabulario de salud</h3><table><thead><tr><th>English</th><th>Español</th><th>Collocation</th></tr></thead><tbody>
<tr><td>nutrition / obesity</td><td>nutrición / obesidad</td><td>good nutrition; childhood obesity</td></tr><tr><td>sedentary / balanced</td><td>sedentario / equilibrado</td><td>sedentary lifestyle; balanced diet</td></tr><tr><td>anxiety / treatment / diagnose</td><td>ansiedad / tratamiento / diagnosticar</td><td>suffer from anxiety; medical treatment; be diagnosed with</td></tr><tr><td>prescription / life expectancy</td><td>receta / esperanza de vida</td><td>on prescription; average life expectancy</td></tr><tr><td>chronic / immune system / wellbeing</td><td>crónico / sistema inmune / bienestar</td><td>chronic illness; mental wellbeing</td></tr><tr><td>junk food / recover / quit / habit</td><td>comida chatarra / recuperarse / dejar / hábito</td><td>avoid junk food; recover from; quit smoking; break a habit</td></tr></tbody></table>
<h3>Grammar — Gerund and infinitive</h3>
<table><thead><tr><th>Después de…</th><th>Forma</th><th>Ejemplo</th></tr></thead><tbody>
<tr><td>enjoy, avoid, suggest, keep, consider, mind, give up, admit, risk</td><td>gerund (-ing)</td><td>She avoids eating junk food.</td></tr>
<tr><td>decide, hope, plan, manage, afford, refuse, agree, promise, expect</td><td>to + infinitive</td><td>He decided to quit smoking.</td></tr>
<tr><td>start, begin, like, love, hate, prefer</td><td>ambos, significado similar</td><td>I like running / to run.</td></tr>
<tr><td>preposiciones (in, at, of, before, after)</td><td>gerund</td><td>She is interested in joining a gym.</td></tr>
</tbody></table>
<p>El significado cambia: <em>stop doing</em> = dejar de hacerlo; <em>stop to do</em> = parar para hacerlo. <em>Remember doing</em> = recordar algo realizado; <em>remember to do</em> = no olvidar hacerlo. <em>Try doing</em> = probar un método; <em>try to do</em> = intentar. También: <em>look forward to meeting</em>.</p>
<h3>Listening — A project about sleep</h3><blockquote><p>Have you decided what to include in our sleep project? I suggest starting with teenagers. Many avoid going to bed before midnight. The survey says most keep using their phones in bed. A lot of students manage to sleep only five hours on school days. Should we interview a doctor? I'd like to ask about the immune system. We can't afford to spend too much time, so let's choose between the doctor and the school nurse. I'll try calling her tomorrow. I'll remember to prepare the questions tonight.</p></blockquote>
<h3>Reading — Is it time to rethink the office chair?</h3><blockquote><p>Doctors warn that a sedentary lifestyle is linked to heart disease and back problems. Some companies offer standing desks and walking meetings. These measures are a step in the right direction, but standing for eight hours is not healthy either; the body needs regular movement. A five-minute walk every hour may do more good than an expensive desk. Employers should encourage staff to take short breaks instead of measuring how long they stay at their screens. Workers who feel trusted are generally less stressed and more productive.</p></blockquote>
<h3>Exam focus — IELTS Listening Section 3 / Speaking Part 3</h3><p>En una conversación académica, lee las opciones antes de escuchar. Los hablantes pueden cambiar de opinión: espera la decisión final. En Speaking Part 3, desarrolla 4–5 frases con opinión, razón, ejemplo y contraste.</p>
<h3>Practice</h3><ol><li>He decided ___ smoking. (quit)</li><li>She avoids ___ junk food. (eat)</li><li>I look forward to ___ (see) you.</li><li>Stop ___ a bottle of water means pausar el camino para comprarla. (buy)</li></ol><p><strong>Respuestas:</strong> to quit; eating; seeing; to buy.</p>
HTML
        ],
        5 => [
            'section'=>'B2.5 — Society and education','idnumber'=>'UDO-ENG-B2-U05',
            'name'=>'Unidad 23 — Society and education','intro'=>'Reported speech, reporting verbs, contrast and concession.',
            'html'=> <<<'HTML'
<h2>Unit 23 — Society and education</h2><p><strong>Tiempo guiado:</strong> 40 minutos. <strong>Destrezas:</strong> Listening, Reading, Writing y Speaking.</p>
<h3>Objetivos</h3><ul><li>Reportar afirmaciones, preguntas y órdenes con variedad de reporting verbs.</li><li>Usar conectores de contraste: whereas, nevertheless, despite e in spite of.</li><li>Completar un formulario durante Listening Section 1 y encontrar información en párrafos.</li><li>Escribir un ensayo “discuss both views” y responder a Academic Discussion TOEFL.</li></ul>
<h3>Vocabulario social y educativo</h3><table><thead><tr><th>English</th><th>Español</th><th>Example / Collocation</th></tr></thead><tbody>
<tr><td>curriculum / literacy</td><td>plan de estudios / alfabetización</td><td>national curriculum; adult literacy</td></tr><tr><td>tuition fees / enrol</td><td>matrícula / matricularse</td><td>pay tuition fees; enrol on a course</td></tr><tr><td>vocational / compulsory</td><td>técnico / obligatorio</td><td>vocational training; compulsory subject</td></tr><tr><td>inequality / discrimination / poverty</td><td>desigualdad / discriminación / pobreza</td><td>reduce inequality; racial discrimination</td></tr><tr><td>welfare / tolerance / stereotype</td><td>bienestar / tolerancia / estereotipo</td><td>welfare system; challenge a stereotype</td></tr><tr><td>peer pressure / role model / diversity</td><td>presión de grupo / modelo a seguir / diversidad</td><td>resist peer pressure; positive role model; cultural diversity</td></tr></tbody></table>
<h3>Grammar — Reported speech and contrast</h3>
<table><thead><tr><th>Original</th><th>Reported</th><th>Nota</th></tr></thead><tbody>
<tr><td>I have finished.</td><td>He said he had finished.</td><td>present perfect → past perfect</td></tr>
<tr><td>Where do you live?</td><td>She asked me where I lived.</td><td>sin inversión</td></tr>
<tr><td>Do you like music?</td><td>He asked if/whether I liked music.</td><td>yes/no → if or whether</td></tr>
<tr><td>Close the door.</td><td>She told me to close the door.</td><td>orden → told + object + to</td></tr>
<tr><td>Don't be late.</td><td>He told us not to be late.</td><td>orden negativa → not to</td></tr>
</tbody></table>
<p>Reporting verbs: <em>admit, claim, explain, insist, promise, warn + that</em>; <em>advise, remind, warn, invite + object + to</em>; <em>admit, deny, suggest, recommend + gerund</em>; <em>accuse of, apologise for, insist on + gerund</em>.</p>
<p><strong>Contrast:</strong> however/nevertheless abren frase nueva; whereas/while unen ideas opuestas; although/even though + sujeto y verbo; despite/in spite of + sustantivo o gerund. No digas <em>despite of</em>.</p>
<h3>Listening — Enrolling in an evening course</h3><blockquote><p>Good morning, Riverside College. I'd like to enrol on the evening course in digital skills. Can I take your surname? It's Mendes. The classes are on Thursday evenings, from six to eight o'clock. The standard fee is ninety pounds, but students pay only seventy-five. Are you a student? Yes, I study at the university. Then it's seventy-five pounds. You can pay by card at the first lesson.</p></blockquote>
<h3>Reading — Who should pay for university?</h3><blockquote><p>In Norway and Germany, public universities charge little or no tuition fees. Supporters say education is a right and society benefits when talented students from poor families can study. In countries such as the United States and Australia, students usually pay fees and often take out loans. Defenders argue graduates earn higher salaries and should contribute to the cost of their degrees. Critics warn that debt discourages students from poor families. A third option is a graduate tax: students pay nothing while studying, but later pay a small percentage of their income. Economists say this is fairer, although difficult to administer.</p></blockquote>
<h3>Exam focus</h3><p>En Listening Section 1, los hablantes suelen corregir cifras: escribe la versión final. En matching information lee primero las preguntas y localiza la evidencia textual. En “discuss both views”, dedica un párrafo a cada postura y deja clara tu opinión.</p>
<h3>Practice</h3><ol><li>She said, “I have finished.” → She said she ___ finished.</li><li>“Do you work here?” → He asked me ___ I worked there.</li><li>Despite ___ (be) expensive, the course is popular.</li><li>He ___ me that he was busy. (said/told)</li></ol><p><strong>Respuestas:</strong> had; if/whether; being; told.</p>
HTML
        ],
        6 => [
            'section'=>'B2.6 — Travel, culture and globalisation','idnumber'=>'UDO-ENG-B2-U06',
            'name'=>'Unidad 24 — Travel, culture and globalisation','intro'=>'Paraphrasing, collocations, chart description and exam time management.',
            'html'=> <<<'HTML'
<h2>Unit 24 — Travel, culture and globalisation</h2><p><strong>Tiempo guiado:</strong> 40 minutos. <strong>Destrezas:</strong> Listening, Reading, Writing y Speaking.</p>
<h3>Objetivos</h3><ul><li>Parafrasear oraciones sin cambiar el sentido y usar collocations frecuentes.</li><li>Describir tendencias y comparar datos en un gráfico (IELTS Academic Task 1).</li><li>Entender un tour guiado a velocidad normal y leer un aviso cotidiano.</li><li>Gestionar el tiempo de una prueba completa; TOEFL Take an Interview y Read in Daily Life.</li></ul>
<h3>Vocabulario</h3><table><thead><tr><th>English</th><th>Español</th><th>Collocation</th></tr></thead><tbody>
<tr><td>tourism / destination / heritage</td><td>turismo / destino / patrimonio</td><td>mass tourism; holiday destination; cultural heritage</td></tr><tr><td>itinerary / accommodation / sightseeing</td><td>itinerario / alojamiento / visitas</td><td>detailed itinerary; book accommodation; go sightseeing</td></tr><tr><td>globalisation / multinational / migration</td><td>globalización / multinacional / migración</td><td>effects of globalisation; multinational company</td></tr><tr><td>emigrate / settle / overcrowded</td><td>emigrar / establecerse / abarrotado</td><td>emigrate to Canada; settle abroad; overcrowded city</td></tr><tr><td>authentic / mass tourism / landmark</td><td>auténtico / turismo masivo / hito</td><td>authentic cuisine; historic landmark</td></tr><tr><td>hospitality / journey / trip</td><td>hospitalidad / viaje largo / viaje corto</td><td>hospitality industry; long journey; short trip</td></tr></tbody></table>
<h3>Grammar — Paraphrasing and collocations</h3>
<p>Paraphrase = expresar la misma idea con palabras diferentes. Tres técnicas: (1) sinónimos (<em>rise → increase</em>), (2) cambiar clase de palabra (<em>Tourism increased → There was an increase in tourism</em>), (3) cambiar estructura (activa ↔ pasiva; although ↔ despite). Nunca cambies el sentido ni las cifras.</p>
<table><thead><tr><th>Función</th><th>Expresiones</th></tr></thead><tbody>
<tr><td>Ascenso</td><td>rose sharply / increased steadily / grew by 5%</td></tr>
<tr><td>Descenso</td><td>fell slightly / dropped dramatically / declined gradually</td></tr>
<tr><td>Estabilidad</td><td>remained stable / stayed the same / levelled off</td></tr>
<tr><td>Comparación</td><td>higher than / twice as high as / considerably lower</td></tr>
<tr><td>Proporción</td><td>a quarter of / the majority of / approximately 40%</td></tr>
</tbody></table>
<p>Collocations: <em>make a decision, take a risk, do research, pay attention, heavy traffic, strong evidence, raise awareness, reach a conclusion</em>. No traduzcas verbo por verbo.</p>
<h3>Listening — The Old Harbour Heritage Walk</h3><blockquote><p>Welcome to the Old Harbour Heritage Walk. We meet in front of the clock tower, not at the museum, and leave at ten o'clock. The walk lasts two hours. The ticket costs twelve euros, and children under ten travel free. We stop at the old fish market, where one of the oldest families in town tells the story of the harbour. There is a café on the way, but do bring a hat; there is not much shade. Please remember that this is an authentic working harbour, so keep away from the boats.</p></blockquote>
<h3>Reading — The price of popularity</h3><blockquote><p>Every summer, the old town of Valdora receives more than five times as many visitors as residents. Tourism provides jobs and income, but crowds are changing the town. Rents have risen, traditional shops have been replaced by souvenir stalls, and residents complain about noise and rubbish. The council has limited tour buses and introduced a small daily charge for day visitors, which is used to repair historic buildings. Researchers suggest encouraging tourists to visit in autumn and spring and to stay longer in surrounding villages so the benefits are shared more evenly.</p></blockquote>
<h3>Chart practice — International visitors</h3>
<table><thead><tr><th>Country (millions)</th><th>2005</th><th>2015</th><th>2025</th></tr></thead><tbody><tr><td>Beachland</td><td>4</td><td>7</td><td>11</td></tr><tr><td>Mountainia</td><td>6</td><td>6</td><td>8</td></tr><tr><td>Islandia</td><td>2</td><td>5</td><td>9</td></tr></tbody></table>
<h3>Exam focus</h3><p>Task 1: introduction (paraphrase), overview (tendencias principales sin números), dos párrafos con comparaciones y cifras. No expliques causas ni des opiniones. En una prueba completa respeta los tiempos de Listening, Reading, Writing y Speaking; en avisos diarios busca el detalle concreto.</p>
<h3>Practice</h3><ol><li>Choose the best paraphrase: “The number of visitors rose sharply.”</li><li>Please ___ attention to the safety instructions. (pay/give/do)</li><li>The population ___ (double) since 2000.</li><li>Write a sentence comparing two figures without changing their values.</li></ol><p><strong>Respuestas:</strong> There was a sharp rise in visitor numbers; pay; has doubled.</p>
HTML
        ],
    ];
}
function udo_english_b2_question_sets(): array {
    return [
        1 => [
            ["If the council ___ the factory earlier, the river would have stayed clean.",["had closed","would close","closes","has closed"],0,"Third conditional: if + past perfect."],
            ["If we hadn't wasted so much water, we ___ a drought now.",["wouldn't have","wouldn't have had","didn't have","won't have"],0,"Mixed conditional (past cause → present result): would + base verb."],
            ["The forest might ___ survived if the road had not been built.",["has","have","had","having"],1,"Might have + past participle."],
            ["The drought was severe. ___, the price of rice rose.",["Because of","As a result","Despite","Although"],1,"As a result introduces a consequence clause."],
            ["Where is the visitor centre on the Greenfield map?",["At the end of the path","On the left near the main gate","Behind the workshop","In the top right field"],1,"The visitor centre is the large building on the left of the path."],
            ["What is opposite the visitor centre?",["The café","The recycling workshop","The lake","The solar panels"],1,"The workshop is opposite the visitor centre."],
            ["What does the café use?",["Imported ingredients","Only local food","Solar energy","Recycled plates"],1,"The guide says it uses only local food."],
            ["The solar panels are in a protected field.",[],1,"The guide says the field is protected for wildlife.","truefalse"],
            ["The town sent most household waste to landfill in ______.",["2015"],0,"The text says in 2015.","shortanswer"],
            ["By how much had landfill waste fallen within five years?",["50%","60%","70%","80%"],2,"The passage says 70 per cent."],
            ["The repair café opened in the ______.",["library"],0,"It opened in the library.","shortanswer"],
            ["Which structure expresses a past cause and a present result?",["If I had acted, I would have acted.","If I had studied biology, I would be a scientist now.","If I study, I will pass.","If I were there, I would help."],1,"Mixed conditional: past perfect in if-clause, would + base in result."]
        ],
        2 => [
            ["I wish I ___ more free time during the week.",["have","would have","had","will have"],2,"Wish + past simple for an unreal present wish."],
            ["I wish I ___ law when I was younger.",["studied","had studied","would study","study"],1,"Wish + past perfect expresses past regret."],
            ["I wish my manager ___ interrupting me.",["stops","would stop","stopped","has stopped"],1,"Wish + would for another person's behaviour."],
            ["The lights are off and the door is locked. They ___ left already.",["can't have","must have","must","would have"],1,"Must have + past participle expresses a strong deduction."],
            ["Why was Daniel absent from the meeting?",["He forgot the date.","He was stuck in traffic.","He visited a customer.","He had a fever."],3,"His email says he has a fever and is working from home."],
            ["Daniel's colleague thinks he must have caught the illness from his ______.",["daughter"],0,"The colleague says he must have caught it from his daughter.","shortanswer"],
            ["Employees may start work between ______ and 10.00.",["7.30"],0,"The policy says between 7.30 and 10.00.","shortanswer"],
            ["How many days a week may staff work from home?",["One","Two","Three","Four"],1,"They may work from home up to two days a week."],
            ["Overtime without permission will be paid.",[],0,"The passage says it will not be paid.","truefalse"],
            ["How many months of service are needed before flexible working is available?",["Three","Four","Six","Twelve"],2,"Employees must complete six months of service."],
            ["Which phrase means a job that is available?",["promotion","vacancy","redundancy","income"],1,"Vacancy means an available job."],
            ["They ___ have left; the lights are still on.",["can't","must","should","would"],0,"Can't have is used for a strong negative deduction."]
        ],
        3 => [
            ["A new vaccine ___ in our laboratory last year.",["was developed","developed","has developed","is developing"],0,"Past simple passive: was + past participle."],
            ["The results ___ next month.",["publish","will be published","will publish","are publishing"],1,"Future passive: will be + past participle."],
            ["The experiment ___ twice already.",["has repeated","has been repeated","have been repeated","was repeating"],1,"Present perfect passive."],
            ["It ___ that robots will replace some workers.",["expects","is expected","has expect","was expecting"],1,"Reporting passive: It is expected that…" ],
            ["In the medical lecture, computer systems are trained on thousands of medical ______.",["scans"],0,"The speaker says medical scans.","shortanswer"],
            ["How many cases did the system detect tumours in?",["Seven out of ten","Eight out of ten","Nine out of ten","All cases"],2,"The speaker says nine out of ten cases."],
            ["Why must patient privacy be protected?",["Scans contain personal information.","Hospitals are short of staff.","The computers are old.","The system is expensive."],0,"The scans contain personal information."],
            ["Which stage follows the gearbox in the wind turbine process?",["The blades stop.","A generator changes movement into electricity.","Power lines carry electricity.","The transformer turns the blades."],1,"The generator changes the movement into electricity."],
            ["Vertical farms use soil for all crops.",[],0,"The passage says no soil is needed.","truefalse"],
            ["Vertical farms can harvest vegetables all year round.",[],1,"The passage states that crops can be harvested all year.","truefalse"],
            ["Which two types of plants are grown profitably at present?",["Leafy vegetables and herbs"],0,"Those are the crops mentioned.","shortanswer"],
            ["Choose the correct modal passive sentence.",["Waste must reduce.","Waste must be reduced.","Waste must been reduced.","Waste must reduced."],1,"Modal + be + past participle."]
        ],
        4 => [
            ["He decided ___ smoking after the doctor's warning.",["quitting","to quit","quit","quits"],1,"Decide + to-infinitive."],
            ["She avoids ___ junk food on weekdays.",["to eat","eat","eaten","eating"],3,"Avoid + gerund."],
            ["I'm looking forward to ___ you.",["see","seeing","to see","seen"],1,"Look forward to + gerund; to is a preposition."],
            ["I stopped ___ a bottle of water on the way to the gym. (I paused my journey.)",["buying","to buy","bought","buy"],1,"Stop to do = stop one activity in order to do another."],
            ["What does Mark suggest for the sleep project?",["Starting with teenagers","Interviewing a surgeon first","Avoiding phones","Studying adult diets"],0,"He says: I suggest starting with teenagers."],
            ["How many hours do some students manage to sleep on school days?",["Four","Five","Six","Seven"],1,"The speaker says five hours."],
            ["Which is one effect of a sedentary lifestyle mentioned in the reading?",["Heart disease","Better eyesight","Faster learning","Stronger bones"],0,"The text links sedentary lifestyle with heart disease and back problems."],
            ["What do employers need to encourage?",["Longer meetings","Short breaks","More screen time","Standing for eight hours"],1,"The author says employers should encourage short breaks."],
            ["The writer thinks standing for eight hours is healthy.",[],0,"The passage says standing for eight hours is not healthy either.","truefalse"],
            ["Which word means a condition that lasts for a long time?",["balanced","sedentary","chronic","urgent"],2,"Chronic means long-lasting."],
            ["Which sentence is grammatically correct?",["I enjoy cooking healthy meals.","She suggested to go home.","He refused take the medicine.","We look forward to meet you."],0,"Enjoy is followed by a gerund; suggest is normally followed by a gerund or a that-clause; refuse takes the to-infinitive; look forward to is followed by a gerund."],
            ["You should remember ___ your tablets before bed.",["to take","taking","take","to taking"],0,"Remember to do = not forget to do."]
        ],
        5 => [
            ["'I have finished.' → He said he ___ finished.",["has","had","will have","would have"],1,"Present perfect usually backshifts to past perfect."],
            ["'Where do you live?' → She asked me where I ___.",["did live","live","lived","was live"],2,"Reported question: no inversion, past simple."],
            ["'Close the door.' → She told me ___ the door.",["close","closing","to close","closed"],2,"Tell + object + to-infinitive."],
            ["Despite ___ expensive, the course is popular.",["be","being","is","to be"],1,"Despite + gerund or noun."],
            ["What is the standard fee for the digital skills course?",["£75","£80","£90","£95"],2,"The standard fee is ninety pounds."],
            ["What fee do students pay?",["£70","£75","£85","£90"],1,"Students pay seventy-five pounds."],
            ["Which paragraph describes a graduate tax?",["A","B","C","D"],2,"The final paragraph describes the graduate tax, so the answer is paragraph C."],
            ["What is one criticism of student loans?",["They are too easy to obtain.","They discourage students from poor families.","They make tuition free.","They reduce salaries."],1,"Critics say debt discourages students from poor families."],
            ["Public universities in Norway and Germany charge little or no tuition fees.",[],1,"The passage states this.","truefalse"],
            ["A graduate tax is easy to administer.",[],0,"The text says it is difficult to administer.","truefalse"],
            ["Which word means required by law?",["vocational","compulsory","minority","tolerant"],1,"Compulsory means obligatory."],
            ["He ___ me that he was busy.",["said","spoke","talked","told"],3,"Tell is followed by a person."]
        ],
        6 => [
            ["Which is the best paraphrase of 'The number of visitors rose sharply'?",["There was a sharp rise in visitor numbers.","Visitors became very sharp.","The number of visitors stayed the same.","A few visitors arrived."],0,"A noun phrase paraphrases the original verb phrase."],
            ["Please ___ attention to the safety instructions.",["give","do","put","pay"],3,"Collocation: pay attention."],
            ["Tourism ___ since 2000.",["double","has doubled","doubled yesterday","is double"],1,"Present perfect for a change continuing to now."],
            ["The bar chart shows visitor numbers in 2025. Which country had the highest figure?",["Mountainia","Islandia","Beachland","All were equal"],2,"Beachland had 11 million."],
            ["The number of visitors to Mountainia ___ between 2005 and 2015.",["remained stable"],0,"The figure was 6 million in both years.","shortanswer"],
            ["Where does the Old Harbour tour begin?",["At the museum","At the clock tower","At the fish market","At the harbour gate"],1,"The guide says in front of the clock tower."],
            ["How much does the tour ticket cost?",["8 euros","10 euros","12 euros","15 euros"],2,"The ticket costs twelve euros."],
            ["Children under ______ travel free.",["ten"],0,"The guide says children under ten travel free.","shortanswer"],
            ["Tourists should keep away from the boats.",[],1,"The guide says keep away from the boats.","truefalse"],
            ["What does the notice say about the swimming pool?",["It is closed on Monday from 9 to 1.","It is open all day Monday.","It is closed for the whole week.","It is free on Monday."],0,"The notice says the pool is closed for cleaning on Monday from 9 a.m. to 1 p.m."],
            ["Guests should inform reception before ______ on the day of departure to extend their stay.",["11 a.m."],0,"The notice says before 11 a.m.","shortanswer"],
            ["Choose the correct collocation.",["do a mistake","make a decision","make research","do a risk"],1,"Make a decision is a standard collocation."]
        ]
    ];
}
function udo_english_b2_ensure_page(stdClass $course, int $section, array $page): bool {
    global $CFG, $DB, $USER;

    require_once($CFG->dirroot . '/course/modlib.php');
    $cm = $DB->get_record('course_modules', [
        'course' => $course->id,
        'idnumber' => $page['idnumber'],
    ], '*', IGNORE_MISSING);
    if ($cm) {
        udo_english_a1_ensure_lesson_view_completion($course, $cm);
        if ($page['idnumber'] === 'UDO-ENG-B2-GUIDE') {
            udo_english_a1_open_update_page_copy($course, $cm, [
                'content' => [
                    'La prueba de logro está diseñada sobre 45 minutos de referencia: Listening, Reading y gramática en el cuestionario; Writing y Speaking en dos actividades con evaluación docente. Las rúbricas de esta versión son piloto y requieren aprobación y calibración académica. No se emiten certificados ni se garantizan puntuaciones IELTS/TOEFL.'
                    => 'La prueba de logro tiene 45 minutos de referencia: Listening, Reading y gramática en el cuestionario; Writing y Speaking se completan en actividades separadas con revisión docente. Speaking final consiste en una grabación de audio de aproximadamente cuatro minutos que el docente escucha y califica después mediante rúbrica. La entrega no concede aprobación automática. Las rúbricas de esta versión son piloto y requieren aprobación y calibración académica. No se emiten certificados ni se garantizan puntuaciones IELTS/TOEFL.',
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

function udo_english_b2_attach_unit_audio(stdClass $course): array {
    global $CFG, $DB;

    require_once($CFG->dirroot . '/lib/filelib.php');
    $items = [
        1 => ['idnumber' => 'UDO-ENG-B2-U01', 'filename' => 'udo_b2_u19_dialogue.mp3'],
        2 => ['idnumber' => 'UDO-ENG-B2-U02', 'filename' => 'udo_b2_u20_dialogue.mp3'],
        3 => ['idnumber' => 'UDO-ENG-B2-U03', 'filename' => 'udo_b2_u21_dialogue.mp3'],
        4 => ['idnumber' => 'UDO-ENG-B2-U04', 'filename' => 'udo_b2_u22_dialogue.mp3'],
        5 => ['idnumber' => 'UDO-ENG-B2-U05', 'filename' => 'udo_b2_u23_dialogue.mp3'],
        6 => ['idnumber' => 'UDO-ENG-B2-U06', 'filename' => 'udo_b2_u24_dialogue.mp3'],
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
        $marker = '<!-- UDO_B2_AUDIO_U' . sprintf('%02d', $unit) . ' -->';
        if (udo_english_a1_page_has_historical_evidence($course, $cm)) {
            $storedhistoricalfile = $fs->get_file($context->id, 'mod_page', 'content', 0, '/', $item['filename']);
            $expectedfilename = s($item['filename']);
            if (!str_contains((string)$page->content, $marker)
                    || !str_contains((string)$page->content, '<source src="@@PLUGINFILE@@/' . $expectedfilename . '"')
                    || !str_contains((string)$page->content, '<a href="@@PLUGINFILE@@/' . $expectedfilename . '">')
                    || !$storedhistoricalfile
                    || $storedhistoricalfile->is_directory()) {
                mtrace('udo: HOLD REVIEW — historical B2 lesson page preserved; missing audio/content requires a versioned page migration; unit=' . $unit . '.');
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
                . '<section class="udo-b2-listening-practice">'
                . '<h3>Listening practice — Unit ' . (18 + $unit) . '</h3>'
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

function udo_english_b2_writing_tasks(): array {
    return [
        1 => ['idnumber'=>'UDO-ENG-B2-U01-WRITING','name'=>'Writing — Unit 19: Environmental responsibility essay','prompt'=>'<p><strong>Task:</strong> Write an IELTS-style opinion essay of at least 250 words: “Environmental problems can only be solved by international cooperation. To what extent do you agree or disagree?” State your position, develop two reasons, give examples and conclude. Use at least one third or mixed conditional and cause/result connectors.</p>'],
        2 => ['idnumber'=>'UDO-ENG-B2-U02-WRITING','name'=>'Writing — Unit 20: Formal letter about working hours','prompt'=>'<p><strong>Task:</strong> Write a formal letter of about 150 words to your manager. Your working hours are causing problems. Explain the problem, say how it affects you and suggest a solution. Use an appropriate greeting and closing, polite requests and precise work vocabulary.</p>'],
        3 => ['idnumber'=>'UDO-ENG-B2-U03-WRITING','name'=>'Writing — Unit 21: Describe a technical process','prompt'=>'<p><strong>Task:</strong> Describe the wind-turbine process from the lesson in at least 150 words, using an introduction, an overview and the stages in order. Use passive voice in different tenses and sequence expressions. Do not give opinions.</p>'],
        4 => ['idnumber'=>'UDO-ENG-B2-U04-WRITING','name'=>'Writing — Unit 22: Health problems and solutions','prompt'=>'<p><strong>Task:</strong> Write an essay of at least 250 words: “More and more people suffer from health problems caused by a sedentary lifestyle. What are the causes and what can be done to solve them?” Use a clear structure, relevant examples, gerund/infinitive patterns and at least one complex sentence.</p>'],
        5 => ['idnumber'=>'UDO-ENG-B2-U05-WRITING','name'=>'Writing — Unit 23: Discuss both views','prompt'=>'<p><strong>Task:</strong> Write a discuss-both-views essay of at least 250 words: “Some people believe university education should be free for everyone. Others think students should pay for their own studies.” Discuss both views and give your opinion. Use contrast and concession connectors and at least two reporting verbs.</p>'],
        6 => ['idnumber'=>'UDO-ENG-B2-U06-WRITING','name'=>'Writing — Unit 24: Describe tourism trends','prompt'=>'<p><strong>Task:</strong> Write an IELTS Academic Task 1 report of at least 150 words describing the fictional visitor chart from the lesson. Include an introduction, an overview, key trends and comparisons. Paraphrase the task and use varied trend verbs and collocations; do not speculate about causes.</p>'],
    ];
}
function udo_english_b2_speaking_pages(): array {
    return [
        1 => ['name'=>'Speaking practice — Unit 19: Environmental responsibility','prompt'=>'Habla durante dos minutos sobre una decisión ambiental que una ciudad debería haber tomado antes. Explica qué ocurrió, qué habría cambiado y cuál sería el resultado hoy. Usa third o mixed conditional y conectores de causa/consecuencia.'],
        2 => ['name'=>'Speaking practice — Unit 20: Career and regrets','prompt'=>'Habla durante dos minutos sobre un trabajo que te gustaría realizar. Explica las cualificaciones necesarias, por qué sería gratificante y qué decisión pasada cambiarías. Usa wish/if only y must have/might have/can’t have para hacer deducciones.'],
        3 => ['name'=>'Speaking practice — Unit 21: Science and innovation','prompt'=>'Explica un avance científico o proceso tecnológico que conozcas. Describe cómo se desarrolla, qué beneficios ofrece y qué riesgos puede tener. Usa pasiva en distintos tiempos y una estructura de reporte (It is believed that…).'],
        4 => ['name'=>'Speaking practice — Unit 22: Health and society','prompt'=>'Responde: ¿por qué a algunas personas les cuesta llevar un estilo de vida saludable y qué pueden hacer gobiernos y empleadores? Da opinión, razón, ejemplo y contraste. Usa verbos seguidos de gerund/infinitive correctamente.'],
        5 => ['name'=>'Speaking practice — Unit 23: Education and equality','prompt'=>'Compara dos sistemas de financiación de la educación superior. Reporta lo que dos personas podrían decir, explica ventajas y desventajas y concluye con tu opinión. Usa reported speech y conectores de concesión.'],
        6 => ['name'=>'Speaking practice — Unit 24: Travel and globalisation','prompt'=>'Describe un lugar que te gustaría visitar y debate si el turismo siempre beneficia a las comunidades locales. Incluye opinión, razones, ejemplo, contraste y un segundo condicional. Parafrasea para no repetir palabras.'],
    ];
}
function udo_english_b2_ensure_speaking_practice(stdClass $course, int $unit, array $task): bool {
    global $CFG, $DB, $USER;

    require_once($CFG->dirroot . '/course/modlib.php');
    $idnumber = 'UDO-ENG-B2-U' . sprintf('%02d', $unit) . '-SPEAKING-PRACTICE';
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
        'intro' => 'Práctica oral autónoma del nivel B2.',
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

function udo_english_b2_final_questions(): array {
    return [
        ["When does the cafeteria close?", ["At two o'clock","At three o'clock","At four o'clock","At five o'clock"], 1, "The guide says the cafeteria closes at three."],
        ["Classes start at ______.", ["nine"], 0, "The guide says classes start at nine.", "shortanswer"],
        ["Where is the library on the ground-floor plan?", ["On the left of the entrance","On the right of the entrance","At the end of the corridor","Halfway along the corridor"], 2, "The library is at the end of the corridor, facing the entrance."],
        ["According to the community-garden speaker, what is the main difficulty?", ["A lack of volunteers","The cost of seeds","Keeping the land","Bad weather"], 2, "The speaker says the main difficulty is keeping the land."],
        ["One in ______ projects closes within five years.", ["three"], 0, "The speaker says one in three projects closes within five years.", "shortanswer"],
        ["Which heading best matches paragraph C?", ["The reasons services closed","A change in public attitude","Problems that slow progress","Ideas to make tickets cheaper"], 2, "Paragraph C explains obstacles: cost, freight timetables and ticket prices."],
        ["What makes night-train timetables difficult to arrange?", ["The trains stop at too many stations.","The tracks are also used by freight trains at night.","There are too few passengers.","The railway companies have no new carriages."], 1, "The passage says tracks are often used by freight trains at night."],
        ["Tickets for night trains can cost more than a budget flight.", [], 1, "Paragraph C says tickets can cost more than a budget flight.", "truefalse"],
        ["If I ___ harder at school, I would have a better job now.", ["studied","had studied","would study","study"], 1, "Mixed conditional: past cause (past perfect) and present result."],
        ["It ___ that the museum will reopen next year.", ["expects","was expecting","has expect","is expected"], 3, "Reporting passive: It is expected that…"],
        ["'Where did you park?' she asked me. → She asked me where ___.", ["I had parked","did I park","I park","had I parked"], 0, "Reported question: no inversion and past simple backshifts."],
        ["I wish I ___ more money last year; now I can't afford the trip.", ["saved","would save","had saved","save"], 2, "Wish + past perfect expresses a past regret."],
        ["The lights were on and the car was outside, so they ___ left yet.", ["can't have","must have","might have","should have"], 0, "Can't have expresses a strong deduction that something did not happen."],
        ["Which is the best paraphrase of 'Many students gave up studying because of the high fees'?", ["Fees fell and more students enrolled.","Students are happy to pay high fees.","Many students study because fees are high.","High fees caused many students to abandon their studies."], 3, "The paraphrase preserves the original meaning using synonyms and a new structure."],
        ["___ the heavy traffic, we arrived on time.", ["Despite","Although","However","Whereas"], 0, "Despite + noun phrase; the other options need different structures."]
    ];
}
function udo_english_b2_attach_question_audio(
    int $cmid,
    int $questionid,
    string $filename,
    string $marker,
    string $heading
): void {
    global $CFG, $DB;
    require_once($CFG->dirroot . '/lib/filelib.php');
    if (udo_english_a1_question_source_change_blocked($cmid, $questionid, $marker, 'B2 Listening audio')) {
        return;
    }
    $source = '/usr/local/share/udo-audio/' . $filename;
    if (!is_readable($source) || filesize($source) < 1000) {
        throw new moodle_exception('B2 listening audio is missing or invalid: ' . $filename);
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
function udo_english_b2_attach_final_map(int $cmid, int $questionid): void {
    global $DB;
    $question=$DB->get_record('question',['id'=>$questionid],'*',MUST_EXIST);
    $marker='<!-- UDO_B2_ACHIEVEMENT_MAP -->';
    if(!str_contains((string)$question->questiontext,$marker)) {
        if (udo_english_a1_question_source_change_blocked($cmid, $questionid, $marker, 'B2 Listening map')) {
            return;
        }
        $html=$marker
            . '<section><h3>Listening map — Northbridge Language Centre</h3>'
            . '<p>Use the audio to identify the rooms. The map is schematic and not to scale.</p>'
            . '<table class="generaltable" style="max-width:520px;text-align:center">'
            . '<tbody><tr><td colspan="3"><strong>End of corridor</strong></td></tr>'
            . '<tr><td></td><td style="border:1px solid;padding:14px"><strong>Room 3</strong></td><td></td></tr>'
            . '<tr><td style="border:1px solid;padding:14px"><strong>Room 4</strong></td><td><strong>Corridor</strong></td><td style="border:1px solid;padding:14px"><strong>Room 5</strong></td></tr>'
            . '<tr><td style="border:1px solid;padding:14px"><strong>Room 1</strong></td><td style="border:1px solid;padding:14px"><strong>Main entrance</strong></td><td style="border:1px solid;padding:14px"><strong>Room 2</strong></td></tr>'
            . '</tbody></table></section><hr>';
        $question->questiontext=$html.(string)$question->questiontext;
        $question->questiontextformat=FORMAT_HTML;
        $DB->update_record('question',$question);
    }
}

function udo_english_b2_attach_final_reading(int $cmid, int $questionid): void {
    global $DB;
    $question=$DB->get_record('question',['id'=>$questionid],'*',MUST_EXIST);
    $marker='<!-- UDO_B2_ACHIEVEMENT_READING -->';
    if(!str_contains((string)$question->questiontext,$marker)) {
        if (udo_english_a1_question_source_change_blocked($cmid, $questionid, $marker, 'B2 Reading passage')) {
            return;
        }
        $html=$marker
            . '<section><h3>Reading — The return of the night train</h3>'
            . '<p><strong>Paragraph A.</strong> Night trains were once expected to disappear. During the 1990s, cheap flights and fast motorways led several countries to close their sleeper services, and many carriages were sold.</p>'
            . '<p><strong>Paragraph B.</strong> Recently, however, demand has grown again. Passengers who are worried about carbon emissions say that a train journey produces far less pollution than the same flight. Several railway companies have therefore ordered new carriages, and some routes have been restored.</p>'
            . '<p><strong>Paragraph C.</strong> Yet there are obstacles. Building new carriages is expensive, and the tracks are often used by freight trains at night, which makes timetables difficult to arrange. Tickets can also cost more than a budget flight, so critics argue that night trains will attract only wealthy travellers.</p>'
            . '<p><strong>Paragraph D.</strong> Supporters reply that governments could help by reducing track charges. They also point out that passengers save the cost of a hotel room, because they sleep on the train. If these measures were introduced, night trains might become a realistic alternative for millions of people.</p>'
            . '<p>Read the four paragraphs and answer questions 6–8.</p></section><hr>';
        $question->questiontext=$html.(string)$question->questiontext;
        $question->questiontextformat=FORMAT_HTML;
        $DB->update_record('question',$question);
    }
}
function udo_english_b2_attach_final_language_heading(int $cmid, int $questionid): void {
    global $DB;

    $question = $DB->get_record('question', ['id' => $questionid], '*', MUST_EXIST);
    $marker = '<!-- UDO_B2_ACHIEVEMENT_LANGUAGE -->';
    if (!str_contains((string)$question->questiontext, $marker)) {
        if (udo_english_a1_question_source_change_blocked($cmid, $questionid, $marker, 'B2 Language heading')) {
            return;
        }
        $html = $marker
            . '<section class="udo-b2-achievement-language">'
            . '<h3>Language use — Grammar and everyday English</h3>'
            . '<p>Answer questions 9–15.</p></section><hr>';
        $question->questiontext = $html . (string)$question->questiontext;
        $question->questiontextformat = FORMAT_HTML;
        $DB->update_record('question', $question);
    }
}

function udo_english_b2_verify_integrity(stdClass $course, array $build): array {
    global $CFG, $DB;
    require_once($CFG->dirroot . '/grade/grading/lib.php');
    require_once($CFG->dirroot . '/grade/grading/form/rubric/lib.php');
    require_once($CFG->dirroot . '/completion/criteria/completion_criteria_activity.php');

    $checks = [];
    $assert = static function(string $name, bool $passed) use (&$checks): void {
        $checks[$name] = $passed;
        if (!$passed) throw new coding_exception('B2 course integrity check failed: ' . $name);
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
    $pluginvalue = static function(int $assignmentid, string $plugin, string $name = 'enabled') use ($DB): string {
        return (string)$DB->get_field('assign_plugin_config', 'value', [
            'assignment' => $assignmentid,
            'subtype' => 'assignsubmission',
            'plugin' => $plugin,
            'name' => $name,
        ], IGNORE_MISSING);
    };

    $assert('course is the separate UDO B2 pilot',(string)$course->idnumber==='UDO-ENG-B2');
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
        $pagecm=$getcm('UDO-ENG-B2-U'.$unitid);
        $page=$DB->get_record('page',['id'=>$pagecm->instance],'*',MUST_EXIST);
        $assert('unit '.$unit.' lesson page exists',str_contains((string)$page->name,'Unidad '.(18+$unit)));
        $pagecontext=context_module::instance((int)$pagecm->id);
        $filename='udo_b2_u'.sprintf('%02d',18+$unit).'_dialogue.mp3';
        $audio=$fs->get_file($pagecontext->id,'mod_page','content',0,'/',$filename);
        $assert('unit '.$unit.' audio player and MP3 exist',
            str_contains((string)$page->content,'UDO_B2_AUDIO_U'.$unitid) && (bool)$audio && !$audio->is_directory());

        $quizcm=$getcm('UDO-ENG-B2-Q-U'.$unitid);
        $quiz=$DB->get_record('quiz',['id'=>$quizcm->instance],'*',MUST_EXIST);
        $assert('unit '.$unit.' quiz has 12 questions',(int)$DB->count_records('quiz_slots',['quizid'=>$quiz->id])===12);
        $grade=grade_item::fetch(['itemtype'=>'mod','itemmodule'=>'quiz','iteminstance'=>$quiz->id,'itemnumber'=>0]);
        $assert('unit '.$unit.' quiz has formative 70 percent reference',
            $grade && abs((float)$grade->gradepass-70.0)<0.001
            && (int)$quizcm->completion===COMPLETION_TRACKING_AUTOMATIC
            && (int)$quizcm->completionpassgrade===1
            && (int)$quizcm->completiongradeitemnumber===0);
        $unitquizcmids[$unit]=(int)$quizcm->id;$allcoursecmids[]=(int)$quizcm->id;

        $writingcm=$getcm('UDO-ENG-B2-U'.$unitid.'-WRITING');
        // The post-build quality gate switches completion from receipt to teacher-awarded grade.
        $writing=$DB->get_record('assign',['id'=>$writingcm->instance],'*',MUST_EXIST);
        $assert('unit '.$unit.' Writing accepts online text only',
            $pluginvalue((int)$writing->id,'onlinetext')==='1'
            && $pluginvalue((int)$writing->id,'file')==='0');
        $assert('unit '.$unit.' has active B2 rubric',$rubricready((int)$writingcm->id));
        $unitwritingcmids[$unit]=(int)$writingcm->id;$allcoursecmids[]=(int)$writingcm->id;

        $speakingcm=$getcm('UDO-ENG-B2-U'.$unitid.'-SPEAKING-PRACTICE');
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

    $finalcm=$getcm('UDO-ENG-B2-Q-ACHIEVEMENT');
    $finalquiz=$DB->get_record('quiz',['id'=>$finalcm->instance],'*',MUST_EXIST);
    $assert('B2 provisional objective practice has 15 questions',(int)$DB->count_records('quiz_slots',['quizid'=>$finalquiz->id])===15);
    $assert('B2 objective quiz is labelled provisional pending source-blueprint alignment',
        str_contains((string)$finalquiz->name,'provisional')
        && str_contains((string)$finalquiz->intro,'NO ES UNA PRUEBA ESTANDARIZADA')
        && str_contains((string)$finalquiz->intro,'20 preguntas por unidad')
        && str_contains((string)$finalquiz->intro,'no incluyen archivos de audio MP3/WAV'));
    $historicalattempts=$DB->count_records('quiz_attempts',['quiz'=>$finalquiz->id]);
    $assert('B2 objective defaults apply before first use; historical settings are preserved',
        $historicalattempts>0 || ((int)$finalquiz->timelimit===1680 && (int)$finalquiz->questionsperpage===0 && (int)$finalquiz->attempts<=1));
    $historicalattempts=$DB->count_records('quiz_attempts',['quiz'=>$finalquiz->id]);
    $assert('B2 completion defaults apply before first use; existing completion policy is preserved',
        $historicalattempts>0 || ((int)$finalquiz->completionminattempts===1
            && $finalcm->completiongradeitemnumber===null && (int)$finalcm->completionpassgrade===0));

    $question=static function(string $name) use ($DB,$build): stdClass {
        return $DB->get_record_sql(
            "SELECT q.* FROM {question} q JOIN {question_versions} qv ON qv.questionid=q.id
             JOIN {question_bank_entries} qbe ON qbe.id=qv.questionbankentryid
             WHERE qbe.questioncategoryid=:categoryid AND qv.version=1 AND q.name=:questionname",
            ['categoryid'=>(int)$build['categoryid'],'questionname'=>$name],MUST_EXIST);
    };
    foreach([
        ['Q01','udo_b2_achievement_map.mp3','UDO_B2_ACHIEVEMENT_LISTENING_ONE'],
        ['Q04','udo_b2_achievement_gardens.mp3','UDO_B2_ACHIEVEMENT_LISTENING_TWO'],
    ] as [$number,$filename,$marker]) {
        $q=$question('UDO-ENG-B2-Q-ACHIEVEMENT_'.$number);
        $file=$fs->get_file(context_module::instance((int)$finalcm->id)->id,'question','questiontext',(int)$q->id,'/',$filename);
        $assert('final '.$number.' contains Listening audio',
            (bool)$file && str_contains((string)$q->questiontext,$marker));
    }
    $mapquestion=$question('UDO-ENG-B2-Q-ACHIEVEMENT_Q03');
    $assert('final Listening map is embedded in question 3',
        str_contains((string)$mapquestion->questiontext,'UDO_B2_ACHIEVEMENT_MAP'));
    $languagequestion=$question('UDO-ENG-B2-Q-ACHIEVEMENT_Q09');
    $assert('final Language section is embedded in question 9',
        str_contains((string)$languagequestion->questiontext,'UDO_B2_ACHIEVEMENT_LANGUAGE'));
    $q06=$question('UDO-ENG-B2-Q-ACHIEVEMENT_Q06');
    $assert('final Reading passage is embedded in question 6',
        str_contains((string)$q06->questiontext,'UDO_B2_ACHIEVEMENT_READING'));

    $types=$DB->get_records_sql(
        "SELECT q.qtype, COUNT(1) AS total FROM {question} q
         JOIN {question_versions} qv ON qv.questionid=q.id
         JOIN {question_bank_entries} qbe ON qbe.id=qv.questionbankentryid
         WHERE qbe.questioncategoryid=:categoryid AND qv.version=1 GROUP BY q.qtype",
        ['categoryid'=>(int)$build['categoryid']]);
    $typed=[];foreach($types as $type)$typed[$type->qtype]=(int)$type->total;
    $assert('B2 final has short-answer items',!empty($typed['shortanswer']));
    $assert('B2 final has true/false items',!empty($typed['truefalse']));
    $assert('B2 final has multiple-choice items',!empty($typed['multichoice']));

    $core=array_merge(array_values($unitquizcmids),array_values($unitwritingcmids));
    $assert('final quiz waits for all six unit quizzes and all six Writing submissions',
        $hasrequirements((int)$finalcm->id,$core));

    $finalwritingcm=$getcm('UDO-ENG-B2-FINAL-WRITING');
    $finalwriting=$DB->get_record('assign',['id'=>$finalwritingcm->instance],'*',MUST_EXIST);
    $writinghistory = udo_english_a1_cm_has_historical_evidence($finalwritingcm);
    $assert('final Writing accepts online text for new cohorts; historical task mode is preserved',
        $writinghistory || ($pluginvalue((int)$finalwriting->id,'onlinetext')==='1'
            && $pluginvalue((int)$finalwriting->id,'file')==='0'
            && (int)$finalwriting->nosubmissions===0));
    $assert('final Writing has an active rubric; historical completion policy is preserved',
        $rubricready((int)$finalwritingcm->id)
        && ($writinghistory || $finalwritingcm->completiongradeitemnumber!==null));
    $assert('final Writing waits for all unit evidence and objective quiz',
        $hasrequirements((int)$finalwritingcm->id,array_merge($core,[(int)$finalcm->id])));

    $finalspeakingcm=$getcm('UDO-ENG-B2-FINAL-SPEAKING');
    $finalspeaking=$DB->get_record('assign',['id'=>$finalspeakingcm->instance],'*',MUST_EXIST);
    $speakinghistory = udo_english_a1_cm_has_historical_evidence($finalspeakingcm);
    $speakingfiles=$pluginvalue((int)$finalspeaking->id,'file','maxfilesubmissions');
    $speakingtypes=$pluginvalue((int)$finalspeaking->id,'file','filetypeslist');
    $speakingsize=$pluginvalue((int)$finalspeaking->id,'file','maxsubmissionsizebytes');
    $asyncspeaking=(int)$finalspeaking->nosubmissions===0
        && $pluginvalue((int)$finalspeaking->id,'onlinetext')==='0'
        && $pluginvalue((int)$finalspeaking->id,'file')==='1'
        && $speakingfiles==='1' && $speakingtypes==='.mp3,.m4a,.ogg'
        && (int)$speakingsize>0 && (int)$speakingsize<=10*1024*1024;
    if(!$speakinghistory && $asyncspeaking)$asyncspeaking=$speakingsize===(string)udo_english_a1_speaking_file_limit_bytes($course);
    $legacyspeaking=(int)$finalspeaking->nosubmissions===1
        && $pluginvalue((int)$finalspeaking->id,'onlinetext')==='0'
        && $pluginvalue((int)$finalspeaking->id,'file')==='0';
    $assert('final Speaking accepts one audio file for new cohorts; historical task modality is preserved',
        $speakinghistory?($asyncspeaking||$legacyspeaking):$asyncspeaking);
    $assert('final Speaking has an active rubric; historical completion policy is preserved',
        $rubricready((int)$finalspeakingcm->id)
        && ($speakinghistory || $finalspeakingcm->completiongradeitemnumber!==null));
    $assert('final Speaking waits for final Writing grading',
        $hasrequirements((int)$finalspeakingcm->id,array_merge($core,[(int)$finalcm->id,(int)$finalwritingcm->id])));

    $allcoursecmids=array_merge($allcoursecmids,[(int)$finalcm->id,(int)$finalwritingcm->id,(int)$finalspeakingcm->id]);
    foreach($allcoursecmids as $cmid) {
        $criterion=completion_criteria_activity::fetch(['course'=>$course->id,'moduleinstance'=>$cmid]);
        $activitycm=$DB->get_record('course_modules',['id'=>$cmid],'*',MUST_EXIST);
        $historicalactivity=udo_english_a1_cm_has_historical_evidence($activitycm);
        $assert('B2 activity has a completion criterion or is held with historical evidence '.$cmid,
            (bool)$criterion || $historicalactivity);
    }
    return ['passed'=>count(array_filter($checks)),'total'=>count($checks),'questiontypes'=>$typed,'checks'=>$checks];
}
function udo_english_b2_build_course(): void {
    global $CFG,$DB,$USER;
    require_once($CFG->dirroot.'/course/lib.php');
    require_once($CFG->dirroot.'/course/modlib.php');
    require_once($CFG->dirroot.'/lib/gradelib.php');
    require_once($CFG->dirroot.'/mod/quiz/lib.php');
    require_once($CFG->dirroot.'/mod/quiz/locallib.php');

    if (!function_exists('udo_english_a1_build_one_quiz')
        || !function_exists('udo_english_a1_ensure_open_assignment')
        || !function_exists('udo_english_a1_ensure_final_skill_assignment')) {
        throw new coding_exception('Shared Moodle assessment helpers are not available for B2.');
    }

    $language=$DB->get_record('course_categories',['idnumber'=>'UDO-ENG'],'id',MUST_EXIST);
    $categoryid=udo_english_ensure_category(
        'Nivel B2',(int)$language->id,'UDO-ENG-B2',
        'Curso piloto B2: unidades 19–24 sobre medioambiente, trabajo, ciencia, salud, sociedad y globalización. Pendiente de aprobación y calibración académica.'
    );
    $course=$DB->get_record('course',['idnumber'=>'UDO-ENG-B2'],'*',IGNORE_MISSING);
    $created=false;
    if(!$course) {
        $course=create_course((object)[
            'category'=>$categoryid,'fullname'=>'Inglés B2 — Comunicación independiente (piloto)',
            'shortname'=>'UDO-ENG-B2','idnumber'=>'UDO-ENG-B2',
            'summary'=>'<p>Curso piloto B2 con seis unidades completas, audios de práctica, seis cuestionarios, seis tareas Writing con rúbricas B2, seis páginas Speaking de práctica y una prueba de logro de cuatro destrezas.</p><p>Writing y Speaking final requieren revisión docente; Speaking se entrega como una grabación de audio de aproximadamente cuatro minutos y se califica asincrónicamente mediante rúbrica. La carga del archivo no concede aprobación automática. Las rúbricas son provisionales; el curso no emite certificados ni acredita oficialmente nivel MCER, IELTS o TOEFL.</p>',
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
    udo_english_a1_open_update_course_summary_copy($course, [
        'Writing se revisa mediante rúbrica docente y Speaking se observa en directo.'
            => 'Writing y Speaking final requieren revisión docente; Speaking se entrega como una grabación de audio de aproximadamente cuatro minutos y se califica asincrónicamente mediante rúbrica. La carga del archivo no concede aprobación automática.',
    ]);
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

    $pages=udo_english_b2_unit_pages();$pagescreated=0;
    $previous=$USER;$USER=get_admin();
    try {
        foreach($pages as $number=>$page) {
            $section=$DB->get_record('course_sections',['course'=>$course->id,'section'=>$number],'*',MUST_EXIST);
            if(trim((string)$section->name)==='' || ($number===0 && $section->name==='General')) {
                $section->name=$page['section'];$section->summary='<p>'.s($page['intro']).'</p>';
                $section->summaryformat=FORMAT_HTML;$section->timemodified=time();$DB->update_record('course_sections',$section);
            }
            if(udo_english_b2_ensure_page($course,(int)$number,$page))$pagescreated++;
        }
    } finally{$USER=$previous;}

    $audio=udo_english_b2_attach_unit_audio($course);
    $writingtasks=udo_english_b2_writing_tasks();$speakingtasks=udo_english_b2_speaking_pages();
    $writingcmids=[];$assignmentscreated=0;$rubricscreated=0;$speakingcreated=0;
    foreach($writingtasks as $unit=>$task) {
        $writingcmids[$unit]=udo_english_a1_ensure_open_assignment(
            $course,$unit,$unit,$task,'writing',$assignmentscreated,$rubricscreated,'B2'
        );
        if(udo_english_b2_ensure_speaking_practice($course,$unit,$speakingtasks[$unit]))$speakingcreated++;
    }

    $sets=udo_english_b2_question_sets();$quizcmids=[];
    $previous=$USER;$USER=get_admin();
    try {
        foreach($sets as $unit=>$questions) {
            $quiz=udo_english_a1_build_one_quiz(
                $course,$unit,'UDO-ENG-B2-Q-U'.sprintf('%02d',$unit),
                'Evaluación autocorregible — B2 Unidad '.(18+$unit),
                '<p>Responde las 12 preguntas después de estudiar la lección. Tienes intentos ilimitados para practicar. La referencia formativa para completar la unidad es 70%. Revisa las explicaciones y entrega el Writing para recibir comentarios docentes.</p>',
                $questions,70
            );
            if((int)$quiz['questions']!==12)throw new coding_exception('B2 unit '.(18+$unit).' quiz must have 12 questions.');
            $quizcmids[$unit]=(int)$quiz['cmid'];
            mtrace('udo: B2 unit '.(18+$unit).' assessment ready; questions=12; pass=70% formative.');
        }
        foreach($sets as $unit=>$questions) {
            if($unit>1) {
                $pagecm=$DB->get_record('course_modules',['course'=>$course->id,'idnumber'=>'UDO-ENG-B2-U'.sprintf('%02d',$unit)],'id',MUST_EXIST);
                udo_english_a1_apply_completion_restriction((int)$pagecm->id,[$quizcmids[$unit-1],$writingcmids[$unit-1]]);
                udo_english_a1_apply_completion_restriction($quizcmids[$unit],[$quizcmids[$unit-1],$writingcmids[$unit-1]]);
            }
            udo_english_a1_apply_completion_restriction($writingcmids[$unit],[$quizcmids[$unit]]);
        }

        $finalquestions=udo_english_b2_final_questions();
        $final=udo_english_a1_build_one_quiz(
            $course,7,'UDO-ENG-B2-Q-ACHIEVEMENT','Práctica objetiva B2 provisional — pendiente de alineación fuente',
            '<p><strong>PRÁCTICA OBJETIVA B2 PROVISIONAL — NO ES UNA PRUEBA ESTANDARIZADA.</strong> Este cuestionario contiene 15 preguntas y no reemplaza la evaluación del paquete fuente. El paquete B2 define evaluaciones objetivas de 20 preguntas por unidad para el núcleo B2.1–B2.6. El mismo paquete contiene B2.10 con una evaluación integradora suplementaria de 60 preguntas; B2.7–B2.10 son bloques suplementarios y no deben incorporarse como requisito del núcleo de seis unidades sin decisión académica expresa. El banco y el plano de esta instalación requieren un cruce de trazabilidad antes de presentarse como EX-B2-1.</p><p>Los paquetes fuente no incluyen archivos de audio MP3/WAV: sus guiones de escucha no son grabaciones. El audio sintético no debe acreditarse como Listening estandarizado. Speaking solo se acredita mediante interacción oral auténtica observada por un docente.</p><p>Este bloque se mantiene como práctica objetiva provisional, no como prueba de logro integral B2.</p>',
            $finalquestions,null,0
        );
        if((int)$final['questions']!==15)throw new coding_exception('B2 achievement quiz must have 15 questions.');
        $quizrecord=$DB->get_record('quiz',['id'=>$final['quizid']],'*',MUST_EXIST);
        $quizrecord->name='Práctica objetiva B2 provisional — pendiente de alineación fuente';
        $quizrecord->intro='<p><strong>PRÁCTICA OBJETIVA B2 PROVISIONAL — NO ES UNA PRUEBA ESTANDARIZADA.</strong> Este cuestionario contiene 15 preguntas y no reemplaza la evaluación del paquete fuente. El paquete B2 define evaluaciones objetivas de 20 preguntas por unidad para el núcleo B2.1–B2.6. El mismo paquete contiene B2.10 con una evaluación integradora suplementaria de 60 preguntas; B2.7–B2.10 son bloques suplementarios y no deben incorporarse como requisito del núcleo de seis unidades sin decisión académica expresa. El banco y el plano de esta instalación requieren un cruce de trazabilidad antes de presentarse como EX-B2-1.</p><p>Los paquetes fuente no incluyen archivos de audio MP3/WAV: sus guiones de escucha no son grabaciones. El audio sintético no debe acreditarse como Listening estandarizado. Speaking solo se acredita mediante interacción oral auténtica observada por un docente.</p><p>Este bloque se mantiene como práctica objetiva provisional, no como prueba de logro integral B2.</p>';
        $quizrecord->introformat=FORMAT_HTML;
        $objectiveattemptcount=$DB->count_records('quiz_attempts',['quiz'=>$quizrecord->id]);
        if($objectiveattemptcount===0) {
            $quizrecord->timelimit=28*60;
            $quizrecord->questionsperpage=0;
        } else if((int)$quizrecord->timelimit!==28*60 || (int)$quizrecord->questionsperpage!==0) {
            mtrace('udo: B2 objective quiz timing/pagination preserved because historical attempts exist.');
        }
        $quizrecord->timemodified=time();
        $DB->update_record('quiz',$quizrecord);

        foreach([
            ['UDO-ENG-B2-Q-ACHIEVEMENT_Q01','udo_b2_achievement_map.mp3','<!-- UDO_B2_ACHIEVEMENT_LISTENING_ONE -->','Listening — Northbridge Language Centre map'],
            ['UDO-ENG-B2-Q-ACHIEVEMENT_Q04','udo_b2_achievement_gardens.mp3','<!-- UDO_B2_ACHIEVEMENT_LISTENING_TWO -->','Listening — Community gardens in cities'],
        ] as [$name,$filename,$marker,$heading]) {
            $question=$DB->get_record_sql(
                "SELECT q.* FROM {question} q JOIN {question_versions} qv ON qv.questionid=q.id
                 JOIN {question_bank_entries} qbe ON qbe.id=qv.questionbankentryid
                 WHERE qbe.questioncategoryid=:categoryid AND qv.version=1 AND q.name=:questionname",
                ['categoryid'=>$final['categoryid'],'questionname'=>$name],MUST_EXIST);
            udo_english_b2_attach_question_audio((int)$final['cmid'],(int)$question->id,$filename,$marker,$heading);
        }
        $readingquestion=$DB->get_record_sql(
            "SELECT q.* FROM {question} q JOIN {question_versions} qv ON qv.questionid=q.id
             JOIN {question_bank_entries} qbe ON qbe.id=qv.questionbankentryid
             WHERE qbe.questioncategoryid=:categoryid AND qv.version=1 AND q.name=:questionname",
            ['categoryid'=>$final['categoryid'],'questionname'=>'UDO-ENG-B2-Q-ACHIEVEMENT_Q06'],MUST_EXIST);
        udo_english_b2_attach_final_reading((int)$final['cmid'], (int)$readingquestion->id);
        $mapquestion=$DB->get_record_sql(
            "SELECT q.* FROM {question} q JOIN {question_versions} qv ON qv.questionid=q.id
             JOIN {question_bank_entries} qbe ON qbe.id=qv.questionbankentryid
             WHERE qbe.questioncategoryid=:categoryid AND qv.version=1 AND q.name=:questionname",
            ['categoryid'=>$final['categoryid'],'questionname'=>'UDO-ENG-B2-Q-ACHIEVEMENT_Q03'],MUST_EXIST);
        udo_english_b2_attach_final_map((int)$final['cmid'], (int)$mapquestion->id);
        $languagequestion=$DB->get_record_sql(
            "SELECT q.* FROM {question} q JOIN {question_versions} qv ON qv.questionid=q.id
             JOIN {question_bank_entries} qbe ON qbe.id=qv.questionbankentryid
             WHERE qbe.questioncategoryid=:categoryid AND qv.version=1 AND q.name=:questionname",
            ['categoryid'=>$final['categoryid'],'questionname'=>'UDO-ENG-B2-Q-ACHIEVEMENT_Q09'],MUST_EXIST);
        udo_english_b2_attach_final_language_heading((int)$final['cmid'], (int)$languagequestion->id);

        $core=array_merge(array_values($quizcmids),array_values($writingcmids));
        udo_english_a1_apply_completion_restriction((int)$final['cmid'],$core);

        $finalwriting=udo_english_a1_ensure_final_skill_assignment(
            $course,7,'writing','UDO-ENG-B2-FINAL-WRITING','Writing — Prueba de logro B2',
            '<h2>Writing — B2 achievement task (12 min)</h2><p>Escribe la introducción y un párrafo central (120–150 palabras) sobre: “Some people think that governments should spend money on public transport rather than on roads. To what extent do you agree or disagree?” Parafrasea la pregunta, expresa tu postura, desarrolla una razón y añade un ejemplo. Usa vocabulario de transporte y ambiente y al menos una estructura B2.</p><p>Entrega el texto en el editor de Moodle. El docente revisará la respuesta con la rúbrica B2 piloto y dejará comentarios. No adjuntes archivos.</p>',
            'B2'
        );
        udo_english_a1_apply_completion_restriction((int)$finalwriting['cmid'],array_merge($core,[(int)$final['cmid']]));
        $finalspeaking=udo_english_a1_ensure_final_skill_assignment(
            $course,7,'speaking','UDO-ENG-B2-FINAL-SPEAKING','Speaking — Prueba oral B2 (audio asincrónico)',
            '<h2>Speaking — B2 asynchronous audio assessment</h2><p><strong>Tiempo de referencia:</strong> 4 minutos. Graba una presentación oral sobre un lugar que te gustaría visitar. Explica dónde está, qué harías allí, con quién viajarías y por qué te atrae. Después responde: Why do people travel? Does tourism always benefit a country? Justifica tus respuestas con ejemplos y matices.</p><p>Utiliza estructuras B2 como condicionales, pasiva, wish, gerund/infinitive y paráfrasis. El docente escuchará el archivo después de la entrega y calificará fluidez, desarrollo, inteligibilidad, vocabulario y control gramatical mediante la rúbrica B2 en Moodle. No se necesita una sesión en directo.</p><p>Sube un solo archivo MP3, M4A u OGG de máximo 10 MB; Moodle puede mostrar un límite menor según la configuración del sitio. No incluyas video, transcripción ni datos sensibles. La entrega no equivale por sí sola a aprobación; se requiere la calificación mínima de la rúbrica. La rúbrica es piloto y no constituye una certificación oficial.</p>',
            'B2'
        );
        udo_english_a1_apply_completion_restriction((int)$finalspeaking['cmid'],
            array_merge($core,[(int)$final['cmid'],(int)$finalwriting['cmid']]));

        $allcriteria=array_merge(array_values($quizcmids),array_values($writingcmids),[
            (int)$final['cmid'],(int)$finalwriting['cmid'],(int)$finalspeaking['cmid']
        ]);
        $criteriaadded=udo_english_a1_add_final_completion_criteria($course,$allcriteria);
        $verification=udo_english_b2_verify_integrity($course,['categoryid'=>(int)$final['categoryid']]);
        mtrace('udo: B2 integrity checks passed='.$verification['passed'].'/'.$verification['total']
            .'; qtypes='.json_encode($verification['questiontypes']));
    } finally {$USER=$previous;}

    rebuild_course_cache($course->id,true);
    mtrace('udo: B2 pilot course '.($created?'created':'ensured')
        .'; courseid='.$course->id
        .'; lesson pages created='.$pagescreated
        .'; unit audio files created='.$audio['created']
        .'; audio pages updated='.$audio['updated']
        .'; audio skipped='.$audio['skipped']
        .'; Writing assignments created='.$assignmentscreated
        .'; B2 rubrics created='.$rubricscreated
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
