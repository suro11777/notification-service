FROM php:8.4-cli

RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libpq-dev \
    &&  docker-php-ext-install \
           pdo \
           pdo_pgsql \
           sockets

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY . .
RUN git config --global --add safe.directory /var/www/html
RUN composer install

CMD php artisan serve --host=0.0.0.0 --port=8000

