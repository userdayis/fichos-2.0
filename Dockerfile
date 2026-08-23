FROM php:8.3-cli-alpine

RUN apk add --no-cache oniguruma-dev libzip-dev libpq-dev unzip \
    && docker-php-ext-install pdo_sqlite pdo_pgsql pgsql mbstring zip

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction --no-progress

COPY . .
RUN composer dump-autoload --optimize \
    && chmod -R 775 storage bootstrap/cache

EXPOSE 8080
CMD ["sh", "./start.sh"]
