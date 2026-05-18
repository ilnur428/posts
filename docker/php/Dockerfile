FROM php:8.2-fpm-alpine

RUN apk add --no-cache $PHPIZE_DEPS oniguruma-dev \
    && docker-php-ext-install pdo pdo_mysql \
    && apk del $PHPIZE_DEPS

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY composer.json composer.lock* ./
RUN composer update --no-dev --optimize-autoloader --no-scripts --no-interaction

COPY . .
