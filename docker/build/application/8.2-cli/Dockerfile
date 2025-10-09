FROM php:8.2-cli

# Установим зависимости и добавим репозиторий PostgreSQL
RUN apt-get update && \
    apt-get install -y wget gnupg2 lsb-release && \
    sh -c 'echo "deb https://apt.postgresql.org/pub/repos/apt $(lsb_release -cs)-pgdg main" > /etc/apt/sources.list.d/pgdg.list' && \
    wget --quiet -O - https://www.postgresql.org/media/keys/ACCC4CF8.asc | apt-key add -

RUN apt-get update \
    && apt-get install --yes --no-install-recommends nano mc wget dnsutils openssl procps cron supervisor git unzip p7zip-full \
    # bcmath
    && docker-php-ext-install bcmath \
    && docker-php-ext-enable bcmath \
    # gd
    && apt-get install --yes --no-install-recommends libpng-dev libjpeg-dev libwebp-dev libfreetype6-dev libgd-dev \
    && docker-php-ext-configure gd --with-freetype=/usr/include/ --with-jpeg=/usr/include/ --with-webp=/usr/include/ \
    && docker-php-ext-install gd \
    && docker-php-ext-enable gd \
    # imagick
    && apt-get install --yes --no-install-recommends libmagickwand-dev \
    && pecl install imagick \
    && docker-php-ext-enable imagick \
    # soap
    && apt-get install --yes --no-install-recommends libxml2-dev \
    && docker-php-ext-install soap \
    && docker-php-ext-enable soap \
    # sockets
    && docker-php-ext-install sockets \
    && docker-php-ext-enable sockets \
    # xsl
    && apt-get install --yes --no-install-recommends libxslt1-dev \
    && docker-php-ext-install xsl \
    && docker-php-ext-enable xsl \
    # zip
    && apt-get install --yes --no-install-recommends libzip-dev zlib1g-dev \
    && docker-php-ext-install zip \
    && docker-php-ext-enable zip \
    # opcache
    && docker-php-ext-install opcache \
    && docker-php-ext-enable opcache \
    # pcntl
    && docker-php-ext-install pcntl \
    && docker-php-ext-enable pcntl \
    # exif
    && docker-php-ext-install exif \
    && docker-php-ext-enable exif \
    # pdo_pgsql
    && apt-get install --yes --no-install-recommends libpq-dev postgresql-client-16 \
    && docker-php-ext-install pdo_pgsql \
    && docker-php-ext-enable pdo_pgsql \
    # icu
    && mkdir /opt/tmp && cd /opt/tmp \
    && wget https://github.com/unicode-org/icu/releases/download/release-72-1/icu4c-72_1-src.tgz \
    && tar zxvf icu4c-72_1-src.tgz \
    && cd icu/source \
    && ./configure --prefix=/opt/icu721 && make && make install \
    && rm -rf /opt/tmp \
    # intl
    && apt-get install --yes --no-install-recommends libicu72 libicu-dev \
    && docker-php-ext-configure intl \
    && docker-php-ext-install intl \
    && docker-php-ext-enable intl \
    # apt
    && apt-get clean && apt-get autoclean && apt-get autoremove --purge --yes

RUN pecl install https://xdebug.org/files/xdebug-3.2.1.tgz

COPY usr/local/bin/composer.phar /usr/local/bin/composer
RUN chmod +x /usr/local/bin/composer

COPY etc/ /etc/
COPY usr/ /usr/
COPY var/ /var/

WORKDIR /var/www/html/project

CMD ["entrypoint"]
