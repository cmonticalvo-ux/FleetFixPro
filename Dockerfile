FROM php:8.3-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends libonig-dev \
    && docker-php-ext-install pdo_mysql \
    && a2enmod rewrite headers \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

COPY apache.conf /etc/apache2/conf-enabled/fleetfix.conf
COPY docker-entrypoint.sh /usr/local/bin/fleetfix-entrypoint
RUN chmod 755 /usr/local/bin/fleetfix-entrypoint

WORKDIR /var/www/html
COPY . /var/www/html

RUN rm -f /var/www/html/Dockerfile \
    /var/www/html/apache.conf \
    /var/www/html/docker-entrypoint.sh \
    /var/www/html/render.yaml \
    /var/www/html/.dockerignore

EXPOSE 8080

ENTRYPOINT ["/usr/local/bin/fleetfix-entrypoint"]
