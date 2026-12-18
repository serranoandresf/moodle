<?php
namespace local_udo_mediaresume\external;

defined('MOODLE_INTERNAL') || die();

use core_external\external_function_parameters;
use core_external\external_single_structure;
use core_external\external_value;

/**
 * Return the last server-confirmed position for a Moodle Page media resource.
 */
class get_progress extends media_base {
    /**
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'cmid' => new external_value(PARAM_INT, 'Page activity course module ID'),
            'filename' => new external_value(PARAM_FILE, 'Media file stored in the Page activity file area'),
        ]);
    }

    /**
     * Fetch this user's progress for the requested media version.
     *
     * @param int $cmid
     * @param string $filename
     * @return array
     */
    public static function execute(int $cmid, string $filename): array {
        global $DB, $USER;

        $params = self::validate_parameters(self::execute_parameters(), [
            'cmid' => $cmid,
            'filename' => $filename,
        ]);
        [, , $file] = self::get_validated_media_file((int)$params['cmid'], (string)$params['filename']);
        $contenthash = $file->get_contenthash();

        $record = $DB->get_record('local_udo_mediaresume', [
            'userid' => $USER->id,
            'cmid' => $params['cmid'],
            'filename' => $params['filename'],
            'contenthash' => $contenthash,
        ]);

        if (!$record) {
            return self::empty_progress($contenthash);
        }

        return [
            'found' => true,
            'positionms' => (int)$record->positionms,
            'durationms' => (int)$record->durationms,
            'version' => (int)$record->version,
            'timemodified' => (int)$record->timemodified,
            'contenthash' => $contenthash,
        ];
    }

    /**
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'found' => new external_value(PARAM_BOOL, 'Whether server progress exists'),
            'positionms' => new external_value(PARAM_INT, 'Last confirmed media position in milliseconds'),
            'durationms' => new external_value(PARAM_INT, 'Last reported media duration in milliseconds'),
            'version' => new external_value(PARAM_INT, 'Optimistic concurrency version'),
            'timemodified' => new external_value(PARAM_INT, 'Server timestamp of last save'),
            'contenthash' => new external_value(PARAM_ALPHANUMEXT, 'Current Moodle file content hash'),
        ]);
    }
}
