# Folosim imagine oficiala PHP cu Apache
FROM php:8.2-apache

# Setam directorul de lucru
WORKDIR /var/www/html

# Copiem codul in container
COPY . .

# Instalăm extensiile necesare
RUN apt-get update && apt-get install -y \
    git unzip libzip-dev libonig-dev && \
    docker-php-ext-install pdo pdo_mysql mbstring zip

# Instalăm composer
RUN php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');" && \
    php composer-setup.php --install-dir=/usr/local/bin --filename=composer

# Rulează composer install
RUN composer install --no-dev --optimize-autoloader

# Permisiuni pentru storage
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# Expunem portul
EXPOSE 10000

# Comanda de start
CMD php artisan serve --host=0.0.0.0 --port=10000