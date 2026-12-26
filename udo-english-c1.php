<?php
// C1 pilot course builder. It reuses the version-tested Moodle quiz, assignment,
// rubric and completion helpers shared with A1. All materials remain formative;
// this file does not issue certificates or claim externally validated CEFR results.

function udo_english_c1_unit_pages(): array {
    return [
        0 => [
            'section'=>'Guía de estudio y ruta C1','idnumber'=>'UDO-ENG-C1-GUIDE',
            'name'=>'Guía de estudio — Inglés C1','intro'=>'Ruta avanzada: análisis crítico, precisión, matices y comunicación académica.',
            'html'=> <<<'HTML'
<h2>Bienvenido al nivel C1 — Dominio avanzado</h2>
<p>C1 exige comprender textos extensos y complejos, reconocer significados implícitos, producir argumentos matizados y adaptar el registro a contextos académicos, profesionales y públicos. La ruta desarrolla seis unidades con tareas IELTS Academic/General y TOEFL.</p>
<ol>
<li><strong>Unit 25 — Cities and the built environment:</strong> inversión tras expresiones negativas o restrictivas; inversión condicional; análisis de gráficos urbanos; IELTS Listening Section 3.</li>
<li><strong>Unit 26 — Money, markets and business:</strong> cleft sentences, pseudo-cleft y fronting; análisis de datos económicos; IELTS Reading y Listening Section 4.</li>
<li><strong>Unit 27 — Media, information and truth:</strong> hedging preciso, evaluación de evidencia, desinformación, registro y debate académico.</li>
<li><strong>Unit 28 — Language, culture and identity:</strong> nominalización, diversidad lingüística, identidad y lenguaje académico compacto.</li>
<li><strong>Unit 29 — Science, ethics and the future:</strong> marcadores discursivos avanzados, concesión, síntesis de evidencia y ética científica.</li>
<li><strong>Unit 30 — Law, governance and public policy:</strong> registro formal, subjuntivo mandativo, pasiva impersonal, estructuras con whereby y lenguaje jurídico.</li>
</ol>
<h3>Ruta de trabajo</h3><ol><li>Estudia el vocabulario en colocaciones y la pronunciación de la unidad.</li><li>Escucha los diálogos o conferencias a velocidad normal y toma notas.</li><li>Lee textos largos; distingue la postura del autor, el grado de certeza y la evidencia.</li><li>Resuelve el cuestionario de 12 preguntas y revisa las explicaciones.</li><li>Entrega Writing en Moodle y practica Speaking con las consignas; Speaking final se entrega como un único audio y recibe revisión docente asincrónica mediante rúbrica; la entrega no equivale a aprobación.</li></ol>
<h3>Evaluación</h3><p>Las seis pruebas de unidad tienen una referencia formativa del 70%. La evaluación integradora C1 tiene 45 minutos de referencia: cuestionario objetivo (28 min: Listening 10, Reading 10 y Language 8), Writing con revisión docente (12 min) y Speaking asincrónico en audio (5 min). El estudiante graba una defensa oral sobre un servicio público relevante y su postura ante el gasto público; el docente escucha el archivo después de la entrega y lo califica con rúbrica. No se requiere una sesión en directo y la carga del audio no equivale a aprobación. El Writing final conserva la tarea sobre bibliotecas públicas. Esta modalidad grabada adapta la entrevista oral descrita en EX-C1-1; su equivalencia académica debe ratificarse antes de usarla como decisión formal de nivel. La parte objetiva mantiene los 15 reactivos fuente, pero Listening sigue siendo práctica provisional: los audios sintéticos en-GB no cumplen AU01 de acento mixto ni AU02 en-US, permiten repetición y no tienen aprobación editorial/acústica. Las rúbricas y umbrales son piloto y requieren aprobación y calibración académica antes de decisiones formales. El curso puede emitir una constancia institucional de finalización sujeta a todos los requisitos y a la aprobación académica final; no es una certificación oficial MCER/CEFR, IELTS ni TOEFL.</p>
HTML
        ],
        1 => [
            'section'=>'C1.1 — Cities and the built environment','idnumber'=>'UDO-ENG-C1-U01',
            'name'=>'Unidad 25 — Cities and the built environment','intro'=>'Inversión avanzada, condicionales invertidos y descripción de gráficos urbanos.',
            'html'=> <<<'HTML'
<h2>Unit 25 — Cities and the built environment</h2><p><strong>Tiempo guiado:</strong> 40 minutos. <strong>Destrezas:</strong> Listening, Reading, Writing y Speaking.</p>
<h3>Objetivos</h3><ul><li>Usar inversión tras never, rarely, not only, only after y under no circumstances.</li><li>Formar condicionales invertidos con had, were y should.</li><li>Describir tendencias urbanas en un gráfico IELTS Academic Task 1 o escribir una queja formal.</li><li>Seguir opiniones en un seminario y resumir posturas.</li></ul>
<h3>Vocabulario urbano</h3><table><thead><tr><th>English</th><th>Español</th><th>Collocation</th></tr></thead><tbody>
<tr><td>urban sprawl / infrastructure</td><td>expansión urbana / infraestructura</td><td>uncontrolled urban sprawl; transport infrastructure</td></tr>
<tr><td>congestion / gentrification</td><td>congestión / gentrificación</td><td>traffic congestion; rapid gentrification</td></tr>
<tr><td>affordable housing / zoning</td><td>vivienda asequible / zonificación</td><td>provide affordable housing; zoning regulations</td></tr>
<tr><td>pedestrianise / retrofit</td><td>peatonalizar / modernizar</td><td>pedestrianise a street; retrofit old buildings</td></tr>
<tr><td>amenities / commuter / high-rise</td><td>servicios / viajero diario / edificio alto</td><td>local amenities; daily commuters; high-rise block</td></tr>
<tr><td>regeneration / derelict / displace</td><td>renovación / abandonado / desplazar</td><td>urban regeneration; derelict site; displace residents</td></tr>
<tr><td>soar / plummet / fluctuate / plateau</td><td>dispararse / desplomarse / fluctuar / estabilizarse</td><td>prices soar; figures plummet; demand fluctuates</td></tr>
</tbody></table>
<h3>Grammar — Inversion and inverted conditionals</h3>
<p>Tras una expresión negativa o restrictiva, coloca el auxiliar antes del sujeto: <em>Never have I seen such congestion. Rarely do residents use that road. Not only did the council pedestrianise the street, but it also planted trees. Only after the survey did officials change the plan.</em></p>
<p>Condicional invertido: <em>Had I known, I would have objected</em> (= If I had known); <em>Were the council to expand the metro, congestion might fall</em>; <em>Should you require further information, contact the planning office.</em> No uses <em>if</em> con esta inversión.</p>
<h3>Listening — Closing Harbour Street to traffic</h3><blockquote><p><strong>A:</strong> The proposal is to close Harbour Street to private cars from June.<br><strong>B:</strong> Not only would that reduce congestion, but it might also improve air quality.<br><strong>C:</strong> I support the idea, although residents must still be able to reach their homes.<br><strong>A:</strong> Under no circumstances should emergency vehicles be delayed. We will consult shop owners before the final decision.<br><strong>B:</strong> Only after the consultation should the council publish the timetable.</p></blockquote>
<h3>Reading — What happened when Corvane took down its highway</h3><blockquote><p>When Corvane removed an elevated highway in 2018, critics predicted gridlock. Instead, traffic gradually dispersed across several routes. New public spaces were created along the river, and local businesses reported more visitors. Yet the regeneration also raised rents and displaced some long-term residents. The project is now regarded as a success by transport planners, although its social costs remain contested.</p></blockquote>
<h3>Exam focus</h3><p>En Listening Section 3 distingue la opinión de cada participante y la decisión final. En Task 1 agrupa series por tendencia y compara con precisión. En una queja formal, explica el problema, el impacto y la solución solicitada.</p>
<h3>Practice</h3><ol><li>Never ___ (we / see) such a rapid increase.</li><li>Had the council acted earlier, rents ___ (not rise) so sharply.</li><li>Rewrite with inversion: If you need help, contact reception.</li><li>Write one sentence with Not only… but also…</li></ol><p><strong>Respuestas:</strong> have we seen; would not have risen; Should you need help, contact reception.</p>
HTML
        ],
        2 => [
            'section'=>'C1.2 — Money, markets and business','idnumber'=>'UDO-ENG-C1-U02',
            'name'=>'Unidad 26 — Money, markets and business','intro'=>'Cleft sentences, fronting y análisis de datos económicos.',
            'html'=> <<<'HTML'
<h2>Unit 26 — Money, markets and business</h2><p><strong>Tiempo guiado:</strong> 40 minutos. <strong>Destrezas:</strong> Listening, Reading, Writing y Speaking.</p>
<h3>Objetivos</h3><ul><li>Enfatizar información con it-clefts, wh-clefts y fronting.</li><li>Comparar proporciones y variaciones en un gráfico de barras o tabla.</li><li>Identificar posturas y títulos de párrafos en una lectura larga.</li><li>Escribir un reporte IELTS Task 1 o una carta formal de solicitud.</li></ul>
<h3>Vocabulario económico</h3><table><thead><tr><th>English</th><th>Español</th><th>Collocation</th></tr></thead><tbody>
<tr><td>inflation / recession / revenue</td><td>inflación / recesión / ingresos</td><td>control inflation; enter a recession; generate revenue</td></tr>
<tr><td>turnover / shareholder / stakeholder</td><td>facturación / accionista / parte interesada</td><td>annual turnover; major shareholder; key stakeholders</td></tr>
<tr><td>venture capital / merger / takeover</td><td>capital de riesgo / fusión / adquisición</td><td>raise venture capital; announce a merger; hostile takeover</td></tr>
<tr><td>outsourcing / supply chain / monopoly</td><td>subcontratación / cadena de suministro / monopolio</td><td>disrupt the supply chain; hold a monopoly</td></tr>
<tr><td>subsidy / tariff / trade deficit</td><td>subsidio / arancel / déficit comercial</td><td>agricultural subsidy; impose tariffs; widening deficit</td></tr>
<tr><td>disposable income / market share / profit margin</td><td>ingreso disponible / cuota de mercado / margen</td><td>rising disposable income; gain market share</td></tr>
<tr><td>volatile / lucrative / overheads</td><td>volátil / lucrativo / gastos generales</td><td>volatile market; lucrative contract; cut overheads</td></tr>
</tbody></table>
<h3>Grammar — Cleft sentences and fronting</h3>
<p><strong>It-cleft:</strong> <em>It was the cost of raw materials that damaged profits.</em> <strong>Wh-cleft:</strong> <em>What the firm needs is a new strategy.</em> <strong>All / The thing / The reason:</strong> <em>All we want is a fair price. The thing that worries me is the debt.</em></p>
<p><strong>Fronting:</strong> <em>Particularly worrying is the fall in exports. Equally important is the role of small firms. Such was the demand that stock ran out in a day.</em> Usa estas estructuras con moderación para enfatizar una idea, no para recargar el párrafo.</p>
<h3>Listening — Microfinance</h3><blockquote><p>Microfinance means offering very small loans to people who have no access to ordinary banks. A typical borrower may be a woman running a tiny business. Lenders often organise borrowers in groups of five, whose members guarantee one another's loans. The repayment rate can reach ninety-five per cent, although interest rates may also be high because administering thousands of small loans is expensive. It is not the loans themselves that lift people out of poverty; rather, it is the combination of credit, training and savings services.</p></blockquote>
<h3>Reading — The four-day week: promise and pressure</h3><blockquote><p>Several employers have tested a shorter working week without reducing pay. In a six-month trial across sixty firms, revenue generally held steady or increased and staff absence fell. However, not every sector can follow the model. Hospitals and cafés need to maintain service hours, and some employees reported skipping breaks to complete the same workload. What matters is not simply the number of days, but whether work is redesigned and workloads are adjusted.</p></blockquote>
<h3>Exam focus</h3><p>Al describir datos, agrupa las categorías por patrón y resume primero la tendencia global. Para matching headings, identifica la idea central del párrafo, no un detalle aislado.</p>
<h3>Practice</h3><ol><li>___ the lack of investment that caused the decline. (It was / What was)</li><li>What the company needs ___ a new strategy. (is/are)</li><li>Rewrite with a wh-cleft: The debt worries me.</li><li>Write one comparison using almost double and one using the gap widened.</li></ol><p><strong>Respuestas:</strong> It was; is; What worries me is the debt.</p>
HTML
        ],
        3 => [
            'section'=>'C1.3 — Media, information and truth','idnumber'=>'UDO-ENG-C1-U03',
            'name'=>'Unidad 27 — Media, information and truth','intro'=>'Hedging, evidence, misinformation and academic discussion.',
            'html'=> <<<'HTML'
<h2>Unit 27 — Media, information and truth</h2><p><strong>Tiempo guiado:</strong> 40 minutos. <strong>Destrezas:</strong> Listening, Reading, Writing y Speaking.</p>
<h3>Objetivos</h3><ul><li>Matizar afirmaciones con may, tend to, appear to, arguably e it could be argued that.</li><li>Distinguir una afirmación firme de una afirmación cautelosa.</li><li>Explicar la credibilidad de fuentes y la desinformación.</li><li>Responder preguntas abstractas en Speaking Part 3 y escribir una discusión académica.</li></ul>
<h3>Vocabulario mediático</h3><table><thead><tr><th>English</th><th>Español</th><th>Collocation</th></tr></thead><tbody>
<tr><td>misinformation / disinformation</td><td>información falsa / desinformación deliberada</td><td>spread misinformation; disinformation campaign</td></tr>
<tr><td>clickbait / fact-checking / bias</td><td>titular anzuelo / verificación / sesgo</td><td>fall for clickbait; independent fact-checking</td></tr>
<tr><td>impartial / sensationalism / censorship</td><td>imparcial / sensacionalismo / censura</td><td>impartial observer; accused of sensationalism</td></tr>
<tr><td>paywall / echo chamber / viral</td><td>muro de pago / cámara de eco / viral</td><td>behind a paywall; go viral</td></tr>
<tr><td>whistle-blower / credibility / retract</td><td>denunciante / credibilidad / retractarse</td><td>protect whistle-blowers; lose credibility</td></tr>
<tr><td>debunk / hoax / polarised</td><td>desmentir / engaño / polarizado</td><td>debunk a myth; an internet hoax</td></tr>
</tbody></table>
<h3>Grammar — Hedging</h3>
<p>Hedging suaviza una afirmación para ajustarla a la evidencia: <em>may, might, could, tend to, seem, appear, arguably, relatively, to some extent, it is likely that, there is some evidence that</em>. Evita absolutos como <em>always, never, everyone</em>, salvo que la evidencia sea absoluta. No debilites tu propia postura: <em>I largely agree</em> es clara; <em>I might perhaps possibly agree</em> no lo es.</p>
<h3>Listening — A media literacy project</h3><blockquote><p>Our survey suggests that most students tend to trust a story if several friends have shared it. More than seventy per cent said they rarely look for the original source. However, we only surveyed first-year students, so the results may not apply to the whole university. Journalism students were sceptical about headlines but less sceptical about photographs. Apparently, they assumed that a photo could not be edited. We should therefore include a short quiz about manipulated images.</p></blockquote>
<h3>Reading — Is misinformation really new?</h3><blockquote><p>Headlines about fake news can give the impression that misinformation is a product of the digital age. Historians, however, tend to disagree: printed pamphlets spread invented stories in sixteenth-century Europe. What has changed, arguably, is their speed. Studies suggest that false stories travel further and faster than accurate ones, particularly when they provoke surprise or anger. Ordinary users appear to be responsible for much of the spread. Governments and platforms have tried warning labels and fact-checking, but the results remain mixed. Teaching people how to evaluate sources may be the most promising approach.</p></blockquote>
<h3>Exam focus — IELTS Reading and TOEFL Academic Discussion</h3><p>En Yes/No/Not Given la fuerza de la afirmación debe coincidir con el texto. Si la afirmación dice always y el texto tend to, probablemente es No. En una discusión académica expresa postura, razón o ejemplo y añade un punto nuevo en respuesta a otra persona.</p>
<h3>Practice</h3><ol><li>Rewrite cautiously: Social media causes polarisation.</li><li>Complete: Young people ___ to trust influencers. (appear)</li><li>Choose the hedged sentence: Newspapers will disappear / Newspapers may decline.</li><li>Write one argument with arguably and one with to some extent.</li></ol><p><strong>Respuestas:</strong> Social media may contribute to polarisation; appear; Newspapers may decline.</p>
HTML
        ],
        4 => [
            'section'=>'C1.4 — Language, culture and identity','idnumber'=>'UDO-ENG-C1-U04',
            'name'=>'Unidad 28 — Language, culture and identity','intro'=>'Nominalisation and academic style; identity and language change.',
            'html'=> <<<'HTML'
<h2>Unit 28 — Language, culture and identity</h2><p><strong>Tiempo guiado:</strong> 40 minutos. <strong>Destrezas:</strong> Listening, Reading, Writing y Speaking.</p>
<h3>Objetivos</h3><ul><li>Convertir verbos y adjetivos en sustantivos para un registro académico compacto.</li><li>Describir cambios lingüísticos y relaciones entre lengua, identidad y cultura.</li><li>Tomar notas de una conferencia y resumir argumentos largos.</li><li>Escribir una respuesta académica con nominalizaciones apropiadas.</li></ul>
<h3>Vocabulario cultural</h3><table><thead><tr><th>English</th><th>Español</th><th>Collocation</th></tr></thead><tbody>
<tr><td>assimilation / integration / indigenous</td><td>asimilación / integración / indígena</td><td>cultural assimilation; social integration</td></tr>
<tr><td>ancestry / diaspora / heritage language</td><td>ascendencia / diáspora / lengua heredada</td><td>shared ancestry; diaspora community</td></tr>
<tr><td>appropriation / vernacular / jargon</td><td>apropiación / vernáculo / jerga</td><td>cultural appropriation; local vernacular</td></tr>
<tr><td>bilingual / multilingual / lingua franca</td><td>bilingüe / multilingüe / lengua franca</td><td>multilingual society; global lingua franca</td></tr>
<tr><td>code-switching / dialect / etymology</td><td>alternancia de códigos / dialecto / etimología</td><td>frequent code-switching; regional dialect</td></tr>
<tr><td>homogenisation / revival / immersion</td><td>homogeneización / revitalización / inmersión</td><td>cultural homogenisation; language revival</td></tr>
</tbody></table>
<h3>Grammar — Nominalisation</h3>
<p>La nominalización convierte una acción o cualidad en sustantivo para condensar información: <em>People migrated → Migration increased.</em> <em>The language disappeared → The disappearance of the language.</em> <em>Communities adapted → Community adaptation.</em> Úsala para topic sentences y síntesis, pero evita cadenas largas de sustantivos que oculten quién hace qué.</p>
<table><thead><tr><th>Verb/adjective</th><th>Noun</th><th>Example</th></tr></thead><tbody><tr><td>preserve</td><td>preservation</td><td>The preservation of minority languages is essential.</td></tr><tr><td>diverse</td><td>diversity</td><td>Linguistic diversity is declining.</td></tr><tr><td>integrate</td><td>integration</td><td>Integration requires institutional support.</td></tr><tr><td>adapt</td><td>adaptation</td><td>Language adaptation takes place over generations.</td></tr></tbody></table>
<h3>Listening — Why languages disappear</h3><blockquote><p>There are currently around seven thousand languages in the world. Researchers estimate that nearly half may disappear by the end of this century. Economic pressure, urbanisation and the weakening of intergenerational transmission are major factors. Yet language revival is possible: Welsh has gained speakers through schools, broadcasting and public services. The preservation of a language requires not only documentation but also opportunities to use it in daily life.</p></blockquote>
<h3>Reading — Speaking with an accent: the quiet bias</h3><blockquote><p>Accents are not reliable measures of intelligence or professional competence, yet they influence how speakers are judged. Studies suggest that listeners may associate certain accents with authority while treating others as less educated. Such bias can affect recruitment, promotion and classroom participation. The recognition of linguistic diversity is therefore not merely a matter of politeness; it is connected with equal access to opportunity.</p></blockquote>
<h3>Exam focus</h3><p>En un resumen identifica la tesis y las relaciones entre ideas. Usa nominalizaciones para condensar, pero conserva verbos activos cuando el agente sea importante. En TOEFL Take an Interview, desarrolla cada respuesta con una idea central, explicación y ejemplo.</p>
<h3>Practice</h3><ol><li>Nominalise: The language disappeared.</li><li>Nominalise: Communities adapted to change.</li><li>Complete: The ___ of minority languages needs public support. (preserve)</li><li>Write two sentences using nominalisation and one active sentence.</li></ol><p><strong>Respuestas:</strong> the disappearance of the language; community adaptation; preservation.</p>
HTML
        ],
        5 => [
            'section'=>'C1.5 — Science, ethics and the future','idnumber'=>'UDO-ENG-C1-U05',
            'name'=>'Unidad 29 — Science, ethics and the future','intro'=>'Discourse markers, ethical reasoning, research evidence and synthesis.',
            'html'=> <<<'HTML'
<h2>Unit 29 — Science, ethics and the future</h2><p><strong>Tiempo guiado:</strong> 40 minutos. <strong>Destrezas:</strong> Listening, Reading, Writing y Speaking.</p>
<h3>Objetivos</h3><ul><li>Organizar argumentos con marcadores de adición, contraste, concesión, resultado y síntesis.</li><li>Distinguir correlación y causalidad y evaluar una metodología.</li><li>Analizar dilemas éticos de la edición genética y la geoingeniería.</li><li>Escribir una respuesta académica equilibrada con evidencia.</li></ul>
<h3>Vocabulario científico y ético</h3><table><thead><tr><th>English</th><th>Español</th><th>Collocation</th></tr></thead><tbody>
<tr><td>gene editing / stem cell / clinical trial</td><td>edición genética / célula madre / ensayo clínico</td><td>edit a gene; clinical trial</td></tr>
<tr><td>informed consent / bioethics / peer review</td><td>consentimiento informado / bioética / revisión por pares</td><td>obtain consent; undergo peer review</td></tr>
<tr><td>replication / empirical / correlation</td><td>replicación / empírico / correlación</td><td>replicate findings; empirical evidence</td></tr>
<tr><td>causation / control group / placebo</td><td>causalidad / grupo de control / placebo</td><td>establish causation; control group</td></tr>
<tr><td>methodology / sample size / moratorium</td><td>metodología / tamaño de muestra / moratoria</td><td>research methodology; impose a moratorium</td></tr>
<tr><td>oversight / dual-use / unintended consequences</td><td>supervisión / doble uso / consecuencias imprevistas</td><td>regulatory oversight; dual-use technology</td></tr>
<tr><td>precautionary principle / geoengineering</td><td>principio de precaución / geoingeniería</td><td>apply the precautionary principle</td></tr>
</tbody></table>
<h3>Grammar — Discourse markers and punctuation</h3>
<p>Adición: <em>moreover, furthermore, in addition</em>. Contraste: <em>nevertheless, conversely, whereas</em>. Concesión: <em>admittedly, despite this, notwithstanding</em>. Resultado: <em>consequently, hence, therefore</em>. Ejemplo: <em>for instance, to illustrate</em>. Síntesis: <em>overall, taken together, in sum</em>. Usa puntuación coherente: no unas dos oraciones independientes solo con una coma. Evita conectores redundantes como <em>however but</em>.</p>
<h3>Listening — A research proposal</h3><blockquote><p>The proposal is promising, but the sample size needs to be increased before the ethics committee can approve it. Participants must give informed consent, and the control group should receive the standard treatment rather than a placebo if withholding treatment could cause harm. Moreover, the methodology should be reviewed by an independent panel. In sum, the project may proceed once these safeguards have been added.</p></blockquote>
<h3>Reading — Gene editing: promise, risk and who decides</h3><blockquote><p>Gene-editing techniques may allow scientists to prevent inherited diseases. Supporters argue that correcting a harmful mutation could spare future generations from serious illness. Critics, however, warn that the same methods might be used for enhancement rather than treatment. The ethical distinction is difficult to define, especially when future consequences are uncertain. Most researchers agree that strong oversight and informed consent are essential. A temporary moratorium on clinical use may be justified until public discussion and regulation are more developed.</p></blockquote>
<h3>Exam focus</h3><p>En lectura académica separa evidencia, inferencia y opinión. En TOEFL Complete the Words y Read an Academic Passage, usa contexto y estructura para inferir vocabulario y propósito. En Writing incorpora concesión y respuesta, no una lista de conectores.</p>
<h3>Practice</h3><ol><li>Choose a contrast marker: Nevertheless / Furthermore / For instance.</li><li>Complete: The sample was small; ___, the results should be treated cautiously.</li><li>Correct the punctuation: The study was limited, it still offers useful evidence.</li><li>Write a balanced sentence about gene editing using admittedly and nevertheless.</li></ol><p><strong>Respuestas:</strong> Nevertheless; therefore/consequently; The study was limited; nevertheless, it still offers useful evidence.</p>
HTML
        ],
        6 => [
            'section'=>'C1.6 — Law, governance and public policy','idnumber'=>'UDO-ENG-C1-U06',
            'name'=>'Unidad 30 — Law, governance and public policy','intro'=>'Register, mandative subjunctive, impersonal passive and formal legal vocabulary.',
            'html'=> <<<'HTML'
<h2>Unit 30 — Law, governance and public policy</h2><p><strong>Tiempo guiado:</strong> 40 minutos. <strong>Destrezas:</strong> Listening, Reading, Writing y Speaking.</p>
<h3>Objetivos</h3><ul><li>Adaptar registro formal y académico con precisión.</li><li>Usar subjuntivo mandativo después de recommend, insist y essential.</li><li>Controlar whereby, preposición + which y the extent to which.</li><li>Seguir una visita institucional y resumir una política pública.</li></ul>
<h3>Vocabulario jurídico y público</h3><table><thead><tr><th>English</th><th>Español</th><th>Collocation</th></tr></thead><tbody>
<tr><td>legislation / enact / repeal / amend</td><td>legislación / promulgar / derogar / enmendar</td><td>draft legislation; repeal a law</td></tr>
<tr><td>ratify / constitution / jurisdiction</td><td>ratificar / constitución / jurisdicción</td><td>ratify a treaty; constitutional law</td></tr>
<tr><td>sovereignty / accountability / transparency</td><td>soberanía / rendición de cuentas / transparencia</td><td>national sovereignty; public accountability</td></tr>
<tr><td>bureaucracy / lobbying / referendum</td><td>burocracia / presión política / referéndum</td><td>red tape; lobbying groups; hold a referendum</td></tr>
<tr><td>coalition / mandate / incumbent / turnout</td><td>coalición / mandato / titular / participación</td><td>coalition government; electoral mandate</td></tr>
<tr><td>plaintiff / defendant / verdict / convict / acquit</td><td>demandante / acusado / veredicto / condenar / absolver</td><td>deliver a verdict; acquit the defendant</td></tr>
<tr><td>precedent / due process / civil liberties / loophole</td><td>precedente / debido proceso / libertades civiles / vacío legal</td><td>set a precedent; protect civil liberties</td></tr>
</tbody></table>
<h3>Grammar — Formal register and mandative subjunctive</h3>
<p>Después de <em>recommend, insist, demand, essential, important</em> puede usarse la forma base: <em>The committee recommended that the law be reviewed.</em> La pasiva impersonal: <em>It is widely believed that…</em> / <em>The proposal is said to…</em> Estructuras formales: <em>the system whereby citizens may vote online</em>; <em>the extent to which the policy succeeds</em>; <em>the issue about which we spoke</em>.</p>
<p>Evita coloquialismos en cartas y ensayos: <em>put off</em> → <em>postpone</em>; <em>look into</em> → <em>investigate</em>; <em>lots of</em> → <em>numerous / a significant proportion of</em>. Conserva las contracciones fuera de un diálogo informal.</p>
<h3>Listening — A tour of the city council chamber</h3><blockquote><p>Welcome to the council chamber. Visitors may attend public meetings on Tuesdays and Thursdays from ten until twelve. Groups of more than fifteen people must book at least one week in advance. All meetings are filmed, because the council believes that transparency builds trust. Written questions must be submitted at least seven days before the meeting, and recordings remain available online for ninety days.</p></blockquote>
<h3>Reading — Citizens' assemblies: can ordinary people make better policy?</h3><blockquote><p>Citizens' assemblies bring together randomly selected residents to discuss a public issue. Participants receive information from experts, hear different views and deliberate before making recommendations. Supporters argue that the process can improve trust and include voices rarely heard in traditional politics. Sceptics point out that an assembly has no electoral mandate and represents only a small sample. It would therefore be premature to regard it as a replacement for parliament; its value may lie in informing elected decision-makers.</p></blockquote>
<h3>Exam focus</h3><p>En Listening Section 2 anota horarios y límites numéricos; espera correcciones y detalles finales. En una carta formal formula una petición concreta, apóyala con evidencia y cierra con el tratamiento adecuado.</p>
<h3>Practice</h3><ol><li>The committee recommended that the law ___ reviewed. (be/is/was)</li><li>Rewrite formally: The council put off the decision.</li><li>Complete: The system ___ citizens may vote online. (whereby/whereas/whenever)</li><li>Write one sentence with a mandative subjunctive and one passive impersonal.</li></ol><p><strong>Respuestas:</strong> be; postponed; whereby.</p>
HTML
        ],
    ];
}
function udo_english_c1_question_sets(): array {
    return [
        1 => [
            ["Never ___ I seen such rapid urban expansion.",["have","did","was","had"],0,"After never at the start, invert the auxiliary and subject."],
            ["Not only ___ the council pedestrianise the street, but it also planted trees.",["did","has","was","would"],0,"Not only + auxiliary + subject + base verb."],
            ["Had I known about the consultation, I ___ attended.",["would","would have","will have","had"],1,"Had I known = If I had known; third conditional result."],
            ["___ the council to expand the metro, congestion might fall.",["Were","Had","Should have","If"],0,"Were the council to… is an inverted hypothetical conditional."],
            ["The number of commuters rose sharply. It ___ from 20,000 to 48,000.",["soared","plummeted","levelled off","fluctuated"],0,"Soar means rise very quickly."],
            ["What did the city remove in 2018?",["A railway station","An elevated highway","A shopping centre","A river bridge"],1,"The reading says an elevated highway was removed."],
            ["What happened to traffic after the highway was removed?",["It disappeared completely.","It dispersed across several routes.","It doubled on every road.","It moved to the river."],1,"The text says traffic gradually dispersed across several routes."],
            ["Some long-term residents were displaced by rising rents.",[],1,"The reading says regeneration displaced some long-term residents.","truefalse"],
            ["The visitor centre is on the left of the path.",[],1,"The audio states that the visitor centre is the large building on the left.","truefalse"],
            ["What is opposite the visitor centre?",["The café","The recycling workshop","The lake","The metro station"],1,"The workshop is opposite the visitor centre."],
            ["Which expression means 'building work to improve an existing structure'?",["urban sprawl","retrofit","zoning","commuter"],1,"Retrofit means add new features to an existing building."],
            ["Choose the correct inverted conditional.",["Should you need further information, contact the office.","If should you need further information, contact the office.","Should you needed information, contact the office.","Do you need information, contact the office."],0,"Should you need… is a formal inverted conditional."]
        ],
        2 => [
            ["___ was the demand that the company ran out of stock.",["Such","So","What","It"],0,"Such was + noun phrase + that-clause."],
            ["What the company needs ___ a new strategy.",["are","is","be","have"],1,"Wh-cleft: What + clause + is + focus."],
            ["It was the lack of investment ___ caused the decline.",["who","which","that","where"],2,"It-cleft: It was + focus + that + clause."],
            ["___ the greatest concern is the effect on small firms.",["Particularly worrying","Particularly worry","Worrying particularly","It particularly"],0,"Fronting places the adjective phrase before the verb."],
            ["According to the lecturer, borrowers are organised in groups of ______.",["five"],0,"The lecturer says groups of five.","shortanswer"],
            ["What was the repayment rate?",["75%","85%","90%","95%"],3,"The repayment rate was around ninety-five per cent."],
            ["Why can interest rates be high?",["The loans are very large.","Administering many small loans is expensive.","Borrowers never repay.","Banks set a maximum rate."],1,"The lecturer says administration of thousands of small loans is expensive."],
            ["The lecturer argues that loans alone lift people out of poverty.",[],0,"The speaker says it is not loans alone, but a combination of credit, training and savings.","truefalse"],
            ["Which paragraph in the reading discusses pressure to work harder?",["A","B","C","D"],3,"Paragraph D focuses on work intensity."],
            ["Which expression means yearly sales or income generated by a business?",["turnover","subsidy","tariff","austerity"],0,"Turnover is the amount of business done or revenue generated."],
            ["Household spending on housing increased from 28% to 36%. It rose by ______ percentage points.",["eight","8"],0,"36 minus 28 equals eight percentage points.","shortanswer"],
            ["Choose the correct cleft sentence.",["It was the shareholders that approved the merger.","It was the shareholders who approved the merger yesterday.","What it was the shareholders approved.","It the shareholders were who approved."],1,"It-cleft uses a focused noun phrase and a relative clause."]
        ],
        3 => [
            ["A cautious alternative to 'Social media causes polarisation' is:",["Social media always causes polarisation.","Social media may contribute to polarisation.","Social media proves polarisation.","Social media never causes polarisation."],1,"May contribute to expresses a qualified claim."],
            ["Young people ___ to trust influencers.",["appears","appear","appearing","is appear"],1,"Plural subject + appear to + verb."],
            ["A false story created deliberately to deceive people is:",["misinformation","disinformation","coverage","circulation"],1,"Disinformation is deliberate."],
            ["The survey ___ that most students rarely check original sources.",["suggests","proves absolutely","guarantees","insists"],0,"Suggests is an appropriate cautious reporting verb."],
            ["What percentage of students rarely look for the original source?",["30%","50%","70%","90%"],2,"More than seventy per cent said this."],
            ["When is the final draft due?",["The 22nd","The 25th","The 29th","The 30th"],0,"The speaker corrects the deadline: the twenty-second, not the twenty-ninth."],
            ["Why might the survey results not apply to the whole university?",["Only first-year students were surveyed.","The sample was international.","No students replied.","The questions were anonymous."],0,"The project surveyed only first-year students."],
            ["The writer argues that misinformation only began with the internet.",[],0,"The passage describes sixteenth-century pamphlets.","truefalse"],
            ["Which word means to withdraw a previously published statement?",["debunk","retract","verify","leak"],1,"Retract means withdraw a statement or story."],
            ["A place where people hear mainly views similar to their own is an ______.",["echo chamber"],0,"Echo chamber describes a closed information environment.","shortanswer"],
            ["Which sentence is over-hedged?",["The evidence may suggest a trend.","The results appear to support the view.","It might perhaps possibly be the case that the policy could work.","There is some evidence that the trend is growing."],2,"Several hedges in one clause sound unnecessarily hesitant."],
            ["Choose the best Academic Discussion response opening.",["Everyone is wrong about this.","I would argue that the policy may be effective, provided that…","This is definitely always true.","No one can disagree with me."],1,"It states a clear view with a measured qualification."]
        ],
        4 => [
            ["The ___ of minority languages requires long-term institutional support.",["preserve","preserved","preservation","preserving"],2,"The noun form preservation fits the subject position."],
            ["Rapid urbanisation has contributed to the ___ of some heritage languages.",["disappear","disappearance","disappeared","disappearingly"],1,"The noun disappearance is required after the article."],
            ["Which term refers to changing between two languages in conversation?",["code-switching","assimilation","etymology","homogenisation"],0,"Code-switching is alternating between languages or varieties."],
            ["A language used widely between speakers with different first languages is a:",["vernacular","lingua franca","jargon","dialect"],1,"Lingua franca is a shared communication language."],
            ["How many languages are there in the world, approximately?",["700","2,000","7,000","17,000"],2,"The lecture gives around seven thousand."],
            ["What is one major cause of language loss?",["Economic pressure","More public libraries","Higher salaries for translators","Tourism alone"],0,"The lecturer identifies economic pressure."],
            ["What helped Welsh language revival?",["Only private lessons","Schools, broadcasting and public services","A ban on other languages","Migration out of Wales"],1,"The lecture gives those three forms of support."],
            ["The reading argues that accent is a reliable measure of professional ability.",[],0,"It says accents are not reliable measures of intelligence or competence.","truefalse"],
            ["What can accent bias affect?",["Recruitment and promotion","Only pronunciation exams","Weather forecasts","Transport planning"],0,"The text mentions recruitment, promotion and classroom participation."],
            ["Complete: The ___ of a language can take place over generations.",["adaptation"],0,"Adaptation is the noun form.","shortanswer"],
            ["Which is the most academic nominalisation?",["People preserved the language.","The preservation of the language required public funding.","People were preserving it.","They preserve it well."],1,"Nominalisation condenses the action into a formal noun phrase."],
            ["Choose the best paraphrase: 'The language disappeared because its use at home declined.'",["The decline in home transmission contributed to the language's disappearance.","The language was popular at home.","Home use increased, so the language survived.","The language disappeared suddenly for no reason."],0,"This preserves the causal meaning using nominalisation."]
        ],
        5 => [
            ["Which marker introduces a concession?",["Furthermore","Admittedly","Consequently","For instance"],1,"Admittedly signals a concession."],
            ["The sample size was limited; ___, the findings should be treated cautiously.",["nevertheless","therefore","for example","similarly"],1,"Therefore introduces a result."],
            ["Which option avoids a comma splice?",["The method was limited, it remains useful.","The method was limited; nevertheless, it remains useful.","The method was limited, nevertheless it remains useful.","The method was limited it remains useful."],1,"Use a semicolon before a conjunctive adverb joining independent clauses."],
            ["Which term means evidence based on observation or experiment?",["empirical","speculative","obsolete","autonomous"],0,"Empirical evidence comes from observation or experiment."],
            ["The ethics committee required participants to give informed ______.",["consent"],0,"The established collocation is informed consent.","shortanswer"],
            ["What did the lecturer say should happen before approval?",["The sample size should increase.","The project should end.","The control group should receive no treatment.","Consent should be removed."],0,"The speaker says the sample size must be increased."],
            ["What should the control group receive if withholding treatment could cause harm?",["A placebo only","The standard treatment","No intervention","A new experimental drug"],1,"The standard treatment is the ethical option."],
            ["The reading presents gene editing as having no ethical risks.",[],0,"It discusses enhancement, uncertainty and oversight.","truefalse"],
            ["What does the precautionary principle suggest?",["Ignore uncertain risks.","Take care when potential harms are serious and uncertain.","Approve every new technology immediately.","Replace all clinical trials."],1,"It advises caution where serious harm is possible."],
            ["Which connector best summarises several points?",["Taken together","Whereas","Despite","For instance"],0,"Taken together introduces a synthesis."],
            ["Which term describes a study that is repeated to check findings?",["replication","correlation","placebo","moratorium"],0,"Replication is repeating a study."],
            ["Choose the most balanced sentence.",["Gene editing is always dangerous.","Gene editing will solve every disease.","Gene editing may offer benefits, although oversight remains essential.","Gene editing has no possible benefits."],2,"It presents a qualified benefit and a concession."]
        ],
        6 => [
            ["The committee recommended that the law ___ reviewed every five years.",["is","was","be","will be"],2,"Mandative subjunctive uses the base form be."],
            ["The country introduced a system ___ citizens may vote online.",["whereby","whereas","whenever","thereby"],0,"Whereby means by which."],
            ["It is widely believed that the proposal ___ improve transparency.",["will","would be","has","being"],0,"Impersonal reporting clause with a future claim."],
            ["A gap in a law that allows people to avoid its rules is a:",["precedent","loophole","mandate","verdict"],1,"Loophole refers to a gap in legislation."],
            ["Why are council meetings filmed?",["To train councillors","To sell recordings","Because transparency builds trust","To comply with a court order"],2,"The guide states the council believes transparency builds trust."],
            ["On which days is the public gallery open?",["Mondays and Fridays","Tuesdays and Thursdays","Wednesdays only","Every day"],1,"The guide says Tuesdays and Thursdays."],
            ["Groups of more than how many people must book in advance?",["Ten","Twelve","Fifteen","Twenty"],2,"Groups of more than fifteen must book."],
            ["Meeting recordings remain online for ______ days.",["ninety"],0,"The guide says ninety days.","shortanswer"],
            ["The author believes citizens' assemblies should replace elected parliaments.",[],0,"The passage says they are advisory and should inform elected decision-makers.","truefalse"],
            ["Which word means the authority of a state to govern itself?",["sovereignty","jurisdiction","turnout","coalition"],0,"Sovereignty is supreme independent authority."],
            ["Which sentence has the most formal register?",["The issue we chatted about was huge.","The matter to which we referred was significant.","The thing we talked about was pretty big.","The problem was a big deal."],1,"Matter, referred and significant are formal; preposition + which is formal."],
            ["Choose the correct negative mandative subjunctive.",["The judge insisted that he not be released.","The judge insisted that he is not released.","The judge insisted that he wasn't release.","The judge insisted him not to released."],0,"Insist that + subject + not + base verb in passive."]
        ]
    ];
}
function udo_english_c1_ensure_page(stdClass $course, int $section, array $page): bool {
    global $CFG, $DB, $USER;

    require_once($CFG->dirroot . '/course/modlib.php');
    $cm = $DB->get_record('course_modules', [
        'course' => $course->id,
        'idnumber' => $page['idnumber'],
    ], '*', IGNORE_MISSING);
    if ($cm) {
        udo_english_a1_ensure_lesson_view_completion($course, $cm);
        if ($page['idnumber'] === 'UDO-ENG-C1-GUIDE') {
            $existingpage = $DB->get_record('page', ['id' => $cm->instance], '*', IGNORE_MISSING);
            if ($existingpage && udo_english_a1_open_course_has_historical_evidence($course)) {
                mtrace('udo: HOLD REVIEW — historical C1 guide page content preserved; copy migration requires a versioned page; page=' . $page['idnumber'] . '.');
            } else if ($existingpage) {
                $newguidecopy = 'Las seis pruebas de unidad tienen una referencia formativa del 70%. La evaluación integradora C1 tiene 45 minutos de referencia: cuestionario objetivo (28 min: Listening 10, Reading 10 y Language 8), Writing con revisión docente (12 min) y Speaking asincrónico en audio (5 min). El estudiante graba una defensa oral sobre un servicio público relevante y su postura ante el gasto público; el docente escucha el archivo después de la entrega y lo califica con rúbrica. No se requiere una sesión en directo y la carga del audio no equivale a aprobación. El Writing final conserva la tarea sobre bibliotecas públicas. Esta modalidad grabada adapta la entrevista oral descrita en EX-C1-1; su equivalencia académica debe ratificarse antes de usarla como decisión formal de nivel. La parte objetiva mantiene los 15 reactivos fuente, pero Listening sigue siendo práctica provisional: los audios sintéticos en-GB no cumplen AU01 de acento mixto ni AU02 en-US, permiten repetición y no tienen aprobación editorial/acústica. Las rúbricas y umbrales son piloto y requieren aprobación y calibración académica antes de decisiones formales. El curso puede emitir una constancia institucional de finalización sujeta a todos los requisitos y a la aprobación académica final; no es una certificación oficial MCER/CEFR, IELTS ni TOEFL.';
                $updatedcontent = preg_replace(
                    '/<p>(?:Las pruebas de unidad usan|Las seis pruebas de unidad tienen) una referencia formativa del 70%\\..*?<\\/p>/s',
                    '<p>' . $newguidecopy . '</p>',
                    (string)$existingpage->content,
                    -1,
                    $paragraphsreplaced
                );
                if ($paragraphsreplaced > 1) {
                    throw new coding_exception('Unexpected duplicate legacy C1 guide assessment paragraphs.');
                }
                if ($updatedcontent !== (string)$existingpage->content) {
                    $existingpage->content = $updatedcontent;
                    $existingpage->contentformat = FORMAT_HTML;
                    $existingpage->revision = (int)$existingpage->revision + 1;
                    $existingpage->timemodified = time();
                    $DB->update_record('page', $existingpage);
                    rebuild_course_cache($course->id, true);
                }
                udo_english_a1_open_update_page_copy($course, $cm, [
                    'content' => [
                        'el examen oral final lo observa un docente.'
                            => 'Speaking final se entrega como un único audio y recibe revisión docente asincrónica mediante rúbrica; la entrega no equivale a aprobación.',
                    ],
                ]);
            }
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

function udo_english_c1_attach_unit_audio(stdClass $course): array {
    global $CFG, $DB;

    require_once($CFG->dirroot . '/lib/filelib.php');
    $items = [
        1 => ['idnumber' => 'UDO-ENG-C1-U01', 'filename' => 'udo_c1_u25_dialogue.mp3'],
        2 => ['idnumber' => 'UDO-ENG-C1-U02', 'filename' => 'udo_c1_u26_dialogue.mp3'],
        3 => ['idnumber' => 'UDO-ENG-C1-U03', 'filename' => 'udo_c1_u27_dialogue.mp3'],
        4 => ['idnumber' => 'UDO-ENG-C1-U04', 'filename' => 'udo_c1_u28_dialogue.mp3'],
        5 => ['idnumber' => 'UDO-ENG-C1-U05', 'filename' => 'udo_c1_u29_dialogue.mp3'],
        6 => ['idnumber' => 'UDO-ENG-C1-U06', 'filename' => 'udo_c1_u30_dialogue.mp3'],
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
        $marker = '<!-- UDO_C1_AUDIO_U' . sprintf('%02d', $unit) . ' -->';
        if (udo_english_a1_page_has_historical_evidence($course, $cm)) {
            $storedhistoricalfile = $fs->get_file($context->id, 'mod_page', 'content', 0, '/', $item['filename']);
            $expectedfilename = s($item['filename']);
            if (!str_contains((string)$page->content, $marker)
                    || !str_contains((string)$page->content, '<source src="@@PLUGINFILE@@/' . $expectedfilename . '"')
                    || !str_contains((string)$page->content, '<a href="@@PLUGINFILE@@/' . $expectedfilename . '">')
                    || !$storedhistoricalfile
                    || $storedhistoricalfile->is_directory()) {
                mtrace('udo: HOLD REVIEW — historical C1 lesson page preserved; missing audio/content requires a versioned page migration; unit=' . $unit . '.');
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
                . '<section class="udo-c1-listening-practice">'
                . '<h3>Listening practice — Unit ' . (24 + $unit) . '</h3>'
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

function udo_english_c1_writing_tasks(): array {
    return [
        1 => ['idnumber'=>'UDO-ENG-C1-U01-WRITING','name'=>'Writing — Unit 25: Urban development report','prompt'=>'<p><strong>Task:</strong> Write an IELTS Academic Task 1 report of at least 150 words describing the fictional transport data from the lesson: car use falls from 62% to 41%, public transport changes from 24% to 27%, and cycling rises from 4% to 22% between 2000 and 2025. Include an introduction, overview and comparisons. Use varied trend verbs and accurate figures.</p>'],
        2 => ['idnumber'=>'UDO-ENG-C1-U02-WRITING','name'=>'Writing — Unit 26: Business and markets essay','prompt'=>'<p><strong>Task:</strong> Write an IELTS Task 2 essay of at least 280 words: “Some people think governments should regulate large companies more strictly. Others believe markets work best when companies are left alone.” Discuss both views and give your own opinion. Use at least two cleft sentences and precise economic vocabulary.</p>'],
        3 => ['idnumber'=>'UDO-ENG-C1-U03-WRITING','name'=>'Writing — Unit 27: Media literacy academic discussion','prompt'=>'<p><strong>Task:</strong> Write a TOEFL Academic Discussion contribution (at least 100 words) on whether social media companies should be legally responsible for false information. State your position, respond to one opposing point and use at least three suitable hedging devices without weakening your own position.</p>'],
        4 => ['idnumber'=>'UDO-ENG-C1-U04-WRITING','name'=>'Writing — Unit 28: Language and cultural identity essay','prompt'=>'<p><strong>Task:</strong> Write an essay of 250–280 words on whether schools should protect heritage languages even when a global language dominates education and employment. Use nominalisation in at least three topic sentences, acknowledge a counterargument and maintain an academic register.</p>'],
        5 => ['idnumber'=>'UDO-ENG-C1-U05-WRITING','name'=>'Writing — Unit 29: Science and ethics position paper','prompt'=>'<p><strong>Task:</strong> Write a balanced position paper of 250–280 words on whether gene editing should be permitted for preventing inherited disease. Distinguish treatment from enhancement, discuss informed consent and oversight, and use a wide range of concession and synthesis markers.</p>'],
        6 => ['idnumber'=>'UDO-ENG-C1-U06-WRITING','name'=>'Writing — Unit 30: Formal public policy letter','prompt'=>'<p><strong>Task:</strong> Write a formal letter of at least 180 words to a city council recommending a policy to improve public accountability. Explain the issue, propose a measure and justify it. Use a mandative subjunctive, an impersonal passive and precise formal register.</p>'],
    ];
}
function udo_english_c1_speaking_pages(): array {
    return [
        1 => ['name'=>'Speaking practice — Unit 25: Cities and public space','prompt'=>'Explica durante dos minutos cómo debería cambiar una ciudad para mejorar la calidad de vida. Compara transporte, vivienda y espacios públicos. Usa inversión una vez y condicional invertido una vez.'],
        2 => ['name'=>'Speaking practice — Unit 26: Business and markets','prompt'=>'Analiza si las grandes empresas necesitan mayor regulación. Presenta una razón a favor y otra en contra, y concluye. Usa dos cleft sentences para enfatizar información.'],
        3 => ['name'=>'Speaking practice — Unit 27: Media and truth','prompt'=>'Explica cómo una persona puede evaluar la credibilidad de una noticia. Habla de sesgos, verificación y responsabilidad. Usa al menos cinco formas de hedging y una postura clara.'],
        4 => ['name'=>'Speaking practice — Unit 28: Language and identity','prompt'=>'Debate si las lenguas minoritarias deberían recibir apoyo público. Explica la relación entre lengua e identidad y usa nominalizaciones con precisión.'],
        5 => ['name'=>'Speaking practice — Unit 29: Science and ethics','prompt'=>'Presenta un dilema ético relacionado con una innovación científica. Explica beneficios, riesgos y salvaguardas. Usa concesión, contraste y síntesis.'],
        6 => ['name'=>'Speaking practice — Unit 30: Law and public policy','prompt'=>'Explica una política pública que debería adoptar tu país. Mantén un registro formal y usa un subjuntivo mandativo, una pasiva impersonal y una estructura con whereby o the extent to which.'],
    ];
}
function udo_english_c1_ensure_speaking_practice(stdClass $course, int $unit, array $task): bool {
    global $CFG, $DB, $USER;

    require_once($CFG->dirroot . '/course/modlib.php');
    $idnumber = 'UDO-ENG-C1-U' . sprintf('%02d', $unit) . '-SPEAKING-PRACTICE';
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
        'intro' => 'Práctica oral autónoma del nivel C1.',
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

function udo_english_c1_final_questions(): array {
    return [
        ["What does Maya say about the cost of the community-garden project?",["It will be too high for the pilot.","The project should rely only on donations.","A council grant could cover most of it.","The land should be bought, not rented."],2,"Maya says the city council grant could cover most of the costs."],
        ["The grant application must be submitted before the ______ of March.",["ninth"],0,"The application deadline is the ninth of March.","shortanswer"],
        ["Why does the tutor recommend a small pilot?",["To test local interest before asking for large sums of money.","To avoid applying for the grant.","To shorten the written report.","To replace the budget table."],0,"The tutor says a pilot tests local interest before asking for large sums."],
        ["Compliance is higher where citizens believe taxes are spent wisely on ______.",["public services"],0,"The lecture says public services.","shortanswer"],
        ["What is the lecturer's main conclusion?",["Penalties are useless.","Inspectors are unnecessary.","Corruption is impossible to measure.","Trust and enforcement work together."],3,"The lecturer concludes that trust and enforcement work together."],
        ["The writer believes that libraries should be closed when borrowing declines.",[],0,"The text says it would be unwise to treat libraries as outdated just because borrowing has declined.","truefalse"],
        ["The writer says that most library users are over sixty years old.",["True","False","Not Given"],2,"The text never refers to the age of library users."],
        ["The writer argues that a library's value depends on what people can do ______ the building.",["inside"],0,"The final paragraph says what people can do once they are inside.","shortanswer"],
        ["___ the library closed, many residents would have lost their only free internet access.",["Did","Had","Would","If had"],1,"Inverted third conditional: Had + subject + past participle."],
        ["Which sentence is correctly formed as an it-cleft?",["It was the lack of funding that closed the library.","It was that the lack of funding closed the library.","It the lack of funding was that closed the library.","It was the lack of funding what closed the library."],0,"It-cleft: It was + focused information + that + clause."],
        ["Which sentence is the most appropriately cautious?",["Libraries will always disappear.","Everyone uses the internet instead of libraries.","The evidence proves that libraries are useless.","Libraries may become less relevant in some areas."],3,"May and in some areas qualify the claim."],
        ["Nominalise: The quick ______ of funding alarmed users.",["reduction"],0,"Reduction is the noun form that fits after quick.","shortanswer"],
        ["The new service attracted many visitors; ______, its costs rose sharply.",["moreover","however","consequently"],1,"However expresses contrast."],
        ["Which sentence uses the most formal register?",["It is essential that the council reconsider the proposal.","The council has got to think about it again.","The council should look into the thing again.","The council really needs to sort this out."],0,"The mandative subjunctive and reconsider are formal."],
        ["Which is the best overview of the library data?",["Library visits were 120 million in 2000, 95 million in 2010 and 60 million in 2020.","I think libraries are becoming less important in modern cities.","Overall, library visits declined steadily, whereas online borrowing rose sharply and overtook visits by 2020.","Online borrowing fell while library visits rose."],2,"An overview identifies the main trends without listing all figures or giving an opinion."]
    ];
}
function udo_english_c1_attach_question_audio(
    int $cmid,
    int $questionid,
    string $filename,
    string $marker,
    string $heading
): void {
    global $CFG, $DB;
    require_once($CFG->dirroot . '/lib/filelib.php');
    if (udo_english_a1_question_source_change_blocked($cmid, $questionid, $marker, 'C1 Listening audio')) {
        return;
    }
    $source = '/usr/local/share/udo-audio/' . $filename;
    if (!is_readable($source) || filesize($source) < 1000) {
        throw new moodle_exception('C1 listening audio is missing or invalid: ' . $filename);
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
function udo_english_c1_attach_final_reading(int $cmid, int $questionid): void {
    global $DB;
    $question=$DB->get_record('question',['id'=>$questionid],'*',MUST_EXIST);
    $marker='<!-- UDO_C1_ACHIEVEMENT_READING -->';
    if(!str_contains((string)$question->questiontext,$marker)) {
        if (udo_english_a1_question_source_change_blocked($cmid, $questionid, $marker, 'C1 Reading passage')) {
            return;
        }
        $html=$marker
            . '<section><h3>Reading — Public libraries: closing or reinventing?</h3>'
            . '<p><strong>Paragraph A.</strong> When councils face budget cuts, public libraries are often among the first services to be reduced. The logic seems simple: if fewer people borrow books, fewer buildings are needed. Yet this reasoning overlooks what libraries have gradually become.</p>'
            . '<p><strong>Paragraph B.</strong> In many towns, the library is now the only free indoor space where people can sit for hours without being expected to buy anything. Visitors use it to apply for jobs, access the internet and attend classes for adults learning to read. For these users, a book is no longer the main attraction.</p>'
            . '<p><strong>Paragraph C.</strong> Some councils have responded by reinventing the building. Several have added meeting rooms, small studios for local musicians and spaces where children can learn to program computers. Such changes are said to attract people who had never entered a library before. Critics, however, argue that these additions may dilute the core purpose of lending books.</p>'
            . '<p><strong>Paragraph D.</strong> The financial case is not straightforward. Libraries rarely generate income, so their value is difficult to express in figures. Nevertheless, a recent study estimated that every pound spent on a library returns several pounds to the local economy through improved skills and employment. The writer admitted that the estimate rests on assumptions open to question.</p>'
            . '<p><strong>Paragraph E.</strong> It would therefore be unwise to treat libraries as outdated simply because borrowing has declined. What matters is not how many books leave the building but what people can do once they are inside. Whether councils will accept this broader definition of success remains an open question.</p>'
            . '<p><strong>Fictional chart data — annual library visits and online borrowing in Marlow (millions)</strong></p>'
            . '<table class="generaltable"><thead><tr><th>Measure</th><th>2000</th><th>2010</th><th>2020</th></tr></thead><tbody>'
            . '<tr><th>Library visits</th><td>120</td><td>95</td><td>60</td></tr>'
            . '<tr><th>Online borrowing</th><td>5</td><td>30</td><td>85</td></tr>'
            . '</tbody></table><p>Read the passage and use the data to answer questions 6–8 and 15.</p></section><hr>';
        $question->questiontext=$html.(string)$question->questiontext;
        $question->questiontextformat=FORMAT_HTML;
        $DB->update_record('question',$question);
    }
}
function udo_english_c1_attach_final_language_heading(int $cmid, int $questionid): void {
    global $DB;

    $question = $DB->get_record('question', ['id' => $questionid], '*', MUST_EXIST);
    $marker = '<!-- UDO_C1_ACHIEVEMENT_LANGUAGE -->';
    if (!str_contains((string)$question->questiontext, $marker)) {
        if (udo_english_a1_question_source_change_blocked($cmid, $questionid, $marker, 'C1 Language heading')) {
            return;
        }
        $html = $marker
            . '<section class="udo-c1-achievement-language">'
            . '<h3>Language use — Grammar and everyday English</h3>'
            . '<p>Answer questions 9–15.</p></section><hr>';
        $question->questiontext = $html . (string)$question->questiontext;
        $question->questiontextformat = FORMAT_HTML;
        $DB->update_record('question', $question);
    }
}

function udo_english_c1_verify_integrity(stdClass $course, array $build): array {
    global $CFG, $DB;
    require_once($CFG->dirroot . '/grade/grading/lib.php');
    require_once($CFG->dirroot . '/grade/grading/form/rubric/lib.php');
    require_once($CFG->dirroot . '/completion/criteria/completion_criteria_activity.php');

    $checks = [];
    $assert = static function(string $name, bool $passed) use (&$checks): void {
        $checks[$name] = $passed;
        if (!$passed) throw new coding_exception('C1 course integrity check failed: ' . $name);
    };
    $getcm = static function(string $idnumber) use ($DB,$course): stdClass {
        return $DB->get_record('course_modules',['course'=>$course->id,'idnumber'=>$idnumber],'*',MUST_EXIST);
    };
    $guidecm=$getcm('UDO-ENG-C1-GUIDE');
    $guidepage=$DB->get_record('page',['id'=>$guidecm->instance],'*',MUST_EXIST);
    $assert('C1 guide shows source EX-C1-1 tasks and consistent 45-minute timing',
        str_contains((string)$guidepage->content,'cuestionario objetivo (28 min: Listening 10, Reading 10 y Language 8)')
        && str_contains((string)$guidepage->content,'bibliotecas públicas')
        && str_contains((string)$guidepage->content,'servicio público relevante')
        && str_contains((string)$guidepage->content,'AU01 de acento mixto')
        && str_contains((string)$guidepage->content,'AU02 en-US')
        && str_contains((string)$guidepage->content,'Speaking asincrónico en audio (5 min)')
        && str_contains((string)$guidepage->content,'el docente escucha el archivo después de la entrega')
        && str_contains((string)$guidepage->content,'equivalencia académica debe ratificarse')
        && !str_contains((string)$guidepage->content,'No se expiden certificados ni se garantizan resultados IELTS/TOEFL'));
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

    $assert('course is the separate UDO C1 pilot',(string)$course->idnumber==='UDO-ENG-C1');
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
        $pagecm=$getcm('UDO-ENG-C1-U'.$unitid);
        $page=$DB->get_record('page',['id'=>$pagecm->instance],'*',MUST_EXIST);
        $assert('unit '.$unit.' lesson page exists',str_contains((string)$page->name,'Unidad '.(24+$unit)));
        $pagecontext=context_module::instance((int)$pagecm->id);
        $filename='udo_c1_u'.sprintf('%02d',24+$unit).'_dialogue.mp3';
        $audio=$fs->get_file($pagecontext->id,'mod_page','content',0,'/',$filename);
        $assert('unit '.$unit.' audio player and MP3 exist',
            str_contains((string)$page->content,'UDO_C1_AUDIO_U'.$unitid) && (bool)$audio && !$audio->is_directory());

        $quizcm=$getcm('UDO-ENG-C1-Q-U'.$unitid);
        $quiz=$DB->get_record('quiz',['id'=>$quizcm->instance],'*',MUST_EXIST);
        $assert('unit '.$unit.' quiz has 12 questions',(int)$DB->count_records('quiz_slots',['quizid'=>$quiz->id])===12);
        $grade=grade_item::fetch(['itemtype'=>'mod','itemmodule'=>'quiz','iteminstance'=>$quiz->id,'itemnumber'=>0]);
        $assert('unit '.$unit.' quiz has formative 70 percent reference',
            $grade && abs((float)$grade->gradepass-70.0)<0.001
            && (int)$quizcm->completion===COMPLETION_TRACKING_AUTOMATIC
            && (int)$quizcm->completionpassgrade===1
            && (int)$quizcm->completiongradeitemnumber===0);
        $unitquizcmids[$unit]=(int)$quizcm->id;$allcoursecmids[]=(int)$quizcm->id;

        $writingcm=$getcm('UDO-ENG-C1-U'.$unitid.'-WRITING');
        // The post-build quality gate switches completion from receipt to teacher-awarded grade.
        $writing=$DB->get_record('assign',['id'=>$writingcm->instance],'*',MUST_EXIST);
        $assert('unit '.$unit.' Writing accepts online text only',
            $pluginvalue((int)$writing->id,'onlinetext')==='1'
            && $pluginvalue((int)$writing->id,'file')==='0');
        $assert('unit '.$unit.' has active C1 rubric',$rubricready((int)$writingcm->id));
        $unitwritingcmids[$unit]=(int)$writingcm->id;$allcoursecmids[]=(int)$writingcm->id;

        $speakingcm=$getcm('UDO-ENG-C1-U'.$unitid.'-SPEAKING-PRACTICE');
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

    $finalcm=$getcm('UDO-ENG-C1-Q-ACHIEVEMENT');
    $finalquiz=$DB->get_record('quiz',['id'=>$finalcm->instance],'*',MUST_EXIST);
    $assert('C1 source-aligned objective practice has 15 questions',(int)$DB->count_records('quiz_slots',['quizid'=>$finalquiz->id])===15);
    $assert('C1 objective quiz discloses synthetic replayable audio and provisional status',
        str_contains((string)$finalquiz->name,'provisional')
        && str_contains((string)$finalquiz->intro,'NO ES UNA ADMINISTRACIÓN ESTANDARIZADA DE EX-C1-1')
        && str_contains((string)$finalquiz->intro,'El reproductor permite repetición'));
    $historicalattempts=$DB->count_records('quiz_attempts',['quiz'=>$finalquiz->id]);
    $assert('C1 objective defaults apply before first use; historical settings are preserved',
        $historicalattempts>0 || ((int)$finalquiz->timelimit===1680 && (int)$finalquiz->questionsperpage===0 && (int)$finalquiz->attempts<=1));
    $historicalattempts=$DB->count_records('quiz_attempts',['quiz'=>$finalquiz->id]);
    $assert('C1 completion defaults apply before first use; existing completion policy is preserved',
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
        ['Q01','udo_c1_achievement_garden.mp3','UDO_C1_ACHIEVEMENT_LISTENING_ONE'],
        ['Q04','udo_c1_achievement_tax.mp3','UDO_C1_ACHIEVEMENT_LISTENING_TWO'],
    ] as [$number,$filename,$marker]) {
        $q=$question('UDO-ENG-C1-Q-ACHIEVEMENT_'.$number);
        $file=$fs->get_file(context_module::instance((int)$finalcm->id)->id,'question','questiontext',(int)$q->id,'/',$filename);
        $assert('final '.$number.' contains Listening audio',
            (bool)$file && str_contains((string)$q->questiontext,$marker));
    }
    $languagequestion=$question('UDO-ENG-C1-Q-ACHIEVEMENT_Q09');
    $assert('final Language section is embedded in question 9',
        str_contains((string)$languagequestion->questiontext,'UDO_C1_ACHIEVEMENT_LANGUAGE'));
    $q06=$question('UDO-ENG-C1-Q-ACHIEVEMENT_Q06');
    $assert('final Reading passage is embedded in question 6',
        str_contains((string)$q06->questiontext,'UDO_C1_ACHIEVEMENT_READING'));

    $types=$DB->get_records_sql(
        "SELECT q.qtype, COUNT(1) AS total FROM {question} q
         JOIN {question_versions} qv ON qv.questionid=q.id
         JOIN {question_bank_entries} qbe ON qbe.id=qv.questionbankentryid
         WHERE qbe.questioncategoryid=:categoryid AND qv.version=1 GROUP BY q.qtype",
        ['categoryid'=>(int)$build['categoryid']]);
    $typed=[];foreach($types as $type)$typed[$type->qtype]=(int)$type->total;
    $assert('C1 final has short-answer items',!empty($typed['shortanswer']));
    $assert('C1 final has true/false items',!empty($typed['truefalse']));
    $assert('C1 final has multiple-choice items',!empty($typed['multichoice']));

    $core=array_merge(array_values($unitquizcmids),array_values($unitwritingcmids));
    $assert('final quiz waits for all six unit quizzes and all six Writing submissions',
        $hasrequirements((int)$finalcm->id,$core));

    $finalwritingcm=$getcm('UDO-ENG-C1-FINAL-WRITING');
    $finalwriting=$DB->get_record('assign',['id'=>$finalwritingcm->instance],'*',MUST_EXIST);
    $writinghistory = udo_english_a1_cm_has_historical_evidence($finalwritingcm);
    $assert('final Writing accepts online text for new cohorts; historical task mode is preserved',
        $writinghistory || ($pluginvalue((int)$finalwriting->id,'onlinetext')==='1'
            && $pluginvalue((int)$finalwriting->id,'file')==='0'
            && (int)$finalwriting->nosubmissions===0));
    $assert('C1 source Writing task is applied before first evidence; historic task text is preserved',
        $writinghistory || (str_contains((string)$finalwriting->intro,'C1 achievement task')
            && str_contains((string)$finalwriting->intro,'al menos 200 palabras')
            && str_contains((string)$finalwriting->intro,'public libraries are no longer necessary')
            && str_contains((string)$finalwriting->intro,'hedging')));
    $assert('final Writing has an active rubric; historical completion policy is preserved',
        $rubricready((int)$finalwritingcm->id)
        && ($writinghistory || $finalwritingcm->completiongradeitemnumber!==null));
    $assert('final Writing waits for all unit evidence and objective quiz',
        $hasrequirements((int)$finalwritingcm->id,array_merge($core,[(int)$finalcm->id])));

    $finalspeakingcm=$getcm('UDO-ENG-C1-FINAL-SPEAKING');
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
    $assert('C1 asynchronous Speaking task matches the source public-service prompt and requires teacher review',
        $speakinghistory || (str_contains((string)$finalspeaking->intro,'C1 asynchronous audio assessment')
            && str_contains((string)$finalspeaking->intro,'servicio público importante de tu ciudad')
            && str_contains((string)$finalspeaking->intro,'Should governments increase spending on public services even when taxes rise?')
            && str_contains((string)$finalspeaking->intro,'El docente escuchará el audio')
            && str_contains((string)$finalspeaking->intro,'No necesitas una sesión en directo')
            && str_contains((string)$finalspeaking->intro,'La entrega no equivale por sí sola a aprobación')));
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
        $assert('C1 activity has a completion criterion or is held with historical evidence '.$cmid,
            (bool)$criterion || $historicalactivity);
    }
    return ['passed'=>count(array_filter($checks)),'total'=>count($checks),'questiontypes'=>$typed,'checks'=>$checks];
}
function udo_english_c1_build_course(): void {
    global $CFG,$DB,$USER;
    require_once($CFG->dirroot.'/course/lib.php');
    require_once($CFG->dirroot.'/course/modlib.php');
    require_once($CFG->dirroot.'/lib/gradelib.php');
    require_once($CFG->dirroot.'/mod/quiz/lib.php');
    require_once($CFG->dirroot.'/mod/quiz/locallib.php');

    if (!function_exists('udo_english_a1_build_one_quiz')
        || !function_exists('udo_english_a1_ensure_open_assignment')
        || !function_exists('udo_english_a1_ensure_final_skill_assignment')) {
        throw new coding_exception('Shared Moodle assessment helpers are not available for C1.');
    }

    $language=$DB->get_record('course_categories',['idnumber'=>'UDO-ENG'],'id',MUST_EXIST);
    $categoryid=udo_english_ensure_category(
        'Nivel C1',(int)$language->id,'UDO-ENG-C1',
        'Curso piloto C1: unidades 25–30 sobre ciudades, mercados, medios, cultura, ciencia, legislación y políticas públicas. Pendiente de aprobación y calibración académica.'
    );
    $course=$DB->get_record('course',['idnumber'=>'UDO-ENG-C1'],'*',IGNORE_MISSING);
    $created=false;
    if(!$course) {
        $course=create_course((object)[
            'category'=>$categoryid,'fullname'=>'Inglés C1 — Comunicación independiente (piloto)',
            'shortname'=>'UDO-ENG-C1','idnumber'=>'UDO-ENG-C1',
            'summary'=>'<p>Curso piloto C1 con seis unidades completas, audios de práctica, seis cuestionarios, seis tareas Writing con rúbricas C1, seis páginas Speaking de práctica y una prueba de logro de cuatro destrezas.</p><p>Writing y Speaking finales requieren revisión docente. Speaking se entrega como un audio grabado de 4–5 minutos que el docente escucha y califica asincrónicamente mediante rúbrica; la carga del archivo no concede aprobación automática. La adaptación del formato oral y las rúbricas siguen sujetas a ratificación académica; el curso no emite certificados oficiales MCER, IELTS ni TOEFL.</p>',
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
            => 'Writing y Speaking finales requieren revisión docente. Speaking se entrega como un audio grabado de 4–5 minutos que el docente escucha y califica asincrónicamente mediante rúbrica; la carga del archivo no concede aprobación automática. La adaptación del formato oral y las rúbricas siguen sujetas a ratificación académica.',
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

    $pages=udo_english_c1_unit_pages();$pagescreated=0;
    $previous=$USER;$USER=get_admin();
    try {
        foreach($pages as $number=>$page) {
            $section=$DB->get_record('course_sections',['course'=>$course->id,'section'=>$number],'*',MUST_EXIST);
            if(trim((string)$section->name)==='' || ($number===0 && $section->name==='General')) {
                $section->name=$page['section'];$section->summary='<p>'.s($page['intro']).'</p>';
                $section->summaryformat=FORMAT_HTML;$section->timemodified=time();$DB->update_record('course_sections',$section);
            }
            if(udo_english_c1_ensure_page($course,(int)$number,$page))$pagescreated++;
        }
    } finally{$USER=$previous;}

    $audio=udo_english_c1_attach_unit_audio($course);
    $writingtasks=udo_english_c1_writing_tasks();$speakingtasks=udo_english_c1_speaking_pages();
    $writingcmids=[];$assignmentscreated=0;$rubricscreated=0;$speakingcreated=0;
    foreach($writingtasks as $unit=>$task) {
        $writingcmids[$unit]=udo_english_a1_ensure_open_assignment(
            $course,$unit,$unit,$task,'writing',$assignmentscreated,$rubricscreated,'C1'
        );
        if(udo_english_c1_ensure_speaking_practice($course,$unit,$speakingtasks[$unit]))$speakingcreated++;
    }

    $sets=udo_english_c1_question_sets();$quizcmids=[];
    $previous=$USER;$USER=get_admin();
    try {
        foreach($sets as $unit=>$questions) {
            $quiz=udo_english_a1_build_one_quiz(
                $course,$unit,'UDO-ENG-C1-Q-U'.sprintf('%02d',$unit),
                'Evaluación autocorregible — C1 Unidad '.(24+$unit),
                '<p>Responde las 12 preguntas después de estudiar la lección. Tienes intentos ilimitados para practicar. La referencia formativa para completar la unidad es 70%. Revisa las explicaciones y entrega el Writing para recibir comentarios docentes.</p>',
                $questions,70
            );
            if((int)$quiz['questions']!==12)throw new coding_exception('C1 unit '.(24+$unit).' quiz must have 12 questions.');
            $quizcmids[$unit]=(int)$quiz['cmid'];
            mtrace('udo: C1 unit '.(24+$unit).' assessment ready; questions=12; pass=70% formative.');
        }
        foreach($sets as $unit=>$questions) {
            if($unit>1) {
                $pagecm=$DB->get_record('course_modules',['course'=>$course->id,'idnumber'=>'UDO-ENG-C1-U'.sprintf('%02d',$unit)],'id',MUST_EXIST);
                udo_english_a1_apply_completion_restriction((int)$pagecm->id,[$quizcmids[$unit-1],$writingcmids[$unit-1]]);
                udo_english_a1_apply_completion_restriction($quizcmids[$unit],[$quizcmids[$unit-1],$writingcmids[$unit-1]]);
            }
            udo_english_a1_apply_completion_restriction($writingcmids[$unit],[$quizcmids[$unit]]);
        }

        $finalquestions=udo_english_c1_final_questions();
        $final=udo_english_a1_build_one_quiz(
            $course,7,'UDO-ENG-C1-Q-ACHIEVEMENT','Prueba de logro C1 — Listening, Reading y Language',
            '<p>Prueba de logro C1 basada en EX-C1-1. Tiempo total de referencia: 45 minutos: Listening (10 min), Reading (10 min) y uso del idioma (8 min) en este cuestionario; Writing (12 min) y Speaking docente (5 min) en las actividades siguientes. Los dos audios aparecen en las preguntas 1 y 4; el texto de lectura y sus párrafos aparecen en la pregunta 6.</p><p>El cuestionario permite intentos de práctica y registra su realización. No constituye por sí solo una decisión oficial de nivel ni una certificación.</p>',
            $finalquestions,null,0
        );
        if((int)$final['questions']!==15)throw new coding_exception('C1 achievement quiz must have 15 questions.');
        $quizrecord=$DB->get_record('quiz',['id'=>$final['quizid']],'*',MUST_EXIST);
        $objectiveattemptcount=$DB->count_records('quiz_attempts',['quiz'=>$quizrecord->id]);
        $quizrecord->name='Práctica objetiva C1 provisional — EX-C1-1 pendiente de audio validado';
        $provisionalmarker='<!-- UDO_C1_SOURCE_AUDIO_PROVISIONAL_V1 -->';
        if(!str_contains((string)$quizrecord->intro,$provisionalmarker)) {
            $quizrecord->intro=rtrim((string)$quizrecord->intro)
                . "\n\n" . $provisionalmarker
                . '<p><strong>PRÁCTICA OBJETIVA C1 PROVISIONAL — NO ES UNA ADMINISTRACIÓN ESTANDARIZADA DE EX-C1-1.</strong>'
                . ' Los 15 reactivos objetivos siguen la estructura fuente Q01–Q15. Sin embargo, los audios de esta instalación son sintéticos y todos los segmentos se generan con voz en-GB, diferenciando hablantes solo por tono. '
                . 'Esto no coincide con la especificación fuente: AU01 requiere tres voces de acento mixto y AU02 una voz en-US. El reproductor permite repetición y no existe control de una sola reproducción ni aprobación editorial/acústica registrada. '
                . 'El resultado puede utilizarse para práctica, pero no para afirmar Listening estandarizado ni dominio integral C1. '
                . 'El componente de Writing (Q16) y Speaking (Q17) se evalúa aparte con evidencia docente real.</p>';
        }
        if($objectiveattemptcount===0) {
            $quizrecord->timelimit=28*60;
            $quizrecord->questionsperpage=0;
        } else if((int)$quizrecord->timelimit!==28*60 || (int)$quizrecord->questionsperpage!==0) {
            mtrace('udo: C1 objective quiz timing/pagination preserved because historical attempts exist.');
        }
        $quizrecord->timemodified=time();
        $DB->update_record('quiz',$quizrecord);

        foreach([
            ['UDO-ENG-C1-Q-ACHIEVEMENT_Q01','udo_c1_achievement_garden.mp3','<!-- UDO_C1_ACHIEVEMENT_LISTENING_ONE -->','Listening — Planning a community garden proposal'],
            ['UDO-ENG-C1-Q-ACHIEVEMENT_Q04','udo_c1_achievement_tax.mp3','<!-- UDO_C1_ACHIEVEMENT_LISTENING_TWO -->','Listening — Why people pay their taxes'],
        ] as [$name,$filename,$marker,$heading]) {
            $question=$DB->get_record_sql(
                "SELECT q.* FROM {question} q JOIN {question_versions} qv ON qv.questionid=q.id
                 JOIN {question_bank_entries} qbe ON qbe.id=qv.questionbankentryid
                 WHERE qbe.questioncategoryid=:categoryid AND qv.version=1 AND q.name=:questionname",
                ['categoryid'=>$final['categoryid'],'questionname'=>$name],MUST_EXIST);
            udo_english_c1_attach_question_audio((int)$final['cmid'],(int)$question->id,$filename,$marker,$heading);
        }
        $readingquestion=$DB->get_record_sql(
            "SELECT q.* FROM {question} q JOIN {question_versions} qv ON qv.questionid=q.id
             JOIN {question_bank_entries} qbe ON qbe.id=qv.questionbankentryid
             WHERE qbe.questioncategoryid=:categoryid AND qv.version=1 AND q.name=:questionname",
            ['categoryid'=>$final['categoryid'],'questionname'=>'UDO-ENG-C1-Q-ACHIEVEMENT_Q06'],MUST_EXIST);
        udo_english_c1_attach_final_reading((int)$final['cmid'], (int)$readingquestion->id);
        $languagequestion=$DB->get_record_sql(
            "SELECT q.* FROM {question} q JOIN {question_versions} qv ON qv.questionid=q.id
             JOIN {question_bank_entries} qbe ON qbe.id=qv.questionbankentryid
             WHERE qbe.questioncategoryid=:categoryid AND qv.version=1 AND q.name=:questionname",
            ['categoryid'=>$final['categoryid'],'questionname'=>'UDO-ENG-C1-Q-ACHIEVEMENT_Q09'],MUST_EXIST);
        udo_english_c1_attach_final_language_heading((int)$final['cmid'], (int)$languagequestion->id);

        $core=array_merge(array_values($quizcmids),array_values($writingcmids));
        udo_english_a1_apply_completion_restriction((int)$final['cmid'],$core);

        $finalwriting=udo_english_a1_ensure_final_skill_assignment(
            $course,7,'writing','UDO-ENG-C1-FINAL-WRITING','Writing — Prueba de logro C1',
            '<h2>Writing — C1 achievement task (12 min)</h2><p><strong>Tiempo de referencia:</strong> 12 minutos. Escribe un ensayo de al menos 200 palabras sobre esta pregunta de EX-C1-1: <em>“Some people believe that public libraries are no longer necessary because information is available online. To what extent do you agree or disagree?”</em></p><p>Usa registro formal, al menos dos recursos de hedging, una topic sentence con nominalización y una oración hendida (cleft sentence) o una inversión. Presenta una postura consistente, desarrolla razones y ejemplos, organiza introducción, párrafos de desarrollo y conclusión, y utiliza vocabulario preciso sin contracciones.</p><p>Entrega el texto en el editor de Moodle. El docente aplicará la rúbrica piloto C1 y dejará comentarios. No adjuntes archivos.</p>',
            'C1'
        );
        udo_english_a1_apply_completion_restriction((int)$finalwriting['cmid'],array_merge($core,[(int)$final['cmid']]));
        $finalspeaking=udo_english_a1_ensure_final_skill_assignment(
            $course,7,'speaking','UDO-ENG-C1-FINAL-SPEAKING','Speaking — Prueba oral C1 (audio asincrónico)',
            '<h2>Speaking — C1 asynchronous audio assessment</h2><p><strong>Tiempo de referencia:</strong> 4–5 minutos. Graba una presentación crítica sobre un servicio público importante de tu ciudad o de una ciudad ficticia. Explica cómo funciona, qué problemas enfrenta, qué evidencia permite evaluar su impacto y qué mejoras serían prioritarias. Después responde: Should governments increase spending on public services even when taxes rise? Present a balanced position and acknowledge a counterargument.</p><p>Utiliza hedging, nominalización, conectores argumentativos y registro académico. El docente escuchará el audio y calificará fluidez, desarrollo crítico, inteligibilidad, vocabulario y control de estructuras C1 con la rúbrica en Moodle. No necesitas una sesión en directo.</p><p>Entrega un solo audio MP3, M4A u OGG de máximo 10 MB; Moodle puede mostrar un límite menor según la configuración del sitio; no envíes video, transcripción ni datos sensibles. La entrega no equivale por sí sola a aprobación. La rúbrica es piloto y no constituye una certificación oficial.</p>',
            'C1'
        );
        udo_english_a1_apply_completion_restriction((int)$finalspeaking['cmid'],
            array_merge($core,[(int)$final['cmid'],(int)$finalwriting['cmid']]));

        $allcriteria=array_merge(array_values($quizcmids),array_values($writingcmids),[
            (int)$final['cmid'],(int)$finalwriting['cmid'],(int)$finalspeaking['cmid']
        ]);
        $criteriaadded=udo_english_a1_add_final_completion_criteria($course,$allcriteria);
        $verification=udo_english_c1_verify_integrity($course,['categoryid'=>(int)$final['categoryid']]);
        mtrace('udo: C1 integrity checks passed='.$verification['passed'].'/'.$verification['total']
            .'; qtypes='.json_encode($verification['questiontypes']));
    } finally {$USER=$previous;}

    rebuild_course_cache($course->id,true);
    mtrace('udo: C1 pilot course '.($created?'created':'ensured')
        .'; courseid='.$course->id
        .'; lesson pages created='.$pagescreated
        .'; unit audio files created='.$audio['created']
        .'; audio pages updated='.$audio['updated']
        .'; audio skipped='.$audio['skipped']
        .'; Writing assignments created='.$assignmentscreated
        .'; C1 rubrics created='.$rubricscreated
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
