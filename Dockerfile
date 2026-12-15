FROM php:8.4-cli

# Instal library sistem & ekstensi PHP yang dibutuhkan Laravel 13 + PostgreSQL + Node/Vite
RUN apt-get update && apt-get install -y \
    git unzip libpq-dev libzip-dev libpng-dev libonig-dev libxml2-dev curl \
    && docker-php-ext-install pdo pdo_pgsql pgsql zip gd mbstring xml bcmath \
    && curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Instal Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY . .

# Instal dependensi PHP & build aset Vite
RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && npm ci && npm run build

# Siapkan izin folder storage & cache
RUN chmod -R 775 storage bootstrap/cache

EXPOSE 8000

# Otomatis migrasi database Neon & jalankan server Laravel pada port 8000
CMD php artisan config:clear && php artisan migrate --seed --force && php artisan serve --host=0.0.0.0 --port=8000
