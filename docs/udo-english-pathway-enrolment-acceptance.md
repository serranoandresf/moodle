# UDO English A1–C2 — Automatic progression acceptance tests

**Status:** configuration code added to the audit branch; no Moodle deployment or live enrolment has been performed.  
**Plugin:** `enrol_coursecompleted` v5.4.1, pinned to commit `0d435de0ec1fed7553ff0cc9890f282bd4bee3c8`.  
**Moodle target:** 5.2.6 (Moodle version code 2026042006); plugin declares `requires=2026042000` and supports Moodle 5.2/5.3.

## 1. Intended progression

| Completed course | Automatically opens enrolment in |
|---|---|
| UDO-ENG-A1 | UDO-ENG-A2 |
| UDO-ENG-A2 | UDO-ENG-B1 |
| UDO-ENG-B1 | UDO-ENG-B2 |
| UDO-ENG-B2 | UDO-ENG-C1 |
| UDO-ENG-C1 | UDO-ENG-C2 |

The automatic enrolment method is added to the **target** course and references the **source** course that must be completed. Each enrolment assigns Moodle's Student role, lasts indefinitely, sends no automatic welcome email, does not copy groups, and does not unenrol the learner from the preceding course.

## 2. What Moodle considers completion

The source course must have completion tracking enabled and actual course-completion criteria configured. The UDO builders create grade-based criteria for required unit quizzes, Writing assignments, the level-achievement assessment, final Writing/Speaking review and the final academic sign-off. Course-completion aggregation is configured as ALL.

The enrolment plugin reacts to the course-completed event. Moodle recalculates automatic course completion through scheduled tasks; the Railway entrypoint runs Moodle cron once per minute. The next course should become available after Moodle registers the source course as complete and processes the resulting enrolment event.

A view of a lesson page, an incomplete quiz, a Writing submission without a passing teacher grade, or a certificate page visit does not by itself complete the course.

## 3. Plugin and configuration

The plugin is free/open source (GPLv3 or later) and is pinned to a specific upstream commit in the Dockerfile. Its installation hook enables the enrolment method in Moodle. The UDO helper `udo-english-pathway.php` then creates exactly five target-course enrolment instances, one for each adjacent level pair.

The helper:
- refuses to configure a link if its source or target course is missing;
- refuses to configure a link if course completion is disabled or no completion criteria exist in the source;
- creates a missing instance but preserves an existing instance rather than creating a duplicate;
- checks the Student role, enabled status, source course, no-email option, no group copying or group filter, immediate start, no enrolment date window, no automatic unenrolment and unlimited enrolment duration;
- does not change course grades, attempts, activity completion records, previous course enrolments or course content;
- refuses to silently reactivate an enrolment method that a site administrator deliberately disabled or silently overwrite a custom configuration.

The pinned plugin source defines the relevant instance fields as follows: `customint1` is the completed source course; `customint2` controls the welcome email; `customint3` copies matching group memberships; `customint4` can delay the new enrolment start; `customint5` attempts to unenrol the learner from the source; `customtext2` stores a JSON group filter; and `enrolstartdate`/`enrolenddate` control when the enrolment instance is active. The standard UDO route requires the email, group-copy, delayed-start, group-filter, auto-unenrol and date-window controls to remain off/empty. The helper now rejects an existing instance if any of those settings differ rather than silently accepting a path that might omit learners or remove their previous enrolment.

## 4. Required tests

| Test | Action | Expected result |
|---|---|---|
| PTH-01 | Install/update Moodle image with the pinned plugin | Moodle upgrade recognises and installs the plugin; site configuration reports the method enabled. |
| PTH-02 | Create a fictitious ordinary learner and enrol only in A1 | Learner has Student role in A1 and no enrolment in A2–C2. |
| PTH-03 | Leave one required A1 quiz incomplete | No A2 enrolment occurs. |
| PTH-04 | Submit A1 Writing but leave it ungraded | No A2 enrolment occurs. |
| PTH-05 | Grade A1 Writing below its provisional pass mark | No A2 enrolment occurs. |
| PTH-06 | Complete all A1 criteria and receive the separate academic sign-off | Moodle records A1 course completion and the plugin enrols the learner in A2 with Student role. |
| PTH-07 | Check after enrolment | A1 enrolment and all A1 records remain; A2 enrolment is unlimited; no email is sent; no other level is enrolled. |
| PTH-08 | Complete A2, B1, B2 and C1 in order | Each completion enrols the learner in exactly the next level. |
| PTH-09 | Rerun `udo-configure.php` | No duplicate instances; all five links remain enabled and unchanged. |
| PTH-10 | Disable a link intentionally and rerun configuration | The script detects the disabled instance and fails with a clear message rather than silently reactivating it. |
| PTH-11 | Use a separate learner with incomplete previous course | It is not enrolled by the plugin even when another learner completes the source course. |
| PTH-12 | Verify a learner who completed A1 before plugin installation | Do not presume automatic backfill; identify past completers and process them through an approved reconciliation step. |
| PTH-13 | Manually enrol a learner in a higher level as staff | This is an administrative override; document who authorised it and why. The plugin does not revoke an existing manual enrolment. |
| PTH-14 | Reuse an instance with group filter, group-copy, delayed start or enrolment date window enabled | The helper refuses the instance with an explicit mismatch; no learner is silently skipped, delayed or unenrolled. |

## 5. Admission and exception policy

The normal admission route must enrol a new student in **A1 only**. Once the A1 course is complete, Moodle enrols that student in A2, and so on. The public self-registration setting remains disabled; a staff member controls the initial admission.

The automatic plugin is not a universal access-denial rule. It does not remove a person who has already been manually enrolled in a higher course. Therefore:
- admissions staff must not pre-enrol ordinary learners in A2–C2;
- any early placement or manual override must be approved and recorded by the academic authority;
- before release, audit existing enrollments in A2–C2 and reconcile any students who were enrolled there early;
- evaluate whether an additional cross-course availability restriction is needed if staff should not be able to grant early access through normal manual enrolment.

## 6. Historical completions

The plugin's upstream Moodle 5.2 documentation states that it enrols users when the completion event occurs; learners who completed a source course before the automatic enrolment instance was added must be enrolled manually. The UDO helper deliberately does not silently bulk-enrol past completers during every startup. A one-time, audited reconciliation is required after checking the historical completion record and the learner's current status. This avoids unexpected enrolment changes during deployment.

## 7. Evidence required before release

For each of the five transitions, preserve:
- source and target course idnumbers and IDs;
- enrolment instance ID, status, role, source-course ID, duration and welcome-mail configuration;
- the learner's source-course completion record and timestamp;
- the resulting target-course `user_enrolments` record and role assignment;
- proof that the preceding course's enrolment, attempts, grades and completion records remain unchanged;
- event/task logs demonstrating the transition;
- the outcome for incomplete learners, past completers and manual exceptions.

## 8. Limits

The plugin provides sequential automatic enrolment; it is not a proctored CEFR examination and it does not validate language competence. The existing course completion thresholds and rubrics remain provisional until formally adopted. The enrolment chain has only been inspected statically in this audit branch. The pinned plugin version and its instance-field behavior were compared against the UDO helper, but no actual enrolment events or historical backfill were exercised. It has not yet been executed against a Moodle database with ordinary learners. Do not report the A1–C2 pathway as tested or finished until PTH-01–PTH-13 have evidence.
