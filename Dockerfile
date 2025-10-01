# Gunakan PHP 8.3 + Apache
FROM php:8.3-apache


# Install ekstensi bawaan Laravel
RUN apt-get update && apt-get install -y \
    unzip \
    libzip-dev \
    libicu-dev \
    git \
    && docker-php-ext-install pdo pdo_mysql zip intl

# Aktifkan mod_rewrite Apache
RUN a2enmod rewrite

# Set document root ke public
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' \
    /etc/apache2/sites-available/000-default.conf \
    /etc/apache2/sites-available/default-ssl.conf \
    /etc/apache2/apache2.conf

# Set working dir
WORKDIR /var/www/html

# Copy project
COPY . .

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Install dependencies
RUN composer install --no-dev --optimize-autoloader

# Set permissions untuk Laravel
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Railway kasih PORT lewat env var
EXPOSE $PORT

# Start Apache
CMD ["apache2-foreground"]
