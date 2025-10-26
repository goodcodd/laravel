#!/bin/bash

echo "Creating SQLite database..."
touch database/database.sqlite

echo "Running migrations..."
php artisan migrate --force

echo "Seeding database with fake data..."
php artisan db:seed --force

echo "Done! Application is ready."
echo ""
echo "To start the server, run: php artisan serve"
echo "Login credentials:"
echo "  Email: admin@books.com"
echo "  Password: password123"

