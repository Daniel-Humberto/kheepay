# Frontend PHP (panel, link de pago, tienda demo). La API FastAPI vive en backend/Dockerfile.
FROM php:8.3-apache
RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
 && printf 'expose_php = Off\nsession.cookie_httponly = 1\nsession.use_strict_mode = 1\n' > "$PHP_INI_DIR/conf.d/khee.ini" \
 && sed -ri 's#(<Directory /var/www/>[^<]*AllowOverride) None#\1 All#' /etc/apache2/apache2.conf \
 && a2enmod headers proxy proxy_http >/dev/null
COPY deploy/apache-security.conf /etc/apache2/conf-enabled/zz-khee-security.conf
COPY deploy/apache-webhook-proxy.conf /etc/apache2/conf-enabled/zz-khee-proxy.conf
COPY --chown=www-data:www-data . /var/www/html/
EXPOSE 80
HEALTHCHECK --interval=30s --timeout=5s --retries=3 CMD php -r 'exit(@file_get_contents("http://127.0.0.1/login.php") === false ? 1 : 0);'
