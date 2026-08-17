#!/bin/sh
set -e

mkdir -p storage/app/public storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache

chown -R deploy:www-data storage bootstrap/cache
chmod -R ug+rw storage bootstrap/cache

php artisan storage:link --force >/dev/null 2>&1 || true

exec gosu deploy "$@"
