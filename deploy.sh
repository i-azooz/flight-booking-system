#!/bin/bash

# Sawah Laravel Application Deployment Script
echo "Starting Sawah Laravel Application..."

# Check if PHP is installed
if ! command -v php &> /dev/null; then
    echo "PHP is not installed. Please install PHP 8.2 or higher."
    exit 1
fi

# Check if Composer is installed
if ! command -v composer &> /dev/null; then
    echo "Composer is not installed. Please install Composer."
    exit 1
fi

# Check if Node.js is installed
if ! command -v node &> /dev/null; then
    echo "Node.js is not installed. Please install Node.js."
    exit 1
fi

# Install PHP dependencies
echo "Installing PHP dependencies..."
composer install --optimize-autoloader

# Install Node.js dependencies
echo "Installing Node.js dependencies..."
npm install

# Build assets
echo "Building assets..."
npm run build

# Copy environment file if it doesn't exist
if [ ! -f .env ]; then
    echo "Creating environment file..."
    cp .env.example .env
    php artisan key:generate
fi

# Create SQLite database if it doesn't exist
if [ ! -f database/database.sqlite ]; then
    echo "Creating SQLite database..."
    touch database/database.sqlite
fi

# Run migrations
echo "Running database migrations..."
php artisan migrate --force

# Clear cache
echo "Clearing cache..."
php artisan config:clear
php artisan cache:clear
php artisan view:clear

# Set permissions
echo "Setting permissions..."
chmod -R 755 storage
chmod -R 755 bootstrap/cache

echo "Deployment completed successfully!"
echo "To start the application, run: php artisan serve"
