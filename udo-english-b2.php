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
<p>Las seis evaluaciones de unidad usan una referencia formativa del 70%. La prueba de logro está diseñada sobre 45 minutos de referencia: Listening, Reading y gramática en el cuestionario; Writing y Speaking en dos actividades con evaluación docente. Las rúbricas de esta versión son piloto y requieren aprobación y calibración académica. No se emiten certificados ni se garantizan puntuaciones IELTS/TOEFL.</p>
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
            ["Mr Adams is retired.", ["True","False","Not Given"], 2, "The text does not mention this.", "multichoice"],
            ["The building, ___ was empty for years, is now used by families.", ["who","which","where","whose"], 1, "Which refers to things."],
            ["Choose the correct reported sentence.", ["He told me he was late.","He told that me he was late.","He said me that he was late.","He told me that he is late yesterday."], 0, "Tell + person; reported tense agrees with the past reporting verb."]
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
        $marker = '<!-- UDO_B2_AUDIO_U' . sprintf('%02d', $unit) . ' -->';
        if (!str_contains((string)$page->content, $marker)) {
            $filename = s($item['filename']);
            $audiohtml = $marker
                . '<section class="udo-b2-listening-practice">'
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

function udo_english_b2_writing_tasks(): array {
    return [
        1 => ['idnumber'=>'UDO-ENG-B2-U01-WRITING','name'=>'Writing — Unit 13: My learning journey','prompt'=>'<p><strong>Task:</strong> Write an email of 80–100 words to a course tutor. Explain what you have studied, how long you have studied it, one achievement completed in the past, and one thing you have not done yet. Use present perfect, past simple, for/since and yet.</p>'],
        2 => ['idnumber'=>'UDO-ENG-B2-U02-WRITING','name'=>'Writing — Unit 14: A childhood memory','prompt'=>'<p><strong>Task:</strong> Write 100–120 words about a childhood memory. Include the place, people, what you used to do, what was happening when a key event occurred and why you remember it. Use used to, past continuous, when and while.</p>'],
        3 => ['idnumber'=>'UDO-ENG-B2-U03-WRITING','name'=>'Writing — Unit 15: A technology trend','prompt'=>'<p><strong>Task:</strong> Describe the fictional trend data from the lesson in 100–120 words. Include an introduction, an overall summary, two comparisons and at least three accurate figures. Use rise, fall, remain stable, gradually and sharply. Do not add unsupported data.</p>'],
        4 => ['idnumber'=>'UDO-ENG-B2-U04-WRITING','name'=>'Writing — Unit 16: Opinion essay','prompt'=>'<p><strong>Task:</strong> Write an opinion essay of 120–140 words: “Should cities do more to reduce pollution, or are individuals mainly responsible?” Use four paragraphs, two reasons, one example, connectors and at least one second conditional sentence.</p>'],
        5 => ['idnumber'=>'UDO-ENG-B2-U05-WRITING','name'=>'Writing — Unit 17: Describe a process','prompt'=>'<p><strong>Task:</strong> Describe a familiar process in 100–120 words, such as how coffee, bread or a local product is made. Use passive voice in the present or past and at least four sequence expressions. Do not write instructions in the first person.</p>'],
        6 => ['idnumber'=>'UDO-ENG-B2-U06-WRITING','name'=>'Writing — Unit 18: Report a community story','prompt'=>'<p><strong>Task:</strong> Write a news summary of 100–120 words about a community project. Report what at least two people said using said that or told us that. Include two relative clauses with who, which, that or where.</p>'],
    ];
}
function udo_english_b2_speaking_pages(): array {
    return [
        1 => ['name'=>'Speaking practice — Unit 13: Learning and progress','prompt'=>'Habla durante 90 segundos sobre tus estudios o aprendizaje. Explica cuánto tiempo llevas estudiando, qué lograste en una fecha pasada, qué has mejorado y qué no has hecho todavía. Usa for/since, present perfect y past simple.'],
        2 => ['name'=>'Speaking practice — Unit 14: A childhood memory','prompt'=>'Habla durante 1–2 minutos sobre un recuerdo de infancia. Di dónde estabas, quién te acompañaba, qué solías hacer y qué ocurrió mientras hacías otra actividad. Usa used to, past continuous, when y while.'],
        3 => ['name'=>'Speaking practice — Unit 15: Technology and the future','prompt'=>'Explica cómo la tecnología ha cambiado una actividad y qué podría ocurrir en el futuro. Usa first conditional, unless y may/might. Da un ejemplo y una tendencia observada.'],
        4 => ['name'=>'Speaking practice — Unit 16: A problem and a solution','prompt'=>'Expresa una opinión sobre un problema de tu comunidad y propone una solución hipotética. Usa in my opinion, because, for example y second conditional. Responde una pregunta de seguimiento.'],
        5 => ['name'=>'Speaking practice — Unit 17: How a product is made','prompt'=>'Explica un proceso de 5–6 etapas de un producto que conozcas. Usa pasiva en presente o pasado y first, then, after that y finally.'],
        6 => ['name'=>'Speaking practice — Unit 18: News and society','prompt'=>'Resume una noticia o iniciativa comunitaria. Di qué anunciaron dos personas y comenta por qué importa. Usa reported speech y relative clauses. Añade una opinión con razón y ejemplo.'],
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
function udo_english_b2_attach_question_audio(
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
function udo_english_b2_attach_final_reading(int $questionid): void {
    global $DB;
    $question = $DB->get_record('question', ['id'=>$questionid], '*', MUST_EXIST);
    $marker = '<!-- UDO_B2_ACHIEVEMENT_READING -->';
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
function udo_english_b2_attach_final_language_heading(int $questionid): void {
    global $DB;

    $question = $DB->get_record('question', ['id' => $questionid], '*', MUST_EXIST);
    $marker = '<!-- UDO_B2_ACHIEVEMENT_LANGUAGE -->';
    if (!str_contains((string)$question->questiontext, $marker)) {
        $html = $marker
            . '<section class="udo-b2-achievement-language">'
            . '<h3>Language use — Grammar and everyday English</h3>'
            . '<p>Answer questions 11–15.</p></section><hr>';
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
    $pluginvalue=static function(int $assignmentid,string $plugin) use ($DB): string {
        return (string)$DB->get_field('assign_plugin_config','value',[
            'assignment'=>$assignmentid,'subtype'=>'assignsubmission','plugin'=>$plugin,'name'=>'enabled',
        ],IGNORE_MISSING);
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
        $assert('unit '.$unit.' lesson page exists',str_contains((string)$page->name,'Unidad '.(12+$unit)));
        $pagecontext=context_module::instance((int)$pagecm->id);
        $filename='udo_b2_u'.sprintf('%02d',12+$unit).'_dialogue.mp3';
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
        $writing=$DB->get_record('assign',['id'=>$writingcm->instance],'*',MUST_EXIST);
        $assert('unit '.$unit.' Writing accepts online text only',
            $pluginvalue((int)$writing->id,'onlinetext')==='1'
            && $pluginvalue((int)$writing->id,'file')==='0'
            && (int)$writing->completionsubmit===1);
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
    $assert('B2 achievement quiz has 15 objective questions',(int)$DB->count_records('quiz_slots',['quizid'=>$finalquiz->id])===15);
    $assert('B2 achievement quiz is 25 minutes, one page and unlimited attempts',
        (int)$finalquiz->timelimit===1500 && (int)$finalquiz->questionsperpage===0 && (int)$finalquiz->attempts===0);
    $assert('B2 objective capstone completes on attempt, not an unapproved pass grade',
        (int)$finalquiz->completionminattempts===1 && $finalcm->completiongradeitemnumber===null && (int)$finalcm->completionpassgrade===0);

    $question=static function(string $name) use ($DB,$build): stdClass {
        return $DB->get_record_sql(
            "SELECT q.* FROM {question} q JOIN {question_versions} qv ON qv.questionid=q.id
             JOIN {question_bank_entries} qbe ON qbe.id=qv.questionbankentryid
             WHERE qbe.questioncategoryid=:categoryid AND qv.version=1 AND q.name=:questionname",
            ['categoryid'=>(int)$build['categoryid'],'questionname'=>$name],MUST_EXIST);
    };
    foreach([
        ['Q01','udo_b2_achievement_volunteer.mp3','UDO_B2_ACHIEVEMENT_LISTENING_ONE'],
        ['Q04','udo_b2_achievement_bus.mp3','UDO_B2_ACHIEVEMENT_LISTENING_TWO'],
    ] as [$number,$filename,$marker]) {
        $q=$question('UDO-ENG-B2-Q-ACHIEVEMENT_'.$number);
        $file=$fs->get_file(context_module::instance((int)$finalcm->id)->id,'question','questiontext',(int)$q->id,'/',$filename);
        $assert('final '.$number.' contains Listening audio',
            (bool)$file && str_contains((string)$q->questiontext,$marker));
    }
    $q06=$question('UDO-ENG-B2-Q-ACHIEVEMENT_Q06');
    $assert('final Reading text and chart are embedded in question 6',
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
    $assert('final Writing accepts online text only',
        $pluginvalue((int)$finalwriting->id,'onlinetext')==='1'
        && $pluginvalue((int)$finalwriting->id,'file')==='0'
        && (int)$finalwriting->nosubmissions===0);
    $assert('final Writing has active B2 rubric and grading completion',
        $rubricready((int)$finalwritingcm->id) && $finalwritingcm->completiongradeitemnumber!==null);
    $assert('final Writing waits for all unit evidence and objective quiz',
        $hasrequirements((int)$finalwritingcm->id,array_merge($core,[(int)$finalcm->id])));

    $finalspeakingcm=$getcm('UDO-ENG-B2-FINAL-SPEAKING');
    $finalspeaking=$DB->get_record('assign',['id'=>$finalspeakingcm->instance],'*',MUST_EXIST);
    $assert('final Speaking is teacher observed without text or file uploads',
        (int)$finalspeaking->nosubmissions===1
        && $pluginvalue((int)$finalspeaking->id,'onlinetext')==='0'
        && $pluginvalue((int)$finalspeaking->id,'file')==='0');
    $assert('final Speaking has active B2 rubric and grading completion',
        $rubricready((int)$finalspeakingcm->id) && $finalspeakingcm->completiongradeitemnumber!==null);
    $assert('final Speaking waits for final Writing grading',
        $hasrequirements((int)$finalspeakingcm->id,array_merge($core,[(int)$finalcm->id,(int)$finalwritingcm->id])));

    $allcoursecmids=array_merge($allcoursecmids,[(int)$finalcm->id,(int)$finalwritingcm->id,(int)$finalspeakingcm->id]);
    foreach($allcoursecmids as $cmid) {
        $assert('B2 activity has course completion criterion '.$cmid,
            (bool)completion_criteria_activity::fetch(['course'=>$course->id,'moduleinstance'=>$cmid]));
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
        'Curso piloto B2: unidades 13–18 sobre aprendizaje, recuerdos, tecnología, opiniones, procesos y sociedad. Pendiente de aprobación y calibración académica.'
    );
    $course=$DB->get_record('course',['idnumber'=>'UDO-ENG-B2'],'*',IGNORE_MISSING);
    $created=false;
    if(!$course) {
        $course=create_course((object)[
            'category'=>$categoryid,'fullname'=>'Inglés B2 — Comunicación independiente (piloto)',
            'shortname'=>'UDO-ENG-B2','idnumber'=>'UDO-ENG-B2',
            'summary'=>'<p>Curso piloto B2 con seis unidades completas, audios de práctica, seis cuestionarios, seis tareas Writing con rúbricas B2, seis páginas Speaking y una prueba de logro de cuatro destrezas.</p><p>Writing se revisa mediante rúbrica docente y Speaking se observa en directo. Las rúbricas son provisionales; el curso no emite certificados ni acredita oficialmente nivel MCER, IELTS o TOEFL.</p>',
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
                'Evaluación autocorregible — B2 Unidad '.(12+$unit),
                '<p>Responde las 12 preguntas después de estudiar la lección. Tienes intentos ilimitados para practicar. La referencia formativa para completar la unidad es 70%. Revisa las explicaciones y entrega el Writing para recibir comentarios docentes.</p>',
                $questions,70
            );
            if((int)$quiz['questions']!==12)throw new coding_exception('B2 unit '.(12+$unit).' quiz must have 12 questions.');
            $quizcmids[$unit]=(int)$quiz['cmid'];
            mtrace('udo: B2 unit '.(12+$unit).' assessment ready; questions=12; pass=70% formative.');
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
            $course,7,'UDO-ENG-B2-Q-ACHIEVEMENT','Prueba de logro B2 — Listening, Reading y Language',
            '<p>Prueba de logro piloto: cinco preguntas de Listening (dos audios), cinco de Reading y gráfico, y cinco de uso del idioma. Tiempo de referencia: 25 minutos. El audio 1 aparece en la pregunta 1, el audio 2 en la pregunta 4 y la lectura con gráfico en la pregunta 6.</p><p>El cuestionario permite intentos de práctica y registra su realización. La producción escrita y la entrevista oral se completan después con revisión docente.</p>',
            $finalquestions,null,0
        );
        if((int)$final['questions']!==15)throw new coding_exception('B2 achievement quiz must have 15 questions.');
        $quizrecord=$DB->get_record('quiz',['id'=>$final['quizid']],'*',MUST_EXIST);
        $quizrecord->timelimit=25*60;$quizrecord->attempts=0;$quizrecord->questionsperpage=0;$quizrecord->timemodified=time();
        $DB->update_record('quiz',$quizrecord);

        foreach([
            ['UDO-ENG-B2-Q-ACHIEVEMENT_Q01','udo_b2_achievement_volunteer.mp3','<!-- UDO_B2_ACHIEVEMENT_LISTENING_ONE -->','Listening — Joining a beach clean-up'],
            ['UDO-ENG-B2-Q-ACHIEVEMENT_Q04','udo_b2_achievement_bus.mp3','<!-- UDO_B2_ACHIEVEMENT_LISTENING_TWO -->','Listening — The new bus route'],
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
        udo_english_b2_attach_final_reading((int)$readingquestion->id);
        $languagequestion=$DB->get_record_sql(
            "SELECT q.* FROM {question} q JOIN {question_versions} qv ON qv.questionid=q.id
             JOIN {question_bank_entries} qbe ON qbe.id=qv.questionbankentryid
             WHERE qbe.questioncategoryid=:categoryid AND qv.version=1 AND q.name=:questionname",
            ['categoryid'=>$final['categoryid'],'questionname'=>'UDO-ENG-B2-Q-ACHIEVEMENT_Q11'],MUST_EXIST);
        udo_english_b2_attach_final_language_heading((int)$languagequestion->id);

        $core=array_merge(array_values($quizcmids),array_values($writingcmids));
        udo_english_a1_apply_completion_restriction((int)$final['cmid'],$core);

        $finalwriting=udo_english_a1_ensure_final_skill_assignment(
            $course,7,'writing','UDO-ENG-B2-FINAL-WRITING','Writing — Prueba de logro B2',
            '<h2>Writing — B2 achievement task</h2><p><strong>Tiempo de referencia:</strong> 25 minutos. Escribe un ensayo de 120–150 palabras: “Should young people do volunteer work while they study, or should they concentrate only on education?” Presenta una opinión, desarrolla dos razones, añade ejemplos y concluye. Usa conectores, al menos una relative clause y una estructura condicional apropiada.</p><p>Entrega el texto en el editor de Moodle. El docente revisará la respuesta con la rúbrica B2 piloto y dejará comentarios. No adjuntes archivos. La rúbrica no es una certificación MCER oficial.</p>',
            'B2'
        );
        udo_english_a1_apply_completion_restriction((int)$finalwriting['cmid'],array_merge($core,[(int)$final['cmid']]));
        $finalspeaking=udo_english_a1_ensure_final_skill_assignment(
            $course,7,'speaking','UDO-ENG-B2-FINAL-SPEAKING','Speaking — Prueba oral B2 (observación docente)',
            '<h2>Speaking — B2 live oral assessment</h2><p><strong>Tiempo de referencia:</strong> 5–7 minutos. En una sesión en directo con un docente, habla durante 1–2 minutos sobre una persona que te ayudó cuando eras más joven. Explica quién era, qué solía hacer, un recuerdo concreto y por qué lo recuerdas. Después responde preguntas sobre voluntariado y comunidad.</p><p>El docente observará fluidez, organización, inteligibilidad, vocabulario y control de estructuras B2 y registrará la rúbrica y sus comentarios en Moodle. No se solicitan ni se aceptan archivos de voz. Puedes usar nombres y detalles ficticios.</p><p>La rúbrica es un instrumento piloto y no constituye una certificación oficial.</p>',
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
