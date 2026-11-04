#!/usr/bin/env bash
# exit on error
set -o errexit

echo "--- Installing Composer Dependencies ---"
composer install --no-dev --optimize-autoloader --no-interaction

echo "--- Caching Laravel Configurations ---"
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "--- Setting Storage Permissions ---"
chmod -R 777 storage bootstrap/cache