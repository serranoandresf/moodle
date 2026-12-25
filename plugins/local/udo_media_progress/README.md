# UDO Media Progress (alpha)

This local Moodle plugin is a candidate implementation for server-side playback checkpoints. It is not deployed to production.

## First supported scope

- Moodle 5.2.6 or later in the 5.2 line.
- Authenticated students only; guest access is rejected.
- Audio/video elements explicitly tagged in a Moodle Page activity.
- Media must be a Moodle mod_page/content stored file in the same module context.
- Resource identity combines the stable Page idnumber and Moodle's stored-file content hash.
- One row per user, course module, stable resource key and immutable file version.
- Moodle database is the source of truth. Browser storage is only a temporary offline queue.

The initial integration is intentionally restricted to Page file areas. Quiz question audio and third-party media are not accepted by the external functions until their contexts and file areas have been separately reviewed.

## Add the player attributes

The Page activity audio element must contain:

~~~html
<audio controls preload="none"
       data-udo-media-progress="1"
       data-udo-media-resource="UDO-ENG-A2-U01"
       data-udo-media-contenthash="40-character-Moodle-file-content-hash">
  ...
</audio>
~~~

The resource key must exactly equal the Page course-module idnumber. The content hash is returned by the Moodle stored file get_contenthash() method. Do not compute it from an untrusted browser URL.

## Concurrency and academic separation

Each write carries a UUID checkpoint id and the revision last read from the server. The repository uses a conditional database update; a stale device receives the latest server checkpoint and cannot overwrite it. Repeated writes with the same checkpoint id are idempotent. Seeking backward changes the resume position but never decreases the stored furthest position.

Playback state is technical continuity data only. The plugin does not call Moodle completion, gradebook, quiz attempt, assignment submission or certificate APIs. A 100% playback position does not approve Listening or Speaking and does not complete a course criterion.

## Privacy

The plugin registers Moodle privacy metadata, exports the user's stored checkpoints, and deletes them through the standard plugin and user-list privacy request APIs. The initial version does not add a teacher-facing progress dashboard or retention-based deletion job.

## Installation and testing

Copying this directory into Moodle's public/local/udo_media_progress and running the Moodle CLI upgrade installs the table and AJAX services. The UDO Dockerfile in the candidate branch copies plugins/ into Moodle's public plugin directory.

The hook callback is guarded during initial installation and plugin upgrade. The media endpoint additionally requires an active enrolment, `mod/page:view`, a visible Page module and an actual `audio/*` or `video/*` Moodle stored file in that module context.

The plugin and player are alpha candidate code. `amd/build/player.min.js` currently contains the same functional source as `amd/src/player.js` so the Moodle page loader resolves the same logic; it has not been compiled or minified by Moodle Grunt. Before any deployment, run PHP lint, XMLDB validation, the Moodle AMD build, PHPUnit, Moodle upgrade in an isolated site, AJAX authorization tests, two-device concurrency tests and backup/restore tests. Do not deploy to the live UDO site based only on static review.
