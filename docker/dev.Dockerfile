# ============================================
# Entorno de desarrollo y CI
# ============================================
# Imagen con las extensiones que la aplicacion necesita en pruebas:
#   docker build -t dataforge-dev -f docker/dev.Dockerfile docker
#   docker run --rm -v "$(pwd)":/app -w /app dataforge-dev composer install
#   docker run --rm -v "$(pwd)":/app -w /app dataforge-dev composer check

FROM php:8.6.0-cli-trixie

RUN apt-get update \
    && apt-get install -y --no-install-recommends unzip libzip-dev libpng-dev libjpeg-dev libonig-dev \
    && docker-php-ext-configure gd --with-jpeg \
    && docker-php-ext-install pdo_mysql gd mbstring zip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2.11.3 /usr/bin/composer /usr/bin/composer

WORKDIR /app
