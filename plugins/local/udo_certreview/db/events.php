<?php
defined('MOODLE_INTERNAL') || die();

$observers = [
    [
        'eventname' => '\\core\\event\\user_graded',
        'callback' => '\\local_udo_certreview\\observer::user_graded',
        'priority' => 9999,
    ],
    [
        'eventname' => '\\mod_assign\\event\\assessable_submitted',
        'callback' => '\\local_udo_certreview\\observer::assessable_submitted',
        'priority' => 9999,
    ],
    [
        'eventname' => '\\mod_assign\\event\\submission_graded',
        'callback' => '\\local_udo_certreview\\observer::submission_graded',
        'priority' => 9999,
    ],
    [
        'eventname' => '\\mod_quiz\\event\\attempt_submitted',
        'callback' => '\\local_udo_certreview\\observer::attempt_submitted',
        'priority' => 9999,
    ],
    [
        'eventname' => '\\mod_customcert\\event\\issue_created',
        'callback' => '\\local_udo_certreview\\observer::issue_created',
        'priority' => 9999,
    ],
];
