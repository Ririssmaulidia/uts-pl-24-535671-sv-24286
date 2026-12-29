# syntax=docker/dockerfile:1

# Versi dikunci sampai digest: build hari ini dan bulan depan memakai image yang sama.
FROM php:8.4-cli-alpine@sha256:b58f9a66fe9734250fc42818edc77d679a071a83cefdcda87b21b668a91094b1

# hadolint ignore=DL3018,SC2086
RUN apk upgrade --no-cache \
    && apk add --no-cache git unzip \
    && apk add --no-cache --virtual .build-deps $PHPIZE_DEPS \
    && docker-php-ext-install pdo_mysql \
    && apk del .build-deps

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# User tanpa hak istimewa (UID tetap supaya konsisten antar build).
RUN addgroup -S -g 10001 app && adduser -S -u 10001 -G app app

WORKDIR /var/www/html

COPY composer.json composer.lock ./
RUN composer install \
        --no-dev \
        --no-scripts \
        --no-autoloader \
        --prefer-dist \
        --no-interaction

# Kepemilikan diatur saat menyalin, bukan dengan menghapus USER.
COPY --chown=app:app . .

RUN composer dump-autoload --optimize --no-dev \
    && mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chown -R app:app storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

USER app

EXPOSE 8000

# TIDAK ada nilai rahasia di sini. Semua disuntikkan lewat environment saat container jalan.
CMD ["sh", "-c", "php artisan migrate --force && php artisan db:seed --force && exec php artisan serve --host=0.0.0.0 --port=8000 --no-reload"]