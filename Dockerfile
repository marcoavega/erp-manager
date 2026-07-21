FROM php:8.2-apache

# Instalamos extensiones para MySQL y activamos el motor de rutas amigables
RUN docker-php-ext-install mysqli pdo pdo_mysql \
    && a2enmod rewrite

# Redirigimos Apache para que lea SÓLO la carpeta 'public'
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

WORKDIR /var/www/html