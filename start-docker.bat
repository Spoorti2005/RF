@echo off
echo ========================================
echo   Starting Registration App with Docker
echo ========================================
echo.

REM Check if Docker is running
docker info >nul 2>&1
if %errorlevel% neq 0 (
    echo ERROR: Docker is not running!
    echo Please start Docker Desktop and try again.
    pause
    exit /b 1
)

echo [1/3] Copying Docker database config...
copy /Y dbconnect.docker.php dbconnect.php >nul 2>&1

echo [2/3] Starting Docker containers...
docker-compose up -d

if %errorlevel% neq 0 (
    echo.
    echo ERROR: Failed to start Docker containers!
    echo Please check Docker Desktop is running.
    pause
    exit /b 1
)

echo [3/3] Waiting for services to start...
timeout /t 5 /nobreak >nul

echo.
echo ========================================
echo   SUCCESS! Application is running
echo ========================================
echo.
echo Access your application at:
echo   http://localhost:8080
echo.
echo To stop the application, run: stop-docker.bat
echo Or use: docker-compose down
echo.
pause


