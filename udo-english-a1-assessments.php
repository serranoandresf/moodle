<?php
// Build autocorrected assessments and progression for the Universidad del Oriente A1 pilot.
// The assessment questions are based on the current A1 curriculum and its practice objectives.
// Every quiz is unlimited-attempt, gives feedback after submission and records completion at its pass mark.

function udo_english_a1_question_sets(): array {
    return [
        1 => [
            ["Choose the best greeting at 9:00 a.m.", ["Good morning.", "Good night.", "Goodbye.", "See you yesterday."], 0, "Use Good morning in the morning."],
            ["You meet someone for the first time. What can you say?", ["Good night.", "Nice to meet you.", "Goodbye.", "See you yesterday."], 1, "Nice to meet you is used when you meet someone for the first time."],
            ["Complete: I ___ from Colombia.", ["is", "are", "am", "be"], 2, "Use am with I: I am."],
            ["Complete: She ___ a student.", ["am", "is", "are", "be"], 1, "Use is with he, she and it."],
            ["Complete: They ___ friends.", ["am", "is", "are", "be"], 2, "Use are with you, we and they."],
            ["Choose the correct pronoun for Daniel.", ["she", "he", "it", "we"], 1, "Daniel is referred to with he."],
            ["Complete: He is ___ engineer.", ["a", "an", "the", "some"], 1, "Use an before the vowel sound at the beginning of engineer."],
            ["Choose the correct negative sentence.", ["He not is a teacher.", "He doesn't a teacher.", "He isn't a teacher.", "He aren't a teacher."], 2, "Put not after the correct form of be: He is not / He isn't."],
            ["Choose the correct question.", ["You are from Chile?", "Do you are from Chile?", "Are you from Chile?", "Are from you Chile?"], 2, "With be, put the verb before the subject in a yes/no question."],
            ["Choose the correct way to say your age.", ["I have 25 years.", "I am 25 years old.", "I has 25.", "I do 25 years."], 1, "English uses be to express age: I am 25."],
            ["What does surname mean?", ["first name", "age", "family name", "city"], 2, "Surname means family name or apellido."],
            ["Which question asks for another person's name?", ["Where are you from?", "What is your name?", "How old are you?", "How are you?"], 1, "What is your name? asks for a person's name."]
        ],
        2 => [
            ["What does mother mean?", ["madre", "hermana", "hija", "abuela"], 0, "Mother means madre."],
            ["What does brother mean?", ["padre", "hermano", "esposo", "abuelo"], 1, "Brother means hermano."],
            ["Complete: My parents ___ at home.", ["is", "am", "are", "be"], 2, "Parents is plural, so use are."],
            ["Anna and Leo are married. ___ children are small.", ["His", "Her", "Their", "My"], 2, "Use their for something that belongs to two or more people."],
            ["Tom is here. This is ___ sister.", ["her", "his", "their", "our"], 1, "His means de él."],
            ["Complete: She ___ two sisters.", ["have", "has", "haves", "having"], 1, "Use has with he, she and it."],
            ["Complete: My parents ___ a big house.", ["has", "have", "is", "does"], 1, "Use have with plural subjects."],
            ["What is the plural of child?", ["childs", "childes", "children", "childrens"], 2, "Child has the irregular plural children."],
            ["Complete: He is ___ engineer.", ["a", "an", "some", "the"], 1, "Use an before a vowel sound."],
            ["What does Maria's mother mean?", ["the mother of Maria", "Maria is a mother", "the mother and Maria", "Maria's friend"], 0, "The possessive 's shows that the mother belongs to or is related to Maria."],
            ["Read: Emma has one brother, Jack. How many brothers does Emma have?", ["one", "two", "three", "not stated"], 0, "The text says: I have one brother, Jack."],
            ["Read: Jack has two children called Lily and Max. What are their names?", ["Emma and Jack", "Lily and Max", "Rosa and Luis", "not stated"], 1, "The text names the children Lily and Max."]
        ],
        3 => [
            ["Choose the correct form: She ___ at seven.", ["get up", "gets up", "getting up", "get ups"], 1, "With he, she and it, the present simple normally takes -s."],
            ["Complete: I ___ work on Sunday.", ["doesn't", "don't", "not", "no"], 1, "Use don't with I, you, we and they."],
            ["Complete the question: ___ she study at night?", ["Do", "Does", "Is", "Are"], 1, "Use does to form present simple questions with she."],
            ["Complete: He ___ in a bank.", ["work", "working", "works", "is work"], 2, "With he, add -s to the present simple verb."],
            ["What is 8:30 in words?", ["quarter past eight", "half past eight", "quarter to nine", "eight o'clock"], 1, "Half past eight means 8:30."],
            ["Choose the correct preposition: ___ Monday.", ["in", "at", "on", "by"], 2, "Use on with days of the week."],
            ["Choose the correct phrase.", ["at the morning", "in the morning", "on the morning", "for morning"], 1, "Use in the morning for this part of the day."],
            ["Complete: I get up ___ seven o'clock.", ["in", "on", "at", "to"], 2, "Use at with a specific time."],
            ["Read: Mia gets up at six thirty. What time does she get up?", ["6:00", "6:30", "7:00", "8:00"], 1, "The text says six thirty."],
            ["Read: Ben starts work at five and finishes at one. When does he finish?", ["at 5:00", "at 9:00", "at 1:00", "at 4:00"], 2, "The passage says he finishes at one."],
            ["Choose the correct sentence.", ["He go to bed at nine.", "He goes to bed at nine.", "He going to bed at nine.", "He is go to bed at nine."], 1, "Use goes with he in the present simple."],
            ["Choose the correct negative sentence.", ["She doesn't works.", "She don't work.", "She doesn't work.", "She not work."], 2, "After doesn't, use the base form work, without -s."]
        ],
        4 => [
            ["Complete: I'd like ___ apple.", ["a", "an", "some", "many"], 1, "Use an before a vowel sound."],
            ["Complete: How ___ milk do you want?", ["many", "much", "few", "often"], 1, "Use how much with uncountable nouns such as milk."],
            ["Complete: Can I have ___ water, please?", ["a", "an", "some", "many"], 2, "Use some with an uncountable noun in this request."],
            ["Complete: How ___ apples do you have?", ["much", "many", "some", "any"], 1, "Use how many with countable plural nouns."],
            ["Which one is NOT a drink?", ["tea", "milk", "water", "cheese"], 3, "Cheese is food, not a drink."],
            ["Choose the correct question about a price.", ["How much is it?", "How many is it?", "How old is it?", "How is much it?"], 0, "How much is it? asks about a price."],
            ["Read: A coffee costs three dollars. How much is a coffee?", ["$2", "$3", "$5", "$7.50"], 1, "The menu says coffee costs three dollars."],
            ["Read: A cheese sandwich costs five dollars. How much is the sandwich?", ["$2", "$3", "$5", "$10"], 2, "The menu says a cheese sandwich is five dollars."],
            ["Choose the polite request.", ["Give me coffee.", "I want coffee now.", "Can I have a coffee, please?", "Coffee!"], 2, "Can I have… please? is a polite request."],
            ["Which expression is correct for bread?", ["a bread", "some bread", "many bread", "two bread"], 1, "Bread is uncountable in this example; use some bread."],
            ["How do you write 90 in English?", ["nineteen", "ninety", "nine", "ninth"], 1, "Ninety is 90; nineteen is 19."],
            ["Choose the correct sentence.", ["I'd like a coffee, please.", "I'd like an coffee, please.", "I'd like many coffee, please.", "I'd like coffees water, please."], 0, "Coffee is treated as a countable serving here, and coffee begins with a consonant sound."]
        ],
        5 => [
            ["Complete: ___ a park near here.", ["There are", "There is", "They is", "It are"], 1, "Use there is with a singular noun."],
            ["Complete: There ___ two banks in my street.", ["is", "am", "are", "be"], 2, "Use there are with a plural noun."],
            ["Choose the correct question.", ["Are there a hospital?", "Is there a hospital?", "There is a hospital?", "Does there a hospital?"], 1, "Use Is there with a singular place."],
            ["Put the words in the correct order: left / turn / the corner / at.", ["Turn left at the corner.", "At the corner left turn.", "Left at turn the corner.", "Turn at left the corner."], 0, "The imperative order is verb + direction + place."],
            ["What does next to mean?", ["detrás de", "al lado de", "enfrente de", "lejos de"], 1, "Next to means al lado de."],
            ["What does opposite mean?", ["entre", "cerca", "enfrente de", "dentro de"], 2, "Opposite means enfrente de."],
            ["Where do you take a train?", ["library", "bank", "hospital", "station"], 3, "A train leaves from a station."],
            ["Read: The library is next to the bank. Where is the library?", ["next to the bank", "behind the hospital", "inside the station", "between two parks"], 0, "The text says the library is next to the bank."],
            ["Read: The supermarket is between the park and the station. Where is it?", ["next to the bank", "between the park and the station", "opposite the library", "behind the hospital"], 1, "The sentence gives its position directly."],
            ["Choose the correct plural sentence.", ["There isn't any shops.", "There aren't any shops.", "There aren't a shop.", "There isn't two shops."], 1, "Use there aren't with a plural noun."],
            ["Which question asks for directions to the library?", ["How old is the library?", "How do I get to the library?", "What is your library?", "How many library?"], 1, "How do I get to…? asks how to reach a place."],
            ["Choose the correct direction.", ["Go straight.", "Go straightly.", "Goes straight.", "Going straight."], 0, "Use the base verb in an imperative: Go straight."]
        ],
        6 => [
            ["Complete: She ___ swim very well.", ["cans", "can", "can to", "is can"], 1, "Can does not take -s and is followed by the base verb."],
            ["Complete: I ___ drive. I don't have a licence.", ["can", "can't", "am", "don't can"], 1, "Use can't to express inability."],
            ["Complete: ___ you cook? Yes, I can.", ["Do", "Are", "Can", "Does"], 2, "Form a question by putting can before the subject."],
            ["Choose the correct sentence.", ["She likes swimming.", "She likes swim.", "She like swimming.", "She liking swim."], 0, "Use like + verb-ing in this unit."],
            ["Complete: I love ___ books.", ["read", "reads", "reading", "to reading"], 2, "Use love + verb-ing in this pattern."],
            ["What does invite mean?", ["invitar", "leer", "nadar", "cocinar"], 0, "Invite means invitar."],
            ["What does weekend mean?", ["día laboral", "fin de semana", "mañana", "vacaciones largas"], 1, "Weekend means fin de semana."],
            ["Read: Alex says, 'I can't sing, but I can dance.' What can't Alex do?", ["dance", "sing", "play football", "listen to music"], 1, "Alex says he can't sing."],
            ["Read: Sam invites Nina for a party on Saturday. Which day is the party?", ["Monday", "Wednesday", "Saturday", "Sunday"], 2, "The invitation says this Saturday."],
            ["Read: The movie starts at seven o'clock. What time does it start?", ["6:00", "6:30", "7:00", "8:00"], 2, "Seven o'clock is 7:00."],
            ["Choose the correct sentence.", ["She can to sing.", "She cans sing.", "She can sing.", "She is can sing."], 2, "After can, use the base form of the verb without to."],
            ["Which sentence is a polite invitation?", ["Come now!", "Do you want to watch a movie on Saturday?", "You watch movie.", "Movie Saturday you."], 1, "Do you want to…? is a natural way to invite someone."]
        ]
    ];
}

