#!/bin/sh
set -eu

port="${PORT:-10000}"

chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
sed -i "s/Listen 80/Listen ${port}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \\*:80>/<VirtualHost *:${port}>/" /etc/apache2/sites-available/000-default.conf

exec /usr/bin/supervisord -n -c /etc/supervisor/supervisord.conf
