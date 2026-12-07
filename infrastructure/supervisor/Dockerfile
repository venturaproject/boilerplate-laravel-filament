FROM php:8.5-cli-bookworm

ARG VERSION
LABEL version=${VERSION}

RUN apt-get update && apt-get install -y \
    supervisor \
    libxml2-dev \
    librabbitmq-dev \
    libzip-dev \
 && docker-php-ext-install mysqli pdo pdo_mysql zip \
 && pecl install amqp \
 && docker-php-ext-enable amqp \
 && curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer \
 && chmod +x /usr/local/bin/composer \
 && rm -rf /var/lib/apt/lists/*

RUN mkdir -p /var/log/supervisor \
 && mkdir -p /var/log && chown -R www-data:www-data /var/log

COPY ./infrastructure/supervisor/supervisord.conf /etc/supervisor/supervisord.conf
WORKDIR /var/www
CMD ["/usr/bin/supervisord", "-n"]
