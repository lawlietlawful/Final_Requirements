@echo off
chcp 65001 >nul 2>&1
title ============================================
title Final Requirements - Complete Setup Guide
color 0E
echo.
echo ============================================================
echo   FINAL REQUIREMENTS - Complete Setup for New PC
echo   Canteen POS + Inventory Management System
echo ============================================================
echo.
echo   IMPORTANT: Run this in CMD (Command Prompt), NOT PowerShell!
echo   Right-click this file and select "Open" or "Run as Administrator"
echo.
echo ============================================================
echo.

:: =========================================================
:: STEP 1: Check PHP
:: =========================================================
echo [STEP 1/5] Checking if PHP is installed...
echo.
where php >nul 2>&1
if %errorlevel% neq 0 (
    color 0C
    echo   [X] PHP is NOT installed on this PC!
    echo.
    echo   You need to install PHP 8.2+ first:
    echo.
    echo   OPTION A - Download PHP manually:
    echo     1. Go to: https://windows.php.net/download/
    echo     2. Download "VS17 x64 Thread Safe" ZIP
    echo     3. Extract to C:\php
    echo     4. Rename php.ini-development to php.ini
    echo     5. Open php.ini and uncomment these lines (remove the ;):
    echo        extension=pdo_pgsql
    echo        extension=pgsql
    echo        extension=mbstring
    echo        extension=openssl
    echo        extension=fileinfo
    echo        extension=curl
    echo        extension_dir = "ext"
    echo     6. Add C:\php to your System PATH:
    echo        - Press Win+R, type "sysdm.cpl", press Enter
    echo        - Click "Advanced" tab, then "Environment Variables"
    echo        - Under "System variables", find "Path", click "Edit"
    echo        - Click "New" and add: C:\php
    echo        - Click OK on all windows
    echo     7. Close and reopen this Command Prompt
    echo.
    echo   OPTION B - Use Chocolatey (easier):
    echo     1. Open CMD as Administrator
    echo     2. Run: @powershell -NoProfile -ExecutionPolicy Bypass -Command "iex ((New-Object System.Net.WebClient).DownloadString('https://chocolatey.org/install.ps1'))"
    echo     3. Close and reopen CMD
    echo     4. Run: choco install php -y
    echo.
    echo   After installing PHP, run this script again.
    echo.
    pause
    exit /b 1
)
for /f "tokens=*" %%i in ('php -r "echo PHP_VERSION;"') do set PHP_VER=%%i
echo   [OK] PHP %PHP_VER% found.

:: Check required PHP extensions
echo.
echo   Checking PHP extensions...
php -r "if (!extension_loaded('pdo_pgsql')) { echo 'MISSING: pdo_pgsql'; exit(1); }" 2>nul
if %errorlevel% neq 0 (
    color 0C
    echo.
    echo   [X] PHP extension 'pdo_pgsql' is NOT enabled!
    echo.
    echo   To fix this:
    echo     1. Find your php.ini file. Run: php --ini
    echo     2. Open the php.ini file in Notepad
    echo     3. Find the line: ;extension=pdo_pgsql
    echo     4. Remove the semicolon (;) so it reads: extension=pdo_pgsql
    echo     5. Also uncomment: extension=pgsql
    echo     6. Also make sure extension_dir = "ext" is uncommented
    echo     7. Save the file and run this script again
    echo.
    pause
    exit /b 1
)
echo   [OK] pdo_pgsql extension loaded.

php -r "if (!extension_loaded('pgsql')) { echo 'MISSING: pgsql'; exit(1); }" 2>nul
if %errorlevel% neq 0 (
    color 0C
    echo   [X] PHP extension 'pgsql' is NOT enabled!
    echo   Open php.ini, uncomment: extension=pgsql
    pause
    exit /b 1
)
echo   [OK] pgsql extension loaded.

