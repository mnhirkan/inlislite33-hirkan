@echo off
cd /d "%~dp0"
title INLISLite v3.3

echo ==============================
echo   INLISLite v3.3
echo ==============================
echo.

:: --- Cari lokasi MySQL ---
for /d %%d in ("bin\mysql\*") do set MYSQL="%%~fd\bin\mysql.exe"
if not exist %MYSQL% (
    echo [ERROR] MySQL tidak ditemukan di folder bin\mysql
    pause
    exit /b 1
)

:: --- Jalankan Laragon (jika belum jalan) ---
netstat -an | find ":3306 " >nul 2>&1
if errorlevel 1 (
    echo [1/4] Menyalakan MySQL...
    start "" /B laragon.exe
    :cek_mysql
    netstat -an | find ":3306 " >nul 2>&1
    if errorlevel 1 (
        timeout /t 2 /nobreak >nul
        goto cek_mysql
    )
    echo   MySQL siap.
)

:: --- Setup pertama (hanya SEKALI, jika .env belum ada) ---
if not exist "www\inlislite33\.env" (
    echo [2/4] Persiapan pertama kali...

    :: Buat .env
    echo   - Membuat file .env
    copy "env-template.txt" "www\inlislite33\.env" >nul

    :: Buat virtual host Apache
    if not exist "etc\apache2\sites-enabled\inlislite33.conf" (
        echo   - Membuat virtual host Apache
        set VHOST_FILE=etc\apache2\sites-enabled\inlislite33.conf
        >%VHOST_FILE% echo ^<VirtualHost *:80^>
        >>%VHOST_FILE% echo     DocumentRoot "%~dp0www\inlislite33\public"
        >>%VHOST_FILE% echo     ServerName localhost
        >>%VHOST_FILE% echo     ^<Directory "%~dp0www\inlislite33\public"^>
        >>%VHOST_FILE% echo         AllowOverride All
        >>%VHOST_FILE% echo         Options Indexes FollowSymLinks
        >>%VHOST_FILE% echo         Require all granted
        >>%VHOST_FILE% echo     ^</Directory^>
        >>%VHOST_FILE% echo ^</VirtualHost^>
    )

    :: Import database
    echo   - Mengimport database inlislite_v33
    %MYSQL% -u root -e "CREATE DATABASE IF NOT EXISTS inlislite_v33 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
    %MYSQL% -u root --default-character-set=utf8mb4 inlislite_v33 < "www\inlislite33\app\Database\inlislite_v33.sql"
    echo   Database siap.

    echo Persiapan selesai.
) else (
    echo [2/4] Persiapan sudah pernah dilakukan.
)

:: --- Tunggu Apache ---
echo [3/4] Menyalakan Apache...
netstat -an | find ":80 " >nul 2>&1
if errorlevel 1 (
    :cek_apache
    netstat -an | find ":80 " >nul 2>&1
    if errorlevel 1 (
        timeout /t 2 /nobreak >nul
        goto cek_apache
    )
)
echo   Apache siap.

:: --- Buka browser ---
echo [4/4] Membuka browser...
start "" http://localhost/inlislite33/public/

echo.
echo ==============================
echo   SIAP DIGUNAKAN
echo ==============================
echo.
echo Buka: http://localhost/inlislite33/public/
echo Login: admin / P@ssw0rd
echo.
echo Jendela ini akan otomatis tertutup.
timeout /t 10 /nobreak >nul
