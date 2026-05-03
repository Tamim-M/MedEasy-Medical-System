FROM php:8.0-apache
# Install the extension needed for PHP to talk to MySQL
RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli