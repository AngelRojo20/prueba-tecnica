FROM php:8.2-apache

# Install dependencies
RUN apt-get update && apt-get install -y \
    libzip-dev \
    zip \
    unzip \
    && docker-php-ext-install pdo pdo_mysql zip

# Enable mod_rewrite for Apache
RUN a2enmod rewrite

# Update Apache configuration to allow .htaccess overrides if needed
RUN sed -i 's/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf

# Set working directory
WORKDIR /var/www/html

# Ownership (optional but good for Linux hosts, less critical for Windows/Docker Desktop)
RUN chown -R www-data:www-data /var/www/html
