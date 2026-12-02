FROM php:8.3-cli
# Dependências do sistema + driver PostgreSQL (Neon)
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libpq-dev \
    libzip-dev \
    && docker-php-ext-install pdo pdo_pgsql pgsql zip \
    && apt-get clean && rm -rf /var/lib/apt/lists/*
# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html
COPY . .
RUN composer install --no-dev --optimize-autoloader --no-interaction
# Permissões de escrita do Laravel
RUN chmod -R 775 storage bootstrap/cache
EXPOSE 8000
# Roda migrations automaticamente ao iniciar e sobe o servidor na porta do Render
CMD php artisan config:clear && php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=${PORT:-8000}

