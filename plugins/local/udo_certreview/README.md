# local_udo_certreview — QA prototype

Status: **ALPHA / QA branch only. Not installed in production.**

This component implements a separate academic review page for UDO English courses. It deliberately does not grade the existing Assignment sign-off. Instead, it validates all of the target student's required evidence and then completes a hidden manual-completion Page marker through Moodle's Completion API.

## Security model

- Course-level capability: `local/udo_certreview:approve`. It has no default archetype grants; an institution administrator must create/assign the Revisor académico role and grant this capability to that role in the specific UDO course.
- The target student is always selected from active course enrolments and must be able to submit course Assignments.
- The reviewer identity comes from Moodle's authenticated session. No reviewer ID is accepted from the browser.
- Before approval, the server rereads every required course module, grade item, final grade, rubric and per-user completion state.
- Every required graded activity must show `COMPLETION_COMPLETE_PASS`, not merely a viewed page, submitted assignment or grade value without completion.
- The course marker must be a hidden, unrestricted Page with manual completion, and it must be included in course completion criteria.
- The Custom Certificate must require exactly all learner evidence plus the marker.
- Approval is recorded in an audit table with student, reviewer, policy version, sequence, timestamp, comment, evidence JSON and SHA-256 hash.
- A Moodle lock and database transaction prevent concurrent duplicate decisions and ensure the marker update and audit row either both succeed or both roll back.
- The reviewer uses a separate page; it does not need to open the marker activity or ignore its availability restrictions.

## Required deployment preparation (not performed)

The existing UDO approval Assignment must be migrated to a hidden legacy item, and a new hidden Page marker with the same stable ID number `UDO-ENG-[level]-CERT-APPROVAL` must be created with manual completion. The old Assignment must be removed from course completion criteria. A builder change in the QA branch is intended to perform this migration idempotently.

For the Page marker, the builder must set `moodle/course:togglecompletion = CAP_PROHIBIT` for every existing role in that module context. Students and ordinary staff must not be able to mark it themselves; the local component changes completion only after a server-side approval decision. No direct gradebook or Assignment grade write is used.

## Reviewer setup

1. In a Moodle 5.2.6 test site, create a custom role named **Revisor académico UDO** with the normal course visibility needed for the review queue.
2. Grant only `local/udo_certreview:approve` in the relevant English course. Do not grant `moodle/course:ignoreavailabilityrestrictions` as a workaround.
3. Assign the reviewer in that course only after institutional authorization.
4. Open `/local/udo_certreview/index.php`, select the relevant English course and student.
5. Inspect every evidence row; the server will not enable approval if any prerequisite, grade threshold, rubric, completion state, marker or certificate condition fails.

## Important limits

- This component is a code prototype. It has not been installed on a Moodle database, run against real learner records, linted with PHP/Node, or tested for permission combinations.
- The approval marker builder is updated in the QA branch but production is unchanged.
- The plugin records approvals but does not yet implement a formal certificate revocation workflow. Revoke/invalidation of already issued Custom Certificate PDFs and public verification codes remains a separate release blocker.
- Data retention, legal basis, and handling of personal academic audit data require institutional approval.
- The current policy version and thresholds are copied from the code gates and have not been formally ratified by the institution.
- A successful code path does not establish legal authority to issue recognized academic degrees or external CEFR/MCER certification.

## Manual QA

1. A student cannot access the review queue or approve themselves.
2. A regular teacher can grade Writing/Speaking but cannot access the reviewer action.
3. A reviewer sees only courses where the capability has been granted.
4. Any missing quiz attempt, below-pass grade, missing rubric or incomplete activity blocks approval.
5. Editing POST fields or calling the handler without the capability does not bypass checks.
6. An incomplete student cannot receive approval even when the reviewer has access to the review queue.
7. A complete student can be approved once; repeated clicks are idempotent.
8. Two reviewers acting at the same time cannot create duplicate decisions.
9. The audit row stores the reviewer identity and evidence hash; the Page marker is completed through Moodle's supported API.
10. Certificate availability changes only after the marker is complete.
11. Direct Assignment grading and the student's manual completion toggle are blocked on the marker.
12. Privacy export/deletion and certificate revocation require separate acceptance tests.

No production deployment or paid external service is required to create or test this code in an already available free/local Moodle test environment.
