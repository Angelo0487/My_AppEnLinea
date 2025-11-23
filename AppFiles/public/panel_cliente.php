<?php
session_start();
if (!isset($_SESSION["user"]) || $_SESSION["user"]["rol"] !== "cliente") {
    header("Location: login.php");
    exit;
}

$config = require "../config.php";

try {
    $pdo = new PDO(
        "mysql:host={$config['db_host']};dbname={$config['db_name']};charset=utf8mb4",
        $config['db_user'],
        $config['db_pass'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
        ]
    );
} catch (Exception $e) {
    die("Error al conectar con la base de datos: " . $e->getMessage());
}

$usuario_id = $_SESSION["user"]["id"];

$query = $pdo->prepare("SELECT * FROM clientes WHERE id_usuario = ?");
$query->execute([$usuario_id]);

$cliente = $query->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel del Cliente</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>

<div class="container">

    <h2>Bienvenido <?= htmlspecialchars($cliente["nombre"]) ?></h2>

    <div class="card">
        <h3>Mis datos personales</h3>

        <ul>
            <li><strong>RUT:</strong> <?= htmlspecialchars($cliente["rut"]) ?></li>
            <li><strong>Dirección:</strong> <?= htmlspecialchars($cliente["direccion"]) ?></li>
            <li><strong>Email:</strong> <?= htmlspecialchars($cliente["email"]) ?></li>
            <li><strong>Teléfono:</strong> <?= htmlspecialchars($cliente["telefono"]) ?></li>
            <li><strong>Plan:</strong> <?= htmlspecialchars($cliente["tipo_plan"]) ?></li>
        </ul>

        <br>

        <a class="btn" href="editar_cliente.php?id=<?= $cliente["id"] ?>">Editar mis datos</a>
        <br><br>
        <a class="btn" href="logout.php" style="background:#dc2626;">Cerrar sesión</a>
    </div>

</div>

</body>
</html>