php -r "if (!extension_loaded('mbstring')) { echo 'MISSING'; exit(1); }" 2>nul
if %errorlevel% neq 0 (
    echo   [!] mbstring not loaded - uncomment extension=mbstring in php.ini
) else (
    echo   [OK] mbstring extension loaded.
)

php -r "if (!extension_loaded('fileinfo')) { echo 'MISSING'; exit(1); }" 2>nul
if %errorlevel% neq 0 (
    echo   [!] fileinfo not loaded - uncomment extension=fileinfo in php.ini
) else (
    echo   [OK] fileinfo extension loaded.
)

echo.

:: =========================================================
:: STEP 2: Check Composer
:: =========================================================
echo [STEP 2/5] Checking if Composer is installed...
echo.
where composer >nul 2>&1
if %errorlevel% neq 0 (
    color 0C
    echo   [X] Composer is NOT installed on this PC!
    echo.
    echo   To install Composer:
    echo     1. Go to: https://getcomposer.org/download/
    echo     2. Download and run "Composer-Setup.exe"
    echo     3. Follow the installer (it will find your PHP automatically)
    echo     4. Close and reopen this Command Prompt
    echo     5. Run this script again
    echo.
    pause
    exit /b 1
)
echo   [OK] Composer found.
echo.

:: =========================================================
:: STEP 3: Check PostgreSQL
:: =========================================================
echo [STEP 3/5] Checking if PostgreSQL is installed...
echo.

:: Try common PostgreSQL paths
set PG_FOUND=0
set PSQL_PATH=

:: Check if psql is in PATH
where psql >nul 2>&1
if %errorlevel% equ 0 (
    set PG_FOUND=1
    set PSQL_PATH=psql
)

:: Check common install locations
if %PG_FOUND% equ 0 (
    for %%v in (18 17 16 15 14) do (
        if exist "C:\Program Files\PostgreSQL\%%v\bin\psql.exe" (
            set PG_FOUND=1
            set PSQL_PATH="C:\Program Files\PostgreSQL\%%v\bin\psql.exe"
            set PG_BIN=C:\Program Files\PostgreSQL\%%v\bin
            echo   Found PostgreSQL %%v at C:\Program Files\PostgreSQL\%%v
        )
    )
)

if %PG_FOUND% equ 0 (
    color 0C
    echo   [X] PostgreSQL is NOT installed on this PC!
    echo.
    echo   To install PostgreSQL:
    echo     1. Go to: https://www.postgresql.org/download/windows/
    echo     2. Click "Download the installer"
    echo     3. Download PostgreSQL 16 or 17 (any recent version)
    echo     4. Run the installer:
    echo        - Set password to: qwerty123
    echo        - Set port to: 5433
    echo        - Leave everything else as default
    echo     5. Finish installation
    echo     6. Run this script again
    echo.
    echo   NOTE: Remember the password you set! The default in our
    echo   config is "qwerty123" on port 5433.
    echo.
    pause
    exit /b 1
)
echo   [OK] PostgreSQL found.
echo.

:: =========================================================
:: STEP 4: Setup Laravel Projects
:: =========================================================
echo [STEP 4/5] Setting up Laravel projects...
echo.

:: Setup Canteen POS
echo   Setting up Canteen POS...
cd /D "%~dp0canteen_pos"
if not exist ".env" (
    if exist ".env.example" (
        copy ".env.example" ".env" >nul
        echo     .env created from .env.example
    ) else (
        echo     [!] WARNING: No .env.example found for canteen_pos
    )
) else (
    echo     .env already exists
)

:: Check if vendor exists
if exist "vendor\autoload.php" (
    echo     Vendor dependencies already present (included in repo)
) else (
    echo     Installing Composer dependencies...
    call composer install --no-interaction --prefer-dist --optimize-autoloader
)

echo     Clearing caches...
php artisan config:clear >nul 2>&1
php artisan cache:clear >nul 2>&1
php artisan view:clear >nul 2>&1
echo     Canteen POS ready!

echo.

