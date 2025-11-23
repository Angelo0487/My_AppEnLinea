; MiAppClientes_Setup.iss (instalacion COMUN a todos los usuarios)
[Setup]
AppName=MiApp Clientes En Linea
AppVersion=1.0.0
DefaultDirName=C:\xampp\htdocs\AppClientesEnLinea
DefaultGroupName=MiApp Clientes En Linea
OutputBaseFilename=MiAppClientesEnLinea_Setup
Compression=lzma
WizardStyle=modern
PrivilegesRequired=admin
Uninstallable=yes
SetupIconFile=setup_icon.ico


[Languages]
Name: "es"; MessagesFile: "compiler:Languages\Spanish.isl"

[Files]
Source: "AppFiles\*.*"; DestDir: "{app}"; Flags: recursesubdirs createallsubdirs ignoreversion

[Dirs]
Name: "{app}\install_logs"

[Icons]
Name: "{commondesktop}\MiApp Clientes En Linea"; Filename: "http://localhost/AppClientesEnLinea/public/index.php"
Name: "{group}\MiApp Clientes En Linea"; Filename: "http://localhost/AppClientesEnLinea/public/index.php"

[Tasks]
Name: "desktopicon"; Description: "Crear acceso directo en el escritorio"; Flags: unchecked

[Run]
Filename: "{app}\installer_runner.bat"; Description: "Run post-install actions"; Flags: runhidden waituntilterminated postinstall
