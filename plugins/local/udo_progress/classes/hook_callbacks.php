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
     * @param \core\hook\output\before_standard_footer_html_generation $hook Hook instance.
     */
    public static function before_standard_footer_html_generation(
        \core\hook\output\before_standard_footer_html_generation $hook
    ): void {
        global $PAGE, $USER;

        if (!isloggedin() || isguestuser() || empty($PAGE->cm) || empty($PAGE->course)) {
            return;
        }

        $cm = $PAGE->cm;
        if ($cm->modname !== 'page' || (int)$cm->course !== (int)$PAGE->course->id) {
            return;
        }

        if (!preg_match('/^UDO-ENG-(A1|A2|B1|B2|C1|C2)$/', (string)$PAGE->course->idnumber, $matches)) {
            return;
        }

        $context = \context_module::instance((int)$cm->id);
        if (!has_capability('mod/page:view', $context)) {
            return;
        }

        // Identify the precise audio revision rendered by this page. The browser
        // cannot submit a resume point for another version of this file.
        $prefix = strtolower($matches[1]);
        $audiohash = '';
        $files = get_file_storage()->get_area_files(
            $context->id,
            'mod_page',
            'content',
            0,
            'filename ASC',
            false
        );

        foreach ($files as $file) {
            if ($file->is_directory()) {
                continue;
            }
            if (preg_match('/^udo_' . $prefix . '_u[0-9]{2}_dialogue\.mp3$/D', $file->get_filename())) {
                $audiohash = $file->get_contenthash();
                break;
            }
        }

        if ($audiohash === '') {
            return;
        }

        // userid only namespaces the optional local retry buffer.
        // Server-side reads and writes always use Moodle's authenticated $USER.
        $PAGE->requires->js_call_amd(
            'local_udo_progress/player',
            'init',
            [(int)$cm->id, (int)$USER->id, $audiohash]
        );
    }
}
