#!/usr/bin/env python3
"""Non-destructive regression tests for Moodle backup restore preflight guards.

These tests create disposable local tar.gz files and stub pg_restore. They never
connect to PostgreSQL, access /var/moodledata, or execute a real restore.
"""
from __future__ import annotations

import hashlib
import os
from pathlib import Path
import subprocess
import tarfile
import tempfile
import unittest

ROOT = Path(__file__).resolve().parents[1]
RESTORE = ROOT / "moodle-restore"


class RestorePreflightTests(unittest.TestCase):
    def setUp(self) -> None:
        self.tempdir = tempfile.TemporaryDirectory(prefix="udo-restore-test-")
        self.root = Path(self.tempdir.name)
        self.mockbin = self.root / "bin"
        self.mockbin.mkdir()
        pg_restore = self.mockbin / "pg_restore"
        pg_restore.write_text(
            "#!/bin/sh\n"
            "if [ \"$1\" = \"--list\" ]; then\n"
            "  printf '%s\\n' 'Mock PostgreSQL archive catalog'\n"
            "  exit 0\n"
            "fi\n"
            "exit 97\n",
            encoding="utf-8",
        )
        pg_restore.chmod(0o755)
        self.archive = self.make_archive()

    def tearDown(self) -> None:
        self.tempdir.cleanup()

    def make_archive(self) -> Path:
        source = self.root / "source"
        (source / "moodledata" / "filedir").mkdir(parents=True)
        (source / "database.dump").write_bytes(b"mock PostgreSQL custom archive")
        (source / "moodledata" / "filedir" / "sample.txt").write_text(
            "mock Moodle file", encoding="utf-8"
        )
        archive = self.root / "moodle-test.tar.gz"
        with tarfile.open(archive, "w:gz") as bundle:
            bundle.add(source / "database.dump", arcname="database.dump")
            bundle.add(source / "moodledata", arcname="moodledata")
        return archive

    def write_sidecar(self) -> Path:
        digest = hashlib.sha256(self.archive.read_bytes()).hexdigest()
        sidecar = self.archive.with_name(self.archive.name + ".sha256")
        sidecar.write_text(f"{digest}  {self.archive.name}\n", encoding="ascii")
        return sidecar

    def run_restore(self, *args: str, extra_env: dict[str, str] | None = None) -> subprocess.CompletedProcess[str]:
        env = os.environ.copy()
        env["PATH"] = str(self.mockbin) + os.pathsep + env.get("PATH", "")
        if extra_env:
            env.update(extra_env)
        return subprocess.run(
            ["bash", str(RESTORE), *args],
            cwd=self.root,
            env=env,
            text=True,
            stdout=subprocess.PIPE,
            stderr=subprocess.PIPE,
            check=False,
            timeout=30,
        )

    def test_verify_without_sidecar_is_structural_only(self) -> None:
        result = self.run_restore("--verify", str(self.archive))
        self.assertEqual(result.returncode, 0, result.stderr)
        self.assertIn("structural verification OK", result.stdout)
        self.assertIn("not cryptographically verified", result.stdout)

    def test_verify_with_matching_sha256(self) -> None:
        self.write_sidecar()
        result = self.run_restore("--verify", str(self.archive))
        self.assertEqual(result.returncode, 0, result.stderr)
        self.assertIn("SHA-256 sidecar, archive structure and PostgreSQL catalog are valid", result.stdout)

    def test_verify_rejects_mismatched_sha256(self) -> None:
        sidecar = self.write_sidecar()
        self.archive.write_bytes(self.archive.read_bytes() + b"tamper")
        result = self.run_restore("--verify", str(self.archive))
        self.assertNotEqual(result.returncode, 0)
        self.assertIn("FAILED", result.stdout + result.stderr)
        self.assertTrue(sidecar.is_file())

    def test_destructive_restore_requires_hash_override_for_legacy_archive(self) -> None:
        result = self.run_restore(
            str(self.archive),
            extra_env={"MODO_RESTORE_CONFIRM": "YES"},
        )
        self.assertEqual(result.returncode, 2)
        self.assertIn("REFUSED: archive has no verified SHA-256 sidecar", result.stderr)
        self.assertNotIn("drop schema public", result.stdout + result.stderr)

    def test_destructive_restore_requires_primary_confirmation(self) -> None:
        result = self.run_restore(str(self.archive))
        self.assertEqual(result.returncode, 2)
        self.assertIn("destructive restore requires MODO_RESTORE_CONFIRM=YES", result.stderr)


if __name__ == "__main__":
    unittest.main(verbosity=2)
