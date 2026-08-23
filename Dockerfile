FROM php:8.4-cli-alpine

RUN apk add --no-cache libzip-dev libpq-dev libpng-dev libjpeg-turbo-dev freetype-dev unzip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install zip pdo_pgsql pgsql gd

WORKDIR /var/www/html

COPY . .

RUN chmod -R 775 storage bootstrap/cache

EXPOSE 8080
CMD ["sh", "./start.sh"]
