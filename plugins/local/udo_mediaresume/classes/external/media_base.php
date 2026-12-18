<?php
namespace local_udo_mediaresume\external;

defined('MOODLE_INTERNAL') || die();

use context_module;
use core_external\external_api;
use moodle_exception;

/**
 * Validates that the current user can view the exact Page resource being tracked.
 *
 * Progress is stored per authenticated user, activity, filename and content hash.
 * The client never supplies a user ID or arbitrary file area.
 */
abstract class media_base extends external_api {
    /**
     * Validate a visible Page module and a referenced root-level media file.
     *
     * @param int $cmid Course module ID.
     * @param string $filename Stored file name.
     * @return array
     */
    protected static function get_validated_media_file(int $cmid, string $filename): array {
        global $DB, $USER;

        if ($filename === ''
            || clean_param($filename, PARAM_FILE) !== $filename
            || strlen($filename) > 255
            || str_contains($filename, '/')
            || str_contains($filename, '\\')
            || in_array($filename, ['.', '..'], true)
            || basename($filename) !== $filename) {
            throw new \invalid_parameter_exception('Invalid media filename.');
        }

        $cm = get_coursemodule_from_id('page', $cmid, 0, false, MUST_EXIST);
        $context = context_module::instance($cmid);

        // Establish the current user's context before reading activity content or files.
        self::validate_context($context);
        $course = get_course((int)$cm->course);
        require_login($course, false, $cm);
        if (isguestuser()) {
            throw new moodle_exception('requireloginerror', 'error');
        }
        require_capability('mod/page:view', $context);

        $modinfo = get_fast_modinfo($course, $USER->id);
        $cminfo = $modinfo->get_cm($cmid);
        if (!$cminfo->uservisible) {
            throw new moodle_exception('requireloginerror', 'error');
        }

        $page = $DB->get_record('page', ['id' => $cm->instance], 'id, content', MUST_EXIST);

        // Only track a file actually used as the src of an HTML5 audio/video
        // element. A filename appearing in ordinary page text, an unused
        // attachment, or another attribute is not sufficient authorization.
        // UDO's Page builders store embedded media as @@PLUGINFILE@@/filename.
        if (!self::is_media_embedded_in_page((string)$page->content, $filename)) {
            throw new \invalid_parameter_exception('The media file is not embedded by an audio/video element in this Page activity.');
        }

        $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $allowed = ['mp3', 'm4a', 'aac', 'ogg', 'oga', 'wav', 'mp4', 'webm', 'ogv'];
        if (!in_array($extension, $allowed, true)) {
            throw new \invalid_parameter_exception('This file type is not supported by media resume.');
        }

        // Current UDO audio builders store media at the root of the Page file area.
        $file = get_file_storage()->get_file(
            $context->id,
            'mod_page',
            'content',
            0,
            '/',
            $filename
        );
        if (!$file || $file->is_directory()) {
            throw new \invalid_parameter_exception('The referenced media file does not exist.');
        }

        return [$cm, $context, $file];
    }

    /**
     * Confirm an exact @@PLUGINFILE@@ reference in an HTML5 media src attribute.
     *
     * @param string $pagecontent Stored Moodle Page HTML.
     * @param string $filename Validated root-level file name.
     * @return bool
     */
    protected static function is_media_embedded_in_page(string $pagecontent, string $filename): bool {
        $referencepattern = '~<(?:audio|video|source)\b[^>]*\s+src\s*=\s*["\']'
            . '@@PLUGINFILE@@/' . preg_quote($filename, '~')
            . '(?:[?#][^"\']*)?["\']~i';
        return preg_match($referencepattern, $pagecontent) === 1;
    }


    /**
     * Build a safe zero-position response for a media resource without saved progress.
     *
     * @param string $contenthash Current Moodle file content hash.
     * @return array
     */
    protected static function empty_progress(string $contenthash): array {
        return [
            'found' => false,
            'positionms' => 0,
            'durationms' => 0,
            'version' => 0,
            'timemodified' => 0,
            'contenthash' => $contenthash,
        ];
    }
}
