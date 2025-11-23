<?php
session_start();
if (!isset($_SESSION["user"]) || $_SESSION["user"]["rol"] !== "agente") {
    header("Location: login.php");
    exit;
}

$config = require "../config.php";

$pdo = new PDO(
    "mysql:host={$config['db_host']};dbname={$config['db_name']};charset=utf8mb4",
    $config['db_user'],
    $config['db_pass'],
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
    ]
);

$clientes = $pdo->query("
    SELECT c.*, u.email AS usuario_email
    FROM clientes c
    JOIN usuarios u ON c.id_usuario = u.id
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel del Agente</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>

<div class="container">

    <h2>Bienvenido Agente: <?= htmlspecialchars($_SESSION["user"]["username"]) ?></h2>

    <a class="btn" href="editar_cliente.php?new=1">Registrar nuevo cliente</a>

    <div class="card">
        <h3>Listado de Clientes</h3>

        <table class="table">
            <tr>
                <th>RUT</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Plan</th>
                <th>Editar</th>
            </tr>

            <?php foreach ($clientes as $c): ?>
            <tr>
                <td><?= htmlspecialchars($c["rut"]) ?></td>
                <td><?= htmlspecialchars($c["nombre"]) ?></td>
                <td><?= htmlspecialchars($c["email"]) ?></td>
                <td><?= htmlspecialchars($c["tipo_plan"]) ?></td>
                <td>
                    <a class="btn" href="editar_cliente.php?id=<?= $c["id"] ?>">Editar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <br>
    <a class="btn" href="logout.php" style="background:#dc2626;">Cerrar sesión</a>

</div>

</body>
</html>
