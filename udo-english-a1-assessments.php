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

function udo_english_a1_to_gift(array $questions, string $prefix): string {
    $gift = "// UDO A1 autocorrected assessment\n";
    foreach ($questions as $index => $question) {
        [$stem, $options, $correct, $explanation] = $question;
        $type = $question[4] ?? 'multichoice';
        $gift .= '::' . $prefix . '_Q' . sprintf('%02d', $index + 1) . ':: ' . $stem . ' {';

        if ($type === 'shortanswer') {
            foreach (array_unique($options) as $answer) {
                $gift .= '=' . $answer . '#' . $explanation . ' ';
            }
        } else if ($type === 'truefalse') {
            $gift .= ($correct ? 'T' : 'F') . '#' . $explanation . ' ';
        } else {
            foreach ($options as $optionindex => $option) {
                $marker = ($optionindex === $correct) ? '=' : '~';
                $gift .= $marker . $option . '#' . $explanation . ' ';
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
    // Module-specific completion rules are stored on {quiz}, not {course_modules}.
    $minimumattempts = $passmark === null ? 1 : 0;
    if ((int)$quiz->completionminattempts !== $minimumattempts) {
        $quiz->completionminattempts = $minimumattempts;
        $quiz->completionattemptsexhausted = 0;
        $DB->update_record('quiz', $quiz);
    }
    if ((int)$quiz->questionsperpage !== $questionsperpage) {
        $quiz->questionsperpage = $questionsperpage;
        $DB->update_record('quiz', $quiz);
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

    $questionrecords = $DB->get_records_sql(
        "SELECT q.*
           FROM {question} q
           JOIN {question_versions} qv ON qv.questionid = q.id
           JOIN {question_bank_entries} qbe ON qbe.id = qv.questionbankentryid
          WHERE qbe.questioncategoryid = :categoryid
            AND qv.version = 1
            AND q.qtype IN ('multichoice', 'shortanswer', 'truefalse')
       ORDER BY q.name ASC",
        ['categoryid' => $category->id]
    );

    foreach ($questionrecords as $questionrecord) {
        quiz_add_quiz_question($questionrecord->id, $quiz, 0);
    }

    // Set the quiz total and pass grade after attaching the bank questions.
    \mod_quiz\quiz_settings::create($quiz->id)->get_grade_calculator()->recompute_quiz_sumgrades();
    $gradeitem = grade_item::fetch([
        'itemtype' => 'mod',
        'itemmodule' => 'quiz',
        'iteminstance' => $quiz->id,
        'itemnumber' => 0,
    ]);
    if ($gradeitem) {
        $gradeitem->gradepass = $passmark ?? 0;
        $gradeitem->update($passmark === null ? 'UDO A1 attempt-based completion' : 'UDO A1 unit pass mark');
    }

    // Moodle activity completion now requires the defined pass grade.
    $DB->set_field('course_modules', 'completion', COMPLETION_TRACKING_AUTOMATIC, ['id' => $cm->id]);
    
    $DB->set_field('course_modules', 'completiongradeitemnumber', $passmark === null ? null : 0, ['id' => $cm->id]);
    $DB->set_field('course_modules', 'completionpassgrade', $passmark === null ? 0 : 1, ['id' => $cm->id]);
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
    global $DB;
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
    $DB->set_field('course_modules', 'availability', json_encode($availability), ['id' => $cmid]);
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

/**
 * Source-aligned written assessment package for A1.2 — Family and People.
 * The source contains 50 MCQ + 10 short-answer practice items and 20 objective final items.
 * This is supplemental to the six 12-item A1 unit quizzes; it does not replace them.
 */
function udo_english_a1_a12_question_sets(): array {
    return [
        'practice' => [
            ['My mother and father are my ___.', ['parents', 'cousins', 'children'], 0, 'Parents means mother and father.'],
            ['Your mother’s sister is your ___.', ['aunt', 'niece', 'daughter'], 0, 'Your mother’s sister is your aunt.'],
            ['Your uncle’s child is your ___.', ['cousin', 'grandmother', 'husband'], 0, 'A cousin is the child of your aunt or uncle.'],
            ['The plural of child is ___.', ['childs', 'children', 'childes'], 1, 'Child has an irregular plural: children.'],
            ['The plural of sister is ___.', ['sisteres', 'sisters', 'sisteries'], 1, 'Most nouns add -s.'],
            ['Which word means “esposo”?', ['husband', 'nephew', 'parent'], 0, 'Husband means esposo.'],
            ['Which word means “primo / prima”?', ['cousin', 'aunt', 'wife'], 0, 'Cousin is used for both masculine and feminine.'],
            ['One child; two ___.', ['child', 'childrens', 'children'], 2, 'Children is already plural; do not add -s.'],
            ['I love ___ family.', ['my', 'me', 'I'], 0, 'My is the possessive adjective used with I.'],
            ['Daniel has a sister. ___ sister is kind.', ['Her', 'His', 'Their'], 1, 'Daniel is referred to as he; his means belonging to him.'],
            ['Lucía has two brothers. ___ brothers are students.', ['Her', 'His', 'Our'], 0, 'Lucía is she; her is the possessive adjective.'],
            ['My parents love ___ grandchildren.', ['their', 'his', 'its'], 0, 'Parents is plural; their refers to them.'],
            ['We live with ___ grandmother.', ['our', 'your', 'their'], 0, 'We pairs with our.'],
            ['You and your sister: ___ family is large.', ['your', 'his', 'her'], 0, 'Your can refer to one person or more than one.'],
            ['The dog is with ___ owner.', ['its', 'their', 'our'], 0, 'Its is the possessive form for it.'],
            ['Choose the correct sentence.', ['She have one brother.', 'She has one brother.', 'She haves one brother.'], 1, 'Use has with he, she or it in affirmative sentences.'],
            ['I ___ two cousins.', ['has', 'have', 'haves'], 1, 'Use have with I.'],
            ['They ___ three children.', ['have', 'has', 'is'], 0, 'Use have with they.'],
            ['My brother ___ a new job.', ['have', 'has', 'are'], 1, 'My brother = he; use has.'],
            ['She doesn’t ___ a sister.', ['has', 'have', 'having'], 1, 'After doesn’t, use the base form have.'],
            ['___ you have any brothers?', ['Does', 'Do', 'Are'], 1, 'Use do with you in questions with have.'],
            ['Does your father ___ a sister?', ['has', 'have', 'is'], 1, 'After does, use have, not has.'],
            ['Choose the correct short answer: Does she have children? (yes)', ['Yes, she does.', 'Yes, she has.', 'Yes, she do.'], 0, 'The short answer repeats does.'],
            ['Choose the correct short answer: Do they have a car? (no)', ['No, they don’t.', 'No, they doesn’t.', 'No, they aren’t.'], 0, 'Use don’t with they.'],
            ['Which question asks about the number of brothers?', ['How old are your brothers?', 'How many brothers do you have?', 'Who are your brothers?'], 1, 'How many asks for a number.'],
            ['Ana’s brother means ___.', ['the brother of Ana', 'Ana is a brother', 'Ana and her brother'], 0, 'Apostrophe + s can show possession or relationship.'],
            ['Choose the correct phrase: the house of my parents.', ['my parents house', 'my parents’ house', 'my parentss’ house'], 1, 'For a plural owner ending in -s, add the apostrophe after s.'],
            ['“She’s my sister” means ___.', ['She is my sister.', 'Her sister.', 'She has my sister.'], 0, 'She’s is a contraction of she is.'],
            ['“Her sister” means ___.', ['She is sister.', 'The sister belonging to her.', 'She has a sister.'], 1, 'Her is a possessive adjective before a noun.'],
            ['My grandparents ___ very friendly.', ['is', 'are', 'am'], 1, 'Grandparents is plural; use are.'],
            ['My sister is ___.', ['friendly', 'friendlies', 'a friendly'], 0, 'An adjective after be does not take plural -s.'],
            ['Choose the correct phrase.', ['a kind person', 'a person kind', 'a kindness person'], 0, 'An adjective normally comes before a noun.'],
            ['My two ___ are at home.', ['child', 'childs', 'children'], 2, 'Children is the irregular plural.'],
            ['There are four ___ in the photo.', ['people', 'personses', 'peoples'], 0, 'People is the usual plural of person.'],
            ['My ___ is 70 years old.', ['grandmother', 'grandparents', 'cousins'], 0, 'A singular subject takes is.'],
            ['My brothers ___ students.', ['is', 'are', 'has'], 1, 'Brothers is plural; use are.'],
            ['Choose the correct question.', ['Is your mother kind?', 'Does your mother kind?', 'Are your mother kind?'], 0, 'Kind is an adjective; use be.'],
            ['Choose the correct question about possession.', ['Is your sister have a son?', 'Does your sister have a son?', 'Do your sister has a son?'], 1, 'Does + singular subject + have.'],
            ['Read: “Nora has one brother and two sisters.” How many sisters does Nora have?', ['one', 'two', 'three'], 1, 'The profile says two sisters.'],
            ['Read: “Ben is married to Luis. They have a daughter.” Who has a daughter?', ['Ben and Luis', 'only Ben', 'their teacher'], 0, 'They refers to Ben and Luis together.'],
            ['The plural of family is ___.', ['familys', 'families', 'familyes'], 1, 'Consonant + y changes to -ies: family/families.'],
            ['The plural of woman is ___.', ['womans', 'women', 'womanes'], 1, 'Woman has an irregular plural: women.'],
            ['My uncle’s wife is my ___.', ['aunt', 'niece', 'daughter'], 0, 'The wife of your uncle is your aunt.'],
            ['Choose the correct sentence.', ['My parents is kind.', 'My parents are kind.', 'My parents am kind.'], 1, 'Parents is a plural subject, so use are.'],
            ['Which sentence is correct?', ['Does your brother has a child?', 'Do your brother have a child?', 'Does your brother have a child?'], 2, 'Does + your brother + base verb have.'],
            ['“Our” refers to ___.', ['I', 'we', 'he'], 1, 'We pairs with our.'],
            ['Choose the correct phrase: one aunt and one uncle.', ['an aunt and an uncle', 'a aunt and a uncle', 'aunt and uncle one'], 0, 'Both aunt and uncle begin with vowel sounds.'],
            ['Which is correct?', ['two cousin', 'two cousins', 'two cousinies'], 1, 'Plural countable nouns need plural form after two.'],
            ['How do you ask who a person is?', ['Who is she?', 'Who she is?', 'Who does she?'], 0, 'Question word + be + subject.'],
            ['Choose the best answer: “Do you have any brothers?”', ['Yes, I do.', 'Yes, I am.', 'Yes, I have.'], 0, 'The question uses do, so the short answer uses do.'],
            ['Complete: My mother and father are my ___.', ['parents'], 0, 'parents is plural for mother and father.', 'shortanswer'],
            ['Complete: She ___ two sisters.', ['has'], 0, 'Use has with she.', 'shortanswer'],
            ['Complete: They ___ a small family.', ['have'], 0, 'Use have with they.', 'shortanswer'],
            ['Complete: Does he ___ a brother?', ['have'], 0, 'After does, use have.', 'shortanswer'],
            ['Complete: I love ___ family.', ['my'], 0, 'I pairs with my.', 'shortanswer'],
            ['Write the plural of child.', ['children'], 0, 'This plural is irregular.', 'shortanswer'],
            ['Write the plural of family.', ['families'], 0, 'Consonant + y changes to -ies.', 'shortanswer'],
            ['Complete: ___ you have a sister?', ['Do'], 0, 'Use do with you for questions with have.', 'shortanswer'],
            ['Complete: Ana___ brother is Tom.', ['Ana’s', 'Ana\'s'], 0, 'Use apostrophe + s after the singular name Ana.', 'shortanswer'],
            ['Complete: My brothers ___ friendly.', ['are'], 0, 'Brothers is a plural subject, so use are.', 'shortanswer'],
        ],
        'final' => [
            ['My father and mother are my ___.', ['parents', 'cousins', 'children'], 0, 'Parents means mother and father.'],
            ['Your father’s brother is your ___.', ['uncle', 'nephew', 'grandson'], 0, 'Your father’s brother is your uncle.'],
            ['The plural of person is usually ___.', ['personses', 'people', 'peoples'], 1, 'People is the usual plural in everyday English.'],
            ['My sister and I live with ___ parents.', ['our', 'their', 'his'], 0, 'My sister and I = we; possessive adjective our.'],
            ['David has a daughter. ___ daughter is five.', ['His', 'Her', 'Their'], 0, 'David is he; use his.'],
            ['She ___ three cousins.', ['have', 'has', 'haves'], 1, 'Use has with she.'],
            ['We don’t ___ any children.', ['has', 'have', 'having'], 1, 'After don’t, use have.'],
            ['___ your aunt have a son?', ['Do', 'Does', 'Is'], 1, 'Aunt is she; use does.'],
            ['Choose the correct short answer: Do they have a car? (yes)', ['Yes, they do.', 'Yes, they are.', 'Yes, they have.'], 0, 'The correct short answer is Yes, they do.'],
            ['The name of the brother of Maria: ___.', ['Maria brother', 'Maria’s brother', 'Marias brother'], 1, 'A singular owner takes apostrophe + s.'],
            ['My parents ___ very helpful.', ['is', 'are', 'has'], 1, 'Parents is plural; use are.'],
            ['Choose the correct sentence.', ['My cousin is friendly.', 'My cousin friendly is.', 'My cousin are friendly.'], 0, 'Use subject + be + adjective.'],
            ['There are three ___ in the picture.', ['child', 'childrens', 'children'], 2, 'Children is already plural.'],
            ['Choose the correct form: two ___.', ['families', 'familys', 'familyes'], 0, 'Family changes to families.'],
            ['Which question asks about the number of sisters?', ['Who are your sisters?', 'How many sisters do you have?', 'How old are your sisters?'], 1, 'How many asks for a number.'],
            ['Choose the correct question.', ['Does your mother have a brother?', 'Do your mother has a brother?', 'Is your mother have a brother?'], 0, 'Does + singular subject + have.'],
            ['Read: “Alex and Priya have two sons. Their sons are nine and twelve.” How many children do they have?', ['one', 'two', 'twelve'], 1, 'They have two sons.'],
            ['Read: “Mila’s grandmother lives in Quito.” Where does the grandmother live?', ['Lima', 'Quito', 'Bogotá'], 1, 'The text says Quito.'],
            ['“He’s my cousin” means ___.', ['He is my cousin.', 'His cousin.', 'He has cousin.'], 0, 'He’s is a contraction of he is.'],
            ['Choose the polite and clear question.', ['Who this?', 'Who is this?', 'Who does this?'], 1, 'Question word + be + subject.'],
        ],
    ];
}

function udo_english_a1_build_a12_assessments(stdClass $course): array {
    global $DB, $USER;

    if (!function_exists('udo_english_a1_build_one_quiz')) {
        throw new coding_exception('The shared Moodle quiz builder is not loaded for A1.2.');
    }

    $sets = udo_english_a1_a12_question_sets();
    $specs = [
        'practice' => [
            'idnumber' => 'UDO-ENG-A1-A12-Q-PRACTICE',
            'name' => 'A1.2 — Banco de práctica (50 preguntas + 10 respuestas breves)',
            'intro' => '<p>Práctica formativa de la unidad A1.2. Contiene 50 preguntas de selección múltiple y 10 respuestas breves. Puedes realizar varios intentos y revisar la retroalimentación. Este cuestionario no sustituye la evaluación final ni certifica por sí solo el nivel A1.</p>',
            'passmark' => null,
            'perpage' => 5,
        ],
        'final' => [
            'idnumber' => 'UDO-ENG-A1-A12-Q-FINAL',
            'name' => 'A1.2 — Evaluación objetiva final (20 preguntas)',
            'intro' => '<p>Evaluación objetiva escrita de la unidad Family and People. La referencia provisional de pilotaje es 80/100 (16 de 20). Se permiten nuevos intentos para estudiar y demostrar el aprendizaje. Esta prueba cubre contenidos escritos y no mide por sí sola Listening, Speaking ni el dominio integral del nivel A1. Los umbrales requieren calibración y aprobación académica.</p>',
            'passmark' => 80,
            'perpage' => 5,
        ],
    ];

    $previoususer = $USER;
    $USER = get_admin();
    $results = [];
    try {
        foreach ($specs as $key => $spec) {
            $questions = $sets[$key];
            $existingcm = $DB->get_record('course_modules', [
                'course' => $course->id,
                'idnumber' => $spec['idnumber'],
            ], 'id,instance', IGNORE_MISSING);

            if ($existingcm) {
                // Never rebuild a quiz that may already contain attempts. Inspect it and fail closed.
                $existingquiz = $DB->get_record('quiz', ['id' => $existingcm->instance], 'id', MUST_EXIST);
                $actual = (int)$DB->count_records('quiz_slots', ['quizid' => $existingquiz->id]);
                if ($actual !== count($questions)) {
                    throw new coding_exception(
                        'A1.2 quiz ' . $spec['idnumber'] . ' has ' . $actual
                        . ' questions; expected ' . count($questions)
                        . '. Existing attempts and slots were not changed.'
                    );
                }
                $results[$key] = ['cmid' => (int)$existingcm->id, 'questions' => $actual, 'created' => false];
                continue;
            }

            $built = udo_english_a1_build_one_quiz(
                $course,
                2,
                $spec['idnumber'],
                $spec['name'],
                $spec['intro'],
                $questions,
                $spec['passmark'],
                $spec['perpage']
            );
            if ((int)$built['questions'] !== count($questions)) {
                throw new coding_exception(
                    'A1.2 quiz ' . $spec['idnumber'] . ' imported '
                    . $built['questions'] . ' questions; expected ' . count($questions)
                    . '. Do not publish this activity until the question bank is repaired.'
                );
            }
            $results[$key] = ['cmid' => (int)$built['cmid'], 'questions' => (int)$built['questions'], 'created' => true];
            mtrace('udo: A1.2 ' . $key . ' quiz ready; questions=' . $built['questions']
                . '; pass=' . ($spec['passmark'] === null ? 'attempt recorded' : $spec['passmark'] . '%') . '.');
        }
    } finally {
        $USER = $previoususer;
    }

    rebuild_course_cache($course->id, true);
    return $results;
}

/**
 * Source-aligned written assessment package for A1.3 — My day.
 * The practice bank contains 50 multiple-choice and 10 short-answer items.
 * The 20-item objective quiz is supplementary and does not change level gates.
 */
function udo_english_a1_a13_question_sets(): array {
    return [
        'practice' => [
            ["What does wake up mean?", ["stop sleeping", "leave home", "go to bed"], 0, "Wake up means to stop sleeping."],
            ["What does get up mean?", ["leave your bed", "start work", "have lunch"], 0, "Get up means to leave your bed."],
            ["What does get dressed mean?", ["put on your clothes", "brush your teeth", "prepare dinner"], 0, "Get dressed means to put on your clothes."],
            ["Which phrase means desayunar?", ["have breakfast", "have lunch", "go to bed"], 0, "Have breakfast means desayunar."],
            ["Which phrase means irse a dormir?", ["go to bed", "get home", "get up"], 0, "Go to bed means to go to sleep."],
            ["Choose the correct meaning of leave home.", ["salir de casa", "llegar a casa", "limpiar la casa"], 0, "Leave home means to go out from your home."],
            ["If you finish work at five, you stop working at ___.", ["5:00", "6:00", "7:00"], 0, "Finish means to stop an activity."],
            ["What does every day mean?", ["todos los días", "una vez al mes", "los domingos"], 0, "Every day means each day."],
            ["On weekdays usually refers to ___.", ["Monday to Friday", "Saturday and Sunday", "only Sunday"], 0, "Weekdays are the usual working or school days."],
            ["Choose the correct preposition: I start work ___ 8:00.", ["at", "on", "in"], 0, "Use at with an exact time."],
            ["Choose the correct preposition: We study English ___ Monday.", ["on", "at", "in"], 0, "Use on with days of the week."],
            ["Choose the correct expression: I read ___ the evening.", ["in", "on", "at"], 0, "Use in with parts of the day such as the evening."],
            ["6:15 is ___.", ["quarter past six", "quarter to six", "half past six"], 0, "Quarter past means 15 minutes after the hour."],
            ["6:30 is ___.", ["half past six", "quarter past six", "quarter to seven"], 0, "Half past means 30 minutes after the hour."],
            ["6:45 is ___.", ["quarter to seven", "quarter past seven", "half past six"], 0, "Quarter to seven means 15 minutes before seven."],
            ["Complete: I ___ up at six.", ["get", "gets", "getting"], 0, "Use the base form with I."],
            ["Complete: We ___ English every day.", ["study", "studies", "studying"], 0, "Use the base form with we."],
            ["Complete: They ___ lunch at noon.", ["have", "has", "having"], 0, "Use have with they."],
            ["Complete: You ___ work at nine.", ["start", "starts", "starting"], 0, "Use the base form with you."],
            ["Choose the correct sentence.", ["I work in the morning.", "I works in the morning.", "I working in the morning."], 0, "The present simple uses the base form with I."],
            ["Complete: My sister ___ up at seven.", ["gets", "get", "getting"], 0, "Add -s to the verb with a singular third-person subject."],
            ["Complete: He ___ television after dinner.", ["watches", "watch", "watching"], 0, "Add -es to verbs ending in -ch."],
            ["Complete: Ana ___ English at night.", ["studies", "study", "studys"], 0, "Change consonant + y to -ies."],
            ["Complete: My father ___ to work by bus.", ["goes", "go", "gos"], 0, "Go changes to goes with he or she."],
            ["Complete: My brother ___ breakfast at home.", ["has", "have", "haves"], 0, "Have changes to has with he or she."],
            ["Choose the correct sentence.", ["I don't work on Sunday.", "I doesn't work on Sunday.", "I not work on Sunday."], 0, "Use don't with I, you, we and they."],
            ["Choose the correct sentence.", ["She doesn't study at night.", "She don't study at night.", "She doesn't studies at night."], 0, "Use doesn't with she and keep the main verb in its base form."],
            ["Complete: They ___ watch television in the morning.", ["don't", "doesn't", "isn't"], 0, "Use don't with they."],
            ["After doesn't, the main verb is in the ___.", ["base form", "third-person form", "past form"], 0, "Doesn't already marks the third person."],
            ["Which sentence is correct?", ["He doesn't work late.", "He doesn't works late.", "He don't works late."], 0, "Use doesn't + base verb."],
            ["Choose the correct question.", ["Do you study English?", "Does you study English?", "Are you study English?"], 0, "Use do with you."],
            ["Choose the correct question.", ["Does she get up early?", "Do she get up early?", "Does she gets up early?"], 0, "Use does with she and the base form get."],
            ["Choose the correct short answer: Does he work here? (yes)", ["Yes, he does.", "Yes, he do.", "Yes, he is."], 0, "The short answer repeats does."],
            ["Choose the correct short answer: Do they study on Friday? (no)", ["No, they don't.", "No, they doesn't.", "No, they aren't."], 0, "The short answer repeats do."],
            ["Which question asks for an exact hour?", ["What time do you start?", "How often do you start?", "Where do you start?"], 0, "What time asks for a specific time."],
            ["Which question asks about frequency?", ["How often do you exercise?", "What time do you exercise?", "Where do you exercise?"], 0, "How often asks how frequently something happens."],
            ["Choose the correct expression.", ["once a week", "one time in week", "one a week times"], 0, "Once a week means one time each week."],
            ["Choose the correct expression.", ["twice a month", "two time month", "twice in month every"], 0, "Twice a month means two times each month."],
            ["Choose the correct word order.", ["I usually study at night.", "I study usually at night.", "Usually I am study at night."], 0, "Frequency adverbs usually go before the main verb."],
            ["Choose the correct sentence with be.", ["She is always busy.", "She always is busy.", "She busy is always."], 0, "With be, the frequency adverb usually follows the verb."],
            ["What does never mean?", ["nunca", "a menudo", "normalmente"], 0, "Never means at no time."],
            ["What does sometimes mean?", ["a veces", "siempre", "nunca"], 0, "Sometimes means on some occasions."],
            ["Choose the correct sequence word for primero.", ["first", "then", "finally"], 0, "First introduces the first activity."],
            ["Choose the correct sequence word for luego.", ["then", "never", "usually"], 0, "Then introduces the next activity."],
            ["Choose the correct sequence word for finalmente.", ["finally", "first", "often"], 0, "Finally introduces the last activity."],
            ["Mia gets up at 6:30 and has breakfast at 7:00. What does she do first?", ["She gets up.", "She has breakfast.", "She starts work."], 0, "The dialogue says she gets up at 6:30."],
            ["Mia starts work at eight. What time does she start?", ["8:00", "7:00", "6:30"], 0, "She says: I start work at eight."],
            ["Does Mia work on Saturday?", ["No, she doesn't.", "Yes, she does.", "The dialogue does not say."], 0, "Mia says she does not work on Saturday."],
            ["Where does Mia's brother work?", ["in a hotel", "in a school", "in a library"], 0, "The dialogue says her brother works in a hotel."],
            ["Choose the correct routine sentence.", ["He goes to bed at ten.", "He go to bed at ten.", "He going to bed at ten."], 0, "Use goes with he."],
            ["Complete: I ___ (get up) at six.", ["get up"], 0, "Use the base form with I.", "shortanswer"],
            ["Complete: She ___ (study) English every day.", ["studies"], 0, "Change consonant + y to -ies.", "shortanswer"],
            ["Complete: They ___ breakfast at seven.", ["have"], 0, "Use have with they.", "shortanswer"],
            ["Complete: He ___ (watch) television after dinner.", ["watches"], 0, "Add -es to watch.", "shortanswer"],
            ["Complete: We ___ work on Sundays.", ["don't"], 0, "Use don't with we.", "shortanswer"],
            ["Complete: ___ your sister work on Saturday?", ["Does"], 0, "Use does with your sister.", "shortanswer"],
            ["Complete: What time ___ you start work?", ["do"], 0, "Use do with you.", "shortanswer"],
            ["Complete: My class begins ___ 8:00.", ["at"], 0, "Use at with an exact time.", "shortanswer"],
            ["Complete: We study English ___ Monday.", ["on"], 0, "Use on with a day.", "shortanswer"],
            ["Complete: First I wake up. ___ I have breakfast.", ["Then"], 0, "Then introduces the next action.", "shortanswer"],
        ],
        'final' => [
            ["What does get dressed mean?", ["put on your clothes", "leave your home", "go to sleep"], 0, "Get dressed means to put on your clothes."],
            ["Complete: I ___ home at seven.", ["leave", "leaves", "leaving"], 0, "Use the base form with I."],
            ["Complete: My friends ___ English after dinner.", ["study", "studies", "studying"], 0, "Use the base form with my friends."],
            ["Complete: She ___ books before bed.", ["reads", "read", "reading"], 0, "Add -s with she."],
            ["Complete: My father ___ to work at eight.", ["goes", "go", "going"], 0, "Go changes to goes with he."],
            ["Choose the correct negative.", ["He doesn't work on Sunday.", "He don't work on Sunday.", "He doesn't works on Sunday."], 0, "Use doesn't + base verb with he."],
            ["Choose the correct negative.", ["They don't get up late.", "They doesn't get up late.", "They don't gets up late."], 0, "Use don't + base verb with they."],
            ["After doesn't, choose the correct verb form.", ["work", "works", "working"], 0, "The main verb stays in the base form."],
            ["Choose the correct question.", ["Does your brother study English?", "Do your brother study English?", "Does your brother studies English?"], 0, "Use does with a singular third-person subject."],
            ["Choose the correct short answer: Do you work on Friday? (yes)", ["Yes, I do.", "Yes, I does.", "Yes, I am."], 0, "The short answer repeats do."],
            ["Which question asks for an exact time?", ["What time does the class start?", "How often does the class start?", "Where does the class start?"], 0, "What time asks for an exact hour."],
            ["Which question asks how frequently someone exercises?", ["How often do you exercise?", "What time do you exercise?", "When do you exercise today?"], 0, "How often asks about frequency."],
            ["Choose the correct preposition: The meeting starts ___ 9:00.", ["at", "on", "in"], 0, "Use at with an exact time."],
            ["Choose the correct preposition: I visit my aunt ___ Friday.", ["on", "at", "in"], 0, "Use on with a day."],
            ["Choose the correct expression: She reads ___ the morning.", ["in", "on", "at"], 0, "Use in with parts of the day."],
            ["7:30 is ___.", ["half past seven", "quarter to seven", "quarter past seven"], 0, "Half past seven means 7:30."],
            ["Choose the correct frequency sentence.", ["I usually walk to work.", "I walk usually to work.", "I usually walking to work."], 0, "The adverb usually goes before the main verb."],
            ["Which word introduces the last activity in a routine?", ["finally", "first", "then"], 0, "Finally signals the last step."],
            ["Read: Rosa's shift starts at eight and finishes at four. When does she finish?", ["at four", "at eight", "at six"], 0, "The reading says she finishes at four."],
            ["Read: Rosa doesn't study on Tuesday because she visits her grandmother. Why doesn't she study?", ["She visits her grandmother.", "She works on Sunday.", "She gets up at six."], 0, "The text gives her visit as the reason."],
        ],
    ];
}

/**
 * Ensure the A1.3 supplementary quizzes without rebuilding any existing attempts.
 * These quizzes do not alter the existing A1 level completion criteria.
 */
function udo_english_a1_build_a13_assessments(stdClass $course): array {
    global $DB, $USER;

    if (!function_exists('udo_english_a1_build_one_quiz')) {
        throw new coding_exception('The shared Moodle quiz builder is not loaded for A1.3.');
    }

    $sets = udo_english_a1_a13_question_sets();
    $specs = [
        'practice' => [
            'idnumber' => 'UDO-ENG-A1-A13-Q-PRACTICE',
            'name' => 'A1.3 — Banco de práctica (50 preguntas + 10 respuestas breves)',
            'intro' => '<p>Práctica formativa de la unidad My day. Incluye 50 preguntas de selección múltiple y 10 respuestas breves sobre rutinas, presente simple, preguntas, horas y frecuencia. No sustituye la evaluación integral del nivel A1.</p>',
            'passmark' => null,
            'perpage' => 5,
        ],
        'final' => [
            'idnumber' => 'UDO-ENG-A1-A13-Q-FINAL',
            'name' => 'A1.3 — Evaluación objetiva complementaria (20 preguntas)',
            'intro' => '<p>Evaluación escrita complementaria de la unidad My day. La referencia provisional de pilotaje es 80/100 (16 de 20). Esta prueba no mide por sí sola Listening, Speaking ni el dominio integral del nivel A1. Los umbrales requieren calibración y aprobación académica.</p>',
            'passmark' => 80,
            'perpage' => 5,
        ],
    ];

    $previoususer = $USER;
    $USER = get_admin();
    $results = [];
    try {
        foreach ($specs as $key => $spec) {
            $questions = $sets[$key];
            $existingcm = $DB->get_record('course_modules', [
                'course' => $course->id,
                'idnumber' => $spec['idnumber'],
            ], 'id,instance', IGNORE_MISSING);

            if ($existingcm) {
                // Never rebuild a quiz that may contain real student attempts.
                $existingquiz = $DB->get_record('quiz', ['id' => $existingcm->instance], 'id', MUST_EXIST);
                $actual = (int)$DB->count_records('quiz_slots', ['quizid' => $existingquiz->id]);
                if ($actual !== count($questions)) {
                    throw new coding_exception(
                        'A1.3 quiz ' . $spec['idnumber'] . ' has ' . $actual
                        . ' questions; expected ' . count($questions)
                        . '. Existing attempts and slots were not changed.'
                    );
                }
                $results[$key] = ['cmid' => (int)$existingcm->id, 'questions' => $actual, 'created' => false];
                continue;
            }

            $built = udo_english_a1_build_one_quiz(
                $course,
                3,
                $spec['idnumber'],
                $spec['name'],
                $spec['intro'],
                $questions,
                $spec['passmark'],
                $spec['perpage']
            );
            if ((int)$built['questions'] !== count($questions)) {
                throw new coding_exception(
                    'A1.3 quiz ' . $spec['idnumber'] . ' imported '
                    . $built['questions'] . ' questions; expected ' . count($questions)
                    . '. Do not publish this activity until the question bank is repaired.'
                );
            }
            $results[$key] = ['cmid' => (int)$built['cmid'], 'questions' => (int)$built['questions'], 'created' => true];
            mtrace('udo: A1.3 ' . $key . ' quiz ready; questions=' . $built['questions']
                . '; pass=' . ($spec['passmark'] === null ? 'attempt recorded' : $spec['passmark'] . '%') . '.');
        }
    } finally {
        $USER = $previoususer;
    }

    rebuild_course_cache($course->id, true);
    return $results;
}

/**
 * Source-aligned written assessment package for A1.4 — Food and shopping.
 * The practice bank contains 50 multiple-choice and 10 short-answer items.
 * The final objective quiz is supplementary and does not change level gates.
 */
function udo_english_a1_a14_question_sets(): array {
    return [
        'practice' => [
            ["Which word is a fruit?", ["apple", "carrot", "chicken"], 0, "An apple is a fruit."],
            ["Which word is a vegetable?", ["potato", "banana", "cheese"], 0, "A potato is a vegetable."],
            ["Which word is a drink?", ["water", "bread", "rice"], 0, "Water is a drink."],
            ["Which meal do people usually eat in the morning?", ["breakfast", "dinner", "lunch"], 0, "Breakfast is the morning meal."],
            ["What does snack mean?", ["a small amount of food between meals", "the evening meal", "a drink only"], 0, "A snack is a small amount of food between meals."],
            ["Which adjective means picante?", ["spicy", "sweet", "cold"], 0, "Spicy means picante."],
            ["Which adjective means dulce?", ["sweet", "salty", "fresh"], 0, "Sweet means dulce."],
            ["Choose the correct countable singular phrase.", ["one egg", "one eggs", "some egg"], 0, "Egg is countable: one egg."],
            ["Choose the correct plural.", ["two bananas", "two banana", "two bananes"], 0, "Add -s to banana to make the plural bananas."],
            ["Which noun is usually uncountable in this unit?", ["rice", "apple", "sandwich"], 0, "Rice is usually uncountable in this use."],
            ["Which noun is usually uncountable in this unit?", ["milk", "egg", "tomato"], 0, "Milk is uncountable in this use."],
            ["Choose the correct phrase.", ["some bread", "a bread", "many bread"], 0, "Bread is uncountable here; use some bread."],
            ["Choose the correct container phrase.", ["a glass of water", "a water of glass", "a glass waters"], 0, "A glass of water names one container of water."],
            ["Choose the correct portion phrase.", ["two slices of bread", "two breads of slice", "two slice bread"], 0, "Use slices to count portions of bread."],
            ["Complete: I have ___ apple.", ["an", "a", "some"], 0, "Use an before the vowel sound in apple."],
            ["Complete: She wants ___ banana.", ["a", "an", "some"], 0, "Use a before the consonant sound in banana."],
            ["Complete: Can I have ___ water, please?", ["some", "a", "an"], 0, "Use some with an uncountable noun in this request."],
            ["Complete: There are ___ oranges in the bag.", ["some", "an", "a"], 0, "Use some with plural countable nouns."],
            ["How ___ apples do you need?", ["many", "much", "old"], 0, "Use how many with countable plural nouns."],
            ["How ___ milk do you want?", ["much", "many", "often"], 0, "Use how much with uncountable nouns."],
            ["Choose the correct question about eggs.", ["How many eggs do you want?", "How much eggs do you want?", "How often eggs do you want?"], 0, "Eggs are countable, so use how many."],
            ["Choose the correct question about rice.", ["How much rice do you want?", "How many rice do you want?", "How old rice do you want?"], 0, "Rice is uncountable, so use how much."],
            ["Choose the correct question about one sandwich price.", ["How much is the sandwich?", "How many is the sandwich?", "How much are the sandwich?"], 0, "Use How much is it? for the price of one item."],
            ["Choose the correct question about two apples' price.", ["How much are the apples?", "How much is the apples?", "How many are the apples?"], 0, "Use are with the plural noun apples."],
            ["Choose the polite request.", ["Can I have some water, please?", "Give water now.", "Water for me."], 0, "Can I have… please? is a polite request."],
            ["Complete: I'd ___ a sandwich, please.", ["like", "likes", "liking"], 0, "The expression is I'd like."],
            ["What does Anything else? mean in a café?", ["Would you like something more?", "What is your name?", "Where do you live?"], 0, "The server asks if the customer wants another item."],
            ["What does Here you are mean when serving a customer?", ["This is the item or payment.", "The café is closed.", "The price is too high."], 0, "Here you are is said when giving something to someone."],
            ["Choose the correct reply to Thank you.", ["You're welcome.", "Good morning yesterday.", "How much?"], 0, "You're welcome is a polite reply to Thank you."],
            ["Choose the correct spelling of 13.", ["thirteen", "thirty", "three"], 0, "Thirteen is 13."],
            ["Choose the correct spelling of 30.", ["thirty", "thirteen", "three"], 0, "Thirty is 30."],
            ["Choose the correct spelling of 15.", ["fifteen", "fifty", "five"], 0, "Fifteen is 15."],
            ["Choose the correct spelling of 50.", ["fifty", "fifteen", "five"], 0, "Fifty is 50."],
            ["In the Café Sol menu, how much is coffee?", ["three dollars", "two dollars", "five dollars"], 0, "The Café Sol menu says coffee costs three dollars."],
            ["In the Café Sol menu, how much is tea?", ["two dollars", "three dollars", "five dollars"], 0, "The Café Sol menu says tea costs two dollars."],
            ["In the Café Sol menu, how much is a cheese sandwich?", ["five dollars", "three dollars", "free"], 0, "The Café Sol menu says a cheese sandwich costs five dollars."],
            ["In the Café Sol menu, what is free?", ["water", "coffee", "a sandwich"], 0, "The Café Sol menu says water is free."],
            ["A coffee costs $3 and a sandwich costs $5. Water is free. What is the total?", ["eight dollars", "seven dollars fifty", "ten dollars"], 0, "Three plus five is eight; free water adds no cost."],
            ["In The Green Café reading, what time does the café open?", ["seven in the morning", "nine at night", "twelve at noon"], 0, "The reading says the café opens at seven in the morning."],
            ["In The Green Café reading, how much is a cup of coffee?", ["three dollars", "two dollars", "five dollars"], 0, "The reading says a cup of coffee costs three dollars."],
            ["In The Green Café reading, how much is the soup?", ["four dollars fifty", "three dollars", "five dollars"], 0, "The reading says soup costs four dollars fifty."],
            ["In The Green Café reading, when is the café busy?", ["on Saturdays", "on Mondays only", "every night"], 0, "The reading says the café is busy on Saturdays."],
            ["Which phrase is correct for an uncountable drink?", ["some apple juice", "an apple juice", "many apple juice"], 0, "Apple juice is uncountable in this general expression."],
            ["Which phrase is correct for one serving of coffee?", ["a cup of coffee", "a coffee of cup", "some cup coffees"], 0, "A cup of coffee counts the container or serving."],
            ["Choose the correct sentence.", ["Can I have a tea, please?", "Can I have an tea, please?", "Can I have many tea, please?"], 0, "A tea can mean one serving; use a before the consonant sound."],
            ["Choose the correct sentence.", ["There are some apples.", "There is some apples.", "There are an apples."], 0, "Use there are with the plural noun apples."],
            ["Which menu question is polite?", ["Can I see the menu, please?", "Give menu.", "Menu now."], 0, "Can I… please? is a polite request."],
            ["Complete: I ___ some rice for lunch.", ["have", "has", "having"], 0, "Use have with I."],
            ["Complete: Can I have ___ eggs, please?", ["some", "an", "a"], 0, "Use some with plural countable nouns in this request."],
            ["Complete: How much ___ the apples?", ["are", "is", "am"], 0, "Apples is plural, so use are."],
            ["Complete: The coffee is three dollars and the tea is two dollars. The total is ___ dollars.", ["five"], 0, "Three plus two is five.", "shortanswer"],
            ["Complete: One apple; two ___.", ["apples"], 0, "Add -s to make the regular plural.", "shortanswer"],
            ["Complete: I would like ___ egg, please.", ["an"], 0, "Use an before egg.", "shortanswer"],
            ["Complete: Can I have ___ water, please?", ["some"], 0, "Use some with uncountable water.", "shortanswer"],
            ["Complete: How ___ bananas do you need?", ["many"], 0, "Use how many with countable plural nouns.", "shortanswer"],
            ["Complete: How ___ milk do you want?", ["much"], 0, "Use how much with uncountable nouns.", "shortanswer"],
            ["Complete: Thank you. — You're ___.", ["welcome"], 0, "You're welcome is a polite response.", "shortanswer"],
            ["Write 30 in English.", ["thirty"], 0, "Thirty is the correct spelling of 30.", "shortanswer"],
            ["Complete: I'd ___ a sandwich, please.", ["like"], 0, "The expression is I'd like.", "shortanswer"],
            ["Complete: The water is ___. It costs nothing.", ["free"], 0, "Free means that there is no cost.", "shortanswer"],
        ],
        'final' => [
            ["Which word is a vegetable?", ["carrot", "banana", "milk"], 0, "A carrot is a vegetable."],
            ["Which meal is usually eaten in the evening?", ["dinner", "breakfast", "snack"], 0, "Dinner is the evening meal."],
            ["Choose the correct phrase.", ["some rice", "a rice", "many rice"], 0, "Rice is uncountable in this use."],
            ["Choose the correct phrase.", ["an apple", "a apple", "some apple"], 0, "Use an before the vowel sound in apple."],
            ["Choose the correct phrase.", ["a sandwich", "an sandwich", "some sandwich"], 0, "Use a before the consonant sound in sandwich."],
            ["Complete: Can I have ___ juice, please?", ["some", "a", "an"], 0, "Use some with an uncountable noun."],
            ["How ___ eggs do we need?", ["many", "much", "old"], 0, "Use how many with countable plural nouns."],
            ["How ___ bread do you want?", ["much", "many", "often"], 0, "Use how much with uncountable nouns."],
            ["Choose the correct price question.", ["How much is the tea?", "How many is the tea?", "How much the tea is?"], 0, "Use How much is…? to ask for a price."],
            ["Choose the polite request.", ["I'd like a coffee, please.", "Coffee now.", "Give me coffee."], 0, "I'd like… please is a polite request."],
            ["What does Anything else? ask?", ["Do you want another item?", "Where is the café?", "What time is it?"], 0, "The server asks whether the customer wants more."],
            ["How much is the cheese sandwich on the Café Sol menu?", ["five dollars", "three dollars", "free"], 0, "The menu lists the sandwich at five dollars."],
            ["What is free on the Café Sol menu?", ["water", "tea", "coffee"], 0, "Water is free on the menu."],
            ["A coffee costs $3, a sandwich costs $5 and water is free. What is the total?", ["eight dollars", "seven dollars fifty", "nine dollars"], 0, "Three plus five plus zero equals eight."],
            ["Which number is thirty?", ["30", "13", "15"], 0, "Thirty is 30; thirteen is 13."],
            ["In The Green Café reading, how much is a cheese sandwich?", ["five dollars", "three dollars", "two dollars"], 0, "The reading says a cheese sandwich costs five dollars."],
            ["In The Green Café reading, when is the café busy?", ["on Saturdays", "on Sundays only", "on Tuesday mornings"], 0, "The reading says the café is busy on Saturdays."],
            ["Which sentence is correct?", ["There are some apples.", "There is some apples.", "There are an apples."], 0, "Use there are with a plural countable noun."],
            ["Choose the correct phrase for one serving of water.", ["a glass of water", "a water of glass", "a glass waters"], 0, "A glass of water counts the container."],
            ["Choose the correct reply to Thank you.", ["You're welcome.", "How many?", "Good night yesterday."], 0, "You're welcome is the natural polite response."],
        ],
    ];
}

/**
 * Ensure the A1.4 supplementary quizzes without rebuilding any existing attempts.
 * These quizzes do not alter the existing A1 level completion criteria.
 */
function udo_english_a1_build_a14_assessments(stdClass $course): array {
    global $DB, $USER;

    if (!function_exists('udo_english_a1_build_one_quiz')) {
        throw new coding_exception('The shared Moodle quiz builder is not loaded for A1.4.');
    }

    $sets = udo_english_a1_a14_question_sets();
    $specs = [
        'practice' => [
            'idnumber' => 'UDO-ENG-A1-A14-Q-PRACTICE',
            'name' => 'A1.4 — Banco de práctica (50 preguntas + 10 respuestas breves)',
            'intro' => '<p>Práctica formativa de Food and shopping. Incluye 50 preguntas de selección múltiple y 10 respuestas breves sobre alimentos, bebidas, cantidades, peticiones corteses, números y precios. No sustituye la evaluación integral del nivel A1.</p>',
            'passmark' => null,
            'perpage' => 5,
        ],
        'final' => [
            'idnumber' => 'UDO-ENG-A1-A14-Q-FINAL',
            'name' => 'A1.4 — Evaluación objetiva complementaria (20 preguntas)',
            'intro' => '<p>Evaluación escrita complementaria de Food and shopping. La referencia provisional de pilotaje es 80/100 (16 de 20). Esta prueba no mide por sí sola Listening, Speaking ni el dominio integral del nivel A1. Los umbrales requieren calibración y aprobación académica.</p>',
            'passmark' => 80,
            'perpage' => 5,
        ],
    ];

    $previoususer = $USER;
    $USER = get_admin();
    $results = [];
    try {
        foreach ($specs as $key => $spec) {
            $questions = $sets[$key];
            $existingcm = $DB->get_record('course_modules', [
                'course' => $course->id,
                'idnumber' => $spec['idnumber'],
            ], 'id,instance', IGNORE_MISSING);

            if ($existingcm) {
                // Never rebuild a quiz that may contain real student attempts.
                $existingquiz = $DB->get_record('quiz', ['id' => $existingcm->instance], 'id', MUST_EXIST);
                $actual = (int)$DB->count_records('quiz_slots', ['quizid' => $existingquiz->id]);
                if ($actual !== count($questions)) {
                    throw new coding_exception(
                        'A1.4 quiz ' . $spec['idnumber'] . ' has ' . $actual
                        . ' questions; expected ' . count($questions)
                        . '. Existing attempts and slots were not changed.'
                    );
                }
                $results[$key] = ['cmid' => (int)$existingcm->id, 'questions' => $actual, 'created' => false];
                continue;
            }

            $built = udo_english_a1_build_one_quiz(
                $course,
                4,
                $spec['idnumber'],
                $spec['name'],
                $spec['intro'],
                $questions,
                $spec['passmark'],
                $spec['perpage']
            );
            if ((int)$built['questions'] !== count($questions)) {
                throw new coding_exception(
                    'A1.4 quiz ' . $spec['idnumber'] . ' imported '
                    . $built['questions'] . ' questions; expected ' . count($questions)
                    . '. Do not publish this activity until the question bank is repaired.'
                );
            }
            $results[$key] = ['cmid' => (int)$built['cmid'], 'questions' => (int)$built['questions'], 'created' => true];
            mtrace('udo: A1.4 ' . $key . ' quiz ready; questions=' . $built['questions']
                . '; pass=' . ($spec['passmark'] === null ? 'attempt recorded' : $spec['passmark'] . '%') . '.');
        }
    } finally {
        $USER = $previoususer;
    }

    rebuild_course_cache($course->id, true);
    return $results;
}

/**
 * Source-aligned written assessment package for A1.5 — Places and directions.
 * The practice bank contains 50 multiple-choice and 10 short-answer items.
 * The final objective quiz is supplementary and does not change level gates.
 */
function udo_english_a1_a15_question_sets(): array {
    return [
        'practice' => [
            ["Which place has books for people to read?", ["library", "bank", "station"], 0, "A library has books."],
            ["Which place is used for trains?", ["station", "supermarket", "clinic"], 0, "A train station is where trains arrive and leave."],
            ["Where can you buy food?", ["supermarket", "library", "museum"], 0, "People buy food at a supermarket."],
            ["Which place provides medical help?", ["hospital", "park", "bank"], 0, "A hospital provides medical care."],
            ["What does corner mean?", ["esquina", "biblioteca", "estación"], 0, "Corner means esquina."],
            ["What does street mean?", ["calle", "parque", "banco"], 0, "Street means calle."],
            ["Which place is a public green space?", ["park", "pharmacy", "station"], 0, "A park is a public green space."],
            ["Complete: There ___ a library near the station.", ["is", "are", "am"], 0, "Use there is with one singular place."],
            ["Complete: There ___ two banks in the town.", ["are", "is", "be"], 0, "Use there are with plural places."],
            ["Choose the correct sentence.", ["There is a park.", "There are a park.", "There park is."], 0, "Use there is with a singular countable noun."],
            ["Choose the correct sentence.", ["There are three shops.", "There is three shops.", "There are a shop."], 0, "Use there are with plural nouns."],
            ["Complete: There ___ a hospital in this town. (negative)", ["isn't", "aren't", "don't"], 0, "Use there isn't with a singular place."],
            ["Complete: There ___ any cinemas here. (negative)", ["aren't", "isn't", "doesn't"], 0, "Use there aren't with plural places."],
            ["Choose the correct question.", ["Is there a bank near here?", "Are there a bank near here?", "There is a bank near here?"], 0, "Use Is there with one place."],
            ["Choose the correct question.", ["Are there any parks?", "Is there any parks?", "There are any parks?"], 0, "Use Are there with plural places."],
            ["Choose the correct short answer: Is there a library? (yes)", ["Yes, there is.", "Yes, there are.", "Yes, it do."], 0, "Repeat is in the short answer."],
            ["Choose the correct short answer: Are there any banks? (no)", ["No, there aren't.", "No, there isn't.", "No, they don't."], 0, "Repeat are in the negative short answer."],
            ["Choose the correct question about location.", ["Where is the station?", "Where the station is?", "Where does the station?"], 0, "Use Where + is + singular place."],
            ["Complete: There aren't ___ banks near the park.", ["any", "a", "an"], 0, "Use any in this negative plural structure."],
            ["Choose the correct sentence.", ["There is a clinic behind the library.", "There are a clinic behind the library.", "There is clinic behind the library."], 0, "There is agrees with the singular noun clinic."],
            ["The bank is ___ to the library.", ["next", "between", "behind of"], 0, "Next to means al lado de."],
            ["The café is ___ the park and the station.", ["between", "opposite", "behind"], 0, "Between introduces two reference places."],
            ["The supermarket is ___ the park, on the other side of the street.", ["opposite", "between", "in front"], 0, "Opposite means enfrente de."],
            ["The garden is ___ the library.", ["behind", "between", "next"], 0, "Behind means detrás de."],
            ["The bus is ___ front of the school.", ["in", "on", "at"], 0, "The full expression is in front of."],
            ["Which phrase means cerca de?", ["near", "behind", "opposite"], 0, "Near means cerca de."],
            ["Complete: The pharmacy is on the ___.", ["corner", "between", "straight"], 0, "On the corner describes a place at a street corner."],
            ["Choose the correct sentence.", ["The shops are near the station.", "The shops is near the station.", "The shops be near the station."], 0, "Use are with a plural subject."],
            ["Choose the correct sentence.", ["The library is next to the bank.", "The library are next to the bank.", "The library next to is the bank."], 0, "Use is with the singular subject library."],
            ["What does Go straight mean?", ["Sigue derecho.", "Gira a la izquierda.", "Detente aquí."], 0, "Go straight means continue forward."],
            ["What does Turn left mean?", ["Gira a la izquierda.", "Gira a la derecha.", "Cruza la calle."], 0, "Turn left means gira a la izquierda."],
            ["What does Turn right mean?", ["Gira a la derecha.", "Sigue derecho.", "Entra a la biblioteca."], 0, "Turn right means gira a la derecha."],
            ["Choose the correct imperative.", ["Cross the street.", "Crosses the street.", "To cross the street."], 0, "Use the base verb for an imperative."],
            ["Choose the correct instruction.", ["Take the first street on the left.", "Takes the first street on the left.", "Taking first street left."], 0, "An imperative begins with the base verb take."],
            ["Complete: Turn ___ at the corner.", ["left", "between", "near"], 0, "Left is a direction."],
            ["Which phrase politely starts a request for help?", ["Excuse me.", "Go straight.", "Behind the bank."], 0, "Excuse me is a polite way to get someone's attention."],
            ["Choose the question that asks for a route.", ["How do I get to the library?", "How many books are there?", "What time is lunch?"], 0, "How do I get to…? asks for directions."],
            ["Choose the polite question.", ["Can you help me, please?", "Help me now.", "You help me."], 0, "Can you help me, please? is polite."],
            ["In the unit dialogue, which place does the visitor ask for first?", ["the library", "the hospital", "the supermarket"], 0, "The visitor first asks if there is a library near here."],
            ["In the unit dialogue, what direction is given first?", ["Go straight.", "Turn right.", "Cross the bridge."], 0, "The first instruction is Go straight on this street."],
            ["In the unit dialogue, where is the library?", ["next to the bank", "behind the station", "opposite the park"], 0, "The dialogue says the library is next to the bank."],
            ["In the unit dialogue, what is between the park and the station?", ["the supermarket", "the library", "the hospital"], 0, "The supermarket is between the park and the station."],
            ["In My town, how many banks are there?", ["two", "one", "three"], 0, "The reading says there are two banks."],
            ["In My town, where is the supermarket?", ["opposite the park", "behind the station", "next to the hospital"], 0, "The reading says the supermarket is opposite the park."],
            ["In River Town, where is the clinic?", ["behind the library", "opposite the station", "between the bank and park"], 0, "The River Town reading places the clinic behind the library."],
            ["In River Town, where is the museum?", ["on the corner of King Street and Green Road", "behind the library", "next to the supermarket"], 0, "The reading says the museum is on that corner."],
            ["Choose the correct order for directions.", ["Go straight. Turn left. Stop at the library.", "Stop at the library. Go straight. Turn left.", "Turn left. Stop. Go straight to the start."], 0, "Directions should be given in the order someone follows them."],
            ["Which is a safe fictional writing topic for this unit?", ["directions from a station to a library", "your exact home address", "the route to your home"], 0, "Use public places in an imaginary town and keep home details private."],
            ["Complete: Excuse me, where ___ the library?", ["is", "are", "do"], 0, "Use is with the singular place library."],
            ["Complete: There ___ two banks next to the library.", ["are", "is", "be"], 0, "Use are with two banks."],
            ["Complete: The café is ___ the bank and the park.", ["between"], 0, "Use between with two reference places.", "shortanswer"],
            ["Complete: The library is next ___ the bank.", ["to"], 0, "The fixed expression is next to.", "shortanswer"],
            ["Complete: There ___ two supermarkets in the town.", ["are"], 0, "Use are with plural places.", "shortanswer"],
            ["Complete: ___ there a hospital near here?", ["Is"], 0, "Use Is there with one singular place.", "shortanswer"],
            ["Complete: There aren't ___ parks in this area.", ["any"], 0, "Use any in a negative plural sentence.", "shortanswer"],
            ["Complete: Turn ___ at the corner.", ["left"], 0, "Left is one direction.", "shortanswer"],
            ["Complete: Go ___. Do not turn left or right.", ["straight"], 0, "Go straight means continue forward.", "shortanswer"],
            ["Complete: The pharmacy is ___ the bank and the café.", ["between"], 0, "Between introduces two places.", "shortanswer"],
            ["Complete: Excuse me, how do I get ___ the library?", ["to"], 0, "The expression is get to a place.", "shortanswer"],
            ["Write the English word for esquina.", ["corner"], 0, "Corner means esquina.", "shortanswer"],
        ],
        'final' => [
            ["Which place has books?", ["library", "station", "bank"], 0, "A library has books."],
            ["Complete: There ___ a park near the station.", ["is", "are", "be"], 0, "Use there is with a singular place."],
            ["Complete: There ___ two banks in the town.", ["are", "is", "am"], 0, "Use there are with plural places."],
            ["Choose the correct negative.", ["There isn't a hospital.", "There aren't a hospital.", "There don't a hospital."], 0, "Use there isn't with one place."],
            ["Choose the correct question.", ["Is there a supermarket?", "Are there a supermarket?", "There is a supermarket?"], 0, "Use Is there with a singular place."],
            ["Choose the correct short answer: Are there any parks? (yes)", ["Yes, there are.", "Yes, there is.", "Yes, they do."], 0, "Repeat are in the short answer."],
            ["The library is ___ to the bank.", ["next", "between", "behind of"], 0, "Next to means al lado de."],
            ["The café is ___ the park and the station.", ["between", "opposite", "behind"], 0, "Between refers to two places."],
            ["The supermarket is ___ the park, across the street.", ["opposite", "behind", "between"], 0, "Opposite means enfrente de."],
            ["Choose the correct sentence.", ["The shops are near the station.", "The shops is near the station.", "The shops be near the station."], 0, "Use are with plural places."],
            ["What does Go straight mean?", ["Sigue derecho.", "Gira a la derecha.", "Detente."], 0, "Go straight means continue forward."],
            ["Choose the correct imperative.", ["Turn left at the corner.", "Turns left at the corner.", "To turn left at the corner."], 0, "Use the base verb in an imperative."],
            ["Which question asks how to reach a place?", ["How do I get to the library?", "How many libraries are there?", "Where do you live?"], 0, "How do I get to…? asks for directions."],
            ["In the unit dialogue, where is the library?", ["next to the bank", "opposite the park", "behind the station"], 0, "The dialogue says next to the bank."],
            ["In the unit dialogue, what is between the park and the station?", ["the supermarket", "the library", "the bank"], 0, "The supermarket is between the park and the station."],
            ["In My town, what is opposite the park?", ["the supermarket", "the hospital", "the school"], 0, "The reading says the supermarket is opposite the park."],
            ["In River Town, where is the clinic?", ["behind the library", "next to the station", "opposite the park"], 0, "The clinic is behind the library."],
            ["Choose the polite opening.", ["Excuse me.", "Turn right.", "There are two banks."], 0, "Excuse me is a polite opening."],
            ["Choose the correct phrase.", ["Can you help me, please?", "Can you to help me?", "You can helps me?"], 0, "Can + subject + base verb forms the question."],
            ["Which place is safe to use as the start of a fictional route?", ["a public station", "your real home address", "your private front door"], 0, "Use public places and fictional routes."],
        ],
    ];
}

/**
 * Ensure the A1.5 supplementary quizzes without rebuilding any existing attempts.
 * These quizzes do not alter the existing A1 level completion criteria.
 */
function udo_english_a1_build_a15_assessments(stdClass $course): array {
    global $DB, $USER;

    if (!function_exists('udo_english_a1_build_one_quiz')) {
        throw new coding_exception('The shared Moodle quiz builder is not loaded for A1.5.');
    }

    $sets = udo_english_a1_a15_question_sets();
    $specs = [
        'practice' => [
            'idnumber' => 'UDO-ENG-A1-A15-Q-PRACTICE',
            'name' => 'A1.5 — Banco de práctica (50 preguntas + 10 respuestas breves)',
            'intro' => '<p>Práctica formativa de Places and directions. Incluye 50 preguntas de selección múltiple y 10 respuestas breves sobre lugares de la ciudad, there is/are, preposiciones, imperativos y direcciones. Usa únicamente ubicaciones ficticias en los ejercicios.</p>',
            'passmark' => null,
            'perpage' => 5,
        ],
        'final' => [
            'idnumber' => 'UDO-ENG-A1-A15-Q-FINAL',
            'name' => 'A1.5 — Evaluación objetiva complementaria (20 preguntas)',
            'intro' => '<p>Evaluación escrita complementaria de Places and directions. La referencia provisional de pilotaje es 80/100 (16 de 20). Esta prueba no mide por sí sola Listening, Speaking ni el dominio integral del nivel A1. Los umbrales requieren calibración y aprobación académica.</p>',
            'passmark' => 80,
            'perpage' => 5,
        ],
    ];

    $previoususer = $USER;
    $USER = get_admin();
    $results = [];
    try {
        foreach ($specs as $key => $spec) {
            $questions = $sets[$key];
            $existingcm = $DB->get_record('course_modules', [
                'course' => $course->id,
                'idnumber' => $spec['idnumber'],
            ], 'id,instance', IGNORE_MISSING);

            if ($existingcm) {
                // Never rebuild a quiz that may contain real student attempts.
                $existingquiz = $DB->get_record('quiz', ['id' => $existingcm->instance], 'id', MUST_EXIST);
                $actual = (int)$DB->count_records('quiz_slots', ['quizid' => $existingquiz->id]);
                if ($actual !== count($questions)) {
                    throw new coding_exception(
                        'A1.5 quiz ' . $spec['idnumber'] . ' has ' . $actual
                        . ' questions; expected ' . count($questions)
                        . '. Existing attempts and slots were not changed.'
                    );
                }
                $results[$key] = ['cmid' => (int)$existingcm->id, 'questions' => $actual, 'created' => false];
                continue;
            }

            $built = udo_english_a1_build_one_quiz(
                $course,
                5,
                $spec['idnumber'],
                $spec['name'],
                $spec['intro'],
                $questions,
                $spec['passmark'],
                $spec['perpage']
            );
            if ((int)$built['questions'] !== count($questions)) {
                throw new coding_exception(
                    'A1.5 quiz ' . $spec['idnumber'] . ' imported '
                    . $built['questions'] . ' questions; expected ' . count($questions)
                    . '. Do not publish this activity until the question bank is repaired.'
                );
            }
            $results[$key] = ['cmid' => (int)$built['cmid'], 'questions' => (int)$built['questions'], 'created' => true];
            mtrace('udo: A1.5 ' . $key . ' quiz ready; questions=' . $built['questions']
                . '; pass=' . ($spec['passmark'] === null ? 'attempt recorded' : $spec['passmark'] . '%') . '.');
        }
    } finally {
        $USER = $previoususer;
    }

    rebuild_course_cache($course->id, true);
    return $results;
}

/**
 * Source-aligned written assessment package for A1.6 — I can… and my free time.
 * The practice bank contains 50 multiple-choice and 10 short-answer items.
 * The final objective quiz is supplementary and does not change level gates.
 */
function udo_english_a1_a16_question_sets(): array {
    return [
        'practice' => [
            ["What does free time mean?", ["time when you are not working or studying", "the time for breakfast", "a school subject"], 0, "Free time is time when you are not working or studying."],
            ["Which two days are usually the weekend?", ["Saturday and Sunday", "Monday and Tuesday", "Wednesday and Thursday"], 0, "The weekend is Saturday and Sunday."],
            ["Which verb goes with football?", ["play", "listen", "read"], 0, "We say play football."],
            ["Choose the correct phrase.", ["listen to music", "hear to music", "listen music"], 0, "The phrase is listen to music."],
            ["What does dance mean?", ["bailar", "cantar", "nadar"], 0, "Dance means bailar."],
            ["What does swim mean?", ["nadar", "cocinar", "leer"], 0, "Swim means nadar."],
            ["Which activity means cocinar?", ["cook", "sing", "watch"], 0, "Cook means cocinar."],
            ["Choose the correct sentence.", ["I can swim.", "I can to swim.", "I cans swim."], 0, "Use can + the base form of the verb."],
            ["Choose the correct sentence.", ["She can sing.", "She cans sing.", "She can sings."], 0, "Can is the same for all subjects and takes a base verb."],
            ["Choose the correct negative.", ["He can't drive.", "He don't can drive.", "He can't drives."], 0, "Use can't + base verb."],
            ["After can, use the verb in the ___.", ["base form", "past form", "third-person form"], 0, "The verb after can stays in the base form."],
            ["Choose the correct question.", ["Can you cook?", "Do can you cook?", "Can you to cook?"], 0, "Put can before the subject in a question."],
            ["Choose the correct short answer: Can you dance? (yes)", ["Yes, I can.", "Yes, I do.", "Yes, I am."], 0, "Repeat can in the short answer."],
            ["Choose the correct short answer: Can they swim? (no)", ["No, they can't.", "No, they don't.", "No, they aren't."], 0, "Repeat can't in the negative short answer."],
            ["Which sentence is correct?", ["We can play chess.", "We can plays chess.", "We can to play chess."], 0, "Use can + base verb."],
            ["Which sentence is correct?", ["I can't sing, but I can dance.", "I can't to sing, but I can dancing.", "I don't can sing, but I can dance."], 0, "Use can't/can followed by a base verb."],
            ["Complete: I like ______ books.", ["reading", "read", "reads"], 0, "Like can be followed by a verb ending in -ing."],
            ["Complete: She loves ______.", ["dancing", "dance", "dances"], 0, "Love can be followed by a verb ending in -ing."],
            ["Choose the correct sentence.", ["They like listening to music.", "They likes listening to music.", "They like listen to music."], 0, "Use like + verb-ing with they."],
            ["Choose the correct sentence.", ["He likes playing football.", "He like playing football.", "He likes play football."], 0, "Use likes with he and playing after likes."],
            ["What is the -ing form of swim?", ["swimming", "swiming", "swimings"], 0, "Double the final consonant: swim becomes swimming."],
            ["What is the -ing form of dance?", ["dancing", "danceing", "dances"], 0, "Remove the silent e and add -ing: dancing."],
            ["What is the -ing form of read?", ["reading", "readed", "reads"], 0, "Add -ing to read: reading."],
            ["What is the -ing form of listen?", ["listening", "listent", "listens"], 0, "Add -ing to listen: listening."],
            ["Choose the correct negative preference.", ["I don't like running.", "I doesn't like running.", "I don't likes running."], 0, "Use don't like with I."],
            ["Choose the correct negative preference.", ["She doesn't like cooking.", "She don't like cooking.", "She doesn't likes cooking."], 0, "Use doesn't like with she; the main verb stays in base form."],
            ["Choose the correct question.", ["Do you like swimming?", "Does you like swimming?", "Do you likes swimming?"], 0, "Use do with you and the base form like."],
            ["Choose the correct short answer: Does he like music? (yes)", ["Yes, he does.", "Yes, he do.", "Yes, he is."], 0, "Use does in the short answer."],
            ["Complete the invitation: Do you want ___ watch a movie?", ["to", "at", "on"], 0, "Use want to + base verb."],
            ["Choose the correct suggestion.", ["Let's go for a walk.", "Let's goes for a walk.", "Let's to go for a walk."], 0, "After Let's, use the base verb."],
            ["Choose the correct question about availability.", ["Are you free on Saturday?", "Do you free on Saturday?", "Are you free at Saturday?"], 0, "Use be + free and on with a day."],
            ["Choose the polite invitation.", ["Would you like to play chess?", "Would you like play chess?", "Would you like playing chess?"], 0, "Use would like to + base verb."],
            ["Choose a friendly acceptance.", ["That sounds fun!", "Go away!", "I never talk to you."], 0, "That sounds fun is a positive response."],
            ["Choose a polite decline.", ["Sorry, I can't.", "No. Stop asking.", "You are wrong."], 0, "Sorry, I can't is a polite short decline."],
            ["Choose the correct time expression.", ["at seven o'clock", "on seven o'clock", "in seven o'clock"], 0, "Use at before clock times."],
            ["Choose the correct day expression.", ["on Saturday", "at Saturday", "in Saturday"], 0, "Use on before days of the week."],
            ["Which phrase means el sábado y domingo?", ["the weekend", "the weekday", "the morning"], 0, "The weekend is Saturday and Sunday."],
            ["Complete: Let's meet ___ six o'clock.", ["at", "on", "in"], 0, "Use at with a clock time."],
            ["Complete: We can watch a film ___ the weekend.", ["at", "in", "to"], 0, "At the weekend is common in British English; on the weekend is common in US English."],
            ["Which question asks for the hour?", ["What time?", "What day?", "What activity?"], 0, "What time asks for the hour."],
            ["Choose the best way to confirm a plan.", ["Saturday at seven. See you then!", "Yesterday at maybe.", "Where are you from?"], 0, "Repeat the day and time to confirm the plan."],
            ["In the audio dialogue, what does Alex like doing?", ["playing football and listening to music", "cooking and driving", "singing and swimming"], 0, "Alex says he likes playing football and listening to music."],
            ["In the audio dialogue, what can't Alex do?", ["sing", "dance", "play football"], 0, "Alex says: I can't sing, but I can dance."],
            ["In the audio dialogue, what does the friend invite Alex to do?", ["watch a movie", "play chess", "go swimming"], 0, "The invitation is to watch a movie on Saturday."],
            ["In the audio dialogue, what time is the movie plan?", ["seven o'clock", "six o'clock", "half past eight"], 0, "The dialogue says at seven o'clock."],
            ["In Sam's message, what can Sam do?", ["cook", "drive a bus", "speak Japanese"], 0, "Sam writes: I can cook."],
            ["In Sam's message, what does Sam love?", ["music", "football", "swimming"], 0, "Sam writes: I love music."],
            ["When is Sam's party?", ["this Saturday", "next Monday", "Sunday morning"], 0, "The message says this Saturday."],
            ["What time does Sam invite Nina?", ["six o'clock", "seven o'clock", "nine o'clock"], 0, "Sam asks Nina to come at six o'clock."],
            ["Can Nina bring a friend?", ["Yes, she can.", "No, she can't.", "The message says nothing."], 0, "Sam says: You can bring a friend."],
            ["Complete: She ___ dance, but she can't sing.", ["can"], 0, "Use can to express an ability.", "shortanswer"],
            ["Complete: I ___ swim. I don't know how.", ["can't"], 0, "Use can't to express an ability you do not have.", "shortanswer"],
            ["Complete: I like ___ football. (play)", ["playing"], 0, "Use the -ing form after like in this structure.", "shortanswer"],
            ["Complete: They love ___ to music. (listen)", ["listening"], 0, "Use the -ing form after love.", "shortanswer"],
            ["Complete: Do you want ___ watch a movie?", ["to"], 0, "Use want to + base verb.", "shortanswer"],
            ["Complete: Let's ___ for a walk.", ["go"], 0, "Use the base verb after Let's.", "shortanswer"],
            ["Complete: We meet ___ Saturday.", ["on"], 0, "Use on with a day of the week.", "shortanswer"],
            ["Complete: The film starts ___ seven o'clock.", ["at"], 0, "Use at with a clock time.", "shortanswer"],
            ["Complete: What ___ is the movie?", ["time"], 0, "What time asks for the hour.", "shortanswer"],
            ["Complete: Saturday and Sunday are the ___.", ["weekend"], 0, "Weekend means Saturday and Sunday.", "shortanswer"],
        ],
        'final' => [
            ["Which phrase means tiempo libre?", ["free time", "weekend", "homework"], 0, "Free time is time when you are not working or studying."],
            ["Choose the correct sentence.", ["She can dance.", "She cans dance.", "She can to dance."], 0, "Use can + base verb for all subjects."],
            ["Choose the correct negative.", ["I can't drive.", "I don't can drive.", "I can't drives."], 0, "Use can't + base verb."],
            ["Choose the correct question.", ["Can they cook?", "Do can they cook?", "Can they to cook?"], 0, "Put can before the subject."],
            ["Choose the correct short answer: Can he swim? (yes)", ["Yes, he can.", "Yes, he does.", "Yes, he is."], 0, "Repeat can in the short answer."],
            ["Complete: I like ___.", ["reading", "read", "reads"], 0, "Use the -ing form after like in this structure."],
            ["Choose the correct sentence.", ["He loves listening to music.", "He love listening to music.", "He loves listen to music."], 0, "Use loves with he and listening after loves."],
            ["Choose the correct negative preference.", ["She doesn't like running.", "She don't like running.", "She doesn't likes running."], 0, "Use doesn't like with she."],
            ["Choose the correct invitation.", ["Do you want to watch a movie?", "Do you want watching a movie?", "Does you want to watch a movie?"], 0, "Use Do you want to + base verb."],
            ["Choose the correct suggestion.", ["Let's play football.", "Let's plays football.", "Let's to play football."], 0, "Use the base verb after Let's."],
            ["Choose the correct polite invitation.", ["Would you like to go for a walk?", "Would you like go for a walk?", "Would you like going for a walk?"], 0, "Use would like to + base verb."],
            ["Choose the correct time expression.", ["at seven o'clock", "on seven o'clock", "in seven o'clock"], 0, "Use at with a clock time."],
            ["Choose the correct day expression.", ["on Sunday", "at Sunday", "in Sunday"], 0, "Use on with a day."],
            ["Choose a friendly decline.", ["Sorry, I can't.", "No. Go away.", "Stop speaking."], 0, "Sorry, I can't is polite."],
            ["In the audio, what does Alex like?", ["playing football and listening to music", "singing and cooking", "reading and swimming"], 0, "Alex says he likes football and music."],
            ["In the audio, what can Alex do?", ["dance", "sing", "drive"], 0, "Alex says he can dance."],
            ["In the audio, what time is the movie?", ["seven o'clock", "six o'clock", "eight o'clock"], 0, "The speakers plan to meet at seven."],
            ["In Sam's message, when is the party?", ["this Saturday", "next Tuesday", "Sunday night"], 0, "Sam says the party is this Saturday."],
            ["In Sam's message, what time should Nina come?", ["six o'clock", "seven o'clock", "ten o'clock"], 0, "Sam invites Nina to come at six o'clock."],
            ["What is a good way to confirm a plan?", ["Saturday at seven. See you then!", "Maybe yesterday.", "I don't know your name."], 0, "Repeat the day and time to confirm the plan."],
        ],
    ];
}

/**
 * Ensure the A1.6 supplementary quizzes without rebuilding any existing attempts.
 * These quizzes do not alter the existing A1 level completion criteria.
 */
function udo_english_a1_build_a16_assessments(stdClass $course): array {
    global $DB, $USER;

    if (!function_exists('udo_english_a1_build_one_quiz')) {
        throw new coding_exception('The shared Moodle quiz builder is not loaded for A1.6.');
    }

    $sets = udo_english_a1_a16_question_sets();
    $specs = [
        'practice' => [
            'idnumber' => 'UDO-ENG-A1-A16-Q-PRACTICE',
            'name' => 'A1.6 — Banco de práctica (50 preguntas + 10 respuestas breves)',
            'intro' => '<p>Práctica formativa de I can… and my free time. Incluye 50 preguntas de selección múltiple y 10 respuestas breves sobre habilidades, preferencias, actividades, invitaciones, días y horas. No sustituye la evaluación integral del nivel A1.</p>',
            'passmark' => null,
            'perpage' => 5,
        ],
        'final' => [
            'idnumber' => 'UDO-ENG-A1-A16-Q-FINAL',
            'name' => 'A1.6 — Evaluación objetiva complementaria (20 preguntas)',
            'intro' => '<p>Evaluación escrita complementaria de I can… and my free time. La referencia provisional de pilotaje es 80/100 (16 de 20). Esta prueba no mide por sí sola Listening, Speaking ni el dominio integral del nivel A1. Los umbrales requieren calibración y aprobación académica.</p>',
            'passmark' => 80,
            'perpage' => 5,
        ],
    ];

    $previoususer = $USER;
    $USER = get_admin();
    $results = [];
    try {
        foreach ($specs as $key => $spec) {
            $questions = $sets[$key];
            $existingcm = $DB->get_record('course_modules', [
                'course' => $course->id,
                'idnumber' => $spec['idnumber'],
            ], 'id,instance', IGNORE_MISSING);

            if ($existingcm) {
                // Never rebuild a quiz that may contain real student attempts.
                $existingquiz = $DB->get_record('quiz', ['id' => $existingcm->instance], 'id', MUST_EXIST);
                $actual = (int)$DB->count_records('quiz_slots', ['quizid' => $existingquiz->id]);
                if ($actual !== count($questions)) {
                    throw new coding_exception(
                        'A1.6 quiz ' . $spec['idnumber'] . ' has ' . $actual
                        . ' questions; expected ' . count($questions)
                        . '. Existing attempts and slots were not changed.'
                    );
                }
                $results[$key] = ['cmid' => (int)$existingcm->id, 'questions' => $actual, 'created' => false];
                continue;
            }

            $built = udo_english_a1_build_one_quiz(
                $course,
                6,
                $spec['idnumber'],
                $spec['name'],
                $spec['intro'],
                $questions,
                $spec['passmark'],
                $spec['perpage']
            );
            if ((int)$built['questions'] !== count($questions)) {
                throw new coding_exception(
                    'A1.6 quiz ' . $spec['idnumber'] . ' imported '
                    . $built['questions'] . ' questions; expected ' . count($questions)
                    . '. Do not publish this activity until the question bank is repaired.'
                );
            }
            $results[$key] = ['cmid' => (int)$built['cmid'], 'questions' => (int)$built['questions'], 'created' => true];
            mtrace('udo: A1.6 ' . $key . ' quiz ready; questions=' . $built['questions']
                . '; pass=' . ($spec['passmark'] === null ? 'attempt recorded' : $spec['passmark'] . '%') . '.');
        }
    } finally {
        $USER = $previoususer;
    }

    rebuild_course_cache($course->id, true);
    return $results;
}

/**
 * Source-aligned written assessment package for A1.1 — Hello! Nice to meet you.
 * The practice bank contains 50 multiple-choice and 10 short-answer items.
 * The final objective quiz is supplementary and does not change level gates.
 */
function udo_english_a1_a11_question_sets(): array {
    return [
        'practice' => [
            ["Which greeting is suitable at any time of day?", ["Hello!", "Good night!", "Yesterday!"], 0, "Hello is a general greeting."],
            ["Which greeting is common in the morning?", ["Good morning.", "Good evening.", "Goodbye."], 0, "Good morning is used in the morning."],
            ["Which expression is a polite way to say goodbye?", ["See you.", "Nice to meet you.", "Thank you."], 0, "See you is a friendly way to say goodbye."],
            ["Choose the correct reply to How are you?", ["I'm fine, thanks.", "I'm from Canada.", "My name is Tom."], 0, "I'm fine, thanks answers How are you?."],
            ["What does Nice to meet you mean?", ["Mucho gusto.", "Hasta mañana.", "Por favor."], 0, "Nice to meet you is said when meeting someone for the first time."],
            ["Choose the polite word to make a request.", ["please", "goodbye", "surname"], 0, "Please makes a request polite."],
            ["What does Thank you mean?", ["gracias", "perdón", "buenos días"], 0, "Thank you means gracias."],
            ["Which classroom expression asks for repetition?", ["Can you repeat, please?", "Open your book.", "Good evening."], 0, "Can you repeat, please? asks someone to say it again."],
            ["Which expression means No entiendo?", ["I don't understand.", "I am not a teacher.", "How old are you?"], 0, "I don't understand means No entiendo."],
            ["What does surname mean?", ["apellido", "nombre", "país"], 0, "Surname means family name or apellido."],
            ["Which question asks for a first name?", ["What's your name?", "Where are you from?", "How old are you?"], 0, "What's your name? asks for a name."],
            ["Choose the correct question about origin.", ["Where are you from?", "How are you from?", "What old are you?"], 0, "Where are you from? asks about a person's country or place of origin."],
            ["Which question asks about age?", ["How old are you?", "What is your city?", "How do you spell?"], 0, "How old are you? asks about age."],
            ["Choose the correct sentence for age.", ["I am 22 years old.", "I have 22 years old.", "I am have 22."], 0, "In English, age uses the verb to be."],
            ["Choose the correct occupation phrase.", ["I am a student.", "I am student a.", "I have student."], 0, "Use a before a singular occupation beginning with a consonant sound."],
            ["Which word means ciudad?", ["city", "country", "surname"], 0, "City means ciudad."],
            ["Which word means país?", ["country", "teacher", "phone"], 0, "Country means país."],
            ["Choose the correct article.", ["an engineer", "a engineer", "some engineer"], 0, "Engineer begins with a vowel sound, so use an."],
            ["Choose the correct article.", ["a teacher", "an teacher", "the teacher a"], 0, "Teacher begins with a consonant sound, so use a."],
            ["Which sentence is correct?", ["I'm from Colombia.", "I'm at Colombia.", "I from am Colombia."], 0, "Use I'm from to say where you come from."],
            ["Complete: I ___ Ana.", ["am", "is", "are"], 0, "Use am with I."],
            ["Complete: You ___ a student.", ["are", "am", "is"], 0, "Use are with you."],
            ["Complete: He ___ from Canada.", ["is", "am", "are"], 0, "Use is with he."],
            ["Complete: She ___ a teacher.", ["is", "are", "am"], 0, "Use is with she."],
            ["Complete: We ___ classmates.", ["are", "is", "am"], 0, "Use are with we."],
            ["Complete: They ___ from Brazil.", ["are", "is", "am"], 0, "Use are with they."],
            ["Choose the correct contraction of I am.", ["I'm", "I's", "I're"], 0, "I am contracts to I'm."],
            ["Choose the correct contraction of she is.", ["She's", "She're", "She'am"], 0, "She is contracts to She's."],
            ["Choose the correct contraction of they are.", ["They're", "They's", "They'am"], 0, "They are contracts to They're."],
            ["Choose the correct negative.", ["I am not a teacher.", "I is not a teacher.", "I are not a teacher."], 0, "Use am not with I."],
            ["Choose the correct negative.", ["He isn't from Peru.", "He aren't from Peru.", "He don't be from Peru."], 0, "Use isn't with he."],
            ["Choose the correct negative.", ["They aren't students.", "They isn't students.", "They doesn't students."], 0, "Use aren't with they."],
            ["Complete: She ___ a doctor. (negative)", ["isn't", "aren't", "am not"], 0, "Use isn't with she."],
            ["Complete: We ___ from Spain. (negative)", ["aren't", "isn't", "doesn't"], 0, "Use aren't with we."],
            ["Which form is correct?", ["I'm not tired.", "I aren't tired.", "I isn't tired."], 0, "I'm not is the standard contraction for I am not."],
            ["Choose the correct question.", ["Are you a student?", "You are a student?", "Do you are a student?"], 0, "Put are before you in a yes/no question."],
            ["Choose the correct question.", ["Is she from Germany?", "Are she from Germany?", "Does she is from Germany?"], 0, "Use is before she."],
            ["Choose the correct question.", ["Am I late?", "I am late?", "Do I am late?"], 0, "Put am before I in a question."],
            ["Choose the correct short answer: Are you ready? (yes)", ["Yes, I am.", "Yes, I are.", "Yes, I do."], 0, "The personal short answer uses I am."],
            ["Choose the correct short answer: Is he a teacher? (no)", ["No, he isn't.", "No, he aren't.", "No, he don't."], 0, "Repeat isn't with he."],
            ["Choose the correct short answer: Are they friends? (yes)", ["Yes, they are.", "Yes, they is.", "Yes, they do."], 0, "Repeat are with they."],
            ["Which letter comes after C?", ["D", "B", "E"], 0, "D comes after C in the alphabet."],
            ["Which letter is pronounced /aɪ/?", ["I", "E", "A"], 0, "The letter I is pronounced /aɪ/."],
            ["Which letter comes before M?", ["L", "N", "K"], 0, "L comes before M."],
            ["Choose the correct spelling of the number 13.", ["thirteen", "thirty", "three"], 0, "Thirteen is 13."],
            ["Choose the correct spelling of the number 15.", ["fifteen", "fifty", "five"], 0, "Fifteen is 15."],
            ["What number is twenty?", ["20", "12", "2"], 0, "Twenty is 20."],
            ["Choose the correct spelling of 0.", ["zero", "one", "ten"], 0, "Zero is 0."],
            ["Which is the correct spelling of the name Sara?", ["S-A-R-A", "S-E-R-A", "S-A-R-E"], 0, "Sara is spelled S-A-R-A."],
            ["Choose the best response: How do you spell your name?", ["A-N-A.", "I'm fine.", "I'm from Peru."], 0, "Spell the name by saying each letter."],
            ["Complete: Good ______. It is 9:00 a.m.", ["morning", "evening", "night"], 0, "Good morning is used in the morning."],
            ["Complete: My name ___ Lena.", ["is", "am", "are"], 0, "Use is with my name."],
            ["Complete: I am ___ Colombia.", ["from", "at", "on"], 0, "Use from to say where you come from."],
            ["Complete: She ___ a student.", ["is", "are", "am"], 0, "Use is with she.", "shortanswer"],
            ["Complete: We ___ friends.", ["are"], 0, "Use are with we.", "shortanswer"],
            ["Complete: I ___ from Brazil.", ["am"], 0, "Use am with I.", "shortanswer"],
            ["Write the contraction for I am.", ["I'm"], 0, "I am contracts to I'm.", "shortanswer"],
            ["Complete: He ___ not a teacher.", ["is"], 0, "He is not uses is.", "shortanswer"],
            ["Complete: ___ you from Canada?", ["Are"], 0, "Use Are before you in a yes/no question.", "shortanswer"],
            ["Write the English word for 12.", ["twelve"], 0, "Twelve is 12.", "shortanswer"],
            ["Complete: How ___ are you?", ["old"], 0, "The question is How old are you?.", "shortanswer"],
            ["Write the English word for apellido.", ["surname", "last name"], 0, "Surname or last name means apellido.", "shortanswer"],
        ],
        'final' => [
            ["Choose a general greeting.", ["Hello!", "Goodbye!", "Thank you."], 0, "Hello is a general greeting."],
            ["Which question asks for a name?", ["What's your name?", "Where are you from?", "How old are you?"], 0, "What's your name? asks for a name."],
            ["Choose the correct phrase about origin.", ["I'm from Colombia.", "I'm Colombia.", "I have from Colombia."], 0, "Use I'm from + place."],
            ["Complete: I ___ a student.", ["am", "is", "are"], 0, "Use am with I."],
            ["Complete: She ___ from Germany.", ["is", "are", "am"], 0, "Use is with she."],
            ["Complete: They ___ classmates.", ["are", "is", "am"], 0, "Use are with they."],
            ["Choose the correct contraction.", ["We're", "We's", "We'am"], 0, "We are contracts to We're."],
            ["Choose the correct negative.", ["He isn't a teacher.", "He aren't a teacher.", "He don't a teacher."], 0, "Use isn't with he."],
            ["Choose the correct question.", ["Are you from Peru?", "You are from Peru?", "Do you are from Peru?"], 0, "Place are before you in the question."],
            ["Choose the correct short answer: Is she a student? (yes)", ["Yes, she is.", "Yes, she are.", "Yes, she do."], 0, "Repeat is with she."],
            ["What does surname mean?", ["apellido", "nombre", "edad"], 0, "Surname means apellido."],
            ["Which question asks for age?", ["How old are you?", "How are you from?", "What is your age old?"], 0, "How old are you? asks about age."],
            ["Choose the correct occupation phrase.", ["an engineer", "a engineer", "some engineer"], 0, "Engineer begins with a vowel sound."],
            ["Which letter comes after R?", ["S", "Q", "T"], 0, "S comes after R."],
            ["How do you spell the number 15?", ["fifteen", "fifty", "five"], 0, "Fifteen is 15."],
            ["What number is zero?", ["0", "10", "20"], 0, "Zero is 0."],
            ["Read: Lena is from Germany and is in London now. Where is Lena now?", ["London", "Germany", "Scotland"], 0, "The profile says she is in London now."],
            ["Read: Mr Brown is from Scotland. Who is from Scotland?", ["Lena's teacher", "Lena", "Lena's friend"], 0, "Mr Brown is Lena's teacher."],
            ["Choose the polite classroom request.", ["Can you repeat, please?", "Repeat now!", "You repeat."], 0, "Can you repeat, please? is polite."],
            ["Choose the best closing.", ["Goodbye. See you!", "How old are you?", "I am from Peru."], 0, "Goodbye and See you are ways to finish a conversation."],
        ],
    ];
}

/**
 * Ensure the A1.1 supplementary quizzes without rebuilding any existing attempts.
 * These quizzes do not alter the existing A1 level completion criteria.
 */
function udo_english_a1_build_a11_assessments(stdClass $course): array {
    global $DB, $USER;

    if (!function_exists('udo_english_a1_build_one_quiz')) {
        throw new coding_exception('The shared Moodle quiz builder is not loaded for A1.1.');
    }

    $sets = udo_english_a1_a11_question_sets();
    $specs = [
        'practice' => [
            'idnumber' => 'UDO-ENG-A1-A11-Q-PRACTICE',
            'name' => 'A1.1 — Banco de práctica (50 preguntas + 10 respuestas breves)',
            'intro' => '<p>Práctica formativa de Hello! Nice to meet you. Incluye 50 preguntas de selección múltiple y 10 respuestas breves sobre saludos, alfabeto, información personal y verbo to be. Puedes repetir la práctica y revisar la retroalimentación. No certifica por sí sola el nivel A1.</p>',
            'passmark' => null,
            'perpage' => 5,
        ],
        'final' => [
            'idnumber' => 'UDO-ENG-A1-A11-Q-FINAL',
            'name' => 'A1.1 — Evaluación objetiva complementaria (20 preguntas)',
            'intro' => '<p>Evaluación escrita complementaria de Hello! Nice to meet you. La referencia provisional de pilotaje es 80/100 (16 de 20). No mide por sí sola Listening, Speaking ni el dominio integral del nivel A1. Los umbrales requieren calibración y aprobación académica.</p>',
            'passmark' => 80,
            'perpage' => 5,
        ],
    ];

    $previoususer = $USER;
    $USER = get_admin();
    $results = [];
    try {
        foreach ($specs as $key => $spec) {
            $questions = $sets[$key];
            $existingcm = $DB->get_record('course_modules', [
                'course' => $course->id,
                'idnumber' => $spec['idnumber'],
            ], 'id,instance', IGNORE_MISSING);
            if ($existingcm) {
                // Never rebuild a quiz that may contain real student attempts.
                $existingquiz = $DB->get_record('quiz', ['id' => $existingcm->instance], 'id', MUST_EXIST);
                $actual = (int)$DB->count_records('quiz_slots', ['quizid' => $existingquiz->id]);
                if ($actual !== count($questions)) {
                    throw new coding_exception(
                        'A1.1 quiz ' . $spec['idnumber'] . ' has ' . $actual
                        . ' questions; expected ' . count($questions)
                        . '. Existing attempts and slots were not changed.'
                    );
                }
                $results[$key] = ['cmid' => (int)$existingcm->id, 'questions' => $actual, 'created' => false];
                continue;
            }
            $built = udo_english_a1_build_one_quiz(
                $course,
                1,
                $spec['idnumber'],
                $spec['name'],
                $spec['intro'],
                $questions,
                $spec['passmark'],
                $spec['perpage']
            );
            if ((int)$built['questions'] !== count($questions)) {
                throw new coding_exception(
                    'A1.1 quiz ' . $spec['idnumber'] . ' imported '
                    . $built['questions'] . ' questions; expected ' . count($questions)
                    . '. Do not publish this activity until the question bank is repaired.'
                );
            }
            $results[$key] = ['cmid' => (int)$built['cmid'], 'questions' => (int)$built['questions'], 'created' => true];
            mtrace('udo: A1.1 ' . $key . ' quiz ready; questions=' . $built['questions']
                . '; pass=' . ($spec['passmark'] === null ? 'attempt recorded' : $spec['passmark'] . '%') . '.');
        }
    } finally {
        $USER = $previoususer;
    }

    rebuild_course_cache($course->id, true);
    return $results;
}
