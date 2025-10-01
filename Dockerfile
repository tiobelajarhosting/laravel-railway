# Gunakan base image PHP + Apache
FROM php:8.2-apache

# Install ekstensi bawaan yang dibutuhkan Laravel
RUN apt-get update && apt-get install -y \
    unzip \
    libzip-dev \
    libicu-dev \
    git \
    && docker-php-ext-install pdo pdo_mysql zip intl

# Aktifkan mod_rewrite Apache
RUN a2enmod rewrite

# Set working dir
WORKDIR /var/www/html

# Copy project
COPY . .

# Install composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Install dependencies
RUN composer install --no-dev --optimize-autoloader

# Build frontend kalau ada (opsional)
# RUN npm install && npm run build

# Expose port
EXPOSE 8080

# Start Apache
CMD ["apache2-foreground"]
