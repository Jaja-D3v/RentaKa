#!/bin/bash
# Custom Railpack start script: same as the Laravel default, plus SQLite
# persistence checks and a create-if-missing Super Admin bootstrap.
set -e

DB_FILE="${DB_DATABASE:-/app/database/database.sqlite}"
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ] && [ "${DB_FILE#/}" != "$DB_FILE" ]; then
  mkdir -p "$(dirname "$DB_FILE")"
  [ -f "$DB_FILE" ] || touch "$DB_FILE"
fi

if [ "$RAILPACK_SKIP_MIGRATIONS" != "true" ]; then
  echo "Running migrations ..."
  php artisan migrate --force
fi

# Creates the account only if the email is missing; never resets passwords.
php artisan rentspace:ensure-super-admin || echo "Super Admin bootstrap failed (continuing)"

php artisan storage:link || true
php artisan optimize:clear
php artisan optimize

echo "Starting Laravel server ..."
docker-php-entrypoint --config /Caddyfile --adapter caddyfile 2>&1
