<?php
// Permission to approve the hidden UDO course-completion gate.
defined('MOODLE_INTERNAL') || die();

$capabilities = [
    'local/udogradeguard:approve' => [
        'captype' => 'write',
        'contextlevel' => CONTEXT_MODULE,
        'riskbitmask' => RISK_PERSONAL,
        'archetypes' => [
            'manager' => CAP_ALLOW,
            'editingteacher' => CAP_ALLOW,
        ],
    ],
];
