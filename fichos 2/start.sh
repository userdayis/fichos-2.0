#!/bin/sh
set -e

if [ -z "$DB_DATABASE" ]; then
  export DB_DATABASE=/var/www/html/database/database.sqlite
fi

mkdir -p "$(dirname "$DB_DATABASE")"
if [ ! -f "$DB_DATABASE" ]; then
  touch "$DB_DATABASE"
fi

php artisan migrate --force
php artisan db:seed --force

exec php artisan serve --host=0.0.0.0 --port="${PORT:-8080}"
