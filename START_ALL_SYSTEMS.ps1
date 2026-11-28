# ============================================================
#   FINAL REQUIREMENTS - System Launcher (PowerShell)
#   Canteen POS (Port 8000) + Inventory (Port 8001)
# ============================================================

Write-Host ""
Write-Host "============================================================" -ForegroundColor Cyan
Write-Host "  FINAL REQUIREMENTS - Starting All Systems" -ForegroundColor Cyan
Write-Host "  Canteen POS (Port 8000) + Inventory (Port 8001)" -ForegroundColor Cyan
Write-Host "============================================================" -ForegroundColor Cyan
Write-Host ""

$ScriptDir = Split-Path -Parent $MyInvocation.MyCommand.Path

# 1. Check PHP
$phpCmd = Get-Command php -ErrorAction SilentlyContinue
if (-not $phpCmd) {
    $commonPhpPaths = @(
        "C:\php\php.exe",
        "C:\php-8.4*\php.exe",
        "C:\php-8.3*\php.exe",
        "C:\php-8.2*\php.exe",
        "C:\tools\php*\php.exe",
        "C:\xampp\php\php.exe",
        "C:\laragon\bin\php\php-8*\php.exe"
    )
    foreach ($path in $commonPhpPaths) {
        $found = Get-Item $path -ErrorAction SilentlyContinue | Select-Object -First 1
        if ($found) {
            $env:Path = "$($found.Directory.FullName);" + $env:Path
            $phpCmd = Get-Command php -ErrorAction SilentlyContinue
            break
        }
    }
}

if (-not $phpCmd) {
    Write-Host "  [ERROR] PHP is not found in PATH or standard directories!" -ForegroundColor Red
    Write-Host "  Please run .\SETUP.ps1 first to see installation instructions." -ForegroundColor Yellow
    Write-Host ""
    Read-Host "Press Enter to exit"
    exit 1
}

# 2. Check and start PostgreSQL if needed
Write-Host "[1/3] Checking PostgreSQL..." -ForegroundColor Yellow
$pgIsReady = $false
foreach ($ver in @(18, 17, 16, 15, 14)) {
    $pgReadyExe = "C:\Program Files\PostgreSQL\$ver\bin\pg_isready.exe"
    if (Test-Path $pgReadyExe) {
        & $pgReadyExe -h 127.0.0.1 -p 5433 2>&1 | Out-Null
        if ($LASTEXITCODE -eq 0) { $pgIsReady = $true; break }
        & $pgReadyExe -h 127.0.0.1 -p 5432 2>&1 | Out-Null
        if ($LASTEXITCODE -eq 0) { $pgIsReady = $true; break }
    }
}

if ($pgIsReady) {
    Write-Host "      PostgreSQL is already running." -ForegroundColor Green
} else {
    Write-Host "      Checking Windows Service 'postgresql'..." -ForegroundColor Gray
    $pgService = Get-Service -Name "*postgres*" -ErrorAction SilentlyContinue | Select-Object -First 1
    if ($pgService) {
        if ($pgService.Status -ne 'Running') {
            Write-Host "      Starting PostgreSQL service: $($pgService.Name)..." -ForegroundColor Yellow
            Start-Service $pgService.Name -ErrorAction SilentlyContinue
        }
    }
}

# 3. Start Canteen POS on port 8000
Write-Host "[2/3] Starting Canteen POS on http://127.0.0.1:8000 ..." -ForegroundColor Yellow
$canteenDir = Join-Path $ScriptDir "canteen_pos"
$canteenProcess = Start-Process -FilePath "php" -ArgumentList "artisan", "serve", "--host=127.0.0.1", "--port=8000" -WorkingDirectory $canteenDir -PassThru -WindowStyle Minimized

# 4. Start Inventory on port 8001
Write-Host "[3/3] Starting Inventory System on http://127.0.0.1:8001 ..." -ForegroundColor Yellow
$invDir = Join-Path $ScriptDir "Inventory"
$invProcess = Start-Process -FilePath "php" -ArgumentList "artisan", "serve", "--host=127.0.0.1", "--port=8001" -WorkingDirectory $invDir -PassThru -WindowStyle Minimized

# Wait for boot
Start-Sleep -Seconds 3

# Open Landing Page
$landingPage = Join-Path $ScriptDir "OPEN_SYSTEMS.html"
Write-Host ""
Write-Host "Opening System Launcher in your browser..." -ForegroundColor Cyan
if (Test-Path $landingPage) {
    Start-Process $landingPage
} else {
    Start-Process "http://127.0.0.1:8000"
    Start-Process "http://127.0.0.1:8001"
}

Write-Host ""
Write-Host "============================================================" -ForegroundColor Green
Write-Host "  Both systems are running!" -ForegroundColor Green
Write-Host ""
Write-Host "  Canteen POS:       http://127.0.0.1:8000" -ForegroundColor White
Write-Host "  Inventory System:  http://127.0.0.1:8001" -ForegroundColor White
Write-Host "  Landing Page:      OPEN_SYSTEMS.html" -ForegroundColor White
Write-Host ""
Write-Host "  Press Enter to STOP all servers..." -ForegroundColor Gray
Write-Host "============================================================" -ForegroundColor Green
Read-Host

# Clean up
if ($canteenProcess -and -not $canteenProcess.HasExited) {
    Stop-Process -Id $canteenProcess.Id -Force -ErrorAction SilentlyContinue
}
if ($invProcess -and -not $invProcess.HasExited) {
    Stop-Process -Id $invProcess.Id -Force -ErrorAction SilentlyContinue
}

Write-Host "Servers stopped." -ForegroundColor Yellow
Start-Sleep -Seconds 2
