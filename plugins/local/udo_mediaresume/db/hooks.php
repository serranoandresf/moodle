<?php
defined('MOODLE_INTERNAL') || die();

$callbacks = [
    [
        'hook' => \\core\\hook\\output\\before_standard_top_of_body_html_generation::class,
        'callback' => \\local_udo_mediaresume\\hook_callbacks::class . '::before_standard_top_of_body_html_generation',
        'priority' => 0,
    ],
];
