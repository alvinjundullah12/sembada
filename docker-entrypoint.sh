#!/usr/bin/env bash
set -e

PORT="${PORT:-7860}"

# Update Apache port if different from default 7860
if [ "$PORT" != "7860" ]; then
    sed -i "s/Listen 7860/Listen ${PORT}/g" /etc/apache2/ports.conf
    sed -i "s/<VirtualHost \*:7860>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf
fi

# Ensure writable storage & cache directories
mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache storage/logs bootstrap/cache
if [ "$(id -u)" = "0" ]; then
    chown -R www-data:www-data storage bootstrap/cache
fi

# Create storage symlink if missing
php artisan storage:link || true

# Clear & rebuild caches for production environment variables
php artisan config:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Run migrations & initial seed in background so Apache binds port 7860 immediately
if [ -n "${DB_HOST:-}" ]; then
    (
        echo "Menjalankan migrasi database di background..."
        php artisan migrate --force || echo "Peringatan: migrasi gagal atau database belum siap."

        if [ "${AUTO_SEED:-false}" = "true" ]; then
            USER_COUNT=$(php -r "
                require 'vendor/autoload.php';
                \$app = require 'bootstrap/app.php';
                \$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
                try { echo \App\Models\User::count(); } catch (Throwable \$e) { echo -1; }
            ")
            if [ "$USER_COUNT" = "0" ]; then
                echo "Tabel users kosong, menjalankan migrate:fresh --seed..."
                php artisan migrate:fresh --force --seed || true
            fi
        fi
        echo "Setup database selesai!"
    ) &
fi

exec apache2-foreground
