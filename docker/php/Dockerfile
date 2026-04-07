FROM php:8.4-fpm-bullseye

ARG DEBIAN_FRONTEND=noninteractive

# Setup environment variables
ENV PROJECT_PATH=/app
ENV APP_PATH=$PROJECT_PATH/src
ENV LC_ALL=pl_PL.UTF-8
ENV LANG=pl_PL.UTF-8
ENV LANGUAGE=pl_PL.UTF-8
ENV TZ=Europe/Warsaw

# Configure timezone
RUN ln -snf /usr/share/zoneinfo/$TZ /etc/localtime && echo $TZ > /etc/timezone

# Fetch packages
RUN apt update

# Install required packages
RUN apt install -y --no-install-recommends locales zip unzip ca-certificates

# Update CA certificates to properly handle HTTPS requests
RUN update-ca-certificates

# Configure locales
RUN sed -i -e 's/# pl_PL.UTF-8 UTF-8/pl_PL.UTF-8 UTF-8/' /etc/locale.gen
RUN dpkg-reconfigure --frontend=noninteractive locales

# Install SF 6.4.* requirements
RUN apt install -y libzip-dev libicu-dev \
    && docker-php-ext-install zip intl pcntl \
    && docker-php-ext-enable zip intl pcntl

# Postgresql support
RUN apt install -y libpq-dev \
    && docker-php-ext-configure pgsql --with-pgsql=/usr/local/pgsql \
    && docker-php-ext-install pdo pdo_pgsql

# Redis support
RUN pecl install redis \
  && docker-php-ext-enable redis

# Speed improvements (OPCache)
RUN docker-php-ext-install opcache \
    && docker-php-ext-enable opcache

RUN pecl install pcov && docker-php-ext-enable pcov

# Cleanup packages
RUN apt -y autoremove \
  && apt -y autoclean \
  && rm -rf /var/lib/apt/lists/*

# Copy php.ini & PHP-FPM configuration files
COPY docker/php/conf/php.ini /usr/local/etc/php/php.ini
COPY docker/php/conf/pcov.ini /usr/local/etc/php/conf.d/pcov.ini
COPY docker/php/conf/www.conf /usr/local/etc/php-fpm.d/www.conf

COPY --from=composer:2.8 /usr/bin/composer /usr/local/bin/composer

WORKDIR $APP_PATH

# Check if both PHP and Composer run as expected
RUN composer --version && php -v

# Set file permissions for www-data user (default: 33:33)
RUN chown -R 33:33 $PROJECT_PATH