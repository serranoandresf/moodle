<?php
namespace local_udo_progress;

defined('MOODLE_INTERNAL') || die();

/**
 * Remove orphaned audio resume rows when a Moodle activity is deleted.
 */
final class event_observers {
    /**
     * Delete all resume data for a deleted Moodle user.
     *
     * @param \core\event\user_deleted $event User deletion event.
     */
    public static function user_deleted(\core\event\user_deleted $event): void {
        global $DB;

        $DB->delete_records('local_udo_media_progress', [
            'userid' => $event->objectid,
        ]);
    }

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
