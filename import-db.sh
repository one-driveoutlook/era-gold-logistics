#!/bin/bash
set -e

docker-entrypoint.sh apache2-foreground &
APACHE_PID=$!

sleep 10

if [ -f /tmp/era-gold-wordpress.sql ]; then
  DB_HOST_ONLY="${WORDPRESS_DB_HOST%:*}"
  DB_PORT_ONLY="${WORDPRESS_DB_HOST#*:}"
  [ "$DB_HOST_ONLY" = "$DB_PORT_ONLY" ] && DB_PORT_ONLY="3306"

  sed -i 's|http://localhost:8080|https://era-gold-logistics-1-wordpress-uploads.onrender.com|g' /tmp/era-gold-wordpress.sql
  mysql -h"$DB_HOST_ONLY" -P"$DB_PORT_ONLY" -u"$WORDPRESS_DB_USER" -p"$WORDPRESS_DB_PASSWORD" "$WORDPRESS_DB_NAME" < /tmp/era-gold-wordpress.sql
  rm -f /tmp/era-gold-wordpress.sql
fi

wait $APACHE_PID
