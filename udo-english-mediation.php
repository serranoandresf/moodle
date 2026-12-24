<?php
// Add CEFR-informed mediation practice to the six existing UDO English courses.
// This is formative content only: it creates no grades, completion gates or certificates.

defined('MOODLE_INTERNAL') || defined('CLI_SCRIPT') || die();

/**
 * Six progressive text-mediation tasks for each course level.
 *
 * The tasks ask learners to convey meaning from a short Spanish source to an
 * English-speaking audience. They are original UDO exercises, not copied CEFR
 * descriptor text and not an externally validated assessment.
 */
function udo_english_mediation_task_map(): array {
    return [
        'A1' => [
            1 => [
                'focus' => 'Transmitir datos personales básicos',
                'situation' => 'Un compañero de intercambio quiere conocer a una nueva estudiante.',
                'source' => 'Ficha: Ana López; vive en Medellín; es de Pasto; estudia diseño; habla español e inglés básico; tiene un perro llamado Max.',
                'deliverable' => 'Presenta a Ana en 4–5 frases muy sencillas. Incluye su nombre, ciudad, origen, estudios y una información personal.',
                'support' => 'Puedes usar: This is Ana. She is from… She lives in… She studies… She has…',
                'check' => '¿Transmitiste los datos correctos? ¿Usaste frases cortas? ¿Pronunciaste los nombres y lugares con claridad?'
            ],
            2 => [
                'focus' => 'Explicar información sencilla sobre una familia',
                'situation' => 'Una amiga angloparlante mira una ficha familiar y te pregunta quiénes son las personas.',
                'source' => 'Ficha familiar: Marta es la madre y tiene 42 años; Luis es el padre y tiene 45; Sara es la hija y tiene 14; Pedro es el abuelo y vive con ellos.',
                'deliverable' => 'Explica en 4–5 frases quién es cada persona y con quién vive. No traduzcas palabra por palabra: comunica las relaciones.',
                'support' => 'Puedes usar: Marta is Sara’s mother. Luis is her father. Pedro is Sara’s grandfather. They live together.',
                'check' => '¿Las relaciones familiares son correctas? ¿Usaste posesivos o expresiones de parentesco comprensibles?'
            ],
            3 => [
                'focus' => 'Transmitir una rutina y sus horarios',
                'situation' => 'Tu compañero necesita entender el horario diario de una persona.',
                'source' => 'Horario de Ben: se levanta a las 6:30; desayuna a las 7:00; trabaja de 8:00 a 16:00; estudia inglés a las 18:00; se acuesta a las 22:00.',
                'deliverable' => 'Cuenta la rutina de Ben en 5 frases ordenadas. Incluye al menos tres horas.',
                'support' => 'Puedes usar: He gets up at… Then he… After work, he… Finally, he goes to bed at…',
                'check' => '¿Respetaste el orden? ¿Las horas coinciden con la ficha? ¿Usaste he/she + verbo correctamente?'
            ],
            4 => [
                'focus' => 'Compartir información de un menú',
                'situation' => 'Una visitante que no entiende español te pide ayuda para elegir en una cafetería.',
                'source' => 'Menú: café 5.000 pesos; té 4.000; sándwich de queso 12.000; ensalada 14.000; jugo de mango 6.000. La cafetería no vende bebidas alcohólicas.',
                'deliverable' => 'Explica en inglés al menos tres opciones y sus precios. Aclara una cosa que no se vende.',
                'support' => 'Puedes usar: The café serves… It costs… You can also order… They do not sell…',
                'check' => '¿Los precios y productos son exactos? ¿Diferenciaste las opciones?'
            ],
            5 => [
                'focus' => 'Dar direcciones simples a partir de un mapa',
                'situation' => 'Una turista necesita llegar desde la plaza hasta el museo.',
                'source' => 'Ruta: desde la plaza camina dos calles hacia el norte; gira a la derecha en el banco; el museo está al lado de la biblioteca, frente al parque.',
                'deliverable' => 'Da las instrucciones en 3–4 pasos simples. Menciona un punto de referencia.',
                'support' => 'Puedes usar: Go straight… Turn right… The museum is next to… It is opposite…',
                'check' => '¿El recorrido tiene el orden correcto? ¿Usaste next to u opposite de forma adecuada?'
            ],
            6 => [
                'focus' => 'Transmitir los datos principales de una invitación',
                'situation' => 'Un amigo angloparlante quiere saber si puede asistir a una actividad.',
                'source' => 'Invitación: reunión de juegos el sábado 18 de mayo, de 15:00 a 17:00, en la casa de Elena; cada persona puede llevar un juego; confirmar antes del jueves.',
                'deliverable' => 'Explica en inglés qué actividad es, cuándo y dónde ocurre, qué se puede llevar y cuándo confirmar.',
                'support' => 'Puedes usar: You are invited to… It is on… It starts at… You can bring… Please reply by…',
                'check' => '¿Incluiste actividad, fecha, horario, lugar y respuesta solicitada?'
            ],
        ],
        'A2' => [
            1 => [
                'focus' => 'Resumir los puntos principales de un relato cotidiano',
                'situation' => 'Tu compañero de clase no leyó el mensaje de viaje de una amiga y necesita conocer lo esencial.',
                'source' => 'Mensaje: El sábado Laura viajó a Santa Fe con dos amigos. Salieron a las 7:00, visitaron un mercado y caminaron por el centro. Llovió por la tarde, así que cambiaron el paseo por una visita a un museo. Regresaron el domingo.',
                'deliverable' => 'Resume el viaje en 6–7 frases. Incluye cuándo viajaron, qué hicieron y por qué cambiaron el plan.',
                'support' => 'Organiza el resumen con: First… Then… In the afternoon… Because… Finally…',
                'check' => '¿Incluiste el motivo del cambio de plan y los hechos principales sin añadir información?'
            ],
            2 => [
                'focus' => 'Explicar un aviso y sus consecuencias prácticas',
                'situation' => 'Un amigo necesita reorganizar una salida según el pronóstico del tiempo.',
                'source' => 'Aviso: El sábado por la mañana estará soleado. Se esperan lluvias fuertes desde las 14:00. El domingo será más fresco y estará nublado, pero no se pronostica lluvia.',
                'deliverable' => 'Explica las dos opciones y recomienda un horario para una actividad al aire libre. Señala que es una recomendación basada en el pronóstico.',
                'support' => 'Puedes usar: The forecast says… It may… I think… would be better because…',
                'check' => '¿Diferenciaste el pronóstico de tu recomendación? ¿Mencionaste la incertidumbre?'
            ],
            3 => [
                'focus' => 'Transmitir información útil de una reserva',
                'situation' => 'Una pareja que habla inglés necesita conocer las condiciones de su hotel.',
                'source' => 'Confirmación: Hotel Central; entrada el 12 de junio después de las 15:00; salida el 15 antes de las 11:00; desayuno incluido; depósito de equipaje gratuito; cancelación sin cargo hasta el 9 de junio.',
                'deliverable' => 'Explica las fechas, horas, servicios incluidos y condición de cancelación. Organiza la información por temas.',
                'support' => 'Puedes usar: Check-in is… Breakfast is included. You can… You can cancel without a fee until…',
                'check' => '¿No confundiste la fecha límite de cancelación con la fecha de llegada?'
            ],
            4 => [
                'focus' => 'Transmitir recomendaciones de salud sencillas',
                'situation' => 'Un visitante necesita comprender un folleto breve de hábitos saludables.',
                'source' => 'Folleto: mantener horarios regulares de sueño; beber agua durante el día; caminar 30 minutos; consultar a un profesional si los síntomas continúan. El folleto no recomienda automedicarse.',
                'deliverable' => 'Explica las tres recomendaciones y la advertencia final en un mensaje breve para el visitante.',
                'support' => 'Puedes usar: The leaflet recommends… You should… If the symptoms continue… It does not recommend…',
                'check' => '¿Conservaste la advertencia y evitaste convertir recomendaciones generales en diagnósticos?'
            ],
            5 => [
                'focus' => 'Explicar los requisitos de una oferta de empleo',
                'situation' => 'Tu amigo quiere solicitar un empleo y te pide que le expliques el anuncio.',
                'source' => 'Anuncio: asistente de tienda; 30 horas por semana; inglés básico; experiencia de atención al cliente preferible, no obligatoria; turnos de lunes a sábado; enviar hoja de vida antes del 20 de agosto.',
                'deliverable' => 'Resume las tareas, horas, requisitos obligatorios y fecha límite. Diferencia claramente lo preferible de lo obligatorio.',
                'support' => 'Puedes usar: The job involves… Applicants must… Experience is preferred but not required. Apply before…',
                'check' => '¿Explicaste correctamente qué es obligatorio y qué es opcional?'
            ],
            6 => [
                'focus' => 'Resumir una experiencia personal y su idea principal',
                'situation' => 'Una amiga quiere conocer la experiencia de una persona antes de decidir si visita ese lugar.',
                'source' => 'Publicación: Andrés ha visitado tres ciudades de la costa. Le gustaron las playas tranquilas, pero encontró el transporte caro en temporada alta. Recomienda viajar entre semana y reservar el alojamiento con anticipación.',
                'deliverable' => 'Explica la experiencia, una ventaja, una dificultad y la recomendación principal. No presentes una opinión personal como si fuera un hecho.',
                'support' => 'Puedes usar: He has visited… He enjoyed… However… He recommends…',
                'check' => '¿Separaste la experiencia, la opinión y la recomendación?'
            ],
        ],
        'B1' => [
            1 => [
                'focus' => 'Sintetizar instrucciones académicas para otra persona',
                'situation' => 'Un estudiante nuevo necesita entender cómo inscribirse en un curso.',
                'source' => 'Instrucciones: revisar el catálogo; elegir un curso de 10 semanas; comprobar el nivel de entrada; completar el formulario antes del viernes; adjuntar un documento de identidad; esperar un correo de confirmación. Si el curso está lleno, se ofrece una lista de espera.',
                'deliverable' => 'Explica el proceso en inglés en 100–120 palabras. Ordena los pasos y aclara qué sucede si no hay cupos.',
                'support' => 'Usa conectores de secuencia y expresiones como make sure, submit, confirmation y waiting list.',
                'check' => '¿El resumen permite que alguien complete el trámite sin consultar el original?'
            ],
            2 => [
                'focus' => 'Transmitir una historia preservando los hechos relevantes',
                'situation' => 'Una compañera quiere contar a su grupo una historia de infancia que escuchó en una entrevista.',
                'source' => 'Entrevista: Cuando Julia tenía diez años, se mudó del campo a la ciudad. Al principio extrañaba a sus amigos y le costaba adaptarse. Un profesor la invitó a participar en el club de ciencias. Allí conoció a su mejor amiga y descubrió su interés por la biología.',
                'deliverable' => 'Cuenta la historia en inglés en 100–130 palabras, distinguiendo el cambio inicial y el resultado posterior.',
                'support' => 'Usa past simple, past continuous o used to cuando corresponda, y conectores de contraste y secuencia.',
                'check' => '¿Mantuviste la cronología y no añadiste causas que la entrevista no menciona?'
            ],
            3 => [
                'focus' => 'Explicar un procedimiento técnico sencillo',
                'situation' => 'Un usuario necesita entender una actualización de una aplicación.',
                'source' => 'Nota técnica: guardar los archivos; conectar el equipo a una red estable; instalar la versión 4.2; reiniciar la aplicación; comprobar que los documentos se sincronizaron. La actualización corrige un error de seguridad, pero algunos complementos antiguos pueden dejar de funcionar.',
                'deliverable' => 'Explica los pasos y advierte sobre la posible incompatibilidad de complementos. No elimines la condición de posibilidad.',
                'support' => 'Usa first, after that, once, may/might y if/unless.',
                'check' => '¿Separaste los pasos obligatorios de la advertencia sobre compatibilidad?'
            ],
            4 => [
                'focus' => 'Representar dos posturas en un desacuerdo',
                'situation' => 'Un grupo debe decidir si una plaza debe convertirse en zona peatonal.',
                'source' => 'Postura A: reducir tráfico y contaminación; mejorar seguridad peatonal. Postura B: dificultar entregas comerciales y acceso de algunos residentes. Propuesta intermedia: horario limitado de carga y espacios de acceso para personas con movilidad reducida.',
                'deliverable' => 'Presenta en inglés las dos posturas de forma equilibrada y explica la propuesta intermedia en 120–150 palabras.',
                'support' => 'Usa supporters argue…, critics point out…, a possible compromise would be…',
                'check' => '¿Representaste ambas posiciones con imparcialidad y sin caricaturizarlas?'
            ],
            5 => [
                'focus' => 'Transmitir las etapas principales de un proceso',
                'situation' => 'Un grupo visitante necesita comprender cómo se produce un alimento local.',
                'source' => 'Proceso: seleccionar los granos maduros; lavarlos; secarlos; tostarlos a temperatura controlada; enfriarlos; molerlos y empacarlos. La humedad y la temperatura influyen en el resultado.',
                'deliverable' => 'Explica en inglés el proceso en 100–130 palabras, usando voz pasiva cuando sea natural.',
                'support' => 'Usa is selected, are washed, are dried, before, after y finally.',
                'check' => '¿Conservaste el orden y explicaste las dos variables que influyen en el resultado?'
            ],
            6 => [
                'focus' => 'Resumir una noticia separando hechos y opiniones',
                'situation' => 'Un grupo internacional quiere conocer el contenido de una noticia local.',
                'source' => 'Noticia: El consejo municipal aprobó un proyecto de ciclovías por 8 votos contra 3. La primera fase tendrá 12 kilómetros y empezará en septiembre. Un portavoz del consejo afirma que reducirá el tráfico; comerciantes entrevistados expresan preocupación por el acceso a sus locales.',
                'deliverable' => 'Presenta en inglés los datos verificables y atribuye las opiniones a sus fuentes. No afirmes que el proyecto ya redujo el tráfico.',
                'support' => 'Usa the council approved…, according to…, a spokesperson said…, some shop owners are concerned that…',
                'check' => '¿Diferenciaste la decisión aprobada, el inicio futuro y las opiniones de las personas citadas?'
            ],
        ],
        'B2' => [
            1 => [
                'focus' => 'Transmitir un argumento con ventajas, límites y consecuencias',
                'situation' => 'Un equipo internacional debe evaluar una propuesta ambiental antes de una reunión.',
                'source' => 'Propuesta: sustituir envases desechables por reutilizables. Beneficios previstos: menos residuos y menor consumo de materias primas a largo plazo. Costes: inversión inicial, logística de devolución y limpieza. La reducción neta de emisiones depende de las distancias de transporte y del número real de reutilizaciones.',
                'deliverable' => 'Prepara un briefing en inglés de 150–180 palabras que transmita beneficios, costes y la condición que determina el impacto ambiental.',
                'support' => 'No omitas la condición: the overall impact depends on…; the proposal may reduce… provided that…',
                'check' => '¿Conservaste los matices y evitaste afirmar que el beneficio está garantizado?'
            ],
            2 => [
                'focus' => 'Mediar entre una oferta laboral y las necesidades de una persona',
                'situation' => 'Debes explicar a una candidata internacional las condiciones de una oferta y las dudas que debería aclarar.',
                'source' => 'Oferta: salario mensual fijo; bonificación variable sujeta a objetivos; tres días presenciales por semana; horario flexible dentro de una franja de disponibilidad; periodo inicial de seis meses. No se especifican todavía los criterios de la bonificación ni la política de viajes.',
                'deliverable' => 'Explica en inglés las condiciones confirmadas y formula tres preguntas de seguimiento sobre información que falta.',
                'support' => 'Distingue confirmed terms from unspecified details. Usa would you clarify…, it is not yet clear whether…',
                'check' => '¿Evitaste completar con suposiciones los detalles que el documento no especifica?'
            ],
            3 => [
                'focus' => 'Explicar resultados de una investigación sin exagerarlos',
                'situation' => 'Un director necesita una explicación breve de un estudio para decidir si solicita más investigación.',
                'source' => 'Resumen: En una muestra de 240 participantes, quienes siguieron el programa durmieron en promedio 18 minutos más. El estudio duró seis semanas y no tuvo asignación aleatoria. Los autores señalan que los resultados son preliminares y no demuestran causalidad.',
                'deliverable' => 'Transmite en inglés el tamaño de la muestra, el resultado, la duración y las limitaciones. Distingue asociación de causalidad.',
                'support' => 'Usa the study found an association…, the authors caution that…, the findings do not establish…',
                'check' => '¿Conservaste las limitaciones metodológicas y evitaste decir que el programa causó el cambio?'
            ],
            4 => [
                'focus' => 'Comunicar evidencia y recomendaciones distinguiéndolas',
                'situation' => 'Un grupo comunitario necesita entender un artículo de divulgación sobre hábitos saludables.',
                'source' => 'Artículo: Un análisis observacional encontró una asociación entre actividad física regular y mejor calidad del sueño. Los autores no controlaron todas las variables. El texto recomienda empezar gradualmente y consultar a un profesional antes de cambios importantes para personas con condiciones médicas.',
                'deliverable' => 'Resume en inglés qué se observó, qué no puede concluirse y qué recomendaciones prácticas presenta el artículo.',
                'support' => 'Distingue evidence, interpretation y advice; usa may be associated with, does not prove y recommends.',
                'check' => '¿Evistaste convertir una asociación observacional en una regla universal?'
            ],
            5 => [
                'focus' => 'Resumir argumentos contrapuestos de una política educativa',
                'situation' => 'Un comité internacional quiere una síntesis neutral de un debate sobre educación híbrida.',
                'source' => 'A favor: flexibilidad, acceso geográfico y materiales disponibles a distintas horas. En contra: desigualdad de conectividad, menor interacción espontánea y necesidad de acompañamiento. Evaluación disponible: buenos resultados en algunos programas, pero diferencias importantes entre instituciones y grupos de estudiantes.',
                'deliverable' => 'Prepara una síntesis equilibrada en inglés de 160–190 palabras y explica qué evidencia adicional haría falta para una decisión general.',
                'support' => 'Usa proponents emphasise…, critics warn…, the available evidence is mixed…, further data would be needed…',
                'check' => '¿Mantuviste el equilibrio y explicitaste los límites de la evidencia?'
            ],
            6 => [
                'focus' => 'Mediar preferencias culturales para planificar una experiencia',
                'situation' => 'Dos visitantes tienen preferencias distintas y necesitan entender qué ofrece una actividad cultural.',
                'source' => 'Programa: recorrido histórico de dos horas, explicación bilingüe, acceso a un taller artesanal y degustación opcional. El taller requiere reserva. La degustación contiene productos locales y no puede garantizarse adaptación a todas las restricciones alimentarias.',
                'deliverable' => 'Explica el programa en inglés, aclara qué requiere reserva y comunica con tacto el límite sobre restricciones alimentarias.',
                'support' => 'Usa includes, requires advance booking, is optional y cannot be guaranteed.',
                'check' => '¿Transmitiste las condiciones sin convertir una posibilidad en garantía?'
            ],
        ],
        'C1' => [
            1 => [
                'focus' => 'Sintetizar un informe técnico para públicos no especialistas',
                'situation' => 'Un equipo de urbanismo debe presentar los hallazgos principales a residentes y responsables de política pública.',
                'source' => 'Informe: La densificación cerca del transporte público puede reducir la dependencia del automóvil, aunque el efecto depende de la asequibilidad de la vivienda y de la calidad del servicio. Sin medidas de protección, el aumento del valor del suelo puede desplazar a residentes de menores ingresos. El informe recomienda combinar densificación con vivienda asequible, consulta comunitaria y seguimiento de desplazamiento residencial.',
                'deliverable' => 'Redacta un briefing en inglés de 180–220 palabras. Explica la relación condicional, el riesgo distributivo y las medidas propuestas sin simplificar el informe.',
                'support' => 'Adapta los términos técnicos al público sin suprimir las reservas del informe. Distingue finding, risk y recommendation.',
                'check' => '¿Conservaste las condiciones y explicaste las implicaciones para distintos grupos?'
            ],
            2 => [
                'focus' => 'Interpretar tendencias financieras y explicitar supuestos',
                'situation' => 'Un consejo directivo internacional necesita comprender una nota de análisis financiero.',
                'source' => 'Nota: Los ingresos crecieron un 9% interanual, mientras el margen operativo cayó dos puntos porcentuales. La nota atribuye la presión a costes de energía y logística, pero aclara que el efecto de tipo de cambio no está aislado. La previsión del siguiente trimestre supone precios estables y no incorpora una posible interrupción de suministro.',
                'deliverable' => 'Explica en inglés las tendencias, las causas propuestas y los supuestos que limitan la previsión. Señala qué información adicional sería necesaria.',
                'support' => 'Usa the figures indicate…, the note attributes…, this interpretation remains tentative because…',
                'check' => '¿Separaste datos observados, explicación atribuida y supuestos de previsión?'
            ],
            3 => [
                'focus' => 'Explicar la calidad y el sesgo potencial de una fuente',
                'situation' => 'Un equipo editorial debe informar a colegas sobre una investigación periodística.',
                'source' => 'Expediente: La investigación combina documentos públicos y seis entrevistas. Dos fuentes hablaron bajo anonimato. La entidad investigada niega las acusaciones y no respondió a dos preguntas concretas. Algunos documentos están fechados, pero una tabla central no identifica el método de recopilación.',
                'deliverable' => 'Prepara una nota en inglés que diferencie hechos documentados, afirmaciones atribuidas, respuesta de la entidad y vacíos metodológicos.',
                'support' => 'Use attributed claims and explicit uncertainty; do not describe an allegation as an established fact.',
                'check' => '¿Identificaste quién afirma cada cosa y qué no permite verificar el expediente?'
            ],
            4 => [
                'focus' => 'Explicar un concepto cultural sin generalizar',
                'situation' => 'Un grupo internacional solicita una explicación contextual de una expresión cultural local.',
                'source' => 'Nota de contexto: La expresión se utiliza en algunas comunidades para mostrar cortesía y cercanía. Su significado depende de la relación, la edad, la región y el tono. No todas las personas de la región la usan; en contextos formales puede sonar demasiado familiar.',
                'deliverable' => 'Explica en inglés el sentido pragmático, los factores contextuales y la variación interna. Incluye un ejemplo de cuándo conviene evitarla.',
                'support' => 'Avoid presenting a community as homogeneous. Explain register, relationship and regional variation.',
                'check' => '¿Ofreciste contexto sin convertir una práctica variable en una característica de todas las personas?'
            ],
            5 => [
                'focus' => 'Sintetizar posturas en un debate científico y ético',
                'situation' => 'Un comité debe comprender el debate antes de una audiencia pública.',
                'source' => 'Debate: Un grupo considera que una tecnología puede acelerar diagnósticos y ampliar el acceso. Otro advierte sobre sesgos en los datos, falta de explicabilidad y concentración de control. Ambos coinciden en la necesidad de evaluación independiente, transparencia y mecanismos de reclamación. No existe consenso sobre el nivel de riesgo residual aceptable.',
                'deliverable' => 'Produce una síntesis en inglés de 180–220 palabras que represente los argumentos, las coincidencias y el desacuerdo no resuelto.',
                'support' => 'Distinguish shared principles from unresolved policy choices; retain the uncertainty around acceptable risk.',
                'check' => '¿Presentaste las dos posiciones con fidelidad y dejaste claro qué sigue sin resolverse?'
            ],
            6 => [
                'focus' => 'Mediar requisitos normativos y opciones de política pública',
                'situation' => 'Una organización internacional necesita entender una consulta sobre una propuesta de regulación.',
                'source' => 'Consulta: La propuesta exigiría publicar criterios de decisión, ofrecer una vía de apelación y revisar el impacto cada dos años. Las entidades pequeñas podrían solicitar un periodo transitorio. El borrador no define todavía qué organismo resolverá las apelaciones ni cómo se financiarán las auditorías.',
                'deliverable' => 'Redacta en inglés una nota para responsables de decisión: obligaciones propuestas, flexibilidad prevista y aspectos aún no definidos.',
                'support' => 'Use would require for proposed rules, may apply for for conditional options, and remains unspecified for gaps.',
                'check' => '¿Diferenciaste una propuesta de una norma ya vigente? ¿Conservaste las lagunas del borrador?'
            ],
        ],
        'C2' => [
            1 => [
                'focus' => 'Transmitir evaluación estética, ironía y matices de registro',
                'situation' => 'Un equipo editorial internacional necesita comprender una crítica de arte antes de discutirla.',
                'source' => 'Reseña: La exposición promete una ruptura radical, aunque su lenguaje visual recicla recursos conocidos. El crítico elogia la precisión técnica, pero sugiere irónicamente que la provocación está tan cuidadosamente empaquetada que apenas incomoda. La última sala, más silenciosa, recibe la valoración más favorable.',
                'deliverable' => 'Explica en inglés el juicio del crítico, la ironía y la diferencia entre elogio técnico y valoración global. No conviertas la ironía en una afirmación literal.',
                'support' => 'Identify stance, implied criticism and shifts in register; preserve the contrast between explicit praise and overall judgement.',
                'check' => '¿Transmitiste lo implícito sin exagerar la crítica ni perder el tono irónico?'
            ],
            2 => [
                'focus' => 'Comunicar posiciones complejas y reservas en un debate de salud pública',
                'situation' => 'Un panel internacional requiere una síntesis que no oculte los desacuerdos técnicos ni las implicaciones sociales.',
                'source' => 'Documento: La intervención temprana puede mejorar determinados resultados, pero el efecto varía por población y contexto. Los datos disponibles subrepresentan a comunidades rurales. Los defensores destacan el beneficio potencial; los críticos advierten que una implementación uniforme podría ampliar desigualdades. El documento no propone retirar el programa, sino adaptar su evaluación y financiación.',
                'deliverable' => 'Prepara una síntesis en inglés de 220–260 palabras. Incluye la evidencia, la limitación de representatividad, el desacuerdo distributivo y la propuesta real del documento.',
                'support' => 'Preserve qualifications and distinguish the authors’ recommendation from positions quoted in the debate.',
                'check' => '¿Evitaste reducir el debate a un simple “a favor/en contra” y mantuviste la recomendación matizada?'
            ],
            3 => [
                'focus' => 'Comparar narrativas históricas y explicar sus encuadres',
                'situation' => 'Un seminario necesita comprender por qué dos relatos del mismo acontecimiento difieren.',
                'source' => 'Dos relatos: El primero destaca la decisión de los dirigentes y utiliza documentos oficiales. El segundo se centra en testimonios locales, desplazamientos y consecuencias sociales. Ambos coinciden en la fecha y en la secuencia general, pero difieren en qué consideran causa principal y en qué voces incluyen. Ninguno cubre todos los archivos disponibles.',
                'deliverable' => 'Explica en inglés las coincidencias, diferencias de encuadre, selección de fuentes y limitaciones de ambos relatos.',
                'support' => 'Distinguish factual overlap from interpretive framing; avoid treating absence of evidence as proof of absence.',
                'check' => '¿Mostraste cómo la selección de fuentes configura la interpretación sin declarar automáticamente falso alguno de los relatos?'
            ],
            4 => [
                'focus' => 'Mediar los recursos retóricos de un discurso persuasivo',
                'situation' => 'Un equipo de debate necesita conocer tanto el argumento como las técnicas de persuasión del discurso.',
                'source' => 'Discurso: El orador repite una pregunta al inicio de tres párrafos, contrapone “rapidez” y “responsabilidad”, cita una experiencia personal y termina con una llamada a actuar. No presenta datos comparativos para respaldar una afirmación cuantitativa central.',
                'deliverable' => 'Resume en inglés la tesis, explica los recursos retóricos y advierte qué afirmación carece de apoyo cuantitativo en el texto.',
                'support' => 'Explain what the device does for the audience, not merely its name. Separate persuasive effect from evidential support.',
                'check' => '¿Distinguiste eficacia retórica de solidez probatoria?'
            ],
            5 => [
                'focus' => 'Transmitir incertidumbre y consecuencias socioculturales de un informe ambiental',
                'situation' => 'Una delegación necesita una explicación para comunidades con intereses y experiencias diferentes.',
                'source' => 'Informe: El cambio de uso del suelo se asocia con pérdida de biodiversidad y modificación de medios de vida. Los datos regionales son incompletos y las comunidades no experimentan los efectos de manera uniforme. El informe reconoce conocimientos locales, pero advierte que no deben tratarse como una sola voz. Propone monitoreo participativo y compensaciones negociadas.',
                'deliverable' => 'Elabora una explicación en inglés de 220–260 palabras que preserve incertidumbres, diversidad de experiencias y propuestas. Evita presentar a las comunidades como un bloque homogéneo.',
                'support' => 'Use careful attribution, scope limitation and language that recognises different lived experiences.',
                'check' => '¿Conservaste incertidumbres y diferencias internas sin diluir el argumento central?'
            ],
            6 => [
                'focus' => 'Reformular textos especializados con precisión y registro adecuado',
                'situation' => 'Un especialista debe explicar un documento técnico a un comité mixto de expertos y responsables no técnicos.',
                'source' => 'Extracto técnico: El modelo presenta sensibilidad elevada en el conjunto evaluado, pero su calibración se deteriora en subgrupos con datos escasos. La validación externa se realizó en una sola región y el intervalo de confianza se amplía para los casos de baja frecuencia. Los autores recomiendan evaluación prospectiva antes de cualquier uso operativo.',
                'deliverable' => 'Redacta dos versiones en inglés: una explicación ejecutiva de 100–120 palabras y una síntesis técnica de 160–190 palabras. Mantén intactas las limitaciones estadísticas.',
                'support' => 'Adapt the register, not the evidence. Retain the distinctions between sensitivity, calibration, external validity and confidence intervals.',
                'check' => '¿Ambas versiones conservan las mismas conclusiones y limitaciones, aunque difieran en terminología y detalle?'
            ],
        ],
    ];
}

