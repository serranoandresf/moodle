<?php
// Local UDO academic certificate review workflow.
// Licensed under the GNU GPL v3 or later.
defined('MOODLE_INTERNAL') || die();

$plugin->component = 'local_udo_certreview';
$plugin->version = 2026121704;
$plugin->requires = 2026042006; // Moodle 5.2.6.
$plugin->dependencies = ['mod_customcert' => 2026042019]; // Pinned by the repository Dockerfile.
$plugin->maturity = MATURITY_ALPHA;
$plugin->release = '0.1.0 - QA prototype';
