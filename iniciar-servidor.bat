@echo off
title UXLab 360 - Servidor Local HCI
cd /d "%~dp0"
echo Iniciando servidor Laravel UXLab 360 en http://127.0.0.1:8000 ...
if exist "C:\php\php.exe" (
    "C:\php\php.exe" -d extension_dir="C:\php\ext" -d extension=php_pdo_sqlite.dll -d extension=php_sqlite3.dll -d extension=php_mbstring.dll -d extension=php_fileinfo.dll -d extension=php_openssl.dll -d extension=php_intl.dll artisan serve --host=127.0.0.1 --port=8000
) else (
    php artisan serve --host=127.0.0.1 --port=8000
)
pause
