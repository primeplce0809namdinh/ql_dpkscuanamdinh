@echo off
setlocal enabledelayedexpansion
cd /d "%~dp0"

set "PHP_BIN=C:\laragon\bin\php\php-8.3.33-Win32-vs16-x64\php.exe"
if not exist "%PHP_BIN%" (
    for /d %%D in ("C:\laragon\bin\php\*") do (
        if exist "%%D\php.exe" set "PHP_BIN=%%D\php.exe"
    )
)
if not exist "%PHP_BIN%" set "PHP_BIN=php"

cls
echo =====================================================================
echo    DANG TAI ANH KHACH SAN (700 DATA) VE MAY TINH...
echo    Thu muc luu: %~dp0crawled_images
echo    PHP: %PHP_BIN%
echo =====================================================================
echo.

"%PHP_BIN%" download_crawled_images.php

echo.
echo =====================================================================
echo    DA HOAN TAT! Ban hay vao thu muc [crawled_images] de xem anh.
echo =====================================================================
echo.
pause
