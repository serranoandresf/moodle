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
            'baserevision' => new external_value(PARAM_INT, 'Last server revision observed by this player'),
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
     * @param int $baserevision Last server revision observed by the player.
     * @param float $position Current playback position.
     * @param float $duration Audio duration.
     * @param int $playedseconds Reported playback delta.
     * @return array
     */
    public static function execute(
        int $cmid,
        string $filename,
        string $filehash,
        int $baserevision,
        float $position,
        float $duration,
        int $playedseconds
    ): array {
        global $DB, $USER;

        $params = self::validate_parameters(self::execute_parameters(), [
            'cmid' => $cmid,
            'filename' => $filename,
            'filehash' => $filehash,
            'baserevision' => $baserevision,
            'position' => $position,
            'duration' => $duration,
            'playedseconds' => $playedseconds,
        ]);

        $cm = get_coursemodule_from_id('page', $params['cmid'], 0, false, MUST_EXIST);
        $course = get_course($cm->course);
        require_login($course, false, $cm);
        // require_login(..., false, ...) disables automatic guest login but does
        // not reject a session that was already authenticated as the guest user.
        if (isguestuser()) {
            throw new \\require_login_exception('Guest sessions cannot use UDO audio progress.');
        }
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
        $baserevision = (int)$params['baserevision'];

        if (!is_finite($duration) || $duration < 0.1 || $duration > 7200) {
            throw new \invalid_parameter_exception('The audio duration is outside the permitted range.');
        }
        if (!is_finite($position) || $position < 0 || $position > $duration + 2) {
            throw new \invalid_parameter_exception('The playback position is outside the audio duration.');
        }
        if ($playedseconds < 0 || $playedseconds > 10 || $baserevision < 0) {
            throw new \invalid_parameter_exception('The progress revision or playback interval is invalid.');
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

            if ($record && hash_equals((string)$record->filehash, (string)$currentfilehash)) {
                // Compare-and-swap: a second device cannot overwrite a position
                // saved after this page last read the server.
                if ((int)$record->revision !== $baserevision) {
                    return [
                        'saved' => false,
                        'conflict' => true,
                        'position' => (float)$record->position,
                        'revision' => (int)$record->revision,
                        'timemodified' => (int)$record->timemodified,
                    ];
                }

                $record->filename = $params['filename'];
                $record->position = $position;
                $record->furthestposition = max((float)$record->furthestposition, $position);
                $record->duration = $duration;
                $record->reportedplaybackseconds += $playedseconds;
                $record->revision = (int)$record->revision + 1;
                $record->timemodified = $now;
                $DB->update_record('local_udo_media_progress', $record);
                $newrevision = (int)$record->revision;

            } else if ($record) {
                // The Moodle file was replaced. Start a new progress history for
                // this content version; the old position is not reused.
                if ($baserevision !== 0) {
                    return [
                        'saved' => false,
                        'conflict' => true,
                        'position' => 0.0,
                        'revision' => 0,
                        'timemodified' => 0,
                    ];
                }

                $record->filename = $params['filename'];
                $record->filehash = $currentfilehash;
                // The new audio version starts a fresh progress history.
                $record->timecreated = $now;
                $record->position = $position;
                $record->furthestposition = $position;
                $record->duration = $duration;
                $record->reportedplaybackseconds = $playedseconds;
                $record->revision = (int)$record->revision + 1;
                $record->timemodified = $now;
                $DB->update_record('local_udo_media_progress', $record);
                $newrevision = (int)$record->revision;

            } else {
                if ($baserevision !== 0) {
                    return [
                        'saved' => false,
                        'conflict' => true,
                        'position' => 0.0,
                        'revision' => 0,
                        'timemodified' => 0,
                    ];
                }

                $record = (object)[
                    'userid' => $USER->id,
                    'cmid' => $cm->id,
                    'filename' => $params['filename'],
                    'filehash' => $currentfilehash,
                    'position' => $position,
                    'furthestposition' => $position,
                    'duration' => $duration,
                    'reportedplaybackseconds' => $playedseconds,
                    'revision' => 1,
                    'timecreated' => $now,
                    'timemodified' => $now,
                ];
                $DB->insert_record('local_udo_media_progress', $record);
                $newrevision = 1;
            }
        } finally {
            $lock->release();
        }

        return [
            'saved' => true,
            'conflict' => false,
            'position' => $position,
            'revision' => $newrevision,
            'timemodified' => $now,
        ];
    }

    /**
     * Describe returned save confirmation or conflict.
     *
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'saved' => new external_value(PARAM_BOOL, 'Whether the server stored the progress'),
            'conflict' => new external_value(PARAM_BOOL, 'Whether a newer server revision already exists'),
            'position' => new external_value(PARAM_FLOAT, 'Stored or currently authoritative playback position'),
            'revision' => new external_value(PARAM_INT, 'Current monotonic record revision'),
            'timemodified' => new external_value(PARAM_INT, 'Unix timestamp of the current server record'),
        ]);
    }
}
