# UDO English A1–C2 — Progression and lesson-gate acceptance tests

**Status:** implementation added to the audit branch; execution in Moodle with ordinary test accounts remains pending.  
**Scope:** six units in each of A1, A2, B1, B2, C1 and C2.

## 1. Intended learner sequence within each level

For every unit (n):

1. The lesson page for unit (n) becomes available after the preceding unit's required results have been completed.
2. The quiz for unit (n) remains unavailable until the learner has viewed that same unit's lesson page.
3. The quiz must be passed at the configured formative threshold (70/100).
4. The Writing assignment for unit (n) remains unavailable until the unit quiz is completed and its pass condition is met; the teacher must grade the submission at the provisional threshold.
5. Only after the preceding unit's required quiz and Writing result may the next lesson unlock.
6. At the end of unit 6, existing final assessment and teacher-review requirements continue to apply.

A1 has its own formative structure and its builder currently uses a more limited predecessor gate. The common quality-gate step adds the current lesson-view requirement to each A1 quiz as well. For A2–C2, it adds the lesson-view condition while preserving the existing previous-quiz and previous-Writing conditions.

## 2. Technical change

The helper `umi_english_quality_require_lesson_view_before_quiz()` in `udo-english-certification-quality.php`:

- locates the lesson page and quiz using stable module idnumbers;
- verifies that the lesson uses automatic completion on view (`COMPLETION_VIEWED` and `completionview=1`);
- decodes the quiz's existing availability JSON;
- adds a completion condition for the lesson page to the existing AND restriction set;
- preserves existing conditions and display flags rather than replacing them;
- refuses to alter a restriction set with an unsupported non-AND root, rather than risking weaker access control;
- rereads the stored JSON and verifies that the lesson prerequisite persisted.

The quality-gate build loops across units 1–6 for every level. Existing completion tracking on the lesson pages is not changed. The helper adds no grade item, does not reset quiz attempts, and does not add a new course-completion criterion.

## 3. Learner acceptance tests

| Test | Action | Expected outcome |
|---|---|---|
| G01 | Open Unit 1 quiz before viewing Unit 1 lesson | Quiz remains unavailable; lesson completion is shown as the missing condition. |
| G02 | View Unit 1 lesson | Unit 1 quiz becomes available. |
| G03 | Attempt Unit 1 quiz below 70% | Unit 1 quiz remains incomplete; Writing remains locked. |
| G04 | Pass Unit 1 quiz | Unit 1 Writing becomes available. |
| G05 | Submit Writing but leave it ungraded | Unit 2 lesson remains locked. |
| G06 | Teacher grades Writing below the provisional pass mark | Unit 2 lesson remains locked. |
| G07 | Teacher grades Writing at/above provisional pass mark | Unit 2 lesson unlocks. |
| G08 | Attempt Unit 2 quiz before viewing Unit 2 lesson | Unit 2 quiz remains unavailable even though predecessor requirements are complete. |
| G09 | View Unit 2 lesson and then pass Unit 2 quiz | Unit 2 Writing becomes available. |
| G10 | Repeat G01–G09 through Unit 6 | Same sequence is enforced for all six units. |
| G11 | Reopen Moodle or sign in from another browser after a lesson view/quiz/grade | Stored completion and grades remain available; no activity is unexpectedly reset. |
| G12 | Open a course with an existing previously completed lesson and quiz | Its prior completion is retained; the new condition does not force an already recorded lesson to be repeated. |

## 4. Negative and regression checks

- A student cannot edit availability restrictions or award themselves a grade.
- The new lesson condition is an additional AND condition, not an OR path.
- Existing predecessor quiz/Writing conditions remain in the stored JSON.
- No cycle exists: lesson page depends on previous unit, quiz depends on current lesson, Writing depends on current quiz, next lesson depends on previous unit's approved work.
- Course completion aggregation remains ALL and certificate prerequisites remain unchanged.
- The page's viewed state is not represented as a passed assessment or CEFR proficiency evidence.

## 5. Required evidence before release

For every level, save:
- the six lesson/quiz module idnumbers and their course-module IDs;
- the stored availability JSON before and after the helper;
- the results of each positive and negative test with an ordinary student;
- quiz attempt and grade records;
- Writing submission and independent teacher grade records;
- course-module completion states before and after logout/new-device login;
- proof that no prior completion record was lost.

## 6. Limitations

A lesson view is only a navigation prerequisite; it does not demonstrate that the learner read or understood the material. The mediation tasks appended to each page remain formative and ungraded. A stronger future gate would require an actual learner response to the lesson's learning activities, not simply a page view. That would require an approved assessment design and should not be silently introduced as a certification requirement.

The new availability helper has been reviewed statically. The Moodle builders, learner view and persistence have not yet been executed in a real or isolated Moodle test environment. Do not treat this document as evidence that the tests passed.
