FROM php:8.2-cli

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    default-mysql-client \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www/html

# Copy composer files first for better caching
COPY composer.json composer.lock ./

# Install dependencies
RUN composer install --no-scripts --no-autoloader --no-dev

# Copy application files
COPY . .

# Complete composer setup
RUN composer dump-autoload --optimize

# Set permissions
RUN mkdir -p storage/logs storage/framework/{cache,sessions,views} bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# Create startup script
RUN echo '#!/bin/bash\n\
set -e\n\
echo "Starting Forex Exchange Backend..."\n\
\n\
# Wait for MySQL\n\
until mysql -h mysql -u root -ppassword --ssl=0 -e "SELECT 1" &> /dev/null; do\n\
  echo "Waiting for MySQL..."\n\
  sleep 3\n\
done\n\
\n\
echo "MySQL is ready!"\n\
\n\
# Setup Laravel\n\
cp .env.docker .env\n\
php artisan key:generate --force\n\
php artisan config:clear\n\
php artisan config:cache\n\
\n\
# Wait extra time and test database connection\n\
echo "Testing database connection..."\n\
sleep 10\n\
until mysql -h mysql -u root -ppassword --ssl=0 -e "SHOW DATABASES;" &> /dev/null; do\n\
  echo "Database not ready, waiting..."\n\
  sleep 5\n\
done\n\
echo "Database connection confirmed!"\n\
\n\
# Test Laravel database connection\n\
echo "Testing Laravel database connection..."\n\
until php artisan tinker --execute="DB::connection()->getPdo();" &> /dev/null; do\n\
  echo "Laravel DB not ready, waiting..."\n\
  sleep 5\n\
done\n\
echo "Laravel database connection confirmed!"\n\
\n\
php artisan migrate --force\n\
php artisan db:seed --force\n\
\n\
echo "Starting Laravel server..."\n\
php artisan serve --host=0.0.0.0 --port=8000\n\
' > /start.sh && chmod +x /start.sh

EXPOSE 8000

CMD ["/start.sh"]