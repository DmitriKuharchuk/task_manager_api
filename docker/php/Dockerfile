FROM php:8.2-fpm

# Install system deps
RUN apt-get update && apt-get install -y     git unzip libzip-dev libonig-dev libicu-dev libpq-dev libxml2-dev     && docker-php-ext-install pdo pdo_mysql intl opcache     && rm -rf /var/lib/apt/lists/*

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# php.ini tweaks
RUN {     echo "memory_limit=512M";     echo "post_max_size=64M";     echo "upload_max_filesize=64M";     echo "date.timezone=UTC";   } > /usr/local/etc/php/conf.d/app.ini

# Set working dir
WORKDIR /var/www/html

# www-data permissions (optional)
RUN chown -R www-data:www-data /var/www

# Expose FPM
EXPOSE 9000

CMD ["php-fpm"]
