#!/bin/sh
set -e

php artisan storage:link || true
php artisan migrate --force
php artisan optimize
php artisan filament:optimize

exec supervisord -c /etc/supervisord.conf
