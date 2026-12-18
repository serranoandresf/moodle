#!/usr/bin/env bash
set -Eeuo pipefail

PLUGIN_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$PLUGIN_DIR"

command -v php >/dev/null || { echo "php is required" >&2; exit 1; }
command -v node >/dev/null || { echo "node is required" >&2; exit 1; }
command -v python3 >/dev/null || { echo "python3 is required" >&2; exit 1; }

find . -type f -name '*.php' -print0 | xargs -0 -n1 php -l
node --check amd/src/mediaresume.js
node --check amd/build/mediaresume.min.js
cmp -s amd/src/mediaresume.js amd/build/mediaresume.min.js

python3 - db/install.xml <<'PY'
import sys
import xml.etree.ElementTree as ET

root = ET.parse(sys.argv[1]).getroot()
table = root.find(".//TABLE[@NAME='local_udo_mediaresume']")
assert table is not None, "media progress table is missing"

fields = {field.attrib["NAME"] for field in table.findall("./FIELDS/FIELD")}
required = {
    "userid", "cmid", "filename", "contenthash", "positionms",
    "durationms", "version", "timemodified",
}
assert required <= fields, f"missing fields: {sorted(required - fields)}"

keys = table.findall("./KEYS/KEY")
assert any(
    key.attrib.get("TYPE") == "unique"
    and key.attrib.get("FIELDS") == "userid, cmid, filename, contenthash"
    for key in keys
), "per-user/per-context/media-version unique key is missing"

print("UDO media resume XMLDB structure: PASS")
PY

grep -Fq "'local_udo_mediaresume_get_progress'" db/services.php
grep -Fq "'local_udo_mediaresume_save_progress'" db/services.php
grep -Fq "'ajax' => true" db/services.php
grep -Fq "mod/page:view" classes/external/media_base.php
grep -Fq "is_media_embedded_in_page" classes/external/media_base.php
grep -Fq "get_contenthash()" classes/external/save_progress.php
grep -Fq "hash_equals" classes/external/save_progress.php
grep -Fq "get_lock(" classes/external/save_progress.php
grep -Fq "expectedversion" classes/external/save_progress.php
grep -Fq "completion" classes/external/save_progress.php
grep -Fq "'contextid' => (int)$PAGE->context->id" classes/hook_callbacks.php
grep -Fq "urlContextId" amd/src/mediaresume.js
grep -Fq "contextid' => (int)$PAGE->context->id" classes/hook_callbacks.php
grep -Fq "expectedContextId" amd/src/mediaresume.js
grep -Fq "lastLoadAttempt" amd/src/mediaresume.js
grep -Fq "newer_server_progress" amd/src/mediaresume.js
grep -Fq "pagehide" amd/src/mediaresume.js
grep -Fq "get_contexts_for_userid" classes/privacy/provider.php
grep -Fq "export_user_data" classes/privacy/provider.php
grep -Fq "delete_data_for_user" classes/privacy/provider.php
grep -Fq "media_reference_test" tests/media_reference_test.php
! grep -R -qE 'localStorage|sessionStorage' amd/src amd/build

echo "UDO media resume static checks: PASS"
echo "LIMIT: these checks do not install Moodle, run AJAX, or prove cross-device persistence against a live Moodle/PostgreSQL database."
