#!/usr/bin/env bash
set -e

PORT="${PORT:-10000}"

# Configure Apache to listen on Render's dynamic PORT
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Write Aiven MySQL SSL CA certificate from env var if provided
if [ -n "${AIVEN_CA_CERT:-}" ] && [ ! -f /var/www/html/storage/certs/aiven-ca.pem ]; then
    mkdir -p /var/www/html/storage/certs
    printf '%b\n' "${AIVEN_CA_CERT}" > /var/www/html/storage/certs/aiven-ca.pem
fi

# Ensure runtime directories exist and are writable
mkdir -p \
    /var/www/html/storage/framework/sessions \
    /var/www/html/storage/framework/views \
    /var/www/html/storage/framework/cache/data \
    /var/www/html/storage/logs \
    /var/www/html/bootstrap/cache

chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# Create public/storage symlink if missing
php artisan storage:link --force 2>/dev/null || php artisan storage:link || true

# Cache configuration, routes, and views for production
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Run database migrations if enabled (default: true)
if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    php artisan migrate --force
fi

exec apache2-foreground
