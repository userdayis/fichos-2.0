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

# Auto-ping cada 10 min para que Render no duerma el servicio (plan free).
# Debe ir a la URL PUBLICA para pasar por el proxy de Render y contar como actividad.
PING_URL="${APP_URL:-https://fichos-2-0.onrender.com}"
(
  while true; do
    sleep 600
    RESULT=$(php -r 'exit((int) (@file_get_contents($argv[1]) === false));' "$PING_URL/ping")
    if [ "$RESULT" = "0" ]; then
      echo "$(date '+%H:%M:%S') ping ok -> $PING_URL"
    else
      echo "$(date '+%H:%M:%S') ping FALLO -> $PING_URL"
    fi
  done
) &

php artisan serve --host=0.0.0.0 --port="${PORT:-8080}"
