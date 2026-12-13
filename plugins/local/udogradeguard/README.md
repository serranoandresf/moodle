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
  (granted by default to Manager and Editing teacher archetypes).

The plugin observes both Assignment grading and direct Gradebook edits. If a
grade is self-awarded or the actor is not authorised, it clears the Assignment
mark and Gradebook mark and explicitly leaves the approval activity incomplete.
It does not observe or alter ordinary assignments, quizzes, or course grades.

The plugin stores no new learner profile data. Moodle's existing Assignment and
Gradebook history retains the grading trail.

## Release requirements

Before production, test with separate learner and marker accounts, including
direct Gradebook overrides, repeated edits, locked grades, and the
course-completion/certificate task. The normal Moodle upgrade on an approved
deploy installs the plugin.
