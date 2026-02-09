Write-Host "Setting up Forex Exchange Project..." -ForegroundColor Green
Write-Host ""

$ErrorActionPreference = "Stop"

try {
    Set-Location $PSScriptRoot

    Write-Host "[1/6] Setting up Backend Dependencies..." -ForegroundColor Yellow
    Set-Location backend

    # Create SQLite database file
    if (!(Test-Path "database\database.sqlite")) {
        New-Item -Path "database\database.sqlite" -ItemType File
        Write-Host "Created SQLite database file"
    }

    Write-Host "[2/6] Installing Laravel dependencies..." -ForegroundColor Yellow
    composer install --no-interaction --prefer-dist

    Write-Host "[3/6] Installing Laravel Sanctum..." -ForegroundColor Yellow
    composer require laravel/sanctum --no-interaction

    Write-Host "[4/6] Installing Pusher..." -ForegroundColor Yellow
    composer require pusher/pusher-php-server --no-interaction

    Write-Host "[5/6] Running migrations and seeding..." -ForegroundColor Yellow
    php artisan key:generate --force
    php artisan migrate:fresh --seed --force

    Write-Host "[6/6] Setting up Frontend..." -ForegroundColor Yellow
    Set-Location ..\frontend
    npm install

    Write-Host ""
    Write-Host "Setup complete!" -ForegroundColor Green
    Write-Host ""
    Write-Host "To start the project:" -ForegroundColor Cyan
    Write-Host "1. Backend: cd backend && php artisan serve" -ForegroundColor White
    Write-Host "2. Frontend: cd frontend && npm run dev" -ForegroundColor White
    Write-Host ""
    Write-Host "Default login: demo@example.com / password" -ForegroundColor Yellow
    Write-Host ""
}
catch {
    Write-Host "Setup failed: $($_.Exception.Message)" -ForegroundColor Red
    Write-Host "Please check the error and try again." -ForegroundColor Red
}

Read-Host "Press Enter to continue"