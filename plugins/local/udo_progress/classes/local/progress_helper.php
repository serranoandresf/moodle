<?php
namespace local_udo_progress\\local;

defined('MOODLE_INTERNAL') || die();

/**
 * Shared allow-list and file lookup for UDO English lesson audio.
 *
 * Only the six known course identifiers and their matching unit-dialogue MP3
 * naming convention are accepted. Quiz listening files are deliberately excluded.
 */
final class progress_helper {
    /**
     * Confirm that this page belongs to the matching UDO English level.
     *
     * @param int $courseid Moodle course ID.
     * @param string $filename Requested audio filename.
     */
    public static function validate_course_audio(int $courseid, string $filename): void {
        global $DB;

        $courseidnumber = $DB->get_field('course', 'idnumber', ['id' => $courseid], MUST_EXIST);
        if (!preg_match('/^UDO-ENG-(A1|A2|B1|B2|C1|C2)$/', (string)$courseidnumber, $matches)) {
            throw new \\invalid_parameter_exception('This course is not part of the UDO English programme.');
        }

        $expectedprefix = strtolower($matches[1]);
        $pattern = '/^udo_' . preg_quote($expectedprefix, '/') . '_u[0-9]{2}_dialogue\\.mp3$/D';
        if (!preg_match($pattern, $filename)) {
            throw new \\invalid_parameter_exception('The requested file is not a unit listening track for this course.');
        }
    }

    /**
     * Return a real audio file from this Moodle Page activity's protected file area.
     *
     * @param \\context_module $context Page activity context.
     * @param string $filename Validated filename.
     * @return \\stored_file
     */
    public static function get_audio_file(\\context_module $context, string $filename): \\stored_file {
        $file = get_file_storage()->get_file(
            $context->id,
            'mod_page',
            'content',
            0,
            '/',
            $filename
        );

        if (!$file || $file->is_directory()) {
            throw new \\invalid_parameter_exception('The requested listening audio is not available.');
        }

        return $file;
    }
}
