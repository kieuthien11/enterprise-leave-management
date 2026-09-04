FROM php:8.2-fpm

# ==========================================
# System dependencies
# ==========================================
RUN apt-get update && apt-get install -y \
    git \
    curl \
    zip \
    unzip \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    && docker-php-ext-configure gd \
        --with-freetype \
        --with-jpeg \
    && docker-php-ext-install \
        pdo_mysql \
        mbstring \
        exif \
        pcntl \
        bcmath \
        gd \
        zip \
    && rm -rf /var/lib/apt/lists/*

# ==========================================
# Composer
# ==========================================
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

# ==========================================
# Composer config
# ==========================================
ENV COMPOSER_PROCESS_TIMEOUT=2000

# Chỉ copy composer files để Docker cache
COPY composer.json composer.lock ./

# KHÔNG chạy composer install ở build
# Vì Laravel package:discover có thể cần
# .env / database / runtime config
#
# RUN composer install ...

# ==========================================
# Copy source
# ==========================================
COPY . .

# ==========================================
# Laravel directories
# ==========================================
RUN mkdir -p \
    /var/www/storage/framework/cache \
    /var/www/storage/framework/sessions \
    /var/www/storage/framework/views \
    /var/www/storage/logs \
    /var/www/bootstrap/cache

RUN chown -R www-data:www-data \
    /var/www/storage \
    /var/www/bootstrap/cache

RUN chmod -R 775 \
    /var/www/storage \
    /var/www/bootstrap/cache

# ==========================================
# OPcache
# ==========================================
RUN { \
    echo "opcache.enable=1"; \
    echo "opcache.validate_timestamps=1"; \
    echo "opcache.revalidate_freq=0"; \
    echo "opcache.memory_consumption=128"; \
    echo "opcache.max_accelerated_files=10000"; \
} > /usr/local/etc/php/conf.d/opcache.ini

EXPOSE 9000

CMD ["php-fpm"]