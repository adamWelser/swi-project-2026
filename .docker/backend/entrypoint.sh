#!/usr/bin/env sh
set -e

cd /app

# Install dependencies if vendor missing (first run / fresh checkout)
if [ ! -d "vendor" ] || [ -z "$(ls -A vendor 2>/dev/null)" ]; then
    echo "[entrypoint] Installing composer dependencies..."
    composer install --no-interaction --prefer-dist --no-progress
fi

# Generate APP_KEY if missing
if [ -f ".env" ] && ! grep -q "^APP_KEY=base64:" .env; then
    echo "[entrypoint] Generating APP_KEY..."
    php artisan key:generate --force
fi

# Wait for MySQL
echo "[entrypoint] Waiting for database ${DB_HOST:-db}:${DB_PORT:-3306}..."
until mysqladmin ping -h "${DB_HOST:-db}" -P "${DB_PORT:-3306}" -u "${DB_USERNAME:-root}" -p"${DB_PASSWORD:-example}" --ssl=DISABLED --silent 2>/dev/null; do
    sleep 1
done
echo "[entrypoint] Database is up."

# Make sure storage dirs exist and are writable
mkdir -p storage/framework/{cache,sessions,testing,views} storage/logs storage/app/private/uploads bootstrap/cache
chmod -R 777 storage bootstrap/cache || true

# Run migrations + seeders
php artisan migrate --force --seed

exec "$@"
