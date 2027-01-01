<# 
.SYNOPSIS
    Post-install script untuk INLISLite v3.3
    Dijalankan otomatis oleh installer setelah file di-extract.
#>

$ErrorActionPreference = "Continue"
$logFile = "$PSScriptRoot\install.log"

function Log {
    param([string]$msg)
    $time = Get-Date -Format "yyyy-MM-dd HH:mm:ss"
    "$time  $msg" | Out-File -FilePath $logFile -Encoding utf8 -Append
    Write-Host "[$time] $msg"
}

$laragonDir = $PSScriptRoot
$appDir = "$laragonDir\www\inlislite33"
$publicDir = "$appDir\public"

# Cari mysql.exe (versi terbaru)
$mysqlExe = Get-ChildItem "$laragonDir\bin\mysql\*\bin\mysql.exe" | Sort-Object -Property DirectoryName -Descending | Select-Object -First 1 -ExpandProperty FullName
$sqlFile = "$appDir\app\Database\inlislite_v33.sql"

Log "=== INLISLite v3.3 Post-Install ==="
Log "Laragon dir : $laragonDir"
Log "App dir     : $appDir"
Log "MySQL exe   : $mysqlExe"

# ─── Step 1: Buat .env ───
$envFile = "$appDir\.env"
if (-not (Test-Path $envFile)) {
    Log "Membuat .env dari template..."
    Copy-Item "$PSScriptRoot\env-template.txt" $envFile -Force
    # Ganti baseURL ke localhost:8000
    $content = Get-Content $envFile -Raw
    $content = $content -replace "app\.baseURL = 'http://localhost/'", "app.baseURL = 'http://localhost:8000/'"
    $content = $content -replace "app\.siteURL = 'http://localhost/'", "app.siteURL = 'http://localhost:8000/'"
    Set-Content $envFile $content -NoNewline
    Log ".env dibuat."
} else {
    Log ".env sudah ada, dilewati."
}

# ─── Step 2: Buat Apache Virtual Host ───
$vhostDir = "$laragonDir\etc\apache2\sites-enabled"
$vhostFile = "$vhostDir\inlislite33.conf"
if (Test-Path $vhostDir -and -not (Test-Path $vhostFile)) {
    Log "Membuat Apache virtual host..."
    $vhostContent = @"
<VirtualHost *:8000>
    DocumentRoot "$([string]$publicDir -replace '\\', '/')"
    ServerName localhost

    <Directory "$([string]$publicDir -replace '\\', '/')">
        AllowOverride All
        Options Indexes FollowSymLinks
        Require all granted
    </Directory>
</VirtualHost>
"@
    Set-Content $vhostFile $vhostContent -Force
    Log "Vhost dibuat: $vhostFile"
} else {
    Log "Vhost sudah ada atau folder tidak ditemukan."
}

# ─── Step 3: Start MySQL ───
Log "Menyalakan MySQL..."
$laragonExe = "$laragonDir\laragon.exe"
if (Test-Path $laragonExe) {
    Start-Process -FilePath $laragonExe -WindowStyle Hidden
    Start-Sleep -Seconds 5
}

# Tunggu MySQL benar-benar siap
$timeout = 45
$mysqlReady = $false
if ($mysqlExe) {
    for ($i = 0; $i -lt $timeout; $i++) {
        try {
            $result = & $mysqlExe -u root -e "SELECT 1" 2>&1
            if ($LASTEXITCODE -eq 0) { $mysqlReady = $true; break }
        } catch {}
        Start-Sleep -Seconds 1
    }
}

if (-not $mysqlReady) {
    Log "MySQL belum siap dalam $timeout dtk. Database akan diimport saat pertama kali start.bat dijalankan."
}

# ─── Step 4: Import Database ───
if ($mysqlReady -and $mysqlExe -and (Test-Path $sqlFile)) {
    Log "Mengimport database inlislite_v33..."
    
    $check = & $mysqlExe -u root -e "SELECT COUNT(*) FROM information_schema.SCHEMATA WHERE SCHEMA_NAME='inlislite_v33'" 2>$null | Out-String
    if ($check -match "1") {
        Log "Database sudah ada, dilewati."
    } else {
        Log "Membuat database inlislite_v33..."
        & $mysqlExe -u root -e "CREATE DATABASE IF NOT EXISTS inlislite_v33 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci" 2>&1 | Out-Null
        
        Log "Import SQL (${sqlFile})..."
        $proc = Start-Process -FilePath $mysqlExe -ArgumentList "-u root inlislite_v33" -RedirectStandardInput $sqlFile -NoNewWindow -Wait -PassThru
        if ($proc.ExitCode -eq 0) {
            Log "Import database BERHASIL."
        } else {
            Log "Import database GAGAL (kode: $($proc.ExitCode))."
            Log "Jalankan manual: `"$mysqlExe`" -u root inlislite_v33 < `"$sqlFile`""
        }
    }
} else {
    Log "MySQL tidak siap, import database dilewati."
}

# ─── Step 5: Buat Shortcut Desktop ───
$shortcutPath = "$([Environment]::GetFolderPath('Desktop'))\INLISLite v3.3.lnk"
$startBat = "$laragonDir\start.bat"
if (Test-Path $startBat) {
    Log "Membuat shortcut desktop..."
    try {
        $WScriptShell = New-Object -ComObject WScript.Shell
        $shortcut = $WScriptShell.CreateShortcut($shortcutPath)
        $shortcut.TargetPath = $startBat
        $shortcut.WorkingDirectory = $laragonDir
        $shortcut.Description = "INLISLite v3.3 - Aplikasi Perpustakaan Digital"
        $shortcut.IconLocation = "$laragonDir\laragon.exe, 0"
        $shortcut.Save()
        Log "Shortcut: $shortcutPath"
    } catch {
        Log "Gagal buat shortcut: $_"
    }
} else {
    Log "start.bat tidak ditemukan."
}

# ─── Step 6: Matikan MySQL (biar start.bat yang handle nanti) ───
if ($mysqlReady) {
    Log "Matikan MySQL (akan dinyalakan ulang oleh start.bat)..."
    & $mysqlExe -u root -e "SHUTDOWN" 2>$null
    Start-Sleep -Seconds 2
}

# ─── Selesai ───
Log "=== INSTALLASI SELESAI ==="
Write-Host ""
Write-Host "=============================="
Write-Host "  INLISLite v3.3 SIAP DIGUNAKAN"
Write-Host "=============================="
Write-Host ""
Write-Host "Klik shortcut 'INLISLite v3.3' di Desktop"
Write-Host "Atau jalankan: $startBat"
Write-Host ""
Write-Host "Login:"
Write-Host "  Username: admin"
Write-Host "  Password: P@ssw0rd"
Write-Host ""
Write-Host "Log: $logFile"
Write-Host ""
