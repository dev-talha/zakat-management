#!/bin/sh
set -e
cd /var/www/html

echo "==> Central Zakat Management — starting container"

# 1. Ensure a .env exists (first run). Uses the baked-in production template.
if [ ! -f .env ]; then
    echo "==> No .env found; creating from template (.env.hub)"
    cp .env.hub .env 2>/dev/null || cp .env.example .env
fi

# 2. Generate a UNIQUE app key on first run (never ship a shared key)
if ! grep -q "APP_KEY=base64" .env; then
    echo "==> Generating APP_KEY"
    php artisan key:generate --force
fi

# 3. Wait for the database
DB_HOST="${DB_HOST:-db}"; DB_PORT="${DB_PORT:-3306}"
DB_DATABASE="${DB_DATABASE:-zakat}"; DB_USERNAME="${DB_USERNAME:-zakat}"; DB_PASSWORD="${DB_PASSWORD:-secret}"
echo "==> Waiting for database at ${DB_HOST}:${DB_PORT} ..."
until php -r "try { new PDO('mysql:host=${DB_HOST};port=${DB_PORT};dbname=${DB_DATABASE}', '${DB_USERNAME}', '${DB_PASSWORD}'); exit(0); } catch (Throwable \$e) { exit(1); }" >/dev/null 2>&1; do
    sleep 3
done
echo "==> Database is ready"

# 4. Migrate (idempotent). Set RUN_SEED=true on first run to load demo data.
php artisan migrate --force
if [ "${RUN_SEED}" = "true" ]; then
    echo "==> Seeding database (RUN_SEED=true)"
    php artisan db:seed --force || true
fi

# 5. Storage symlink + cache config/routes/views for speed
php artisan storage:link 2>/dev/null || true
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "==> Launching web server + queue (supervisord)"
exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf
