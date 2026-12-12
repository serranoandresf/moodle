<?php
// C2 pilot course builder. It reuses the version-tested Moodle quiz, assignment,
// rubric and completion helpers shared with A1. All materials remain formative;
// this file does not issue certificates or claim externally validated CEFR results.

function udo_english_c2_unit_pages(): array {
    return [
        0 => [
            'section'=>'Guía de estudio y ruta C2','idnumber'=>'UDO-ENG-C2-GUIDE',
            'name'=>'Guía de estudio — Inglés C2','intro'=>'Ruta de dominio: precisión léxica, ironía, retórica, paráfrasis y lectura especializada.',
            'html'=> <<<'HTML'
<h2>Bienvenido al nivel C2 — Nuance, style and final polish</h2>
<p>C2 se centra en el control fino del significado, el estilo y el registro. No se trata solo de usar vocabulario difícil, sino de escoger la palabra exacta, reconocer ironía y subtexto, construir argumentos persuasivos y reformular información compleja sin alterar su significado.</p>
<ol>
<li><strong>Unit 31 — Art, creativity and taste:</strong> connotación, colocaciones, intensificadores y adjetivos no graduables.</li>
<li><strong>Unit 32 — Health, mind and society:</strong> idioms, binomials y expresiones fijas en registros distintos.</li>
<li><strong>Unit 33 — History, memory and narrative:</strong> ironía, understatement, hyperbole, euphemism y voz narrativa.</li>
<li><strong>Unit 34 — Education, persuasion and public speaking:</strong> tricolon, anaphora, antithesis, parallelism e inversión retórica.</li>
<li><strong>Unit 35 — Nature, travel and global change:</strong> paráfrasis precisa, nominalización, voz y síntesis entre fuentes.</li>
<li><strong>Unit 36 — Specialised texts and exam mastery:</strong> textos densos de investigación, economía y derecho; estructuras nominales complejas y cláusulas participiales.</li>
</ol>
<h3>Cómo estudiar</h3><ol><li>Aprende las palabras por connotación, colocación y registro; registra por qué un sinónimo no siempre es intercambiable.</li><li>Escucha los audios a velocidad normal y observa sarcasmo, ironía, intención y matices de tono.</li><li>Lee textos extensos y especializados; distingue afirmaciones, inferencias y reservas.</li><li>Practica paráfrasis a nivel de oración y párrafo sin cambiar datos ni postura del autor.</li><li>Completa el cuestionario y la tarea Writing; practica Speaking en voz alta y con retroalimentación docente al final.</li></ol>
<h3>Evaluación</h3><p>El nivel incluye seis cuestionarios de unidad, tareas Writing con rúbricas C2 y prácticas Speaking. La prueba de logro EX-C2-1 tiene 45 minutos de referencia: Listening (8), Reading (10), lenguaje y datos (8), Writing (14) y Speaking (5). Hay además un simulacro independiente EX-C2-2 con tareas de escritura y TOEFL. La rúbrica y los umbrales son pilotos académicos; no se emite certificado oficial ni se garantiza puntuación de un examen externo.</p>
HTML
        ],
        1 => [
            'section'=>'C2.1 — Art, creativity and taste','idnumber'=>'UDO-ENG-C2-U01',
            'name'=>'Unidad 31 — Art, creativity and taste','intro'=>'Connotación, colocaciones, intensificadores y adjetivos no graduables.',
            'html'=> <<<'HTML'
<h2>Unit 31 — Art, creativity and taste</h2><p><strong>Tiempo guiado:</strong> 40 minutos. <strong>Destrezas:</strong> Listening, Reading, Writing y Speaking.</p>
<h3>Objetivos</h3><ul><li>Distinguir sinónimos próximos según connotación, intensidad y registro.</li><li>Escoger colocaciones naturales e intensificadores precisos.</li><li>Reconocer adjetivos graduables y no graduables.</li><li>Describir una obra de arte con juicio estético matizado.</li></ul>
<h3>Vocabulario — Near synonyms and connotation</h3>
<table><thead><tr><th>Word</th><th>Nuance</th><th>Example</th></tr></thead><tbody>
<tr><td>thrifty / frugal / stingy</td><td>ahorrador positivo / austero deliberado / tacaño negativo</td><td>She is thrifty, not stingy.</td></tr>
<tr><td>moving / poignant / sentimental</td><td>emocionante / conmovedor con tristeza / sentimental o excesivamente emotivo</td><td>a poignant ending</td></tr>
<tr><td>slim / slender / skinny</td><td>delgado neutral / esbelto positivo / flaco con matiz negativo</td><td>a slender figure</td></tr>
<tr><td>confident / self-assured / arrogant</td><td>seguro / plenamente confiado / arrogante</td><td>quietly self-assured</td></tr>
<tr><td>eccentric / unconventional / bizarre</td><td>excéntrico / no convencional / extraño</td><td>an unconventional artist</td></tr>
<tr><td>flawless / immaculate / pristine</td><td>sin defectos / impecable / intacto y sin uso</td><td>an immaculate performance</td></tr>
</tbody></table>
<h3>Grammar and collocation — Gradability</h3>
<p>Adjetivos graduables admiten <em>very, rather, fairly, extremely</em>: <em>very beautiful, rather unusual</em>. Adjetivos no graduables expresan categorías absolutas: <em>absolutely superb, utterly impossible, completely unique</em>. Evita <em>very superb</em> o <em>extremely unique</em> en prosa cuidada. La palabra exacta depende del sustantivo: <em>make a judgement</em>, <em>convey an emotion</em>, <em>evoke a memory</em>, <em>challenge convention</em>.</p>
<h3>Listening — Reviewing a sculpture exhibition</h3><blockquote><p><strong>A:</strong> I expected the exhibition to be rather conventional, but the final sculpture was absolutely extraordinary.<br><strong>B:</strong> I agree. The first room was beautifully arranged, although some pieces felt sentimental rather than genuinely moving.<br><strong>A:</strong> The portrait of the old sailor was particularly poignant. It conveyed a whole life without looking sentimental.<br><strong>B:</strong> Exactly. The artist is clearly self-assured, but never arrogant. I would call the collection unconventional rather than bizarre.</p></blockquote>
<h3>Reading — The value of artistic restraint</h3><blockquote><p>Critics sometimes praise a performance as flawless when they mean that it has been technically immaculate. Yet precision alone does not guarantee emotional force. A restrained performance may be more moving than an extravagant one, because the audience is allowed to infer what remains unsaid. The distinction between simplicity and emptiness is subtle: the former is carefully achieved, whereas the latter is merely the absence of detail.</p></blockquote>
<h3>Exam focus</h3><p>En C2 la pregunta puede medir el tono y la intención, no solo el significado literal. Comprueba connotación, colocación y contexto antes de seleccionar un sinónimo. En Writing, evita intensificadores vagos y repetición léxica.</p>
<h3>Practice</h3><ol><li>Choose the best phrase: an absolutely / very superb performance.</li><li>Which word is usually negative: thrifty, frugal or stingy?</li><li>Complete: The final scene was deeply ___ (moving / poignant / skinny).</li><li>Write two sentences contrasting an unconventional artist with a bizarre one.</li></ol><p><strong>Respuestas:</strong> absolutely superb; stingy; poignant o moving según contexto.</p>
HTML
        ],
        2 => [
            'section'=>'C2.2 — Health, mind and society','idnumber'=>'UDO-ENG-C2-U02',
            'name'=>'Unidad 32 — Health, mind and society','intro'=>'Idioms, binomials y expresiones fijas en contexto.',
            'html'=> <<<'HTML'
<h2>Unit 32 — Health, mind and society</h2><p><strong>Tiempo guiado:</strong> 40 minutos. <strong>Destrezas:</strong> Listening, Reading, Writing y Speaking.</p>
<h3>Objetivos</h3><ul><li>Interpretar idioms por contexto, no por traducción literal.</li><li>Usar binomials y expresiones fijas con orden y registro apropiados.</li><li>Distinguir expresiones neutrales, informales y formales.</li><li>Integrar modismos con naturalidad, sin sobrecargar una respuesta académica.</li></ul>
<h3>Vocabulary — Idioms and binomials</h3>
<table><thead><tr><th>Expression</th><th>Meaning</th><th>Example</th></tr></thead><tbody>
<tr><td>the tip of the iceberg</td><td>una pequeña parte visible de un problema mayor</td><td>The figures are only the tip of the iceberg.</td></tr>
<tr><td>a double-edged sword</td><td>algo con beneficios y riesgos</td><td>Social media can be a double-edged sword.</td></tr>
<tr><td>under the weather</td><td>indispuesto o algo enfermo</td><td>I'm feeling a little under the weather.</td></tr>
<tr><td>back to square one</td><td>volver al punto de partida</td><td>The plan failed, so we're back to square one.</td></tr>
<tr><td>odds and ends</td><td>cosas pequeñas y variadas</td><td>She packed a few odds and ends.</td></tr>
<tr><td>trial and error</td><td>ensayo y error</td><td>The team learned through trial and error.</td></tr>
<tr><td>wear and tear</td><td>desgaste por uso</td><td>The building shows signs of wear and tear.</td></tr>
<tr><td>give and take</td><td>compromiso mutuo</td><td>Healthy relationships require give and take.</td></tr>
</tbody></table>
<h3>Register and idiomatic control</h3><p>Los idioms suelen ser expresivos e informales; en ensayos académicos deben aparecer solo si encajan. <em>Under the weather</em> es conversacional; <em>experiencing mild symptoms</em> es más formal. No traduzcas literalmente las palabras de un idiom ni cambies el orden fijo de un binomial. Algunas expresiones aceptan variación, pero muchas son unidades léxicas establecidas.</p>
<h3>Listening — A discussion about wellbeing</h3><blockquote><p><strong>A:</strong> The problems in the survey may be only the tip of the iceberg.<br><strong>B:</strong> True. Online support is a double-edged sword: it can connect people, but it can also intensify comparison.<br><strong>A:</strong> We tried a peer-support group, but attendance dropped after the first week.<br><strong>B:</strong> Then we may be back to square one. It takes trial and error to find a format that works.<br><strong>A:</strong> Agreed. And the programme needs some give and take between students and staff.</p></blockquote>
<h3>Reading — The social cost of isolation</h3><blockquote><p>Loneliness is often treated as a private feeling, yet it may have consequences for public health. Survey data are unlikely to reveal the whole problem: reported isolation can be only the tip of the iceberg. Community centres and peer groups offer support, although digital contact is a double-edged sword. While an online message may help someone feel connected, it cannot always replace face-to-face interaction. Effective programmes require trial and error, and their success depends on give and take between service providers and residents.</p></blockquote>
<h3>Exam focus</h3><p>Una pregunta C2 puede preguntar qué expresa un idiom según contexto. Localiza el tono y la relación lógica antes de elegir. Para Speaking, usa una expresión idiomática natural cuando aporte precisión; no insertes una en cada frase.</p>
<h3>Practice</h3><ol><li>“The reported cases are only the ___ of the iceberg.”</li><li>Which phrase means benefits and risks at the same time?</li><li>Complete: We learned through trial and ___.</li><li>Rewrite formally: “I'm a bit under the weather.”</li></ol><p><strong>Respuestas:</strong> tip; a double-edged sword; error; I am experiencing mild symptoms.</p>
HTML
        ],
        3 => [
            'section'=>'C2.3 — History, memory and narrative','idnumber'=>'UDO-ENG-C2-U03',
            'name'=>'Unidad 33 — History, memory and narrative','intro'=>'Irony, understatement, hyperbole, euphemism and narrative perspective.',
            'html'=> <<<'HTML'
<h2>Unit 33 — History, memory and narrative</h2><p><strong>Tiempo guiado:</strong> 40 minutos. <strong>Destrezas:</strong> Listening, Reading, Writing y Speaking.</p>
<h3>Objetivos</h3><ul><li>Reconocer ironía verbal y situacional.</li><li>Distinguir understatement, hyperbole y euphemism.</li><li>Interpretar el punto de vista del narrador y la distancia entre narrador y personaje.</li><li>Analizar el tono implícito en diálogos y textos históricos.</li></ul>
<h3>Vocabulary — Rhetorical and narrative effects</h3>
<table><thead><tr><th>Device</th><th>Purpose</th><th>Example</th></tr></thead><tbody>
<tr><td>irony</td><td>contraste entre lo dicho y lo que se quiere transmitir</td><td>“Brilliant timing,” he said as the train left.</td></tr>
<tr><td>sarcasm</td><td>ironía mordaz dirigida a alguien</td><td>“Well done,” after a clear mistake.</td></tr>
<tr><td>understatement</td><td>minimizar deliberadamente</td><td>“A bit inconvenient,” after a flood.</td></tr>
<tr><td>hyperbole</td><td>exagerar para enfatizar</td><td>I've told you a million times.</td></tr>
<tr><td>euphemism</td><td>expresión suavizada para un tema delicado</td><td>passed away; let go from a job</td></tr>
<tr><td>dramatic irony</td><td>el público sabe algo que el personaje ignora</td><td>the audience knows the letter is forged</td></tr>
</tbody></table>
<h3>Narrative perspective</h3><p>Un narrador en primera persona ofrece acceso limitado y subjetivo; un narrador omnisciente puede revelar motivaciones que los personajes desconocen. El discurso indirecto libre mezcla la voz del narrador con el pensamiento del personaje: <em>So that was his reward? After all those years?</em> El contexto determina si la frase es una pregunta literal o una reacción irónica.</p>
<h3>Listening — The history of a family photograph</h3><blockquote><p><strong>A:</strong> My grandfather called this his “slightly eventful” journey. He had crossed three borders during a war.<br><strong>B:</strong> Slightly eventful? That's quite an understatement.<br><strong>A:</strong> He never liked to dramatise things. He would say, “Well, at least the weather was pleasant,” even after describing a bombing.<br><strong>B:</strong> So humour was his way of coping.<br><strong>A:</strong> Perhaps. But he also used euphemisms. When a neighbour died, he said the man had “gone to a better place.”</p></blockquote>
<h3>Reading — The unreliable narrator</h3><blockquote><p>At the time, I thought the whole affair was a minor inconvenience. The roof had collapsed, the archive had been soaked, and the mayor had resigned, but really, what was a little rain among friends? I told myself that the records could be replaced. Years later I discovered that the missing box contained the only surviving account of the strike. It was then that I realised how much I had lost.</p></blockquote>
<h3>Exam focus</h3><p>En preguntas sobre tono, identifica la distancia entre la situación y las palabras del hablante. El understatement suele decir menos de lo que la situación justifica; la hyperbole exagera; la ironía depende del contraste.</p>
<h3>Practice</h3><ol><li>After a serious accident, someone says “Well, that went smoothly.” Which device is used?</li><li>“I've waited forever” is an example of…</li><li>What is the likely effect of “a bit inconvenient” after a flood?</li><li>Write one understated and one hyperbolic sentence about missing a train.</li></ol><p><strong>Respuestas:</strong> irony; hyperbole; understatement.</p>
HTML
        ],
        4 => [
            'section'=>'C2.4 — Education, persuasion and public speaking','idnumber'=>'UDO-ENG-C2-U04',
            'name'=>'Unidad 34 — Education, persuasion and public speaking','intro'=>'Tricolon, anaphora, antithesis, parallelism, rhetorical questions and inversion for effect.',
            'html'=> <<<'HTML'
<h2>Unit 34 — Education, persuasion and public speaking</h2><p><strong>Tiempo guiado:</strong> 40 minutos. <strong>Destrezas:</strong> Listening, Reading, Writing y Speaking.</p>
<h3>Objetivos</h3><ul><li>Identificar y usar recursos retóricos en discursos.</li><li>Construir paralelismo y tricolon sin perder claridad.</li><li>Emplear anaphora y antithesis para organizar ideas.</li><li>Adaptar ritmo, énfasis y preguntas retóricas al propósito del discurso.</li></ul>
<h3>Rhetorical devices</h3><table><thead><tr><th>Device</th><th>Meaning</th><th>Example</th></tr></thead><tbody>
<tr><td>tricolon</td><td>serie de tres elementos</td><td>We need courage, clarity and commitment.</td></tr>
<tr><td>anaphora</td><td>repetición al inicio de cláusulas</td><td>We will learn, we will build, we will lead.</td></tr>
<tr><td>antithesis</td><td>contraste equilibrado</td><td>Ask not what the school can do for you, but what you can do for the school.</td></tr>
<tr><td>parallelism</td><td>estructuras gramaticales equivalentes</td><td>to learn, to question and to create</td></tr>
<tr><td>rhetorical question</td><td>pregunta que invita a reflexionar</td><td>What kind of future do we want?</td></tr>
<tr><td>inversion for effect</td><td>orden alterado para énfasis</td><td>Only then did we understand.</td></tr></tbody></table>
<h3>Grammar and delivery</h3><p>El paralelismo requiere mantener la misma forma gramatical en una serie. La anáfora da ritmo, pero el exceso suena artificial. Una pregunta retórica debe desarrollar una idea posterior. Las inversiones con <em>only then, rarely, never</em> enfatizan; no las uses en cada oración. En un discurso, el silencio y la pausa también comunican.</p>
<h3>Listening — Opening a university debate</h3><blockquote><p>We are here not merely to defend a policy, but to examine its consequences. We need evidence, we need courage, and we need a willingness to change our minds. Is a university successful simply because its buildings are modern? Surely not. Only when students are challenged, supported and heard does learning become meaningful. Our task is not to preserve every tradition, but to preserve what is worth passing on.</p></blockquote>
<h3>Reading — The language of persuasion</h3><blockquote><p>Effective public speaking is rarely a matter of ornament alone. A tricolon may make a point memorable, yet it cannot replace sound reasoning. Anaphora can reinforce a central claim, although repetition without development quickly becomes tiresome. Antithesis is most effective when the contrast is genuine, not manufactured. Ultimately, persuasive language succeeds when structure, evidence and delivery work together.</p></blockquote>
<h3>Exam focus</h3><p>Al analizar un discurso identifica el recurso y su función: contrastar, reforzar, condensar o guiar la atención. En Speaking Part 2, una estructura retórica discreta puede ayudar a organizar, pero no sustituye ejemplos y desarrollo.</p>
<h3>Practice</h3><ol><li>“We need fairness, we need access, we need opportunity.” Which device?</li><li>“Only after the vote ___ the scale of the problem.” (did we realise / we realised)</li><li>Correct the parallel structure: to read carefully, writing clearly and to speak confidently.</li><li>Write one rhetorical question and answer it with evidence.</li></ol><p><strong>Respuestas:</strong> anaphora and tricolon; did we realise; to read carefully, to write clearly and to speak confidently.</p>
HTML
        ],
        5 => [
            'section'=>'C2.5 — Nature, travel and global change','idnumber'=>'UDO-ENG-C2-U05',
            'name'=>'Unidad 35 — Nature, travel and global change','intro'=>'Paraphrase at sentence and paragraph level; source synthesis and meaning preservation.',
            'html'=> <<<'HTML'
<h2>Unit 35 — Nature, travel and global change</h2><p><strong>Tiempo guiado:</strong> 40 minutos. <strong>Destrezas:</strong> Listening, Reading, Writing y Speaking.</p>
<h3>Objetivos</h3><ul><li>Parafrasear sin cambiar el alcance, el grado de certeza ni la relación lógica.</li><li>Reformular mediante sinónimos, cambio de categoría gramatical, voz y reordenación de cláusulas.</li><li>Sintetizar dos fuentes que coinciden parcialmente.</li><li>Describir tendencias de turismo y globalización con datos exactos.</li></ul>
<h3>Vocabulary and paraphrasing toolkit</h3><table><thead><tr><th>Technique</th><th>Source</th><th>Paraphrase</th></tr></thead><tbody>
<tr><td>Synonym</td><td>Tourism increased rapidly.</td><td>Visitor numbers rose sharply.</td></tr>
<tr><td>Word-class change</td><td>The region became more accessible.</td><td>The increased accessibility of the region…</td></tr>
<tr><td>Active/passive</td><td>Officials introduced a visitor levy.</td><td>A visitor levy was introduced by officials.</td></tr>
<tr><td>Clause reordering</td><td>Although costs rose, demand remained high.</td><td>Demand remained high despite the rise in costs.</td></tr>
<tr><td>Scope and certainty</td><td>Some residents may benefit.</td><td>A proportion of residents could gain.</td></tr>
</tbody></table>
<p>Una paráfrasis fiel conserva cantidad, alcance, temporalidad, certeza y causalidad. <em>Some</em> no significa <em>most</em>; <em>may</em> no significa <em>will</em>; correlación no equivale a causalidad. Al sintetizar dos fuentes atribuye correctamente cada postura y señala coincidencias y diferencias.</p>
<h3>Listening — A debate on overtourism</h3><blockquote><p><strong>A:</strong> Tourism provides employment, but the benefits are not distributed evenly.<br><strong>B:</strong> True. In some destinations, rents have risen faster than local wages.<br><strong>A:</strong> Yet a visitor levy could fund public transport and conservation.<br><strong>B:</strong> Provided that the money is ring-fenced and its use is transparent.<br><strong>A:</strong> So the issue is not whether tourism should stop, but how it should be managed.</p></blockquote>
<h3>Reading — Travel and the changing coastline</h3><blockquote><p>Coastal communities have become increasingly dependent on seasonal tourism. While visitor spending supports local businesses, the expansion of hotels can place pressure on water supplies and fragile habitats. Some municipalities have introduced limits on new construction; others have invested in public transport to reduce congestion. Evidence from several regions suggests that longer stays and travel outside peak months may spread income more evenly, although outcomes vary according to local conditions.</p></blockquote>
<h3>Exam focus</h3><p>En una tarea de paráfrasis identifica qué debe mantenerse: agente, tiempo, cantidad y grado de certeza. En gráficos, describe el patrón general y luego selecciona comparaciones representativas. En síntesis, no atribuyas a una fuente una afirmación de la otra.</p>
<h3>Practice</h3><ol><li>Paraphrase: “Some residents may benefit from the levy.”</li><li>Which paraphrase changes the meaning: “The majority” for “some”, or “a proportion” for “some”?</li><li>Combine: Costs increased. Demand remained high. Use despite.</li><li>Write one sentence synthesising two sources that agree on transport but differ on visitor taxes.</li></ol><p><strong>Respuestas:</strong> A proportion of residents could benefit; “the majority” changes meaning; Demand remained high despite rising costs.</p>
HTML
        ],
        6 => [
            'section'=>'C2.6 — Specialised texts and exam mastery','idnumber'=>'UDO-ENG-C2-U06',
            'name'=>'Unidad 36 — Specialised texts and exam mastery','intro'=>'Dense specialised texts, complex noun phrases, participle clauses and exam strategy.',
            'html'=> <<<'HTML'
<h2>Unit 36 — Specialised texts and exam mastery</h2><p><strong>Tiempo guiado:</strong> 45 minutos. <strong>Destrezas:</strong> Listening, Reading, Writing y Speaking.</p>
<h3>Objetivos</h3><ul><li>Leer informes especializados de investigación, economía y derecho.</li><li>Interpretar grupos nominales extensos, cláusulas participiales y aposiciones.</li><li>Separar la tesis central, evidencia, limitaciones y consecuencias.</li><li>Aplicar una estrategia integral de IELTS Academic/General y TOEFL iBT.</li></ul>
<h3>Vocabulary — Specialised academic and professional texts</h3><table><thead><tr><th>Expression</th><th>Meaning / use</th><th>Example</th></tr></thead><tbody>
<tr><td>statistically significant</td><td>resultado improbable bajo la hipótesis nula</td><td>a statistically significant difference</td></tr>
<tr><td>confidence interval</td><td>intervalo que expresa incertidumbre estadística</td><td>the 95% confidence interval</td></tr>
<tr><td>subject to judicial review</td><td>susceptible de revisión judicial</td><td>the decision is subject to judicial review</td></tr>
<tr><td>fiscal consolidation</td><td>medidas para reducir déficit/deuda</td><td>a programme of fiscal consolidation</td></tr>
<tr><td>methodological limitation</td><td>restricción del diseño o método</td><td>acknowledge a methodological limitation</td></tr>
<tr><td>underlying assumption</td><td>premisa implícita</td><td>challenge the underlying assumption</td></tr>
</tbody></table>
<h3>Grammar — Dense noun phrases and participle clauses</h3>
<p>Un grupo nominal complejo puede tener determinante, modificadores, núcleo y complementos: <em>the recently published multi-country longitudinal study on urban air quality</em>. Encuentra primero el núcleo (<em>study</em>) y después identifica qué información lo modifica.</p>
<p>Las cláusulas participiales condensan información: <em>Having reviewed the evidence, the panel revised its recommendation.</em> <em>Data collected over five years indicate…</em> Asegúrate de que el sujeto implícito de la cláusula coincide con el sujeto de la oración principal.</p>
<p>La aposición añade una explicación nominal: <em>The report's author, a specialist in constitutional law, questioned the assumption.</em> La densidad no debe sacrificar claridad.</p>
<h3>Listening — Reading a research abstract</h3><blockquote><p>The study examined the effects of low-emission zones across twelve metropolitan areas. Using a longitudinal dataset collected between 2012 and 2022, the researchers compared particulate levels before and after implementation. The results indicate a statistically significant decline in central districts, although the confidence interval was wider in cities with limited monitoring equipment. The authors acknowledge that changes in public transport use may have contributed to the observed effect. Further research is required before causal claims can be made.</p></blockquote>
<h3>Reading — A regulatory decision</h3><blockquote><p>The authority's decision, subject to judicial review, was based on a series of compliance reports submitted by regional inspectors. Having considered the evidence, the panel concluded that the company had failed to disclose a material conflict of interest. The ruling does not establish that every transaction was unlawful; rather, it confirms that the disclosure requirements were not met. The underlying assumption that market transparency follows automatically from voluntary reporting was rejected.</p></blockquote>
<h3>Exam mastery</h3><ol><li>Lee primero la pregunta para identificar qué tipo de evidencia necesitas.</li><li>Subraya el núcleo de los grupos nominales extensos antes de interpretar modificadores.</li><li>Distingue evidencia, inferencia, limitación y conclusión.</li><li>Controla el tiempo por sección y deja minutos para revisar respuestas.</li><li>En Speaking desarrolla una idea, matízala y responde al reto del interlocutor.</li></ol>
<h3>Practice</h3><ol><li>Identify the head noun: “the recently published multi-country longitudinal study”.</li><li>Complete: ___ reviewed the evidence, the panel revised its recommendation. (Having / Have)</li><li>What does subject to judicial review mean?</li><li>Summarise the study's main finding and one limitation in two sentences.</li></ol><p><strong>Respuestas:</strong> study; Having; liable to be reviewed by a court; la respuesta debe incluir la reducción significativa y la incertidumbre por equipos de monitorización limitados.</p>
HTML
        ],
    ];
}
function udo_english_c2_question_sets(): array {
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
function udo_english_c2_ensure_page(stdClass $course, int $section, array $page): bool {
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

function udo_english_c2_attach_unit_audio(stdClass $course): array {
    global $CFG, $DB;

    require_once($CFG->dirroot . '/lib/filelib.php');
    $items = [
        1 => ['idnumber' => 'UDO-ENG-C2-U01', 'filename' => 'udo_c2_u31_dialogue.mp3'],
        2 => ['idnumber' => 'UDO-ENG-C2-U02', 'filename' => 'udo_c2_u32_dialogue.mp3'],
        3 => ['idnumber' => 'UDO-ENG-C2-U03', 'filename' => 'udo_c2_u33_dialogue.mp3'],
        4 => ['idnumber' => 'UDO-ENG-C2-U04', 'filename' => 'udo_c2_u34_dialogue.mp3'],
        5 => ['idnumber' => 'UDO-ENG-C2-U05', 'filename' => 'udo_c2_u35_dialogue.mp3'],
        6 => ['idnumber' => 'UDO-ENG-C2-U06', 'filename' => 'udo_c2_u36_dialogue.mp3'],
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
        $marker = '<!-- UDO_C2_AUDIO_U' . sprintf('%02d', $unit) . ' -->';
        if (!str_contains((string)$page->content, $marker)) {
            $filename = s($item['filename']);
            $audiohtml = $marker
                . '<section class="udo-c2-listening-practice">'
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

function udo_english_c2_writing_tasks(): array {
    return [
        1 => ['idnumber'=>'UDO-ENG-C2-U01-WRITING','name'=>'Writing — Unit 25: Urban development report','prompt'=>'<p><strong>Task:</strong> Write an IELTS Academic Task 1 report of at least 150 words describing the fictional transport data from the lesson: car use falls from 62% to 41%, public transport changes from 24% to 27%, and cycling rises from 4% to 22% between 2000 and 2025. Include an introduction, overview and comparisons. Use varied trend verbs and accurate figures.</p>'],
        2 => ['idnumber'=>'UDO-ENG-C2-U02-WRITING','name'=>'Writing — Unit 26: Business and markets essay','prompt'=>'<p><strong>Task:</strong> Write an IELTS Task 2 essay of at least 280 words: “Some people think governments should regulate large companies more strictly. Others believe markets work best when companies are left alone.” Discuss both views and give your own opinion. Use at least two cleft sentences and precise economic vocabulary.</p>'],
        3 => ['idnumber'=>'UDO-ENG-C2-U03-WRITING','name'=>'Writing — Unit 27: Media literacy academic discussion','prompt'=>'<p><strong>Task:</strong> Write a TOEFL Academic Discussion contribution (at least 100 words) on whether social media companies should be legally responsible for false information. State your position, respond to one opposing point and use at least three suitable hedging devices without weakening your own position.</p>'],
        4 => ['idnumber'=>'UDO-ENG-C2-U04-WRITING','name'=>'Writing — Unit 28: Language and cultural identity essay','prompt'=>'<p><strong>Task:</strong> Write an essay of 250–280 words on whether schools should protect heritage languages even when a global language dominates education and employment. Use nominalisation in at least three topic sentences, acknowledge a counterargument and maintain an academic register.</p>'],
        5 => ['idnumber'=>'UDO-ENG-C2-U05-WRITING','name'=>'Writing — Unit 29: Science and ethics position paper','prompt'=>'<p><strong>Task:</strong> Write a balanced position paper of 250–280 words on whether gene editing should be permitted for preventing inherited disease. Distinguish treatment from enhancement, discuss informed consent and oversight, and use a wide range of concession and synthesis markers.</p>'],
        6 => ['idnumber'=>'UDO-ENG-C2-U06-WRITING','name'=>'Writing — Unit 30: Formal public policy letter','prompt'=>'<p><strong>Task:</strong> Write a formal letter of at least 180 words to a city council recommending a policy to improve public accountability. Explain the issue, propose a measure and justify it. Use a mandative subjunctive, an impersonal passive and precise formal register.</p>'],
    ];
}
function udo_english_c2_speaking_pages(): array {
    return [
        1 => ['name'=>'Speaking practice — Unit 25: Cities and public space','prompt'=>'Explica durante dos minutos cómo debería cambiar una ciudad para mejorar la calidad de vida. Compara transporte, vivienda y espacios públicos. Usa inversión una vez y condicional invertido una vez.'],
        2 => ['name'=>'Speaking practice — Unit 26: Business and markets','prompt'=>'Analiza si las grandes empresas necesitan mayor regulación. Presenta una razón a favor y otra en contra, y concluye. Usa dos cleft sentences para enfatizar información.'],
        3 => ['name'=>'Speaking practice — Unit 27: Media and truth','prompt'=>'Explica cómo una persona puede evaluar la credibilidad de una noticia. Habla de sesgos, verificación y responsabilidad. Usa al menos cinco formas de hedging y una postura clara.'],
        4 => ['name'=>'Speaking practice — Unit 28: Language and identity','prompt'=>'Debate si las lenguas minoritarias deberían recibir apoyo público. Explica la relación entre lengua e identidad y usa nominalizaciones con precisión.'],
        5 => ['name'=>'Speaking practice — Unit 29: Science and ethics','prompt'=>'Presenta un dilema ético relacionado con una innovación científica. Explica beneficios, riesgos y salvaguardas. Usa concesión, contraste y síntesis.'],
        6 => ['name'=>'Speaking practice — Unit 30: Law and public policy','prompt'=>'Explica una política pública que debería adoptar tu país. Mantén un registro formal y usa un subjuntivo mandativo, una pasiva impersonal y una estructura con whereby o the extent to which.'],
    ];
}
function udo_english_c2_ensure_speaking_practice(stdClass $course, int $unit, array $task): bool {
    global $CFG, $DB, $USER;

    require_once($CFG->dirroot . '/course/modlib.php');
    $idnumber = 'UDO-ENG-C2-U' . sprintf('%02d', $unit) . '-SPEAKING-PRACTICE';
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
        'intro' => 'Práctica oral autónoma del nivel C2.',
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

function udo_english_c2_final_questions(): array {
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
function udo_english_c2_attach_question_audio(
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
        throw new moodle_exception('C2 listening audio is missing or invalid: ' . $filename);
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
function udo_english_c2_attach_final_reading(int $questionid): void {
    global $DB;
    $question=$DB->get_record('question',['id'=>$questionid],'*',MUST_EXIST);
    $marker='<!-- UDO_C2_ACHIEVEMENT_READING -->';
    if(!str_contains((string)$question->questiontext,$marker)) {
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
function udo_english_c2_attach_final_language_heading(int $questionid): void {
    global $DB;

    $question = $DB->get_record('question', ['id' => $questionid], '*', MUST_EXIST);
    $marker = '<!-- UDO_C2_ACHIEVEMENT_LANGUAGE -->';
    if (!str_contains((string)$question->questiontext, $marker)) {
        $html = $marker
            . '<section class="udo-c2-achievement-language">'
            . '<h3>Language use — Grammar and everyday English</h3>'
            . '<p>Answer questions 9–15.</p></section><hr>';
        $question->questiontext = $html . (string)$question->questiontext;
        $question->questiontextformat = FORMAT_HTML;
        $DB->update_record('question', $question);
    }
}

function udo_english_c2_verify_integrity(stdClass $course, array $build): array {
    global $CFG, $DB;
    require_once($CFG->dirroot . '/grade/grading/lib.php');
    require_once($CFG->dirroot . '/grade/grading/form/rubric/lib.php');
    require_once($CFG->dirroot . '/completion/criteria/completion_criteria_activity.php');

    $checks = [];
    $assert = static function(string $name, bool $passed) use (&$checks): void {
        $checks[$name] = $passed;
        if (!$passed) throw new coding_exception('C2 course integrity check failed: ' . $name);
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

    $assert('course is the separate UDO C2 pilot',(string)$course->idnumber==='UDO-ENG-C2');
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
        $pagecm=$getcm('UDO-ENG-C2-U'.$unitid);
        $page=$DB->get_record('page',['id'=>$pagecm->instance],'*',MUST_EXIST);
        $assert('unit '.$unit.' lesson page exists',str_contains((string)$page->name,'Unidad '.(24+$unit)));
        $pagecontext=context_module::instance((int)$pagecm->id);
        $filename='udo_c2_u'.sprintf('%02d',24+$unit).'_dialogue.mp3';
        $audio=$fs->get_file($pagecontext->id,'mod_page','content',0,'/',$filename);
        $assert('unit '.$unit.' audio player and MP3 exist',
            str_contains((string)$page->content,'UDO_C2_AUDIO_U'.$unitid) && (bool)$audio && !$audio->is_directory());

        $quizcm=$getcm('UDO-ENG-C2-Q-U'.$unitid);
        $quiz=$DB->get_record('quiz',['id'=>$quizcm->instance],'*',MUST_EXIST);
        $assert('unit '.$unit.' quiz has 12 questions',(int)$DB->count_records('quiz_slots',['quizid'=>$quiz->id])===12);
        $grade=grade_item::fetch(['itemtype'=>'mod','itemmodule'=>'quiz','iteminstance'=>$quiz->id,'itemnumber'=>0]);
        $assert('unit '.$unit.' quiz has formative 70 percent reference',
            $grade && abs((float)$grade->gradepass-70.0)<0.001
            && (int)$quizcm->completion===COMPLETION_TRACKING_AUTOMATIC
            && (int)$quizcm->completionpassgrade===1
            && (int)$quizcm->completiongradeitemnumber===0);
        $unitquizcmids[$unit]=(int)$quizcm->id;$allcoursecmids[]=(int)$quizcm->id;

        $writingcm=$getcm('UDO-ENG-C2-U'.$unitid.'-WRITING');
        $writing=$DB->get_record('assign',['id'=>$writingcm->instance],'*',MUST_EXIST);
        $assert('unit '.$unit.' Writing accepts online text only',
            $pluginvalue((int)$writing->id,'onlinetext')==='1'
            && $pluginvalue((int)$writing->id,'file')==='0'
            && (int)$writing->completionsubmit===1);
        $assert('unit '.$unit.' has active C2 rubric',$rubricready((int)$writingcm->id));
        $unitwritingcmids[$unit]=(int)$writingcm->id;$allcoursecmids[]=(int)$writingcm->id;

        $speakingcm=$getcm('UDO-ENG-C2-U'.$unitid.'-SPEAKING-PRACTICE');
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

    $finalcm=$getcm('UDO-ENG-C2-Q-ACHIEVEMENT');
    $finalquiz=$DB->get_record('quiz',['id'=>$finalcm->instance],'*',MUST_EXIST);
    $assert('C2 achievement quiz has 15 objective questions',(int)$DB->count_records('quiz_slots',['quizid'=>$finalquiz->id])===15);
    $assert('C2 achievement quiz is 28 minutes, one page and unlimited attempts',
        (int)$finalquiz->timelimit===1680 && (int)$finalquiz->questionsperpage===0 && (int)$finalquiz->attempts===0);
    $assert('C2 objective capstone completes on attempt, not an unapproved pass grade',
        (int)$finalquiz->completionminattempts===1 && $finalcm->completiongradeitemnumber===null && (int)$finalcm->completionpassgrade===0);

    $question=static function(string $name) use ($DB,$build): stdClass {
        return $DB->get_record_sql(
            "SELECT q.* FROM {question} q JOIN {question_versions} qv ON qv.questionid=q.id
             JOIN {question_bank_entries} qbe ON qbe.id=qv.questionbankentryid
             WHERE qbe.questioncategoryid=:categoryid AND qv.version=1 AND q.name=:questionname",
            ['categoryid'=>(int)$build['categoryid'],'questionname'=>$name],MUST_EXIST);
    };
    foreach([
        ['Q01','udo_c2_achievement_garden.mp3','UDO_C2_ACHIEVEMENT_LISTENING_ONE'],
        ['Q04','udo_c2_achievement_tax.mp3','UDO_C2_ACHIEVEMENT_LISTENING_TWO'],
    ] as [$number,$filename,$marker]) {
        $q=$question('UDO-ENG-C2-Q-ACHIEVEMENT_'.$number);
        $file=$fs->get_file(context_module::instance((int)$finalcm->id)->id,'question','questiontext',(int)$q->id,'/',$filename);
        $assert('final '.$number.' contains Listening audio',
            (bool)$file && str_contains((string)$q->questiontext,$marker));
    }
    $languagequestion=$question('UDO-ENG-C2-Q-ACHIEVEMENT_Q09');
    $assert('final Language section is embedded in question 9',
        str_contains((string)$languagequestion->questiontext,'UDO_C2_ACHIEVEMENT_LANGUAGE'));
    $q06=$question('UDO-ENG-C2-Q-ACHIEVEMENT_Q06');
    $assert('final Reading passage is embedded in question 6',
        str_contains((string)$q06->questiontext,'UDO_C2_ACHIEVEMENT_READING'));

    $types=$DB->get_records_sql(
        "SELECT q.qtype, COUNT(1) AS total FROM {question} q
         JOIN {question_versions} qv ON qv.questionid=q.id
         JOIN {question_bank_entries} qbe ON qbe.id=qv.questionbankentryid
         WHERE qbe.questioncategoryid=:categoryid AND qv.version=1 GROUP BY q.qtype",
        ['categoryid'=>(int)$build['categoryid']]);
    $typed=[];foreach($types as $type)$typed[$type->qtype]=(int)$type->total;
    $assert('C2 final has short-answer items',!empty($typed['shortanswer']));
    $assert('C2 final has true/false items',!empty($typed['truefalse']));
    $assert('C2 final has multiple-choice items',!empty($typed['multichoice']));

    $core=array_merge(array_values($unitquizcmids),array_values($unitwritingcmids));
    $assert('final quiz waits for all six unit quizzes and all six Writing submissions',
        $hasrequirements((int)$finalcm->id,$core));

    $finalwritingcm=$getcm('UDO-ENG-C2-FINAL-WRITING');
    $finalwriting=$DB->get_record('assign',['id'=>$finalwritingcm->instance],'*',MUST_EXIST);
    $assert('final Writing accepts online text only',
        $pluginvalue((int)$finalwriting->id,'onlinetext')==='1'
        && $pluginvalue((int)$finalwriting->id,'file')==='0'
        && (int)$finalwriting->nosubmissions===0);
    $assert('final Writing has active C2 rubric and grading completion',
        $rubricready((int)$finalwritingcm->id) && $finalwritingcm->completiongradeitemnumber!==null);
    $assert('final Writing waits for all unit evidence and objective quiz',
        $hasrequirements((int)$finalwritingcm->id,array_merge($core,[(int)$finalcm->id])));

    $finalspeakingcm=$getcm('UDO-ENG-C2-FINAL-SPEAKING');
    $finalspeaking=$DB->get_record('assign',['id'=>$finalspeakingcm->instance],'*',MUST_EXIST);
    $assert('final Speaking is teacher observed without text or file uploads',
        (int)$finalspeaking->nosubmissions===1
        && $pluginvalue((int)$finalspeaking->id,'onlinetext')==='0'
        && $pluginvalue((int)$finalspeaking->id,'file')==='0');
    $assert('final Speaking has active C2 rubric and grading completion',
        $rubricready((int)$finalspeakingcm->id) && $finalspeakingcm->completiongradeitemnumber!==null);
    $assert('final Speaking waits for final Writing grading',
        $hasrequirements((int)$finalspeakingcm->id,array_merge($core,[(int)$finalcm->id,(int)$finalwritingcm->id])));

    $allcoursecmids=array_merge($allcoursecmids,[(int)$finalcm->id,(int)$finalwritingcm->id,(int)$finalspeakingcm->id]);
    foreach($allcoursecmids as $cmid) {
        $assert('C2 activity has course completion criterion '.$cmid,
            (bool)completion_criteria_activity::fetch(['course'=>$course->id,'moduleinstance'=>$cmid]));
    }
    return ['passed'=>count(array_filter($checks)),'total'=>count($checks),'questiontypes'=>$typed,'checks'=>$checks];
}
function udo_english_c2_build_course(): void {
    global $CFG,$DB,$USER;
    require_once($CFG->dirroot.'/course/lib.php');
    require_once($CFG->dirroot.'/course/modlib.php');
    require_once($CFG->dirroot.'/lib/gradelib.php');
    require_once($CFG->dirroot.'/mod/quiz/lib.php');
    require_once($CFG->dirroot.'/mod/quiz/locallib.php');

    if (!function_exists('udo_english_a1_build_one_quiz')
        || !function_exists('udo_english_a1_ensure_open_assignment')
        || !function_exists('udo_english_a1_ensure_final_skill_assignment')) {
        throw new coding_exception('Shared Moodle assessment helpers are not available for C2.');
    }

    $language=$DB->get_record('course_categories',['idnumber'=>'UDO-ENG'],'id',MUST_EXIST);
    $categoryid=udo_english_ensure_category(
        'Nivel C2',(int)$language->id,'UDO-ENG-C2',
        'Curso piloto C2: unidades 25–30 sobre ciudades, mercados, medios, cultura, ciencia, legislación y políticas públicas. Pendiente de aprobación y calibración académica.'
    );
    $course=$DB->get_record('course',['idnumber'=>'UDO-ENG-C2'],'*',IGNORE_MISSING);
    $created=false;
    if(!$course) {
        $course=create_course((object)[
            'category'=>$categoryid,'fullname'=>'Inglés C2 — Comunicación independiente (piloto)',
            'shortname'=>'UDO-ENG-C2','idnumber'=>'UDO-ENG-C2',
            'summary'=>'<p>Curso piloto C2 con seis unidades completas, audios de práctica, seis cuestionarios, seis tareas Writing con rúbricas C2, seis páginas Speaking y una prueba de logro de cuatro destrezas.</p><p>Writing se revisa mediante rúbrica docente y Speaking se observa en directo. Las rúbricas son provisionales; el curso no emite certificados ni acredita oficialmente nivel MCER, IELTS o TOEFL.</p>',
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

    $pages=udo_english_c2_unit_pages();$pagescreated=0;
    $previous=$USER;$USER=get_admin();
    try {
        foreach($pages as $number=>$page) {
            $section=$DB->get_record('course_sections',['course'=>$course->id,'section'=>$number],'*',MUST_EXIST);
            if(trim((string)$section->name)==='' || ($number===0 && $section->name==='General')) {
                $section->name=$page['section'];$section->summary='<p>'.s($page['intro']).'</p>';
                $section->summaryformat=FORMAT_HTML;$section->timemodified=time();$DB->update_record('course_sections',$section);
            }
            if(udo_english_c2_ensure_page($course,(int)$number,$page))$pagescreated++;
        }
    } finally{$USER=$previous;}

    $audio=udo_english_c2_attach_unit_audio($course);
    $writingtasks=udo_english_c2_writing_tasks();$speakingtasks=udo_english_c2_speaking_pages();
    $writingcmids=[];$assignmentscreated=0;$rubricscreated=0;$speakingcreated=0;
    foreach($writingtasks as $unit=>$task) {
        $writingcmids[$unit]=udo_english_a1_ensure_open_assignment(
            $course,$unit,$unit,$task,'writing',$assignmentscreated,$rubricscreated,'C2'
        );
        if(udo_english_c2_ensure_speaking_practice($course,$unit,$speakingtasks[$unit]))$speakingcreated++;
    }

    $sets=udo_english_c2_question_sets();$quizcmids=[];
    $previous=$USER;$USER=get_admin();
    try {
        foreach($sets as $unit=>$questions) {
            $quiz=udo_english_a1_build_one_quiz(
                $course,$unit,'UDO-ENG-C2-Q-U'.sprintf('%02d',$unit),
                'Evaluación autocorregible — C2 Unidad '.(24+$unit),
                '<p>Responde las 12 preguntas después de estudiar la lección. Tienes intentos ilimitados para practicar. La referencia formativa para completar la unidad es 70%. Revisa las explicaciones y entrega el Writing para recibir comentarios docentes.</p>',
                $questions,70
            );
            if((int)$quiz['questions']!==12)throw new coding_exception('C2 unit '.(24+$unit).' quiz must have 12 questions.');
            $quizcmids[$unit]=(int)$quiz['cmid'];
            mtrace('udo: C2 unit '.(24+$unit).' assessment ready; questions=12; pass=70% formative.');
        }
        foreach($sets as $unit=>$questions) {
            if($unit>1) {
                $pagecm=$DB->get_record('course_modules',['course'=>$course->id,'idnumber'=>'UDO-ENG-C2-U'.sprintf('%02d',$unit)],'id',MUST_EXIST);
                udo_english_a1_apply_completion_restriction((int)$pagecm->id,[$quizcmids[$unit-1],$writingcmids[$unit-1]]);
                udo_english_a1_apply_completion_restriction($quizcmids[$unit],[$quizcmids[$unit-1],$writingcmids[$unit-1]]);
            }
            udo_english_a1_apply_completion_restriction($writingcmids[$unit],[$quizcmids[$unit]]);
        }

        $finalquestions=udo_english_c2_final_questions();
        $final=udo_english_a1_build_one_quiz(
            $course,7,'UDO-ENG-C2-Q-ACHIEVEMENT','Prueba de logro C2 — Listening, Reading y Language',
            '<p>Prueba de logro C2 basada en EX-C2-1. Tiempo total de referencia: 45 minutos: Listening (10 min), Reading (10 min) y uso del idioma (8 min) en este cuestionario; Writing (12 min) y Speaking docente (5 min) en las actividades siguientes. Los dos audios aparecen en las preguntas 1 y 4; el texto de lectura y sus párrafos aparecen en la pregunta 6.</p><p>El cuestionario permite intentos de práctica y registra su realización. No constituye por sí solo una decisión oficial de nivel ni una certificación.</p>',
            $finalquestions,null,0
        );
        if((int)$final['questions']!==15)throw new coding_exception('C2 achievement quiz must have 15 questions.');
        $quizrecord=$DB->get_record('quiz',['id'=>$final['quizid']],'*',MUST_EXIST);
        $quizrecord->timelimit=28*60;$quizrecord->attempts=0;$quizrecord->questionsperpage=0;$quizrecord->timemodified=time();
        $DB->update_record('quiz',$quizrecord);

        foreach([
            ['UDO-ENG-C2-Q-ACHIEVEMENT_Q01','udo_c2_achievement_garden.mp3','<!-- UDO_C2_ACHIEVEMENT_LISTENING_ONE -->','Listening — Planning a community garden proposal'],
            ['UDO-ENG-C2-Q-ACHIEVEMENT_Q04','udo_c2_achievement_tax.mp3','<!-- UDO_C2_ACHIEVEMENT_LISTENING_TWO -->','Listening — Why people pay their taxes'],
        ] as [$name,$filename,$marker,$heading]) {
            $question=$DB->get_record_sql(
                "SELECT q.* FROM {question} q JOIN {question_versions} qv ON qv.questionid=q.id
                 JOIN {question_bank_entries} qbe ON qbe.id=qv.questionbankentryid
                 WHERE qbe.questioncategoryid=:categoryid AND qv.version=1 AND q.name=:questionname",
                ['categoryid'=>$final['categoryid'],'questionname'=>$name],MUST_EXIST);
            udo_english_c2_attach_question_audio((int)$final['cmid'],(int)$question->id,$filename,$marker,$heading);
        }
        $readingquestion=$DB->get_record_sql(
            "SELECT q.* FROM {question} q JOIN {question_versions} qv ON qv.questionid=q.id
             JOIN {question_bank_entries} qbe ON qbe.id=qv.questionbankentryid
             WHERE qbe.questioncategoryid=:categoryid AND qv.version=1 AND q.name=:questionname",
            ['categoryid'=>$final['categoryid'],'questionname'=>'UDO-ENG-C2-Q-ACHIEVEMENT_Q06'],MUST_EXIST);
        udo_english_c2_attach_final_reading((int)$readingquestion->id);
        $languagequestion=$DB->get_record_sql(
            "SELECT q.* FROM {question} q JOIN {question_versions} qv ON qv.questionid=q.id
             JOIN {question_bank_entries} qbe ON qbe.id=qv.questionbankentryid
             WHERE qbe.questioncategoryid=:categoryid AND qv.version=1 AND q.name=:questionname",
            ['categoryid'=>$final['categoryid'],'questionname'=>'UDO-ENG-C2-Q-ACHIEVEMENT_Q09'],MUST_EXIST);
        udo_english_c2_attach_final_language_heading((int)$languagequestion->id);

        $core=array_merge(array_values($quizcmids),array_values($writingcmids));
        udo_english_a1_apply_completion_restriction((int)$final['cmid'],$core);

        $finalwriting=udo_english_a1_ensure_final_skill_assignment(
            $course,7,'writing','UDO-ENG-C2-FINAL-WRITING','Writing — Prueba de logro C2',
            '<h2>Writing — C2 achievement task (12 min)</h2><p>Escribe un ensayo de al menos 200 palabras: “Some people believe that public libraries are no longer necessary because information is available online. To what extent do you agree or disagree?” Usa registro formal, al menos dos expresiones de hedging, una topic sentence nominalizada y una oración hendida o una inversión. Desarrolla razones, ejemplos y una conclusión.</p><p>Entrega el texto en el editor de Moodle. El docente revisará la respuesta con la rúbrica C2 piloto y dejará comentarios. No adjuntes archivos.</p>',
            'C2'
        );
        udo_english_a1_apply_completion_restriction((int)$finalwriting['cmid'],array_merge($core,[(int)$final['cmid']]));
        $finalspeaking=udo_english_a1_ensure_final_skill_assignment(
            $course,7,'speaking','UDO-ENG-C2-FINAL-SPEAKING','Speaking — Prueba oral C2 (observación docente)',
            '<h2>Speaking — C2 live oral assessment (5 min)</h2><p>En una sesión en directo con un docente, describe un servicio público importante de tu ciudad (por ejemplo, una biblioteca, un hospital o el transporte público). Explica cómo lo utiliza la gente, qué problemas tiene y por qué importa a la comunidad. Después responde: ¿deberían los gobiernos gastar más en servicios públicos aunque suban los impuestos?</p><p>El docente observará fluidez, desarrollo, interacción, inteligibilidad, vocabulario académico, hedging, nominalización y control de estructuras C2, y registrará la rúbrica C2 y comentarios en Moodle. No se solicitan ni se aceptan archivos de voz.</p><p>La rúbrica es piloto y no constituye una certificación oficial.</p>',
            'C2'
        );
        udo_english_a1_apply_completion_restriction((int)$finalspeaking['cmid'],
            array_merge($core,[(int)$final['cmid'],(int)$finalwriting['cmid']]));

        $allcriteria=array_merge(array_values($quizcmids),array_values($writingcmids),[
            (int)$final['cmid'],(int)$finalwriting['cmid'],(int)$finalspeaking['cmid']
        ]);
        $criteriaadded=udo_english_a1_add_final_completion_criteria($course,$allcriteria);
        $verification=udo_english_c2_verify_integrity($course,['categoryid'=>(int)$final['categoryid']]);
        mtrace('udo: C2 integrity checks passed='.$verification['passed'].'/'.$verification['total']
            .'; qtypes='.json_encode($verification['questiontypes']));
    } finally {$USER=$previous;}

    rebuild_course_cache($course->id,true);
    mtrace('udo: C2 pilot course '.($created?'created':'ensured')
        .'; courseid='.$course->id
        .'; lesson pages created='.$pagescreated
        .'; unit audio files created='.$audio['created']
        .'; audio pages updated='.$audio['updated']
        .'; audio skipped='.$audio['skipped']
        .'; Writing assignments created='.$assignmentscreated
        .'; C2 rubrics created='.$rubricscreated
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
