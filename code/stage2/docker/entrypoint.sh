#!/bin/sh
# Runs inside the app container: point .env at the Compose database, create the schema and seed data,
# then serve the API. Same steps as run.sh, minus the things the container already provides.
set -e
cd /app

: "${DB_HOST:=db}" "${DB_DATABASE:=todo_api_laravel}" "${DB_USERNAME:=todo_user}" "${DB_PASSWORD:=todo_pass}"

[ -f .env ] || cp .env.example .env
grep -q '^APP_KEY=.' .env || php artisan key:generate --force --no-interaction

# artisan serve reads .env (not the container environment), so the settings are written into it.
sed -E -i \
  -e 's/^#? *DB_CONNECTION=.*/DB_CONNECTION=mysql/' \
  -e "s/^#? *DB_HOST=.*/DB_HOST=$DB_HOST/" \
  -e 's/^#? *DB_PORT=.*/DB_PORT=3306/' \
  -e "s/^#? *DB_DATABASE=.*/DB_DATABASE=$DB_DATABASE/" \
  -e "s/^#? *DB_USERNAME=.*/DB_USERNAME=$DB_USERNAME/" \
  -e "s/^#? *DB_PASSWORD=.*/DB_PASSWORD=$DB_PASSWORD/" \
  -e 's/^SESSION_DRIVER=.*/SESSION_DRIVER=file/' \
  -e 's/^CACHE_STORE=.*/CACHE_STORE=file/' \
  -e 's/^QUEUE_CONNECTION=.*/QUEUE_CONNECTION=sync/' \
  .env

php artisan config:clear > /dev/null
php artisan migrate:fresh --seed --force
exec php artisan serve --host=0.0.0.0 --port=8000
