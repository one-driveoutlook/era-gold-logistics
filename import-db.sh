#!/bin/bash
set -e

docker-entrypoint.sh apache2-foreground &
APACHE_PID=$!

sleep 10
cd /var/www/html

if [ -f /tmp/local_wordpress.sql ]; then
  curl -fsSL "https://githubusercontent.com" -o wp-cli.phar
  php wp-cli.phar db import /tmp/local_wordpress.sql --allow-root
  php wp-cli.phar search-replace "http://localhost:8080" "https://era-gold-logistics-1-wordpress-uploads.onrender.com" --all-tables --allow-root
  php wp-cli.phar theme activate era-gold-logistics --allow-root
  php wp-cli.phar rewrite flush --hard --allow-root
  php wp-cli.phar cache flush --allow-root
  rm -f wp-cli.phar /tmp/local_wordpress.sql
fi

wait $APACHE_PID
