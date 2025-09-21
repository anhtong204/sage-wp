# syntax = docker/dockerfile:1.4
ARG VERSION="8.3"

FROM wordpress:6-php${VERSION}

# Install composer.
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Install Git and Node.js.
RUN apt update -y && apt install -y git unzip curl

# Install Node.js (LTS)
RUN curl -fsSL https://deb.nodesource.com/setup_lts.x | bash - && \
    apt-get install -y nodejs

# Install pnpm
RUN npm install -g pnpm

# Install WP-CLI
RUN curl -O https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar && \
    chmod +x wp-cli.phar && \
    mv wp-cli.phar /usr/local/bin/wp

# Install additional PHP extensions needed for Laravel/Acorn
RUN docker-php-ext-install pdo_mysql

# Remove default plugins and themes.
RUN rm -rf /usr/src/wordpress/wp-content/plugins/* && \
    rm -rf /usr/src/wordpress/wp-content/themes/twenty*

# Create the composer directory & set up credentials.
RUN <<eot
echo "Directory and file creation..."
[ ! -d /var/www/.composer ] && mkdir /var/www/.composer

echo "Fixing permissions..."
chown -R www-data:www-data /var/www

echo "Change shell to bash..."
chsh -s /bin/bash
eot

# Copy our upload limits
COPY php-upload-limits.ini /usr/local/etc/php/conf.d/

# Copy composer files and run composer install
COPY wordpress/composer.json /var/www/html/composer.json
COPY wordpress/composer.lock /var/www/html/composer.lock
RUN composer install --working-dir=/var/www/html

# Copy test-theme files and build
COPY wordpress/wp-content/themes/test-theme /var/www/html/wp-content/themes/test-theme
RUN cd /var/www/html/wp-content/themes/test-theme && CI=true pnpm install && CI=true pnpm build

# Switch to non-root user.
USER www-data

# Enable shell for www-data user.
ENV SHELL=/bin/bash
