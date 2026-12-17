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
 * Return the authenticated user's saved position for one UDO lesson audio.
 */
final class get_progress extends external_api {
    /**
     * Describe input parameters.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'cmid' => new external_value(PARAM_INT, 'Moodle Page course-module ID'),
            'filename' => new external_value(PARAM_RAW_TRIMMED, 'UDO unit dialogue MP3 filename'),
        ]);
    }

    /**
     * Fetch progress for the current user only.
     *
     * @param int $cmid Course-module ID.
     * @param string $filename Audio filename.
     * @return array
     */
    public static function execute(int $cmid, string $filename): array {
        global $DB, $USER;

        ['cmid' => $cmid, 'filename' => $filename] = self::validate_parameters(
            self::execute_parameters(),
            ['cmid' => $cmid, 'filename' => $filename]
        );

        $cm = get_coursemodule_from_id('page', $cmid, 0, false, MUST_EXIST);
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

        progress_helper::validate_course_audio((int)$cm->course, $filename);
        $file = progress_helper::get_audio_file($context, $filename);
        $filehash = $file->get_contenthash();

        $record = $DB->get_record('local_udo_media_progress', [
            'userid' => $USER->id,
            'cmid' => $cm->id,
        ], '*', IGNORE_MISSING);

        // A changed audio file is a new learning resource. Never restore an old
        // position into different content.
        if (!$record || !hash_equals((string)$record->filehash, (string)$filehash)) {
            $record = null;
        }

        return [
            'position' => $record ? (float)$record->position : 0.0,
            'furthestposition' => $record ? (float)$record->furthestposition : 0.0,
            'duration' => $record ? (float)$record->duration : 0.0,
            'reportedplaybackseconds' => $record ? (int)$record->reportedplaybackseconds : 0,
            'timemodified' => $record ? (int)$record->timemodified : 0,
            'revision' => $record ? (int)$record->revision : 0,
            'filehash' => (string)$filehash,
        ];
    }

    /**
     * Describe returned progress.
     *
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'position' => new external_value(PARAM_FLOAT, 'Last saved playback position in seconds'),
            'furthestposition' => new external_value(PARAM_FLOAT, 'Furthest saved playback position in seconds'),
            'duration' => new external_value(PARAM_FLOAT, 'Audio duration in seconds'),
            'reportedplaybackseconds' => new external_value(PARAM_INT, 'Client-reported playback seconds; not an assessment'),
            'timemodified' => new external_value(PARAM_INT, 'Unix timestamp of the last server save'),
            'revision' => new external_value(PARAM_INT, 'Monotonic record revision for conflict detection'),
            'filehash' => new external_value(PARAM_ALPHANUMEXT, 'Current Moodle file content hash'),
        ]);
    }
}
