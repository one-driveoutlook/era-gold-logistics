FROM wordpress:php8.2-apache

COPY era-gold-logistics/ /usr/src/wordpress/wp-content/themes/era-gold-logistics/
COPY uploads/ /usr/src/wordpress/wp-content/uploads/

RUN echo 'ServerName localhost' >> /etc/apache2/apache2.conf

ENV WORDPRESS_CONFIG_EXTRA="define('WP_HOME', 'https://www.eragoldfreight.com'); define('WP_SITEURL', 'https://www.eragoldfreight.com'); if (!empty(\$_SERVER['HTTP_X_FORWARDED_PROTO']) && strpos(\$_SERVER['HTTP_X_FORWARDED_PROTO'], 'https') !== false) { \$_SERVER['HTTPS'] = 'on'; }"
