<?php
// Register both assignment marking and direct gradebook changes.
defined('MOODLE_INTERNAL') || die();

$observers = [
    [
        'eventname' => '\mod_assign\event\submission_graded',
        'callback' => '\local_udogradeguard\observer::submission_graded',
        'priority' => 9999,
    ],
    [
        'eventname' => '\core\event\user_graded',
        'callback' => '\local_udogradeguard\observer::user_graded',
        'priority' => 9999,
    ],
];
