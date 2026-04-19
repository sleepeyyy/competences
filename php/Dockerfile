FROM php:8.1-fpm

# Installation des extensions nécessaires
RUN docker-php-ext-install pdo pdo_mysql

# (optionnel mais recommandé)
RUN docker-php-ext-enable pdo_mysql
