FROM php:8.2-apache

RUN docker-php-ext-install mysqli

COPY docker/php.ini /usr/local/etc/php/conf.d/chillburger.ini
COPY docker/apache.conf /etc/apache2/conf-enabled/chillburger.conf
COPY chillburger/ /var/www/html/

# The manager dashboard uploads product and ingredient images here
RUN chown -R www-data:www-data /var/www/html/resources/products /var/www/html/resources/ingredients
