#!/usr/bin/env bash
echo "Running composer"
composer install --no-dev --working-dir=/var/www/html

echo "Caching config..."
php artisan config:cache || true

echo "Caching routes..."
php artisan route:cache || true

# Skipping migrations because Neon schema is managed via pg_dump/pg_restore
# echo "Running migrations..."
# php artisan migrate --force
