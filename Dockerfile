FROM php:8.3-apache

RUN docker-php-ext-install pdo_mysql \
    && a2enmod rewrite headers

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
    && printf "ServerTokens Prod\nServerSignature Off\n" > /etc/apache2/conf-available/hardening.conf \
    && a2enconf hardening \
    && printf "expose_php = Off\ndisplay_errors = Off\nlog_errors = On\nsession.use_strict_mode = 1\nsession.cookie_httponly = 1\nsession.cookie_samesite = Lax\n" > /usr/local/etc/php/conf.d/security.ini

WORKDIR /var/www/html

COPY app/ ./app/
COPY config/ ./config/
COPY public/ ./public/

RUN chown -R www-data:www-data /var/www/html

EXPOSE 80
