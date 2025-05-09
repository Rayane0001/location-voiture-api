# Dockerfile — production
FROM dh-iutl.univ-artois.fr/php:8.2-apache

# Installer Git, unzip, zip, SQLite
RUN apt-get update -y && \
    apt-get install -y --no-install-recommends \
      git unzip zip sqlite3 libsqlite3-dev && \
    rm -rf /var/lib/apt/lists/*

# Installer Composer
RUN php -r "copy('https://getcomposer.org/installer','composer-setup.php');" && \
    php composer-setup.php --install-dir=/usr/local/bin --filename=composer && \
    rm composer-setup.php

WORKDIR /app

# Copier tout le code
COPY . .

# Préparer .env et dossiers nécessaires
RUN if [ -f .env.example ]; then cp .env.example .env; else touch .env; fi && \
    mkdir -p storage bootstrap/cache && \
    chown -R www-data:www-data storage bootstrap/cache

# Installer les dépendances et optimiser l’autoloader
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Optimisations Laravel
RUN php artisan key:generate && \
    php artisan config:cache && \
    php artisan route:cache && \
    php artisan view:cache

# Activer rewrite
RUN a2enmod rewrite

EXPOSE 80

CMD ["apache2-foreground"]
