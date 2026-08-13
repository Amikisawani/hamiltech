#!/bin/bash
set -e
chmod -R 775 storage bootstrap/cache
php artisan storage:link --force || true
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
php -S 0.0.0.0:${PORT:-9000} -t public
