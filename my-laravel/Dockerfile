FROM php:8.4-fpm-alpine

RUN apk add --no-cache git unzip libzip-dev oniguruma-dev \
    && docker-php-ext-install pdo_mysql mbstring zip \
    && apk add --no-cache --virtual .redis-build-deps $PHPIZE_DEPS \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && apk del .redis-build-deps

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html/laravel

# Laravel 코드와 잠긴 의존성을 이미지에 준비합니다. Windows 호스트에는 vendor를 만들지 않습니다.
# 이 파일들이 없으면 빌드 전에 ZIP 전체와 laravel 위치를 확인합니다.
COPY laravel/composer.json laravel/composer.lock ./
COPY laravel/ /var/www/html/laravel/
RUN mkdir -p storage/framework/views storage/framework/cache/data storage/framework/sessions storage/logs bootstrap/cache \
    && composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader

CMD ["php-fpm"]
