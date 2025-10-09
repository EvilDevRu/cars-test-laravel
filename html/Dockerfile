FROM php:8.2-fpm

RUN apt-get clean && rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/*

RUN apt-get update && apt-get install -y --no-install-recommends \
    curl \
    wget \
    git \
    ssh \
    libzip-dev \
    zip \
    libmagickwand-dev \
    libssl-dev libc-client2007e-dev libkrb5-dev \
    libicu-dev \
    libpq-dev

RUN pecl install \
    imagick \
    redis

RUN docker-php-ext-configure imap --with-imap-ssl --with-kerberos
RUN docker-php-ext-configure intl

RUN docker-php-ext-install -j$(nproc) \
    zip \
    gd \
    imap \
    soap \
    pdo pdo_mysql pdo_pgsql \
    intl

RUN docker-php-ext-enable \
    imagick \
    redis \
    zip

COPY var/spool /var/spool
COPY usr/local/bin/composer.phar /usr/local/bin/composer
COPY usr/local/etc/php/conf.d/app.ini /usr/local/etc/php/conf.d/app.ini
COPY usr/local/etc/php-fpm.d/zz-docker.conf /usr/local/etc/php-fpm.d/zz-docker.conf

RUN mv "$PHP_INI_DIR/php.ini-development" "$PHP_INI_DIR/php.ini"
RUN chmod +x /usr/local/bin/composer

RUN usermod -u 1000 www-data

WORKDIR /var/www/
