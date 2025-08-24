# Use a more recent version of PHP with Apache
FROM php:8.2-apache

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    libzip-dev

# Clear cache
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip

# Configure MIME types
RUN echo 'AddType application/javascript .js' > /etc/apache2/conf-available/javascript.conf
RUN a2enconf javascript

# Enable necessary Apache modules
RUN a2enmod rewrite headers mime alias proxy proxy_fcgi

# Configure Apache
RUN echo 'ServerName localhost' >> /etc/apache2/apache2.conf

# Set proper permissions
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

# Copy Apache configuration
COPY docker/php/000-default.conf /etc/apache2/sites-available/000-default.conf

# Enable the site
RUN a2ensite 000-default.conf

# Create necessary directories
RUN mkdir -p /var/www/html
WORKDIR /var/www/html

# Copy backend files
COPY ./backend/ /var/www/html/

# Create and set permissions for frontend directory
RUN mkdir -p /var/www/html/frontend
COPY ./frontend/ /var/www/html/frontend/

# Set proper ownership and permissions
RUN chown -R www-data:www-data /var/www/html && \
    find /var/www/html -type d -exec chmod 755 {} \; && \
    find /var/www/html -type f -exec chmod 644 {} \; && \
    chown -R www-data:www-data /var/www/html/frontend && \
    chmod -R 755 /var/www/html/frontend && \
    chmod -R 755 /var/www/html/application && \
    chmod -R 755 /var/www/html/system

# Expose port 80
EXPOSE 80

# Start Apache server
CMD ["apache2-foreground"]
