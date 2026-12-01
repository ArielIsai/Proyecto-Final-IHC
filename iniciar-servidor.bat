@echo off
title UXLab 360 - Servidor Local HCI
cd /d "%~dp0public"
echo Iniciando servidor Laravel UXLab 360 en http://127.0.0.1:8000 ...
if exist "C:\php\php.exe" (
    "C:\php\php.exe" -d extension_dir="C:\php\ext" -d extension=php_pdo_sqlite.dll -d extension=php_sqlite3.dll -d extension=php_mbstring.dll -d extension=php_intl.dll -S 127.0.0.1:8000 "..\vendor\laravel\framework\src\Illuminate\Foundation\resources\server.php"
) else (
    cd /d "%~dp0"
    php artisan serve --host=127.0.0.1 --port=8000
)
pause
