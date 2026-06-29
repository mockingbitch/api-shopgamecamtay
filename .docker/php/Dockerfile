# PHP-FPM cho ShopGameTayCam (Laravel 13 + Inertia/Vue dashboard).
# Code được mount qua bind mount trong docker-compose.yml (môi trường dev),
# nên image chỉ chứa PHP + extension + composer + Node, không COPY mã nguồn.
FROM php:8.4-fpm-bookworm

# System deps + PHP extension cần cho Laravel, MySQL, ảnh (GD), zip, intl...
RUN apt-get update && apt-get install -y --no-install-recommends \
        git \
        curl \
        unzip \
        libzip-dev \
        libpng-dev \
        libjpeg-dev \
        libfreetype6-dev \
        libonig-dev \
        libicu-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" \
        pdo_mysql \
        mbstring \
        exif \
        pcntl \
        bcmath \
        gd \
        zip \
        intl \
        opcache \
    && rm -rf /var/lib/apt/lists/*

# Composer (lấy từ image chính thức)
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Node.js 22 + npm (build asset Inertia + Vue qua Vite). Lấy từ image node chính thức.
COPY --from=node:22-bookworm-slim /usr/local/bin/node /usr/local/bin/node
COPY --from=node:22-bookworm-slim /usr/local/lib/node_modules /usr/local/lib/node_modules
RUN ln -sf /usr/local/lib/node_modules/npm/bin/npm-cli.js /usr/local/bin/npm \
    && ln -sf /usr/local/lib/node_modules/npm/bin/npx-cli.js /usr/local/bin/npx

# Cấu hình PHP tuỳ chỉnh (upload, opcache, ẩn version...)
COPY php.ini /usr/local/etc/php/conf.d/zz-shopgame.ini

# Khớp UID/GID của www-data với user host để file tạo qua bind mount
# (storage, cache, log) không bị root-owned. Mặc định 1000:1000.
ARG WWWUSER=1000
ARG WWWGROUP=1000
RUN groupmod -o -g "${WWWGROUP}" www-data \
    && usermod  -o -u "${WWWUSER}" -g www-data www-data \
    && mkdir -p /var/www/html \
    && chown -R www-data:www-data /var/www/html

WORKDIR /var/www/html

USER www-data

EXPOSE 9000

CMD ["php-fpm"]
