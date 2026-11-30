FROM php:8.2-cli-alpine

# Install system dependencies & PHP extensions
RUN apk add --no-cache \
    freetype-dev \
    libjpeg-turbo-dev \
    libpng-dev \
    libzip-dev \
    oniguruma-dev \
    mariadb-connector-c \
    mariadb-client \
    git \
    unzip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) gd pdo pdo_mysql mbstring zip

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Copy application files
COPY . .

# Install dependencies (ignoring platform reqs so it never fails on any host)
RUN composer install --no-dev --optimize-autoloader --ignore-platform-reqs --no-interaction

# Prepare storage directories with full permissions
RUN mkdir -p storage/certificates storage/logs storage/cache \
    && chmod -R 777 storage

EXPOSE 8000

ENV PORT=8000

CMD ["sh", "-c", "php -S 0.0.0.0:${PORT:-8000} -t public public/index.php"]
