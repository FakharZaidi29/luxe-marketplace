#!/bin/bash
set -e

# Render (and most PaaS) inject $PORT — Apache must listen on it.
PORT="${PORT:-80}"
sed -i "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/:80/:${PORT}/" /etc/apache2/sites-available/000-default.conf

cd /var/www/html

# APP_KEY is expected to come from the platform's environment variables
# (Laravel reads it via getenv()/$_ENV even with no .env file present).

# Make sure sqlite file + storage dirs exist (filesystem may be fresh on each deploy)
mkdir -p database storage/framework/{cache,sessions,views} storage/logs bootstrap/cache
touch database/database.sqlite
chown -R www-data:www-data storage bootstrap/cache database
chmod -R 775 storage bootstrap/cache database

php artisan config:clear
php artisan migrate --force || true

# Safety net: seeding must NEVER be able to block the app from starting.
# If it hangs for any reason (slow/unreachable external call, bad query,
# a future regression, etc.) the platform's port-scan timeout would kill
# the whole deploy and take the site down. `timeout` guarantees we move
# on to starting Apache after at most 90s no matter what happens inside.
timeout 90 php artisan db:seed --force || true

php artisan config:cache
php artisan route:cache
php artisan view:cache

exec "$@"
