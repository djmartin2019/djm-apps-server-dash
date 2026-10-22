# Pinned to a release patched for CVE-2026-109618 / CVE-2026-109619 ("php2shell").
# Bump this tag when new PHP security releases ship.
FROM php:8.4.27-apache

COPY docker/php.ini /usr/local/etc/php/conf.d/zz-hardening.ini

COPY --chown=www-data:www-data . /var/www/html/

EXPOSE 80
