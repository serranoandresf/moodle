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
<h3>Evaluación</h3><p>El documento curricular define EX-C2-1 en 45 minutos: Listening (8), Reading (10), Language/data (8), Writing (14) y Speaking (5). En esta instalación, el cuestionario objetivo disponible es solo una práctica provisional: su banco de 15 preguntas no coincide aún con el GIFT fuente, que contiene Q05–Q15. Q01–Q04 requieren los audios AU01/AU02; el paquete no los incluye como archivos de audio y deben grabarse, aprobarse e importarse. Los audios que hoy se adjuntan en Moodle son diálogos sintéticos sobre un tren y un panel de revisión; no reproducen AU01 (planificación de una presentación sobre lenguaje claro en documentos legales) ni AU02 (clase sobre el efecto placebo). El reproductor permite repetición y no existe aprobación editorial. Hasta completar banco, audios y aceptación académica, esta práctica no es un examen estandarizado y no acredita Listening ni una decisión formal de nivel. La tarea final de Writing conserva la fuente sobre resiliencia de los jóvenes. Speaking final se ofrece en formato asincrónico como una grabación de aproximadamente cinco minutos: decisión sobre cómo asignar un presupuesto limitado a servicios públicos, considerando costes de oportunidad, efectos en distintos grupos y evidencia que puede hacerte revisar la recomendación. El docente escucha el audio y lo califica mediante rúbrica; la carga no aprueba por sí sola. Esta propuesta adapta el estímulo a la modalidad asincrónica y su equivalencia con la tarea fuente debe ratificarse académicamente antes de decisiones formales. EX-C2-2 es un simulacro separado. El curso puede emitir un certificado institucional de finalización solo tras todos los requisitos y la aprobación académica final; no es una certificación oficial MCER/CEFR, IELTS ni TOEFL.</p>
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
            ["Choose the correct intensifier: The performance was absolutely ___.",["superb","very superb","fairly superb","quite superb"],0,"Superb is non-gradable; absolutely is the appropriate intensifier."],
            ["Which adjective has a negative connotation?",["thrifty","frugal","stingy","economical"],2,"Stingy suggests unwillingness to spend and is usually negative."],
            ["The ending was deeply ___. It moved the audience to tears.",["poignant","skinny","arrogant","bizarre"],0,"Poignant means emotionally moving, often with sadness."],
            ["A person who is confident without appearing arrogant is best described as:",["self-assured","stingy","sentimental","eccentric"],0,"Self-assured carries a positive sense of confidence."],
            ["Which collocation is most natural?",["evoke a memory","make an emotion","do a judgement","challenge a taste"],0,"Evoke a memory is an established collocation."],
            ["What did the reviewer think of the final sculpture?",["It was technically poor.","It was extraordinary.","It was too sentimental.","It was badly arranged."],1,"The reviewer describes the final sculpture as absolutely extraordinary."],
            ["Why did the reviewer call the portrait poignant?",["It was expensive.","It conveyed a whole life without sentimentality.","It was unusually large.","It copied an older artist."],1,"The portrait conveyed a life without looking sentimental."],
            ["The speaker considered the artist arrogant.",[],0,"The dialogue says the artist was self-assured but never arrogant.","truefalse"],
            ["The speaker found the exhibition conventional.",[],0,"The speaker expected it to be conventional but found it unconventional.","truefalse"],
            ["Which word means 'intact and apparently unused'?",["pristine","eccentric","slim","sentimental"],0,"Pristine means in its original condition and not damaged or used."],
            ["Choose the correct sentence.",["The painting is absolutely unique.","The painting is very unique.","The painting is fairly unique.","The painting is quite unique."],0,"Unique is conventionally treated as non-gradable in formal usage."],
            ["Which word best describes a design that deliberately rejects convention but is not strange?",["unconventional","bizarre","arrogant","stingy"],0,"Unconventional means not following traditional patterns."]
        ],
        2 => [
            ["Which expression means 'a small visible part of a much larger problem'?",["the tip of the iceberg","back to square one","a double-edged sword","under the weather"],0,"The tip of the iceberg describes a small visible part of a bigger issue."],
            ["Which expression refers to both benefits and risks?",["a double-edged sword","odds and ends","trial and error","wear and tear"],0,"A double-edged sword has both positive and negative consequences."],
            ["Which binomial means 'small miscellaneous items'?",["give and take","odds and ends","wear and tear","trial and error"],1,"Odds and ends means small, assorted things."],
            ["Which phrase means 'a process of experimenting until something works'?",["under the weather","back to square one","trial and error","the tip of the iceberg"],2,"Trial and error is a process of repeated testing."],
            ["What did the speakers say about digital contact?",["It always replaces face-to-face contact.","It is a double-edged sword.","It has no effect on wellbeing.","It is useful only for children."],1,"The speakers note both connection and the risk of comparison."],
            ["What was the main finding of the survey?",["Most students trusted a story shared by friends.","Most students checked every source.","No one used social media.","All students rejected online support."],0,"The speaker says most students tend to trust shared stories."],
            ["What proportion rarely look for the original source?",["More than 20 per cent","More than 40 per cent","More than 70 per cent","More than 90 per cent"],2,"More than seventy per cent rarely check the source."],
            ["The survey included students from every year at the university.",[],0,"It surveyed first-year students only.","truefalse"],
            ["Which expression is more formal than 'under the weather'?",["feeling a little rough","experiencing mild symptoms","a bit off-colour","not feeling great"],1,"Experiencing mild symptoms is more formal and precise."],
            ["The programme needs some give and ______ between students and staff.",["take"],0,"The fixed binomial is give and take.","shortanswer"],
            ["Which statement best captures the meaning of 'back to square one'?",["The plan has succeeded.","The group must start again.","The group has reached its target.","The plan is almost complete."],1,"Back to square one means returning to the starting point."],
            ["Choose the natural expression.",["The building shows signs of wear and tear.","The building shows signs of tear and wear.","The building shows signs of wears and tears.","The building shows signs of wearing and tearing."],0,"Wear and tear is the fixed binomial."]
        ],
        3 => [
            ["A speaker says 'Brilliant timing' as the train leaves without him. This is:",["sincere praise","sarcasm","euphemism","understatement"],1,"The positive phrase contrasts with the negative event."],
            ["'It was a bit inconvenient' after a flood is:",["hyperbole","euphemism","understatement","anaphora"],2,"The description deliberately minimises a serious event."],
            ["'I've told you a million times' is an example of:",["hyperbole","litotes","euphemism","dramatic irony"],0,"A million times is deliberate exaggeration."],
            ["Which expression is a euphemism for dying?",["pass away","hit the roof","break the ice","make a scene"],0,"Pass away is a softened expression for death."],
            ["Why did the grandfather describe the journey as slightly eventful?",["He had forgotten the journey.","He disliked dramatizing difficult experiences.","The journey was genuinely easy.","He wanted to sell the photograph."],1,"He avoided dramatizing events and used understatement."],
            ["What does the grandson infer about the humour?",["It may have been a way of coping.","It was intended to insult people.","It proved the story was false.","It showed he disliked his family."],0,"The grandson suggests humour helped him cope."],
            ["The grandfather used 'gone to a better place' as a euphemism.",[],1,"The dialogue explicitly identifies this as a euphemism.","truefalse"],
            ["Which perspective allows the narrator to know several characters' private thoughts?",["first-person limited","omniscient","unreliable first-person","objective dialogue only"],1,"An omniscient narrator can access multiple characters' thoughts."],
            ["Which phrase best signals dramatic irony?",["The audience knows the letter is forged, but the character does not.","The narrator exaggerates the weather.","A character uses a polite euphemism.","The author repeats an opening phrase."],0,"Dramatic irony occurs when the audience knows something the character does not."],
            ["Which sentence uses hyperbole?",["It was slightly inconvenient.","The journey took a little longer.","I have waited a thousand years.","He passed away peacefully."],2,"A thousand years is an intentional exaggeration."],
            ["Which phrase is an example of understatement?",["The entire town was destroyed; it was a little setback.","That was the best day of my life.","The house was utterly enormous.","I have told you a million times."],0,"A little setback minimises an extreme event."],
            ["A narrator whose account cannot fully be trusted is described as:",["omniscient","unreliable","impartial","omnilingual"],1,"An unreliable narrator provides a questionable account."]
        ],
        4 => [
            ["'Not what we say, but what we do' is an example of:",["anaphora","antithesis","tricolon","litotes"],1,"Antithesis balances contrasting ideas."],
            ["'We need courage, clarity and commitment' is a:",["tricolon","euphemism","hyperbole","fronting"],0,"A tricolon is a series of three parallel items."],
            ["Repeating the same opening words in successive clauses is:",["anaphora","antithesis","understatement","nominalisation"],0,"Anaphora repeats opening words or phrases."],
            ["Which is an example of parallelism?",["to learn, to question and to create","learning, to question and creation","to learn, questioning and to create","learn, to question and creating"],0,"All three elements use the same grammatical structure."],
            ["What question does the speaker use to challenge the audience?",["Is a university successful simply because its buildings are modern?","How many buildings are there?","When was the library built?","Who owns the campus?"],0,"The question invites the audience to reconsider the meaning of success."],
            ["What does the speaker say makes learning meaningful?",["Modern buildings","Only high examination scores","Students being challenged, supported and heard","More advertising"],2,"The speaker identifies challenge, support and being heard."],
            ["A tricolon always contains exactly three words.",[],0,"A tricolon contains three elements, which may be phrases or clauses.","truefalse"],
            ["The speaker argues that ornament alone guarantees a persuasive speech.",[],0,"The reading says rhetoric cannot replace sound reasoning.","truefalse"],
            ["Which sentence uses inversion for emphasis?",["Only then did we understand the consequences.","Only then we understood the consequences.","Only then we did understand the consequences.","Only then understood we the consequences."],0,"Only then at the start triggers subject-auxiliary inversion."],
            ["Which rhetorical device asks a question to make the audience think, not to obtain an answer?",["rhetorical question","euphemism","binomial","paraphrase"],0,"A rhetorical question invites reflection."],
            ["Complete the parallel structure: We came to listen, to learn and to ______.",["lead"],0,"The three infinitive phrases should remain parallel.","shortanswer"],
            ["Which combination is most likely to sound artificial in a short speech?",["one clear tricolon","one rhetorical question","repeating several devices in every sentence","a balanced antithesis"],2,"Overusing rhetorical devices can sound forced."]
        ],
        5 => [
            ["Which is the best paraphrase of 'Public trust declined steadily'?",["There was a steady decline in public trust.","Public trust rose steadily.","Public trust disappeared overnight.","Public opinion was never measured."],0,"A noun phrase paraphrases the verb phrase without changing meaning."],
            ["Which paraphrase changes the degree of certainty?",["Some residents may benefit.","A proportion of residents could gain.","All residents will benefit.","Certain residents might gain."],2,"All and will make the claim stronger than some and may."],
            ["Which pair preserves the meaning of 'Although costs rose, demand remained high'?",["Demand remained high despite the rise in costs.","Demand fell because costs rose.","Costs remained low while demand rose.","Demand rose only after costs fell."],0,"Despite the rise in costs preserves concession."],
            ["What is the central point of the overtourism discussion?",["Tourism should stop completely.","Tourism should be managed so benefits and costs are shared more fairly.","Only international visitors cause problems.","Local businesses never benefit."],1,"The discussion focuses on management and fair distribution of benefits."],
            ["Which statement about coastal tourism is supported?",["Hotels can put pressure on water supplies and habitats.","All tourist areas have the same outcome.","Tourism has no economic benefits.","Every municipality has banned hotels."],0,"The reading states pressure on water and fragile habitats."],
            ["Which paraphrase preserves 'the benefits are not distributed evenly'?",["The gains are shared unequally.","Every resident receives the same benefit.","The benefits have disappeared.","No one benefits."],0,"Shared unequally preserves the original meaning."],
            ["The word 'some' can safely be replaced with 'most' in a paraphrase.",[],0,"Changing some to most changes the scope.","truefalse"],
            ["Which source-synthesis statement is best?",["Both sources say tourism is always harmful.","One source highlights employment, while the other stresses environmental pressure.","Neither source discusses tourism.","Both sources give identical statistics."],1,"It accurately represents two different emphases."],
            ["Which collocation is correct?",["heavy traffic","strong traffic","powerful traffic","weighty traffic"],0,"Heavy traffic is the standard collocation."],
            ["Tourist numbers ___ sharply over the last decade.",["have increased","increase yesterday","has increasing","were increase"],0,"Present perfect describes change over a period continuing to now."],
            ["Choose the most precise paraphrase of 'a significant proportion of visitors' .",["a substantial share of tourists","all visitors","a tiny number of people","the same number of residents"],0,"A substantial share preserves the approximate quantity."],
            ["Which word means 'to become level after changing'?",["level off","plummet","soar","displace"],0,"Level off means become stable after a rise or fall."]
        ],
        6 => [
            ["Identify the head noun: 'the recently published multi-country longitudinal study on urban air quality'.",["study"],0,"Study is the head noun.","shortanswer"],
            ["___ reviewed the evidence, the panel revised its recommendation.",["Having"],0,"A perfect participle clause shows prior action.","shortanswer"],
            ["What does 'subject to judicial review' mean?",["Automatically approved by parliament","Liable to be reviewed by a court","Excluded from all legal process","Protected from public scrutiny"],1,"Subject to means liable or open to the stated process."],
            ["Which is the most accurate interpretation of a confidence interval?",["A range expressing statistical uncertainty around an estimate.","A guaranteed range in which every future result will fall.","A measure of public confidence in the research team.","A list of the researchers' opinions."],0,"A confidence interval expresses uncertainty around an estimated parameter."],
            ["What limitation does the research lecture identify?",["The results were never collected.","Monitoring equipment varied between cities.","The study included only one city.","No comparison was possible."],1,"The lecturer notes wider confidence intervals in cities with limited monitoring equipment."],
            ["What must be done before causal claims can be made?",["Further research","Remove the control group","Ignore the confidence interval","Publish the same data again"],0,"The abstract says further research is required before causal claims."],
            ["The regulatory decision says every transaction was unlawful.",[],0,"The reading explicitly says it does not establish that every transaction was unlawful.","truefalse"],
            ["A statement inserted to rename or clarify a noun is called:",["apposition","anaphora","hyperbole","euphemism"],0,"Apposition provides an explanatory noun phrase."],
            ["Which noun phrase is most clearly structured?",["the report's carefully qualified conclusion","carefully conclusion report qualified","the conclusion of carefully report","report concluded carefully"],0,"The phrase has a clear head noun and modifiers."],
            ["Which clause correctly uses a past participle phrase?",["Data collected over five years indicate a trend.","Data collecting over five years indicate a trend.","Data was collecting over five years indicate a trend.","Data collect over five years indicate a trend."],0,"Collected over five years modifies data."],
            ["The decision is subject to judicial review.",[],1,"The reading states this.","truefalse"],
            ["Which strategy is most effective for dense specialist texts?",["Read every word at the same speed.","Identify the head noun and separate claim, evidence and limitation.","Ignore definitions and qualifiers.","Assume every passive clause hides the same agent."],1,"Parsing the structure helps identify the main claim and its qualifications."]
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
        udo_english_a1_ensure_lesson_view_completion($course, $cm);
        if ($page['idnumber'] === 'UDO-ENG-C2-GUIDE') {
            $existingpage = $DB->get_record('page', ['id' => $cm->instance], '*', IGNORE_MISSING);
            if ($existingpage && udo_english_a1_open_course_has_historical_evidence($course)) {
                mtrace('udo: HOLD REVIEW — historical C2 guide page content preserved; copy migration requires a versioned page; page=' . $page['idnumber'] . '.');
            } else if ($existingpage) {
                $newguidecopy = 'El documento curricular define EX-C2-1 en 45 minutos: Listening (8), Reading (10), Language/data (8), Writing (14) y Speaking (5). En esta instalación, el cuestionario objetivo disponible es solo una práctica provisional: su banco de 15 preguntas no coincide aún con el GIFT fuente, que contiene Q05–Q15. Q01–Q04 requieren los audios AU01/AU02; el paquete no los incluye como archivos de audio y deben grabarse, aprobarse e importarse. Los audios que hoy se adjuntan en Moodle son diálogos sintéticos sobre un tren y un panel de revisión; no reproducen AU01 (planificación de una presentación sobre lenguaje claro en documentos legales) ni AU02 (clase sobre el efecto placebo). El reproductor permite repetición y no existe aprobación editorial. Hasta completar banco, audios y aceptación académica, esta práctica no es un examen estandarizado y no acredita Listening ni una decisión formal de nivel. La tarea final de Writing conserva la fuente sobre resiliencia de los jóvenes. Speaking final se ofrece en formato asincrónico como una grabación de aproximadamente cinco minutos: decisión sobre cómo asignar un presupuesto limitado a servicios públicos, considerando costes de oportunidad, efectos en distintos grupos y evidencia que puede hacerte revisar la recomendación. El docente escucha el audio y lo califica mediante rúbrica; la carga no aprueba por sí sola. Esta propuesta adapta el estímulo a la modalidad asincrónica y su equivalencia con la tarea fuente debe ratificarse académicamente antes de decisiones formales. EX-C2-2 es un simulacro separado. El curso puede emitir una constancia institucional de finalización solo tras todos los requisitos y la aprobación académica final; no es una certificación oficial MCER/CEFR, IELTS ni TOEFL.';
                $updatedcontent = preg_replace(
                    '/<p>(?:El nivel incluye seis cuestionarios de unidad, tareas Writing con rúbricas C2 y prácticas Speaking|El documento curricular define EX-C2-1 en 45 minutos)\\..*?<\\/p>/s',
                    '<p>' . $newguidecopy . '</p>',
                    (string)$existingpage->content,
                    -1,
                    $paragraphsreplaced
                );
                if ($paragraphsreplaced > 1) {
                    throw new coding_exception('Unexpected duplicate legacy C2 guide assessment paragraphs.');
                }
                if ($updatedcontent !== (string)$existingpage->content) {
                    $existingpage->content = $updatedcontent;
                    $existingpage->contentformat = FORMAT_HTML;
                    $existingpage->revision = (int)$existingpage->revision + 1;
                    $existingpage->timemodified = time();
                    $DB->update_record('page', $existingpage);
                    rebuild_course_cache($course->id, true);
                }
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
        $marker = '<!-- UDO_C2_AUDIO_U' . sprintf('%02d', $unit) . ' -->';
        if (udo_english_a1_page_has_historical_evidence($course, $cm)) {
            $storedhistoricalfile = $fs->get_file($context->id, 'mod_page', 'content', 0, '/', $item['filename']);
            $expectedfilename = s($item['filename']);
            if (!str_contains((string)$page->content, $marker)
                    || !str_contains((string)$page->content, '<source src="@@PLUGINFILE@@/' . $expectedfilename . '"')
                    || !str_contains((string)$page->content, '<a href="@@PLUGINFILE@@/' . $expectedfilename . '">')
                    || !$storedhistoricalfile
                    || $storedhistoricalfile->is_directory()) {
                mtrace('udo: HOLD REVIEW — historical C2 lesson page preserved; missing audio/content requires a versioned page migration; unit=' . $unit . '.');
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
                . '<section class="udo-c2-listening-practice">'
                . '<h3>Listening practice — Unit ' . (30 + $unit) . '</h3>'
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
        1 => ['idnumber'=>'UDO-ENG-C2-U01-WRITING','name'=>'Writing — Unit 31: Critical review of an artwork','prompt'=>'<p><strong>Task:</strong> Write a critical review of 250–300 words of an artwork, performance or exhibition. Make a nuanced judgement, distinguish technical skill from emotional impact, and use precise near-synonyms, natural collocations and an appropriate register. Avoid vague intensifiers.</p>'],
        2 => ['idnumber'=>'UDO-ENG-C2-U02-WRITING','name'=>'Writing — Unit 32: Idioms and public health','prompt'=>'<p><strong>Task:</strong> Write an article of 250–300 words on how social isolation affects wellbeing. Use at least four idioms or fixed expressions naturally, explain the limits of online contact and maintain an appropriate semi-formal register. Avoid overloading the text with idioms.</p>'],
        3 => ['idnumber'=>'UDO-ENG-C2-U03-WRITING','name'=>'Writing — Unit 33: Narrative and irony','prompt'=>'<p><strong>Task:</strong> Write a short narrative of 250–300 words about a misunderstanding or unexpected event. Use one clear example of irony, one understated description and a consistent narrative perspective. Ensure the reader can infer the intended meaning.</p>'],
        4 => ['idnumber'=>'UDO-ENG-C2-U04-WRITING','name'=>'Writing — Unit 34: Persuasive speech','prompt'=>'<p><strong>Task:</strong> Write a speech of 250–300 words persuading a university audience to improve access to education. Use one tricolon, one anaphora, one antithesis and one rhetorical question, with restraint and sound evidence.</p>'],
        5 => ['idnumber'=>'UDO-ENG-C2-U05-WRITING','name'=>'Writing — Unit 35: Paraphrase and synthesis','prompt'=>'<p><strong>Task:</strong> Write a synthesis of 250–300 words combining two views on sustainable tourism. Preserve the degree of certainty and scope in each source, identify agreement and disagreement, and paraphrase rather than copy. Do not add causal claims unsupported by the sources.</p>'],
        6 => ['idnumber'=>'UDO-ENG-C2-U06-WRITING','name'=>'Writing — Unit 36: Specialised text analysis','prompt'=>'<p><strong>Task:</strong> Write an analytical summary of 250–300 words of a specialised research, economics or legal text. Identify the main claim, evidence, methodological limitation and implication. Use complex noun phrases and participle clauses without sacrificing clarity.</p>'],
    ];
}
function udo_english_c2_speaking_pages(): array {
    return [
        1 => ['name'=>'Speaking practice — Unit 31: A nuanced artistic judgement','prompt'=>'Describe an artwork or performance and evaluate its strengths and limitations. Distinguish technical excellence from emotional effect. Use precise near-synonyms and explain connotations.'],
        2 => ['name'=>'Speaking practice — Unit 32: Health, mind and society','prompt'=>'Discuss the effects of social isolation and the role of digital contact. Use two fixed expressions or idioms naturally and explain their meaning in context.'],
        3 => ['name'=>'Speaking practice — Unit 33: Narrative and memory','prompt'=>'Tell a short story involving a misunderstanding. Use irony or understatement and explain how narrative perspective changes the audience’s interpretation.'],
        4 => ['name'=>'Speaking practice — Unit 34: Persuasive public speaking','prompt'=>'Deliver a two-minute persuasive speech on access to education. Use a tricolon, parallelism, a rhetorical question and an antithesis, without sounding artificial.'],
        5 => ['name'=>'Speaking practice — Unit 35: Global change and synthesis','prompt'=>'Compare two perspectives on tourism and climate. Paraphrase each position accurately, explain where they agree and identify one important difference.'],
        6 => ['name'=>'Speaking practice — Unit 36: Specialised text mastery','prompt'=>'Summarise a complex research or policy text. Identify the main claim, one piece of evidence, one limitation and an implication. Explain a complex noun phrase in plain language.'],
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
        ["What is implied when the speaker describes his timing as 'the most wonderful' after missing the train?",["Genuine praise","Sarcasm","An apology","A euphemism"],1,"The positive phrase contrasts with the unfortunate situation and is sarcastic."],
        ["The next service will be delayed by ______ minutes.",["forty"],0,"The station manager says the next service will be delayed by forty minutes.","shortanswer"],
        ["What do the reviewers recommend before reaching a decision?",["Publishing the report immediately","A further study and an independent review","Cancelling the project","Increasing the fee"],1,"The final speaker says the panel recommended a further study and independent review."],
        ["The participants were asked to complete a ______ questionnaire.",["confidential"],0,"The speaker says the questionnaire is confidential.","shortanswer"],
        ["According to the reading, the museum's new policy was intended primarily to:",["increase visitor numbers at any cost","make the collection accessible while protecting fragile works","replace curators with digital displays","reduce the number of exhibitions"],1,"The text says the policy balances access with conservation."],
        ["The author believes digital access can replace every in-person museum experience.",[],0,"The text argues that digital access complements but does not fully replace the physical experience.","truefalse"],
        ["The policy was introduced after a period of public ______.",["consultation"],0,"The passage says the policy followed public consultation.","shortanswer"],
        ["Choose the most precise collocation.",["evoke a memory","make an emotion","do a judgement","challenge a feeling"],0,"Evoke a memory is the natural collocation."],
        ["Which expression means a small visible part of a much larger issue?",["the tip of the iceberg","a double-edged sword","back to square one","under the weather"],0,"The tip of the iceberg refers to a small visible part of a larger problem."],
        ["A speaker says 'That was a minor inconvenience' after a building floods. This is:",["hyperbole","understatement","anaphora","antithesis"],1,"The phrase deliberately minimises a serious event."],
        ["Which sentence contains antithesis?",["We need evidence, courage and commitment.","Not what we promise, but what we deliver matters.","The results may be significant.","The report was published yesterday."],1,"Antithesis places contrasting ideas in a balanced structure."],
        ["Which is the best paraphrase of 'Some residents may benefit from the proposal'?",["All residents will benefit from the proposal.","A proportion of residents could gain from the plan.","Residents have already benefited from the proposal.","The proposal will benefit no residents."],1,"A proportion and could gain preserve the limited scope and uncertainty."],
        ["___ reviewed the evidence, the panel issued its recommendation.",["Having","Have","To have","Being"],0,"Having + past participle expresses an action completed before the main clause."],
        ["Which sentence is most appropriate in a formal academic report?",["The results are pretty good.","The findings provide substantial evidence in support of the hypothesis.","The findings are a big deal.","The results totally prove the point."],1,"The wording is precise, formal and avoids overstatement."],
        ["Which is the best overview of the seasonal visitor chart?",["Summer attracted the most visitors, while winter figures were consistently lowest.","The figures were identical in every season.","Winter was the busiest season in both years.","Visitor numbers declined in every season."],0,"An overview identifies the main trend without listing every value."]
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
    if (udo_english_a1_question_source_change_blocked($cmid, $questionid, $marker, 'C2 Listening audio')) {
        return;
    }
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
function udo_english_c2_attach_final_reading(int $cmid, int $questionid): void {
    global $DB;
    $question=$DB->get_record('question',['id'=>$questionid],'*',MUST_EXIST);
    $marker='<!-- UDO_C2_ACHIEVEMENT_READING -->';
    if(!str_contains((string)$question->questiontext,$marker)) {
        if (udo_english_a1_question_source_change_blocked($cmid, $questionid, $marker, 'C2 Reading passage')) {
            return;
        }
        $html=$marker
            . '<section><h3>Reading — Reconsidering access to museum collections</h3>'
            . '<p><strong>Paragraph A.</strong> Museums have traditionally treated conservation and public access as competing aims. Fragile objects require stable conditions, restricted light and careful handling, while visitors understandably expect to see the collections for which institutions are responsible.</p>'
            . '<p><strong>Paragraph B.</strong> Several museums have introduced a combined approach: a limited number of original objects remain on display, while high-resolution digital representations are made available to schools and researchers. The policy was introduced after public consultation, and an independent panel reviews requests to inspect particularly sensitive items.</p>'
            . '<p><strong>Paragraph C.</strong> Critics contend that digital displays can flatten the material and historical qualities of an object. Supporters counter that a carefully produced image may reveal details invisible to the naked eye and can reduce the need to transport delicate objects. Neither approach is sufficient on its own.</p>'
            . '<p><strong>Paragraph D.</strong> The museum therefore regards digital access as complementary rather than substitutive. Its purpose is not to replace the encounter with an original work, but to widen access while protecting items that cannot safely be displayed. The long-term effect will depend on funding, technical maintenance and continuing public trust.</p>'
            . '<p>Read the passage and answer questions 5–7.</p>'
            . '<p><strong>Fictional chart — Visitor numbers by season (thousands)</strong></p>'
            . '<table class="generaltable"><thead><tr><th>Season</th><th>Year 1</th><th>Year 2</th></tr></thead><tbody>'
            . '<tr><th>Spring</th><td>42</td><td>46</td></tr><tr><th>Summer</th><td>68</td><td>72</td></tr>'
            . '<tr><th>Autumn</th><td>51</td><td>54</td></tr><tr><th>Winter</th><td>25</td><td>27</td></tr>'
            . '</tbody></table><p>Use the chart to answer question 15.</p></section><hr>';
        $question->questiontext=$html.(string)$question->questiontext;
        $question->questiontextformat=FORMAT_HTML;
        $DB->update_record('question',$question);
    }
}
function udo_english_c2_attach_final_language_heading(int $cmid, int $questionid): void {
    global $DB;

    $question = $DB->get_record('question', ['id' => $questionid], '*', MUST_EXIST);
    $marker = '<!-- UDO_C2_ACHIEVEMENT_LANGUAGE -->';
    if (!str_contains((string)$question->questiontext, $marker)) {
        if (udo_english_a1_question_source_change_blocked($cmid, $questionid, $marker, 'C2 Language heading')) {
            return;
        }
        $html = $marker
            . '<section class="udo-c2-achievement-language">'
            . '<h3>Language use — Grammar and everyday English</h3>'
            . '<p>Answer questions 8–15.</p></section><hr>';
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
    $guidecm=$getcm('UDO-ENG-C2-GUIDE');
    $guidepage=$DB->get_record('page',['id'=>$guidecm->instance],'*',MUST_EXIST);
    $assert('C2 guide discloses provisional objective bank, missing source audio and final task alignment',
        str_contains((string)$guidepage->content,'práctica provisional')
        && str_contains((string)$guidepage->content,'GIFT fuente')
        && str_contains((string)$guidepage->content,'AU01/AU02')
        && str_contains((string)$guidepage->content,'resiliencia de los jóvenes')
        && str_contains((string)$guidepage->content,'presupuesto limitado')
        && str_contains((string)$guidepage->content,'costes de oportunidad')
        && str_contains((string)$guidepage->content,'equivalencia con la tarea fuente debe ratificarse académicamente')
        && str_contains((string)$guidepage->content,'EX-C2-1 en 45 minutos')
        && str_contains((string)$guidepage->content,'Reading (10)')
        && str_contains((string)$guidepage->content,'Language/data (8)')
        && str_contains((string)$guidepage->content,'Writing (14)')
        && str_contains((string)$guidepage->content,'Speaking (5)')
        && str_contains((string)$guidepage->content,'no acredita Listening')
        && str_contains((string)$guidepage->content,'no es una certificación oficial MCER/CEFR, IELTS ni TOEFL'));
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
        $assert('unit '.$unit.' lesson page exists',str_contains((string)$page->name,'Unidad '.(30+$unit)));
        $pagecontext=context_module::instance((int)$pagecm->id);
        $filename='udo_c2_u'.sprintf('%02d',30+$unit).'_dialogue.mp3';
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
        // The post-build quality gate switches completion from receipt to teacher-awarded grade.
        $writing=$DB->get_record('assign',['id'=>$writingcm->instance],'*',MUST_EXIST);
        $assert('unit '.$unit.' Writing accepts online text only',
            $pluginvalue((int)$writing->id,'onlinetext')==='1'
            && $pluginvalue((int)$writing->id,'file')==='0');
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
    $assert('C2 objective quiz is visibly provisional until source bank and audio alignment',
        str_contains((string)$finalquiz->name,'provisional')
        && str_contains((string)$finalquiz->intro,'NO ES EX-C2-1 ESTANDARIZADA')
        && str_contains((string)$finalquiz->intro,'no acredita Listening')
        && str_contains((string)$finalquiz->intro,'tren y un panel de revisión'));
    $objectiveattemptcount=$DB->count_records('quiz_attempts',['quiz'=>$finalquiz->id]);
    $assert('C2 objective time limit is 26 minutes before any attempt; historical attempts are preserved',
        $objectiveattemptcount>0 || (int)$finalquiz->timelimit===26*60);
    $historicalattempts=$DB->count_records('quiz_attempts',['quiz'=>$finalquiz->id]);
    $assert('C2 completion defaults apply before first use; existing completion policy is preserved',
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
        ['Q01','udo_c2_achievement_train.mp3','UDO_C2_ACHIEVEMENT_LISTENING_ONE'],
        ['Q04','udo_c2_achievement_panel.mp3','UDO_C2_ACHIEVEMENT_LISTENING_TWO'],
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
    $writinghistory = udo_english_a1_cm_has_historical_evidence($finalwritingcm);
    $assert('final Writing accepts online text for new cohorts; historical task mode is preserved',
        $writinghistory || ($pluginvalue((int)$finalwriting->id,'onlinetext')==='1'
            && $pluginvalue((int)$finalwriting->id,'file')==='0'
            && (int)$finalwriting->nosubmissions===0));
    $assert('C2 source Writing task is applied before first evidence; historic task text is preserved',
        $writinghistory || (str_contains((string)$finalwriting->intro,'C2 achievement task')
            && str_contains((string)$finalwriting->intro,'al menos 200 palabras')
            && str_contains((string)$finalwriting->intro,'less resilient than earlier generations')
            && str_contains((string)$finalwriting->intro,'14 min')
            && !str_contains((string)$finalwriting->intro,'public libraries are no longer necessary')));
    $assert('final Writing has an active rubric; historical completion policy is preserved',
        $rubricready((int)$finalwritingcm->id)
        && ($writinghistory || $finalwritingcm->completiongradeitemnumber!==null));
    $assert('final Writing waits for all unit evidence and objective quiz',
        $hasrequirements((int)$finalwritingcm->id,array_merge($core,[(int)$finalcm->id])));

    $finalspeakingcm=$getcm('UDO-ENG-C2-FINAL-SPEAKING');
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
    $assert('C2 asynchronous Speaking task matches the source budget decision and requires teacher review',
        $speakinghistory || (str_contains((string)$finalspeaking->intro,'C2 asynchronous audio assessment')
            && str_contains((string)$finalspeaking->intro,'presupuesto limitado')
            && str_contains((string)$finalspeaking->intro,'costes de oportunidad')
            && str_contains((string)$finalspeaking->intro,'evidencia adicional podría hacerte revisar tu postura')
            && str_contains((string)$finalspeaking->intro,'El docente escuchará el archivo')
            && str_contains((string)$finalspeaking->intro,'No se requiere una sesión en directo')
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
        $assert('C2 activity has a completion criterion or is held with historical evidence '.$cmid,
            (bool)$criterion || $historicalactivity);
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
        'Curso piloto C2: unidades 31–36 sobre arte y creatividad, salud y sociedad, memoria y narrativa, persuasión y oratoria, turismo y cambio global, y textos especializados. Pendiente de aprobación y calibración académica.'
    );
    $course=$DB->get_record('course',['idnumber'=>'UDO-ENG-C2'],'*',IGNORE_MISSING);
    $created=false;
    if(!$course) {
        $course=create_course((object)[
            'category'=>$categoryid,'fullname'=>'Inglés C2 — Comunicación independiente (piloto)',
            'shortname'=>'UDO-ENG-C2','idnumber'=>'UDO-ENG-C2',
            'summary'=>'<p>Curso piloto C2 con seis unidades completas, audios de práctica, seis cuestionarios, seis tareas Writing con rúbricas C2, seis páginas Speaking de práctica y una prueba de logro de cuatro destrezas.</p><p>Writing y Speaking finales requieren revisión docente. Speaking se entrega como un audio de aproximadamente cinco minutos y se califica asincrónicamente mediante rúbrica; la carga no concede aprobación automática. La consigna adaptada de Speaking y su equivalencia con la tarea fuente siguen pendientes de ratificación académica. El curso no emite certificados oficiales ni acredita nivel MCER, IELTS o TOEFL.</p>',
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
            => 'Writing y Speaking finales requieren revisión docente. Speaking se entrega como un audio de aproximadamente cinco minutos y se califica asincrónicamente mediante rúbrica; la carga no concede aprobación automática. La consigna adaptada de Speaking y su equivalencia con la tarea fuente siguen pendientes de ratificación académica.',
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
                'Evaluación autocorregible — C2 Unidad '.(30+$unit),
                '<p>Responde las 12 preguntas después de estudiar la lección. Tienes intentos ilimitados para practicar. La referencia formativa para completar la unidad es 70%. Revisa las explicaciones y entrega el Writing para recibir comentarios docentes.</p>',
                $questions,70
            );
            if((int)$quiz['questions']!==12)throw new coding_exception('C2 unit '.(30+$unit).' quiz must have 12 questions.');
            $quizcmids[$unit]=(int)$quiz['cmid'];
            mtrace('udo: C2 unit '.(30+$unit).' assessment ready; questions=12; pass=70% formative.');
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
            $course,7,'UDO-ENG-C2-Q-ACHIEVEMENT','Práctica objetiva C2 provisional — pendiente de EX-C2-1',
            '<p><strong>PRÁCTICA OBJETIVA C2 PROVISIONAL — NO ES EX-C2-1 ESTANDARIZADA.</strong> Este banco de 15 preguntas aún no coincide con el GIFT fuente EX-C2-1, que contiene Q05–Q15. Q01–Q04 dependen de AU01/AU02; el paquete fuente no incluye estos archivos de audio: deben grabarse, aprobarse e importarse. Los audios que hoy se adjuntan en Moodle son diálogos sintéticos sobre un tren y un panel de revisión; no reproducen AU01 (presentación sobre lenguaje claro en documentos legales) ni AU02 (clase sobre el efecto placebo). El reproductor permite repetición y no existe aprobación editorial. Por tanto, este cuestionario no acredita Listening ni una decisión formal de nivel C2.</p><p>El blueprint fuente EX-C2-1 suma 45 minutos: Listening (8), Reading (10), Language/data (8), Writing (14) y Speaking docente (5). Esta práctica registra su realización y sirve para repaso hasta completar la alineación del banco, los audios y la aceptación académica.</p>',
            $finalquestions,null,0
        );
        if((int)$final['questions']!==15)throw new coding_exception('C2 achievement quiz must have 15 questions.');
        $quizrecord=$DB->get_record('quiz',['id'=>$final['quizid']],'*',MUST_EXIST);
        $quizrecord->name='Práctica objetiva C2 provisional — pendiente de EX-C2-1';
        $quizrecord->intro='<p><strong>PRÁCTICA OBJETIVA C2 PROVISIONAL — NO ES EX-C2-1 ESTANDARIZADA.</strong> Este banco de 15 preguntas aún no coincide con el GIFT fuente EX-C2-1, que contiene Q05–Q15. Q01–Q04 dependen de AU01/AU02; el paquete fuente no incluye estos archivos de audio: deben grabarse, aprobarse e importarse. Los audios que hoy se adjuntan en Moodle son diálogos sintéticos sobre un tren y un panel de revisión; no reproducen AU01 (presentación sobre lenguaje claro en documentos legales) ni AU02 (clase sobre el efecto placebo). El reproductor permite repetición y no existe aprobación editorial. Por tanto, este cuestionario no acredita Listening ni una decisión formal de nivel C2.</p><p>El blueprint fuente EX-C2-1 suma 45 minutos: Listening (8), Reading (10), Language/data (8), Writing (14) y Speaking docente (5). Esta práctica registra su realización y sirve para repaso hasta completar la alineación del banco, los audios y la aceptación académica.</p>';
        $quizrecord->introformat=FORMAT_HTML;
        $objectiveattemptcount=$DB->count_records('quiz_attempts',['quiz'=>$quizrecord->id]);
        if($objectiveattemptcount===0) {
            $quizrecord->timelimit=26*60;
        } else if((int)$quizrecord->timelimit!==26*60) {
            mtrace('udo: C2 objective quiz time limit preserved because historical attempts exist; reconcile timing only after a controlled attempt/grade migration.');
        }
        // Do not reset existing attempt policy, pagination, attempts, grades or question slots.
        $quizrecord->timemodified=time();
        $DB->update_record('quiz',$quizrecord);

        foreach([
            ['UDO-ENG-C2-Q-ACHIEVEMENT_Q01','udo_c2_achievement_train.mp3','<!-- UDO_C2_ACHIEVEMENT_LISTENING_ONE -->','Listening — Handling a missed train connection'],
            ['UDO-ENG-C2-Q-ACHIEVEMENT_Q04','udo_c2_achievement_panel.mp3','<!-- UDO_C2_ACHIEVEMENT_LISTENING_TWO -->','Listening — Reviewing a research proposal'],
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
        udo_english_c2_attach_final_reading((int)$final['cmid'], (int)$readingquestion->id);
        $languagequestion=$DB->get_record_sql(
            "SELECT q.* FROM {question} q JOIN {question_versions} qv ON qv.questionid=q.id
             JOIN {question_bank_entries} qbe ON qbe.id=qv.questionbankentryid
             WHERE qbe.questioncategoryid=:categoryid AND qv.version=1 AND q.name=:questionname",
            ['categoryid'=>$final['categoryid'],'questionname'=>'UDO-ENG-C2-Q-ACHIEVEMENT_Q09'],MUST_EXIST);
        udo_english_c2_attach_final_language_heading((int)$final['cmid'], (int)$languagequestion->id);

        $core=array_merge(array_values($quizcmids),array_values($writingcmids));
        udo_english_a1_apply_completion_restriction((int)$final['cmid'],$core);

        $finalwriting=udo_english_a1_ensure_final_skill_assignment(
            $course,7,'writing','UDO-ENG-C2-FINAL-WRITING','Writing — Prueba de logro C2',
            '<h2>Writing — C2 achievement task (14 min)</h2><p><strong>Tiempo de referencia:</strong> 14 minutos. Escribe un ensayo de al menos 200 palabras sobre esta pregunta de EX-C2-1: <em>“Many people believe that young people today are less resilient than earlier generations. To what extent do you agree or disagree?”</em></p><p>Presenta una postura matizada, razones y ejemplos, y reconoce una perspectiva contraria. Usa vocabulario preciso y variado, al menos dos recursos de hedging, una paráfrasis de la pregunta y un recurso retórico controlado. Evita la repetición y las afirmaciones absolutas sin sustento.</p><p>Entrega el texto en el editor de Moodle. El docente aplicará la rúbrica piloto C2 y dejará comentarios. No adjuntes archivos.</p>',
            'C2'
        );
        udo_english_a1_apply_completion_restriction((int)$finalwriting['cmid'],array_merge($core,[(int)$final['cmid']]));
        $finalspeaking=udo_english_a1_ensure_final_skill_assignment(
            $course,7,'speaking','UDO-ENG-C2-FINAL-SPEAKING','Speaking — Prueba oral C2 (audio asincrónico)',
            '<h2>Speaking — C2 asynchronous audio assessment</h2><p><strong>Tiempo de referencia:</strong> 5 minutos. Una ciudad dispone de un presupuesto limitado y debe decidir entre ampliar servicios universales de biblioteca, financiar programas focalizados de alfabetización digital o combinar ambas vías. Presenta una recomendación, compara los efectos en distintos grupos, evalúa los costes de oportunidad y responde a la objeción más sólida. Concluye indicando qué evidencia adicional podría hacerte revisar tu postura.</p><p>Utiliza hedging preciso, nominalización, estructuras complejas y vocabulario académico especializado. El docente escuchará el archivo y aplicará la rúbrica C2 en Moodle, valorando fluidez, desarrollo crítico, inteligibilidad, precisión léxica y control gramatical. No se requiere una sesión en directo.</p><p>Sube un único audio MP3, M4A u OGG de máximo 10 MB; Moodle puede mostrar un límite menor según la configuración del sitio. No envíes video, transcripción ni datos sensibles. La entrega no equivale por sí sola a aprobación. La rúbrica es piloto y no constituye una certificación oficial.</p>',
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
