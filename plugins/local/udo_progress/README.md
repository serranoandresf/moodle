# UDO media progress (draft)

Local Moodle plugin that saves and restores the current user's playback position for the six unit-dialogue audio tracks in the UDO English A1–C2 courses.

## Scope

- Tracks only audio files embedded in UDO English unit Page activities, using the existing `udo-<level>_uNN_dialogue.mp3` naming convention.
- Stores one record per Moodle user and Page activity in the Moodle database.
- The page hook supplies the exact Moodle file content hash rendered for that lesson. Both restore and save verify the current hash; a stale page or retry buffer cannot write a position into a replacement audio file.
- Each saved row has a monotonic revision. The server accepts a write only when its base revision still matches, so an older browser or offline retry cannot overwrite progress saved by another device after its last read. On conflict, the player returns to the server-authoritative point.
- Restores the server-saved position after the same learner signs in on another device.
- Saves during playback (about every five seconds), on pause, on seeking, and when the page becomes hidden.
- Uses browser local storage only as a temporary retry queue when a server request fails or the connection is interrupted. It is namespaced by Moodle user, course-module and filename. It is not the source of truth; pending data is sent to Moodle when connectivity returns or that page is opened again.
- Uses Moodle's AJAX external API, requires a logged-in non-guest account, validates the activity context, and checks the `mod/page:view` capability.
- Includes Moodle Privacy API metadata, context and user enumeration, export, single-user deletion and multi-user deletion support.
- Removes stored rows when the corresponding Moodle course-module activity or Moodle user account is deleted.
- Includes an upgrade script for installations that used an earlier draft schema without the revision field.

## Academic integrity

This plugin does **not**:
- mark a Moodle activity complete;
- assign or change a grade;
- approve a quiz, assignment, course or certificate;
- assert that the learner paid attention, understood the audio or completed an assessment.

The reported playback seconds are client telemetry and can be manipulated. They are useful for resuming study only and must never be used as assessment evidence. The existing quiz attempts and teacher-reviewed assignments remain the academic evidence.

## Installation

The repository Dockerfile copies `plugins/` into Moodle's plugin directory. Moodle's existing startup process runs the CLI upgrade when it detects a new plugin. No separate paid service or database is required.

This branch is a proposal and is not installed on the live campus. Do not merge or deploy until the validation checklist below passes.

## Checks run during draft review

The following checks have been performed against the branch source. They are useful regression checks, but do not replace Moodle acceptance testing:

- The exact ESM source parses in Node.js 22.
- Moodle 5.2.6's own Grunt toolchain successfully transpiled/minified the ESM module into the AMD distribution file in `amd/build/player.min.js`; this generated file is committed to the branch.
- GitHub Actions ran PHP lint on every plugin PHP file, the ESM syntax check, the actual Moodle 5.2.6 Grunt build, and XML/schema invariant checks successfully.
- A controlled harness executing the exact AMD module passed these scenarios: a delayed first server read after playback starts; a matching offline retry; a stale second-device revision conflict; a changed media hash that discards the old retry; and a second save queued during an in-flight write using the revision returned by the first write.
- A static review of the six course builders found all 36 expected dialogue filenames and matching A1–C2 player wrappers.

These checks do not execute Moodle's AJAX dispatcher, PHP, XMLDB installation/upgrade, real browser media stack, database locking or authenticated end-to-end student flows.

## Validation checklist before production

1. Build against Moodle 5.2.6 (plugin minimum is Moodle 5.2.0) and run PHP lint on every PHP file in this plugin.
2. Validate `db/install.xml` with Moodle's XMLDB tooling and verify the table's unique `(userid, cmid)` index and `cmid` cleanup index are created. There are intentionally no database foreign-key constraints: the module-deletion observer and Moodle Privacy API perform cleanup without blocking deletion.
3. Run Moodle's plugin validation and confirm that the external AJAX services are registered and callable only by an authenticated non-guest user with access to the Page activity. Verify the expected file hash is passed from the page hook and rejected if the stored audio has changed. Confirm that a stale `baserevision` returns a conflict without changing the server row.
4. As Student A, play an audio for at least 20 seconds, pause, sign out, sign in from a second browser/device, and verify the player resumes near the saved position.
5. Seek backwards and forwards; verify position saves while reported playback time does not count seeking as listening.
6. Disconnect the browser, continue briefly, close and reopen the browser, reconnect, and verify the local retry queue is sent to Moodle and a second device then sees the server-saved point.
7. Repeat with Student B and confirm Student A's progress is never returned to Student B.
8. Open the same activity in two browsers for one student. Save progress in one browser, then try to save from the older revision in the other; confirm that the older write is rejected and that the second player returns to the server-authoritative position.
9. Replace an audio file with a different content hash and confirm the old position is not restored.
10. Verify quiz, assignment, course-completion, grade and certificate states are unchanged by audio playback and seeking.
11. Test Moodle privacy context lookup, user enumeration, export, single-user deletion and multi-user deletion for one student.
12. Delete a test Moodle user and confirm their audio progress rows are cleaned up.
13. Test on desktop and mobile browsers, including Safari/iOS behaviour with HTML5 audio.
14. Delay the initial server progress read while an offline retry is present and playback is queued. Confirm the saved retry baseline is preserved until the server responds, matching revisions can synchronize, and a stale revision is rejected without overwriting the server row.
15. Delay the initial server read or temporarily disconnect the browser, then let a student press Play before the server responds. When the response returns with a later saved position, verify the player seeks forward to the confirmed server point before any lower-position write can replace it.
16. Start one save, continue playing or seek before that request returns, then allow the first write to succeed. Confirm the newer position is sent next using the revision returned by the first write (for example, revision 4 followed by revision 5), rather than being lost or rejected as stale.
17. Repeat the in-flight save case while both captures have exactly the same millisecond timestamp. Confirm the second position is still sent using the next server revision; save ordering must not depend on wall-clock timestamp uniqueness.
18. Re-run the Moodle 5.2.6 Grunt AMD build from a clean checkout and confirm that its output exactly matches the committed distribution file.
18. Begin with a matching offline retry in local storage, delay the first Moodle read, and press Play as soon as metadata loads. Confirm the browser restores the local position before playback can overwrite it, then syncs the latest position with the matching server revision.
19. Queue two different positions while the first save is still in flight, forcing both updates to share the same millisecond timestamp. Confirm a monotonic in-memory sequence keeps the second position dirty and sends it using the revision returned by the first save.
20. Attempt both AJAX functions with an already-authenticated Moodle guest session in a guest-enabled test course. Confirm both reject the request with a login exception; `require_login(..., false, ...)` alone is not sufficient to exclude an existing guest session.

## Known limits

- The ESM source and Grunt-generated distribution now match Moodle 5.2.6's build requirements. The production Dockerfile intentionally does not install Node/npm/Grunt; code changes must be built in the Moodle 5.2.6 development toolchain before deployment.

- A network outage prevents immediate server writes. The retry queue can bridge ordinary interruptions on the same browser profile, but clearing browser storage, using private browsing, or losing the device before synchronization can lose unsent seconds. The server copy remains authoritative for all successfully synchronized progress.
- Browser and device audio policies affect autoplay and playback controls; this plugin never autoplays audio.
- No production student/teacher acceptance test has been completed yet.