/** Escape text with Moodle 5.2's GIFT reserved-character rules. */
function udo_english_a1_gift_escape(string $text): string {
    $reserved = ['\\', '#', '=', '~', '{', '}', ':', "\n", "\r"];
    $escaped = ['\\\\', '\#', '\=', '\~', '\{', '\}', '\:', '\n', ''];
    return str_replace($reserved, $escaped, $text);
}

function udo_english_a1_to_gift(array $questions, string $prefix): string {
    $gift = "// UDO A1 autocorrected assessment\n";
    foreach ($questions as $index => $question) {
        [$stem, $options, $correct, $explanation] = $question;
        $type = $question[4] ?? 'multichoice';
        $questionname = $prefix . '_Q' . sprintf('%02d', $index + 1);
        $gift .= '::' . udo_english_a1_gift_escape($questionname) . ':: '
            . udo_english_a1_gift_escape((string)$stem) . ' {';
        $safeFeedback = udo_english_a1_gift_escape((string)$explanation);

        if ($type === 'shortanswer') {
            foreach (array_unique($options) as $answer) {
                $gift .= '=' . udo_english_a1_gift_escape((string)$answer) . '#' . $safeFeedback . ' ';
            }
        } else if ($type === 'truefalse') {
            $gift .= ($correct ? 'T' : 'F') . '#' . $safeFeedback . ' ';
        } else {
            foreach ($options as $optionindex => $option) {
                $marker = ($optionindex === $correct) ? '=' : '~';
                $gift .= $marker . udo_english_a1_gift_escape((string)$option) . '#' . $safeFeedback . ' ';
            }
        }

        $gift .= "}\n\n";
    }
    return $gift;
}
function udo_english_a1_build_one_quiz(stdClass $course, int $sectionnumber, string $idnumber,
        string $name, string $intro, array $questions, ?int $passmark, int $questionsperpage = 1): array {
    global $CFG, $DB, $USER;

    require_once($CFG->dirroot . '/course/modlib.php');
    require_once($CFG->dirroot . '/question/format.php');
    require_once($CFG->dirroot . '/question/format/gift/format.php');
    require_once($CFG->dirroot . '/mod/quiz/lib.php');
    require_once($CFG->dirroot . '/mod/quiz/locallib.php');
    require_once($CFG->libdir . '/gradelib.php');

    $module = $DB->get_record('modules', ['name' => 'quiz'], 'id', MUST_EXIST);
    $cm = $DB->get_record('course_modules', [
        'course' => $course->id,
        'idnumber' => $idnumber,
    ], '*', IGNORE_MISSING);

    if (!$cm) {
        $moduleinfo = (object)[
            'modulename' => 'quiz',
            'module' => (int)$module->id,
            'course' => (int)$course->id,
            'section' => $sectionnumber,
            'name' => $name,
            'intro' => $intro,
            'introformat' => FORMAT_HTML,
            'timeopen' => 0,
            'timeclose' => 0,
            'timelimit' => 0,
            'overduehandling' => 'autosubmit',
            'graceperiod' => 0,
            'attempts' => 0,
            'grademethod' => QUIZ_GRADEHIGHEST,
            'questionsperpage' => $questionsperpage,
            'navmethod' => QUIZ_NAVMETHOD_FREE,
            'shuffleanswers' => 1,
            'preferredbehaviour' => 'deferredfeedback',
            'canredoquestions' => 0,
            'attemptonlast' => 0,
            'grade' => 100,
            'quizpassword' => '',
            'subnet' => '',
            'delay1' => 0,
            'delay2' => 0,
            'browsersecurity' => '-',
            'showuserpicture' => 0,
            'decimalpoints' => 0,
            'questiondecimalpoints' => -1,
            'attemptduring' => 0,
            'correctnessduring' => 0,
            'marksduring' => 0,
            'specificfeedbackduring' => 0,
            'generalfeedbackduring' => 0,
            'rightanswerduring' => 0,
            'overallfeedbackduring' => 0,
            'attemptimmediately' => 1,
            'correctnessimmediately' => 1,
            'marksimmediately' => 1,
            'specificfeedbackimmediately' => 1,
            'generalfeedbackimmediately' => 1,
            'rightanswerimmediately' => 1,
            'overallfeedbackimmediately' => 1,
            'attemptopen' => 1,
            'correctnessopen' => 1,
            'marksopen' => 1,
            'specificfeedbackopen' => 1,
            'generalfeedbackopen' => 1,
            'rightansweropen' => 1,
            'overallfeedbackopen' => 1,
            'attemptclosed' => 1,
            'correctnessclosed' => 1,
            'marksclosed' => 1,
            'specificfeedbackclosed' => 1,
            'generalfeedbackclosed' => 1,
            'rightanswerclosed' => 1,
            'overallfeedbackclosed' => 1,
            'visible' => 1,
            'visibleoncoursepage' => 1,
            'cmidnumber' => $idnumber,
            'groupmode' => 0,
            'groupingid' => 0,
            'showdescription' => 0,
            'completion' => COMPLETION_TRACKING_AUTOMATIC,
            'completionview' => 0,
            'completionusegrade' => $passmark === null ? 0 : 1,
            'completiongradeitemnumber' => 0,
            'completionpassgrade' => $passmark === null ? 0 : 1,
            'completionminattempts' => $passmark === null ? 1 : 0,
            'completionattemptsexhausted' => 0,
            'completionexpected' => 0,
            'completionunlocked' => 1,
        ];

        $previoususer = $USER;
        $USER = get_admin();
        try {
            $created = add_moduleinfo($moduleinfo, $course);
        } finally {
            $USER = $previoususer;
        }
        $cm = get_coursemodule_from_id('quiz', $created->coursemodule, 0, false, MUST_EXIST);
    }

    $quiz = $DB->get_record('quiz', ['id' => $cm->instance], '*', MUST_EXIST);
    // Module settings, grade thresholds and completion state are historical
    // evidence too: do not rewrite them merely because a quiz has no attempt row.
    $historicalattempts = $DB->count_records('quiz_attempts', ['quiz' => $quiz->id]);
    $gradeitem = grade_item::fetch([
        'itemtype' => 'mod',
        'itemmodule' => 'quiz',
        'iteminstance' => (int)$quiz->id,
        'itemnumber' => 0,
    ]);
    if (!$gradeitem) {
        throw new coding_exception('Missing grade item for assessment ' . $idnumber . '.');
    }
    $historicalevidence = $historicalattempts > 0
        || $DB->record_exists('course_modules_completion', ['coursemoduleid' => (int)$cm->id])
        || $DB->record_exists('course_completions', ['course' => (int)$course->id])
        || $DB->record_exists_select(
            'grade_grades',
            'itemid = :itemid AND (finalgrade IS NOT NULL OR rawgrade IS NOT NULL)',
            ['itemid' => (int)$gradeitem->id]
        );
    if (!$historicalevidence) {
        $minimumattempts = $passmark === null ? 1 : 0;
        if ((int)$quiz->completionminattempts !== $minimumattempts) {
            $quiz->completionminattempts = $minimumattempts;
            $quiz->completionattemptsexhausted = 0;
        }
        if ((int)$quiz->questionsperpage !== $questionsperpage) {
            $quiz->questionsperpage = $questionsperpage;
        }
        $DB->update_record('quiz', $quiz);
    } else {
        mtrace('udo: HOLD REVIEW — quiz attempt/pagination/completion/grade policy preserved because historical evidence exists: ' . $idnumber);
    }
    $quiz->cmid = (int)$cm->id;
    $context = context_module::instance($cm->id);
    $category = question_get_default_category($context->id, true);
    // Moodle 5.x stores category ownership on question_bank_entries, not question.category.
    $existingquestions = $DB->count_records_sql(
        "SELECT COUNT(1)
           FROM {question} q
           JOIN {question_versions} qv ON qv.questionid = q.id
           JOIN {question_bank_entries} qbe ON qbe.id = qv.questionbankentryid
          WHERE qbe.questioncategoryid = :categoryid
            AND qv.version = 1
            AND q.qtype IN ('multichoice', 'shortanswer', 'truefalse')",
        ['categoryid' => $category->id]
    );
    $expectedquestions = count($questions);

    if ($existingquestions === 0) {
        if ($historicalevidence) {
            throw new coding_exception(
                'Assessment ' . $idnumber . ' has historical evidence but its source category is empty. '
                . 'No questions were imported; a versioned recovery is required.'
            );
        }
        $giftpath = $CFG->tempdir . '/udo-a1-' . $quiz->id . '-' . $idnumber . '.gift';
        $giftcontent = udo_english_a1_to_gift($questions, $idnumber);
        if (file_put_contents($giftpath, $giftcontent, LOCK_EX) === false) {
            throw new moodle_exception('cannotwritefile', 'error', '', $giftpath);
        }

        $qformat = new qformat_gift();
        $qformat->displayprogress = false;
        $qformat->setCategory($category);
        $questioncontexts = new \core_question\local\bank\question_edit_contexts($context);
        $qformat->setContexts($questioncontexts->having_one_edit_tab_cap('import'));
        $qformat->setCourse($course);
        $qformat->setFilename($giftpath);
        $qformat->setRealfilename(basename($giftpath));
        $qformat->setMatchgrades('error');
        $qformat->setCatfromfile(false);
        $qformat->setContextfromfile(false);
        $qformat->setStoponerror(true);

        $previoususer = $USER;
        $USER = get_admin();
        try {
            if (!$qformat->importpreprocess() || !$qformat->importprocess() || !$qformat->importpostprocess()) {
                throw new moodle_exception('cannotimport', 'question');
            }
        } finally {
            $USER = $previoususer;
            @unlink($giftpath);
        }
    }

    // Select only the exact source names for this quiz. A non-empty category is
    // not proof that it contains this version of the source bank.
    $expectednames = [];
    foreach (array_keys($questions) as $index) {
        $expectednames[] = $idnumber . '_Q' . sprintf('%02d', $index + 1);
    }
    if (!$expectednames) {
        throw new coding_exception('Assessment question source is empty for ' . $idnumber . '.');
    }
    [$namesql, $nameparams] = $DB->get_in_or_equal($expectednames, SQL_PARAMS_NAMED, 'questionname');
    $questionrecords = $DB->get_records_sql(
        "SELECT q.*, qbe.id AS bankentryid
           FROM {question} q
           JOIN {question_versions} qv ON qv.questionid = q.id
           JOIN {question_bank_entries} qbe ON qbe.id = qv.questionbankentryid
          WHERE qbe.questioncategoryid = :categoryid
            AND qv.version = 1
            AND q.qtype IN ('multichoice', 'shortanswer', 'truefalse')
            AND q.name $namesql
       ORDER BY q.name ASC",
        ['categoryid' => $category->id] + $nameparams
    );

    $foundnames = array_map(
        static fn(stdClass $record): string => (string)$record->name,
        array_values($questionrecords)
    );
    $sortedexpected = $expectednames;
    sort($sortedexpected);
    sort($foundnames);
    if ($foundnames !== $sortedexpected) {
        throw new coding_exception(
            'Question bank source mismatch for ' . $idnumber . ': expected '
            . count($expectednames) . ' exact version-1 question names, found '
            . count($foundnames) . '. Existing banks are preserved; a versioned migration is required.'
        );
    }

    // This builder intentionally uses the initial source version only. Detect
    // later versions through the stable bank-entry IDs, even if a later version
    // has been renamed since the original source was imported.
    $bankentryids = array_values(array_unique(array_map(
        static fn(stdClass $record): int => (int)$record->bankentryid,
        array_values($questionrecords)
    )));
    [$entrysql, $entryparams] = $DB->get_in_or_equal($bankentryids, SQL_PARAMS_NAMED, 'bankentry');
    $newerversioncount = $DB->count_records_sql(
        "SELECT COUNT(1)
           FROM {question_versions} qv
          WHERE qv.questionbankentryid $entrysql
            AND qv.version > 1",
        $entryparams
    );
    if ($newerversioncount > 0) {
        throw new coding_exception(
            'Question bank has later versions for ' . $idnumber
            . '; a controlled version migration is required before rebuilding.'
        );
    }

    // Inspect current slot references before making any changes. A quiz with
    // historical attempts may be reused only when its exact source-name/version
    // set already matches; new questions are never appended to a used assessment.
    $slotquery = "SELECT slot.id AS slotid, q.name, qv.version
                    FROM {quiz_slots} slot
                    JOIN {question_references} qr ON qr.itemid = slot.id
                    JOIN {question_bank_entries} qbe ON qbe.id = qr.questionbankentryid
                    JOIN (
                        SELECT questionbankentryid, MAX(version) AS latestusableversion
                          FROM {question_versions}
                         WHERE status <> :draftstatus
                      GROUP BY questionbankentryid
                    ) latestversions ON latestversions.questionbankentryid = qbe.id
                    JOIN {question_versions} qv
                      ON qv.questionbankentryid = qbe.id
                     AND (qv.version = qr.version OR (qr.version IS NULL AND qv.version = latestversions.latestusableversion))
                    JOIN {question} q ON q.id = qv.questionid
                   WHERE slot.quizid = :quizid
                     AND qr.component = :component
                     AND qr.questionarea = :questionarea
                     AND qr.usingcontextid = :contextid
                ORDER BY slot.slot";
    $slotparams = [
        'draftstatus' => 'draft',
        'quizid' => $quiz->id,
        'component' => 'mod_quiz',
        'questionarea' => 'slot',
        'contextid' => $context->id,
    ];
    $existingquizslotcount = $DB->count_records('quiz_slots', ['quizid' => $quiz->id]);
    $existingquizslots = $DB->get_records_sql($slotquery, $slotparams);
    if (count($existingquizslots) !== $existingquizslotcount) {
        throw new coding_exception(
            'Quiz ' . $idnumber . ' contains a slot without a standard question reference; manual review is required.'
        );
    }

    $existingnames = [];
    foreach ($existingquizslots as $slotrecord) {
        $name = (string)$slotrecord->name;
        if ((int)$slotrecord->version !== 1 || !in_array($name, $expectednames, true)) {
            throw new coding_exception(
                'Quiz ' . $idnumber . ' has a slot outside the expected version-1 source bank; no slots were changed.'
            );
        }
        $existingnames[] = $name;
    }
    $sortedexisting = $existingnames;
    sort($sortedexisting);
    if (count($sortedexisting) !== count(array_unique($sortedexisting))) {
        throw new coding_exception('Quiz ' . $idnumber . ' has duplicate source names in its slots.');
    }
    $historicalattempts = $DB->count_records('quiz_attempts', ['quiz' => $quiz->id]);
    $expectedexistingprefix = array_slice($expectednames, 0, count($existingnames));
    if ($existingnames !== $expectedexistingprefix) {
        throw new coding_exception(
            'Quiz ' . $idnumber . ' has an existing slot order that differs from the source blueprint. '
            . 'A versioned migration is required; no historical slots were changed.'
        );
    }
    if ($historicalevidence && $existingnames !== $expectednames) {
        throw new coding_exception(
            'Quiz ' . $idnumber . ' has historical activity with a slot sequence that differs from the current source blueprint. '
            . 'A versioned migration is required; no historical slots were changed.'
        );
    }

    foreach ($questionrecords as $questionrecord) {
        quiz_add_quiz_question($questionrecord->id, $quiz, 0);
    }

    // Verify the exact referenced source set after attaching missing items to an
    // unused quiz. A used quiz must already have matched above.
    $persistedquizslots = $DB->get_records_sql($slotquery, $slotparams);
    $persistednames = array_map(
        static fn(stdClass $record): string => (string)$record->name,
        array_values($persistedquizslots)
    );
    if (count($persistedquizslots) !== $expectedquestions
            || $persistednames !== $expectednames) {
        throw new coding_exception(
            'Quiz slot/source mismatch for ' . $idnumber . ': expected '
            . $expectedquestions . ' exact question references, found ' . count($persistedquizslots)
            . '. Historical slots were not deleted.'
        );
    }

    if (!$historicalevidence) {
        // Recalculate quiz sumgrades and pass/completion only for unused activities.
        \mod_quiz\quiz_settings::create($quiz->id)->get_grade_calculator()->recompute_quiz_sumgrades();
        $gradeitem = grade_item::fetch([
            'itemtype' => 'mod',
            'itemmodule' => 'quiz',
            'iteminstance' => $quiz->id,
            'itemnumber' => 0,
        ]);
        if (!$gradeitem) {
            throw new coding_exception('Missing grade item after quiz question setup for ' . $idnumber . '.');
        }
        $gradeitem->gradepass = $passmark ?? 0;
        $gradeitem->update($passmark === null ? 'UDO A1 attempt-based completion' : 'UDO A1 unit pass mark');

        $DB->set_field('course_modules', 'completion', COMPLETION_TRACKING_AUTOMATIC, ['id' => $cm->id]);
        $DB->set_field('course_modules', 'completiongradeitemnumber', $passmark === null ? null : 0, ['id' => $cm->id]);
        $DB->set_field('course_modules', 'completionpassgrade', $passmark === null ? 0 : 1, ['id' => $cm->id]);
    } else {
        $actualcompletion = $DB->get_record('course_modules', ['id' => (int)$cm->id],
            'completion,completiongradeitemnumber,completionpassgrade', MUST_EXIST);
        $expectedcompletionitem = $passmark === null ? null : 0;
        $expectedcompletionpass = $passmark === null ? 0 : 1;
        if (abs((float)$gradeitem->gradepass - (float)($passmark ?? 0)) > 0.001
                || (int)$actualcompletion->completion !== COMPLETION_TRACKING_AUTOMATIC
                || (string)$actualcompletion->completiongradeitemnumber !== (string)$expectedcompletionitem
                || (int)$actualcompletion->completionpassgrade !== $expectedcompletionpass
                || (int)$quiz->completionminattempts !== ($passmark === null ? 1 : 0)
                || (int)$quiz->questionsperpage !== $questionsperpage) {
            mtrace('udo: HOLD REVIEW — existing quiz grade/pass/completion policy differs from the current curriculum source and was preserved: ' . $idnumber);
        }
    }
    rebuild_course_cache($course->id, true);

    return [
        'cmid' => (int)$cm->id,
        'quizid' => (int)$quiz->id,
        'categoryid' => (int)$category->id,
        'questions' => count($questionrecords),
        'expected' => $expectedquestions,
        'passmark' => $passmark,
    ];
}

