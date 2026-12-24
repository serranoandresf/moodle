# UDO English A1–C2 — CEFR mediation practice framework

**Status:** 36 original formative tasks authored and wired to the Moodle configuration path in the audit branch. Moodle database application and learner-facing verification remain pending.  
**Scope:** one mediation exercise appended to each of the 36 existing unit lesson pages.

## 1. Why this content is included

The Council of Europe CEFR Companion Volume expands the action-oriented framework beyond grammar knowledge. It describes reception, production, interaction and mediation. Mediation includes helping people access information, conveying texts and ideas, and facilitating understanding across languages, registers and contexts.

The six UDO course builders already contain lesson material and practice for Listening, Reading, Writing and Speaking. The new exercises add a formative mediation layer so learners repeatedly practise conveying meaning from a Spanish source to an English-speaking audience.

This is **not** a CEFR test, external validation, or proof that a learner has attained a level. The tasks are original exercises informed by the framework; the descriptors themselves are not copied into the course.

## 2. Progression across the six levels

| Level | Mediation focus | Expected learner action |
|---|---|---|
| A1 | Very simple, predictable facts | Convey familiar personal details, family relations, routines, menu information, directions and invitation details in short supported phrases. |
| A2 | Main points in short everyday texts | Summarise the essential information in travel messages, forecasts, reservations, advice leaflets, job adverts and experience posts. |
| B1 | Clear, structured information on familiar topics | Explain a process, relay instructions, retell an account, represent two viewpoints and attribute news information accurately. |
| B2 | Detailed information and arguments | Convey pros/cons, distinguish confirmed details from gaps, preserve methodological limitations and mediate nuanced practical information. |
| C1 | Complex information for different audiences | Brief non-specialists on technical findings, interpret trends and assumptions, evaluate source quality, explain cultural context and synthesise competing positions. |
| C2 | Nuance, evaluation, style and implication | Preserve irony and rhetorical stance, compare narrative framing, convey complex policy positions and adapt specialist content without losing technical caveats. |

## 3. Unit-by-unit coverage

| Course | Unit | Existing lesson theme | Mediation task |
|---|---:|---|---|
| A1 | 1 | Introductions | Present a simple personal profile accurately. |
| A1 | 2 | Family | Explain relationships from a family information card. |
| A1 | 3 | Daily routine | Relay a schedule in chronological order. |
| A1 | 4 | Food and shopping | Explain a menu, prices and an unavailable item. |
| A1 | 5 | Places and directions | Give simple directions from a route description. |
| A1 | 6 | Abilities and free time | Relay the key details of an invitation. |
| A2 | 7 | Last weekend | Summarise an everyday travel account and a changed plan. |
| A2 | 8 | Plans and weather | Explain a forecast and identify a reasonable option. |
| A2 | 9 | Travel | Convey hotel reservation details and cancellation terms. |
| A2 | 10 | Health | Explain simple advice and its limitations. |
| A2 | 11 | Work | Distinguish job requirements from preferences. |
| A2 | 12 | Life experiences | Separate experience, opinion and recommendation. |
| B1 | 13 | Studying and learning | Explain enrolment steps and a wait-list outcome. |
| B1 | 14 | Memories and childhood | Retell an account while preserving chronology. |
| B1 | 15 | Technology and trends | Explain a procedure and a compatibility warning. |
| B1 | 16 | Problems and opinions | Represent two sides of a disagreement and a compromise. |
| B1 | 17 | How things are made | Convey a process and the factors affecting it. |
| B1 | 18 | News and society | Separate verified facts from attributed opinions. |
| B2 | 19 | Environment and responsibility | Preserve arguments, costs, benefits and conditional effects. |
| B2 | 20 | Work and careers | Explain confirmed job terms and ask about missing details. |
| B2 | 21 | Science and technology | Convey results without overstating causality. |
| B2 | 22 | Health and lifestyle | Distinguish observation, interpretation and advice. |
| B2 | 23 | Society and education | Produce a balanced synthesis and identify evidence gaps. |
| B2 | 24 | Travel, culture and globalisation | Communicate cultural programme details and constraints tactfully. |
| C1 | 25 | Cities and built environment | Brief a non-specialist on technical findings and distributional risks. |
| C1 | 26 | Money, markets and business | Explain financial trends, attributions and forecast assumptions. |
| C1 | 27 | Media, information and truth | Attribute claims and identify evidential limitations. |
| C1 | 28 | Language, culture and identity | Explain pragmatic meaning without generalising about a community. |
| C1 | 29 | Science, ethics and the future | Synthesize positions and clarify unresolved disagreements. |
| C1 | 30 | Law, governance and public policy | Distinguish proposed rules, conditional options and unresolved details. |
| C2 | 31 | Art, creativity and taste | Convey implied criticism, irony and shifts in evaluative stance. |
| C2 | 32 | Health, mind and society | Preserve nuanced positions, evidence limitations and distributional implications. |
| C2 | 33 | History, memory and narrative | Compare source selection, interpretive framing and archival limits. |
| C2 | 34 | Education, persuasion and public speaking | Explain rhetorical effects separately from evidential support. |
| C2 | 35 | Nature, travel and global change | Communicate uncertainty and heterogeneous social experience. |
| C2 | 36 | Specialised texts and exam mastery | Adapt specialist evidence for executive and technical audiences. |

