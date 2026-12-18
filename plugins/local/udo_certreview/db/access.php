<?php
defined('MOODLE_INTERNAL') || die();

$capabilities = [
    'local/udo_certreview:approve' => [
        'riskbitmask' => RISK_PERSONAL | RISK_DATALOSS,
        'captype' => 'write',
        'contextlevel' => CONTEXT_COURSE,
        'archetypes' => [],
    ],
];
