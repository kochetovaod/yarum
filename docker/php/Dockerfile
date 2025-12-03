FROM php:8.3-fpm

# Устанавливаем системные пакеты и расширения PHP
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libpq-dev \
    libzip-dev \
    libicu-dev \
    zip \
    && docker-php-ext-configure intl \
    && docker-php-ext-install pdo pdo_pgsql zip intl
# Установка Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Настройки рабочей директории
WORKDIR /var/www/html

# Установка прав (для локальной разработки)
RUN usermod -u 1000 www-data && groupmod -g 1000 www-data

USER www-data

CMD ["php-fpm"]
