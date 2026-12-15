# UDO academic approval separation guard

This local Moodle 5.2 plugin enforces separation of duties for the six hidden
UDO certificate-approval assignments:

- UDO-ENG-A1-CERT-APPROVAL
- UDO-ENG-A2-CERT-APPROVAL
- UDO-ENG-B1-CERT-APPROVAL
- UDO-ENG-B2-CERT-APPROVAL
- UDO-ENG-C1-CERT-APPROVAL
- UDO-ENG-C2-CERT-APPROVAL

An approval mark is accepted only when:
- the grading user is a different Moodle account from the learner; and
- the grading user has the module capability local/udogradeguard:approve
  (granted by default to the Manager archetype only; Editing teacher is not
  authorised by default).

The plugin observes Assignment grading and Gradebook changes. A human actor must
be a different account from the learner and hold the approval capability. When
Moodle emits a system/CLI regrade event (`core\event\base::USER_OTHER`), the
plugin has no human actor to inspect, so it preserves the grade only when the
existing `assign_grades` record identifies a distinct reviewer whose capability
is valid in the module context. Missing, null, self or unauthorised Assignment
records are rejected. Manual Gradebook edits continue to be checked against
the actual actor. Rejected marks are cleared in Assignment and Gradebook and the
approval activity is explicitly left incomplete. Ordinary assignments, quizzes
and other course grades are not altered.

The plugin stores no new learner profile data. Moodle's existing Assignment and
Gradebook history retains the grading trail.

## Release requirements

Before production, test with separate learner and marker accounts, including
direct Gradebook overrides, repeated edits, locked grades, and the
course-completion/certificate task. The normal Moodle upgrade on an approved
deploy installs the plugin.
