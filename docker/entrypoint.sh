#!/bin/sh
# === docker/entrypoint.sh ===

# Fix Permissions
mkdir -p /var/www/storage /var/www/bootstrap/cache
chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache
chmod -R 775 /var/www/storage /var/www/bootstrap/cache

# SINKRONISASI FILE KE VOLUME (PENTING AGAR NGINX BISA BACA)
echo "Syncing public assets to volume..."
mkdir -p /var/www/public/build
if [ -d "/var/www/public/build_tmp" ]; then
    cp -ra /var/www/public/build_tmp/. /var/www/public/build/
fi
if [ -d "/var/www/public_tmp" ]; then
    cp -ra /var/www/public_tmp/. /var/www/public/
fi
chown -R www-data:www-data /var/www/public

# Tunggu DB
echo "Waiting for database ($DB_HOST)..."
until nc -z -v -w30 $DB_HOST ${DB_PORT:-3306}; do
  echo "Database is not available yet, retrying in 2 seconds..."
  sleep 2
done

# Artisan commands
echo "Running Artisan commands..."
php artisan optimize:clear
php artisan package:discover --ansi
php artisan migrate --force
php artisan storage:link --force || true

if [ "$APP_ENV" = "production" ]; then
    echo "Caching configuration for production..."
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
fi

echo "Starting PHP-FPM..."
exec php-fpm

