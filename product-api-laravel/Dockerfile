# Étape 18 : Dockerfile pour Laravel (php-fpm + nginx)
# Structure du lab conservée ; les lignes marquées [correctif] sont nécessaires pour que le build aboutisse
# (voir README, étape 18). Version optimisée de l'exercice 3 : Dockerfile.optimized
# ---------- PHP-FPM ----------
FROM php:8.2-fpm-alpine AS php
WORKDIR /var/www
RUN docker-php-ext-install pdo pdo_mysql
# [correctif] composer a besoin de unzip pour extraire les paquets téléchargés
RUN apk add --no-cache unzip
COPY composer.lock composer.json ./
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
# [correctif] --no-scripts : "artisan" n'est pas encore copié, le script package:discover échouerait
RUN composer install --no-dev --optimize-autoloader --no-scripts --no-interaction
COPY . .
# [correctif] autoload complet + découverte des packages + génération du spec OpenAPI + droits d'écriture
RUN composer dump-autoload --optimize --no-dev \
 && php artisan package:discover --ansi \
 && php artisan l5-swagger:generate \
 && chown -R www-data:www-data storage bootstrap/cache public/docs
# ---------- NGINX ----------
FROM nginx:alpine AS nginx
COPY ./docker/nginx.conf /etc/nginx/conf.d/default.conf
COPY --from=php /var/www /var/www
EXPOSE 80
CMD ["nginx", "-g", "daemon off;"]
