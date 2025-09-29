FROM php:8.4-fpm

RUN apt-get update && apt-get install -y \
    git unzip libicu-dev libpq-dev libzip-dev zip curl librabbitmq-dev \
    && docker-php-ext-install intl pdo pdo_mysql opcache zip \
    && pecl install amqp \
    && docker-php-ext-enable amqp

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/app

COPY . .

RUN composer install


RUN chown -R www-data:www-data /var/www/app

EXPOSE 9000
