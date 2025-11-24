@echo off
chcp 65001 >nul

REM Check for admin rights
net session >nul 2>&1
if %errorLevel% neq 0 (
    echo ═══════════════════════════════════════════════════
    echo   MEMERLUKAN HAK ADMINISTRATOR
    echo ═══════════════════════════════════════════════════
    echo.
    echo Script ini memerlukan hak administrator untuk
    echo mengubah setting Windows Firewall.
    echo.
    echo Cara menjalankan:
    echo 1. Klik kanan pada setup-firewall.bat
    echo 2. Pilih "Run as administrator"
    echo.
    pause
    exit /b 1
)

cls

echo ═══════════════════════════════════════════════════
echo     Photo Sharing - Setup Windows Firewall
echo ═══════════════════════════════════════════════════
echo.

echo [INFO] Membuka port untuk akses dari jaringan lokal...
echo.

REM Delete existing rules if any
netsh advfirewall firewall delete rule name="Docker Photo Sharing - Web" >nul 2>&1
netsh advfirewall firewall delete rule name="Docker Photo Sharing - phpMyAdmin" >nul 2>&1

REM Add new firewall rules
echo [1/2] Membuka port 80 (Website)...
netsh advfirewall firewall add rule name="Docker Photo Sharing - Web" dir=in action=allow protocol=TCP localport=80 profile=private,public

if errorlevel 1 (
    echo [ERROR] Gagal membuka port 80
) else (
    echo [OK] Port 80 berhasil dibuka
)

echo.
echo [2/2] Membuka port 8080 (phpMyAdmin)...
netsh advfirewall firewall add rule name="Docker Photo Sharing - phpMyAdmin" dir=in action=allow protocol=TCP localport=8080 profile=private,public

if errorlevel 1 (
    echo [ERROR] Gagal membuka port 8080
) else (
    echo [OK] Port 8080 berhasil dibuka
)

echo.
echo ═══════════════════════════════════════════════════
echo   Setup Firewall Selesai!
echo ═══════════════════════════════════════════════════
echo.
echo Sekarang website bisa diakses dari perangkat lain
echo di jaringan yang sama.
echo.
echo Langkah selanjutnya:
echo 1. Jalankan get-ip.bat untuk melihat IP Address
echo 2. Akses dari HP/laptop lain: http://[IP_ADDRESS]
echo.
echo Untuk menghapus firewall rules ini:
echo   netsh advfirewall firewall delete rule name="Docker Photo Sharing - Web"
echo   netsh advfirewall firewall delete rule name="Docker Photo Sharing - phpMyAdmin"
echo.
pause