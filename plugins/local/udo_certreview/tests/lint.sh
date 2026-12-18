#!/usr/bin/env bash
set -Eeuo pipefail

PLUGIN_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$PLUGIN_DIR"

command -v php >/dev/null || { echo "php is required" >&2; exit 1; }
command -v python3 >/dev/null || { echo "python3 is required" >&2; exit 1; }

find . -type f -name '*.php' -print0 | xargs -0 -n1 php -l

python3 - install.xml <<'PY'
import sys
import xml.etree.ElementTree as ET

root = ET.parse(sys.argv[1]).getroot()
table = root.find(".//TABLE[@NAME='local_udo_certreview']")
assert table is not None, "academic review audit table is missing"

fields = {field.attrib["NAME"] for field in table.findall("./FIELDS/FIELD")}
required = {
    "courseid", "userid", "reviewerid", "policyversion", "sequence",
    "decision", "reviewcomment", "evidencejson", "evidencehash",
    "previousid", "timecreated",
}
assert required <= fields, f"missing fields: {sorted(required - fields)}"

keys = table.findall("./KEYS/KEY")
assert any(
    key.attrib.get("TYPE") == "unique"
    and key.attrib.get("FIELDS") == "courseid, userid, policyversion, sequence"
    for key in keys
), "decision sequence unique key is missing"

print("UDO certreview XMLDB structure: PASS")
PY

grep -Fq "'local/udo_certreview:approve'" db/access.php
grep -Fq "'contextlevel' => CONTEXT_COURSE" db/access.php
grep -Fq "'archetypes' => []" db/access.php

grep -Fq "public const POLICY_VERSION" classes/review_manager.php
grep -Fq "mod/assign:submit" classes/review_manager.php
grep -Fq "mod/assign:grade" classes/review_manager.php
grep -Fq "A reviewer cannot approve their own academic record." classes/review_manager.php
grep -Fq "quiz_attempts" classes/review_manager.php
grep -Fq "quiz_grades" classes/review_manager.php
grep -Fq "assign_submission" classes/review_manager.php
grep -Fq "assignsubmission_onlinetext" classes/review_manager.php
grep -Fq "different Assignment attempt than the latest Writing submission" classes/review_manager.php
grep -Fq "Writing submission was edited after its saved teacher grade" classes/review_manager.php
grep -Fq "timemodified" classes/review_manager.php

grep -Fq "rubriccomputedgrade" classes/review_manager.php
grep -Fq "rubricdefinitionhash" classes/review_manager.php

grep -Fq "grade calculated from the active rubric" classes/review_manager.php
grep -Fq "required activity is not currently visible" classes/review_manager.php
grep -Fq "get_active_method() !== 'rubric'" classes/review_manager.php
grep -Fq "gradingform_instance::INSTANCE_STATUS_ACTIVE" classes/review_manager.php
grep -Fq "assignfeedback_comments" classes/review_manager.php
grep -Fq "str_ireplace" classes/review_manager.php

grep -Fq "completion_info" classes/review_manager.php
grep -Fq "start_delegated_transaction" classes/review_manager.php
grep -Fq "ORDER BY policyversion DESC, sequence DESC, id DESC" classes/review_manager.php
grep -Fq "MAX(r2.policyversion)" classes/task/revalidate_approvals.php
grep -Fq "issue_created" db/events.php
grep -Fq "get_lock(" classes/review_manager.php
grep -Fq "existing approval and any issued certificate must be invalidated before a new approval" classes/review_manager.php
grep -Fq "The manual completion toggle is not prohibited for every current Moodle role." classes/review_manager.php
grep -Fq "invalidate_stale_approval" classes/review_manager.php
grep -Fq "mod_customcert\\service\\issue_repository" classes/review_manager.php
grep -Fq "delete_for_certificate" classes/review_manager.php
grep -Fq "mod_customcert\\event\\issue_deleted" classes/review_manager.php
grep -Fq "certificate_revocations" classes/review_manager.php
grep -Fq "issue_created" db/events.php
grep -Fq "observer::issue_created" db/events.php
grep -Fq "revoke_residual_issues_for_student" classes/observer.php
grep -Fq "decision IN ('approve', 'revoke')" classes/task/revalidate_approvals.php
grep -Fq "issue_created" classes/observer.php
grep -Fq "user_graded" db/events.php
grep -Fq "event->userid" classes/observer.php
grep -Fq "get_prerequisite_specs" classes/observer.php
grep -Fq "approval_marker_reset" classes/observer.php
grep -Fq "assessable_submitted" db/events.php
grep -Fq "submission_graded" db/events.php
grep -Fq "attempt_submitted" db/events.php
grep -Fq "observer::user_graded" classes/observer.php
grep -Fq "observer::assessable_submitted" classes/observer.php
grep -Fq "observer::submission_graded" classes/observer.php
grep -Fq "observer::attempt_submitted" classes/observer.php
grep -Fq "revalidate_approvals" db/tasks.php
grep -Fq "SELECT r.id, r.courseid" classes/task/revalidate_approvals.php
grep -Fq "AUTOMATIC SYSTEM INVALIDATION" classes/review_manager.php
grep -Fq "certificateissuesrevoked" classes/review_manager.php
grep -Fq "evidencehash" classes/review_manager.php

grep -Fq "require_sesskey()" review.php
grep -Fq "local/udo_certreview:approve" review.php
grep -Fq "action' => 'invalidate'" review.php
grep -Fq "action' => 'approve'" review.php
grep -Fq "get_string('approvalstale'" review.php

grep -Fq "core_privacy" classes/privacy/provider.php
grep -Fq "get_contexts_for_userid" classes/privacy/provider.php
grep -Fq "courseid1" classes/privacy/provider.php
grep -Fq "courseid2" classes/privacy/provider.php
grep -Fq "get_users_in_context" classes/privacy/provider.php
grep -Fq "export_user_data" classes/privacy/provider.php
grep -Fq "delete_data_for_user" classes/privacy/provider.php
grep -Fq "delete_data_for_all_users_in_context" classes/privacy/provider.php

# This component must not use Assignment's grade-save API or write gradebook rows.
! grep -R -qE "assign::save_grade|update_record\(['"]assign_grades|insert_record\(['"]grade_grades|update_record\(['"]grade_grades" classes

echo "UDO academic review static checks: PASS"
echo "LIMIT: these checks do not install Moodle, run AJAX, test access combinations, or verify Custom Certificate public-code revocation."