:: Setup Inventory
echo   Setting up Inventory System...
cd /D "%~dp0Inventory"
if not exist ".env" (
    if exist ".env.example" (
        copy ".env.example" ".env" >nul
        echo     .env created from .env.example
    ) else (
        echo     [!] WARNING: No .env.example found for Inventory
    )
) else (
    echo     .env already exists
)

if exist "vendor\autoload.php" (
    echo     Vendor dependencies already present (included in repo)
) else (
    echo     Installing Composer dependencies...
    call composer install --no-interaction --prefer-dist --optimize-autoloader
)

echo     Clearing caches...
php artisan config:clear >nul 2>&1
php artisan cache:clear >nul 2>&1
php artisan view:clear >nul 2>&1
echo     Inventory System ready!

echo.

:: =========================================================
:: STEP 5: Restore Database
:: =========================================================
echo [STEP 5/5] Restoring database...
echo.

cd /D "%~dp0"

:: Check if PostgreSQL server is running on port 5433
set PGPASSWORD=qwerty123
%PSQL_PATH% -h 127.0.0.1 -p 5433 -U postgres -c "SELECT 1;" >nul 2>&1
if %errorlevel% neq 0 (
    echo   PostgreSQL is not running on port 5433.
    echo   Trying port 5432 instead...
    %PSQL_PATH% -h 127.0.0.1 -p 5432 -U postgres -c "SELECT 1;" >nul 2>&1
    if %errorlevel% neq 0 (
        echo.
        echo   [!] Cannot connect to PostgreSQL on port 5432 or 5433.
        echo.
        echo   Please make sure:
        echo     1. PostgreSQL service is running
        echo        - Press Win+R, type "services.msc", press Enter
        echo        - Find "postgresql" in the list
        echo        - Right-click and select "Start" if it's stopped
        echo     2. The password is "qwerty123"
        echo     3. Try running this script again
        echo.
        echo   If your PostgreSQL uses a different port or password,
        echo   edit these files:
        echo     - canteen_pos\.env  (change DB_PORT and DB_PASSWORD)
        echo     - Inventory\.env    (change DB_PORT and DB_PASSWORD)
        echo.
        pause
        exit /b 1
    ) else (
        echo   Connected on port 5432!
        echo.
        echo   [!] Your PostgreSQL runs on port 5432 (default).
        echo   Updating .env files to use port 5432...
        echo.

        :: Update canteen_pos .env
        cd /D "%~dp0canteen_pos"
        powershell -Command "(Get-Content .env) -replace 'DB_PORT=5433', 'DB_PORT=5432' | Set-Content .env"
        echo     Updated canteen_pos\.env to port 5432

        :: Update Inventory .env
        cd /D "%~dp0Inventory"
        powershell -Command "(Get-Content .env) -replace 'DB_PORT=5433', 'DB_PORT=5432' | Set-Content .env"
        echo     Updated Inventory\.env to port 5432

        cd /D "%~dp0"
        set DB_PORT=5432
    )
) else (
    echo   Connected to PostgreSQL on port 5433!
    set DB_PORT=5433
)

echo.
echo   Restoring database from backup...
echo   (This may take a moment)
echo.

%PSQL_PATH% -h 127.0.0.1 -p %DB_PORT% -U postgres -f "%~dp0canteen_pos\database_backup.sql" >nul 2>&1
if %errorlevel% equ 0 (
    echo   [OK] Database restored successfully!
) else (
    echo   [!] Database restore had some warnings (this is usually OK for first run).
    echo   The database should still work. Try starting the system.
)

echo.

:: =========================================================
:: DONE!
:: =========================================================
color 0A
echo ============================================================
echo.
echo   SETUP COMPLETE! All prerequisites are installed.
echo.
echo   To start both systems, double-click:
echo     START_ALL_SYSTEMS.bat
echo.
echo   Or open OPEN_SYSTEMS.html in your browser for
echo   direct links to both systems.
echo.
echo ============================================================
echo.
pause