function udo_english_a1_apply_completion_restriction(int $cmid, array $requiredcmids): void {
    global $CFG, $DB;

    $cm = $DB->get_record('course_modules', ['id' => $cmid], '*', MUST_EXIST);
    $modulename = $DB->get_field('modules', 'name', ['id' => (int)$cm->module], MUST_EXIST);
    $conditions = [];
    foreach ($requiredcmids as $requiredcmid) {
        $conditions[] = [
            'type' => 'completion',
            'cm' => (int)$requiredcmid,
            'e' => 1,
        ];
    }
    if (!$conditions) {
        return;
    }
    $availability = [
        'op' => '&',
        'c' => $conditions,
        'showc' => array_fill(0, count($conditions), true),
    ];
    $availabilityjson = json_encode($availability);

    // Availability controls are learner-facing policy too. Do not retrofit a
    // prerequisite chain onto an activity/course with historical learner evidence.
    $historicalevidence = $DB->record_exists('course_modules_completion', ['coursemoduleid' => $cmid])
        || $DB->record_exists('course_completions', ['course' => (int)$cm->course]);
    if ($modulename === 'quiz') {
        $historicalevidence = $historicalevidence
            || $DB->record_exists('quiz_attempts', ['quiz' => (int)$cm->instance]);
    } else if ($modulename === 'assign') {
        $historicalevidence = $historicalevidence
            || $DB->record_exists('assign_submission', ['assignment' => (int)$cm->instance])
            || $DB->record_exists('assign_grades', ['assignment' => (int)$cm->instance]);
        if (!$historicalevidence) {
            require_once($CFG->dirroot . '/grade/grading/lib.php');
            $manager = get_grading_manager(context_module::instance($cmid), 'mod_assign', 'submissions');
            $controller = $manager->get_controller('rubric');
            $historicalevidence = $controller && $controller->has_active_instances();
        }
    }
    $gradeitem = $DB->get_record('grade_items', [
        'itemtype' => 'mod',
        'itemmodule' => $modulename,
        'iteminstance' => (int)$cm->instance,
        'itemnumber' => 0,
    ], 'id', IGNORE_MISSING);
    if ($gradeitem) {
        $historicalevidence = $historicalevidence || $DB->record_exists_select(
            'grade_grades',
            'itemid = :itemid AND (rawgrade IS NOT NULL OR finalgrade IS NOT NULL)',
            ['itemid' => (int)$gradeitem->id]
        );
    }

    if ($historicalevidence) {
        if ((string)$cm->availability !== (string)$availabilityjson) {
            mtrace('udo: HOLD REVIEW — existing availability prerequisites preserved for historical activity; cmid=' . $cmid . '.');
        }
        return;
    }
    $DB->set_field('course_modules', 'availability', $availabilityjson, ['id' => $cmid]);
}

