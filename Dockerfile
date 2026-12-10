FROM composer:2 AS dependencies
WORKDIR /app
COPY . .
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader \
    && php artisan wayfinder:generate

FROM node:22-alpine AS frontend
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY . .
COPY --from=dependencies /app/resources/js/actions ./resources/js/actions
COPY --from=dependencies /app/resources/js/routes ./resources/js/routes
COPY --from=dependencies /app/resources/js/wayfinder ./resources/js/wayfinder
RUN npm run build

FROM php:8.5-apache
RUN apt-get update \
    && apt-get install -y --no-install-recommends libpq-dev libzip-dev \
    && docker-php-ext-install pdo_pgsql zip \
    && a2enmod rewrite \
    && sed -ri -e 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!AllowOverride None!AllowOverride All!g' /etc/apache2/apache2.conf \
    && rm -rf /var/lib/apt/lists/*
RUN printf "upload_max_filesize=12M\npost_max_size=12M\n" > /usr/local/etc/php/conf.d/uploads.ini
RUN printf "<IfModule mod_deflate.c>\n    AddOutputFilterByType DEFLATE application/json\n</IfModule>\n" > /etc/apache2/conf-available/json-deflate.conf \
    && a2enconf json-deflate
WORKDIR /var/www/html
COPY . .
COPY --from=dependencies /app/vendor ./vendor
COPY --from=frontend /app/public/build ./public/build
RUN rm -f bootstrap/cache/*.php \
    && chown -R www-data:www-data storage bootstrap/cache
