<?php
defined('MOODLE_INTERNAL') || die();

/**
 * Tests the server-side Page media reference whitelist.
 */
class local_udo_mediaresume_media_reference_test extends advanced_testcase {
    /**
     * A Page must embed the exact filename as a quoted src on a media element.
     *
     * @dataProvider embedded_media_reference_provider
     * @param string $html
     * @param string $filename
     * @param bool $expected
     */
    public function test_media_reference_is_exact(string $html, string $filename, bool $expected): void {
        $method = new ReflectionMethod(
            \local_udo_mediaresume\external\media_base::class,
            'is_media_embedded_in_page'
        );
        $method->setAccessible(true);
        $actual = $method->invoke(null, $html, $filename);
        $this->assertSame($expected, $actual);
    }

    /**
     * @return array
     */
    public static function embedded_media_reference_provider(): array {
        return [
            'audio source in plugin file area' => [
                '<audio controls><source src="@@PLUGINFILE@@/demo.mp3" type="audio/mpeg"></audio>',
                'demo.mp3',
                true,
            ],
            'video src in plugin file area' => [
                "<video src='@@PLUGINFILE@@/intro.mp4'></video>",
                'intro.mp4',
                true,
            ],
            'query suffix after exact filename' => [
                '<audio src="@@PLUGINFILE@@/lesson.mp3?forcedownload=0"></audio>',
                'lesson.mp3',
                true,
            ],
            'ordinary page text is not a media source' => [
                '<p>demo.mp3</p>',
                'demo.mp3',
                false,
            ],
            'data-src is not the src attribute' => [
                '<audio data-src="@@PLUGINFILE@@/demo.mp3"></audio>',
                'demo.mp3',
                false,
            ],
            'similar filename is not an exact match' => [
                '<audio src="@@PLUGINFILE@@/demo.mp3.backup"></audio>',
                'demo.mp3',
                false,
            ],
            'different filename is rejected' => [
                '<source src="@@PLUGINFILE@@/other.mp3">',
                'demo.mp3',
                false,
            ],
        ];
    }
}
