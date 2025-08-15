#!/bin/sh

echo "📦 Starting Laravel without .env..."

# ⛔ Jangan generate .env atau key, karena sudah diinject dari ENV luar

# Generate Passport keys jika belum ada
if [ ! -f "storage/oauth-private.key" ]; then
    echo "🔐 Generating Passport keys..."
    php artisan passport:keys --force
fi

# Membuat symlink storage jika belum ada
if [ ! -L "public/storage" ]; then
  echo "🔗 Creating storage symlink..."
  php artisan storage:link
fi

# Set permission agar tidak error saat Laravel akses file private/public key
chmod 600 storage/oauth-private.key storage/oauth-public.key
chown www-data:www-data storage/oauth-private.key storage/oauth-public.key

# 🔥 Jalankan Laravel
echo "🚀 Starting Laravel server on http://0.0.0.0:8000"
exec php artisan serve --host=0.0.0.0 --port=8000