# local_udo_mediaresume — QA scaffold

Status: ALPHA 0.1.0 (plugin version 2026121703) / QA branch only. Not installed in production.

This local Moodle plugin prototype stores the last server-confirmed position of audio/video files embedded in Moodle Page activities. It is designed for the current UDO media layout (Moodle Page file area, itemid 0, root filename).

## What it does

- Registers an AMD controller only on visible Page activities for authenticated, non-guest users who can view the activity.
- Detects HTML5 audio/video sources served from the same Moodle origin and Page file area, whether Moodle uses slash-argument URLs or the `?file=` URL form. External-domain media is ignored. The server separately verifies that the exact filename is an embedded `src` reference inside the Page content; a filename appearing only in ordinary text or `data-src` is rejected. The browser also compares the URL's Moodle context ID with the current Page context ID, so a same-named file from another Page cannot share resume state.
- Uses Moodle core/ajax external services, not a custom unauthenticated endpoint.
- Stores progress in PostgreSQL by user, course module, filename and Moodle content hash.
- Uses optimistic version numbers and Moodle locks so one device cannot silently overwrite a newer server-confirmed position.
- Shows the last confirmed position and asks the learner to choose Resume or Start from the beginning when progress exists. A saved point at the very end is offered as a replay-from-start action, not as an immediate seek to the end.
- Preloads the required language strings into the page so connection errors can still be shown without a second translation request. After a transient failure it retries the initial progress lookup every 15 seconds and immediately when connectivity returns; it shows a warning when a save fails or another device has newer progress.
- Does not award grades, mark activity completion, or treat a media page view as Listening evidence.
- Implements Moodle Privacy API metadata, export and deletion.

## Important limits

- The current pilot builders store audio files at the root of Moodle Page file areas. Nested file paths are not supported by this first scaffold.
- The current UDO Page builders use audio elements. The controller recognises video elements for future use, but the project does not yet have an approved video delivery path.
- This first version tracks only files in a Moodle Page activity's `mod_page/content` file area. Audio embedded in Quiz question text (for example, the A2 achievement exam) is not tracked by this plugin; Moodle still stores the Quiz attempt, but this plugin does not resume the question-level audio position.
- Browser-unload saves are best-effort only. The last server acknowledgement is authoritative. The periodic save interval is 15 seconds, so a sudden failure may lose up to one interval of unconfirmed playback.
- Seeking to the end does not mark anything complete or award a grade.
- A resource with a new content hash receives a separate progress record; an old position is never applied to a different media version.
- A placeholder AMD loader artifact is present under amd/build and currently mirrors the source file. It has not yet been compiled/minified with Moodle's Grunt toolchain. Rebuild it with the Moodle AMD build process before release. This scaffold has not yet been tested against a live Moodle 5.2.6 database. It must pass PHP/JS lint, install, AJAX, privacy and cross-device tests in an isolated environment before deployment.

## Manual QA matrix

1. Log in as a normal student and open a visible Page containing one of the UDO embedded audio files. Confirm that external-domain audio and ordinary links are not tracked.
2. Confirm that an actual `@@PLUGINFILE@@/filename` reference inside an audio/video/source `src` is accepted, while filename-only page text and `data-src` are rejected by the server endpoint.
3. Open a second Page with a media file using the same filename. Confirm that the other Page's context ID prevents cross-activity progress reuse.
4. Play for 45–60 seconds and pause. Confirm that the UI reports a server acknowledgement and the database row is keyed to the current authenticated user, Page module, filename and content hash.
5. Open the same Page as the same user on a second browser/device. Resume from the last server-confirmed point.
6. Keep both devices open. Save progress on the first; submit a stale version from the second. The stale request must receive a conflict and must not overwrite the newer record.
7. Disconnect the network while playing. The UI must report that the last update was not confirmed. Restore connectivity and confirm that the saved progress can be retrieved again.
8. With previous progress present, choose Start from the beginning. Confirm that zero is saved to the server and the old position is not offered on the next visit.
9. Start playback while the initial lookup is pending. When a saved position is returned, playback must pause and the learner must choose Resume or Start from the beginning.
10. Replace the media file with different content but the same filename. Confirm the new content hash receives a separate record and the old position is not applied.
11. Seek to the end without listening. No grade, certificate gate or activity completion may be generated.
12. Test pause/seek while a save request is in flight; the final forced position should be sent after the current request settles without an endless retry on network failure.
13. Export and delete the user's data through Moodle's Privacy API.
14. Confirm a student who cannot view the Page is denied by both endpoints; a guest and an unauthenticated request must also be denied.
15. Confirm ordinary Quiz and Assignment completion, grades and certificate eligibility remain unchanged.

## Installation note

The repository Dockerfile copies the plugins tree into Moodle's public directory. This plugin therefore lives at plugins/local/udo_mediaresume/ in the repository and maps to public/local/udo_mediaresume/ in the image. The QA branch is not connected to Railway production. Do not change main or deploy this scaffold until all tests and privacy review are complete.
