# api-2/Dockerfile
FROM php:8.3-fpm

# Instalar dependências
RUN apt-get update && apt-get install -y \
    libpng-dev libonig-dev libxml2-dev zip unzip curl git \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd sockets

# Instalar Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Criar diretório do app
WORKDIR /var/www

# Copiar projeto
COPY . .

RUN composer update

# Instalar dependências
RUN composer install --no-dev --optimize-autoloader

RUN php artisan key:generate

# Comando para rodar o worker Laravel
CMD ["php", "artisan", "queue:work", "--verbose", "--tries=3", "--timeout=90"]
