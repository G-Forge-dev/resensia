#!/usr/bin/env sh
set -e

export PORT="${PORT:-10000}"

sed "s/__PORT__/${PORT}/g" /etc/nginx/nginx-site.conf.template > /etc/nginx/http.d/default.conf

cd /var/www/html

composer install --no-dev --optimize-autoloader --no-interaction
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan migrate --force
php artisan db:seed --force

exec /usr/bin/supervisord -n -c /etc/supervisord.conf
