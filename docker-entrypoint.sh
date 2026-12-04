#!/bin/bash
set -e

# Debug: Show what environment variables we have
echo "=== Environment Variables ==="
echo "DB_CONNECTION: ${DB_CONNECTION}"
echo "DB_HOST: ${DB_HOST}"
echo "DB_DATABASE: ${DB_DATABASE}"
echo "QUEUE_CONNECTION: ${QUEUE_CONNECTION}"
echo "============================="

# Always create/update .env file from environment variables
echo "Creating/updating .env file from environment variables..."
cat > /var/www/html/.env << ENVEOF
APP_NAME=${APP_NAME:-Laravel}
APP_ENV=${APP_ENV:-production}
APP_KEY=${APP_KEY}
APP_DEBUG=${APP_DEBUG:-false}
APP_URL=${APP_URL:-https://tahiconnect.onrender.com}

DB_CONNECTION=${DB_CONNECTION:-pgsql}
DB_HOST=${DB_HOST}
DB_PORT=${DB_PORT}
DB_DATABASE=${DB_DATABASE}
DB_USERNAME=${DB_USERNAME}
DB_PASSWORD=${DB_PASSWORD}

CACHE_STORE=${CACHE_STORE:-database}
SESSION_DRIVER=${SESSION_DRIVER:-database}
QUEUE_CONNECTION=${QUEUE_CONNECTION:-database}

LOG_CHANNEL=${LOG_CHANNEL:-stack}
LOG_LEVEL=${LOG_LEVEL:-info}

DECART_API_KEY=${DECART_API_KEY}
DECART_MODEL=${DECART_MODEL:-lucy-vton-latest}

FILESYSTEM_DISK=${FILESYSTEM_DISK:-public}
ASSET_URL=${ASSET_URL}
ENVEOF
chown www-data:www-data /var/www/html/.env
chmod 644 /var/www/html/.env

echo "=== Generated .env file ==="
cat /var/www/html/.env | grep "DB_"
echo "============================="

# Create storage directories with correct permissions
mkdir -p /var/www/html/storage/logs
mkdir -p /var/www/html/storage/framework/sessions
mkdir -p /var/www/html/storage/framework/cache
chown -R www-data:www-data /var/www/html/storage
chmod -R 777 /var/www/html/storage

# Ensure laravel.log exists and is writable
touch /var/www/html/storage/logs/laravel.log
chown www-data:www-data /var/www/html/storage/logs/laravel.log
chmod 666 /var/www/html/storage/logs/laravel.log

echo "Running database migrations..."
php artisan migrate --force

echo "Seeding database with demo data..."
php artisan db:seed --force

echo "Clearing all caches..."
rm -f /var/www/html/bootstrap/cache/*.php || true
php artisan cache:clear
php artisan view:clear

echo "Starting Apache..."

# Start queue worker in background
echo "Starting queue worker..."
php artisan queue:work --daemon --tries=3 --timeout=90 &

# Monitor logs in background
tail -f /var/www/html/storage/logs/laravel.log 2>/dev/null &
tail -f /var/www/html/storage/logs/php-errors.log 2>/dev/null &

exec apache2-foreground
