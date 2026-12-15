<?php
namespace local_udo_progress;

defined('MOODLE_INTERNAL') || die();

/**
 * Add the resume player only to UDO English lesson pages.
 */
final class hook_callbacks {
    /**
     * Initialise the player from the standard page footer hook.
     *
     * @param \\core\\hook\\output\\before_standard_footer_html_generation $hook Hook instance.
     */
    public static function before_standard_footer_html_generation(
        \\core\\hook\\output\\before_standard_footer_html_generation $hook
    ): void {
        global $PAGE, $USER;

        if (!isloggedin() || isguestuser() || empty($PAGE->cm) || empty($PAGE->course)) {
            return;
        }

        $cm = $PAGE->cm;
        if ($cm->modname !== 'page' || (int)$cm->course !== (int)$PAGE->course->id) {
            return;
        }

        if (!preg_match('/^UDO-ENG-(A1|A2|B1|B2|C1|C2)$/', (string)$PAGE->course->idnumber)) {
            return;
        }

        $context = \\context_module::instance((int)$cm->id);
        if (!has_capability('mod/page:view', $context)) {
            return;
        }

        // userid is used only to namespace the optional local retry queue.
        // Server-side reads and writes always use Moodle's authenticated $USER.
        $PAGE->requires->js_call_amd(
            'local_udo_progress/player',
            'init',
            [(int)$cm->id, (int)$USER->id]
        );
    }
}
