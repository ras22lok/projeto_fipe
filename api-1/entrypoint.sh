#!/usr/bin/env bash
set -e

# garante diretório do socket
mkdir -p /run/php
chown -R www-data:www-data /run/php

# inicia php-fpm em modo daemon
php-fpm -D


# inicia nginx em foreground para manter o container ativo
exec nginx -g 'daemon off;'
