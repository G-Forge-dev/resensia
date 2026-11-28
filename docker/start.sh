#!/usr/bin/env sh
set -e

export PORT="${PORT:-10000}"

sed "s/__PORT__/${PORT}/g" /etc/nginx/nginx-site.conf.template > /etc/nginx/http.d/default.conf

cd /var/www/html

# Migrations require a direct connection; the app uses the pooled DATABASE_URL.
migration_db_url_set=0
if [ -z "$DB_URL" ] && [ -n "$DATABASE_URL_UNPOOLED" ]; then
    export DB_URL="$DATABASE_URL_UNPOOLED"
    migration_db_url_set=1
fi

php artisan migrate --force
php artisan db:seed --force

if [ "$migration_db_url_set" = 1 ]; then
    unset DB_URL
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache

exec /usr/bin/supervisord -n -c /etc/supervisord.conf
