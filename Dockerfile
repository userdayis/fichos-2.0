FROM php:8.4-cli-alpine

RUN apk add --no-cache libzip-dev libpq-dev libpng-dev libjpeg-turbo-dev freetype-dev unzip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install zip pdo_pgsql pgsql gd

# Limites de subida de archivos (importacion masiva de CSV)
RUN printf 'upload_max_filesize=25M\npost_max_size=30M\nmax_execution_time=300\nmemory_limit=256M\n' \
    > /usr/local/etc/php/conf.d/uploads.ini

WORKDIR /var/www/html

COPY . .

RUN chmod -R 775 storage bootstrap/cache

EXPOSE 8080
CMD ["sh", "./start.sh"]
