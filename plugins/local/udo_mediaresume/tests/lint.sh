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
ET.parse(sys.argv[1])
print("XMLDB install.xml: PASS")
PY

node --check amd/src/mediaresume.js
node --check amd/build/mediaresume.min.js
test -s amd/src/mediaresume.js && test -s amd/build/mediaresume.min.js

grep -q "'local_udo_mediaresume_get_progress'" db/services.php
grep -q "'local_udo_mediaresume_save_progress'" db/services.php
grep -q "'ajax' => true" db/services.php
! grep -R -qE 'localStorage|sessionStorage' amd/src amd/build

echo "UDO media resume static checks: PASS"
echo "LIMIT: these checks do not install Moodle, validate XMLDB against Moodle core, or test AJAX/privacy/runtime behaviour."
