<?php
defined('MOODLE_INTERNAL') || die();

/**
 * Upgrade the UDO media progress plugin.
 *
 * @param int $oldversion Previous plugin version.
 * @return bool
 */
function xmldb_local_udo_progress_upgrade(int $oldversion): bool {
    global $DB;

    $dbman = $DB->get_manager();

    if ($oldversion < 2026121406) {
        $table = new xmldb_table('local_udo_media_progress');
        $field = new xmldb_field(
            'revision',
            XMLDB_TYPE_INTEGER,
            '10',
            null,
            XMLDB_NOTNULL,
            null,
            '1',
            'filehash'
        );

        if ($dbman->table_exists($table) && !$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        upgrade_plugin_savepoint(true, 2026121406, 'local', 'udo_progress');
    }

    return true;
}
