#!/bin/sh
set -e

cd /var/www/html

PORT="${PORT:-8080}"

# Render (and most PaaS providers) route traffic to $PORT.
sed -ri "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/:80>/:${PORT}>/" /etc/apache2/sites-available/000-default.conf

mkdir -p \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache \
    public/images/menus/uploads \
    public/images/reviews \
    public/images/payments

php artisan package:discover --ansi || true
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan migrate --force

if [ "${RUN_SEEDER:-false}" = "true" ]; then
    php artisan db:seed --force
fi

chown -R www-data:www-data storage bootstrap/cache public/images

exec apache2-foreground
