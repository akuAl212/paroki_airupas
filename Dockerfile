# Gunakan base image PHP CLI
FROM php:8.3-cli

# Install system dependencies & PHP extensions
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    curl \
    zip \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    && docker-php-ext-install pdo_mysql mbstring zip bcmath exif pcntl

# Install Composer dari official composer image
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www

# Copy semua isi project ke dalam container
COPY . .

# Hapus file .env dan symlink jika ada (akan digenerate saat runtime)
RUN rm -f .env && rm -f public/storage

# Install Laravel dependencies via Composer
RUN composer install --no-interaction --prefer-dist --optimize-autoloader

# Set permission untuk Laravel
RUN chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# Copy entrypoint (pastikan file ini ada di folder yang sama dengan Dockerfile)
COPY entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

# Expose port Laravel (php artisan serve)
EXPOSE 8000

# Jalankan Laravel melalui custom entrypoint
CMD ["sh", "/usr/local/bin/entrypoint.sh"]