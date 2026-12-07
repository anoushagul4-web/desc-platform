FROM php:8.2-apache

RUN docker-php-ext-install pdo pdo_mysql \
    && sed -i 's/Listen 80/Listen 8080/g' /etc/apache2/ports.conf \
    && sed -i 's/:80/:8080/g' /etc/apache2/sites-available/000-default.conf \
    && sed -i 's|DocumentRoot /var/www/html|DocumentRoot /var/www/app/public|g' /etc/apache2/sites-available/000-default.conf \
    && printf '<Directory /var/www/app/public>\n  AllowOverride None\n  Require all granted\n</Directory>\n' >> /etc/apache2/sites-available/000-default.conf \
    && mkdir -p /var/www/app /var/www/moodledata \
    && chown -R www-data:www-data /var/www/app /var/www/moodledata /var/log/apache2 /var/run/apache2

WORKDIR /var/www/app
COPY --chown=www-data:www-data config/ ./config/
COPY --chown=www-data:www-data public/ ./public/

USER www-data
EXPOSE 8080
VOLUME ["/var/www/moodledata"]

HEALTHCHECK --interval=30s --timeout=3s --start-period=10s \
  CMD curl -fsS http://localhost:8080/health.php || exit 1