/** Fail before any database write if the full 36-task curriculum map is incomplete. */
function udo_english_mediation_validate_map(array $tasks): void {
    $expectedlevels = ['A1', 'A2', 'B1', 'B2', 'C1', 'C2'];
    $requiredfields = ['focus', 'situation', 'source', 'deliverable', 'support', 'check'];

    foreach ($expectedlevels as $level) {
        if (!isset($tasks[$level]) || array_keys($tasks[$level]) !== [1, 2, 3, 4, 5, 6]) {
            throw new coding_exception('Mediation map must contain exactly six ordered units for ' . $level . '.');
        }
        foreach ($tasks[$level] as $unit => $task) {
            foreach ($requiredfields as $field) {
                if (!isset($task[$field]) || !is_string($task[$field]) || trim($task[$field]) === '') {
                    throw new coding_exception('Mediation field ' . $field . ' is missing in ' . $level . ' unit ' . $unit . '.');
                }
            }
        }
    }
}

/** Render one stable, accessible formative mediation section. */
function udo_english_mediation_render(string $level, int $unit, array $task): string {
    $marker = '<!-- UDO_CEFR_MEDIATION_V1_' . $level . '_' . sprintf('%02d', $unit) . ' -->';
    $escape = static fn(string $value): string => s($value);
    return $marker
        . '<section class="udo-cefr-mediation" aria-labelledby="udo-mediation-' . $level . '-' . $unit . '">'
        . '<h3 id="udo-mediation-' . $level . '-' . $unit . '">Mediación — Mediation practice</h3>'
        . '<p><strong>Enfoque:</strong> ' . $escape($task['focus']) . '</p>'
        . '<p><strong>Situación:</strong> ' . $escape($task['situation']) . '</p>'
        . '<h4>Fuente de información</h4><blockquote><p>' . $escape($task['source']) . '</p></blockquote>'
        . '<h4>Your task</h4><p>' . $escape($task['deliverable']) . '</p>'
        . '<h4>Language support</h4><p>' . $escape($task['support']) . '</p>'
        . '<h4>Self-check</h4><p>' . $escape($task['check']) . '</p>'
        . '<p><strong>Cómo trabajar:</strong> identifica las ideas esenciales, adapta el mensaje a la persona que lo necesita y comunícalo en inglés con tus propias palabras. No traduzcas literalmente ni añadas hechos que no aparezcan en la fuente.</p>'
        . '<p><em>Actividad formativa complementaria, sin calificación ni requisito de aprobación en esta versión. La visita a esta página no constituye evidencia de dominio ni sustituye las evaluaciones de Listening, Reading, Writing o Speaking.</em></p>'
        . '</section>';
}

