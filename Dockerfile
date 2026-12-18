FROM php:8.2-cli-alpine AS builder
WORKDIR /app

RUN apk add --no-cache \
    $PHPIZE_DEPS \
    unzip \
    freetype-dev \
    libjpeg-turbo-dev \
    libpng-dev \
    gmp-dev \
    icu-dev \
    postgresql-dev \
    libsodium-dev \
    libzip-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) bcmath gd gmp intl opcache pdo_mysql pdo_pgsql sodium zip

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
ENV COMPOSER_ALLOW_SUPERUSER=1

COPY . .

RUN mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && composer install --no-dev --optimize-autoloader --no-interaction --ignore-platform-req=php \
    && rm -rf /root/.composer

FROM php:8.2-cli-alpine
WORKDIR /app

RUN apk add --no-cache \
    freetype \
    libjpeg-turbo \
    libpng \
    gmp \
    icu-libs \
    libpq \
    libsodium \
    libzip

COPY --from=builder /usr/local/lib/php/extensions/ /usr/local/lib/php/extensions/
COPY --from=builder /usr/local/etc/php/conf.d/ /usr/local/etc/php/conf.d/
COPY --from=builder /app /app

RUN chmod -R 775 /app/storage /app/bootstrap/cache

ENV PORT=3000 PHP_CLI_SERVER_WORKERS=4 LOG_CHANNEL=stderr
EXPOSE 3000
CMD ["sh", "-c", "exec php artisan serve --host=0.0.0.0 --port=$PORT"]