function udo_english_a1_ensure_course_completion(stdClass $course, array $quizcmids): void {
    global $CFG, $DB;

    require_once($CFG->dirroot . '/completion/criteria/completion_criteria_activity.php');
    require_once($CFG->dirroot . '/completion/completion_aggregation.php');

    $quizcmids = array_values(array_unique(array_map('intval', $quizcmids)));
    if (count($quizcmids) !== 7) {
        throw new \coding_exception('A1 course completion expects six unit quizzes and one final quiz.');
    }

    $createdcriteria = 0;
    foreach ($quizcmids as $cmid) {
        $cm = $DB->get_record('course_modules', [
            'id' => $cmid,
            'course' => $course->id,
        ], 'id, module, completion, completiongradeitemnumber, completionpassgrade', IGNORE_MISSING);

        if (!$cm) {
            throw new \coding_exception('Missing A1 quiz activity for course completion: ' . $cmid);
        }

        if ((int)$cm->completion !== COMPLETION_TRACKING_AUTOMATIC
                || (int)$cm->completionpassgrade !== 1) {
            // Fail closed: a course is never marked complete unless its assessments
            // have automatic grade-based completion enabled.
            throw new \coding_exception('A1 quiz does not have pass-grade completion enabled: ' . $cmid);
        }

        $criterion = completion_criteria_activity::fetch([
            'course' => $course->id,
            'moduleinstance' => $cmid,
        ]);

        if (!$criterion) {
            $criterion = new completion_criteria_activity();
            $criterion->course = $course->id;
            $criterion->module = 'quiz';
            $criterion->moduleinstance = $cmid;
            $criterion->insert();
            $createdcriteria++;
        }
    }

    // All seven passed quizzes are required. This reports course progress only;
    // it is not a CEFR attainment decision or a certificate of competence.
    $aggregationdata = [
        'course' => $course->id,
        'criteriatype' => null,
    ];
    $overall = new completion_aggregation($aggregationdata);
    $overall->setMethod(COMPLETION_AGGREGATION_ALL);
    $overall->save();

    $aggregationdata['criteriatype'] = COMPLETION_CRITERIA_TYPE_ACTIVITY;
    $activityaggregation = new completion_aggregation($aggregationdata);
    $activityaggregation->setMethod(COMPLETION_AGGREGATION_ALL);
    $activityaggregation->save();

    mtrace('udo: A1 course completion criteria ensured; seven graded quiz activities required; new criteria='
        . $createdcriteria . '; finalization is formative only, not certification.');
}

