<?php
namespace local_udo_media_progress;

use advanced_testcase;
use local_udo_media_progress\local\progress_repository;

defined('MOODLE_INTERNAL') || die();

/**
 * Tests for server-side playback checkpoint storage and concurrency.
 *
 * @package local_udo_media_progress
 * @category test
 */
final class progress_repository_test extends advanced_testcase {
    /** @var \stdClass */
    private $course;

    /** @var \stdClass */
    private $user;

    /** @var int */
    private $cmid;

    /**
     * Create an authenticated user and a real Page course module.
     */
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest(true);

        $this->course = $this->getDataGenerator()->create_course();
        $this->user = $this->getDataGenerator()->create_user();
        $page = $this->getDataGenerator()->create_module('page', [
            'course' => $this->course->id,
            'name' => 'Listening checkpoint test',
            'idnumber' => 'UDO-ENG-TEST-U01',
            'content' => '<p>Test audio activity</p>',
            'contentformat' => FORMAT_HTML,
        ]);
        $cm = get_coursemodule_from_instance('page', $page->id, $this->course->id, false, MUST_EXIST);
        $this->cmid = (int)$cm->id;
    }

    /**
     * A first checkpoint is persisted and can be read back from the Moodle database.
     */
    public function test_first_checkpoint_is_stored_and_read_back(): void {
        $checkpointid = '10000000-0000-4000-8000-000000000001';

        $saved = progress_repository::save(
            (int)$this->user->id,
            (int)$this->course->id,
            $this->cmid,
            'UDO-ENG-TEST-U01',
            str_repeat('a', 40),
            12000,
            12000,
            60000,
            0,
            $checkpointid,
        );

        $this->assertTrue($saved['accepted']);
        $this->assertTrue($saved['hasprogress']);
        $this->assertSame(12000, $saved['positionms']);
        $this->assertSame(12000, $saved['maxpositionms']);
        $this->assertSame(1, $saved['revision']);

        $loaded = progress_repository::get(
            (int)$this->user->id,
            $this->cmid,
            'UDO-ENG-TEST-U01',
            str_repeat('a', 40),
        );
        $this->assertTrue($loaded['hasprogress']);
        $this->assertSame(12000, $loaded['positionms']);
        $this->assertSame(1, $loaded['revision']);
    }

    /**
     * A newer device revision wins; an older device cannot overwrite it.
     */
    public function test_stale_device_cannot_overwrite_newer_checkpoint(): void {
        progress_repository::save(
            (int)$this->user->id,
            (int)$this->course->id,
            $this->cmid,
            'UDO-ENG-TEST-U01',
            str_repeat('b', 40),
            10000,
            10000,
            60000,
            0,
            '10000000-0000-4000-8000-000000000002',
        );

        $newer = progress_repository::save(
            (int)$this->user->id,
            (int)$this->course->id,
            $this->cmid,
            'UDO-ENG-TEST-U01',
            str_repeat('b', 40),
            30000,
            30000,
            60000,
            1,
            '10000000-0000-4000-8000-000000000003',
        );
        $this->assertTrue($newer['accepted']);
        $this->assertSame(2, $newer['revision']);

        $stale = progress_repository::save(
            (int)$this->user->id,
            (int)$this->course->id,
            $this->cmid,
            'UDO-ENG-TEST-U01',
            str_repeat('b', 40),
            15000,
            15000,
            60000,
            1,
            '10000000-0000-4000-8000-000000000004',
        );

        $this->assertFalse($stale['accepted']);
        $this->assertSame(30000, $stale['positionms']);
        $this->assertSame(2, $stale['revision']);
    }

    /**
     * Rewinding to repeat a phrase changes resume position, not furthest progress.
     */
    public function test_rewind_preserves_maximum_position(): void {
        progress_repository::save(
            (int)$this->user->id,
            (int)$this->course->id,
            $this->cmid,
            'UDO-ENG-TEST-U01',
            str_repeat('c', 40),
            45000,
            45000,
            60000,
            0,
            '10000000-0000-4000-8000-000000000005',
        );

        $rewound = progress_repository::save(
            (int)$this->user->id,
            (int)$this->course->id,
            $this->cmid,
            'UDO-ENG-TEST-U01',
            str_repeat('c', 40),
            12000,
            12000,
            60000,
            1,
            '10000000-0000-4000-8000-000000000006',
        );

        $this->assertTrue($rewound['accepted']);
        $this->assertSame(12000, $rewound['positionms']);
        $this->assertSame(45000, $rewound['maxpositionms']);
        $this->assertSame(2, $rewound['revision']);
    }

    /**
     * Repeating the same checkpoint id is idempotent and does not add a revision.
     */
    public function test_duplicate_checkpoint_is_idempotent(): void {
        $checkpointid = '10000000-0000-4000-8000-000000000007';
        $first = progress_repository::save(
            (int)$this->user->id,
            (int)$this->course->id,
            $this->cmid,
            'UDO-ENG-TEST-U01',
            str_repeat('d', 40),
            20000,
            20000,
            60000,
            0,
            $checkpointid,
        );

        $replayed = progress_repository::save(
            (int)$this->user->id,
            (int)$this->course->id,
            $this->cmid,
            'UDO-ENG-TEST-U01',
            str_repeat('d', 40),
            20000,
            20000,
            60000,
            1,
            $checkpointid,
        );

        $this->assertTrue($first['accepted']);
        $this->assertTrue($replayed['accepted']);
        $this->assertSame(1, $replayed['revision']);
        $this->assertSame(20000, $replayed['positionms']);
    }
}
