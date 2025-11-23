# MiApp Clientes En Linea - Instrucciones de instalación

Este proyecto contiene una aplicación PHP instalable mediante un instalador creado con Inno Setup.
El instalador copia la aplicación, crea carpetas internas, ejecuta acciones post-instalación y permite configurar la aplicación manualmente.

## estructura del proyecto
InstallerProject/
│ MiAppClientes_Setup.iss
│ setup_icon.ico
│
└── AppFiles/
    ├── config.sample.php
    ├── installer_runner.bat
    │
    ├── public/
    │     index.php
    │     login.php
    │     panel_agente.php
    │     panel_cliente.php
    │     editar_cliente.php
    │     test_connection.php
    │     estilos.css
    │
    ├── scripts/
    │     README_INSTALL.md
    │
    └── sql/
          01_create_schema.sql

## Requisitos previos
- Windows 10/11 o Windows Server.
- XAMPP (recomendado) o MySQL/MariaDB instalado.
- Inno Setup (para compilar el instalador) si quieres regenerarlo.

## Contenido del paquete
- `AppFiles/` -> Archivos de la aplicación (PHP, SQL, config.sample.php).
- `scripts/installer_runner.bat` -> Placeholder para tareas post-instalación.
- `MiAppClientes_Setup.iss` -> Script de Inno Setup para compilar instalador.
- `setup_icon.ico` -> Icono opcional del instalador.

## Pasos para compilar el instalador
1. Coloca toda la estructura de carpetas junto a `MiAppClientes_Setup.iss`.
2. Abre Inno Setup Compiler y carga `MiAppClientes_Setup.iss`.
3. Guarda el `.iss` en ANSI o UTF-8 sin BOM.
4. Compila (F9). Se generará `MiAppClientesEnLinea_Setup.exe` en la carpeta de salida.

## Pasos para ejecutar el instalador
1. Ejecuta el `.exe` como administrador.
2. Selecciona carpeta de instalación.
3. El instalador copiará archivos a `C:\Program Files\MiAppClientesEnLinea\` (por defecto).
4. El instalador ejecutará `installer_runner.bat` (placeholder); si implementas acciones reales, aquí se ejecutarán.

## Configuración post-instalación
1. Renombra `config.sample.php` a `config.php` y edita las credenciales:
   - `db_host`, `db_port`, `db_name`, `db_user`, `db_pass`.
2. En navegador abre: `http://localhost/<ruta_a_public>/test_connection.php` para verificar conexión.

## Restauración / Backup
- Si implementas backups en el instalador, estarán en `{app}\install_logs\backup_*.sql`.
- Para restaurar manualmente: `mysql -u usuario -p nombre_bd < backupfile.sql`.

## Notas de seguridad
- No dejar contraseñas en texto plano en repositorios públicos.
- Revisar permisos del archivo `config.php`.
- Probar el instalador en entorno de pruebas antes de producción.

## Contacto
- Para asistencia: Administrador de sistemas / equipo de desarrollo.
