#!/bin/bash
# Railway entrypoint for Moodle: installs/upgrades from the CLI, serves the site,
# runs cron and nightly backups. Long-running data operations coordinate via flock.
set -euo pipefail

rm -f /etc/apache2/mods-enabled/mpm_event.* /etc/apache2/mods-enabled/mpm_worker.*

mem=$(cat /sys/fs/cgroup/memory.max 2>/dev/null || echo max)
[ "$mem" = max ] && mem=$((8 << 30))
workers=$(( (mem / 1048576 - 384) / 96 ))
workers=${MOODLE_APACHE_WORKERS:-$(( workers < 1 ? 1 : workers > 64 ? 64 : workers ))}
printf '<IfModule mpm_prefork_module>\n\tMaxRequestWorkers %s\n</IfModule>\n' "$workers" \
  > /etc/apache2/conf-enabled/zz-workers.conf

: "${MOODLE_URL:?MOODLE_URL is not set: the site address, https://<your domain>}"
data=/var/moodledata
operation_lock=/tmp/moodle-operation.lock
restore_request=/tmp/moodle-restore-requested
restore_failed="$data/.moodle-restore-failed"
restore_in_progress="$data/.moodle-restore-in-progress"
: > "$operation_lock"
chown www-data: "$data"

maint=
if [ -e "$data/climaintenance.html" ]; then
  if cmp -s "$data/climaintenance.html" /usr/local/share/railway/maintenance.html; then
    maint=1
    echo "railway: found a previous startup page; it will be cleared after setup"
  fi
else
  install -o www-data -m 644 /usr/local/share/railway/maintenance.html "$data/climaintenance.html"
  maint=1
fi

# A container restart can erase /tmp locks while the persistent restore marker
# survives. Ensure the site is actually offline before Apache accepts requests.
if [ -e "$restore_failed" ] || [ -e "$restore_in_progress" ]; then
  if [ ! -e "$data/climaintenance.html" ]; then
    install -o www-data -m 644 /usr/local/share/railway/maintenance.html "$data/climaintenance.html"
  fi
fi

trap 'kill $(jobs -p) 2>/dev/null; wait; exit 0' TERM INT
apache2-foreground &
apache_pid=$!

q() { psql -qtAX -v ON_ERROR_STOP=1 -c "$1"; }
for i in $(seq 90); do
  q 'select 1' >/dev/null 2>&1 && break
  [ "$i" = 90 ] && { echo "railway: database not reachable after 3 minutes"; exit 1; }
  sleep 2
done

# If rollback previously failed, leave Moodle in maintenance and do not upgrade,
# run cron, or write another backup until an administrator has recovered it.
if [ -e "$restore_failed" ] || [ -e "$restore_in_progress" ]; then
  echo "railway: a restore recovery marker is present; automatic database changes, cron and backups are paused. Manual recovery is required."
  wait -n "$apache_pid"
  exit 1
fi

if [ "$(q "select to_regclass('mdl_config') is not null")" = t ] &&
   [ "$(q "select count(*) from mdl_config where name = 'rolesactive' and value = '1'")" = 0 ]; then
  echo "railway: an earlier install did not finish; clearing it and starting over"
  q "select format('drop table %I cascade;', tablename) from pg_tables
     where schemaname = 'public' and tablename like 'mdl\_%'" | psql -q -v ON_ERROR_STOP=1 >/dev/null
fi
if [ "$(q "select to_regclass('mdl_config') is not null")" != t ]; then
  echo "railway: first boot, installing Moodle $MOODLE_VERSION"
  moodle install_database --agree-license --lang=es --adminuser=admin \
    --adminpass="${MOODLE_ADMIN_PASSWORD:?MOODLE_ADMIN_PASSWORD is not set}" \
    --adminemail="${MOODLE_ADMIN_EMAIL:-admin@example.com}" \
    --fullname="Universidad del Oriente" --shortname=UDO
fi

rc=0
moodle upgrade --is-pending >/dev/null 2>&1 || rc=$?
case "$rc" in
  0)
    ;;
  2)
    echo "railway: upgrading the database to Moodle $MOODLE_VERSION and the plugins in the image"
    moodle upgrade --non-interactive
    moodle purge_caches
    ;;
  *)
    echo "railway: Moodle upgrade preflight failed with exit code $rc; refusing to serve the site" >&2
    exit "$rc"
    ;;
esac

moodle udo-configure
moodle purge_caches --lang

[ -n "$maint" ] && rm -f "$data/climaintenance.html"
echo "railway: Moodle is up at $MOODLE_URL"

while :; do
  flock -n -s "$operation_lock" bash -c \
    '[ ! -e /tmp/moodle-restore-requested ] && [ ! -e /var/moodledata/.moodle-restore-in-progress ] && [ ! -e /var/moodledata/.moodle-restore-failed ] && exec moodle cron' \
    2>&1 | grep -E 'task failed:|Fatal error|PHP (Warning|Notice)|^Warning:|Exception' || true
  sleep 60
done &

if [ -n "${S3_BUCKET:-}" ]; then
  while sleep $(( (97200 - $(date +%s) % 86400) % 86400 )); do moodle-backup || true; done &
fi

wait -n "$apache_pid"
exit 1
