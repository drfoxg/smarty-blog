#!/bin/bash
set -e

# Установить зависимости, если vendor пуст
if [ ! -f /var/www/html/vendor/autoload.php ]; then
    echo "Installing Composer dependencies..."
    composer install --optimize-autoloader --working-dir=/var/www/html
else
    # Пересобрать autoload — classmap из build-стадии мог устареть
    composer dump-autoload --optimize --working-dir=/var/www/html
fi

# Права на директории записи
chown -R www-data:www-data /var/www/html/templates_c /var/www/html/storage 2>/dev/null || true
chmod -R 775 /var/www/html/templates_c /var/www/html/storage 2>/dev/null || true

echo "Starting Apache..."
exec apache2-foreground

