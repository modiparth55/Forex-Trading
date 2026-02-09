@echo off
echo Setting up Forex Exchange Project...
echo.

cd /d "%~dp0"

echo [1/6] Setting up Backend Dependencies...
cd backend

REM Create SQLite database file
echo. > database\database.sqlite

echo [2/6] Installing Laravel dependencies...
composer install --no-interaction --prefer-dist

echo [3/6] Installing Laravel Sanctum...
composer require laravel/sanctum --no-interaction

echo [4/6] Installing Pusher...
composer require pusher/pusher-php-server --no-interaction

echo [5/6] Running migrations and seeding...
php artisan key:generate --force
php artisan migrate:fresh --seed --force

echo [6/6] Setting up Frontend...
cd ..\frontend
npm install

echo.
echo Setup complete! 
echo.
echo To start the project:
echo 1. Backend: cd backend && php artisan serve
echo 2. Frontend: cd frontend && npm run dev
echo.
echo Default login: demo@example.com / password
echo.
pause