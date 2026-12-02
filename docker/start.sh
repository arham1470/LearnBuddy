#!/usr/bin/env bash
set -e

PORT="${PORT:-3000}"

# Configure Apache to listen on dynamic PORT
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Write Aiven MySQL SSL CA certificate from env var if provided
if [ -n "${AIVEN_CA_CERT:-}" ]; then
    mkdir -p /var/www/html/storage/certs
    php -r '
        $raw = str_replace(["\r\n", "\\n", "\r"], "\n", getenv("AIVEN_CA_CERT"));
        if (preg_match("/-----BEGIN CERTIFICATE-----\s*(.*?)\s*-----END CERTIFICATE-----/s", $raw, $m)) {
            $body = preg_replace("/\s+/", "", $m[1]);
            $pem = "-----BEGIN CERTIFICATE-----\n" . chunk_split($body, 64, "\n") . "-----END CERTIFICATE-----\n";
            file_put_contents("/var/www/html/storage/certs/aiven-ca.pem", $pem);
        } else {
            file_put_contents("/var/www/html/storage/certs/aiven-ca.pem", trim($raw) . "\n");
        }
    '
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
