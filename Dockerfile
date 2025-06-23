FROM php:8.2-apache

# Install system dependencies
RUN apt-get update \
    && apt-get install -y \
        git \
        unzip \
        libicu-dev \
        libzip-dev \
        zip \
    && docker-php-ext-install intl pdo pdo_mysql zip

# Enable Apache mod_rewrite
RUN a2enmod rewrite

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www/html

# Copy composer files first for better cache
COPY composer.json composer.lock* /var/www/html/

# Install PHP dependencies
RUN composer install

# Copy the rest of the application code
COPY . /var/www/html

# Set permissions
RUN chown -R www-data:www-data /var/www/html

# Sửa Apache để lắng nghe cổng 8080 (bắt buộc với Cloud Run)
RUN sed -i 's/80/8080/g' /etc/apache2/ports.conf /etc/apache2/sites-enabled/000-default.conf

EXPOSE 8080

CMD ["apache2-foreground"]
