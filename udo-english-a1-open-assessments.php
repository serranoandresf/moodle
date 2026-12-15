<?php
// Create A1 unit Writing submissions and self-practice Speaking pages.
// Writing is submitted as text; unit Speaking practice is ungraded.
// The final Speaking task is a separate level-specific audio assignment with
// asynchronous teacher grading. Rubrics remain provisional pending approval.

function udo_english_a1_open_task_data(): array {
    return [
        1 => [
            'section' => 1,
            'writing' => [
                'idnumber' => 'UDO-ENG-A1-U01-WRITING',
                'name' => 'Writing — Unit 1: My introduction',
                'prompt' => '<p><strong>Task:</strong> Write a short personal introduction (40–50 words). Include your name, country or city, age (optional), and whether you are a student or what you do. Use a greeting and a closing sentence.</p><p><strong>Useful language:</strong> Hello, my name is…; I am from…; I am a student; I am … years old; Nice to meet you; Goodbye.</p><p>You may use a fictional name and fictional details. Do not include your phone number, home address, identity number or other sensitive personal information.</p>',
            ],
            'speaking' => [
                'idnumber' => 'UDO-ENG-A1-U01-SPEAKING',
                'name' => 'Speaking practice — Unit 1: Meet me',
                'prompt' => '<p><strong>Speaking self-practice:</strong> Practise a 30–45 second introduction in English. Say hello, introduce yourself, say where you are from, and say that you are a student or describe your occupation. Finish politely. Useful language: Hello! My name is…; I am from…; I am a student; Nice to meet you; Goodbye. Practise aloud, first reading your notes and then speaking from key words. You may self-record privately on your own device, but do not upload a voice recording to Moodle in this pilot.</p>',
            ],
        ],
        2 => [
            'section' => 2,
            'writing' => [
                'idnumber' => 'UDO-ENG-A1-U02-WRITING',
                'name' => 'Writing — Unit 2: My family profile',
                'prompt' => '<p><strong>Task:</strong> Write a family or people profile (40–60 words). Mention at least three people, their relationship to one another, and two simple descriptions. Use possessive adjectives (my, his, her, their) and have/has.</p><p>You may invent the people. Do not disclose private information about real family members.</p>',
            ],
            'speaking' => [
                'idnumber' => 'UDO-ENG-A1-U02-SPEAKING',
                'name' => 'Speaking practice — Unit 2: People close to me',
                'prompt' => '<p><strong>Speaking self-practice:</strong> Practise speaking for 45–60 seconds describing two people in a family or fictional household. Say who they are, one simple personal detail about each, and how they are related. Use my, his, her, their, have or has. You may describe fictional people. Practise aloud or self-record privately; do not upload a voice file to Moodle in this pilot.</p>',
            ],
        ],
        3 => [
            'section' => 3,
            'writing' => [
                'idnumber' => 'UDO-ENG-A1-U03-WRITING',
                'name' => 'Writing — Unit 3: My daily routine',
                'prompt' => '<p><strong>Task:</strong> Write 50–70 words about a normal day. Include at least four activities and three times or frequency expressions. Use the present simple and sequence words such as first, then and after that.</p><p>You may describe an imaginary routine if you prefer not to share personal details.</p>',
            ],
            'speaking' => [
                'idnumber' => 'UDO-ENG-A1-U03-SPEAKING',
                'name' => 'Speaking practice — Unit 3: A normal day',
                'prompt' => '<p><strong>Speaking self-practice:</strong> Practise speaking for 45–60 seconds about a normal day. Say when you get up, name several activities and give at least two times. Use the present simple and clear pauses. You may describe an imaginary routine. Practise aloud or self-record privately; do not upload a voice file to Moodle in this pilot.</p>',
            ],
        ],
        4 => [
            'section' => 4,
            'writing' => [
                'idnumber' => 'UDO-ENG-A1-U04-WRITING',
                'name' => 'Writing — Unit 4: A café order',
                'prompt' => '<p><strong>Task:</strong> Write a short café dialogue of 6–8 lines. Order one drink and one item of food, ask for the price, and say thank you. Use polite requests (Can I have…?, I would like…), a/an/some and a price.</p><p>You may invent the menu and prices.</p>',
            ],
            'speaking' => [
                'idnumber' => 'UDO-ENG-A1-U04-SPEAKING',
                'name' => 'Speaking practice — Unit 4: Ordering food',
                'prompt' => '<p><strong>Speaking self-practice:</strong> Practise a 45–60 second café role-play. Act as the customer: greet the server, order a drink and food, ask how much it is and thank the server. You may pause between your lines and the imagined server’s replies. Practise aloud, alone or with a partner. You may self-record privately, but do not upload a voice file to Moodle in this pilot.</p>',
            ],
        ],
        5 => [
            'section' => 5,
            'writing' => [
                'idnumber' => 'UDO-ENG-A1-U05-WRITING',
                'name' => 'Writing — Unit 5: Places and directions',
                'prompt' => '<p><strong>Task:</strong> Write 5–7 simple sentences giving directions in an imaginary town. Start at a public place (for example, the station), give directions to a library, and describe where a second place is. Use there is/there are, prepositions and imperatives.</p><p>Do not include your real home address or a route to your home.</p>',
            ],
            'speaking' => [
                'idnumber' => 'UDO-ENG-A1-U05-SPEAKING',
                'name' => 'Speaking practice — Unit 5: Give directions',
                'prompt' => '<p><strong>Speaking self-practice:</strong> Practise speaking for 45–60 seconds giving directions from a public place to a library and then to a second public place in an imaginary town. Use Go straight, turn left/right, next to, opposite or between. Use fictional places. Practise aloud or self-record privately; do not upload a voice file or share a real home route.</p>',
            ],
        ],
        6 => [
            'section' => 6,
            'writing' => [
                'idnumber' => 'UDO-ENG-A1-U06-WRITING',
                'name' => 'Writing — Unit 6: An invitation',
                'prompt' => '<p><strong>Task:</strong> Write a short message (40–60 words) inviting a friend to a free-time activity at the weekend. Say what you like doing, what you can or cannot do, the day and time, and ask a question.</p><p>You may invent the friend and the plan.</p>',
            ],
            'speaking' => [
                'idnumber' => 'UDO-ENG-A1-U06-SPEAKING',
                'name' => 'Speaking practice — Unit 6: My free time',
                'prompt' => '<p><strong>Speaking self-practice:</strong> Practise speaking for 45–60 seconds about two free-time activities. Say what you like, what you can or cannot do, and invite a friend to do something at the weekend. Speak in your own voice; reading your own notes is acceptable at A1. Practise aloud or self-record privately, but do not upload a voice file to Moodle in this pilot.</p>',
            ],
        ],
    ];
}

function udo_english_a1_rubric_criteria(string $type): array {
    if ($type === 'writing') {
        return [
            [
                'Task fulfilment and relevant content',
                [
                    'No response or no assessable evidence.',
                    'Very limited response; most required information is missing.',
                    'Some required information is present, but important parts are missing or unclear.',
                    'Most required information is included and relevant; one small element may be missing.',
                    'All requested information is included and on topic at an appropriate A1 level.',
                ],
            ],
            [
                'Organisation and clarity',
                [
                    'No assessable organisation.',
                    'Ideas are very difficult to follow.',
                    'Some ideas can be followed, but order or sentence boundaries are often unclear.',
                    'Ideas are mostly in a clear order; simple sentences are understandable.',
                    'The message is easy to follow, with a clear order and simple connected sentences.',
                ],
            ],
            [
                'Vocabulary and unit language',
                [
                    'No relevant language is demonstrated.',
                    'Very limited vocabulary; frequent inappropriate word choices.',
                    'Some relevant words are used, but repetition or errors limit meaning.',
                    'Mostly appropriate basic vocabulary and target expressions are used.',
                    'Appropriate A1 vocabulary and target expressions are used consistently.',
                ],
            ],
            [
                'Grammar, spelling and punctuation',
                [
                    'No assessable language.',
                    'Errors frequently prevent understanding.',
                    'Frequent errors are present, but some meaning is recoverable.',
                    'Simple forms are mostly controlled; errors do not usually obscure meaning.',
                    'A1 structures are generally accurate; minor errors do not affect understanding.',
                ],
            ],
        ];
    }

    return [
        [
            'Task fulfilment and communication',
            [
                'No recording or no assessable spoken evidence.',
                'Very limited response; the task is not meaningfully completed.',
                'Some requested information is communicated, but key parts are missing.',
                'Most requested information is communicated understandably.',
                'The full task is communicated clearly for an A1 learner.',
            ],
        ],
        [
            'Intelligibility and pronunciation',
            [
                'No assessable spoken evidence.',
                'Speech is very difficult to understand.',
                'Several words or phrases are difficult to understand; listener effort is needed.',
                'Most words are understandable; pronunciation errors rarely block meaning.',
                'Speech is generally intelligible at a slow A1 pace; key words are clear.',
            ],
        ],
        [
            'Fluency and pace',
            [
                'No assessable spoken evidence.',
                'Only isolated words or long, incomplete pauses are produced.',
                'Short phrases are produced with frequent pauses.',
                'Simple sentences are produced with pauses that do not usually block meaning.',
                'A steady, careful A1 pace is maintained; pauses are natural and meaning remains clear.',
            ],
        ],
        [
            'Vocabulary and grammar',
            [
                'No assessable language.',
                'Very limited language; frequent errors prevent understanding.',
                'Basic vocabulary and structures are attempted, with errors that sometimes obscure meaning.',
                'Mostly appropriate unit vocabulary and simple structures are used.',
                'Appropriate A1 vocabulary and structures are used with errors that do not affect meaning.',
            ],
        ],
    ];
}

