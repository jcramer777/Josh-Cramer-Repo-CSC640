#!/bin/bash
# Stage 2: set up and start the Laravel To-Do API (Laravel + Sanctum) on http://localhost:8000
# Usage:  bash run.sh         set up (first time) and start the API in the background
#         bash run.sh stop    stop the API
#
# Adapted from the ASE 230 course script
#   module2/code/1_Laravel/5. Bearer Token APIs/run1-5.sh   (https://github.com/nkuase/ase230)
# Kept from run1-5.sh: the MySQL check, creating the database and user through root
#   (sudo mysql on Linux/WSL2), editing .env with sed, running migrations and seeders.
# Changed:
#  1. The Laravel project is already in this repository, so nothing is created or copied in;
#     `composer install` restores vendor/ and .env is created from .env.example.
#  2. A dedicated database (todo_api_laravel), so `migrate:fresh --seed` is safe and always gives
#     the seed data the acceptance tests need (categories 1-3, tasks 1-2, user seed@example.com).
#  3. Prerequisites are checked by name first, with the install command for what is missing.
#  4. The server is started in the background, and the script does not say "ready" until /api answers.
set -euo pipefail

HERE="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$HERE"

DB_DATABASE="${DB_DATABASE:-todo_api_laravel}"
DB_USERNAME="${DB_USERNAME:-todo_user}"
DB_PASSWORD="${DB_PASSWORD:-todo_pass}"      # local development credentials only
PORT=8000

stop_server() {
  pkill -f "php -S 127.0.0.1:$PORT" 2>/dev/null || true
  pkill -f "artisan serve --host=127.0.0.1 --port=$PORT" 2>/dev/null || true
}

if [ "${1:-}" = "stop" ]; then
  stop_server
  echo "Stage 2 API stopped."
  exit 0
fi

# --- prerequisites ----------------------------------------------------------
missing=()
for tool in php composer mysql; do
  command -v "$tool" >/dev/null || missing+=("$tool")
done
if command -v php >/dev/null; then
  for ext in ctype curl dom fileinfo mbstring openssl pdo_mysql tokenizer xml; do
    php -m | grep -qix "$ext" || missing+=("PHP extension: $ext")
  done
fi
if [ ${#missing[@]} -gt 0 ]; then
  echo "Missing prerequisites:" >&2
  printf '  - %s\n' "${missing[@]}" >&2
  echo "Ubuntu/WSL2:  sudo apt install php-cli php-mbstring php-xml php-curl php-mysql composer mysql-server" >&2
  exit 1
fi

# --- MySQL ------------------------------------------------------------------
sudo service mysql start >/dev/null 2>&1 || sudo systemctl start mysql >/dev/null 2>&1 || true
if ! mysqladmin -h 127.0.0.1 ping >/dev/null 2>&1; then
  echo "MySQL is not running on 127.0.0.1:3306" >&2
  exit 1
fi

sudo mysql <<SQL
CREATE DATABASE IF NOT EXISTS \`$DB_DATABASE\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS '$DB_USERNAME'@'localhost' IDENTIFIED BY '$DB_PASSWORD';
GRANT ALL PRIVILEGES ON \`$DB_DATABASE\`.* TO '$DB_USERNAME'@'localhost';
FLUSH PRIVILEGES;
SQL

# --- Laravel ----------------------------------------------------------------
[ -d vendor ] || composer install --no-interaction --prefer-dist
[ -f .env ] || cp .env.example .env
grep -q '^APP_KEY=.' .env || php artisan key:generate --force --no-interaction

sed -E \
  -e 's/^#? *DB_CONNECTION=.*/DB_CONNECTION=mysql/' \
  -e 's/^#? *DB_HOST=.*/DB_HOST=127.0.0.1/' \
  -e 's/^#? *DB_PORT=.*/DB_PORT=3306/' \
  -e "s/^#? *DB_DATABASE=.*/DB_DATABASE=$DB_DATABASE/" \
  -e "s/^#? *DB_USERNAME=.*/DB_USERNAME=$DB_USERNAME/" \
  -e "s/^#? *DB_PASSWORD=.*/DB_PASSWORD=$DB_PASSWORD/" \
  -e 's/^SESSION_DRIVER=.*/SESSION_DRIVER=file/' \
  -e 's/^CACHE_STORE=.*/CACHE_STORE=file/' \
  -e 's/^QUEUE_CONNECTION=.*/QUEUE_CONNECTION=sync/' \
  .env > .env.tmp
mv .env.tmp .env

php artisan config:clear >/dev/null
php artisan migrate:fresh --seed --force
php artisan route:list --path=api

# --- start the API and wait until it answers --------------------------------
stop_server
nohup php artisan serve --host=127.0.0.1 --port="$PORT" > storage/logs/serve.log 2>&1 &

for _ in $(seq 1 20); do
  if curl -sf "http://localhost:$PORT/api" >/dev/null; then
    echo
    echo "Stage 2 API is up: http://localhost:$PORT/api"
    echo "Run the tests:     STAGE=stage2 BASE_URL=http://localhost:$PORT bash $HERE/../tests/run_tests.sh"
    echo "Stop the API:      bash $HERE/run.sh stop"
    exit 0
  fi
  sleep 1
done

echo "SETUP FAILED: http://localhost:$PORT/api does not answer." >&2
echo "Last lines of the server log:" >&2
tail -n 20 storage/logs/serve.log >&2
exit 1
