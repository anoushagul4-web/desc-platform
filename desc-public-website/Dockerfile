FROM wordpress:6.6-php8.2-apache

RUN sed -i 's/Listen 80/Listen 8080/g' /etc/apache2/ports.conf \
    && sed -i 's/:80/:8080/g' /etc/apache2/sites-available/000-default.conf \
    && mkdir -p /var/www/html/wp-content/uploads \
    && chown -R www-data:www-data /var/www/html /var/log/apache2 /var/run/apache2

COPY php/uploads.ini /usr/local/etc/php/conf.d/99-uploads.ini
COPY --chown=www-data:www-data config/health.php /var/www/html/health.php

USER www-data
EXPOSE 8080
VOLUME ["/var/www/html/wp-content/uploads"]

HEALTHCHECK --interval=30s --timeout=5s --start-period=20s \
  CMD curl -fsS http://localhost:8080/health.php || exit 1