function udo_english_a2_rubric_criteria(string $type): array {
    if ($type === 'writing') {
        return [
            ['Task fulfilment and relevant content', [
                'No assessable response.',
                'The main task is not completed; essential details are missing.',
                'Some requested details are included, but important information is unclear or missing.',
                'Most requested details are clear and relevant; minor omissions remain.',
                'All requested details are included clearly with appropriate A2 development.',
            ]],
            ['Organisation and cohesion', [
                'No assessable organisation.',
                'Ideas are disconnected and difficult to follow.',
                'Basic order is present, but linking and paragraph control are limited.',
                'Ideas follow a clear order with simple connectors and readable sentences.',
                'The message is well organised, with appropriate sequencing and simple cohesive links.',
            ]],
            ['Vocabulary range and task language', [
                'No relevant vocabulary is demonstrated.',
                'Very limited vocabulary; frequent word choice problems block meaning.',
                'Some unit vocabulary is used, but range or precision is inconsistent.',
                'Mostly appropriate A2 vocabulary and expressions are used.',
                'A suitable range of A2 topic vocabulary and expressions is used accurately.',
            ]],
            ['Grammar, spelling and punctuation', [
                'No assessable language.',
                'Frequent errors make the message difficult to understand.',
                'Past, future or present-perfect forms are attempted with recurring errors.',
                'Common A2 structures are mostly controlled; errors rarely block meaning.',
                'Target A2 structures are generally accurate, with clear spelling and punctuation.',
            ]],
        ];
    }

    return [
        ['Task fulfilment and response development', [
            'No assessable spoken evidence.',
            'The response does not address the task beyond isolated words.',
            'Some task points are covered, but detail and follow-up responses are limited.',
            'The task is covered with relevant details and understandable follow-up answers.',
            'The full task is developed with relevant examples and clear follow-up responses.',
        ]],
        ['Intelligibility and pronunciation', [
            'No assessable spoken evidence.',
            'Speech is very difficult to understand.',
            'Several pronunciation problems require listener effort.',
            'Most speech is intelligible; pronunciation errors rarely obscure meaning.',
            'Speech is clear and intelligible at a natural, careful A2 pace.',
        ]],
        ['Fluency and response development', [
            'No assessable spoken evidence.',
            'Only isolated words or long incomplete pauses are produced.',
            'Short connected phrases are produced, with frequent pauses or incomplete answers to the recorded prompts.',
            'Simple connected speech is maintained and common questions are answered.',
            'A coherent response is delivered with appropriate pauses and clear answers to the recorded prompts.',
        ]],
        ['Vocabulary and grammatical range', [
            'No assessable language.',
            'Very limited language; errors prevent communication.',
            'Basic A2 forms are attempted, but range and control are inconsistent.',
            'Appropriate unit vocabulary and common A2 structures are used.',
            'A suitable range of A2 vocabulary and structures is used with generally clear control.',
        ]],
    ];
}

function udo_english_b1_rubric_criteria(string $type): array {
    if ($type === 'writing') {
        return [
            ['Task response and development', [
                'No assessable response.',
                'The task is largely incomplete; the position or main message is unclear.',
                'The task is addressed, but some ideas lack explanation or relevant support.',
                'The response addresses the task with a clear position and mostly relevant development.',
                'The task is fully addressed with a clear position, developed reasons and relevant examples.',
            ]],
            ['Coherence and cohesion', [
                'No assessable organisation.',
                'Ideas are poorly ordered and difficult to follow.',
                'There is a basic structure, but links or paragraphing are sometimes unclear.',
                'Ideas are logically organised with appropriate paragraphs and linking words.',
                'The response is clearly structured, cohesive and easy to follow throughout.',
            ]],
            ['Lexical resource', [
                'No relevant vocabulary is demonstrated.',
                'Very limited vocabulary; repetition and word choice frequently obscure meaning.',
                'Adequate everyday vocabulary, but range and collocation are inconsistent.',
                'A good range of B1 topic vocabulary is used with occasional imprecision.',
                'A varied and appropriate range of B1 vocabulary and common collocations is used effectively.',
            ]],
            ['Grammatical range and accuracy', [
                'No assessable language.',
                'Basic sentence control is very limited and errors often block meaning.',
                'Simple structures are used; more complex attempts contain recurring errors.',
                'Simple and some complex forms are generally controlled; errors rarely impede communication.',
                'A suitable range of B1 structures is used with generally good control and clear punctuation.',
            ]],
        ];
    }

    return [
        ['Task fulfilment and response development', [
            'No assessable spoken evidence.',
            'The response is mostly isolated words or does not address the prompt.',
            'The main topic is addressed, but details or answers to the recorded follow-up prompts are limited.',
            'The task is developed with relevant details and clear responses to each recorded prompt.',
            'The response is fully developed, with clear explanations and complete answers to all recorded prompts.',
        ]],
        ['Intelligibility and pronunciation', [
            'No assessable spoken evidence.',
            'Speech is frequently difficult to understand.',
            'Generally understandable, but several sounds or word stresses require listener effort.',
            'Speech is mostly intelligible with understandable word stress and connected speech.',
            'Speech is clear and intelligible; pronunciation supports meaning throughout.',
        ]],
        ['Fluency and coherence', [
            'No assessable spoken evidence.',
            'Frequent long pauses prevent sustained communication.',
            'Can produce connected phrases, but hesitation or repetition sometimes interrupts meaning.',
            'Can sustain a short turn, sequence ideas and use basic linking expressions.',
            'Can sustain a coherent response with natural pauses and clear sequencing.',
        ]],
        ['Vocabulary and grammatical range', [
            'No assessable language.',
            'Very limited language; frequent errors prevent communication.',
            'Uses familiar vocabulary and basic forms, with limited range or recurring errors.',
            'Uses appropriate B1 vocabulary and a mix of simple and some complex structures.',
            'Uses a varied and appropriate range of B1 language with generally good grammatical control.',
        ]],
    ];
}

function udo_english_b2_rubric_criteria(string $type): array {
    if ($type === 'writing') {
        return [
            ['Task response and argument development', [
                'No assessable response.',
                'The task is only partly addressed; the position is unclear and support is insufficient.',
                'The task is addressed, but arguments are uneven or lack relevant examples.',
                'The response covers all parts with a clear position and well-supported arguments.',
                'The response is fully developed, balanced and persuasive, with relevant evidence and examples.',
            ]],
            ['Coherence, cohesion and organisation', [
                'No assessable organisation.',
                'Ideas are poorly sequenced and connections are difficult to follow.',
                'A recognisable structure is present, but progression or referencing is sometimes weak.',
                'Paragraphing and progression are clear; a good range of cohesive devices is used.',
                'The response is logically structured and cohesive throughout, with flexible paragraphing and referencing.',
            ]],
            ['Lexical resource and collocation', [
                'No relevant vocabulary is demonstrated.',
                'Limited range; repetition and inaccurate word choice frequently obscure meaning.',
                'Adequate topic vocabulary, but collocation and precision are inconsistent.',
                'A broad B2 vocabulary range is used with generally accurate collocations and paraphrase.',
                'A wide, precise and flexible vocabulary range is used naturally, with strong collocational control.',
            ]],
            ['Grammatical range and accuracy', [
                'No assessable language.',
                'Limited sentence control; frequent errors impede communication.',
                'A mix of simple and complex structures is attempted, but errors are noticeable.',
                'A varied range of complex structures is generally accurate; errors rarely impede meaning.',
                'Complex structures are used flexibly and accurately, with very good control of punctuation.',
            ]],
        ];
    }
    return [
        ['Task fulfilment and response development', [
            'No assessable spoken evidence.',
            'The response does not address the task beyond isolated statements.',
            'The main points are covered, but explanations or answers to the recorded follow-up prompt are limited.',
            'The task is fully addressed with clear explanations, relevant examples and complete answers to all recorded prompts.',
            'The response is nuanced and well developed, with flexible argument development and clear support for ideas.',
        ]],
        ['Intelligibility, pronunciation and prosody', [
            'No assessable spoken evidence.',
            'Speech is frequently difficult to understand.',
            'Generally understandable, but stress, rhythm or sounds sometimes require listener effort.',
            'Speech is clear and intelligible; stress and intonation usually support meaning.',
            'Speech is consistently clear, with effective stress, rhythm, intonation and connected speech.',
        ]],
        ['Fluency, coherence and development', [
            'No assessable spoken evidence.',
            'Frequent pauses prevent sustained communication.',
            'Can sustain a response, but hesitation or repetition sometimes interrupts progression.',
            'Can develop a coherent response with clear sequencing and natural pauses.',
            'Sustains fluent, well-structured responses and develops ideas flexibly.',
        ]],
        ['Lexical and grammatical range', [
            'No assessable language.',
            'Very limited range; errors frequently block communication.',
            'Uses a reasonable range of familiar language, but complex forms lack control.',
            'Uses varied B2 vocabulary, collocations and complex structures with generally good control.',
            'Uses precise, flexible vocabulary and a broad range of complex structures with strong control.',
        ]],
    ];
}