function udo_english_build_a1_assessments(stdClass $course): void {
    global $CFG, $DB, $USER;

    require_once($CFG->dirroot . '/course/lib.php');
    require_once($CFG->dirroot . '/lib/gradelib.php');
    require_once($CFG->dirroot . '/mod/quiz/lib.php');
    require_once($CFG->dirroot . '/mod/quiz/locallib.php');

    $course = get_course($course->id);
    $allquestions = udo_english_a1_question_sets();
    $quizcmids = [];
    $previoususer = $USER;
    $USER = get_admin();

    try {
        foreach ($allquestions as $unit => $questions) {
            $quizinfo = udo_english_a1_build_one_quiz(
                $course,
                $unit,
                'UDO-ENG-A1-Q-U' . sprintf('%02d', $unit),
                'Evaluación autocorregible — Unidad ' . $unit,
                '<p>Responde las 12 preguntas después de estudiar la lección. Tienes intentos ilimitados. Moodle te mostrará la retroalimentación al terminar. Necesitas al menos 70% para completar esta actividad y desbloquear la siguiente unidad.</p>',
                $questions,
                70
            );
            $quizcmids[$unit] = $quizinfo['cmid'];
            mtrace('udo: A1 unit ' . $unit . ' assessment ready; questions=' . $quizinfo['questions']
                . '; expected=' . $quizinfo['expected'] . '; pass=' . $quizinfo['passmark'] . '%.');
        }

        $finalquestions = [];
        foreach ($allquestions as $unit => $questions) {
            foreach (array_slice($questions, 0, 3) as $question) {
                $finalquestions[] = $question;
            }
        }
        $finalquestions[] = [
            "Choose the correct question to ask about a person's origin.",
            ["How old are you?", "Where are you from?", "What is your name?", "How are you?"],
            1,
            "Where are you from? asks about a person's place of origin."
        ];
        $finalquestions[] = [
            "Choose the correct sentence.",
            ["There are a park near here.", "She can to swim.", "I am a student.", "He don't work."],
            2,
            "I am a student uses the correct subject, verb be and article."
        ];

        $finalinfo = udo_english_a1_build_one_quiz(
            $course,
            7,
            'UDO-ENG-A1-Q-FINAL',
            'Prueba integradora A1 — 20 preguntas',
            '<p>Prueba integradora del nivel A1. Incluye preguntas de las seis unidades. Tienes intentos ilimitados para estudiar y consolidar los contenidos. La referencia curricular es 75% para superar el nivel. Esta prueba es formativa y no equivale a una certificación externa.</p>',
            $finalquestions,
            75
        );

        // Lock each new unit until the previous unit assessment has been passed.
        for ($unit = 2; $unit <= 6; $unit++) {
            $pageid = 'UDO-ENG-A1-U' . sprintf('%02d', $unit);
            $pagecm = $DB->get_record('course_modules', [
                'course' => $course->id,
                'idnumber' => $pageid,
            ], 'id', IGNORE_MISSING);
            if ($pagecm) {
                udo_english_a1_apply_completion_restriction((int)$pagecm->id, [$quizcmids[$unit - 1]]);
            }
            udo_english_a1_apply_completion_restriction($quizcmids[$unit], [$quizcmids[$unit - 1]]);
        }

        $closingpage = $DB->get_record('course_modules', [
            'course' => $course->id,
            'idnumber' => 'UDO-ENG-A1-CHECK',
        ], 'id', IGNORE_MISSING);
        if ($closingpage) {
            udo_english_a1_apply_completion_restriction((int)$closingpage->id, [$quizcmids[6]]);
        }
        udo_english_a1_apply_completion_restriction((int)$finalinfo['cmid'], array_values($quizcmids));

        rebuild_course_cache($course->id, true);
        mtrace('udo: A1 final assessment ready; questions=' . $finalinfo['questions']
            . '; expected=' . $finalinfo['expected'] . '; pass=' . $finalinfo['passmark'] . '%.');
        mtrace('udo: A1 progression configured; each unit requires 70%; final level check requires 75%.');
        udo_english_a1_ensure_course_completion(
            $course,
            array_merge(array_values($quizcmids), [(int)$finalinfo['cmid']])
        );
    } finally {
        $USER = $previoususer;
    }
}

