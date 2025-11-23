<?php
session_start();
$config = require "../config.php";

try {
    $pdo = new PDO(
        "mysql:host={$config['db_host']};dbname={$config['db_name']};charset=utf8",
        $config['db_user'],
        $config['db_pass']
    );
} catch (Exception $e) {
    die("Error al conectar con la base de datos: " . $e->getMessage());
}

$error = "";

if ($_POST) {
    $user = trim($_POST['user']);
    $pass = trim($_POST['pass']);

    // Consulta correcta usando SHA2 en MySQL
    $sql = "SELECT * FROM usuarios 
            WHERE (username = :u OR email = :u)
            AND password_hash = SHA2(:p, 256)
            LIMIT 1";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ":u" => $user,
        ":p" => $pass
    ]);

    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        $_SESSION["user"] = $row;

        if ($row["rol"] === "agente") {
            header("Location: panel_agente.php");
        } else {
            header("Location: panel_cliente.php");
        }
        exit;
    } else {
        $error = "Usuario o contraseña incorrectos.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login - Clientes En Línea</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>
<h2>Ingreso al Sistema</h2>

<form method="POST">
    Usuario o Email: <br>
    <input type="text" name="user"><br><br>

    Contraseña: <br>
    <input type="password" name="pass"><br><br>

    <button type="submit">Ingresar</button>
</form>

<p style="color:red"><?= $error ?></p>
</body>
</html>