function udo_english_c1_rubric_criteria(string $type): array {
    if ($type === 'writing') {
        return [
            ['Task response and critical development', [
                'No assessable response.',
                'The task is substantially incomplete; ideas are unsupported or off topic.',
                'The task is addressed, but analysis, synthesis or evaluation lacks depth.',
                'A clear, well-developed response evaluates ideas and supports them with relevant evidence.',
                'A sophisticated, balanced and critical response develops a precise position with compelling support.',
            ]],
            ['Coherence, cohesion and rhetorical control', [
                'No assessable organisation.',
                'Ideas are poorly structured and difficult to follow.',
                'A clear overall structure exists, but progression, cohesion or emphasis is inconsistent.',
                'Ideas progress logically with flexible paragraphing and effective cohesive control.',
                'The argument is exceptionally well organised, with seamless cohesion, emphasis and rhetorical control.',
            ]],
            ['Lexical precision and stylistic range', [
                'No relevant language is demonstrated.',
                'Limited range; word choice and collocations frequently obscure meaning.',
                'A broad range is attempted, but precision, idiom or register is sometimes inconsistent.',
                'A wide C1 vocabulary range is used accurately, with strong collocation and appropriate register.',
                'Vocabulary is precise, nuanced and flexible, with sophisticated control of tone and style.',
            ]],
            ['Grammatical sophistication and accuracy', [
                'No assessable language.',
                'Complex structures are poorly controlled and errors impede meaning.',
                'Complex forms are attempted, but recurring errors or awkwardness reduce clarity.',
                'A wide range of complex structures is controlled with only occasional minor errors.',
                'Complex grammar is used flexibly and accurately, with consistently clear and natural expression.',
            ]],
        ];
    }
    return [
        ['Task fulfilment, argument and response development', [
            'No assessable spoken evidence.',
            'The response is limited, unclear or does not address the task.',
            'Main ideas are expressed but development, nuance or response to the supporting question is limited.',
            'Complex issues are developed with relevant evidence, balanced views and a clear response to the supporting question.',
            'Arguments are nuanced and persuasive; the response is flexible, coherent and fully developed.',
        ]],
        ['Intelligibility, pronunciation and prosody', [
            'No assessable spoken evidence.',
            'Speech is frequently difficult to understand.',
            'Speech is generally intelligible, but stress, rhythm or intonation sometimes reduce clarity.',
            'Pronunciation is clear and flexible; prosody supports meaning and emphasis.',
            'Speech is consistently natural and highly intelligible, with precise stress, rhythm and intonation.',
        ]],
        ['Fluency, coherence and discourse management', [
            'No assessable spoken evidence.',
            'Frequent hesitation prevents sustained communication.',
            'Can sustain an extended response, but progression or linking is sometimes uneven.',
            'Sustains well-structured discourse with effective signposting, emphasis and natural pauses.',
            'Manages extended discourse effortlessly, adapting structure, pace and emphasis to the prompt.',
        ]],
        ['Lexical and grammatical range', [
            'No assessable language.',
            'Limited range; frequent errors interfere with communication.',
            'Uses a broad range, but nuance, collocation or complex grammar is uneven.',
            'Uses precise vocabulary and sophisticated grammatical structures with strong control.',
            'Demonstrates highly precise, nuanced lexical choice and flexible, accurate complex grammar.',
        ]],
    ];
}

function udo_english_c2_rubric_criteria(string $type): array {
    if ($type === 'writing') {
        return [
            ['Task response, critical judgement and synthesis', [
                'No assessable response.',
                'The task is incomplete; argument, synthesis or position is unclear.',
                'The task is addressed, but evaluation, counterargument or synthesis is uneven.',
                'The response is fully developed, critically evaluates evidence and integrates contrasting views.',
                'The response demonstrates exceptional critical judgement, synthesis and originality while fully addressing the task.',
            ]],
            ['Coherence, cohesion and rhetorical mastery', [
                'No assessable organisation.',
                'Ideas are poorly sequenced and difficult to follow.',
                'The structure is recognisable, but progression or cohesion is occasionally awkward.',
                'The argument is seamlessly organised with flexible paragraphing, precise reference and effective emphasis.',
                'The text is exceptionally coherent and rhetorically controlled, with effortless progression and emphasis.',
            ]],
            ['Lexical precision, idiomaticity and register', [
                'No relevant language is demonstrated.',
                'Limited vocabulary; collocation, idiom and register frequently obscure meaning.',
                'A broad range is used, but subtle connotation or idiomatic control is inconsistent.',
                'Vocabulary is highly precise and nuanced, with natural collocations, idioms and register.',
                'Lexical choices are consistently exact, idiomatic and stylistically sophisticated, with exceptional sensitivity to nuance.',
            ]],
            ['Grammatical sophistication and accuracy', [
                'No assessable language.',
                'Complex structures are poorly controlled and errors frequently impede meaning.',
                'Sophisticated structures are attempted, but recurring errors or awkwardness remain.',
                'A wide range of complex structures is used flexibly with near-consistent accuracy.',
                'Grammar is exceptionally flexible and accurate, including controlled rhetorical structures and concise complex syntax.',
            ]],
        ];
    }
    return [
        ['Task fulfilment, critical insight and response development', [
            'No assessable spoken evidence.',
            'The response is limited, unclear or does not address the task.',
            'The topic is addressed, but nuance, evaluation or response to the supporting prompt is limited.',
            'Complex ideas are explored critically and with nuance; the response is sustained and addresses counterarguments effectively.',
            'The speaker demonstrates exceptional critical insight and intellectual flexibility, weighing counterarguments and refining the argument with ease.',
        ]],
        ['Intelligibility, pronunciation and prosodic control', [
            'No assessable spoken evidence.',
            'Speech is frequently difficult to understand.',
            'Speech is generally intelligible, but emphasis, rhythm or intonation occasionally reduce precision.',
            'Pronunciation and prosody are consistently clear, natural and effective.',
            'Speech is effortless and highly intelligible, with sophisticated use of rhythm, stress, intonation and voice quality.',
        ]],
        ['Fluency, discourse management and rhetorical effect', [
            'No assessable spoken evidence.',
            'Frequent hesitation prevents sustained communication.',
            'A sustained response is possible, but transitions, pacing or emphasis are uneven.',
            'Extended discourse is managed effortlessly with precise signposting, emphasis and natural transitions.',
            'Discourse is exceptionally fluent and well managed, with persuasive rhetorical control and flexible development of the argument.',
        ]],
        ['Lexical and grammatical mastery', [
            'No assessable language.',
            'Limited range; frequent errors impede communication.',
            'A broad range is attempted, but subtle lexical or grammatical control is inconsistent.',
            'Vocabulary is precise and nuanced; complex structures are used flexibly with strong accuracy.',
            'Language is highly sophisticated, idiomatic and accurate, with exceptional sensitivity to register and nuance.',
        ]],
    ];
}

function udo_english_a1_verify_async_speaking_rubric($controller, string $level): void {
    $definition = $controller->get_definition(true);
    $rubriccriteria = $definition->rubric_criteria ?? [];
    if (!$rubriccriteria) {
        throw new coding_exception('Missing Speaking rubric criteria for ' . $level . '.');
    }

    $rubrictext = '';
    foreach ($rubriccriteria as $criterion) {
        $rubrictext .= ' ' . (string)($criterion['description'] ?? '');
        foreach (($criterion['levels'] ?? []) as $rubriclevel) {
            $rubrictext .= ' ' . (string)($rubriclevel['definition'] ?? '');
        }
    }
    $rubrictext = core_text::strtolower(html_entity_decode(strip_tags($rubrictext), ENT_QUOTES, 'UTF-8'));

    // These constructs cannot be demonstrated by the recorded monologue task.
    $liveonly = str_contains($rubrictext, 'interaction')
        || str_contains($rubrictext, 'turn-taking')
        || str_contains($rubrictext, 'turn taking')
        || str_contains($rubrictext, 'spontane')
        || str_contains($rubrictext, 'discussion');
    if ($liveonly || !str_contains($rubrictext, 'task fulfilment')) {
        throw new coding_exception(
            'Speaking rubric still contains live-interaction criteria or lacks a task-fulfilment criterion for ' . $level . '.'
        );
    }
}

