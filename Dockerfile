FROM php:8.2-apache
COPY /src/ /var/www/html/

# Optional: aktifkan mod_rewrite Apache
# Enable useful Apache modules
RUN a2enmod rewrite

# Install ekstensi pdo_mysql agar PHP bisa connect ke MySQL
RUN docker-php-ext-install pdo_mysql mysqli && docker-php-ext-enable pdo_mysql mysqli

WORKDIR /var/www/html