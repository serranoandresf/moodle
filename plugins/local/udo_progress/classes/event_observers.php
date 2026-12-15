<?php
namespace local_udo_progress;

defined('MOODLE_INTERNAL') || die();

/**
 * Remove orphaned audio resume rows when a Moodle activity is deleted.
 */
final class event_observers {
    /**
     * Delete resume data for the deleted course module.
     *
     * @param \core\event\course_module_deleted $event Course module deletion event.
     */
    public static function course_module_deleted(\core\event\course_module_deleted $event): void {
        global $DB;

        $DB->delete_records('local_udo_media_progress', [
            'cmid' => $event->objectid,
        ]);
    }
}