function udo_english_a1_ensure_rubric(int $cmid, string $type, int $unit, string $level = 'A1'): bool {
    global $CFG, $USER;

    require_once($CFG->dirroot . '/grade/grading/lib.php');
    require_once($CFG->dirroot . '/grade/grading/form/rubric/lib.php');

    $context = context_module::instance($cmid);
    $manager = get_grading_manager($context, 'mod_assign', 'submissions');
    $available = $manager->get_available_methods(false);
    if (!array_key_exists('rubric', $available)) {
        throw new moodle_exception('Rubric grading is unavailable for this assignment.');
    }

    $manager->set_active_method('rubric');
    $controller = $manager->get_controller('rubric');
    $existingdefinition = $controller->get_definition(true);

    // Unit-level Writing rubrics are left untouched once created. Final Speaking
    // rubrics are version-aligned to the asynchronous audio task below.
    if ($existingdefinition && $type !== 'speaking') {
        return false;
    }

    $criteria = [];
    $criterionindex = 1;
    $rubriccriteria = match ($level) {
        'A2' => udo_english_a2_rubric_criteria($type),
        'B1' => udo_english_b1_rubric_criteria($type),
        'B2' => udo_english_b2_rubric_criteria($type),
        'C1' => udo_english_c1_rubric_criteria($type),
        'C2' => udo_english_c2_rubric_criteria($type),
        default => udo_english_a1_rubric_criteria($type),
    };
    foreach ($rubriccriteria as [$criterionname, $descriptors]) {
        $levels = [];
        foreach ($descriptors as $score => $descriptor) {
            $levels['NEWID' . ($score + 1)] = [
                'score' => (float)$score,
                'definition' => $descriptor,
                'definitionformat' => FORMAT_MOODLE,
            ];
        }
        $criteria['NEWID' . $criterionindex] = [
            'sortorder' => $criterionindex - 1,
            'description' => $criterionname,
            'descriptionformat' => FORMAT_MOODLE,
            'levels' => $levels,
        ];
        $criterionindex++;
    }

    $rubriclabel = $unit > 0 ? 'Unit ' . $unit : 'Final achievement task';
    $definition = (object)[
        'name' => $level . ' ' . ucfirst($type) . ' — ' . $rubriclabel . ' (pilot rubric)',
        'description' => '<p><strong>Formative ' . s($level) . ' pilot rubric.</strong> Four criteria are scored from 0 to 4 (maximum 16). This rubric supports feedback and consistent teacher review of submitted evidence; it is not a validated CEFR assessment or a certification decision. Academic Coordination must approve the descriptors, weighting and any pass threshold before they are used as a formal progression or award rule.</p>',
        'descriptionformat' => FORMAT_HTML,
        'status' => gradingform_controller::DEFINITION_STATUS_READY,
        'rubric' => [
            'options' => gradingform_rubric_controller::get_default_options(),
            'criteria' => $criteria,
        ],
    ];
    $definition->rubric['options']['lockzeropoints'] = 0;

    if ($existingdefinition && $type === 'speaking') {
        // Any active rubric instance is historical evidence. Do not change even text-only
        // descriptors in place: the wording shown beside an existing grade is part of its record.
        if ($controller->has_active_instances()) {
            mtrace('udo: HOLD REVIEW — final Speaking rubric in ' . $level . ' has active graded instances; preserving its complete historic definition.');
            return false;
        }

        // Preserve the A1 historic rubric IDs and scores while clarifying the old
        // zero-band wording. This is a text-only edit (Moodle change level 1).
        if ($level === 'A1') {
            $editingdefinition = $controller->get_definition_for_editing();
            $updateddescriptors = 0;
            foreach ($editingdefinition->rubric['criteria'] as &$criterion) {
                foreach ($criterion['levels'] as &$rubriclevel) {
                    if (($rubriclevel['definition'] ?? '') === 'No recording or no assessable spoken evidence.') {
                        $rubriclevel['definition'] = 'No assessable spoken performance is available for evaluation.';
                        $updateddescriptors++;
                    }
                }
                unset($rubriclevel);
            }
            unset($criterion);
            if ($updateddescriptors > 1) {
                throw new coding_exception('Unexpected duplicate legacy recording descriptor in the A1 Speaking rubric.');
            }
            if ($updateddescriptors === 1) {
                $previoususer = $USER;
                $USER = get_admin();
                try {
                    $changelevel = $controller->update_or_check_rubric($editingdefinition, $USER->id, false);
                    if ($changelevel !== 1) {
                        throw new coding_exception('A1 Speaking rubric wording migration is not a text-only change.');
                    }
                    $controller->update_definition($editingdefinition, $USER->id);
                } finally {
                    $USER = $previoususer;
                }
                $refresheddefinition = $controller->get_definition(true);
                $newwordingfound = false;
                foreach ($refresheddefinition->rubric_criteria ?? [] as $criterion) {
                    foreach ($criterion['levels'] ?? [] as $rubriclevel) {
                        if (($rubriclevel['definition'] ?? '') === 'No assessable spoken performance is available for evaluation.') {
                            $newwordingfound = true;
                        }
                    }
                }
                if (!$newwordingfound) {
                    throw new coding_exception('A1 Speaking rubric wording migration did not persist.');
                }
            }
        }

        $editing = $controller->get_definition_for_editing();
        if ((string)($editing->name ?? '') !== (string)$definition->name) {
            throw new coding_exception(
                'Existing Speaking rubric is not the expected generated pilot rubric; refusing to overwrite it for ' . $level . '.'
            );
        }
        if (!isset($editing->rubric['criteria']) || !is_array($editing->rubric['criteria'])) {
            throw new coding_exception('Existing Speaking rubric has an unsupported editing structure for ' . $level . '.');
        }

        $existingcriteria = $editing->rubric['criteria'];
        uasort($existingcriteria, static function(array $left, array $right): int {
            return ((int)($left['sortorder'] ?? 0)) <=> ((int)($right['sortorder'] ?? 0));
        });
        if (count($existingcriteria) !== count($rubriccriteria)) {
            throw new coding_exception('Speaking rubric criterion count changed; manual academic review is required for ' . $level . '.');
        }

        $updatedcriteria = [];
        $criterionindex = 0;
        foreach ($existingcriteria as $criterionid => $existingcriterion) {
            [$criterionname, $descriptors] = $rubriccriteria[$criterionindex];
            $existinglevels = $existingcriterion['levels'] ?? [];
            if (!is_array($existinglevels) || count($existinglevels) !== count($descriptors)) {
                throw new coding_exception('Speaking rubric level count changed; manual academic review is required for ' . $level . '.');
            }
            uasort($existinglevels, static function(array $left, array $right): int {
                return ((float)($left['score'] ?? 0)) <=> ((float)($right['score'] ?? 0));
            });

            $updatedlevels = [];
            $expectedscore = 0;
            foreach ($existinglevels as $levelid => $existinglevel) {
                if (abs((float)($existinglevel['score'] ?? -999) - $expectedscore) > 0.0001) {
                    throw new coding_exception('Speaking rubric score scale changed; manual academic review is required for ' . $level . '.');
                }
                $updatedlevels[$levelid] = [
                    'score' => (float)$expectedscore,
                    'definition' => $descriptors[$expectedscore],
                    'definitionformat' => FORMAT_MOODLE,
                ];
                $expectedscore++;
            }

            $updatedcriteria[$criterionid] = [
                'sortorder' => $criterionindex,
                'description' => $criterionname,
                'descriptionformat' => FORMAT_MOODLE,
                'levels' => $updatedlevels,
            ];
            $criterionindex++;
        }

        // Keep Moodle's persisted criterion/level IDs so existing grade fillings
        // are not orphaned. Only text fields and sort order may change.
        $editing->rubric['criteria'] = $updatedcriteria;
        if (!isset($editing->rubric['options']) || !is_array($editing->rubric['options'])) {
            $editing->rubric['options'] = gradingform_rubric_controller::get_default_options();
        }
        $editing->rubric['options']['lockzeropoints'] = 0;

        $changelevel = $controller->update_or_check_rubric($editing, $USER->id, false);
        if ($changelevel === 0) {
            udo_english_a1_verify_async_speaking_rubric($controller, $level);
            return false;
        }
        if ($controller->has_active_instances()) {
            mtrace('udo: HOLD REVIEW — final Speaking rubric in ' . $level . ' has active graded instances; preserving its historic definition and keeping the existing task modality.');
            return false;
        }
        if ($changelevel > 2) {
            throw new coding_exception(
                'Speaking rubric change would alter scoring or require regrading; manual academic review is required for ' . $level . '.'
            );
        }

        $previoususer = $USER;
        $USER = get_admin();
        try {
            $controller->update_definition($editing, $USER->id);
        } finally {
            $USER = $previoususer;
        }
        udo_english_a1_verify_async_speaking_rubric($controller, $level);
        return true;
    }

    $previoususer = $USER;
    $USER = get_admin();
    try {
        $controller->update_definition($definition, $USER->id);
    } finally {
        $USER = $previoususer;
    }

    if ($type === 'speaking') {
        udo_english_a1_verify_async_speaking_rubric($controller, $level);
    }
    return true;
}

