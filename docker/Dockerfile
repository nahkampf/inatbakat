# Local development only. The live server is Debian 12 + PHP 8.6 without Docker.
FROM php:8.6-apache-bookworm

RUN apt-get update \
 && apt-get install -y --no-install-recommends libjpeg62-turbo-dev libpng-dev libwebp-dev libzip-dev libicu-dev libonig-dev unzip \
 && docker-php-ext-configure gd --with-jpeg --with-webp \
 && docker-php-ext-install -j"$(nproc)" gd pdo_mysql zip intl exif mbstring \
 && a2enmod rewrite headers expires \
 && rm -rf /var/lib/apt/lists/*

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
 && printf '<Directory /var/www/html/public>\nAllowOverride All\n</Directory>\n' > /etc/apache2/conf-available/app.conf \
 && a2enconf app \
 && printf 'upload_max_filesize=12M\npost_max_size=14M\nmemory_limit=256M\n' > /usr/local/etc/php/conf.d/app.ini

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
