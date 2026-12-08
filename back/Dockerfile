#back/Dockerfile

# ---------------------------------------------------------------
# Base commune (prod + dev)
# ---------------------------------------------------------------
FROM php:8.5-fpm AS php-base

# git, unzip : utilisés par Composer pour récupérer les dépendances
RUN apt-get update && \
    apt-get install -y --no-install-recommends git unzip && \
    rm -rf /var/lib/apt/lists/*

COPY --from=mlocati/php-extension-installer /usr/bin/install-php-extensions /usr/local/bin/

# pdo_pgsql : Doctrine -> PostgreSQL
# gd        : traitement des images uploadées (miniatures, redimensionnement)
# intl, zip, sockets : à confirmer avec `composer check-platform-reqs` une fois le projet initialisé
# opcache   : intégré à PHP depuis 8.5, rien à installer
RUN install-php-extensions pdo_pgsql gd intl zip sockets

# Config PHP commune
RUN echo "memory_limit=512M" > /usr/local/etc/php/conf.d/memory_limit.ini && \
    echo "post_max_size=64M" > /usr/local/etc/php/conf.d/post_max_size.ini && \
    echo "upload_max_filesize=64M" > /usr/local/etc/php/conf.d/upload_max_filesize.ini

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html


# ---------------------------------------------------------------
# Prod : le code est embarqué dans l'image
# ---------------------------------------------------------------
FROM php-base AS php-prod

ENV APP_ENV=prod

# php.ini de prod officiel (display_errors désactivé, etc.)
# validate_timestamps=0 : le code ne change jamais dans l'image
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" && \
    echo "opcache.validate_timestamps=0" > /usr/local/etc/php/conf.d/opcache_prod.ini

ARG USER_ID=1001
ARG GROUP_ID=1001

COPY user_entry_point.sh /user_entry_point.sh
RUN chmod +x /user_entry_point.sh && /user_entry_point.sh ${USER_ID} ${GROUP_ID}

# Fichiers Composer d'abord : cette étape reste en cache tant que les dépendances ne changent pas
COPY ./composer.json ./composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --no-interaction

# Puis le code
COPY ./ /var/www/html

RUN composer dump-autoload --optimize --no-dev --classmap-authoritative && \
    composer dump-env prod --empty

# assets:install : assets des bundles (Swagger UI d'API Platform)
# cache:warmup   : cache prêt dès le build, pas au premier appel
RUN php bin/console assets:install && \
    php bin/console cache:warmup

# Seuls var/ (cache, logs) sont modifiables par l'appli pour écrire le cache et les logs
RUN mkdir -p var && \
    chown -R ${USER_ID}:${GROUP_ID} var

USER ${USER_ID}:${GROUP_ID}

CMD ["php-fpm", "-F"]


# ---------------------------------------------------------------
# Dev : le code est monté en volume depuis le poste
# ---------------------------------------------------------------
FROM php-base AS php-dev

RUN mv "$PHP_INI_DIR/php.ini-development" "$PHP_INI_DIR/php.ini"

RUN curl -sS https://get.symfony.com/cli/installer | bash && \
    mv /root/.config/symfony-cli/bin/symfony /usr/local/bin/symfony

ARG USER_ID=1001
ARG GROUP_ID=1001

COPY user_entry_point.sh /user_entry_point.sh
RUN chmod +x /user_entry_point.sh && /user_entry_point.sh ${USER_ID} ${GROUP_ID}

USER ${USER_ID}:${GROUP_ID}

CMD ["php-fpm", "-F"]

FROM nginx:alpine AS nginx

COPY --from=php-prod /var/www/html/public /var/www/html/public
COPY ./nginx.conf /etc/nginx/conf.d/default.conf