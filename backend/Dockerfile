# Utilise une image officielle PHP avec Apache (version stable)
FROM php:8.2-apache

# Installe les extensions et dépendances nécessaires
RUN apt-get update && apt-get install -y apache2-utils git unzip netcat-openbsd \
    && docker-php-ext-install pdo pdo_mysql \
    && rm -rf /var/lib/apt/lists/*

# Installe Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Définir le dossier de travail par défaut
WORKDIR /var/www/html

# Copier les fichiers de Composer pour la gestion des dépendances
COPY composer.json composer.lock ./

# Installe les dépendances PHP
RUN composer install --no-dev --optimize-autoloader

# Copie le reste de l'application
COPY . .

# Active mod_rewrite pour Apache
RUN a2enmod rewrite

# Copie la configuration Apache personnalisée
COPY ./docker/apache.conf /etc/apache2/sites-available/000-default.conf

# Crée le dossier uploads s’il n’existe pas
RUN mkdir -p /var/www/html/uploads

# Donne les droits nécessaires
RUN chown -R www-data:www-data /var/www/html/uploads

# Copie et prépare le script d'entrée
COPY docker-entrypoint.sh /usr/local/bin/
RUN chmod +x /usr/local/bin/docker-entrypoint.sh
ENTRYPOINT ["docker-entrypoint.sh"]

# Expose le port par défaut
EXPOSE 80

# Commande par défaut pour démarrer Apache
CMD ["apache2-foreground"]
