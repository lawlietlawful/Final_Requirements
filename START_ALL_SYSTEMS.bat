@echo off
title Final Requirements - System Launcher
color 0B
echo.
echo ============================================================
echo   FINAL REQUIREMENTS - Starting All Systems
echo   Canteen POS (Port 8000) + Inventory (Port 8001)
echo ============================================================
echo.

:: Start PostgreSQL if not already running
echo [1/3] Checking PostgreSQL...
"C:\Program Files\PostgreSQL\18\bin\pg_isready.exe" -h 127.0.0.1 -p 5433 >nul 2>&1
if %errorlevel% neq 0 (
    echo       Starting PostgreSQL 18...
    del /f /q "C:\Program Files\PostgreSQL\18\data\postmaster.pid" 2>nul
    start "PostgreSQL 18" /MIN "C:\Program Files\PostgreSQL\18\bin\pg_ctl.exe" start -D "C:\Program Files\PostgreSQL\18\data" -w
    timeout /t 3 /nobreak >nul
    echo       PostgreSQL started.
) else (
    echo       PostgreSQL already running.
)

:: Start Canteen POS on port 8000
echo [2/3] Starting Canteen POS on http://127.0.0.1:8000 ...
start "Canteen POS - Port 8000" /D "%~dp0canteen_pos" php artisan serve --host=127.0.0.1 --port=8000

:: Start Inventory System on port 8001
echo [3/3] Starting Inventory System on http://127.0.0.1:8001 ...
start "Inventory System - Port 8001" /D "%~dp0Inventory" php artisan serve --host=127.0.0.1 --port=8001

:: Wait for servers to boot
echo.
echo Waiting for servers to start...
timeout /t 3 /nobreak >nul

:: Open the launcher page in the default browser
echo.
echo Opening System Launcher in your browser...
start "" "%~dp0OPEN_SYSTEMS.html"

echo.
echo ============================================================
echo   Both systems are now running!
echo.
echo   Canteen POS:       http://127.0.0.1:8000
echo   Inventory System:  http://127.0.0.1:8001
echo.
echo   Landing Page:      OPEN_SYSTEMS.html
echo.
echo   Press any key to stop all servers...
echo ============================================================
pause >nul

:: Cleanup - kill PHP servers
taskkill /FI "WindowTitle eq Canteen POS - Port 8000*" /F >nul 2>&1
taskkill /FI "WindowTitle eq Inventory System - Port 8001*" /F >nul 2>&1
echo Servers stopped.
