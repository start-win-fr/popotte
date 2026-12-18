FROM dunglas/frankenphp:php8.4

RUN install-php-extensions pdo_mysql intl zip opcache

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
ENV COMPOSER_ALLOW_SUPERUSER=1

ENV SERVER_NAME=:80

WORKDIR /app