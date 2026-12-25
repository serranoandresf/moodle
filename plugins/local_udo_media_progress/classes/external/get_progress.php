<?php
namespace local_udo_media_progress\external;

use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_single_structure;
use core_external\external_value;
use local_udo_media_progress\local\media_access;
use local_udo_media_progress\local\progress_repository;

defined('MOODLE_INTERNAL') || die();

/**
 * Read the current authenticated user's checkpoint for one UDO Page audio.
 */
final class get_progress extends external_api {
    /**
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'cmid' => new external_value(PARAM_INT, 'Course module id'),
            'resourcekey' => new external_value(PARAM_ALPHANUMEXT, 'Stable Page idnumber'),
            'contenthash' => new external_value(PARAM_ALPHANUM, 'Moodle file content hash'),
        ]);
    }

    /**
     * @param int $cmid Course module id.
     * @param string $resourcekey Stable Page idnumber.
     * @param string $contenthash Moodle stored-file content hash.
     * @return array
     */
    public static function execute(int $cmid, string $resourcekey, string $contenthash): array {
        global $USER;

        $params = self::validate_parameters(self::execute_parameters(), [
            'cmid' => $cmid,
            'resourcekey' => $resourcekey,
            'contenthash' => $contenthash,
        ]);
        $access = media_access::require_page_media(
            $params['cmid'],
            $params['resourcekey'],
            $params['contenthash'],
        );

        return progress_repository::get(
            (int)$USER->id,
            (int)$access['cm']->id,
            $params['resourcekey'],
            $params['contenthash'],
        );
    }

    /**
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'accepted' => new external_value(PARAM_BOOL, 'Whether the request was accepted'),
            'hasprogress' => new external_value(PARAM_BOOL, 'Whether a server checkpoint exists'),
            'positionms' => new external_value(PARAM_INT, 'Current playback position in milliseconds'),
            'maxpositionms' => new external_value(PARAM_INT, 'Furthest position reached in milliseconds'),
            'durationms' => new external_value(PARAM_INT, 'Known media duration in milliseconds'),
            'revision' => new external_value(PARAM_INT, 'Concurrency revision'),
            'timecreated' => new external_value(PARAM_INT, 'First checkpoint timestamp'),
            'timemodified' => new external_value(PARAM_INT, 'Latest checkpoint timestamp'),
        ]);
    }
}
