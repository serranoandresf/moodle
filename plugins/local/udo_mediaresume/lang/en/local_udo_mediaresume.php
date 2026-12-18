<?php
defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'UDO audio and video resume';
$string['privacy:metadata:local_udo_mediaresume'] = 'Stores the last server-confirmed media position to help a learner resume a resource on another device. It does not record a grade or prove that the learner listened to the content.';
$string['privacy:metadata:local_udo_mediaresume:userid'] = 'Identifier of the user who owns the progress record.';
$string['privacy:metadata:local_udo_mediaresume:cmid'] = 'Moodle activity containing the media resource.';
$string['privacy:metadata:local_udo_mediaresume:filename'] = 'Media filename within the activity.';
$string['privacy:metadata:local_udo_mediaresume:contenthash'] = 'File hash used to distinguish resource versions.';
$string['privacy:metadata:local_udo_mediaresume:positionms'] = 'Last server-confirmed position in milliseconds.';
$string['privacy:metadata:local_udo_mediaresume:durationms'] = 'Duration reported by the player in milliseconds.';
$string['privacy:metadata:local_udo_mediaresume:version'] = 'Concurrency version used to avoid overwriting newer progress.';
$string['privacy:metadata:local_udo_mediaresume:timemodified'] = 'Time of the last server confirmation.';
$string['privacy:exportpath'] = 'Media progress';
$string['resume_from'] = 'Saved server progress found at {$a}.';
$string['resume_button'] = 'Resume';
$string['ready_to_track'] = 'Progress will be saved after playback starts.';
$string['progress_unavailable'] = 'Saved progress could not be retrieved. Playback is not confirmed as synchronised.';
$string['progress_saved'] = 'Progress confirmed by the server: {$a}.';
$string['progress_not_confirmed'] = 'The latest progress could not be confirmed. Last saved position: {$a}.';
$string['newer_server_progress'] = 'Newer progress was confirmed on the server from another device.';
$string['use_server_position'] = 'Use server position ({$a})';
$string['locktimeout'] = 'The progress record could not be locked. Please try again.';

$string['start_over_button'] = 'Start from the beginning';

$string['resume_near_end'] = 'The saved position is near the end of this resource. You can replay it from the beginning.';
