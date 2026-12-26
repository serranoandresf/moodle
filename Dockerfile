# PHP 8.4 (Moodle 5.2 needs 8.3+) on a fixed Debian release; PHP patch releases
# still come through. Moodle itself is pinned below: bump MOODLE_VERSION and its
# checksum deliberately, and the next start upgrades the site from the CLI.
FROM php:8.4-apache-trixie

# The extensions Moodle needs beyond the image's built-ins, Ghostscript for PDF
# annotation in assignments, and the Postgres client the backup job runs.
RUN set -eux; \
	savedAptMark="$(apt-mark showmanual)"; \
	apt-get update; \
	apt-get install -y --no-install-recommends libfreetype-dev libicu-dev libjpeg62-turbo-dev libpng-dev libpq-dev libwebp-dev libxml2-dev libzip-dev; \
	docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp; \
	docker-php-ext-install -j"$(nproc)" exif gd intl pgsql soap zip; \
	apt-mark auto '.*' > /dev/null; \
	apt-mark manual $savedAptMark > /dev/null; \
	find /usr/local -type f -name '*.so*' -exec ldd '{}' ';' \
		| awk '/=>/ { so = $(NF-1); if (index(so, "/usr/local/") == 1) { next }; gsub("^/(usr/)?", "", so); printf "*%s\n", so }' \
		| sort -u | xargs -r dpkg-query --search | cut -d: -f1 | sort -u | xargs -rt apt-mark manual; \
	apt-get purge -y --auto-remove -o APT::AutoRemove::RecommendsImportant=false; \
	apt-get install -y --no-install-recommends ghostscript postgresql-client espeak-ng ffmpeg util-linux; \
	rm -rf /var/lib/apt/lists/*; \
	php -m | grep -qx sodium; php -m | grep -qx intl

# The official release package. The code stays in the image, owned by root: only
# the data directory is on the volume, which keeps it small and makes an upgrade a
# plain redeploy. Plugins are added to the image from plugins/ (see its README).
ENV MOODLE_VERSION=5.2.6
RUN set -eux; \
	curl -fsSL -o /tmp/moodle.tgz "https://packaging.moodle.org/stable502/moodle-${MOODLE_VERSION}.tgz"; \
	echo '11f60ec09ffc1566e591c2062b17bb48a5c9271efb0e0435a43651ae621d7e7a  /tmp/moodle.tgz' | sha256sum -c -; \
	mkdir -p /var/www/moodle; \
	tar -xzf /tmp/moodle.tgz -C /var/www/moodle --strip-components=1 --no-same-owner; \
	rm /tmp/moodle.tgz
# The PHP libraries Moodle lists in composer.json, installed the way its install
# guide says (without them, Environment reports "Composer dependencies were not found").
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
RUN set -eux; \
	cd /var/www/moodle; \
	COMPOSER_ALLOW_SUPERUSER=1 COMPOSER_HOME=/tmp/composer composer install --no-dev --classmap-authoritative --no-interaction --no-progress; \
	rm -rf /usr/local/bin/composer /tmp/composer
COPY config.php /var/www/moodle/
COPY plugins/ /var/www/moodle/public/
COPY scripts/patch-customcert-automatic-issuance.php /tmp/patch-customcert-automatic-issuance.php
# Pin the stable Moodle 5.2 Custom Certificate plugin release used for verifiable PDFs.
# Its upstream scheduler query is patched so issueautomatically works when every
# notification/email option is disabled, and direct issue creation checks the learner's
# activity availability (including site-admin download requests); the patch fails closed on drift.
RUN set -eux; \
    mkdir -p /var/www/moodle/public/mod/customcert; \
    curl -fLsS "https://github.com/mdjnelson/moodle-mod_customcert/archive/0bb261441e65cb020e2361aea234482f0850409e.tar.gz" | tar -xz --strip-components=1 -C /var/www/moodle/public/mod/customcert; \
    php -l /tmp/patch-customcert-automatic-issuance.php; \
    php /tmp/patch-customcert-automatic-issuance.php; \
    php -l /var/www/moodle/public/mod/customcert/version.php; \
    php -l /var/www/moodle/public/mod/customcert/classes/service/certificate_repository.php; \
    php -l /var/www/moodle/public/mod/customcert/classes/service/certificate_issue_service.php; \
    php -l /var/www/moodle/public/mod/customcert/classes/service/certificate_issuer_service.php; \
    rm /tmp/patch-customcert-automatic-issuance.php
RUN php -l /var/www/moodle/config.php

# Moodle's recommended PHP settings; OPcache has to hold ~50,000 files.
RUN printf '%s\n' 'memory_limit = 256M' 'upload_max_filesize = 256M' 'post_max_size = 256M' \
		'max_execution_time = 300' 'max_input_vars = 5000' 'expose_php = Off' 'zend.exception_ignore_args = On' \
		'opcache.memory_consumption = 128' 'opcache.max_accelerated_files = 65407' 'opcache.revalidate_freq = 60' \
	> /usr/local/etc/php/conf.d/moodle.ini

# Apache on Railway's $PORT, IPv6 and IPv4 (the [::] socket takes both where it can,
# and Apache falls back to IPv4 alone on hosts without IPv6). Errors go to stdout:
# Railway paints all of stderr red, including Apache's startup notices.
ENV PORT=8080
RUN set -eux; \
	printf 'Listen [::]:${PORT}\nListen 0.0.0.0:${PORT}\n' > /etc/apache2/ports.conf; \
	ln -sfT /dev/stdout /var/log/apache2/error.log; \
	sed -i 's/^ServerTokens OS/ServerTokens Prod/; s/^ServerSignature On/ServerSignature Off/' /etc/apache2/conf-available/security.conf; \
	mkdir -p /usr/local/share/railway /var/moodledata; \
	echo ok > /usr/local/share/railway/healthz
# Moodle's router also takes paths ending in .php that are not files; the image's
# PHP handler would answer those with a 404 before FallbackResource sees them.
RUN sed -i 's|^\tSetHandler application/x-httpd-php$|\t<If "-f %{REQUEST_FILENAME}">\n\t\tSetHandler application/x-httpd-php\n\t</If>|' /etc/apache2/conf-available/docker-php.conf; \
	grep -q 'If "-f' /etc/apache2/conf-available/docker-php.conf
COPY moodle.conf /etc/apache2/sites-available/000-default.conf
COPY maintenance.html /usr/local/share/railway/

# The visitor's address: Railway's edge connects from 100.64.0.0/10 and sets X-Real-IP
# to the client (overwriting what the client sent). X-Forwarded-For ends in an edge
# hop, so trusting it would log the proxy for everyone.
RUN printf '%s\n' 'RemoteIPHeader X-Real-IP' 'RemoteIPInternalProxy 100.64.0.0/10' > /etc/apache2/conf-available/remoteip.conf; \
	a2enmod remoteip status >/dev/null; a2enconf remoteip >/dev/null; \
	grep -q 'Require local' /etc/apache2/mods-enabled/status.conf; \
	grep -Eq '^[[:space:]]*ExtendedStatus On' /etc/apache2/mods-enabled/status.conf; \
	apache2ctl -M | grep -q status_module; \
	apache2ctl -t

COPY --chmod=0755 moodle moodle-backup moodle-restore /usr/local/bin/
RUN command -v flock && bash -n /usr/local/bin/moodle-restore && bash -n /usr/local/bin/moodle-backup
COPY udo-configure.php /var/www/moodle/admin/cli/udo-configure.php
COPY udo-english-a1.php /var/www/moodle/admin/cli/udo-english-a1.php
COPY udo-english-a1-audio.php /var/www/moodle/admin/cli/udo-english-a1-audio.php
COPY udo-english-a1-open-assessments.php /var/www/moodle/admin/cli/udo-english-a1-open-assessments.php
COPY udo-english-a1-assessments.php /var/www/moodle/admin/cli/udo-english-a1-assessments.php
COPY udo-english-a1-final-assessment.php /var/www/moodle/admin/cli/udo-english-a1-final-assessment.php
COPY udo-english-a2.php /var/www/moodle/admin/cli/udo-english-a2.php
COPY udo-english-b1.php /var/www/moodle/admin/cli/udo-english-b1.php
COPY udo-english-b2.php /var/www/moodle/admin/cli/udo-english-b2.php
COPY udo-english-c1.php /var/www/moodle/admin/cli/udo-english-c1.php
COPY udo-english-c2.php /var/www/moodle/admin/cli/udo-english-c2.php
COPY udo-english-certificates.php /var/www/moodle/admin/cli/udo-english-certificates.php
COPY udo-english-certification-quality.php /var/www/moodle/admin/cli/udo-english-certification-quality.php
COPY udo-english-additional-audio.php /var/www/moodle/admin/cli/udo-english-additional-audio.php
RUN php -l /var/www/moodle/admin/cli/udo-configure.php && php -l /var/www/moodle/admin/cli/udo-english-certificates.php && php -l /var/www/moodle/admin/cli/udo-english-a1.php && php -l /var/www/moodle/admin/cli/udo-english-a1-audio.php && php -l /var/www/moodle/admin/cli/udo-english-a1-open-assessments.php && php -l /var/www/moodle/admin/cli/udo-english-a1-assessments.php && php -l /var/www/moodle/admin/cli/udo-english-a1-final-assessment.php && php -l /var/www/moodle/admin/cli/udo-english-a2.php && php -l /var/www/moodle/admin/cli/udo-english-b1.php && php -l /var/www/moodle/admin/cli/udo-english-b2.php && php -l /var/www/moodle/admin/cli/udo-english-c1.php && php -l /var/www/moodle/admin/cli/udo-english-certification-quality.php && php -l /var/www/moodle/admin/cli/udo-english-c2.php && php -l /var/www/moodle/admin/cli/udo-english-additional-audio.php && php -l /var/www/moodle/public/local/udogradeguard/version.php && php -l /var/www/moodle/public/local/udogradeguard/db/events.php && php -l /var/www/moodle/public/local/udogradeguard/db/access.php && php -l /var/www/moodle/public/local/udogradeguard/classes/observer.php && php -l /var/www/moodle/public/local/udogradeguard/lang/en/local_udogradeguard.php && php -l /var/www/moodle/public/local/udogradeguard/lang/es/local_udogradeguard.php
COPY --chmod=0755 railway-entrypoint.sh /railway-entrypoint.sh
RUN bash -n /railway-entrypoint.sh
COPY audio-scripts/generate-a1-audio.sh /usr/local/share/udo-audio/generate-a1-audio.sh
COPY audio-scripts/generate-a2-audio.sh /usr/local/share/udo-audio/generate-a2-audio.sh
COPY audio-scripts/generate-b1-audio.sh /usr/local/share/udo-audio/generate-b1-audio.sh
COPY audio-scripts/generate-b2-audio.sh /usr/local/share/udo-audio/generate-b2-audio.sh
COPY audio-scripts/generate-c1-audio.sh /usr/local/share/udo-audio/generate-c1-audio.sh
COPY audio-scripts/generate-c2-audio.sh /usr/local/share/udo-audio/generate-c2-audio.sh
COPY audio-scripts/generate-expanded-audio.sh /usr/local/share/udo-audio/generate-expanded-audio.sh
RUN set -eux; chmod 0755 /usr/local/share/udo-audio/generate-a1-audio.sh /usr/local/share/udo-audio/generate-a2-audio.sh /usr/local/share/udo-audio/generate-b1-audio.sh /usr/local/share/udo-audio/generate-b2-audio.sh /usr/local/share/udo-audio/generate-c1-audio.sh /usr/local/share/udo-audio/generate-c2-audio.sh; /usr/local/share/udo-audio/generate-a1-audio.sh; /usr/local/share/udo-audio/generate-a2-audio.sh; /usr/local/share/udo-audio/generate-b1-audio.sh; /usr/local/share/udo-audio/generate-b2-audio.sh; /usr/local/share/udo-audio/generate-c1-audio.sh; /usr/local/share/udo-audio/generate-c2-audio.sh; bash /usr/local/share/udo-audio/generate-expanded-audio.sh; apt-get purge -y --auto-remove espeak-ng ffmpeg; rm -rf /var/lib/apt/lists/*; for f in /usr/local/share/udo-audio/udo_a1_u0*_dialogue.mp3; do test -s "$f"; done; test -s /usr/local/share/udo-audio/udo_a1_achievement_phone_call.mp3; for f in /usr/local/share/udo-audio/udo_a2_u*_dialogue.mp3; do test -s "$f"; done; test -s /usr/local/share/udo-audio/udo_a2_achievement_travel_booking.mp3; for f in /usr/local/share/udo-audio/udo_b1_u*_dialogue.mp3; do test -s "$f"; done; test -s /usr/local/share/udo-audio/udo_b1_achievement_volunteer.mp3; test -s /usr/local/share/udo-audio/udo_b1_achievement_bus.mp3; for f in /usr/local/share/udo-audio/udo_b2_u*_dialogue.mp3; do test -s "$f"; done; test -s /usr/local/share/udo-audio/udo_b2_achievement_map.mp3; test -s /usr/local/share/udo-audio/udo_b2_achievement_gardens.mp3; for f in /usr/local/share/udo-audio/udo_c1_u*_dialogue.mp3; do test -s "$f"; done; test -s /usr/local/share/udo-audio/udo_c1_achievement_garden.mp3; test -s /usr/local/share/udo-audio/udo_c1_achievement_tax.mp3; for f in /usr/local/share/udo-audio/udo_c2_u*_dialogue.mp3; do test -s "$f"; done; test -s /usr/local/share/udo-audio/udo_c2_achievement_train.mp3; test -s /usr/local/share/udo-audio/udo_c2_achievement_panel.mp3
WORKDIR /var/www/moodle
ENTRYPOINT ["/railway-entrypoint.sh"]
# The PHP image stops Apache with SIGWINCH; the entrypoint handles SIGTERM, which is
# also what Railway sends.
STOPSIGNAL SIGTERM
