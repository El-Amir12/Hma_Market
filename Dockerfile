FROM dunglas/frankenphp:1-php8.4-bookworm AS base

RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && install-php-extensions \
        intl \
        zip \
        gd \
        pdo_mysql \
        opcache \
        apcu

WORKDIR /app

FROM base AS dependencies

# Variables d'env nécessaires au build :
# - DATABASE_URL factice : évite que %env(resolve:DATABASE_URL)% échoue
# - APP_SECRET factice : évite l'erreur "Environment variable not found"
# - APP_URL factice : évite l'erreur "Environment variable not found: APP_URL"
# Le serveur MySQL n'existe pas pendant le build, mais server_version
# est figé dans doctrine.yaml donc aucune connexion TCP n'est tentée.
ENV APP_ENV=prod \
    APP_DEBUG=0 \
    APP_SECRET=build-time-placeholder \
    APP_URL=https://hma-market.vercel.app/ \
    DATABASE_URL="mysql://user:pass@127.0.0.1:3306/db?serverVersion=8.0&charset=utf8mb4"

# ✅ Augmenter la mémoire PHP pour le build (cache:clear + cache:warmup)
RUN echo 'memory_limit = 512M' > "$PHP_INI_DIR/conf.d/99-memory.ini"

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock symfony.lock ./
RUN composer install \
    --no-dev \
    --no-interaction \
    --no-progress \
    --no-scripts \
    --optimize-autoloader \
    --prefer-dist

COPY . .
RUN composer dump-autoload --no-dev --classmap-authoritative \
    && php bin/console cache:clear --no-debug \
    && php bin/console cache:warmup --no-debug

FROM base AS runtime

# ✅ Augmenter aussi la mémoire au runtime (FrankenPHP peut en avoir besoin
#    pour les grosses requêtes Twig / génération PDF / etc.)
RUN echo 'memory_limit = 256M' > "$PHP_INI_DIR/conf.d/99-memory.ini"

COPY --from=dependencies --chown=www-data:www-data /app /app
COPY --chown=www-data:www-data Caddyfile /etc/frankenphp/Caddyfile

RUN setcap CAP_NET_BIND_SERVICE=+eip /usr/local/bin/frankenphp \
    && chown -R www-data:www-data /config/caddy /data/caddy /app/var

ENV PORT=80 \
    APP_ENV=prod \
    APP_DEBUG=0

USER www-data

CMD ["frankenphp", "run", "--config", "/etc/frankenphp/Caddyfile"]