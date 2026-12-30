@echo off
title Laragon MySQL Server (Port 3307)
echo Starting Laragon MySQL Server in console mode on port 3307...
echo Press Ctrl+C in this window anytime to stop MySQL.
echo.
"C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysqld.exe" --defaults-file="C:\laragon\bin\mysql\mysql-8.4.3-winx64\my.ini" --console
