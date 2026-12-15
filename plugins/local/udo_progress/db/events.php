<?php
defined('MOODLE_INTERNAL') || die();

$observers = [
    [
        'eventname' => '\\core\\event\\course_module_deleted',
        'callback' => '\\local_udo_progress\\event_observers::course_module_deleted',
        'priority' => 9999,
    ],
];
