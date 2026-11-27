#!/bin/bash
# Runs on every container start (every deploy and restart). Everything here is idempotent and non-destructive.
set -e
cd /var/www/html

# Render sends traffic to $PORT (default 10000). Apache listens there.
PORT="${PORT:-10000}"
sed -ri "s/^Listen [0-9]+\$/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Laravel needs a 32-byte key. Render's generated value is a plain random string, so derive a valid key from it.
if [ -z "${APP_KEY:-}" ]; then
    echo "WARNING: APP_KEY is not set. Generating a temporary one: sessions will reset on every restart." >&2
    export APP_KEY="$(php artisan key:generate --show)"
elif [[ "$APP_KEY" != base64:* ]] && [ "${#APP_KEY}" -ne 32 ]; then
    export APP_KEY="base64:$(php -r 'echo base64_encode(hash("sha256", getenv("APP_KEY"), true));')"
fi

# SQLite fallback for single-server setups
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    mkdir -p database
    touch database/database.sqlite
    chown www-data:www-data database database/database.sqlite
fi

mkdir -p storage/app/public/products storage/app/public/categories storage/framework/sessions storage/framework/views storage/framework/cache storage/logs
chown -R www-data:www-data storage bootstrap/cache

# public/storage -> storage/app/public (admin uploads)
php artisan storage:link --force || true

# Safe, additive schema changes. NEVER migrate:fresh here: that would wipe quotes, products and admins.
php artisan migrate --force

# Creates the admin from ADMIN_EMAIL / ADMIN_PASSWORD if missing and a demo catalogue on an EMPTY database only.
php artisan db:seed --force

php artisan config:cache
php artisan route:cache
php artisan view:cache

chown -R www-data:www-data storage bootstrap/cache
exec docker-php-entrypoint "$@"
