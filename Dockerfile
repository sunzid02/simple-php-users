# Dockerfile
FROM php:8.3-apache

# extensions + rewrite
RUN apt-get update && apt-get install -y libpng-dev libonig-dev libxml2-dev \
 && docker-php-ext-install pdo_mysql mbstring \
 && a2enmod rewrite \
 && rm -rf /var/lib/apt/lists/*

# set document root to /public
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
 && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf

WORKDIR /var/www/html
COPY . .

# (optional) permissions
RUN chown -R www-data:www-data /var/www/html
