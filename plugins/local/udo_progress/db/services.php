<?php
// AJAX services are available only to authenticated users with page-view access.
defined('MOODLE_INTERNAL') || die();

$functions = [
    'local_udo_progress_get_progress' => [
        'classname' => '\\local_udo_progress\\external\\get_progress',
        'methodname' => 'execute',
        'description' => 'Read the current user\'s saved position for a UDO English lesson audio.',
        'type' => 'read',
        'ajax' => true,
    ],
    'local_udo_progress_save_progress' => [
        'classname' => '\\local_udo_progress\\external\\save_progress',
        'methodname' => 'execute',
        'description' => 'Save the current user\'s UDO English lesson audio resume position.',
        'type' => 'write',
        'ajax' => true,
    ],
];
