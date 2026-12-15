<?php
namespace local_udo_progress\external;

defined('MOODLE_INTERNAL') || die();

use context_module;
use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_single_structure;
use core_external\external_value;
use local_udo_progress\local\progress_helper;

/**
 * Persist a learner's resume position for a UDO English lesson audio.
 *
 * Playback telemetry is convenience data only. It is deliberately not connected
 * to Moodle activity completion, grades, course completion or certificates.
 */
final class save_progress extends external_api {
    /**
     * Describe input parameters.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'cmid' => new external_value(PARAM_INT, 'Moodle Page course-module ID'),
            'filename' => new external_value(PARAM_RAW_TRIMMED, 'UDO unit dialogue MP3 filename'),
            'filehash' => new external_value(PARAM_ALPHANUMEXT, 'Expected Moodle file content hash'),
            'position' => new external_value(PARAM_FLOAT, 'Current playback position in seconds'),
            'duration' => new external_value(PARAM_FLOAT, 'Audio duration in seconds'),
            'playedseconds' => new external_value(PARAM_INT, 'Small client-reported playback delta, 0 to 10 seconds'),
        ]);
    }

    /**
     * Save progress for the authenticated user only.
     *
     * @param int $cmid Course-module ID.
     * @param string $filename Audio filename.
     * @param string $filehash Expected file content hash.
     * @param float $position Current playback position.
     * @param float $duration Audio duration.
     * @param int $playedseconds Reported playback delta.
     * @return array
     */
    public static function execute(
        int $cmid,
        string $filename,
        string $filehash,
        float $position,
        float $duration,
        int $playedseconds
    ): array {
        global $DB, $USER;

        $params = self::validate_parameters(self::execute_parameters(), [
            'cmid' => $cmid,
            'filename' => $filename,
            'filehash' => $filehash,
            'position' => $position,
            'duration' => $duration,
            'playedseconds' => $playedseconds,
        ]);

        $cm = get_coursemodule_from_id('page', $params['cmid'], 0, false, MUST_EXIST);
        $context = context_module::instance($cm->id);
        self::validate_context($context);
        require_capability('mod/page:view', $context);

        progress_helper::validate_course_audio((int)$cm->course, $params['filename']);
        $file = progress_helper::get_audio_file($context, $params['filename']);
        $currentfilehash = $file->get_contenthash();

        // Reject writes from a stale page rendered against an older media version.
        if (!hash_equals((string)$currentfilehash, (string)$params['filehash'])) {
            throw new \invalid_parameter_exception('The audio has changed. Reload the lesson before saving progress.');
        }

        $duration = (float)$params['duration'];
        $position = (float)$params['position'];
        $playedseconds = (int)$params['playedseconds'];

        if (!is_finite($duration) || $duration < 0.1 || $duration > 7200) {
            throw new \invalid_parameter_exception('The audio duration is outside the permitted range.');
        }
        if (!is_finite($position) || $position < 0 || $position > $duration + 2) {
            throw new \invalid_parameter_exception('The playback position is outside the audio duration.');
        }
        if ($playedseconds < 0 || $playedseconds > 10) {
            throw new \invalid_parameter_exception('The playback interval is outside the permitted range.');
        }

        $position = min($position, $duration);
        $now = time();
        $lockfactory = \core\lock\lock_config::get_lock_factory('local_udo_progress');
        $resource = 'user:' . $USER->id . ':cm:' . $cm->id;
        $lock = $lockfactory->get_lock($resource, 5);

        if (!$lock) {
            throw new \moodle_exception('locktimeout');
        }

        try {
            $record = $DB->get_record('local_udo_media_progress', [
                'userid' => $USER->id,
                'cmid' => $cm->id,
            ], '*', IGNORE_MISSING);

            if ($record) {
                $samecontent = hash_equals((string)$record->filehash, (string)$currentfilehash);
                $record->filename = $params['filename'];
                $record->filehash = $currentfilehash;
                $record->position = $position;
                $record->furthestposition = $samecontent
                    ? max((float)$record->furthestposition, $position)
                    : $position;
                $record->duration = $duration;
                $record->reportedplaybackseconds = ($samecontent
                    ? (int)$record->reportedplaybackseconds : 0) + $playedseconds;
                $record->timemodified = $now;
                $DB->update_record('local_udo_media_progress', $record);
            } else {
                $record = (object)[
                    'userid' => $USER->id,
                    'cmid' => $cm->id,
                    'filename' => $params['filename'],
                    'filehash' => $currentfilehash,
                    'position' => $position,
                    'furthestposition' => $position,
                    'duration' => $duration,
                    'reportedplaybackseconds' => $playedseconds,
                    'timecreated' => $now,
                    'timemodified' => $now,
                ];
                $record->id = $DB->insert_record('local_udo_media_progress', $record);
            }
        } finally {
            $lock->release();
        }

        return [
            'saved' => true,
            'position' => $position,
            'timemodified' => $now,
        ];
    }

    /**
     * Describe returned save confirmation.
     *
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'saved' => new external_value(PARAM_BOOL, 'Whether the server stored the progress'),
            'position' => new external_value(PARAM_FLOAT, 'Stored playback position in seconds'),
            'timemodified' => new external_value(PARAM_INT, 'Unix timestamp of the server save'),
        ]);
    }
}
