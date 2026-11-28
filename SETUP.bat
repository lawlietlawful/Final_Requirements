@echo off
title Final Requirements - One-Click Setup
color 0A
echo.
echo ============================================================
echo   FINAL REQUIREMENTS - Automated Setup
echo   Canteen POS + Inventory Management System
echo ============================================================
echo.
echo [1/6] Checking PHP...
php -v >nul 2>&1
if %errorlevel% neq 0 (
    color 0C
    echo [ERROR] PHP is not installed or not in PATH.
    echo Please install PHP 8.2+ and add it to your system PATH.
    echo Download: https://windows.php.net/download/
    pause
    exit /b 1
)
echo       PHP found.

echo [2/6] Checking Composer...
composer --version >nul 2>&1
if %errorlevel% neq 0 (
    color 0C
    echo [ERROR] Composer is not installed or not in PATH.
    echo Please install Composer: https://getcomposer.org/download/
    pause
    exit /b 1
)
echo       Composer found.

echo [3/6] Setting up Canteen POS...
cd /D "%~dp0canteen_pos"
if not exist ".env" (
    copy ".env.example" ".env" >nul
    echo       .env created from .env.example
) else (
    echo       .env already exists
)
echo       Installing Composer dependencies (this may take a few minutes)...
call composer install --no-interaction --prefer-dist --optimize-autoloader
echo       Canteen POS dependencies installed.

echo [4/6] Setting up Inventory System...
cd /D "%~dp0Inventory"
if not exist ".env" (
    copy ".env.example" ".env" >nul
    echo       .env created from .env.example
) else (
    echo       .env already exists
)
echo       Installing Composer dependencies...
call composer install --no-interaction --prefer-dist --optimize-autoloader
echo       Inventory System dependencies installed.

echo [5/6] Restoring Database...
cd /D "%~dp0"
echo.
echo   NOTE: You need PostgreSQL installed with a server running on port 5433.
echo   The database backup file is at: canteen_pos\database_backup.sql
echo.
echo   To restore the database manually, run:
echo     psql -h 127.0.0.1 -p 5433 -U postgres -f canteen_pos\database_backup.sql
echo.

echo [6/6] Setup Complete!
echo.
echo ============================================================
echo   Setup finished successfully!
echo.
echo   To start both systems, run: START_ALL_SYSTEMS.bat
echo   Or use the launcher:       OPEN_SYSTEMS.html
echo ============================================================
echo.
pause
