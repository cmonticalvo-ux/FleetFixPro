#!/bin/sh
set -eu

export APACHE_DOCUMENT_ROOT=/var/www/html
PORT="${PORT:-10000}"

sed -i "s/Listen 10000/Listen ${PORT}/; s/\*:10000/\*:${PORT}/" /etc/apache2/conf-enabled/fleetfix.conf

php /var/www/html/bin/bootstrap_database.php

exec "$@"
