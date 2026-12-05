# Falconova Sales CRM (Perfex / CodeIgniter 3) - production image
FROM php:8.2-apache

# --- PHP extensions (via mlocati installer for reliability) ---
ADD https://github.com/mlocati/docker-php-extension-installer/releases/latest/download/install-php-extensions /usr/local/bin/
RUN chmod +x /usr/local/bin/install-php-extensions && \
    install-php-extensions \
    mysqli \
    pdo_mysql \
    gd \
    zip \
    intl \
    bcmath \
    exif \
    imap \
    soap \
    gmp \
    mbstring \
    opcache \
    && rm -rf /var/lib/apt/lists/*

# --- Apache: rewrites, response compression and browser-cache headers ---
RUN a2enmod rewrite headers expires deflate && \
    sed -ri 's!AllowOverride None!AllowOverride All!g' /etc/apache2/apache2.conf && \
    echo "ServerName localhost" >> /etc/apache2/apache2.conf

# --- PHP production tuning (immutable code is rebuilt/restarted on deploy) ---
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" && \
    { \
    echo 'upload_max_filesize=64M'; \
    echo 'post_max_size=64M'; \
    echo 'memory_limit=512M'; \
    echo 'max_execution_time=300'; \
    echo 'date.timezone=UTC'; \
    echo 'expose_php=Off'; \
    echo 'realpath_cache_size=4096K'; \
    echo 'realpath_cache_ttl=600'; \
    echo 'opcache.enable=1'; \
    echo 'opcache.memory_consumption=256'; \
    echo 'opcache.interned_strings_buffer=16'; \
    echo 'opcache.max_accelerated_files=30000'; \
    echo 'opcache.validate_timestamps=0'; \
    echo 'opcache.save_comments=1'; \
    } > "$PHP_INI_DIR/conf.d/zz-app.ini"

WORKDIR /var/www/html

# --- Application code ---
COPY . /var/www/html

# --- Writable directories + ownership ---
RUN mkdir -p temp/sessions application/logs application/cache uploads && \
    chown -R www-data:www-data /var/www/html && \
    find temp application/cache application/logs uploads -type d -exec chmod 775 {} \;

EXPOSE 80
