FROM php:8.4-cli-alpine3.23

ADD https://github.com/mlocati/docker-php-extension-installer/releases/latest/download/install-php-extensions /usr/local/bin
RUN apk add --no-cache git \
    && chmod +x /usr/local/bin/install-php-extensions \
    && /usr/local/bin/install-php-extensions amqp-stable zip-stable xdebug-stable

COPY --from=composer/composer:2-bin /composer /usr/bin/composer

ENV PATH=/var/app/bin:/var/app/vendor/bin:$PATH

WORKDIR /var/app
