FROM php:8.2-fpm-alpine

RUN apk add --no-cache postgresql-dev \
    && docker-php-ext-install pdo pdo_pgsql

COPY php/custom.ini /usr/local/etc/php/conf.d/custom.ini

COPY src/ /var/www/html/

RUN chown -R www-data:www-data /var/www/html

WORKDIR /var/www/html
EXPOSE 9000

CMD ["php-fpm"]