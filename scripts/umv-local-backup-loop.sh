#!/usr/bin/env bash
# Local-only UMV backup loop for the self-hosted Compose deployment.
# Stores a PostgreSQL custom dump plus moodledata on the host bind mount.
set -euo pipefail

: "${PGHOST:=postgres}"
: "${PGPORT:=5432}"
: "${PGUSER:?PGUSER is required}"
: "${PGDATABASE:?PGDATABASE is required}"
: "${PGPASSWORD:?PGPASSWORD is required}"
: "${UMV_BACKUP_DIR:=/backups}"

backup_dir="$UMV_BACKUP_DIR"
mkdir -p "$backup_dir"

echo "umv-local-backup: waiting for PostgreSQL..."
until pg_isready -h "$PGHOST" -p "$PGPORT" -U "$PGUSER" >/dev/null 2>&1; do
  sleep 5
done

echo "umv-local-backup: waiting for Moodle installation to finish..."
until [ "$(psql -qtAX -v ON_ERROR_STOP=1 -c "SELECT to_regclass('public.mdl_config') IS NOT NULL")" = "t" ]; do
  sleep 10
done
until [ "$(psql -qtAX -v ON_ERROR_STOP=1 -c "SELECT COALESCE((SELECT value FROM mdl_config WHERE name = 'rolesactive'), '0')")" = "1" ]; do
  sleep 10
done

while true; do
  stamp="$(date -u +%Y%m%d-%H%M%S)"
  work="$(mktemp -d)"
  archive="$backup_dir/moodle-$stamp.tar.gz"
  trap 'rm -rf "$work"; rm -f "$archive" "$archive.sha256"' EXIT

  echo "umv-local-backup: creating $archive"
  pg_dump -Fc -f "$work/database.dump"
  tar -czf "$archive" -C "$work" database.dump -C /var \
    --exclude=moodledata/cache \
    --exclude=moodledata/localcache \
    --exclude=moodledata/sessions \
    --exclude=moodledata/temp \
    --exclude=moodledata/trashdir \
    --exclude=moodledata/lock \
    --exclude=moodledata/climaintenance.html \
    moodledata
  sha256sum "$archive" > "$archive.sha256"

  # Keep the seven newest completed archives and their checksum sidecars.
  mapfile -t stale < <(
    find "$backup_dir" -maxdepth 1 -type f -name 'moodle-*.tar.gz' -printf '%T@ %p\n' \
      | sort -nr \
      | awk 'NR > 7 { $1 = ""; sub(/^ /, ""); print }'
  )
  for oldarchive in "${stale[@]}"; do
    rm -f "$oldarchive" "$oldarchive.sha256"
  done

  echo "umv-local-backup: completed $(basename "$archive") ($(du -h "$archive" | cut -f1)); checksum saved."
  rm -rf "$work"
  trap - EXIT
  sleep 86400
done
