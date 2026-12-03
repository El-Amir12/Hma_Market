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

# ✅ Créer explicitement le répertoire de proxy Doctrine et corriger les permissions
RUN mkdir -p var/cache/prod/doctrine/orm/Proxies var/log \
    && chown -R root:root var \
    && chmod -R 775 var

# ✅ Warmup avec sortie d'erreur complète en cas d'échec
RUN APP_ENV=prod APP_DEBUG=0 php bin/console cache:warmup --env=prod --no-debug 2>&1 || (echo "=== WARMUP FAILED ===" && php bin/console cache:warmup --env=prod --no-debug -vvv 2>&1; exit 1)

EXPOSE 80