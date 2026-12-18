<?php
namespace local_udo_mediaresume;

defined('MOODLE_INTERNAL') || die();

/**
 * Adds the resume controller only to visible Moodle Page activities.
 */
class hook_callbacks {
    /**
     * Add the AMD controller to an authenticated, visible Page activity.
     *
     * @param \core\hook\output\before_standard_top_of_body_html_generation $hook
     */
    public static function before_standard_top_of_body_html_generation(
        \core\hook\output\before_standard_top_of_body_html_generation $hook
    ): void {
        global $DB, $PAGE, $USER;

        if (!isloggedin() || isguestuser() || empty($PAGE->context)) {
            return;
        }

        if ($PAGE->context->contextlevel !== CONTEXT_MODULE) {
            return;
        }

        $cmid = (int)$PAGE->context->instanceid;
        $cm = $DB->get_record('course_modules', ['id' => $cmid], '*', IGNORE_MISSING);
        if (!$cm) {
            return;
        }

        $modulename = $DB->get_field('modules', 'name', ['id' => $cm->module], IGNORE_MISSING);
        if ($modulename !== 'page') {
            return;
        }

        if (!has_capability('mod/page:view', $PAGE->context)) {
            return;
        }

        try {
            $modinfo = get_fast_modinfo((int)$cm->course, $USER->id);
            $cminfo = $modinfo->get_cm($cmid);
            if (!$cminfo->uservisible) {
                return;
            }
        } catch (\Throwable $exception) {
            // A restricted or deleted activity must not initialise the player controller.
            return;
        }

        $PAGE->requires->strings_for_js([
            'resume_from',
            'resume_button',
            'start_over_button',
            'resume_near_end',
            'ready_to_track',
            'progress_unavailable',
            'progress_saved',
            'progress_not_confirmed',
            'newer_server_progress',
            'use_server_position',
        ], 'local_udo_mediaresume');
        $PAGE->requires->js_call_amd(
            'local_udo_mediaresume/mediaresume',
            'init',
            [['cmid' => $cmid, 'contextid' => (int)$PAGE->context->id]]
        );
    }
}
