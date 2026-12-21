FROM php:8.2-cli

# Instal dependensi sistem & ekstensi PHP (termasuk PostgreSQL untuk Supabase)
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libpq-dev \
    zip \
    unzip \
    nodejs \
    npm \
    && docker-php-ext-install pdo_pgsql pgsql pdo_mysql mbstring exif pcntl bcmath gd \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Instal Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set direktori kerja
WORKDIR /var/www/html

# Salin seluruh file projek
COPY . .

# Instal dependensi PHP (mode production)
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Build aset frontend (Vite) jika ada package.json
# RUN if [ -f package.json ]; then npm install && npm run build; fi

# Pastikan izin folder storage & bootstrap/cache benar
RUN chmod -R 775 storage bootstrap/cache

# Jalankan server Laravel di port dinamis dari Render ($PORT)
CMD php -S 0.0.0.0:${PORT:-8080} -t public