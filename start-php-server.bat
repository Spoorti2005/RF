@echo off
echo ========================================
echo   Starting PHP Built-in Server
echo ========================================
echo.

REM Check if PHP is installed
php -v >nul 2>&1
if %errorlevel% neq 0 (
    echo ERROR: PHP is not installed or not in PATH!
    echo.
    echo Please install PHP from: https://windows.php.net/download/
    echo Add PHP to your system PATH environment variable.
    echo.
    pause
    exit /b 1
)

echo Starting PHP server on http://localhost:8000
echo.
echo Press Ctrl+C to stop the server
echo.

php -S localhost:8000