function udo_english_a1_ensure_open_assignment(
    stdClass $course,
    int $section,
    int $unit,
    array $task,
    string $type,
    int &$created,
    int &$rubricscreated,
    string $level = 'A1'
): int {
    global $CFG, $DB, $USER;

    if ($type !== 'writing') {
        throw new coding_exception('Only written work is submitted to Moodle in the A1 pilot.');
    }

    require_once($CFG->dirroot . '/course/modlib.php');
    require_once($CFG->dirroot . '/mod/assign/lib.php');

    $module = $DB->get_record('modules', ['name' => 'assign'], '*', MUST_EXIST);
    $cm = $DB->get_record('course_modules', [
        'course' => $course->id,
        'idnumber' => $task['idnumber'],
    ], '*', IGNORE_MISSING);

    if (!$cm) {
        $intro = $task['prompt']
            . '<hr><h3>How to submit / Cómo entregar</h3>'
            . '<ol><li>Write your final text in English in the online text box.</li><li>Check spelling, punctuation and the task requirements.</li><li>Select Submit assignment / Enviar tarea.</li></ol>'
            . '<h3>Teacher feedback / Retroalimentación docente</h3>'
            . '<p>A teacher reviews the writing with the Moodle rubric and can leave written comments. The rubric is formative in this pilot. Submission completion means that evidence was received; it does not by itself mean that the work has passed or that a CEFR level has been awarded.</p>'
            . '<p><em>The rubric descriptors and any pass threshold require formal academic approval before they can be used for an institutional award.</em></p>';

        $moduleinfo = (object)[
            'modulename' => 'assign',
            'module' => (int)$module->id,
            'course' => (int)$course->id,
            'section' => $section,
            'name' => $task['name'],
            'intro' => $intro,
            'introformat' => FORMAT_HTML,
            'alwaysshowdescription' => 1,
            'submissiondrafts' => 0,
            'requiresubmissionstatement' => 0,
            'sendnotifications' => 0,
            'sendlatenotifications' => 0,
            'sendstudentnotifications' => 0,
            'allowsubmissionsfromdate' => 0,
            'duedate' => 0,
            'cutoffdate' => 0,
            'gradingduedate' => 0,
            'teamsubmission' => 0,
            'requireallteammemberssubmit' => 0,
            'preventsubmissionnotingroup' => 0,
            'blindmarking' => 0,
            'markingworkflow' => 0,
            'markingallocation' => 0,
            'attemptreopenmethod' => 'manual',
            'maxattempts' => -1,
            'grade' => 16,
            'assignsubmission_onlinetext_enabled' => 1,
            'assignsubmission_onlinetext_wordlimit' => 0,
            'assignsubmission_file_enabled' => 0,
            'assignsubmission_file_maxfiles' => 0,
            'assignsubmission_file_maxsizebytes' => 0,
            'assignsubmission_file_filetypes' => '',
            'assignfeedback_comments_enabled' => 1,
            'assignfeedback_file_enabled' => 0,
            'assignfeedback_editpdf_enabled' => 0,
            'visible' => 1,
            'visibleoncoursepage' => 1,
            'cmidnumber' => $task['idnumber'],
            'groupmode' => 0,
            'groupingid' => 0,
            'showdescription' => 1,
            'completion' => COMPLETION_TRACKING_AUTOMATIC,
            'completionview' => 0,
            'completionusegrade' => 0,
            'completiongradeitemnumber' => 0,
            'completionpassgrade' => 0,
            'completionsubmit' => 1,
            'completionexpected' => 0,
            'completionunlocked' => 1,
        ];

        $previoususer = $USER;
        $USER = get_admin();
        try {
            $createdmodule = add_moduleinfo($moduleinfo, $course);
        } finally {
            $USER = $previoususer;
        }
        $cm = get_coursemodule_from_id('assign', $createdmodule->coursemodule, 0, false, MUST_EXIST);
        $created++;
    }

    // Submission completion records receipt, not a formal academic PASS. Apply
    // builder defaults only before any attempt, grade, rubric, view or completion exists.
    $assignment = $DB->get_record('assign', ['id' => $cm->instance], '*', MUST_EXIST);
    $historicalevidence = udo_english_a1_open_cm_has_historical_evidence($cm);
    if (!$historicalevidence) {
        if ((int)$cm->completion !== COMPLETION_TRACKING_AUTOMATIC) {
            $DB->set_field('course_modules', 'completion', COMPLETION_TRACKING_AUTOMATIC, ['id' => $cm->id]);
        }
        if ((int)$assignment->completionsubmit !== 1) {
            $assignment->completionsubmit = 1;
            $DB->update_record('assign', $assignment);
        }
    } else if ((int)$cm->completion !== COMPLETION_TRACKING_AUTOMATIC || (int)$assignment->completionsubmit !== 1) {
        mtrace('udo: HOLD REVIEW — historical Writing completion settings preserved; CMID=' . $cm->id);
    }

    if (!$historicalevidence) {
        try {
            if (udo_english_a1_ensure_rubric((int)$cm->id, 'writing', $unit, $level)) {
                $rubricscreated++;
            }
        } catch (Throwable $e) {
            mtrace('udo: ' . $level . ' writing rubric could not be configured for ' . $task['idnumber'] . ': ' . $e->getMessage());
        }
    } else {
        mtrace('udo: HOLD REVIEW — historical Writing rubric definition/IDs/grades preserved; no rubric migration applied; CMID=' . $cm->id);
    }

    return (int)$cm->id;
}

/**
 * Detect submissions, grades, views and course completion before changing open-task rules.
 * This helper runs before the final-assessment file is loaded, so it is self-contained.
 */
function udo_english_a1_open_cm_has_historical_evidence(stdClass $cm): bool {
    global $CFG, $DB;

    $modulename = $DB->get_field('modules', 'name', ['id' => (int)$cm->module], IGNORE_MISSING);
    $activityevidence = false;
    if ($modulename === 'quiz') {
        $activityevidence = $DB->record_exists('quiz_attempts', ['quiz' => (int)$cm->instance]);
    } else if ($modulename === 'assign') {
        $activityevidence = $DB->record_exists('assign_submission', ['assignment' => (int)$cm->instance])
            || $DB->record_exists('assign_grades', ['assignment' => (int)$cm->instance]);
        if (!$activityevidence) {
            require_once($CFG->dirroot . '/grade/grading/lib.php');
            $manager = get_grading_manager(context_module::instance((int)$cm->id), 'mod_assign', 'submissions');
            $controller = $manager->get_controller('rubric');
            $activityevidence = $controller && $controller->has_active_instances();
        }
    }

    $gradeitem = $DB->get_record('grade_items', [
        'itemtype' => 'mod',
        'itemmodule' => $modulename,
        'iteminstance' => (int)$cm->instance,
        'itemnumber' => 0,
    ], 'id', IGNORE_MISSING);
    if ($gradeitem) {
        $activityevidence = $activityevidence || $DB->record_exists_select(
            'grade_grades',
            'itemid = :itemid AND (rawgrade IS NOT NULL OR finalgrade IS NOT NULL)',
            ['itemid' => (int)$gradeitem->id]
        );
    }

    return $activityevidence
        || $DB->record_exists('course_modules_completion', ['coursemoduleid' => (int)$cm->id])
        || $DB->record_exists('course_modules_viewed', ['coursemoduleid' => (int)$cm->id])
        || $DB->record_exists('course_completions', ['course' => (int)$cm->course]);
}

/**
 * Detect any learner evidence in the course before changing course-wide criteria,
 * aggregation or progression for a cohort that may already have started.
 */
