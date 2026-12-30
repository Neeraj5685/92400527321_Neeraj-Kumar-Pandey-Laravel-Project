@echo off
set "PATH=D:\xampp\php;D:\xampp\mysql\bin;C:\laragon\bin\composer;%PATH%"
cd /d "%~dp0"
echo Starting Laravel Development Server at http://127.0.0.1:8000 ...
php artisan serve --host=127.0.0.1 --port=8000
