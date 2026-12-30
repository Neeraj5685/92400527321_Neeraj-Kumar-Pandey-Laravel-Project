@echo off
echo Stopping XAMPP MySQL Server on port 3307...
"D:\xampp\mysql\bin\mysqladmin.exe" -h 127.0.0.1 -P 3307 -u root shutdown 2>nul
if %ERRORLEVEL% NEQ 0 (
    powershell -NoProfile -ExecutionPolicy Bypass -Command "Get-Process mysqld -ErrorAction SilentlyContinue | Where-Object { $_.Path -like '*xampp*' } | Stop-Process -Force"
)
echo [OK] XAMPP MySQL Server stopped.