function udo_english_a1_open_course_has_historical_evidence(stdClass $course): bool {
    global $DB;

    if ($DB->record_exists('course_completions', ['course' => (int)$course->id])) {
        return true;
    }
    $coursegradeitem = $DB->get_record('grade_items', [
        'courseid' => (int)$course->id,
        'itemtype' => 'course',
    ], 'id', IGNORE_MISSING);
    if ($coursegradeitem && $DB->record_exists_select(
        'grade_grades',
        'itemid = :itemid AND (rawgrade IS NOT NULL OR finalgrade IS NOT NULL)',
        ['itemid' => (int)$coursegradeitem->id]
    )) {
        return true;
    }
    $cms = $DB->get_records('course_modules', ['course' => (int)$course->id], 'id ASC');
    foreach ($cms as $cm) {
        if ($DB->record_exists('course_modules_completion', ['coursemoduleid' => (int)$cm->id])
                || $DB->record_exists('course_modules_viewed', ['coursemoduleid' => (int)$cm->id])
                || udo_english_a1_open_cm_has_historical_evidence($cm)) {
            return true;
        }
    }
    return false;
}

/**
 * Apply exact, known course-summary copy changes only before any learner evidence exists.
 * Administrator edits and all summaries in a cohort with history are preserved.
 *
 * @param stdClass $course
 * @param array $replacements Exact old-string => new-string map.
 * @return bool
 */
function udo_english_a1_open_update_course_summary_copy(stdClass $course, array $replacements): bool {
    global $DB;

    if (udo_english_a1_open_course_has_historical_evidence($course)) {
        mtrace('udo: HOLD REVIEW — historic course evidence detected; course summary preserved; courseid=' . (int)$course->id . '.');
        return false;
    }

    $record = $DB->get_record('course', ['id' => (int)$course->id], 'id,summary,summaryformat,timemodified', MUST_EXIST);
    $original = (string)$record->summary;
    $updated = $original;
    foreach ($replacements as $old => $new) {
        if (!is_string($old) || $old === '' || !is_string($new)) {
            throw new coding_exception('Course summary copy migrations require non-empty exact strings.');
        }
        $updated = str_replace($old, $new, $updated);
    }
    if ($updated === $original) {
        return false;
    }

    $record->summary = $updated;
    $record->summaryformat = FORMAT_HTML;
    $record->timemodified = time();
    $DB->update_record('course', $record);
    rebuild_course_cache((int)$course->id, true);
    mtrace('udo: course summary copy synchronised with asynchronous final Speaking; courseid=' . (int)$course->id . '.');
    return true;
}

/**
 * Apply exact, known page-copy changes only before any learner evidence exists in the course.
 * No page content or file area is rewritten once any module has been viewed/completed,
 * graded, attempted or submitted.
 *
 * @param stdClass $course
 * @param stdClass $cm
 * @param array $fieldreplacements Field name => exact old-string => new-string map.
 * @return bool
 */
function udo_english_a1_open_update_page_copy(stdClass $course, stdClass $cm, array $fieldreplacements): bool {
    global $DB;

    if (udo_english_a1_open_course_has_historical_evidence($course)) {
        mtrace('udo: HOLD REVIEW — historic course evidence detected; page copy preserved; cmid=' . (int)$cm->id . '.');
        return false;
    }

    $page = $DB->get_record('page', ['id' => (int)$cm->instance], '*', IGNORE_MISSING);
    if (!$page) {
        return false;
    }

    $changed = false;
    foreach (['intro', 'content'] as $field) {
        if (empty($fieldreplacements[$field]) || !is_array($fieldreplacements[$field])) {
            continue;
        }
        $original = (string)$page->{$field};
        $updated = $original;
        foreach ($fieldreplacements[$field] as $old => $new) {
            if (!is_string($old) || $old === '' || !is_string($new)) {
                throw new coding_exception('Page copy migrations require non-empty exact strings.');
            }
            $updated = str_replace($old, $new, $updated);
        }
        if ($updated !== $original) {
            $page->{$field} = $updated;
            $changed = true;
        }
    }

    if (!$changed) {
        return false;
    }

    $page->contentformat = FORMAT_HTML;
    $page->revision = (int)$page->revision + 1;
    $page->timemodified = time();
    $DB->update_record('page', $page);
    rebuild_course_cache((int)$course->id, true);
    mtrace('udo: guide page copy synchronised with asynchronous final Speaking; cmid=' . (int)$cm->id . '.');
    return true;
}

function udo_english_a1_retire_legacy_speaking_assignments(stdClass $course): int {
    global $CFG, $DB;

    require_once($CFG->dirroot . '/completion/criteria/completion_criteria_activity.php');
    require_once($CFG->libdir . '/gradelib.php');

    $legacycmids = [];
    $retired = 0;
    $coursehistory = udo_english_a1_open_course_has_historical_evidence($course);

    for ($unit = 1; $unit <= 6; $unit++) {
        $legacyidnumber = 'UDO-ENG-A1-U' . sprintf('%02d', $unit) . '-SPEAKING';
        $cm = $DB->get_record('course_modules', [
            'course' => $course->id,
            'idnumber' => $legacyidnumber,
        ], '*', IGNORE_MISSING);
        if (!$cm) {
            continue;
        }

        $modname = $DB->get_field('modules', 'name', ['id' => $cm->module], IGNORE_MISSING);
        if ($modname !== 'assign') {
            continue;
        }

        $legacycmids[] = (int)$cm->id;
        if ($coursehistory || udo_english_a1_open_cm_has_historical_evidence($cm)) {
            // Removing even an unused course criterion can recalculate completion
            // for a cohort that has already started elsewhere in the course.
            // Preserve every legacy activity in that case; the A1 certificate gate
            // separately holds while an old voice-upload route remains active.
            mtrace('udo: HOLD REVIEW — legacy Speaking activity preserved because the A1 course has historical learner evidence; cmid=' . $cm->id);
            continue;
        }
        $assignment = $DB->get_record('assign', ['id' => $cm->instance], '*', IGNORE_MISSING);
        if ($assignment) {
            // Close the legacy voice-upload activity without deleting submissions, feedback or rubric records.
            $closedat = time() - 60;
            $assignment->cutoffdate = $closedat;
            $assignment->duedate = $closedat;
            $assignment->nosubmissions = 1;
            $assignment->name = 'ARCHIVED — Speaking upload — Unit ' . $unit . ' (hidden; historic records retained)';
            $assignment->intro = '<p>This is a legacy Speaking upload activity archived during the A1 pilot privacy review. It is hidden from students and no longer accepts submissions. Existing submissions and feedback are retained for authorised staff review. New Speaking work must use the separate ungraded practice page; do not collect student voice files here.</p>';
            $assignment->introformat = FORMAT_HTML;
            $assignment->timemodified = time();
            $DB->update_record('assign', $assignment);

            // Disable the file submission plugin at the assignment-instance level.
            // This blocks new voice-file uploads even if an administrator later follows an old link.
            $pluginparams = [
                'assignment' => (int)$assignment->id,
                'subtype' => 'assignsubmission',
                'plugin' => 'file',
                'name' => 'enabled',
            ];
            $fileplugin = $DB->get_record('assign_plugin_config', $pluginparams, '*', IGNORE_MISSING);
            if ($fileplugin) {
                $fileplugin->value = '0';
                $DB->update_record('assign_plugin_config', $fileplugin);
            } else {
                $pluginrecord = (object)$pluginparams;
                $pluginrecord->value = '0';
                $DB->insert_record('assign_plugin_config', $pluginrecord);
            }

            // Hide the legacy grade item as well; historic grades remain stored.
            $gradeitem = grade_item::fetch([
                'itemtype' => 'mod',
                'itemmodule' => 'assign',
                'iteminstance' => $assignment->id,
                'itemnumber' => 0,
            ]);
            if ($gradeitem && empty($gradeitem->hidden)) {
                $gradeitem->hidden = 1;
                $gradeitem->update('Archive legacy A1 Speaking upload activity');
            }
        }

        // Hide the legacy activity from students but retain all historic evidence for staff review.
        $DB->set_field('course_modules', 'visible', 0, ['id' => $cm->id]);
        $DB->set_field('course_modules', 'visibleoncoursepage', 0, ['id' => $cm->id]);
        $DB->set_field('course_modules', 'completion', COMPLETION_TRACKING_NONE, ['id' => $cm->id]);
        // Also block direct URLs: visibility alone hides the listing, but Moodle may still render a hidden activity's page.
        // The far-future availability condition keeps it inaccessible to learners while preserving staff records.
        $DB->set_field('course_modules', 'availability', json_encode([
            'op' => '&',
            'c' => [['type' => 'date', 'd' => '>=', 't' => 4102444800]],
            'showc' => [false],
        ]), ['id' => $cm->id]);

        // Remove only its course-completion criterion; keep the original submission, grade and feedback data.
        $criterion = completion_criteria_activity::fetch([
            'course' => $course->id,
            'moduleinstance' => $cm->id,
        ]);
        if ($criterion) {
            $criterion->delete();
        }
        $retired++;
    }

    // Remove legacy speaking-upload dependencies from course activities.
    // Preserve every other prerequisite, especially the unit quiz and Writing submission.
    if ($legacycmids) {
        $cms = $DB->get_records('course_modules', ['course' => $course->id], 'id ASC');
        foreach ($cms as $targetcm) {
            if (udo_english_a1_open_cm_has_historical_evidence($targetcm)) {
                mtrace('udo: HOLD REVIEW — historic availability preserved while removing retired Speaking prerequisites; cmid=' . $targetcm->id);
                continue;
            }
            if (empty($targetcm->availability)) {
                continue;
            }
            $availability = json_decode($targetcm->availability, true);
            if (!is_array($availability) || empty($availability['c']) || !is_array($availability['c'])) {
                continue;
            }

            $conditions = $availability['c'];
            $showconditions = $availability['showc'] ?? [];
            $newconditions = [];
            $newshow = [];
            foreach ($conditions as $index => $condition) {
                $islegacy = (($condition['type'] ?? '') === 'completion')
                    && in_array((int)($condition['cm'] ?? 0), $legacycmids, true);
                if ($islegacy) {
                    continue;
                }
                $newconditions[] = $condition;
                $newshow[] = $showconditions[$index] ?? true;
            }

            if (count($newconditions) !== count($conditions)) {
                if ($newconditions) {
                    $availability['c'] = array_values($newconditions);
                    $availability['showc'] = array_values($newshow);
                } else {
                    unset($availability['c'], $availability['showc'], $availability['op']);
                }
                $DB->set_field(
                    'course_modules',
                    'availability',
                    $newconditions ? json_encode($availability) : null,
                    ['id' => $targetcm->id]
                );
            }
        }
    }

    if ($retired > 0) {
        rebuild_course_cache($course->id, true);
        mtrace('udo: retired ' . $retired . ' legacy Speaking upload assignments; hidden from students, file submission disabled, historic submissions retained.');
    }

    return $retired;
}

