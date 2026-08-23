#!/bin/sh
set -e

if [ "$DB_CONNECTION" = "sqlite" ] || [ -z "$DB_CONNECTION" ]; then
  if [ -z "$DB_DATABASE" ]; then
    export DB_DATABASE=/var/www/html/database/database.sqlite
  fi
  mkdir -p "$(dirname "$DB_DATABASE")"
  if [ ! -f "$DB_DATABASE" ]; then
    touch "$DB_DATABASE"
  fi
fi

php artisan migrate --force
php artisan db:seed --force

# Auto-ping cada 10 min para que Render no duerma el servicio (plan free)
(
  while true; do
    sleep 600
    wget -q -O /dev/null "http://127.0.0.1:${PORT:-8080}/ping" || true
  done
) &

php artisan serve --host=0.0.0.0 --port="${PORT:-8080}"
