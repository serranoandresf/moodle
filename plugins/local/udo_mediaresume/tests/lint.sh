#!/usr/bin/env bash
set -Eeuo pipefail

PLUGIN_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$PLUGIN_DIR"

command -v php >/dev/null || { echo "php is required" >&2; exit 1; }
command -v node >/dev/null || { echo "node is required" >&2; exit 1; }
command -v python3 >/dev/null || { echo "python3 is required" >&2; exit 1; }

find . -type f -name '*.php' -print0 | xargs -0 -n1 php -l

python3 - install.xml <<'PY'
import sys
import xml.etree.ElementTree as ET

root = ET.parse(sys.argv[1]).getroot()
table = root.find(".//TABLE[@NAME='local_udo_mediaresume']")
assert table is not None, "progress table is missing"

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
), "per-user/per-resource unique key is missing"

print("XMLDB install.xml structure: PASS")
PY

grep -Fq 'use core_external\external_api;' classes/external/media_base.php
grep -Fq 'use core_external\external_function_parameters;' classes/external/get_progress.php
grep -Fq "'hook' => \core\hook\output\before_standard_top_of_body_html_generation::class" db/hooks.php
grep -Fq "url.origin !== window.location.origin" amd/src/mediaresume.js
grep -Fq "SELECT DISTINCT ctx.id" classes/privacy/provider.php
grep -Fq "'modulename' => 'page'" classes/privacy/provider.php
grep -Fq "media.addEventListener('seeked'" amd/src/mediaresume.js
grep -Fq "window.addEventListener('online'" amd/src/mediaresume.js
grep -Fq "getString('start_over_button')" amd/src/mediaresume.js
grep -Fq "getString('resume_near_end')" amd/src/mediaresume.js
grep -Fq "savePending" amd/src/mediaresume.js
grep -Fq "start_over_button" lang/es/local_udo_mediaresume.php
grep -Fq "start_over_button" lang/en/local_udo_mediaresume.php
grep -Fq "resume_near_end" lang/es/local_udo_mediaresume.php
grep -Fq "resume_near_end" lang/en/local_udo_mediaresume.php
grep -Fq "strings_for_js" classes/hook_callbacks.php
grep -Fq "[['cmid' => \$cmid]]" classes/hook_callbacks.php
grep -Fq "self::validate_context(\$context);" classes/external/media_base.php

node --check amd/src/mediaresume.js
node --check amd/build/mediaresume.min.js
test -s amd/src/mediaresume.js && test -s amd/build/mediaresume.min.js

grep -q "'local_udo_mediaresume_get_progress'" db/services.php
grep -q "'local_udo_mediaresume_save_progress'" db/services.php
grep -q "'ajax' => true" db/services.php
! grep -R -qE 'localStorage|sessionStorage' amd/src amd/build

echo "UDO media resume static checks: PASS"
echo "LIMIT: these checks do not install Moodle, validate XMLDB against Moodle core, or test AJAX/privacy/runtime behaviour."
