FROM php:5.6-apache

# Ajustar repositórios para archive
RUN sed -i 's/deb.debian.org/archive.debian.org/g' /etc/apt/sources.list \
 && sed -i 's/security.debian.org/archive.debian.org/g' /etc/apt/sources.list \
 && sed -i '/stretch-updates/d' /etc/apt/sources.list

# Desativar checagem de validade e assinatura
RUN echo 'Acquire::Check-Valid-Until "false";' > /etc/apt/apt.conf.d/99no-check-valid \
 && echo 'Acquire::AllowInsecureRepositories "true";' >> /etc/apt/apt.conf.d/99no-check-valid \
 && echo 'APT::Get::AllowUnauthenticated "true";' >> /etc/apt/apt.conf.d/99no-check-valid

# Instalar dependências
RUN apt-get update \
 && apt-get install -y --allow-unauthenticated \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libxml2-dev \
    libmcrypt-dev \
    zip \
    unzip \
    git

# Configurar GD
RUN docker-php-ext-configure gd \
    --with-freetype-dir=/usr/include/ \
    --with-jpeg-dir=/usr/include/

# Instalar extensões comuns de legado
RUN docker-php-ext-install \
    mysql \
    mysqli \
    pdo \
    pdo_mysql \
    soap \
    gd \
    mbstring \
    zip \
    mcrypt

RUN a2enmod rewrite