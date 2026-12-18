FROM php:8.2-cli AS app
WORKDIR /app

RUN apt-get update && apt-get install -y --no-install-recommends \
    git unzip libzip-dev libpq-dev libicu-dev libsodium-dev \
    libgmp-dev libpng-dev libjpeg-dev libfreetype6-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) bcmath gd gmp intl opcache pdo_mysql pdo_pgsql sodium zip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
ENV COMPOSER_ALLOW_SUPERUSER=1

COPY . .

RUN mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache \
    && composer install --no-dev --optimize-autoloader --no-interaction --ignore-platform-req=php

ENV PORT=3000 PHP_CLI_SERVER_WORKERS=4 LOG_CHANNEL=stderr
EXPOSE 3000
CMD ["sh", "-c", "exec php artisan serve --host=0.0.0.0 --port=$PORT"]
