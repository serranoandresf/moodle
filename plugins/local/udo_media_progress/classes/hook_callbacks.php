<?php
namespace local_udo_media_progress;

defined('MOODLE_INTERNAL') || die();

/**
 * Register the media player AMD module on logged-in course-module pages.
 */
final class hook_callbacks {
    /**
     * Initialise the progress player before the page body is rendered.
     *
     * @param \core\hook\output\before_standard_top_of_body_html_generation $hook Hook details.
     */
    public static function before_standard_top_of_body_html_generation(
        \core\hook\output\before_standard_top_of_body_html_generation $hook,
    ): void {
        global $CFG, $PAGE, $USER;

        // Hooks can be dispatched during installation and upgrade.
        if (during_initial_install() || !get_config('local_udo_media_progress', 'version')) {
            return;
        }
        if (!isloggedin() || isguestuser()) {
            return;
        }
        if (isset($CFG->upgraderunning) && $CFG->upgraderunning) {
            return;
        }

        if (empty($PAGE->cm) || $PAGE->cm->modname !== 'page') {
            return;
        }

        $PAGE->requires->js_call_amd(
            'local_udo_media_progress/player',
            'init',
            [(int)$PAGE->cm->id, (int)$USER->id],
        );
    }
}
