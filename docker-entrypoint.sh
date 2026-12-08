#!/bin/bash
set -e

echo "=== TahiConnect Docker Entrypoint ==="

# Create writable directory for SQLite database
echo "Setting up SQLite database directory..."
mkdir -p /var/www/html/database
chmod 777 /var/www/html/database

# Create SQLite database file if it doesn't exist
if [ ! -f /var/www/html/database/database.sqlite ]; then
    echo "Creating SQLite database file..."
    touch /var/www/html/database/database.sqlite
    chmod 666 /var/www/html/database/database.sqlite
fi

# Create .env file
echo "Creating .env file..."
cat > /var/www/html/.env << ENVEOF
APP_NAME=${APP_NAME:-TahiConnect}
APP_ENV=${APP_ENV:-production}
APP_KEY=${APP_KEY}
APP_DEBUG=${APP_DEBUG:-false}
APP_URL=https://tahiconnect.onrender.com

DB_CONNECTION=sqlite
DB_DATABASE=/var/www/html/database/database.sqlite

CACHE_STORE=file
SESSION_DRIVER=file
QUEUE_CONNECTION=sync

LOG_CHANNEL=stack
LOG_LEVEL=info

DECART_API_KEY=${DECART_API_KEY}
DECART_MODEL=lucy-vton-latest

FILESYSTEM_DISK=public
ENVEOF

chmod 644 /var/www/html/.env
chown www-data:www-data /var/www/html/.env

echo "Database: /var/www/html/database/database.sqlite"

# Create storage directories
echo "Setting up storage directories..."
mkdir -p /var/www/html/storage/logs
mkdir -p /var/www/html/storage/framework/sessions
mkdir -p /var/www/html/storage/framework/cache
mkdir -p /var/www/html/storage/framework/views
mkdir -p /var/www/html/storage/app/public
chown -R www-data:www-data /var/www/html/storage
chmod -R 777 /var/www/html/storage

# Ensure log files exist
touch /var/www/html/storage/logs/laravel.log
chmod 666 /var/www/html/storage/logs/laravel.log

# Run migrations
echo "Running database migrations..."
php artisan migrate --force

# Seed database with users and demo data
echo "Seeding database..."
php artisan db:seed --force || echo "Seeding failed or already complete"

# Clear caches
echo "Clearing caches..."
php artisan config:clear
php artisan cache:clear  
php artisan view:clear
php artisan route:clear

# Optimize for production
echo "Optimizing for production..."
php artisan config:cache
php artisan route:cache
# Skip view:cache as it can fail with error pages during deployment
# Views will be compiled on-demand which is fine for this app size

echo "=== Database ready ==="
echo "Database location: /var/www/html/database/database.sqlite"
ls -lh /var/www/html/database/database.sqlite || echo "Database file not found!"

echo "=== Starting Apache ==="
exec apache2-foreground
