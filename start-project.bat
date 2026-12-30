@echo off
setlocal
cd /d "%~dp0"
set "PATH=D:\xampp\php;D:\xampp\mysql\bin;C:\laragon\bin\composer;%PATH%"

echo ========================================================
echo   Bus Pass Management System - Startup (XAMPP)
echo ========================================================
echo.

call "%~dp0start-mysql.bat"
if %ERRORLEVEL% NEQ 0 (
    echo.
    echo [ERROR] MySQL startup failed. Please check the error above.
    pause
    exit /b %ERRORLEVEL%
)

echo Opening http://127.0.0.1:8000 in your default browser...
start http://127.0.0.1:8000

echo.
echo Starting Laravel Development Server at http://127.0.0.1:8000 ...
echo Press Ctrl+C anytime to stop the server.
echo ========================================================
echo.
php artisan serve --host=127.0.0.1 --port=8000
