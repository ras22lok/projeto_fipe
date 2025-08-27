# api-1/Dockerfile
FROM php:8.3-fpm

# Instalar dependências do sistema
RUN apt-get update && apt-get install -y nginx \
    libpng-dev libonig-dev libxml2-dev zip unzip curl git \
    libjpeg-dev \
    libfreetype6-dev \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd sockets

# Nginx: remove site default para evitar conflitos
RUN rm -f /etc/nginx/sites-enabled/default /etc/nginx/conf.d/default.conf || true

# Instalar Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# php.ini custom
COPY ./php/conf.d/*.ini /usr/local/etc/php/conf.d/

# Pool FPM customizado
COPY ./php/fpm/pool.d/www.conf /usr/local/etc/php-fpm.d/www.conf

# Healthcheck simples: responde quando FPM aceitar conexões
HEALTHCHECK --interval=30s --timeout=3s --retries=3 CMD \
  php-fpm -t 2>/dev/null || exit 1

# Criar diretório do app
WORKDIR /var/www

# Copiar arquivos do projeto
COPY . .

# Script para iniciar PHP-FPM (daemon) + Nginx (foreground)
COPY ./entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh

RUN composer update

# Instalar dependências Laravel
RUN composer install --no-dev --optimize-autoloader

# Permissões de storage e cache
RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache

# Configuração Nginx
COPY ./nginx.conf /etc/nginx/conf.d/api1.conf

RUN php artisan key:generate

EXPOSE 9000
ENTRYPOINT ["/entrypoint.sh"]

