
# ==========================================
# STAGE 1: BUILD FRONTEND
# ==========================================
FROM node:22-bookworm-slim AS frontend

WORKDIR /app

COPY package.json package-lock.json ./
RUN npm ci

COPY resources ./resources
COPY vite.config.js postcss.config.js tailwind.config.js ./

RUN npm run build


# ==========================================
# STAGE 2: PHP + FRANKENPHP
# ==========================================
FROM dunglas/frankenphp:1-php8.4-bookworm AS base

WORKDIR /app

RUN apt-get update \
    && apt-get install -y --no-install-recommends libcap2-bin \
    && rm -rf /var/lib/apt/lists/* \
    && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && install-php-extensions \
        pdo_pgsql \
        gd \
        exif \
        intl \
        zip \
        bcmath \
        pcntl \
        opcache


# ==========================================
# STAGE 3: COMPOSER DEPENDENCIES
# ==========================================
FROM base AS dependencies

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY composer.json composer.lock ./

RUN composer install \
    --no-dev \
    --no-interaction \
    --no-progress \
    --no-scripts \
    --optimize-autoloader \
    --prefer-dist

COPY . .

RUN mkdir -p \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache \
    && composer dump-autoload \
        --no-dev \
        --classmap-authoritative


# ==========================================
# STAGE 4: PRODUCTION RUNTIME
# ==========================================
FROM base AS runtime

WORKDIR /app

COPY --from=dependencies --chown=www-data:www-data /app /app

COPY --from=frontend --chown=www-data:www-data \
    /app/public/build /app/public/build

COPY --chown=www-data:www-data \
    Caddyfile /etc/frankenphp/Caddyfile

RUN setcap CAP_NET_BIND_SERVICE=+eip /usr/local/bin/frankenphp \
    && mkdir -p /config/caddy /data/caddy \
    && chown -R www-data:www-data \
        /config/caddy \
        /data/caddy \
        /app/storage \
        /app/bootstrap/cache

ENV PORT=80 \
    APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr \
    LOG_LEVEL=error

USER www-data

EXPOSE 80

CMD ["frankenphp", "run", "--config", "/etc/frankenphp/Caddyfile"]
