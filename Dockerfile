FROM wordpress:php8.2-apache

COPY era-gold-logistics/ /usr/src/wordpress/wp-content/themes/era-gold-logistics/
COPY uploads/ /usr/src/wordpress/wp-content/uploads/
COPY local_wordpress.sql /tmp/local_wordpress.sql
COPY import-db.sh /usr/local/bin/import-db.sh

ENTRYPOINT ["import-db.sh"]