function udo_english_a1_ensure_speaking_practice_page(
    stdClass $course,
    int $section,
    int $unit,
    array $task,
    int &$created
): int {
    global $CFG, $DB, $USER;

    require_once($CFG->dirroot . '/course/modlib.php');
    $module = $DB->get_record('modules', ['name' => 'page'], '*', MUST_EXIST);
    $idnumber = 'UDO-ENG-A1-U' . sprintf('%02d', $unit) . '-SPEAKING-PRACTICE';

    $cm = $DB->get_record('course_modules', [
        'course' => $course->id,
        'idnumber' => $idnumber,
    ], '*', IGNORE_MISSING);

    if (!$cm) {
        $content = $task['prompt']
            . '<hr><h3>Practice routine / Rutina de práctica</h3>'
            . '<ol><li>Listen to the unit dialogue audio once.</li><li>Read the model dialogue and repeat each line aloud.</li><li>Practise the speaking task slowly, using your own words.</li><li>Repeat it with fewer notes, then try once without reading.</li></ol>'
            . '<p><strong>Self-practice only / Solo práctica personal:</strong> This page is not graded. Do not upload a voice recording to Moodle in this pilot. You may practise with a partner or make a private recording on your own device. Student voice recordings will only be collected after an institutional consent, retention and assessment procedure has been approved.</p>'
            . '<p><strong>Remember:</strong> Opening this page is not evidence of assessed Speaking proficiency.</p>';

        $moduleinfo = (object)[
            'modulename' => 'page',
            'module' => (int)$module->id,
            'course' => (int)$course->id,
            'section' => $section,
            'name' => $task['name'],
            'intro' => 'Optional speaking self-practice for A1 Unit ' . $unit . '. Not graded.',
            'introformat' => FORMAT_HTML,
            'content' => $content,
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
            $createdmodule = add_moduleinfo($moduleinfo, $course);
        } finally {
            $USER = $previoususer;
        }
        $cm = get_coursemodule_from_id('page', $createdmodule->coursemodule, 0, false, MUST_EXIST);
        $created++;
    }

    return (int)$cm->id;
}

function udo_english_a1_add_completion_restrictions(int $cmid, array $requiredcmids): void {
    global $DB;

    $cm = $DB->get_record('course_modules', ['id' => $cmid], '*', MUST_EXIST);
    $course = $DB->get_record('course', ['id' => (int)$cm->course], '*', MUST_EXIST);
    if (udo_english_a1_open_course_has_historical_evidence($course)
            || udo_english_a1_open_cm_has_historical_evidence($cm)) {
        mtrace('udo: HOLD REVIEW — existing activity prerequisites preserved because learner evidence exists; cmid=' . $cmid);
        return;
    }
    $availability = [];
    if (!empty($cm->availability)) {
        $decoded = json_decode($cm->availability, true);
        if (is_array($decoded)) {
            $availability = $decoded;
        }
    }

    $conditions = $availability['c'] ?? [];
    $showconditions = $availability['showc'] ?? [];
    foreach ($requiredcmids as $requiredcmid) {
        $requiredcmid = (int)$requiredcmid;
        $exists = false;
        foreach ($conditions as $condition) {
            if (($condition['type'] ?? '') === 'completion' && (int)($condition['cm'] ?? 0) === $requiredcmid) {
                $exists = true;
                break;
            }
        }
        if (!$exists) {
            $conditions[] = ['type' => 'completion', 'cm' => $requiredcmid, 'e' => 1];
            $showconditions[] = true;
        }
    }

    if (!$conditions) {
        return;
    }
    $availability['op'] = '&';
    $availability['c'] = array_values($conditions);
    $availability['showc'] = array_values(array_slice($showconditions, 0, count($conditions)));
    while (count($availability['showc']) < count($conditions)) {
        $availability['showc'][] = true;
    }
    $DB->set_field('course_modules', 'availability', json_encode($availability), ['id' => $cmid]);
}

function udo_english_a1_ensure_open_task_completion_criteria(stdClass $course, array $assignmentcmids): int {
    global $CFG, $DB;

    require_once($CFG->dirroot . '/completion/criteria/completion_criteria_activity.php');
    $createdcriteria = 0;
    $coursehistory = udo_english_a1_open_course_has_historical_evidence($course);
    foreach ($assignmentcmids as $cmid) {
        $cm = $DB->get_record('course_modules', [
            'id' => $cmid,
            'course' => $course->id,
        ], '*', IGNORE_MISSING);
        $modname = $cm ? $DB->get_field('modules', 'name', ['id' => $cm->module], IGNORE_MISSING) : false;
        if (!$cm || $modname !== 'assign') {
            throw new coding_exception('A1 open task activity missing or not an assignment: ' . $cmid);
        }
        $assignment = $DB->get_record('assign', ['id' => $cm->instance], 'id,completionsubmit', MUST_EXIST);
        $criterion = completion_criteria_activity::fetch([
            'course' => $course->id,
            'moduleinstance' => $cmid,
        ]);
        if ($coursehistory || udo_english_a1_open_cm_has_historical_evidence($cm)) {
            if ((int)$cm->completion !== COMPLETION_TRACKING_AUTOMATIC
                    || (int)$assignment->completionsubmit !== 1
                    || !$criterion) {
                mtrace('udo: HOLD REVIEW — historic Writing completion policy/criterion preserved; cmid=' . $cmid);
            }
            continue;
        }
        if ((int)$cm->completion !== COMPLETION_TRACKING_AUTOMATIC) {
            throw new coding_exception('New A1 open task does not have automatic completion enabled: ' . $cmid);
        }
        if ((int)$assignment->completionsubmit !== 1) {
            throw new coding_exception('New A1 open task completion is not based on submission: ' . $cmid);
        }
        if (!$criterion) {
            $criterion = new completion_criteria_activity();
            $criterion->course = $course->id;
            $criterion->module = 'assign';
            $criterion->moduleinstance = $cmid;
            $criterion->insert();
            $createdcriteria++;
        }
    }
    return $createdcriteria;
}

