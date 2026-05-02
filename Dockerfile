# Etapa de construcción de PHP
FROM php:8.3-fpm-alpine as php-base

# Instalar dependencias del sistema y extensiones de PHP
RUN apk add --no-cache \
    nginx \
    libpq-dev \
    libpng-dev \
    libzip-dev \
    zip \
    unzip \
    git \
    icu-dev \
    oniguruma-dev

RUN docker-php-ext-install pdo pdo_pgsql gd zip intl bcmath mbstring

# Instalar Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Configurar directorio de trabajo
WORKDIR /var/www/html

# Copiar archivos del proyecto
COPY . .

# Instalar dependencias de PHP (sin dev)
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Etapa de construcción de Assets (Node.js)
FROM node:20-alpine as assets-base
WORKDIR /app
COPY package*.json ./
COPY --from=php-base /var/www/html .
RUN npm install
RUN npm run build

# Etapa Final (Imagen de Producción)
FROM php:8.3-fpm-alpine
WORKDIR /var/www/html

# Instalar dependencias necesarias en la imagen final
RUN apk add --no-cache nginx libpq-dev libpng-dev libzip-dev icu-dev

RUN docker-php-ext-install pdo pdo_pgsql gd zip intl bcmath

# Copiar el proyecto construido desde las etapas anteriores
COPY --from=assets-base /app /var/www/html

# Copiar configuraciones de Nginx y Scripts
COPY nginx.conf /etc/nginx/nginx.conf
COPY scripts/render-build.sh /usr/local/bin/render-build

# Permisos
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
RUN chmod +x /usr/local/bin/render-build

# Exponer puerto para Render
EXPOSE 80

# Script de inicio
CMD ["sh", "-c", "nginx && php-fpm"]
