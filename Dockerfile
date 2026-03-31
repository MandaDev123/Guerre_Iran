FROM php:8.1-apache

# Install required PHP extensions for the project
RUN apt-get update && apt-get install -y \
    libfreetype6-dev \
    libjpeg62-turbo-dev \
    libpng-dev \
    && docker-php-ext-install pdo pdo_mysql mysqli gd

# Enable Apache mod_rewrite for .htaccess support
RUN a2enmod rewrite

# Allow Apache to read .htaccess overrides
RUN { \
        echo '<Directory /var/www/html/>'; \
        echo '    AllowOverride All'; \
        echo '</Directory>'; \
    } > /etc/apache2/conf-available/allow-override.conf && \
    a2enconf allow-override

# By copying to /var/www/html/Journal, the app will be reachable at http://localhost:PORT/Journal/
WORKDIR /var/www/html/Journal

# Copy the actual project
COPY . /var/www/html/Journal/

# Set up appropriate permissions
RUN chown -R www-data:www-data /var/www/html/Journal/
