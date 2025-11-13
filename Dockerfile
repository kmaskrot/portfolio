FROM php:8.2-fpm

COPY zscaler.crt /usr/local/share/ca-certificates/zscaler.crt
RUN  update-ca-certificates

WORKDIR /var/www/portfolio

RUN apt-get update \
    && apt-get install -y \
        mariadb-client \
        libmariadb-dev \
      libpq-dev \
        libzip-dev \
     && docker-php-ext-install pdo pdo_mysql zip

#RUN chown -R www-data:www-data ${PROJECT_DIR}/storage


## Installe Node.js
RUN apt-get install -y nodejs npm
RUN npm i vite

#
## Installe Yarn
#RUN npm install -g yarn
# Installer les dépendances nécessaires pour installer Composer
RUN apt-get install -y \
    curl \
    unzip \
    git


# Installer Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
CMD ["php-fpm"]
