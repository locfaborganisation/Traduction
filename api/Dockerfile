FROM dunglas/frankenphp:1-php8.4

RUN install-php-extensions pdo_mysql intl opcache zip \
    && apt-get update \
    && apt-get install -y --no-install-recommends curl unzip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

ENV COMPOSER_ALLOW_SUPERUSER=1 \
    APP_ENV=dev \
    SERVER_NAME=:80

WORKDIR /app

COPY docker/php.ini /usr/local/etc/php/conf.d/zz-darija.ini
COPY docker/Caddyfile /etc/caddy/Caddyfile

COPY composer.json composer.lock symfony.lock ./
RUN composer install --no-interaction --no-scripts --no-progress --prefer-dist

COPY . .
RUN composer dump-autoload --no-interaction \
    && mkdir -p var/audio \
    && chmod +x docker/entrypoint.sh

ENTRYPOINT ["/app/docker/entrypoint.sh"]
CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile"]

HEALTHCHECK --interval=10s --timeout=3s --start-period=60s --retries=6 \
    CMD curl -fsS http://localhost/api/health || exit 1
