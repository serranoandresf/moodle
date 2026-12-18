<?php
namespace local_udo_mediaresume\privacy;

defined('MOODLE_INTERNAL') || die();

use context;
use core_privacy\local\metadata\collection;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\contextlist;
use core_privacy\local\request\userlist;
use core_privacy\local\request\writer;

/**
 * Exports and deletes per-user media resume records.
 */
class provider implements
    \core_privacy\local\metadata\provider,
    \core_privacy\local\request\core_userlist_provider,
    \core_privacy\local\request\plugin\provider {

    /**
     * @param collection $collection
     * @return collection
     */
    public static function get_metadata(collection $collection): collection {
        $collection->add_database_table(
            'local_udo_mediaresume',
            [
                'userid' => 'privacy:metadata:local_udo_mediaresume:userid',
                'cmid' => 'privacy:metadata:local_udo_mediaresume:cmid',
                'filename' => 'privacy:metadata:local_udo_mediaresume:filename',
                'contenthash' => 'privacy:metadata:local_udo_mediaresume:contenthash',
                'positionms' => 'privacy:metadata:local_udo_mediaresume:positionms',
                'durationms' => 'privacy:metadata:local_udo_mediaresume:durationms',
                'version' => 'privacy:metadata:local_udo_mediaresume:version',
                'timemodified' => 'privacy:metadata:local_udo_mediaresume:timemodified',
            ],
            'privacy:metadata:local_udo_mediaresume'
        );
        return $collection;
    }

    /**
     * @param int $userid
     * @return contextlist
     */
    public static function get_contexts_for_userid(int $userid): contextlist {
        $contextlist = new contextlist();
        $sql = "SELECT DISTINCT ctx.id
                  FROM {context} ctx
                  JOIN {course_modules} cm ON cm.id = ctx.instanceid
                  JOIN {modules} m ON m.id = cm.module
                  JOIN {local_udo_mediaresume} p ON p.cmid = cm.id
                 WHERE ctx.contextlevel = :contextlevel
                   AND m.name = :modulename
                   AND p.userid = :userid";
        $contextlist->add_from_sql($sql, [
            'contextlevel' => CONTEXT_MODULE,
            'modulename' => 'page',
            'userid' => $userid,
        ]);
        return $contextlist;
    }

    /**
     * @param userlist $userlist
     */
    public static function get_users_in_context(userlist $userlist): void {
        $context = $userlist->get_context();
        if ($context->contextlevel !== CONTEXT_MODULE) {
            return;
        }
        global $DB;
        $cm = $DB->get_record('course_modules', ['id' => $context->instanceid], 'id, module', IGNORE_MISSING);
        if (!$cm || $DB->get_field('modules', 'name', ['id' => $cm->module]) !== 'page') {
            return;
        }
        $userlist->add_from_sql(
            'userid',
            'SELECT userid FROM {local_udo_mediaresume} WHERE cmid = :cmid',
            ['cmid' => $cm->id]
        );
    }

    /**
     * @param approved_contextlist $contextlist
     */
    public static function export_user_data(approved_contextlist $contextlist): void {
        global $DB;
        if (!$contextlist->count()) {
            return;
        }
        $userid = (int)$contextlist->get_user()->id;
        foreach ($contextlist->get_contexts() as $context) {
            if ($context->contextlevel !== CONTEXT_MODULE) {
                continue;
            }
            $cmid = (int)$context->instanceid;
            $records = $DB->get_records('local_udo_mediaresume', [
                'userid' => $userid,
                'cmid' => $cmid,
            ], 'filename ASC');
            if (!$records) {
                continue;
            }
            $export = [];
            foreach ($records as $record) {
                $export[] = (object)[
                    'filename' => $record->filename,
                    'contenthash' => $record->contenthash,
                    'positionms' => (int)$record->positionms,
                    'durationms' => (int)$record->durationms,
                    'lastsaved' => userdate((int)$record->timemodified),
                ];
            }
            writer::with_context($context)->export_data(
                [get_string('privacy:exportpath', 'local_udo_mediaresume')],
                (object)['media_progress' => $export]
            );
        }
    }

    /**
     * @param context $context
     */
    public static function delete_data_for_all_users_in_context(context $context): void {
        global $DB;
        if ($context->contextlevel !== CONTEXT_MODULE) {
            return;
        }
        $cm = $DB->get_record('course_modules', ['id' => $context->instanceid], 'id, module', IGNORE_MISSING);
        if (!$cm || $DB->get_field('modules', 'name', ['id' => $cm->module]) !== 'page') {
            return;
        }
        $DB->delete_records('local_udo_mediaresume', ['cmid' => $cm->id]);
    }

    /**
     * @param approved_contextlist $contextlist
     */
    public static function delete_data_for_user(approved_contextlist $contextlist): void {
        global $DB;
        if (!$contextlist->count()) {
            return;
        }
        $userid = (int)$contextlist->get_user()->id;
        foreach ($contextlist->get_contexts() as $context) {
            if ($context->contextlevel === CONTEXT_MODULE) {
                $DB->delete_records('local_udo_mediaresume', [
                    'userid' => $userid,
                    'cmid' => $context->instanceid,
                ]);
            }
        }
    }

    /**
     * @param approved_userlist $userlist
     */
    public static function delete_data_for_users(approved_userlist $userlist): void {
        global $DB;
        $context = $userlist->get_context();
        if ($context->contextlevel !== CONTEXT_MODULE) {
            return;
        }
        $cm = $DB->get_record('course_modules', ['id' => $context->instanceid], 'id, module', IGNORE_MISSING);
        if (!$cm || $DB->get_field('modules', 'name', ['id' => $cm->module]) !== 'page') {
            return;
        }
        $userids = $userlist->get_userids();
        if (!$userids) {
            return;
        }
        [$insql, $inparams] = $DB->get_in_or_equal($userids, SQL_PARAMS_NAMED);
        $params = ['cmid' => $cm->id] + $inparams;
        $DB->delete_records_select('local_udo_mediaresume', "cmid = :cmid AND userid {$insql}", $params);
    }
}
