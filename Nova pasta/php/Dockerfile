FROM php:7.4-apache

# Instala a extensão mysqli
RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli

# (opcional) ativa o mod_rewrite do Apache
RUN a2enmod rewrite

# Define o diretório de trabalho
WORKDIR /var/www/html