## 4. Design of every task

Each exercise contains:
1. A communicative focus.
2. A realistic audience and purpose.
3. A short Spanish source containing information to mediate.
4. An English output task with an appropriate length or format.
5. Level-sensitive language support (from sentence frames at A1 to specialist register guidance at C2).
6. A self-check for accuracy, relevance, tone, attribution and preservation of uncertainty.

The guiding rule is to convey the meaning faithfully rather than translate word for word. Learners must not add facts or turn an uncertain statement into a certainty.

## 5. Moodle implementation

The helper `udo-english-mediation.php`:
- Holds the six-by-six task map.
- Validates that A1, A2, B1, B2, C1 and C2 each contain exactly six ordered units and all required task fields **before any database write**.
- Locates each existing Moodle Page activity using its stable `idnumber` (`UDO-ENG-{level}-U01` to `U06`).
- Appends the new section after existing content instead of replacing teacher-authored material.
- Uses a stable marker `UDO_CEFR_MEDIATION_V1_{level}_{unit}` so a later configuration run does not append a duplicate.
- Rebuilds the affected course cache only after a page in that course changed.

Integration changes in the audit branch:
- `Dockerfile` copies the helper into Moodle's CLI configuration directory and includes it in the PHP syntax-check command.
- `udo-configure.php` calls the helper after all six course builders and quality-gate configuration have run.
- `.github/workflows/udo-english-quality.yml` adds PHP 8.4 and Bash syntax checks for future branch pushes and pull requests.

## 6. Assessment and progress implications

In this first iteration, mediation is formative and appears inside the existing lesson Page. It creates no new grade item, assignment, quiz attempt, course-completion criterion or certificate gate. Viewing a page is not evidence that the mediation task was completed or that the learner has demonstrated proficiency. The content explicitly tells learners this.

A later assessment phase should design performance-based mediation submissions or oral tasks with a calibrated rubric and a distinct assessment record. Those tasks must not silently become certification requirements until the institution approves the policy and the assessment is tested.

The helper changes only the `page.content` and `page.contentformat` values for the relevant existing lesson records, plus `timemodified`; it does not change a course module's completion configuration or reset learner grades. This behaviour is established by static code review. It has not yet been executed against the Moodle database, so existing completion records must still be confirmed after a controlled deployment.

## 7. Verification status

- Structural map check: 6 tasks per level, 36 total.
- Required fields are checked in the PHP helper before database writes.
- Helper is connected to the Docker image and the `udo-configure.php` startup/configuration flow in the audit branch.
- The GitHub Actions workflow file was added, but the GitHub connector returned no workflow run or commit status for the checked push commits. Therefore PHP lint is **not reported as passed**.
- No Moodle database write, deployment, student-facing view, or learner submission was run in this iteration.

## 8. References

- Council of Europe, [CEFR descriptors search](https://www.coe.int/en/web/common-european-framework-reference-languages/cefr-descriptors-search).
- Council of Europe, [CEFR Companion Volume 2020 — mediation](https://rm.coe.int/cefr-companion-volume-with-new-descriptors-2020/16809ea0d4), particularly the mediation scales and the descriptors across A1–C2.
- Council of Europe, [CEFR overview](https://www.coe.int/en/web/portfolio/the-common-european-framework-of-reference-for-languages-learning-teaching-assessment-cefr-), including reception, production, interaction and mediation.

**Release note:** the 36 exercises improve the learning materials but do not complete the full A1–C2 programme. The programme still needs source-package reconciliation, additional practice and testing for all four skills, learner progression tests, assessment moderation and institutional adoption.
