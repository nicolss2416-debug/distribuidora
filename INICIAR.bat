@echo off
chcp 65001 >nul
title Distribuidora Nicol y Sofia
cd /d "%~dp0"
echo.
echo  ==============================================
echo    DISTRIBUIDORA NICOL Y SOFIA - Inicio
echo  ==============================================
echo.

where php >nul 2>nul
if errorlevel 1 (
  echo [ERROR] No se encontro PHP. Si usas XAMPP, agrega C:\xampp\php al PATH de Windows.
  pause & exit /b 1
)
where composer >nul 2>nul
if errorlevel 1 (
  echo [ERROR] No se encontro Composer. Instalalo desde https://getcomposer.org/download/
  pause & exit /b 1
)
php -m | findstr /i "pdo_sqlite" >nul
if errorlevel 1 (
  echo [ERROR] PHP no tiene activada la extension pdo_sqlite.
  echo         Abre C:\xampp\php\php.ini, quita el ; de las lineas extension=pdo_sqlite y extension=sqlite3,
  echo         guarda el archivo y vuelve a ejecutar INICIAR.bat.
  pause & exit /b 1
)

if not exist ".env" copy ".env.example" ".env" >nul

if not exist "vendor\autoload.php" (
  echo [1/4] Instalando dependencias ^(solo la primera vez, requiere internet^)...
  call composer install --no-interaction --prefer-dist
  if errorlevel 1 (
    echo [ERROR] Fallo composer install. Revisa tu internet y el espacio libre en el disco.
    pause & exit /b 1
  )
) else (
  echo [1/4] Dependencias listas.
)

findstr /b /c:"APP_KEY=base64:" ".env" >nul
if errorlevel 1 (
  echo [2/4] Generando llave de la aplicacion...
  call php artisan key:generate --force
) else (
  echo [2/4] Llave de la aplicacion lista.
)

if not exist "database\database.sqlite" type nul > "database\database.sqlite"

if not exist "storage\app\.instalado" (
  echo [3/4] Creando la base de datos y cargando datos de ejemplo...
  call php artisan migrate --seed --force
  if errorlevel 1 (
    echo [ERROR] Fallo la creacion de la base de datos.
    pause & exit /b 1
  )
  echo ok> "storage\app\.instalado"
) else (
  echo [3/4] Actualizando base de datos...
  call php artisan migrate --force
)

call php artisan optimize:clear >nul 2>nul

echo [4/4] Iniciando el sistema en http://127.0.0.1:8000
echo.
echo    Usuario:    admin@nicolysofia.local
echo    Contrasena: NicolSofia123!
echo.
echo    Para detener el sistema cierra esta ventana o presiona Ctrl+C.
echo.
start "" http://127.0.0.1:8000
php artisan serve --host=127.0.0.1 --port=8000
pause
