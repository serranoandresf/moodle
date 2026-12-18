<?php
defined('MOODLE_INTERNAL') || die();

$functions = [
    'local_udo_mediaresume_get_progress' => [
        'classname' => 'local_udo_mediaresume\\external\\get_progress',
        'description' => 'Get the current user server-confirmed position for a media file in a Moodle Page activity.',
        'type' => 'read',
        'ajax' => true,
    ],
    'local_udo_mediaresume_save_progress' => [
        'classname' => 'local_udo_mediaresume\\external\\save_progress',
        'description' => 'Save the current user media position using optimistic version checks.',
        'type' => 'write',
        'ajax' => true,
    ],
];
