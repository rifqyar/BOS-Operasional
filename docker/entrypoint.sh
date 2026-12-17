#!/bin/sh
set -e

mkdir -p /run/nginx \
    /var/www/html/storage/app/public \
    /var/www/html/storage/framework/cache \
    /var/www/html/storage/framework/sessions \
    /var/www/html/storage/framework/views \
    /var/www/html/storage/logs \
    /var/www/html/bootstrap/cache

chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

if [ ! -L /var/www/html/public/storage ]; then
    php artisan storage:link || true
fi

rm -f /run/nginx/nginx.pid /tmp/nginx.pid
php-fpm -D
exec nginx -g 'pid /run/nginx/nginx.pid; daemon off;'
