<?php
namespace local_udo_media_progress\local;

use core_external\external_api;
use context_course;
use context_module;

defined('MOODLE_INTERNAL') || die();

/**
 * Authorise access to media attached to a Moodle Page activity.
 *
 * The browser never chooses a user id. First release supports mod_page/content
 * audio and video files only; question and third-party media are excluded.
 */
final class media_access {
    /**
     * Validate module, resource key, current enrolment and stored media file.
     *
     * @param int $cmid Course module id.
     * @param string $resourcekey Stable Page idnumber.
     * @param string $contenthash Moodle stored_file SHA-1 content hash.
     * @return array
     */
    public static function require_page_media(int $cmid, string $resourcekey, string $contenthash): array {
        global $DB, $USER;

        if ($cmid <= 0 ||
                !preg_match('/^[A-Za-z0-9._-]{1,100}$/D', $resourcekey) ||
                !preg_match('/^[a-f0-9]{40}$/D', $contenthash)) {
            throw new \invalid_parameter_exception('Invalid media resource identifier.');
        }

        $cmrecord = $DB->get_record(
            'course_modules',
            ['id' => $cmid],
            'id, course, idnumber',
            MUST_EXIST,
        );
        if ((string)$cmrecord->idnumber !== $resourcekey) {
            throw new \invalid_parameter_exception('Media resource does not match the course module.');
        }

        $course = get_course((int)$cmrecord->course);
        $modinfo = get_fast_modinfo($course);
        $cm = $modinfo->get_cm($cmid);
        if ($cm->modname !== 'page') {
            throw new \invalid_parameter_exception('Only Moodle Page media is supported in this version.');
        }

        require_login($course, false, $cm);
        if (!isloggedin() || isguestuser()) {
            throw new \moodle_exception('requireloginerror', 'error');
        }

        $coursecontext = context_course::instance((int)$course->id);
        if (!is_enrolled($coursecontext, $USER, '', true)) {
            throw new \moodle_exception('requireloginerror', 'error');
        }

        $context = context_module::instance($cmid);
        external_api::validate_context($context);
        require_capability('mod/page:view', $context);
        if (!$cm->uservisible) {
            throw new \required_capability_exception($context, 'mod/page:view', 'nopermissions', '');
        }

        $fileexists = $DB->record_exists_select(
            'files',
            'contextid = :contextid AND component = :component AND filearea = :filearea ' .
                'AND contenthash = :contenthash AND filename <> :dot ' .
                'AND (mimetype LIKE :audio OR mimetype LIKE :video)',
            [
                'contextid' => $context->id,
                'component' => 'mod_page',
                'filearea' => 'content',
                'contenthash' => $contenthash,
                'dot' => '.',
                'audio' => 'audio/%',
                'video' => 'video/%',
            ],
        );
        if (!$fileexists) {
            throw new \\invalid_parameter_exception('The requested file is not an audio/video resource in this Page activity.');
        }

        return [
            'course' => $course,
            'cm' => $cm,
            'context' => $context,
        ];
    }
}
