@echo off
echo Ejecutando acciones posteriores a la instalación...
echo.

REM ===============================
REM CREAR CARPETA DE LOGS
REM ===============================
mkdir "%~dp0install_logs" 2>nul

echo Instalación completada correctamente > "%~dp0install_logs\install_log.txt"
echo Carpetas y logs creados.
echo.

REM ===============================
REM EJECUTAR INSTALACIÓN DE BASE DE DATOS
REM ===============================
echo ===============================
echo Instalando Base de Datos MySQL...
echo ===============================
echo.

REM Ruta del ejecutable MySQL
set "MYSQL_PATH=C:\xampp\mysql\bin\mysql.exe"

REM Credenciales MySQL
set "DB_USER=root"
set "DB_PASS="

REM Archivo SQL a ejecutar
set "SQL_FILE=%~dp0sql\01_create_schema.sql"

REM Verificar que MySQL exista
if not exist "%MYSQL_PATH%" (
    echo ERROR: No se encontro MySQL en: %MYSQL_PATH%
    echo Aborta instalacion de la base de datos.
    pause
    exit /b 1
)

REM Verificar archivo SQL
if not exist "%SQL_FILE%" (
    echo ERROR: No se encontro el archivo SQL: %SQL_FILE%
    pause
    exit /b 1
)

echo Ejecutando:
echo   %MYSQL_PATH% -u %DB_USER% -p*****  < "%SQL_FILE%"
echo.

"%MYSQL_PATH%" -u %DB_USER% -p%DB_PASS% < "%SQL_FILE%"

if %errorlevel% neq 0 (
    echo ERROR: Fallo la instalación de la base de datos.
    pause
    exit /b 1
)

echo Base de datos instalada correctamente.
echo.
pause
exit /b 0