function udo_english_a1_refresh_existing_copy(stdClass $course): array {
    global $DB;

    $summarychanges = 0;
    $pagesupdated = 0;
    $coursecopy = $DB->get_record('course', ['id' => $course->id], '*', MUST_EXIST);
    $summarynote = '<p><strong>Actividades A1:</strong> seis cuestionarios autocorregibles, seis audios de práctica con voz sintética, seis entregas de Writing con rúbricas de retroalimentación docente y seis páginas de Speaking para autoestudio oral. Las entregas de Writing registran evidencia recibida; no equivalen automáticamente a PASS. Las páginas Speaking no solicitan grabaciones. Este curso piloto no emite certificados ni acreditaciones.</p>';
    if (udo_english_a1_open_course_has_historical_evidence($course)) {
        mtrace('udo: HOLD REVIEW — historical A1 course summary preserved; copy migration requires institutional review.');
    } else if (!str_contains((string)$coursecopy->summary, 'Actividades A1:</strong>')) {
        $coursecopy->summary = rtrim((string)$coursecopy->summary) . "\n" . $summarynote;
        $coursecopy->timemodified = time();
        $DB->update_record('course', $coursecopy);
        $summarychanges++;
    }

    $notices = [
        'UDO-ENG-A1-GUIDE' => '<h3>Actividades de práctica y entrega</h3><p>Las seis unidades incluyen audio de práctica sintético y lento. Entrega las tareas de Writing en Moodle para recibir comentarios del docente mediante una rúbrica formativa. Las páginas Speaking son prácticas orales personales: practica en voz alta, pero no subas grabaciones de voz al campus durante este piloto. La entrega de Writing confirma recepción, no una aprobación académica automática. Los umbrales de aprobación y las reglas de certificación requieren aprobación institucional.</p>',
        'UDO-ENG-A1-U01' => '<h3>Speaking self-practice</h3><p>Practica tu presentación en voz alta y repítela con menos notas. La tarea escrita se entrega en Moodle en la actividad Writing de esta unidad. La práctica oral no se graba ni se califica en este piloto.</p>',
        'UDO-ENG-A1-U02' => '<h3>Writing and Speaking practice</h3><p>Entrega el perfil familiar en la actividad Writing. Practica describiendo personas en voz alta en la página Speaking. No subas grabaciones de voz al campus durante este piloto.</p>',
        'UDO-ENG-A1-U03' => '<h3>Writing and Speaking practice</h3><p>Entrega tu rutina diaria en la actividad Writing. Practica describiendo tu día en voz alta en la página Speaking. No subas grabaciones de voz al campus durante este piloto.</p>',
        'UDO-ENG-A1-U04' => '<h3>Writing and Speaking practice</h3><p>Entrega tu diálogo de cafetería en la actividad Writing. Practica el role-play oralmente en la página Speaking. No subas grabaciones de voz al campus durante este piloto.</p>',
        'UDO-ENG-A1-U05' => '<h3>Writing and Speaking practice</h3><p>Entrega las indicaciones escritas en la actividad Writing. Practica dando direcciones en voz alta en la página Speaking. Usa lugares ficticios; no compartas la ruta a tu vivienda.</p>',
        'UDO-ENG-A1-U06' => '<h3>Writing and Speaking practice</h3><p>Entrega tu invitación en la actividad Writing. Practica hablando de tus pasatiempos y formulando una invitación en la página Speaking. No subas grabaciones de voz al campus durante este piloto.</p>',
        'UDO-ENG-A1-CHECK' => '<h3>Alcance de la evaluación A1</h3><p>Los seis audios sintéticos son recursos de práctica auditiva, no una prueba estandarizada ni una medición validada de Listening. Las páginas Speaking ofrecen práctica oral personal y no recogen grabaciones. Las tareas de Writing tienen rúbricas de retroalimentación formativa. La entrega confirma recepción de evidencia, no una aprobación CEFR o una certificación.</p>',
    ];

    foreach ($notices as $idnumber => $notice) {
        $cm = $DB->get_record('course_modules', [
            'course' => $course->id,
            'idnumber' => $idnumber,
        ], '*', IGNORE_MISSING);
        if (!$cm) {
            continue;
        }
        $modname = $DB->get_field('modules', 'name', ['id' => $cm->module], IGNORE_MISSING);
        if ($modname !== 'page') {
            continue;
        }
        $page = $DB->get_record('page', ['id' => $cm->instance], '*', IGNORE_MISSING);
        if (!$page) {
            continue;
        }
        if (udo_english_a1_page_has_historical_evidence($course, $cm)) {
            mtrace('udo: HOLD REVIEW — historical A1 page copy preserved; notice migration requires a versioned page; idnumber=' . $idnumber . '.');
            continue;
        }
        $marker = '<!-- UDO_A1_OPEN_TASK_NOTICE -->';
        if (str_contains((string)$page->content, $marker)) {
            continue;
        }
        $page->content = rtrim((string)$page->content) . "\n\n" . $marker . "\n" . $notice;
        $page->revision = (int)$page->revision + 1;
        $page->timemodified = time();
        $DB->update_record('page', $page);
        $pagesupdated++;
    }

    if ($summarychanges > 0 || $pagesupdated > 0) {
        rebuild_course_cache($course->id, true);
    }
    return ['summarychanges' => $summarychanges, 'pagesupdated' => $pagesupdated];
}

function udo_english_a1_build_open_assessments(stdClass $course): array {
    global $DB;

    $legacySpeakingRetired = udo_english_a1_retire_legacy_speaking_assignments($course);
    $tasks = udo_english_a1_open_task_data();
    $created = 0;
    $rubricscreated = 0;
    $assignmentcmids = [];
    $writingids = [];
    $speakingids = [];

    foreach ($tasks as $unit => $unitdata) {
        // Only written work is submitted to Moodle and reviewed by a teacher.
        $writingids[$unit] = udo_english_a1_ensure_open_assignment(
            $course, $unitdata['section'], $unit, $unitdata['writing'], 'writing', $created, $rubricscreated
        );
        $assignmentcmids[] = $writingids[$unit];

        // Speaking stays an ungraded self-practice Page; no voice recording is collected.
        $speakingids[$unit] = udo_english_a1_ensure_speaking_practice_page(
            $course, $unitdata['section'], $unit, $unitdata['speaking'], $created
        );
    }

    // The next unit requires the prior objective quiz pass and the prior writing submission.
    // Submission is evidence received, not a formal academic PASS.
    for ($unit = 2; $unit <= 6; $unit++) {
        $pagecm = $DB->get_record('course_modules', [
            'course' => $course->id,
            'idnumber' => 'UDO-ENG-A1-U' . sprintf('%02d', $unit),
        ], 'id', IGNORE_MISSING);
        $quizcm = $DB->get_record('course_modules', [
            'course' => $course->id,
            'idnumber' => 'UDO-ENG-A1-Q-U' . sprintf('%02d', $unit),
        ], 'id', IGNORE_MISSING);
        $previousquiz = $DB->get_record('course_modules', [
            'course' => $course->id,
            'idnumber' => 'UDO-ENG-A1-Q-U' . sprintf('%02d', $unit - 1),
        ], 'id', IGNORE_MISSING);
        $prerequisites = [$previousquiz ? (int)$previousquiz->id : 0, $writingids[$unit - 1]];
        $prerequisites = array_values(array_filter($prerequisites));

        if ($pagecm && $prerequisites) {
            udo_english_a1_add_completion_restrictions((int)$pagecm->id, $prerequisites);
        }
        if ($quizcm && $prerequisites) {
            udo_english_a1_add_completion_restrictions((int)$quizcm->id, $prerequisites);
        }
    }

    $allunitquizzes = [];
    for ($unit = 1; $unit <= 6; $unit++) {
        $quiz = $DB->get_record('course_modules', [
            'course' => $course->id,
            'idnumber' => 'UDO-ENG-A1-Q-U' . sprintf('%02d', $unit),
        ], 'id', IGNORE_MISSING);
        if ($quiz) {
            $allunitquizzes[] = (int)$quiz->id;
        }
    }

    $finalprerequisites = array_merge($allunitquizzes, array_values($writingids));
    $finalpage = $DB->get_record('course_modules', [
        'course' => $course->id,
        'idnumber' => 'UDO-ENG-A1-CHECK',
    ], 'id', IGNORE_MISSING);
    $finalquiz = $DB->get_record('course_modules', [
        'course' => $course->id,
        'idnumber' => 'UDO-ENG-A1-Q-FINAL',
    ], 'id', IGNORE_MISSING);

    if ($finalpage && $finalprerequisites) {
        udo_english_a1_add_completion_restrictions((int)$finalpage->id, $finalprerequisites);
    }
    if ($finalquiz && $finalprerequisites) {
        udo_english_a1_add_completion_restrictions((int)$finalquiz->id, $finalprerequisites);
    }

    $newcriteria = udo_english_a1_ensure_open_task_completion_criteria($course, $assignmentcmids);
    $copyresult = udo_english_a1_refresh_existing_copy($course);
    rebuild_course_cache($course->id, true);

    return [
        'created' => $created,
        'legacySpeakingRetired' => $legacySpeakingRetired,
        'rubricscreated' => $rubricscreated,
        'assignments' => count($assignmentcmids),
        'newcriteria' => $newcriteria,
        'writing' => count($writingids),
        'speaking' => count($speakingids),
        'summarychanges' => $copyresult['summarychanges'],
        'pagesupdated' => $copyresult['pagesupdated'],
    ];
}
