FROM dunglas/frankenphp:1-php8.3

RUN install-php-extensions \
    pdo_pgsql \
    pdo_mysql \
    intl \
    opcache \
    zip \
    apcu \
    gd \
    mbstring \
    @composer

WORKDIR /app

COPY composer.json composer.lock symfony.lock ./

RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-progress --no-interaction

COPY . .

# ✅ Remplacer --classmap-authoritative par --optimize
RUN composer dump-autoload --no-dev --optimize

# ✅ S'assurer que le cache est inscriptible
RUN mkdir -p var/cache var/log && chown -R root:root var && chmod -R 775 var

# ✅ Forcer prod et afficher l'erreur complète si échec
RUN APP_ENV=prod APP_DEBUG=0 php bin/console cache:clear --env=prod --no-debug --no-warmup 2>&1 || (echo "=== CACHE CLEAR FAILED ===" && php bin/console cache:clear --env=prod --no-debug --no-warmup -vvv 2>&1; exit 1)

RUN APP_ENV=prod APP_DEBUG=0 php bin/console cache:warmup --env=prod --no-debug

EXPOSE 80