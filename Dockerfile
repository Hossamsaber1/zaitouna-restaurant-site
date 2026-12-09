# syntax=docker/dockerfile:1
# Zaitouna - demo restaurant website. WordPress + SQLite, no MySQL needed.
# One image holds the CMS, the theme and the security hardening.

FROM wordpress:php8.3-apache

# --- CMS plugins -------------------------------------------------------------
# SQLite Database Integration: runs WordPress without a database server.
# Contact Form 7: reservation/contact forms.
# Plugin versions are pinned so the image is reproducible; bump them deliberately.
RUN set -eux; \
    apt-get update; \
    apt-get -y upgrade; \
    apt-get install -y --no-install-recommends curl unzip; \
    rm -rf /var/lib/apt/lists/*; \
    a2enmod headers expires rewrite; \
    curl -fsSL "https://downloads.wordpress.org/plugin/sqlite-database-integration.3.2.0.zip" -o /tmp/sqlite.zip; \
    unzip -q /tmp/sqlite.zip -d /usr/src/wordpress/wp-content/plugins/; \
    cp /usr/src/wordpress/wp-content/plugins/sqlite-database-integration/db.copy /usr/src/wordpress/wp-content/db.php; \
    curl -fsSL "https://downloads.wordpress.org/plugin/contact-form-7.6.2.6.zip" -o /tmp/cf7.zip; \
    unzip -q /tmp/cf7.zip -d /usr/src/wordpress/wp-content/plugins/; \
    rm -f /tmp/sqlite.zip /tmp/cf7.zip; \
    chown -R www-data:www-data /usr/src/wordpress/wp-content

# --- Server hardening --------------------------------------------------------
COPY docker/apache-hardening.conf /etc/apache2/conf-available/zz-hardening.conf
RUN a2enconf zz-hardening

# --- Site code ---------------------------------------------------------------
COPY wp-content/themes/zaitouna /usr/src/wordpress/wp-content/themes/zaitouna
COPY wp-content/mu-plugins/     /usr/src/wordpress/wp-content/mu-plugins/

HEALTHCHECK --interval=30s --timeout=5s --start-period=45s --retries=3 \
  CMD curl -fsS http://localhost/ > /dev/null || exit 1
