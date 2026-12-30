# ---------- préparation des dépendances ----------
FROM composer:2 AS dependances

#ho atao anaty /app le /vendor dikanzany atao ao le composer.json
WORKDIR /app

COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist


COPY . .
RUN composer dump-autoload --optimize


#--------------ty ary ny image final-------------------------
FROM php:8.3-apache


ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
COPY docker/apache.conf /etc/apache2/conf-available/application.conf
RUN a2enconf application


RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip \
    && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer


WORKDIR /var/www/html

# azo am le dependances eo ambony le /vendor
COPY --from=dependances /app .
RUN mkdir -p data && chown -R www-data:www-data data


COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh


EXPOSE 80
ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["apache2-foreground"]
