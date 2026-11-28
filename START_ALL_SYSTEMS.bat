@echo off
chcp 65001 >nul 2>&1
title Final Requirements - System Launcher
color 0B
echo.
echo ============================================================
echo   FINAL REQUIREMENTS - Starting All Systems
echo   Canteen POS (Port 8000) + Inventory (Port 8001)
echo ============================================================
echo.

:: =========================================================
:: Check PHP first
:: =========================================================
where php >nul 2>&1
if %errorlevel% neq 0 (
    color 0C
    echo   [ERROR] PHP is not installed or not in PATH!
    echo   Please run SETUP.bat first for installation instructions.
    echo.
    pause
    exit /b 1
)

:: =========================================================
:: Make sure .env files exist
:: =========================================================
if not exist "%~dp0canteen_pos\.env" (
    if exist "%~dp0canteen_pos\.env.example" (
        copy "%~dp0canteen_pos\.env.example" "%~dp0canteen_pos\.env" >nul
        echo   Created canteen_pos\.env from .env.example
    )
)
if not exist "%~dp0Inventory\.env" (
    if exist "%~dp0Inventory\.env.example" (
        copy "%~dp0Inventory\.env.example" "%~dp0Inventory\.env" >nul
        echo   Created Inventory\.env from .env.example
    )
)

:: =========================================================
:: Start PostgreSQL if not already running
:: =========================================================
echo [1/4] Checking PostgreSQL...

set PG_RUNNING=0
set PG_PORT=5433

:: Check port 5433 first
set PGPASSWORD=qwerty123
where psql >nul 2>&1
if %errorlevel% equ 0 (
    psql -h 127.0.0.1 -p 5433 -U postgres -c "SELECT 1;" >nul 2>&1
    if %errorlevel% equ 0 (
        set PG_RUNNING=1
        set PG_PORT=5433
    )
)

:: If not on 5433, try 5432
if %PG_RUNNING% equ 0 (
    where psql >nul 2>&1
    if %errorlevel% equ 0 (
        psql -h 127.0.0.1 -p 5432 -U postgres -c "SELECT 1;" >nul 2>&1
        if %errorlevel% equ 0 (
            set PG_RUNNING=1
            set PG_PORT=5432
        )
    )
)

:: Try to find and start PostgreSQL from common install paths
if %PG_RUNNING% equ 0 (
    for %%v in (18 17 16 15 14) do (
        if exist "C:\Program Files\PostgreSQL\%%v\bin\pg_isready.exe" (
            "C:\Program Files\PostgreSQL\%%v\bin\pg_isready.exe" -h 127.0.0.1 -p 5433 >nul 2>&1
            if %errorlevel% equ 0 (
                set PG_RUNNING=1
                set PG_PORT=5433
            ) else (
                "C:\Program Files\PostgreSQL\%%v\bin\pg_isready.exe" -h 127.0.0.1 -p 5432 >nul 2>&1
                if %errorlevel% equ 0 (
                    set PG_RUNNING=1
                    set PG_PORT=5432
                )
            )
        )
    )
)

if %PG_RUNNING% equ 0 (
    echo       [!] PostgreSQL does not appear to be running.
    echo       Please start PostgreSQL first (check Windows Services).
    echo       The system needs PostgreSQL on port 5432 or 5433.
    echo.
    echo       Press any key to try starting servers anyway...
    pause >nul
) else (
    echo       PostgreSQL running on port %PG_PORT%.
)

:: =========================================================
:: Start Canteen POS on port 8000
:: =========================================================
echo [2/4] Starting Canteen POS on http://127.0.0.1:8000 ...
cd /D "%~dp0canteen_pos"
php artisan config:clear >nul 2>&1
start "Canteen POS - Port 8000" php artisan serve --host=127.0.0.1 --port=8000

:: =========================================================
:: Start Inventory System on port 8001
:: =========================================================
echo [3/4] Starting Inventory System on http://127.0.0.1:8001 ...
cd /D "%~dp0Inventory"
php artisan config:clear >nul 2>&1
start "Inventory System - Port 8001" php artisan serve --host=127.0.0.1 --port=8001

:: =========================================================
:: Wait for servers to boot
:: =========================================================
echo [4/4] Waiting for servers to start...
timeout /t 4 /nobreak >nul

:: Open the launcher page in the default browser
cd /D "%~dp0"
echo.
echo Opening System Launcher in your browser...
start "" "%~dp0OPEN_SYSTEMS.html"

echo.
color 0A
echo ============================================================
echo.
echo   Both systems are now running!
echo.
echo   Canteen POS:       http://127.0.0.1:8000
echo   Inventory System:  http://127.0.0.1:8001
echo.
echo   Landing Page:      OPEN_SYSTEMS.html (opened in browser)
echo.
echo   DO NOT CLOSE THIS WINDOW while using the systems.
echo   Press any key to STOP all servers...
echo.
echo ============================================================
pause >nul

:: Cleanup - kill PHP servers
taskkill /FI "WindowTitle eq Canteen POS - Port 8000*" /F >nul 2>&1
taskkill /FI "WindowTitle eq Inventory System - Port 8001*" /F >nul 2>&1
echo.
echo Servers stopped. You can close this window.
timeout /t 3 >nul
