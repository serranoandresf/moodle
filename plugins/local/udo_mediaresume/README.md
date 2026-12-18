# local_udo_mediaresume — QA scaffold

Status: ALPHA 0.1.0 (plugin version 2026121701) / QA branch only. Not installed in production.

This local Moodle plugin prototype stores the last server-confirmed position of audio/video files embedded in Moodle Page activities. It is designed for the current UDO media layout (Moodle Page file area, itemid 0, root filename).

## What it does

- Registers an AMD controller only on visible Page activities for authenticated, non-guest users who can view the activity.
- Detects HTML5 audio/video sources served from the same Moodle origin and Page file area, whether Moodle uses slash-argument URLs or the `?file=` URL form. External-domain media is ignored.
- Uses Moodle core/ajax external services, not a custom unauthenticated endpoint.
- Stores progress in PostgreSQL by user, course module, filename and Moodle content hash.
- Uses optimistic version numbers and Moodle locks so one device cannot silently overwrite a newer server-confirmed position.
- Shows the last confirmed position and asks the learner to choose Resume or Start from the beginning when progress exists. A saved point at the very end is offered as a replay-from-start action, not as an immediate seek to the end.
- Preloads the required language strings into the page so connection errors can still be shown without a second translation request; retries the initial progress lookup when connectivity returns and displays a warning when a save fails or another device has newer progress.
- Does not award grades, mark activity completion, or treat a media page view as Listening evidence.
- Implements Moodle Privacy API metadata, export and deletion.

## Important limits

- The current pilot builders store audio files at the root of Moodle Page file areas. Nested file paths are not supported by this first scaffold.
- The current UDO builders use audio elements. The controller recognises video elements for future use, but the project does not yet have an approved video delivery path.
- Browser-unload saves are best-effort only. The last server acknowledgement is authoritative. The periodic save interval is 15 seconds, so a sudden failure may lose up to one interval of unconfirmed playback.
- Seeking to the end does not mark anything complete or award a grade.
- A resource with a new content hash receives a separate progress record; an old position is never applied to a different media version.
- A placeholder AMD loader artifact is present under amd/build and currently mirrors the source file. It has not yet been compiled/minified with Moodle's Grunt toolchain. Rebuild it with the Moodle AMD build process before release. This scaffold has not yet been tested against a live Moodle 5.2.6 database. It must pass PHP/JS lint, install, AJAX, privacy and cross-device tests in an isolated environment before deployment.

## Manual QA matrix

1. Open a Page containing an audio file while logged in as a normal student; test both slash-argument and `?file=` Moodle URL formats where the server supports them.
2. Play for 45–60 seconds and pause. Confirm the UI reports a server acknowledgement.
3. Open the same Page as the same student on a second browser/device. Resume from the last confirmed point.
4. Keep both devices open. Save progress on the first; attempt a stale save from the second. The stale client must receive a conflict and must not overwrite the newer record.
5. Disconnect the network while playing. The UI must report that the last update was not confirmed; restore connectivity and confirm the initial lookup can be retried.
6. If a saved position exists, use Start from the beginning; confirm the server records position zero.
7. Pause or seek while a save request is in flight; confirm one final forced position is saved after the current request settles.
6. When previous progress exists, choose Start from the beginning; confirm that zero is saved to the server and the old position is not offered again.
7. Start playback while the initial lookup is still pending; when progress is found, playback must pause and the learner must choose Resume or Start from the beginning.
6. Replace the file with different content. The old position must not be applied to the new content hash.
7. Seek to the end without listening. No grade or activity completion may be generated.
8. Export and delete user data through Moodle's Privacy API.
9. Confirm students who cannot view the Page are denied by both endpoints.
10. Confirm normal Quiz and Assignment completion remain unchanged.

## Installation note

The repository Dockerfile copies the plugins tree into Moodle's public directory. This plugin therefore lives at plugins/local/udo_mediaresume/ in the repository and maps to public/local/udo_mediaresume/ in the image. The QA branch is not connected to Railway production. Do not change main or deploy this scaffold until all tests and privacy review are complete.
