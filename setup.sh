#!/bin/bash
echo "=== Developer Job Platform Setup ==="
composer install
[ -f .env ] || cp .env.example .env
php artisan key:generate
echo "Make sure MySQL is running - the database will be created if missing."
php artisan migrate --force
echo "Setup done. Starting server at http://127.0.0.1:8000"
php artisan serve
