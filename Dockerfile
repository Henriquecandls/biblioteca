# Usa PHP 8.3 com Apache como base do contentor.
FROM php:8.3-apache

# Instala dependências do sistema, extensões PHP necessárias e ativa as regras de reescrita do Apache.
RUN apt-get update && apt-get install -y \
    git unzip zip curl ca-certificates libzip-dev libpng-dev libjpeg62-turbo-dev \
    libfreetype6-dev libicu-dev libonig-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo_mysql mbstring bcmath exif gd intl zip \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

# Copia o Composer da imagem oficial sem o instalar manualmente.
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Instala Node.js 20 para compilar os recursos frontend da aplicação.
RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs \
    && rm -rf /var/lib/apt/lists/*

# Define a pasta de trabalho e copia o código da aplicação para o contentor.
WORKDIR /var/www/html

COPY . .

# Instala dependências de produção e compila os recursos frontend.
RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && npm ci \
    && npm run build

# Configura a porta usada pelo Apache e pela plataforma de alojamento.
ENV PORT=10000

# Faz o Apache escutar na porta 10000 e servir a aplicação a partir da pasta public.
RUN sed -i 's/Listen 80/Listen 10000/' /etc/apache2/ports.conf \
    && sed -i 's/<VirtualHost \*:80>/<VirtualHost *:10000>/' /etc/apache2/sites-available/000-default.conf \
    && sed -i 's|/var/www/html|/var/www/html/public|g' /etc/apache2/sites-available/000-default.conf \
    && sed -i '/<Directory \/var\/www\/>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf

# Permite ao Apache escrever nas pastas usadas pela aplicação para ficheiros e cache.
RUN groupadd --gid 1000 render-secrets \
    && usermod -a -G render-secrets www-data \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# Documenta a porta HTTP que o contentor disponibiliza.
EXPOSE 10000

# Mantém o Apache em primeiro plano para o contentor continuar ativo.
CMD ["apache2-foreground"]
