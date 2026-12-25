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
        global $USER;

        if (!isloggedin() || isguestuser()) {
            return;
        }

        $page = $hook->renderer->get_page();
        if (empty($page->cm) || empty($page->course) || $page->cm->modname !== 'page') {
            return;
        }

        $page->requires->js_call_amd(
            'local_udo_media_progress/player',
            'init',
            [(int)$page->cm->id, (int)$USER->id],
        );
    }
}
