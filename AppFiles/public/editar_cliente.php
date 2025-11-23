<?php
session_start();
$config = require "../config.php";

$pdo = new PDO(
    "mysql:host={$config['db_host']};dbname={$config['db_name']}",
    $config['db_user'],
    $config['db_pass']
);

$isAgent = isset($_SESSION["user"]) && $_SESSION["user"]["rol"] === "agente";

if (!$isAgent && $_SESSION["user"]["rol"] !== "cliente") {
    header("Location: login.php");
    exit;
}

$id = $_GET["id"] ?? null;
$new = isset($_GET["new"]);

if (!$new) {
    $stmt = $pdo->prepare("SELECT * FROM clientes WHERE id=?");
    $stmt->execute([$id]);
    $cliente = $stmt->fetch();
} else {
    $cliente = [
        "rut" => "", "nombre" => "", "direccion" => "",
        "email" => "", "telefono" => "", "tipo_plan" => "normal"
    ];
}

if ($_POST) {
    if ($isAgent && $new) {
        $query = $pdo->prepare("
            INSERT INTO clientes (id_usuario, rut, nombre, direccion, email, telefono, tipo_plan)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $query->execute([
            $_POST["id_usuario"],
            $_POST["rut"],
            $_POST["nombre"],
            $_POST["direccion"],
            $_POST["email"],
            $_POST["telefono"],
            $_POST["tipo_plan"]
        ]);

        header("Location: panel_agente.php");
    }

    if (!$isAgent) {
        unset($_POST["tipo_plan"]);
    }

    $update = $pdo->prepare("
        UPDATE clientes SET rut=?, nombre=?, direccion=?, email=?, telefono=?
        WHERE id=?
    ");
    $update->execute([
        $_POST["rut"],
        $_POST["nombre"],
        $_POST["direccion"],
        $_POST["email"],
        $_POST["telefono"],
        $id
    ]);

    if ($isAgent) {
        $pdo->prepare("UPDATE clientes SET tipo_plan=? WHERE id=?")
            ->execute([$_POST["tipo_plan"], $id]);
    }

    header("Location: " . ($isAgent ? "panel_agente.php" : "panel_cliente.php"));
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Editar Cliente</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>
<h2><?= $new ? "Nuevo Cliente" : "Editar Cliente" ?></h2>

<form method="POST">

<?php if ($isAgent && $new): ?>
    ID Usuario: <input type="number" name="id_usuario"><br><br>
<?php endif; ?>

RUT: <input type="text" name="rut" value="<?= $cliente["rut"] ?>"><br><br>
Nombre: <input type="text" name="nombre" value="<?= $cliente["nombre"] ?>"><br><br>
Dirección: <input type="text" name="direccion" value="<?= $cliente["direccion"] ?>"><br><br>
Email: <input type="text" name="email" value="<?= $cliente["email"] ?>"><br><br>
Teléfono: <input type="text" name="telefono" value="<?= $cliente["telefono"] ?>"><br><br>

<?php if ($isAgent): ?>
Plan:
<select name="tipo_plan">
    <option value="normal" <?= $cliente["tipo_plan"]=='normal'?'selected':'' ?>>Normal</option>
    <option value="bueno" <?= $cliente["tipo_plan"]=='bueno'?'selected':'' ?>>Bueno</option>
    <option value="excelente" <?= $cliente["tipo_plan"]=='excelente'?'selected':'' ?>>Excelente</option>
    <option value="oferta" <?= $cliente["tipo_plan"]=='oferta'?'selected':'' ?>>Oferta de temporada</option>
</select><br><br>
<?php endif; ?>

<button type="submit">Guardar</button>

</form>

</body>
</html>
