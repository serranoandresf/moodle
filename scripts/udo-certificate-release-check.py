#!/usr/bin/env python3
"""Static release-safety checks for the UDO Custom Certificate builder.

This is intentionally a source-level guard. It does not replace Moodle PHPUnit,
role-capability tests, a Docker build, or a real cron/issuance test.
"""
from __future__ import annotations

import pathlib
import re
import sys

ROOT = pathlib.Path(__file__).resolve().parents[1]
SOURCE = ROOT / "udo-english-certificates.php"


def require(condition: bool, message: str, failures: list[str]) -> None:
    if not condition:
        failures.append(message)


def section(source: str, start: str, end: str) -> str:
    first = source.find(start)
    last = source.find(end, first + len(start))
    if first < 0 or last < 0:
        return ""
    return source[first:last]


def main() -> int:
    failures: list[str] = []
    if not SOURCE.is_file():
        print(f"ERROR: expected file not found: {SOURCE}", file=sys.stderr)
        return 2
    source = SOURCE.read_text(encoding="utf-8")

    helper = section(
        source,
        "function umi_english_certificate_release_enabled(): bool {",
        "function umi_english_certificate_required_activity_ids(",
    )
    require(
        "get_config('moodle', 'udo_certificate_release_enabled') === '1'" in helper,
        "release switch must require the exact explicit value '1'",
        failures,
    )
    require(
        "get_config('moodle', 'udo_certificate_approval_roles_verified') === '1'" in helper,
        "approval-role verification acknowledgement must be required",
        failures,
    )
    require(
        "get_config('moodle', 'udo_certificate_historical_issuance_verified') === '1'" in helper,
        "historical-issuance verification acknowledgement must be required",
        failures,
    )

    approval = section(
        source,
        "function umi_english_certificate_ensure_academic_approval(",
        "function umi_english_certificate_ensure_template(",
    )
    builderstart = source.find("function umi_english_build_completion_certificates(): void {")
    builder = source[builderstart:] if builderstart >= 0 else ""
    require(bool(builder), "certificate builder function must exist", failures)

    require(
        "$releaseenabled = umi_english_certificate_release_enabled();" in approval,
        "academic approval builder must read the release switch",
        failures,
    )
    require(
        approval.count("'visible' => $releaseenabled ? 1 : 0") >= 2,
        "academic approval module must gate both creation and update visibility",
        failures,
    )
    require(
        approval.count("'visibleoncoursepage' => $releaseenabled ? 1 : 0") >= 2,
        "academic approval module must gate course-page visibility on creation and update",
        failures,
    )

    require(
        "$releaseenabled = umi_english_certificate_release_enabled();" in builder,
        "certificate builder must read the release switch",
        failures,
    )
    require(
        builder.count("'issueautomatically' => $releaseenabled ? 1 : 0") == 1,
        "new certificate activities must gate automatic issuance",
        failures,
    )
    require(
        "$customcert->issueautomatically = $releaseenabled ? 1 : 0;" in builder,
        "existing certificate activities must gate automatic issuance",
        failures,
    )
    require(
        builder.count("'visible' => $releaseenabled ? 1 : 0") >= 1
        and "$DB->set_field('course_modules', 'visible', $releaseenabled ? 1 : 0" in builder,
        "certificate activity visibility must follow the release switch",
        failures,
    )
    require(
        builder.count("'visibleoncoursepage' => $releaseenabled ? 1 : 0") >= 1
        and "$DB->set_field('course_modules', 'visibleoncoursepage', $releaseenabled ? 1 : 0" in builder,
        "certificate course-page visibility must follow the release switch",
        failures,
    )

    require(
        "$pausedcopy" in source
        and "Completar actividades durante esta fase piloto no emite un certificado." in source,
        "learner-facing copy must explain the default release hold",
        failures,
    )

    for token in [
        "'emailstudents' => 0",
        "'notifystudents' => 0",
        "'emailteachers' => 0",
        "$customcert->emailstudents = 0;",
        "$customcert->notifystudents = 0;",
        "$customcert->emailteachers = 0;",
    ]:
        require(token in builder, f"expected no-email policy is missing: {token}", failures)

    require(
        "UDO-ENG-' . $level . '-CERT-APPROVAL'" in source,
        "academic sign-off identifier must remain stable",
        failures,
    )
    require(
        "$required[] = $prefix . 'FINAL-WRITING';" in section(
            source,
            "function umi_english_certificate_required_activity_ids(string $level): array {",
            "function umi_english_certificate_ensure_element(",
        )
        and "$required[] = $prefix . 'FINAL-SPEAKING';" in section(
            source,
            "function umi_english_certificate_required_activity_ids(string $level): array {",
            "function umi_english_certificate_ensure_element(",
        ),
        "final Writing and Speaking must remain certificate prerequisites",
        failures,
    )

    # Keep the documented permission model aligned with Moodle's multi-role semantics.
    design_path = ROOT / "docs" / "udo-academic-approval-role-enforcement-design.md"
    matrix_path = ROOT / "docs" / "udo-english-permission-acceptance-matrix.md"
    require(design_path.is_file(), "approval permission design document must exist", failures)
    require(matrix_path.is_file(), "permission acceptance matrix must exist", failures)

    if design_path.is_file():
        design = design_path.read_text(encoding="utf-8")
        require(
            "`CAP_PREVENT` **no deniega**" in design,
            "design must document that PREVENT does not block another role's ALLOW",
            failures,
        )
        require(
            "`CAP_PROHIBIT` sí es una denegación absoluta" in design,
            "design must document Moodle's absolute PROHIBIT semantics",
            failures,
        )
        require(
            "Debe quedar bloqueado por `CAP_PROHIBIT`" in design,
            "design must require blocking mixed Teacher/Approver identities",
            failures,
        )
    if matrix_path.is_file():
        matrix = matrix_path.read_text(encoding="utf-8")
        require(
            "`CAP_PROHIBIT`" in matrix and "debe seguir bloqueada" in matrix,
            "permission matrix must require strict prohibition for mixed roles",
            failures,
        )
        require(
            "overrides `CAP_PREVENT` para roles con capacidad heredada" not in matrix,
            "permission matrix must not retain the withdrawn PREVENT design",
            failures,
        )

    # The A1-C2 progression helper must reject enrolment instances that can filter,
    # delay, expire or unenrol learners unexpectedly.
    pathway_path = ROOT / "udo-english-pathway.php"
    require(pathway_path.is_file(), "A1-C2 progression helper must exist", failures)
    if pathway_path.is_file():
        pathway = pathway_path.read_text(encoding="utf-8")
        for token in [
            "'customint2' => 0",
            "'customint3' => 0",
            "'customint4' => 0",
            "'customint5' => 0",
            "'enrolstartdate' => 0",
            "'enrolenddate' => 0",
            "(int)$instance->customint3 === 0",
            "(int)$instance->customint4 === 0",
            "(int)$instance->enrolstartdate === 0",
            "(int)$instance->enrolenddate === 0",
            "$hasemptygroupfilter",
        ]:
            require(token in pathway, f"A1-C2 progression safeguard is missing: {token}", failures)

    pathway_doc_path = ROOT / "docs" / "udo-english-pathway-enrolment-acceptance.md"
    require(pathway_doc_path.is_file(), "A1-C2 progression acceptance document must exist", failures)
    if pathway_doc_path.is_file():
        pathway_doc = pathway_doc_path.read_text(encoding="utf-8")
        require(
            "must be enrolled manually" in pathway_doc,
            "pathway documentation must disclose manual backfill for historical completers",
            failures,
        )
        require(
            "no group copying or group filter" in pathway_doc,
            "pathway documentation must specify the no-filter/no-group-copy policy",
            failures,
        )

    # A destructive restore without a SHA-256 sidecar needs a second explicit acknowledgement.
    restore_path = ROOT / "moodle-restore"
    backup_path = ROOT / "moodle-backup"
    backup_doc_path = ROOT / "docs" / "udo-backup-restore-acceptance.md"
    require(restore_path.is_file(), "restore script must exist", failures)
    require(backup_path.is_file(), "backup script must exist", failures)
    require(backup_doc_path.is_file(), "backup/restore acceptance document must exist", failures)
    if restore_path.is_file():
        restore = restore_path.read_text(encoding="utf-8")
        require(
            'MODO_RESTORE_CONFIRM' in restore and 'MODO_ALLOW_UNVERIFIED_RESTORE' in restore,
            "restore must require separate destructive and unverified-archive acknowledgements",
            failures,
        )
        require(
            'if [ "$mode" = "restore" ] && [ "$checksum_verified" -ne 1 ]' in restore,
            "unverified archive guard must apply to destructive restore",
            failures,
        )
        require(
            'checksum_verified=1' in restore
            and 'SHA-256 sidecar, archive structure and PostgreSQL catalog are valid' in restore
            and 'no SHA-256 sidecar was available' in restore,
            "restore must distinguish hash-verified and structural-only preflight",
            failures,
        )
    if backup_path.is_file():
        backup = backup_path.read_text(encoding="utf-8")
        for token in [
            'pg_restore --list',
            'gzip -t',
            'sha256sum',
            '"$checksum_file"',
        ]:
            require(token in backup, f"backup integrity step is missing: {token}", failures)
    if backup_doc_path.is_file():
        backup_doc = backup_doc_path.read_text(encoding="utf-8")
        require(
            "consistencia transaccional entre la base de datos y los archivos" in backup_doc,
            "backup/restore documentation must disclose the cross-resource consistency limitation",
            failures,
        )
        require(
            "MODO_ALLOW_UNVERIFIED_RESTORE=YES" in backup_doc,
            "backup/restore documentation must explain the legacy restore acknowledgement",
            failures,
        )

    # Check the scheduled backup hook and the isolated restore regression suite.
    entrypoint_path = ROOT / "railway-entrypoint.sh"
    restore_test_path = ROOT / "scripts" / "udo-backup-restore-test.py"
    workflow_path = ROOT / ".github" / "workflows" / "udo-english-quality.yml"
    require(entrypoint_path.is_file(), "Railway entrypoint must exist", failures)
    require(restore_test_path.is_file(), "non-destructive restore regression suite must exist", failures)
    require(workflow_path.is_file(), "quality workflow must exist", failures)
    if entrypoint_path.is_file():
        entrypoint = entrypoint_path.read_text(encoding="utf-8")
        require(
            "while sleep $(( (97200 - $(date +%s) % 86400) % 86400 )); do moodle-backup || true; done &" in entrypoint,
            "Railway entrypoint must keep the daily 03:00 UTC backup loop",
            failures,
        )
        require(
            "moodle cron 2>&1" in entrypoint and "sleep 60" in entrypoint,
            "Railway entrypoint must keep Moodle cron running",
            failures,
        )
    if restore_test_path.is_file():
        restore_tests = restore_test_path.read_text(encoding="utf-8")
        for test_name in [
            "test_verify_without_sidecar_is_structural_only",
            "test_verify_with_matching_sha256",
            "test_verify_rejects_mismatched_sha256",
            "test_destructive_restore_requires_hash_override_for_legacy_archive",
            "test_destructive_restore_requires_primary_confirmation",
        ]:
            require(test_name in restore_tests, f"restore regression test is missing: {test_name}", failures)
    if workflow_path.is_file():
        workflow = workflow_path.read_text(encoding="utf-8")
        require(
            "python3 scripts/udo-backup-restore-test.py" in workflow,
            "quality workflow must execute the non-destructive restore regression suite",
            failures,
        )

    # Do not overstate media resume support while the course builders lack server checkpoints.
    media_gap_path = ROOT / "docs" / "udo-media-progress-persistence-gap.md"
    require(media_gap_path.is_file(), "media progress persistence gap document must exist", failures)
    if media_gap_path.is_file():
        media_gap = media_gap_path.read_text(encoding="utf-8")
        for token in [
            "No se ha encontrado en el código de los cursos una garantía de persistencia",
            "no se debe anunciar que el curso permite reanudar audio/video",
            "MED-01",
            "MED-12",
            "La base de datos es la fuente de verdad",
        ]:
            require(token in media_gap, f"media progress gap acceptance is missing: {token}", failures)

    # Alpha media-progress plugin must be present, authenticated, privacy-aware and wired to all levels.
    media_plugin = ROOT / "plugins" / "local" / "udo_media_progress"
    media_paths = [
        "version.php", "db/install.xml", "db/services.php", "db/hooks.php",
        "classes/hook_callbacks.php", "classes/local/media_access.php",
        "classes/local/progress_repository.php", "classes/external/get_progress.php",
        "classes/external/save_progress.php", "classes/privacy/provider.php",
        "amd/src/player.js", "amd/build/player.min.js", "tests/progress_repository_test.php",
    ]
    for relative in media_paths:
        require((media_plugin / relative).is_file(), f"media progress plugin file missing: {relative}", failures)

    if (media_plugin / "classes/local/media_access.php").is_file():
        access = (media_plugin / "classes/local/media_access.php").read_text(encoding="utf-8")
        require(
            "is_enrolled($coursecontext, $USER, '', true)" in access
            and "require_capability('mod/page:view', $context)" in access
            and "'component' => 'mod_page'" in access
            and "'filearea' => 'content'" in access
            and "audio|video" in access,
            "media endpoint must enforce active enrolment, Page access and audio/video file ownership",
            failures,
        )

    if (media_plugin / "classes/local/progress_repository.php").is_file():
        repository = (media_plugin / "classes/local/progress_repository.php").read_text(encoding="utf-8")
        for token in [
            "WHERE id = :id AND userid = :userid AND revision = :expectedrevision",
            "maxpositionms = max((int)$record->maxpositionms, $maxpositionms, $positionms)",
            "hash_equals((string)$record->lastcheckpointid",
        ]:
            require(token in repository, f"media checkpoint concurrency guard missing: {token}", failures)

    if (media_plugin / "classes/privacy/provider.php").is_file():
        privacy = (media_plugin / "classes/privacy/provider.php").read_text(encoding="utf-8")
        for token in [
            "core_privacy\\local\\metadata\\provider",
            "core_privacy\\local\\request\\plugin\\provider",
            "core_privacy\\local\\request\\core_userlist_provider",
            "function export_user_data",
            "function delete_data_for_user",
            "function delete_data_for_users",
        ]:
            require(token in privacy, f"media progress privacy control missing: {token}", failures)

    if (media_plugin / "amd/src/player.js").is_file():
        player = (media_plugin / "amd/src/player.js").read_text(encoding="utf-8")
        require(
            "writeQueue(key, payload);" in player and "if (!navigator.onLine)" in player,
            "media player must queue checkpoints during temporary network loss",
            failures,
        )
        require(
            "queuedPayload.expectedrevision = Number(state.revision || 0)" not in player
            and "pending.expectedrevision = Number(state.revision || 0)" not in player,
            "offline replay must preserve the original revision to reject stale devices",
            failures,
        )
        require(
            "showServerConflict = function(serverState)" in player and "showServerConflict(result)" in player,
            "media player must present an explicit resolution for multi-device conflicts",
            failures,
        )

    if (media_plugin / "classes/hook_callbacks.php").is_file():
        callback = (media_plugin / "classes/hook_callbacks.php").read_text(encoding="utf-8")
        require(
            "during_initial_install()" in callback
            and "get_config('local_udo_media_progress', 'version')" in callback,
            "media hook must not run before plugin installation completes",
            failures,
        )

    # Course builders attach a stable Page key and stored-file contenthash to unit audio.
    for path in [
        "udo-english-a1-audio.php", "udo-english-a2.php", "udo-english-b1.php",
        "udo-english-b2.php", "udo-english-c1.php", "udo-english-c2.php",
    ]:
        source_path = ROOT / path
        require(source_path.is_file(), f"audio builder missing: {path}", failures)
        if source_path.is_file():
            audio_builder = source_path.read_text(encoding="utf-8")
            require(
                'data-udo-media-progress="1"' in audio_builder
                and "$storedfile->get_contenthash()" in audio_builder
                and "$mediaattributes" in audio_builder,
                f"audio builder must set stable server-side media identity: {path}",
                failures,
            )

    if workflow_path.is_file():
        workflow = workflow_path.read_text(encoding="utf-8")
        require(
            "Lint UDO media progress plugin" in workflow,
            "quality workflow must lint the alpha media progress plugin",
            failures,
        )
    if (ROOT / "Dockerfile").is_file():
        dockerfile = (ROOT / "Dockerfile").read_text(encoding="utf-8")
        require(
            "find /var/www/moodle/public/local/udo_media_progress" in dockerfile,
            "Docker build must PHP-lint the media progress plugin",
            failures,
        )

    if failures:
        print("FAIL: UDO certificate release safety checks")
        for failure in failures:
            print(f"- {failure}")
        return 1

    print("PASS: UDO certificate release safety checks")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
