FROM php:8.3-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends libonig-dev \
    && docker-php-ext-install pdo_mysql \
    && a2enmod rewrite headers \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

COPY apache.conf /etc/apache2/conf-enabled/fleetfix.conf

WORKDIR /var/www/html
COPY . /var/www/html

RUN rm -f /var/www/html/Dockerfile \
    /var/www/html/apache.conf \
    /var/www/html/docker-entrypoint.sh \
    /var/www/html/render.yaml \
    /var/www/html/.dockerignore

EXPOSE 8080

CMD ["sh", "-c", "PORT=${PORT:-8080}; sed -i \"s/Listen 10000/Listen ${PORT}/; s/*:10000/*:${PORT}/\" /etc/apache2/conf-enabled/fleetfix.conf; php bin/bootstrap_database.php; exec apache2-foreground"]
