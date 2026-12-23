FROM wordpress:php8.2-apache

COPY era-gold-logistics/ /usr/src/wordpress/wp-content/themes/era-gold-logistics/
COPY uploads/ /usr/src/wordpress/wp-content/uploads/
