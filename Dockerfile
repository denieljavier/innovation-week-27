FROM dunglas/frankenphp:1-php8.4-bookworm AS base

WORKDIR /app

RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

FROM base AS dependencies

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --no-progress --optimize-autoloader

FROM base AS runtime

ENV APP_ENV=production \
    APP_DEBUG=0

COPY docker/php.ini /usr/local/etc/php/conf.d/zz-innovation-week.ini
COPY Caddyfile /etc/caddy/Caddyfile
COPY --from=dependencies /app/vendor /app/vendor
COPY app/ /app/app/
COPY config/ /app/config/
COPY public/ /app/public/

EXPOSE 80

CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile"]