/**
 * Append (never replace) mediation exercises to all 36 existing unit pages.
 * A stable marker prevents duplicates on every normal Moodle startup.
 */
function udo_english_mediation_apply(): array {
    global $DB;

    $tasks = udo_english_mediation_task_map();
    udo_english_mediation_validate_map($tasks);
    $summary = ['added' => 0, 'already_present' => 0, 'missing' => [], 'errors' => []];

    foreach ($tasks as $level => $units) {
        $course = $DB->get_record('course', ['idnumber' => 'UDO-ENG-' . $level], 'id', IGNORE_MISSING);
        if (!$course) {
            $summary['missing'][] = 'course UDO-ENG-' . $level;
            continue;
        }

        $changed = false;
        foreach ($units as $unit => $task) {
            $idnumber = 'UDO-ENG-' . $level . '-U' . sprintf('%02d', $unit);
            $cm = $DB->get_record('course_modules', [
                'course' => $course->id,
                'idnumber' => $idnumber,
            ], 'id,instance,module', IGNORE_MISSING);
            if (!$cm) {
                $summary['missing'][] = $idnumber;
                continue;
            }

            $modulename = $DB->get_field('modules', 'name', ['id' => $cm->module], IGNORE_MISSING);
            if ($modulename !== 'page') {
                $summary['errors'][] = $idnumber . ' is not a Moodle Page activity';
                continue;
            }

            $page = $DB->get_record('page', ['id' => $cm->instance], '*', IGNORE_MISSING);
            if (!$page) {
                $summary['errors'][] = $idnumber . ' has no page instance';
                continue;
            }

            $marker = 'UDO_CEFR_MEDIATION_V1_' . $level . '_' . sprintf('%02d', $unit);
            if (str_contains((string)$page->content, $marker)) {
                $summary['already_present']++;
                continue;
            }

            $page->content = rtrim((string)$page->content) . "\n\n" . udo_english_mediation_render($level, (int)$unit, $task);
            $page->contentformat = FORMAT_HTML;
            $page->timemodified = time();
            $DB->update_record('page', $page);
            $summary['added']++;
            $changed = true;
        }

        if ($changed) {
            rebuild_course_cache((int)$course->id, true);
        }
    }

    mtrace('udo: CEFR mediation practice appended; added=' . $summary['added']
        . '; already present=' . $summary['already_present']
        . '; missing=' . count($summary['missing'])
        . '; errors=' . count($summary['errors']) . '.');
    return $summary;
}
