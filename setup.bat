@echo off
echo === Developer Job Platform Setup ===
call composer install
if not exist .env copy .env.example .env
php artisan key:generate
echo.
echo Make sure MySQL is running (XAMPP) - the database will be created if missing.
php artisan migrate --force
echo.
echo Setup done. Starting server at http://127.0.0.1:8000
php artisan serve
