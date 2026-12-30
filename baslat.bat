@echo off
chcp 65001 >nul
title Zeoma Express - Tek Tikla Baslatici (XAMPP + phpMyAdmin)
cd /d "%~dp0"

echo ==============================================================
echo   Zeoma Express - Akilli Kargo Takip Sistemi (PHP + MySQL)
echo   Not: WampServer ile cakismamasi icin XAMPP oncelikli calisir.
echo ==============================================================
echo.

if exist "C:\xampp\htdocs" (
    REM 1. Sadece ZeomaExpress klasorunu C:\xampp\htdocs\ZeomaExpress icine esitle (Diger hicbir projeye dokunmaz!)
    if not exist "C:\xampp\htdocs\ZeomaExpress" mkdir "C:\xampp\htdocs\ZeomaExpress"
    xcopy "%~dp0index.html" "C:\xampp\htdocs\ZeomaExpress\" /Y /Q >nul
    xcopy "%~dp0db.php" "C:\xampp\htdocs\ZeomaExpress\" /Y /Q >nul
    xcopy "%~dp0api.php" "C:\xampp\htdocs\ZeomaExpress\" /Y /Q >nul
    xcopy "%~dp0kurulum.php" "C:\xampp\htdocs\ZeomaExpress\" /Y /Q >nul
    xcopy "%~dp0veritabani.sql" "C:\xampp\htdocs\ZeomaExpress\" /Y /Q >nul
    xcopy "%~dp0OKU_BENI.txt" "C:\xampp\htdocs\ZeomaExpress\" /Y /Q >nul

    REM 2. XAMPP MySQL (Port 3306) kapaliysa baslat
    netstat -ano | findstr /R ":3306 .*LISTENING" >nul 2>nul
    if errorlevel 1 (
        echo [BILGI] XAMPP MySQL servisi baslatiliyor...
        if exist "C:\xampp\mysql\bin\mysqld.exe" (
            start "" /B "C:\xampp\mysql\bin\mysqld.exe" --defaults-file="C:\xampp\mysql\bin\my.ini"
            timeout /t 3 /nobreak >nul
        )
    )

    REM 3. XAMPP Apache (Port 80) kapaliysa baslat
    netstat -ano | findstr /R ":80 .*LISTENING" >nul 2>nul
    if errorlevel 1 (
        echo [BILGI] XAMPP Apache servisi baslatiliyor...
        if exist "C:\xampp\apache\bin\httpd.exe" (
            start "" /B "C:\xampp\apache\bin\httpd.exe" -d "C:/xampp/apache"
            timeout /t 2 /nobreak >nul
        )
    )

    echo [OK] Zeoma Express : http://localhost/ZeomaExpress/
    echo [OK] phpMyAdmin    : http://localhost/phpmyadmin/index.php?route=/database/structure^&db=zeoma_express
    echo.
    start "" "http://localhost/ZeomaExpress/"
    start "" "http://localhost/phpmyadmin/index.php?route=/database/structure&db=zeoma_express"
    exit /b 0
)

REM XAMPP olmayan baska bir bilgisayarda acilirsa yerlesik PHP sunucusu ile calistir
set "PHP_EXE="
for /d %%D in ("C:\wamp64\bin\php\php8*") do (
    if "%PHP_EXE%"=="" (
        if exist "%%~fD\php.exe" (
            "%%~fD\php.exe" -m 2>nul | findstr /I "pdo_mysql" >nul 2>nul
            if not errorlevel 1 set "PHP_EXE=%%~fD\php.exe"
        )
    )
)
if "%PHP_EXE%"=="" (
    where php >nul 2>nul
    if not errorlevel 1 set "PHP_EXE=php"
)

if "%PHP_EXE%"=="" (
    echo [HATA] XAMPP veya PHP bulunamadi!
    pause
    exit /b 1
)

start "" "http://localhost:8080"
"%PHP_EXE%" -S localhost:8080
pause
