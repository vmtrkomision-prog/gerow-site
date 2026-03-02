# Folosim imagine oficiala PHP cu Apache 8.2
FROM php:8.2-apache

# Setam directorul de lucru
WORKDIR /var/www/html

# Instalăm dependințele necesare pentru Laravel + extensii PHP
RUN apt-get update && apt-get install -y \
    git unzip libzip-dev libonig-dev libpng-dev libjpeg-dev libfreetype6-dev && \
    docker-php-ext-configure gd --with-freetype --with-jpeg && \
    docker-php-ext-install pdo pdo_mysql mbstring zip gd && \
    a2enmod rewrite

# Copiem codul în container
COPY . .

# Instalăm Composer
RUN php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');" && \
    php composer-setup.php --install-dir=/usr/local/bin --filename=composer

# Rulează composer install
RUN composer install --no-dev --optimize-autoloader

# Permisiuni pentru storage și cache
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# Expunem portul aplicației
EXPOSE 10000

# Comanda de start
CMD php artisan serve --host=0.0.0.0 --port=10000