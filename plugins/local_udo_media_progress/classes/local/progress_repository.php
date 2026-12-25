<?php
namespace local_udo_media_progress\local;

/**
 * Data access for server-side playback checkpoints.
 *
 * Playback position is technical continuity data only. It never updates grades,
 * activity completion, quiz attempts, assignments or certificates.
 */
final class progress_repository {
    /** Maximum accepted duration (24 hours). */
    public const MAX_DURATION_MS = 86400000;

    /**
     * Read an existing checkpoint for one user and immutable media version.
     *
     * @param int $userid Authenticated Moodle user id.
     * @param int $cmid Course module id.
     * @param string $resourcekey Stable Page idnumber.
     * @param string $contenthash Moodle file content hash.
     * @return array
     */
    public static function get(int $userid, int $cmid, string $resourcekey, string $contenthash): array {
        global $DB;

        $record = $DB->get_record('local_udo_media_progress', [
            'userid' => $userid,
            'cmid' => $cmid,
            'resourcekey' => $resourcekey,
            'contenthash' => $contenthash,
        ], '*', IGNORE_MISSING);

        if (!$record) {
            return self::empty_response();
        }

        return self::response($record, true, true);
    }

    /**
     * Save using revision compare-and-set. A stale device cannot overwrite newer
     * state, and repeated checkpoint ids are idempotent.
     *
     * @param int $userid Authenticated Moodle user id.
     * @param int $courseid Course id.
     * @param int $cmid Course module id.
     * @param string $resourcekey Stable Page idnumber.
     * @param string $contenthash Moodle file content hash.
     * @param int $positionms Current playback position.
     * @param int $maxpositionms Furthest playback position reached.
     * @param int $durationms Media duration, or zero if unknown.
     * @param int $expectedrevision Revision last read from the server.
     * @param string $checkpointid Unique idempotency key.
     * @return array
     */
    public static function save(
        int $userid,
        int $courseid,
        int $cmid,
        string $resourcekey,
        string $contenthash,
        int $positionms,
        int $maxpositionms,
        int $durationms,
        int $expectedrevision,
        string $checkpointid,
    ): array {
        global $DB;

        if ($userid <= 0 || $courseid <= 0 || $cmid <= 0 ||
                $positionms < 0 || $maxpositionms < 0 || $durationms < 0 ||
                $expectedrevision < 0 || $durationms > self::MAX_DURATION_MS ||
                $positionms > self::MAX_DURATION_MS || $maxpositionms > self::MAX_DURATION_MS ||
                !preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[1-8][0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/iD', $checkpointid)) {
            throw new \invalid_parameter_exception('Invalid media checkpoint values.');
        }

        if ($durationms > 0) {
            $positionms = min($positionms, $durationms);
            $maxpositionms = min($maxpositionms, $durationms);
        }
        $maxpositionms = max($maxpositionms, $positionms);

        $conditions = [
            'userid' => $userid,
            'cmid' => $cmid,
            'resourcekey' => $resourcekey,
            'contenthash' => $contenthash,
        ];
        $record = $DB->get_record('local_udo_media_progress', $conditions, '*', IGNORE_MISSING);

        if (!$record) {
            if ($expectedrevision !== 0) {
                return self::empty_response(false);
            }

            $now = time();
            $newrecord = (object)[
                'userid' => $userid,
                'courseid' => $courseid,
                'cmid' => $cmid,
                'resourcekey' => $resourcekey,
                'contenthash' => $contenthash,
                'positionms' => $positionms,
                'maxpositionms' => $maxpositionms,
                'durationms' => $durationms,
                'revision' => 1,
                'lastcheckpointid' => strtolower($checkpointid),
                'timecreated' => $now,
                'timemodified' => $now,
            ];

            try {
                $newrecord->id = $DB->insert_record('local_udo_media_progress', $newrecord);
                return self::response($newrecord, true, true);
            } catch (\dml_write_exception $exception) {
                // Another device may have inserted the unique row concurrently.
                $record = $DB->get_record('local_udo_media_progress', $conditions, '*', IGNORE_MISSING);
                if (!$record) {
                    throw $exception;
                }
                return self::save_existing(
                    $record,
                    $positionms,
                    $maxpositionms,
                    $durationms,
                    $expectedrevision,
                    $checkpointid,
                );
            }
        }

        return self::save_existing(
            $record,
            $positionms,
            $maxpositionms,
            $durationms,
            $expectedrevision,
            $checkpointid,
        );
    }

    /**
     * Apply compare-and-set to an existing row.
     *
     * @param \stdClass $record Current record.
     * @param int $positionms Current position.
     * @param int $maxpositionms Furthest position.
     * @param int $durationms Duration.
     * @param int $expectedrevision Client revision.
     * @param string $checkpointid Unique checkpoint id.
     * @return array
     */
    private static function save_existing(
        \stdClass $record,
        int $positionms,
        int $maxpositionms,
        int $durationms,
        int $expectedrevision,
        string $checkpointid,
    ): array {
        global $DB;

        if (hash_equals((string)$record->lastcheckpointid, strtolower($checkpointid))) {
            return self::response($record, true, true);
        }

        if ((int)$record->revision !== $expectedrevision) {
            return self::response($record, false, true);
        }

        $durationms = $durationms > 0 ? $durationms : (int)$record->durationms;
        if ($durationms > 0) {
            $positionms = min($positionms, $durationms);
            $maxpositionms = min($maxpositionms, $durationms);
        }
        $maxpositionms = max((int)$record->maxpositionms, $maxpositionms, $positionms);
        if ($durationms > 0) {
            $maxpositionms = min($maxpositionms, $durationms);
        }

        $DB->execute(
            'UPDATE {local_udo_media_progress}
                SET positionms = :positionms,
                    maxpositionms = :maxpositionms,
                    durationms = :durationms,
                    revision = revision + 1,
                    lastcheckpointid = :checkpointid,
                    timemodified = :timemodified
              WHERE id = :id AND userid = :userid AND revision = :expectedrevision',
            [
                'positionms' => $positionms,
                'maxpositionms' => $maxpositionms,
                'durationms' => $durationms,
                'checkpointid' => strtolower($checkpointid),
                'timemodified' => time(),
                'id' => (int)$record->id,
                'userid' => (int)$record->userid,
                'expectedrevision' => $expectedrevision,
            ],
        );

        $current = $DB->get_record('local_udo_media_progress', ['id' => $record->id], '*', MUST_EXIST);
        $accepted = hash_equals((string)$current->lastcheckpointid, strtolower($checkpointid));
        return self::response($current, $accepted, true);
    }

    /**
     * Format a response without disclosing user ids or internal checkpoint tokens.
     *
     * @param \stdClass $record Checkpoint row.
     * @param bool $accepted Whether the write was accepted.
     * @param bool $hasprogress Whether a row exists.
     * @return array
     */
    private static function response(\stdClass $record, bool $accepted, bool $hasprogress): array {
        return [
            'accepted' => $accepted,
            'hasprogress' => $hasprogress,
            'positionms' => (int)$record->positionms,
            'maxpositionms' => (int)$record->maxpositionms,
            'durationms' => (int)$record->durationms,
            'revision' => (int)$record->revision,
            'timecreated' => (int)$record->timecreated,
            'timemodified' => (int)$record->timemodified,
        ];
    }

    /**
     * Empty response for a resource without a checkpoint.
     *
     * @param bool $accepted Whether the operation was accepted.
     * @return array
     */
    private static function empty_response(bool $accepted = true): array {
        return [
            'accepted' => $accepted,
            'hasprogress' => false,
            'positionms' => 0,
            'maxpositionms' => 0,
            'durationms' => 0,
            'revision' => 0,
            'timecreated' => 0,
            'timemodified' => 0,
        ];
    }
}
