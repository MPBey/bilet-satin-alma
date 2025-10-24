# PHP 8.2 ve Apache tabanlı resmi imajı kullan
FROM php:8.2-apache

# Çalışma dizinini ayarla
WORKDIR /var/www/html

# PHP uzantılarını yükle (örneğin MySQL desteği için)
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Mevcut dosyaları container'a kopyala
COPY . .

# Apache'nin çalışacağı dizini izinlerle ayarla
RUN chown -R www-data:www-data /var/www/html