<?php
defined('MOODLE_INTERNAL') || die();

$functions = [
    'local_udo_media_progress_get_progress' => [
        'classname' => '\\local_udo_media_progress\\external\\get_progress',
        'description' => 'Get the authenticated users server-side media checkpoint for a UDO page resource.',
        'type' => 'read',
        'ajax' => true,
    ],
    'local_udo_media_progress_save_progress' => [
        'classname' => '\\local_udo_media_progress\\external\\save_progress',
        'description' => 'Save an authenticated users media checkpoint with optimistic concurrency control.',
        'type' => 'write',
        'ajax' => true,
    ],
];
