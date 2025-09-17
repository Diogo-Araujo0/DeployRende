# Usa PHP 8.2 com extensões necessárias
FROM php:8.2-fpm

# Instala dependências do sistema
RUN apt-get update && apt-get install -y \
    libzip-dev unzip git curl libonig-dev libpq-dev && \
    docker-php-ext-install pdo_mysql mbstring zip exif pcntl

# Instala Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Copia o projeto
WORKDIR /var/www
COPY . .

# Instala dependências PHP
RUN composer install --optimize-autoloader --no-dev

# Permissões (Laravel storage/cache)
RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache

# Expõe porta do PHP
EXPOSE 8000

# Comando para iniciar Laravel
CMD php artisan serve --host=0.0.0.0 --port=8000
