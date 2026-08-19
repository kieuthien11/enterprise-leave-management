# Sử dụng PHP 8.2 FPM (tương thích tốt với Laravel 10+)
FROM php:8.2-fpm

# Cài các gói cần thiết
RUN apt-get update && apt-get install -y \
    git zip unzip curl libpng-dev libjpeg-dev libfreetype6-dev libonig-dev libxml2-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Cài Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

# Copy file composer trước (để cache layer composer install)
COPY composer.json composer.lock ./

# (Tùy chọn) Cài thêm nếu bạn dùng Laravel Sail hoặc cần plugin
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader || true

# Copy toàn bộ source code
COPY . .

# Tạo quyền ghi cho storage và cache
RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache

# Expose cổng PHP-FPM
EXPOSE 9000

CMD ["php-fpm"]
