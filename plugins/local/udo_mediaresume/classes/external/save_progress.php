<?php
namespace local_udo_mediaresume\external;

defined('MOODLE_INTERNAL') || die();

use core_external\external_function_parameters;
use core_external\external_single_structure;
use core_external\external_value;
use moodle_exception;

/**
 * Save a confirmed media position for the current user.
 *
 * This service never changes Moodle activity completion or grades.
 */
class save_progress extends media_base {
    /**
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'cmid' => new external_value(PARAM_INT, 'Page activity course module ID'),
            'filename' => new external_value(PARAM_FILE, 'Media file stored in the Page activity file area'),
            'contenthash' => new external_value(PARAM_ALPHANUMEXT, 'Current Moodle file content hash'),
            'positionms' => new external_value(PARAM_INT, 'Current media position in milliseconds'),
            'durationms' => new external_value(PARAM_INT, 'Media duration in milliseconds'),
            'version' => new external_value(PARAM_INT, 'Last version received from the server'),
        ]);
    }

    /**
     * Save progress or return the newer server record when another device won the race.
     *
     * @param int $cmid
     * @param string $filename
     * @param string $contenthash
     * @param int $positionms
     * @param int $durationms
     * @param int $version
     * @return array
     */
    public static function execute(
        int $cmid,
        string $filename,
        string $contenthash,
        int $positionms,
        int $durationms,
        int $version
    ): array {
        global $DB, $USER;

        $params = self::validate_parameters(self::execute_parameters(), [
            'cmid' => $cmid,
            'filename' => $filename,
            'contenthash' => $contenthash,
            'positionms' => $positionms,
            'durationms' => $durationms,
            'version' => $version,
        ]);

        [, , $file] = self::get_validated_media_file((int)$params['cmid'], (string)$params['filename']);
        $currenthash = $file->get_contenthash();
        if (!hash_equals($currenthash, (string)$params['contenthash'])) {
            throw new \invalid_parameter_exception('Media content changed. Reload the page before saving progress.');
        }

        $position = (int)$params['positionms'];
        $duration = (int)$params['durationms'];
        $expectedversion = (int)$params['version'];

        // Progress is informational only. Bound values to sane media lengths and never
        // award grades or completion from duration/position reports.
        if ($duration <= 0 || $duration > 43200000 || $position < 0 || $position > $duration || $expectedversion < 0) {
            throw new \invalid_parameter_exception('Media progress values are outside permitted limits.');
        }

        $lockfactory = \core\lock\lock_config::get_lock_factory('local_udo_mediaresume');
        $lockname = 'u' . (int)$USER->id . '_cm' . (int)$params['cmid']
            . '_' . sha1((string)$params['filename'] . ':' . $currenthash);
        $lock = $lockfactory->get_lock($lockname, 10);
        if (!$lock) {
            throw new moodle_exception('locktimeout', 'local_udo_mediaresume');
        }

        try {
            $conditions = [
                'userid' => $USER->id,
                'cmid' => $params['cmid'],
                'filename' => $params['filename'],
                'contenthash' => $currenthash,
            ];
            $record = $DB->get_record('local_udo_mediaresume', $conditions);

            if (!$record) {
                if ($expectedversion !== 0) {
                    $response = self::empty_progress($currenthash);
                    return [
                        'saved' => false,
                        'conflict' => true,
                        'positionms' => $response['positionms'],
                        'durationms' => $response['durationms'],
                        'version' => $response['version'],
                        'timemodified' => $response['timemodified'],
                        'contenthash' => $currenthash,
                    ];
                }

                $now = time();
                $record = (object)$conditions;
                $record->positionms = $position;
                $record->durationms = $duration;
                $record->version = 1;
                $record->timemodified = $now;
                $record->id = $DB->insert_record('local_udo_mediaresume', $record);

                return [
                    'saved' => true,
                    'conflict' => false,
                    'positionms' => $position,
                    'durationms' => $duration,
                    'version' => 1,
                    'timemodified' => $now,
                    'contenthash' => $currenthash,
                ];
            }

            if ((int)$record->version !== $expectedversion) {
                return [
                    'saved' => false,
                    'conflict' => true,
                    'positionms' => (int)$record->positionms,
                    'durationms' => (int)$record->durationms,
                    'version' => (int)$record->version,
                    'timemodified' => (int)$record->timemodified,
                    'contenthash' => $currenthash,
                ];
            }

            $record->positionms = $position;
            $record->durationms = $duration;
            $record->version = (int)$record->version + 1;
            $record->timemodified = time();
            $DB->update_record('local_udo_mediaresume', $record);

            return [
                'saved' => true,
                'conflict' => false,
                'positionms' => $position,
                'durationms' => $duration,
                'version' => (int)$record->version,
                'timemodified' => (int)$record->timemodified,
                'contenthash' => $currenthash,
            ];
        } finally {
            $lock->release();
        }
    }

    /**
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'saved' => new external_value(PARAM_BOOL, 'Whether the progress update was saved'),
            'conflict' => new external_value(PARAM_BOOL, 'Whether a newer server version exists'),
            'positionms' => new external_value(PARAM_INT, 'Server-confirmed position'),
            'durationms' => new external_value(PARAM_INT, 'Server-reported duration'),
            'version' => new external_value(PARAM_INT, 'Current concurrency version'),
            'timemodified' => new external_value(PARAM_INT, 'Server timestamp'),
            'contenthash' => new external_value(PARAM_ALPHANUMEXT, 'Current Moodle file content hash'),
        ]);
    }
}
