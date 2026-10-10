# Stage 1: Build Frontend Assets
FROM node:22-slim AS frontend
WORKDIR /app
COPY package*.json ./
RUN npm ci
COPY . .
RUN npm run build

# Stage 2: Install Composer Dependencies
FROM php:8.3-cli AS vendor
WORKDIR /app
COPY --from=composer:2.7 /usr/bin/composer /usr/bin/composer
RUN apt-get update && apt-get install -y unzip git && rm -rf /var/lib/apt/lists/*
COPY database/ database/
COPY composer.json composer.lock ./
RUN composer install --no-interaction --prefer-dist --optimize-autoloader --ignore-platform-reqs --no-scripts --no-dev
COPY . .
RUN composer dump-autoload --optimize --no-scripts --no-dev

# Stage 3: Final Application Image
FROM php:8.3-apache

# Install dependencies untuk PostgreSQL dan ekstensi PHP
RUN apt-get update && apt-get install -y \
    libpq-dev \
    libzip-dev \
    zip \
    unzip \
    && docker-php-ext-install pdo pdo_pgsql pgsql zip \
    && a2enmod rewrite \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Ubah DocumentRoot Apache ke folder public Laravel
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

WORKDIR /var/www/html

# Copy kode aplikasi dan hasil build dari stage sebelumnya
COPY . .
COPY --from=vendor /app/vendor/ vendor/
COPY --from=frontend /app/public/build/ public/build/

# Atur perizinan folder yang butuh akses tulis
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

EXPOSE 80
