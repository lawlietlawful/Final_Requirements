<#
.SYNOPSIS
    Client Workstation Launcher for Inventory System
.DESCRIPTION
    Opens the Inventory System hosted on the Server PC (192.168.0.32:8001)
    Zero setup, PHP, or PostgreSQL installation required on this client PC.
#>

Write-Host "===============================================================================" -ForegroundColor Cyan
Write-Host "              ITEL-4A CENTRALIZED INVENTORY - CLIENT LAUNCHER" -ForegroundColor White
Write-Host "===============================================================================" -ForegroundColor Cyan
Write-Host ""
Write-Host " Target Server PC : 192.168.0.32" -ForegroundColor Gray
Write-Host " Inventory System : http://192.168.0.32:8001" -ForegroundColor Yellow
Write-Host " Canteen POS      : http://192.168.0.32:8000" -ForegroundColor Yellow
Write-Host ""
Write-Host " [NOTE] This Client PC does NOT require PostgreSQL, PHP, or Composer." -ForegroundColor Green
Write-Host "        The database and services run centrally on the Server PC." -ForegroundColor Green
Write-Host ""
Write-Host "===============================================================================" -ForegroundColor Cyan
Write-Host ""

Write-Host "Testing network connection to Server PC (192.168.0.32)..." -ForegroundColor Gray
$pingTest = Test-Connection -ComputerName "192.168.0.32" -Count 1 -Quiet -ErrorAction SilentlyContinue

if ($pingTest) {
    Write-Host "[OK] Server PC is reachable on local network!" -ForegroundColor Green
} else {
    Write-Host "[WARNING] Could not reach 192.168.0.32 via ping. Opening browser anyway..." -ForegroundColor Yellow
}

Write-Host ""
Write-Host "Launching Inventory System (http://192.168.0.32:8001)..." -ForegroundColor White
Start-Process "http://192.168.0.32:8001"

$portalPath = Join-Path $PSScriptRoot "OPEN_SYSTEMS.html"
if (Test-Path $portalPath) {
    Write-Host "Launching Systems Portal..." -ForegroundColor White
    Start-Process $portalPath
}

Write-Host ""
Write-Host "Done! You can now log into the Inventory System on this PC." -ForegroundColor Green
Start-Sleep -Seconds 3
