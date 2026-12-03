FROM dunglas/frankenphp:1-php8.3

RUN install-php-extensions \
    pdo_pgsql pdo_mysql intl opcache zip apcu gd mbstring @composer

WORKDIR /app

COPY composer.json composer.lock symfony.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-progress --no-interaction

COPY . .

RUN composer dump-autoload --no-dev --optimize

# Créer les répertoires et donner la propriété à www-data
RUN mkdir -p var/cache var/log \
    && chown -R www-data:www-data var

# ✅ Exécuter le warmup en tant que www-data (le même utilisateur que FrankenPHP à l'exécution)
RUN su -s /bin/sh www-data -c "APP_ENV=prod APP_DEBUG=0 php bin/console cache:warmup --env=prod --no-debug"

EXPOSE 80