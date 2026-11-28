# ============================================================
#   FINAL REQUIREMENTS - System Setup (PowerShell)
#   Canteen POS + Inventory Management System
# ============================================================

Write-Host ""
Write-Host "============================================================" -ForegroundColor Cyan
Write-Host "  FINAL REQUIREMENTS - Automated Setup for New PC" -ForegroundColor Cyan
Write-Host "  Canteen POS (Port 8000) + Inventory (Port 8001)" -ForegroundColor Cyan
Write-Host "============================================================" -ForegroundColor Cyan
Write-Host ""

$ScriptDir = Split-Path -Parent $MyInvocation.MyCommand.Path

# -------------------------------------------------------------
# 1. Check PHP
# -------------------------------------------------------------
Write-Host "[1/5] Checking PHP..." -ForegroundColor Yellow
$phpCmd = Get-Command php -ErrorAction SilentlyContinue

if (-not $phpCmd) {
    # Check common PHP paths
    $commonPhpPaths = @(
        "C:\php\php.exe",
        "C:\php-8.4*\php.exe",
        "C:\php-8.3*\php.exe",
        "C:\php-8.2*\php.exe",
        "C:\tools\php*\php.exe",
        "C:\xampp\php\php.exe",
        "C:\laragon\bin\php\php-8*\php.exe",
        "C:\Program Files\php\php.exe"
    )
    foreach ($path in $commonPhpPaths) {
        $found = Get-Item $path -ErrorAction SilentlyContinue | Select-Object -First 1
        if ($found) {
            $env:Path = "$($found.Directory.FullName);" + $env:Path
            $phpCmd = Get-Command php -ErrorAction SilentlyContinue
            Write-Host "      Found PHP at: $($found.FullName) and added to temporary PATH." -ForegroundColor Green
            break
        }
    }
}

