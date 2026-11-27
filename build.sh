#!/usr/bin/env bash
# Non-Docker build/deploy script (e.g. a plain PHP host). Docker users do not need this: see Dockerfile.
set -o errexit

composer install --no-dev --optimize-autoloader
npm ci || npm install
npm run build

mkdir -p database storage/app/public storage/framework/sessions storage/framework/views storage/framework/cache storage/logs bootstrap/cache
chmod -R 775 storage bootstrap/cache

# SQLite only: make sure the file exists
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then touch database/database.sqlite; fi

php artisan storage:link --force || true

# Additive, non-destructive. (The old script ran migrate:fresh, which erased all data on every deploy.)
php artisan migrate --force
php artisan db:seed --force

php artisan config:cache
php artisan route:cache
php artisan view:cache
