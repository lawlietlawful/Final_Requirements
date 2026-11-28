@echo off
title Inventory System - Client Workstation Launcher
color 0B
cls

echo ===============================================================================
echo               ITEL-4A CENTRALIZED INVENTORY - CLIENT LAUNCHER
echo ===============================================================================
echo.
echo  Target Server PC : 192.168.0.32
echo  Inventory System : http://192.168.0.32:8001
echo  Canteen POS      : http://192.168.0.32:8000
echo.
echo  [NOTE] This Client PC does NOT require PostgreSQL, PHP, or Composer.
echo         The database and services run centrally on the Server PC.
echo.
echo ===============================================================================
echo.
echo Testing connection to Server PC (192.168.0.32)...
ping -n 1 192.168.0.32 >nul 2>&1
if %ERRORLEVEL% equ 0 (
    echo [OK] Server PC is reachable on local network!
) else (
    echo [WARNING] Could not ping 192.168.0.32 directly. Opening browser anyway...
)

echo.
echo Launching Inventory System in your default browser...
start http://192.168.0.32:8001

echo Launching Systems Portal...
start "" "%~dp0OPEN_SYSTEMS.html"

echo.
echo Done! Both tabs have been opened in your browser.
timeout /t 5 >nul
exit /b 0
