FROM node:22-bookworm-slim AS node_base

FROM php:8.5-apache

# 1. Copy Node.js 22 & npm directly from the official Node image
COPY --from=node_base /usr/local/bin/ /usr/local/bin/
COPY --from=node_base /usr/local/lib/node_modules/ /usr/local/lib/node_modules/

# 2. Install system dependencies and PHP extensions
RUN apt-get update && apt-get install -y \
    git \
    curl \
    unzip \
    libzip-dev \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libsqlite3-dev \
    && docker-php-ext-install pdo_mysql pdo_sqlite mbstring exif pcntl bcmath gd zip \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# 3. Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 4. Configure Apache to serve Laravel's /public folder
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
    && a2enmod rewrite

WORKDIR /var/www/html

# 5. Copy application files
COPY . .

# 6. Prepare SQLite & Laravel directories
RUN mkdir -p database storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && touch database/database.sqlite

# 7. Install PHP & Node dependencies and build React assets
RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && npm install \
    && npm run build \
    && rm -rf node_modules

# 8. Set proper permissions for Apache
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache /var/www/html/database

# 9. Expose port 80 and start Laravel + Apache
EXPOSE 80

CMD php -r "file_exists('.env') || copy('.env.example', '.env');" && \
    php artisan migrate --force && \
    php artisan db:seed --class=DatabaseSeeder --force && \
    php artisan db:seed --class=DemoUserSeeder --force && \
    apache2-foreground
