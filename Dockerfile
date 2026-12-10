# syntax=docker/dockerfile:1
FROM serversideup/php:8.3-fpm-nginx AS base
USER root
RUN install-php-extensions gd exif intl bcmath
USER www-data

FROM base AS vendor
WORKDIR /var/www/html
COPY --chown=www-data:www-data . .
RUN mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
RUN composer install --no-dev --prefer-dist --no-interaction --optimize-autoloader && composer check-platform-reqs --no-dev

FROM node:22-bookworm-slim AS assets
WORKDIR /app
COPY --from=vendor /var/www/html ./
RUN npm ci --no-audit --no-fund && npm run build

FROM base
COPY --from=vendor --chown=www-data:www-data /var/www/html /var/www/html
COPY --from=assets --chown=www-data:www-data /app/public /var/www/html/public
# Folder yang menjadi volume harus ada dan dimiliki www-data sebelum volume dibuat.
RUN mkdir -p /var/www/html/storage/app/public \
    /var/www/html/storage/framework/cache/data \
    /var/www/html/storage/framework/sessions \
    /var/www/html/storage/framework/views \
    /var/www/html/storage/logs \
    /var/www/html/bootstrap/cache
