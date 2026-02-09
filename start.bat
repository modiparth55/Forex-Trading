@echo off
echo 🐳 Starting Forex Exchange with Docker...
echo.

REM Check if Docker is running
docker info >nul 2>nul
if %ERRORLEVEL% NEQ 0 (
    echo ❌ Docker is not running. Please start Docker Desktop first.
    pause
    exit /b 1
)

echo ✅ Docker is running

REM Copy environment file for Docker
if not exist "backend\.env" (
    copy "backend\.env.docker" "backend\.env" >nul
    echo ✅ Environment file configured
)

REM Start services
echo 🚀 Starting services...
docker-compose up -d

echo.
echo ⏳ Waiting for services to start...
timeout /t 10 /nobreak >nul

REM Check if services are running
echo 📊 Service status:
docker-compose ps

echo.
echo 🎉 Setup complete!
echo.
echo 📱 Access your application:
echo    Frontend: http://localhost:3000
echo    Backend:  http://localhost:8000
echo    API:      http://localhost:8000/api/status
echo.
echo 👤 Demo accounts:
echo    Email: demo@example.com
echo    Password: password
echo.
echo 🔧 Useful commands:
echo    View logs: docker-compose logs -f
echo    Stop:      docker-compose down
echo    Restart:   docker-compose restart
echo.
pause