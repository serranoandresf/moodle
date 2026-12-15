<?php
defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'UDO audio progress';
$string['privacy:metadata:local_udo_media_progress'] = 'Stores the current user\'s resume position for UDO English lesson audio in Moodle.';
$string['privacy:metadata:local_udo_media_progress:userid'] = 'The Moodle user whose audio resume position is stored.';
$string['privacy:metadata:local_udo_media_progress:cmid'] = 'The Moodle Page activity containing the audio.';
$string['privacy:metadata:local_udo_media_progress:filename'] = 'The unit dialogue audio filename.';
$string['privacy:metadata:local_udo_media_progress:filehash'] = 'The content version identifier used to prevent resuming into a changed audio file.';
$string['privacy:metadata:local_udo_media_progress:revision'] = 'The internal revision number used to prevent older browser sessions overwriting newer progress.';
$string['privacy:metadata:local_udo_media_progress:position'] = 'The last playback position saved in seconds.';
$string['privacy:metadata:local_udo_media_progress:furthestposition'] = 'The furthest playback position reported by the player.';
$string['privacy:metadata:local_udo_media_progress:duration'] = 'The audio duration in seconds.';
$string['privacy:metadata:local_udo_media_progress:reportedplaybackseconds'] = 'Approximate playback seconds reported by the browser; this is not proof of learning or an assessment result.';
$string['privacy:metadata:local_udo_media_progress:timecreated'] = 'The time when the first resume record was created.';
$string['privacy:metadata:local_udo_media_progress:timemodified'] = 'The time when the resume record was last updated.';