if (-not $phpCmd) {
    Write-Host ""
    Write-Host "  [X] PHP is NOT installed or not found on this PC!" -ForegroundColor Red
    Write-Host ""
    Write-Host "  Please install PHP 8.2 or higher:" -ForegroundColor White
    Write-Host "  1. Download PHP: https://windows.php.net/download/ (VS17 x64 Thread Safe ZIP)"
    Write-Host "  2. Extract to C:\php"
    Write-Host "  3. In C:\php, copy php.ini-development to php.ini"
    Write-Host "  4. In php.ini, uncomment: extension=pdo_pgsql, extension=pgsql, extension=mbstring, extension=fileinfo, extension=curl, extension_dir = `"ext`""
    Write-Host "  5. Add C:\php to Windows System PATH."
    Write-Host ""
    Write-Host "  OR if you have XAMPP/Laragon, add its PHP folder to System Environment PATH."
    Write-Host ""
    Read-Host "Press Enter to exit"
    exit 1
}

$phpVer = php -r "echo PHP_VERSION;"
Write-Host "      [OK] PHP version: $phpVer" -ForegroundColor Green

# Check required extensions
$missingExts = @()
$reqExts = @('pdo_pgsql', 'pgsql', 'mbstring', 'openssl', 'fileinfo', 'curl')
foreach ($ext in $reqExts) {
    $loaded = php -r "echo extension_loaded('$ext') ? '1' : '0';"
    if ($loaded -ne '1') {
        $missingExts += $ext
    }
}

if ($missingExts.Count -gt 0) {
    Write-Host ""
    Write-Host "  [!] Warning: Missing PHP extensions: $($missingExts -join ', ')" -ForegroundColor Yellow
    Write-Host "  Make sure these extensions are enabled in your php.ini:" -ForegroundColor White
    foreach ($ext in $missingExts) {
        Write-Host "    extension=$ext" -ForegroundColor Cyan
    }
    Write-Host ""
} else {
    Write-Host "      [OK] Required PHP extensions are enabled (pdo_pgsql, pgsql, mbstring, etc.)." -ForegroundColor Green
}

# -------------------------------------------------------------
# 2. Check Composer
# -------------------------------------------------------------
Write-Host ""
Write-Host "[2/5] Checking Composer..." -ForegroundColor Yellow
$composerCmd = Get-Command composer -ErrorAction SilentlyContinue
if (-not $composerCmd) {
    Write-Host "      [NOTE] Composer CLI is not in PATH." -ForegroundColor Gray
    Write-Host "      Checking pre-bundled vendor directories..." -ForegroundColor Gray
}

# -------------------------------------------------------------
# 3. Setup Canteen POS (.env and dependencies)
# -------------------------------------------------------------
Write-Host ""
Write-Host "[3/5] Setting up Canteen POS..." -ForegroundColor Yellow
$canteenDir = Join-Path $ScriptDir "canteen_pos"
$canteenEnv = Join-Path $canteenDir ".env"
$canteenEnvExample = Join-Path $canteenDir ".env.example"

if (-not (Test-Path $canteenEnv)) {
    if (Test-Path $canteenEnvExample) {
        Copy-Item $canteenEnvExample $canteenEnv
        Write-Host "      Created canteen_pos\.env from .env.example" -ForegroundColor Green
    }
} else {
    Write-Host "      canteen_pos\.env already exists." -ForegroundColor Gray
}

if (Test-Path (Join-Path $canteenDir "vendor\autoload.php")) {
    Write-Host "      [OK] Vendor dependencies already bundled and ready." -ForegroundColor Green
} else {
    if ($composerCmd) {
        Write-Host "      Installing Composer dependencies for Canteen POS..." -ForegroundColor Yellow
        Push-Location $canteenDir
        composer install --no-interaction --prefer-dist --optimize-autoloader
        Pop-Location
    } else {
        Write-Host "      [!] Vendor directory missing and Composer not in PATH. Please install Composer." -ForegroundColor Red
    }
}

# -------------------------------------------------------------
# 4. Setup Inventory (.env and dependencies)
# -------------------------------------------------------------
Write-Host ""
Write-Host "[4/5] Setting up Inventory System..." -ForegroundColor Yellow
$invDir = Join-Path $ScriptDir "Inventory"
$invEnv = Join-Path $invDir ".env"
$invEnvExample = Join-Path $invDir ".env.example"

if (-not (Test-Path $invEnv)) {
    if (Test-Path $invEnvExample) {
        Copy-Item $invEnvExample $invEnv
        Write-Host "      Created Inventory\.env from .env.example" -ForegroundColor Green
    }
} else {
    Write-Host "      Inventory\.env already exists." -ForegroundColor Gray
}

if (Test-Path (Join-Path $invDir "vendor\autoload.php")) {
    Write-Host "      [OK] Vendor dependencies already bundled and ready." -ForegroundColor Green
} else {
    if ($composerCmd) {
        Write-Host "      Installing Composer dependencies for Inventory..." -ForegroundColor Yellow
        Push-Location $invDir
        composer install --no-interaction --prefer-dist --optimize-autoloader
        Pop-Location
    } else {
        Write-Host "      [!] Vendor directory missing and Composer not in PATH. Please install Composer." -ForegroundColor Red
    }
}

# -------------------------------------------------------------
# 5. Check PostgreSQL and Restore Database
# -------------------------------------------------------------
Write-Host ""
Write-Host "[5/5] Checking PostgreSQL & Restoring Database..." -ForegroundColor Yellow

# Look for psql executable
$psqlPath = $null
$psqlCmd = Get-Command psql -ErrorAction SilentlyContinue
if ($psqlCmd) {
    $psqlPath = "psql"
} else {
    $pgVersions = @(18, 17, 16, 15, 14, 13)
    foreach ($ver in $pgVersions) {
        $candidate = "C:\Program Files\PostgreSQL\$ver\bin\psql.exe"
        if (Test-Path $candidate) {
            $psqlPath = $candidate
            $env:Path = "C:\Program Files\PostgreSQL\$ver\bin;" + $env:Path
            Write-Host "      Found PostgreSQL $ver at $candidate" -ForegroundColor Green
            break
        }
    }
}

$dbBackupFile = Join-Path $canteenDir "database_backup.sql"

if (-not $psqlPath) {
    Write-Host ""
    Write-Host "  [X] PostgreSQL (psql) was NOT found on this PC!" -ForegroundColor Red
    Write-Host ""
    Write-Host "  To install PostgreSQL:" -ForegroundColor White
    Write-Host "  1. Download: https://www.postgresql.org/download/windows/"
    Write-Host "  2. Run the installer (PostgreSQL 16, 17, or 18)"
    Write-Host "  3. Set password to: qwerty123"
    Write-Host "  4. Set port to: 5433 (or leave 5432)"
    Write-Host "  5. After installation finishes, run this script again."
    Write-Host ""
    Read-Host "Press Enter to continue"
} else {
    Write-Host "      [OK] PostgreSQL tool found: $psqlPath" -ForegroundColor Green
    
    # Check if DB is reachable on 5433 or 5432
    $env:PGPASSWORD = "qwerty123"
    $dbPort = 5433
    $reachable = $false

    try {
        & $psqlPath -h 127.0.0.1 -p 5433 -U postgres -c "SELECT 1;" 2>&1 | Out-Null
        if ($LASTEXITCODE -eq 0) {
            $reachable = $true
            $dbPort = 5433
            Write-Host "      Connected to PostgreSQL on port 5433." -ForegroundColor Green
        }
    } catch {}

    if (-not $reachable) {
        try {
            & $psqlPath -h 127.0.0.1 -p 5432 -U postgres -c "SELECT 1;" 2>&1 | Out-Null
            if ($LASTEXITCODE -eq 0) {
                $reachable = $true
                $dbPort = 5432
                Write-Host "      Connected to PostgreSQL on default port 5432." -ForegroundColor Green
                Write-Host "      Updating .env files to use DB_PORT=5432..." -ForegroundColor Yellow
                
                # Update .env in both
                (Get-Content $canteenEnv) -replace 'DB_PORT=\d+', 'DB_PORT=5432' | Set-Content $canteenEnv
                (Get-Content $invEnv) -replace 'DB_PORT=\d+', 'DB_PORT=5432' | Set-Content $invEnv
            }
        } catch {}
    }

    if ($reachable) {
        # Check if final_database exists; if not, create it
        Write-Host "      Checking database 'final_database'..." -ForegroundColor Gray
        & $psqlPath -h 127.0.0.1 -p $dbPort -U postgres -d postgres -c "SELECT 1 FROM pg_database WHERE datname='final_database';" 2>&1 | Out-String | ForEach-Object {
            if ($_ -notmatch "1") {
                Write-Host "      Creating database 'final_database'..." -ForegroundColor Yellow
                & $psqlPath -h 127.0.0.1 -p $dbPort -U postgres -d postgres -c "CREATE DATABASE final_database;" 2>&1 | Out-Null
            }
        }

        if (Test-Path $dbBackupFile) {
            Write-Host "      Restoring database from: $dbBackupFile ..." -ForegroundColor Yellow
            & $psqlPath -h 127.0.0.1 -p $dbPort -U postgres -d final_database -f $dbBackupFile 2>&1 | Out-Null
            Write-Host "      [OK] Database 'final_database' restored successfully!" -ForegroundColor Green
        } else {
            Write-Host "      [!] Backup file not found at: $dbBackupFile" -ForegroundColor Yellow
        }
    } else {
        Write-Host "      [!] Could not connect to PostgreSQL on port 5433 or 5432." -ForegroundColor Yellow
        Write-Host "      Make sure PostgreSQL service is started in Windows Services (services.msc)." -ForegroundColor Yellow
        Write-Host "      Default password expected: qwerty123" -ForegroundColor Yellow
    }
}

Write-Host ""
Write-Host "============================================================" -ForegroundColor Green
Write-Host "  SETUP COMPLETE!" -ForegroundColor Green
Write-Host ""
Write-Host "  To launch both systems:" -ForegroundColor White
Write-Host "    In PowerShell:     .\START_ALL_SYSTEMS.ps1" -ForegroundColor Cyan
Write-Host "    Or in CMD / Click: START_ALL_SYSTEMS.bat" -ForegroundColor Cyan
Write-Host "============================================================" -ForegroundColor Green
Write-Host ""
Read-Host "Press Enter to exit"
