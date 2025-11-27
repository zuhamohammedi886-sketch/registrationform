# Use official PHP 8.2 Apache image
FROM php:8.2-apache

# Set the working directory
WORKDIR /var/www/html

# Copy application files into the container
COPY . .

# Configure Apache to listen on port 10000 (Render requirement)
RUN sed -i 's/Listen 80/Listen 10000/' /etc/apache2/ports.conf && \
    sed -i 's/<VirtualHost \*:80>/<VirtualHost *:10000>/' /etc/apache2/sites-available/000-default.conf

# Enable Apache mod_rewrite (optional, but useful for clean URLs)
RUN a2enmod rewrite

# Set proper permissions for the web directory
RUN chown -R www-data:www-data /var/www/html

# Expose port 10000
EXPOSE 10000

# Start Apache in the foreground
CMD ["apache2-foreground"]
