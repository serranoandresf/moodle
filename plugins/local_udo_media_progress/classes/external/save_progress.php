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
 * Save a playback checkpoint for the current authenticated Moodle user.
 */
final class save_progress extends external_api {
    /**
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'cmid' => new external_value(PARAM_INT, 'Course module id'),
            'resourcekey' => new external_value(PARAM_ALPHANUMEXT, 'Stable Page idnumber'),
            'contenthash' => new external_value(PARAM_ALPHANUM, 'Moodle file content hash'),
            'positionms' => new external_value(PARAM_INT, 'Current playback position in milliseconds'),
            'maxpositionms' => new external_value(PARAM_INT, 'Furthest playback position in milliseconds'),
            'durationms' => new external_value(PARAM_INT, 'Known media duration in milliseconds, or zero'),
            'expectedrevision' => new external_value(PARAM_INT, 'Revision most recently read from the server'),
            'checkpointid' => new external_value(PARAM_ALPHANUMEXT, 'Unique idempotency key for this checkpoint'),
        ]);
    }

    /**
     * @param int $cmid Course module id.
     * @param string $resourcekey Stable Page idnumber.
     * @param string $contenthash Moodle file content hash.
     * @param int $positionms Current playback position.
     * @param int $maxpositionms Furthest playback position.
     * @param int $durationms Media duration.
     * @param int $expectedrevision Last revision read from the server.
     * @param string $checkpointid UUID idempotency key.
     * @return array
     */
    public static function execute(
        int $cmid,
        string $resourcekey,
        string $contenthash,
        int $positionms,
        int $maxpositionms,
        int $durationms,
        int $expectedrevision,
        string $checkpointid,
    ): array {
        global $USER;

        $params = self::validate_parameters(self::execute_parameters(), [
            'cmid' => $cmid,
            'resourcekey' => $resourcekey,
            'contenthash' => $contenthash,
            'positionms' => $positionms,
            'maxpositionms' => $maxpositionms,
            'durationms' => $durationms,
            'expectedrevision' => $expectedrevision,
            'checkpointid' => $checkpointid,
        ]);
        $access = media_access::require_page_media(
            $params['cmid'],
            $params['resourcekey'],
            $params['contenthash'],
        );

        return progress_repository::save(
            (int)$USER->id,
            (int)$access['course']->id,
            (int)$access['cm']->id,
            $params['resourcekey'],
            $params['contenthash'],
            $params['positionms'],
            $params['maxpositionms'],
            $params['durationms'],
            $params['expectedrevision'],
            strtolower($params['checkpointid']),
        );
    }

    /**
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'accepted' => new external_value(PARAM_BOOL, 'Whether this checkpoint was accepted by the server'),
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
