# local_udo_certreview — QA prototype

Status: **ALPHA / QA branch only. Not installed in production.**

This component implements a separate academic review page for UDO English courses. It does not grade the old Assignment sign-off. It validates the target learner's evidence on the server and then completes a hidden manual-completion Page marker through Moodle's Completion API.

## Security and evidence model

- Course-level capability: `local/udo_certreview:approve`. It has no default archetype grants. An institution administrator must create/assign the Revisor académico role and grant this capability only in the relevant UDO course.
- Target students are drawn from active course enrolments who can submit UDO Writing tasks. Prior review subjects remain visible in the queue even if their role/enrolment changes, so an old approval can still be invalidated.
- A reviewer cannot approve their own record. Anyone with the grading capability or the Revisor académico UDO approval capability is excluded from the student certification candidate list in that course.
- Reviewer identity comes from Moodle's authenticated session; no reviewer ID is accepted from the browser.
- Before approval, the server rereads each activity, grade item, final grade, Quiz attempt, Assignment submission, rubric instance/filling, Speaking feedback and per-user completion state.
- Moodle event observers react to a new/edited Assignment submission, a graded Assignment, a submitted Quiz attempt, a gradebook change/override, and a newly created Custom Certificate issue. A certificate issue is allowed only while the latest UDO approval, evidence hash and manual marker are all current. Otherwise the issue row/code is deleted and a system revocation decision is appended.
- A scheduled Moodle task revalidates every current approval every 15 minutes as a safety net for changes that do not emit an assessment event. It also sweeps for any residual Custom Certificate issue rows that appear after a revoke due to concurrent issuance. It uses the site's existing Moodle cron; it creates no separate process or external service.
- Every grade must be at/above the configured threshold and must not be overridden or excluded in the gradebook.
- The active rubric definition itself (criteria, levels and scores) is fingerprinted. The saved Assignment grade must equal Moodle's calculated rubric score, and the rubric must not have been edited after that grade was saved.
- Each Quiz prerequisite needs a real, finished, non-preview attempt and a matching Moodle Quiz grade.
- Each Writing prerequisite needs a submitted Moodle online-text record with nontrivial text, a matching Assignment grade from the same attempt, a submission not edited after grading, and an active rubric instance whose every criterion has a selected level. The grade must also match Moodle's grade calculated from that rubric, and the rubric itself must not have been changed after the grade was saved.
- Final Speaking is a no-upload Assignment: the teacher must complete the rubric and structured Moodle comments with a valid past date, duration, evaluator matching the authenticated grader, and a substantive observation. HTML paragraph/line-break formatting in Moodle feedback is normalized before those fields are checked.
- The certificate marker must be a hidden, unrestricted Page with manual completion and a course-completion criterion. The Custom Certificate availability condition must be the AND of all exact academic prerequisites plus that marker.
- The local approval action uses its own course capability, a Moodle lock, a delegated DB transaction, the evidence hash and a unique sequence. It never writes Assignment or Gradebook grades.
- Moodle's `completion_info::update_state()` sets the marker for the target student only after server-side validation.
- If a previously approved evidence record changes or becomes invalid, the UI allows an authorized reviewer to invalidate the approval. The marker returns to incomplete and an append-only `revoke` decision is recorded. If evidence still passes but changed, the reviewer must revalidate it before restoring the marker.
- Privacy API exports and deletes data where a user was the target student or the reviewer.

## Marker migration

The certificate builder migrates the old hidden, graded Assignment sign-off to a legacy idnumber and removes it from course completion. It creates a hidden Page marker with the stable idnumber `UDO-ENG-[level]-CERT-APPROVAL`, manual completion, no availability rule and no grade. It prohibits the native manual-completion toggle for all roles that exist at migration time. Legacy Assignment grading is prohibited for existing roles. Post-gate checks require these conditions.

Do not grant `moodle/course:ignoreavailabilityrestrictions` as a way to expose the old Assignment; the separate review queue is the only supported path.

## Reviewer setup

1. In a Moodle 5.2.6 test site, create a custom role named **Revisor académico UDO**.
2. Grant only `local/udo_certreview:approve` in the relevant English course, after formal institutional authorization.
3. Assign the reviewer in that course only.
4. Open `/local/udo_certreview/index.php`, select the level and target student.
5. Review every evidence row. The server will reject any missing, invalid, overridden, incomplete or misconfigured prerequisite.

## Validation status and blockers

- Code exists in the isolated QA branch only.
- `tests/lint.sh` is included but has not yet been run against the complete plugin tree in this environment.
- The plugin has not been installed in a Moodle 5.2.6 database or exercised with independent student/teacher/reviewer accounts.
- The builder migration, access capabilities, evidence gates, completion API calls, concurrency and Privacy API need integration testing in an existing free/local Moodle test environment.
- The AMD/media-resume prototype is separate; neither plugin is active in production.
- The stale-approval invalidation path deletes matching `customcert_issues` records through the pinned Custom Certificate `issue_repository` API and triggers its `issue_deleted` event. The pinned public verifier reads that table, so the old code should stop verifying. The event-observer and scheduled-task paths are **not runtime-tested**; QA must prove public verification rejects an old code and the audit record keeps its issue ID/code hash. A downloaded PDF file cannot be physically recalled, although its QR/code will no longer verify.
- The policy version and thresholds are copied from current builders; institutional ratification is still pending.
- No legal authority to award official degrees or external CEFR/MCER certification is established by this plugin.

## Manual QA matrix

1. Student cannot access the review queue or approve themselves.
2. Regular teacher may grade assigned Writing/Speaking but cannot access the reviewer action.
3. Reviewer can access only courses where the dedicated capability is granted.
4. Missing Quiz attempt, below-pass grade, overridden/excluded grade, missing online text, missing rubric criterion or incomplete Moodle activity blocks approval.
5. Writing file upload cannot substitute for the expected online-text evidence.
6. Speaking without a matching grader identity, valid past observation date, duration and substantive notes blocks approval.
7. Manipulated POST fields or direct endpoint calls without the capability do not bypass the checks.
8. Evidence changes after approval are detected by hash; stale marker can be invalidated or revalidated with a new audit sequence.
9. Two simultaneous reviewers cannot create duplicate effective decisions.
10. Privacy export/deletion handles both target and reviewer identities.
11. After invalidation, the public Custom Certificate verifier rejects the old code and the audit trail retains the issue ID/code hash.
12. New/edited Writing submissions, new Quiz attempts and teacher grade changes automatically invalidate a previously approved record and remove its public code.
13. A manual grade/configuration change without a direct assessment event is detected by the 15-minute Moodle cron reconciliation task.

No production deployment or paid external service is required for this code prototype.
