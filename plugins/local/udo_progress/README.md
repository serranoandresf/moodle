# UDO media progress (draft)

Local Moodle plugin that saves and restores the current user's playback position for the 36 unit-dialogue audio tracks (six per level) in the UDO English A1–C2 courses.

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

GitHub Actions run 36 completed successfully on an earlier feature-branch revision, using a clean Moodle 5.2.6 checkout and temporary PostgreSQL 17. It did not connect to the production campus.

- PHP lint passed on every plugin PHP file, and the exact ESM source parsed in Node.js 22.
- Moodle 5.2.6's Grunt toolchain generated the AMD distribution, and the clean generated file matched the committed `amd/build/player.min.js` byte-for-byte.
- The compiled player passed all nine deterministic cases: delayed first server read; matching offline retry; offline retry restored before Play while the first server read is delayed; incomplete retry discarded; programmatic resume/rewind seeks not generating duplicate writes; stale local retry discarded and the player rewound to a newer server revision; stale second-device write conflict; changed media hash invalidating the old retry; and a second write queued during an in-flight save with the first write's returned revision.
- A clean Moodle 5.2.6 installation with temporary PostgreSQL completed. Moodle's CLI upgrade installed `local_udo_progress` v2026121406, created `local_udo_media_progress`, loaded its plugin classes, and registered both AJAX functions, the footer hook and both cleanup observers.
- The previous-draft migration test removed the `revision` field, downgraded the plugin version, ran the actual upgrade callback, and confirmed that revision was restored at 1 while an existing saved position was preserved.
- XMLDB XML well-formedness and the expected fields/index invariants passed.
- Static checks confirmed that both AJAX endpoints explicitly reject already-authenticated guest sessions.
- A static review of the six course builders found all 36 expected dialogue filenames and matching A1–C2 player wrappers.

**Additional Moodle PHP API test — not yet passed:** a new isolated smoke test creates two student accounts and a Page activity, then directly calls the plugin's real Moodle external API methods. It is designed to verify server save/read persistence, two-user isolation, stale-revision conflict behaviour, media-hash replacement and rejection of a guest session. The first attempt reached the API test but Moodle's disposable CLI environment still reported its short-lived `upgraderunning` marker and stopped before exercising the endpoints. The test harness has since been changed to close that completed marker in a separate QA-only step, then use Moodle's standard bootstrap; the latest code has not yet produced a successful Actions run. Do not treat the PHP API smoke test as passed.

The earlier automated checks do not replace authenticated real-browser/device acceptance tests, Moodle privacy export/deletion exercises, actual database-lock concurrency tests or a backup/restore drill. The plugin remains uninstalled in production.

## Validation checklist before production

1. Build against Moodle 5.2.6 (plugin minimum is Moodle 5.2.0) and run PHP lint on every PHP file in this plugin.
2. Validate `db/install.xml` with Moodle's XMLDB tooling and verify the table's unique `(userid, cmid)` index and `cmid` cleanup index are created. There are intentionally no database foreign-key constraints: the module-deletion observer and Moodle Privacy API perform cleanup without blocking deletion.
3. Run Moodle's plugin validation and confirm that the external AJAX services are registered and callable only by an authenticated non-guest user with access to the Page activity. Verify the expected file hash is passed from the page hook and rejected if the stored audio has changed. Confirm that a stale `baserevision` returns a conflict without changing the server row.
4. As Student A, play an audio for at least 20 seconds, pause, sign out, sign in from a second browser/device, and verify the player resumes near the saved position.
5. Seek backwards and forwards; verify position saves while reported playback time does not count seeking as listening.
6. Disconnect the browser, continue briefly, close and reopen the browser, reconnect, and verify the local retry queue is sent to Moodle and a second device then sees the server-saved point.
7. Repeat with Student B and confirm Student A's progress is never returned to Student B.
8. Open the same activity in two browsers for one student. Save progress in one browser, then try to save from the older revision in the other; confirm that the older write is rejected and that the second player returns to the server-authoritative position, even when this requires seeking backwards from an unsent local retry.
9. Replace an audio file with a different content hash and confirm the old position is not restored.
10. Verify quiz, assignment, course-completion, grade and certificate states are unchanged by audio playback and seeking.
11. Test Moodle privacy context lookup, user enumeration, export, single-user deletion and multi-user deletion for one student.
12. Delete a test Moodle user and confirm their audio progress rows are cleaned up.
13. Test on desktop and mobile browsers, including Safari/iOS behaviour with HTML5 audio.
14. Delay the first server read while an offline retry is queued. Confirm its base revision is preserved until the server responds and a stale retry cannot overwrite a newer server revision. When the server has a newer confirmed position, remove the stale local retry and seek to the server point even if that means moving backwards.
15. Press Play before a delayed first server response arrives. Confirm any local retry position is restored immediately and a later server-confirmed position is applied before a lower-position write can replace it.
16. Start one save, continue playing or seek before that request returns, then allow the first write to succeed. Confirm the newer position is sent next using the revision returned by the first write.
17. Repeat the in-flight save case with both captures forced to the exact same millisecond timestamp. Confirm the monotonic sequence preserves the second position.
18. Attempt both AJAX functions with an already-authenticated Moodle guest session in a guest-enabled test course. Confirm both reject the request with a login exception.
19. Verify that restoring or rewinding the audio programmatically does not trigger an unnecessary save when the browser emits its `seeked` event.
20. Place an incomplete offline retry in local storage without a valid file hash or integer base revision and confirm it is removed rather than restored.
21. Test upgrade from the previous plugin schema: remove the draft `revision` field in an isolated database, set the previous plugin version, load Moodle's `upgradelib.php`, invoke `xmldb_local_udo_progress_upgrade(2026121405)`, and confirm the field, existing data and current plugin version are restored in the same process.
22. Re-run the Moodle 5.2.6 Grunt AMD build from a clean checkout and confirm that its output exactly matches the committed distribution file.

## Known limits

- The ESM source and Grunt-generated distribution now match Moodle 5.2.6's build requirements. The production Dockerfile intentionally does not install Node/npm/Grunt; code changes must be built in the Moodle 5.2.6 development toolchain before deployment.

- A network outage prevents immediate server writes. The retry queue can bridge ordinary interruptions on the same browser profile, but clearing browser storage, using private browsing, or losing the device before synchronization can lose unsent seconds. The server copy remains authoritative for all successfully synchronized progress.
- Browser and device audio policies affect autoplay and playback controls; this plugin never autoplays audio.
- No production student/teacher acceptance test has been completed yet.
