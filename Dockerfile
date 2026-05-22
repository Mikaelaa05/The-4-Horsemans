FROM php:8.2-apache

# Install system dependencies and PHP extensions
RUN apt-get update && apt-get install -y \
    libicu-dev \
    libzip-dev \
    libonig-dev \
    zip \
    unzip \
    && docker-php-ext-install intl pdo_mysql mbstring

# Enable Apache mod_rewrite for CodeIgniter
RUN a2enmod rewrite

# Set the Apache document root to /var/www/html/public
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf

# Copy project files
COPY . /var/www/html

# Set permissions for writable directory
RUN chown -R www-data:www-data /var/www/html/writable

RUN apt-get update && apt-get install -y libpq-dev \
    && docker-php-ext-install pgsql pdo_pgsql

WORKDIR /var/www/html

EXPOSE 80