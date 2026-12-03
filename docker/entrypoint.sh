
#!/bin/sh
set -eu

PORT="${PORT:-10000}"

echo "======================================"
echo "Starting Effiom Edumoga"
echo "Render PORT: ${PORT}"
echo "PHP Version: $(php -v | head -n 1)"
echo "======================================"

# Verify required Laravel files
for file in \
    /var/www/html/public/index.php \
    /var/www/html/vendor/autoload.php \
    /var/www/html/bootstrap/app.php
do
    if [ ! -f "$file" ]; then
        echo "ERROR: Missing required file: $file"
        exit 1
    fi
done

echo "Laravel files verified."

# Configure Apache to use Render's port
sed -i "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf

sed -i "s/<VirtualHost \*:.*>/<VirtualHost *:${PORT}>/" \
    /etc/apache2/sites-available/000-default.conf

# Confirm Laravel can bootstrap
echo "Checking Laravel application..."
php artisan --version

echo "Running production database migrations..."
php artisan migrate --force

# Create public storage link
php artisan storage:link || true

# Set correct permissions
chown -R www-data:www-data storage bootstrap/cache

echo "Starting Apache on port ${PORT}..."

exec apache2-foreground
