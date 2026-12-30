# ==============================================================================
# Bus Pass Management System - XAMPP MySQL Startup & Verification Script
# ==============================================================================

$ErrorActionPreference = "Continue"

$MysqlBaseDir  = "D:\xampp\mysql"
$MysqldPath    = "$MysqlBaseDir\bin\mysqld.exe"
$MyIniPath     = "$MysqlBaseDir\bin\my.ini"
$PhpExePath    = "D:\xampp\php\php.exe"
if (-not (Test-Path $PhpExePath)) { $PhpExePath = "C:\laragon\bin\php\php-8.3.36-Win32-vs16-x64\php.exe" }
$ErrorLogPath  = "$MysqlBaseDir\data\mysql_error.log"
$ProjectDir    = "C:\Users\Niraj Pandey\.gemini\antigravity\scratch\bus-pass-system"
$Port          = 3307
$DbName        = "mu_bus_pass_db"
$DbUser        = "root"
$DbPass        = ""

Write-Host "========================================================" -ForegroundColor Cyan
Write-Host "  Bus Pass Management System - XAMPP MySQL (Port $Port) " -ForegroundColor Cyan
Write-Host "========================================================" -ForegroundColor Cyan

function Test-PortOpen {
    param([int]$CheckPort)
    $tcp = New-Object System.Net.Sockets.TcpClient
    try {
        $tcp.Connect("127.0.0.1", $CheckPort)
        $tcp.Close()
        return $true
    } catch {
        return $false
    }
}

function Test-DatabaseAuth {
    param([int]$CheckPort, [string]$Database, [string]$Username, [string]$Password)
    if (-not (Test-Path $PhpExePath)) { return $false }
    $phpCode = @"
try {
    `$pdo = new PDO('mysql:host=127.0.0.1;port=$CheckPort;dbname=$Database', '$Username', '$Password', [
        PDO::ATTR_TIMEOUT => 2,
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    `$pdo->query('SELECT 1');
    echo 'AUTH_OK';
} catch (Exception `$e) {
    echo 'AUTH_ERR:' . `$e->getMessage();
}
"@
    $res = & $PhpExePath -r $phpCode 2>&1
    return ($res -match "AUTH_OK")
}

function Get-XamppMysqlProcesses {
    return @(Get-Process mysqld -ErrorAction SilentlyContinue | Where-Object {
        $_.Path -and ($_.Path -like "*xampp*")
    })
}

Write-Host "`n[1/5] Detecting port status and existing processes..." -ForegroundColor Yellow
if (Test-PortOpen -CheckPort 3306) {
    Write-Host "  [INFO] Port 3306: In use by system service (MySQL80). Safely isolated from project." -ForegroundColor DarkGray
}

if (Test-DatabaseAuth -CheckPort $Port -Database $DbName -Username $DbUser -Password $DbPass) {
    Write-Host "  [OK] XAMPP MySQL is already running on port $Port and database '$DbName' is connected!" -ForegroundColor Green
    $alreadyReady = $true
} else {
    $alreadyReady = $false
}

if (-not $alreadyReady) {
    Write-Host "`n[2/5] Checking for existing XAMPP MySQL processes..." -ForegroundColor Yellow
    $xamppProcs = Get-XamppMysqlProcesses
    if ($xamppProcs.Count -gt 0) {
        Write-Host "  [WAIT] Found $($xamppProcs.Count) existing XAMPP MySQL process(es). Waiting for initialization..." -ForegroundColor Yellow
        $initialized = $false
        for ($w = 1; $w -le 8; $w++) {
            Start-Sleep -Seconds 1
            if (Test-DatabaseAuth -CheckPort $Port -Database $DbName -Username $DbUser -Password $DbPass) {
                $initialized = $true
                break
            }
        }
        if ($initialized) {
            $alreadyReady = $true
        } else {
            Write-Host "  [WARN] Existing XAMPP MySQL process is unresponsive. Cleaning up..." -ForegroundColor Yellow
            $xamppProcs | ForEach-Object { try { Stop-Process -Id $_.Id -Force -ErrorAction SilentlyContinue } catch {} }
            Start-Sleep -Seconds 2
        }
    }
}

if (-not $alreadyReady) {
    Write-Host "`n[3/5] Starting XAMPP MySQL Server on port $Port..." -ForegroundColor Yellow
    if (Test-PortOpen -CheckPort $Port) {
        Write-Host "  [ERROR] Port $Port is currently held by another process." -ForegroundColor Red
        exit 1
    }

    $startArgs = "--defaults-file=`"$MyIniPath`" --standalone"
    Start-Process -FilePath $MysqldPath `
        -ArgumentList $startArgs `
        -WorkingDirectory "D:\xampp" `
        -WindowStyle Hidden

    Write-Host "  [INFO] XAMPP mysqld.exe spawned. Waiting for initialization..." -ForegroundColor DarkCyan
    $authSuccess = $false
    for ($attempt = 1; $attempt -le 20; $attempt++) {
        Start-Sleep -Seconds 1
        if (Test-DatabaseAuth -CheckPort $Port -Database $DbName -Username $DbUser -Password $DbPass) {
            $authSuccess = $true
            break
        }
    }

    if (-not $authSuccess) {
        Write-Host "  [ERROR] XAMPP MySQL did not become ready on port $Port within 20 seconds." -ForegroundColor Red
        if (Test-Path $ErrorLogPath) {
            Get-Content -Path $ErrorLogPath -Tail 12 | ForEach-Object { Write-Host "  $_" -ForegroundColor DarkRed }
        }
        exit 1
    }
    Write-Host "  [SUCCESS] XAMPP MySQL initialized and ready on port $Port!" -ForegroundColor Green
}

Write-Host "`n[4/5] Verifying database tables in '$DbName'..." -ForegroundColor Yellow
$verifyCode = @"
try {
    `$pdo = new PDO('mysql:host=127.0.0.1;port=$Port;dbname=$DbName', '$DbUser', '$DbPass', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    `$tables = `$pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
    echo 'TABLES_COUNT:' . count(`$tables);
} catch (Exception `$e) {
    echo 'ERROR:' . `$e->getMessage();
}
"@
$tableRes = & $PhpExePath -r $verifyCode 2>&1
if ($tableRes -match "TABLES_COUNT:(\d+)") {
    Write-Host "  [OK] Database '$DbName' is accessible with $($matches[1]) verified tables." -ForegroundColor Green
} else {
    Write-Host "  [ERROR] Failed to query tables: $tableRes" -ForegroundColor Red
    exit 1
}

Write-Host "`n[5/5] Checking Laravel configuration..." -ForegroundColor Yellow
$cachedConfig = "$ProjectDir\bootstrap\cache\config.php"
if (Test-Path $cachedConfig) {
    & $PhpExePath "$ProjectDir\artisan" config:clear > $null 2>&1
    Write-Host "  [OK] Cleared stale Laravel config cache." -ForegroundColor Green
} else {
    Write-Host "  [OK] Laravel configuration ready." -ForegroundColor Green
}

Write-Host "`n========================================================" -ForegroundColor Cyan
Write-Host "  READY! XAMPP MySQL is active on port $Port ($DbName)" -ForegroundColor Green
Write-Host "  You can now run: php artisan serve" -ForegroundColor Green
Write-Host "========================================================`n" -ForegroundColor Cyan
exit 0
