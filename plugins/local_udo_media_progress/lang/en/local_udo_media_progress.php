<?php
defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'UDO media progress';
$string['privacy:exportpath'] = 'Media playback progress';
$string['privacy:metadata:progress'] = 'This table stores a learners playback checkpoint so that supported audio resources can resume across devices.';
$string['privacy:metadata:progress:userid'] = 'The Moodle user id owning the checkpoint.';
$string['privacy:metadata:progress:courseid'] = 'The Moodle course containing the media activity.';
$string['privacy:metadata:progress:cmid'] = 'The Moodle activity containing the media file.';
$string['privacy:metadata:progress:resourcekey'] = 'The stable activity identifier for the media resource.';
$string['privacy:metadata:progress:contenthash'] = 'The immutable Moodle file content hash used to distinguish replaced media.';
$string['privacy:metadata:progress:positionms'] = 'The latest playback position in milliseconds.';
$string['privacy:metadata:progress:maxpositionms'] = 'The furthest playback position reached in milliseconds.';
$string['privacy:metadata:progress:durationms'] = 'The media duration in milliseconds, when known.';
$string['privacy:metadata:progress:revision'] = 'The concurrency revision used to prevent stale devices overwriting newer checkpoints.';
$string['privacy:metadata:progress:timecreated'] = 'The time the first checkpoint was stored.';
$string['privacy:metadata:progress:timemodified'] = 'The time the checkpoint was last updated.';
