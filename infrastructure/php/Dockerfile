FROM php:8.5-fpm-bookworm

ARG VERSION
LABEL version=${VERSION}

# Paquetes de sistema
RUN apt-get update && apt-get install -y --no-install-recommends \
    curl gnupg2 ca-certificates dirmngr git unzip bash autoconf build-essential \
    pkg-config \
    zlib1g-dev libzip-dev libicu-dev libssl-dev libcurl4-openssl-dev \
    libpng-dev libjpeg-dev libwebp-dev libxpm-dev libfreetype6-dev \
    librabbitmq-dev \
    unixodbc-dev libgssapi-krb5-2 \
    libldap2-dev libsasl2-dev \
    libkrb5-dev libc-client-dev \
 && rm -rf /var/lib/apt/lists/*

# Extensiones PHP: GD, intl, zip, sockets, pdo_mysql, mysqli, LDAP (con SASL)
RUN docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp --with-xpm \
 && docker-php-ext-install -j"$(nproc)" gd intl zip sockets pdo_mysql mysqli \
 && docker-php-ext-configure ldap --with-ldap=/usr --with-ldap-sasl \
 && docker-php-ext-install -j"$(nproc)" ldap

# PECL: redis, amqp, xdebug, imap (imap salió del core de PHP en 8.4+)
RUN pecl install redis amqp xdebug imap \
 && docker-php-ext-enable redis amqp xdebug imap

# Microsoft repo (Debian 12 bookworm) + ODBC 18 y extensiones SQL Server
RUN mkdir -p /etc/apt/keyrings \
 && gpg --batch --keyserver keyserver.ubuntu.com --recv-keys EB3E94ADBE1229CF \
 && gpg --batch --yes --export EB3E94ADBE1229CF | gpg --dearmor -o /etc/apt/keyrings/microsoft.gpg \
 && echo "deb [signed-by=/etc/apt/keyrings/microsoft.gpg] https://packages.microsoft.com/debian/12/prod bookworm main" > /etc/apt/sources.list.d/mssql-release.list \
 && apt-get update \
 && ACCEPT_EULA=Y apt-get install -y --no-install-recommends msodbcsql18 mssql-tools18 \
 && echo 'export PATH="$PATH:/opt/mssql-tools18/bin"' > /etc/profile.d/mssql-tools.sh \
 && pecl install sqlsrv pdo_sqlsrv \
 && docker-php-ext-enable sqlsrv pdo_sqlsrv \
 && rm -rf /var/lib/apt/lists/*

# Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# App
WORKDIR /var/www
COPY ./src /var/www

EXPOSE 9000
CMD ["php-fpm"]
               