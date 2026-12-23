FROM mcr.microsoft.com/devcontainers/php:1-8.4-bookworm

# Install PHP extensions
RUN docker-php-ext-install pdo_mysql mysqli

# Install Xdebug
RUN pecl install xdebug \
    && docker-php-ext-enable xdebug

# Configure Xdebug
RUN printf "xdebug.mode=debug\n\
xdebug.start_with_request=yes\n\
xdebug.client_host=127.0.0.1\n\
xdebug.client_port=9003\n" \
> /usr/local/etc/php/conf.d/99-xdebug.ini

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer