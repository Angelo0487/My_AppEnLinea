<?php
// test_connection.php - prueba simple de conexion usando config.php
// Nota: copia config.sample.php a config.php o asegúrate que el instalador lo haga.

if (!file_exists(__DIR__ . '/../config.php')) {
    http_response_code(500);
    echo "ERROR: No se encontró config.php. Renombra config.sample.php a config.php y complete credenciales.";
    exit;
}

$config = include __DIR__ . '/../config.php';

$mysqli = new mysqli(
    $config['db_host'],
    $config['db_user'],
    $config['db_pass'],
    $config['db_name'],
    intval($config['db_port'])
);

if ($mysqli->connect_errno) {
    http_response_code(500);
    echo "ERROR: No se pudo conectar a la base de datos. Errno: " . $mysqli->connect_errno . " - " . $mysqli->connect_error;
    exit;
}

$result = $mysqli->query("SELECT COUNT(*) as cnt FROM clientes");
if ($result) {
    $row = $result->fetch_assoc();
    echo "Conexión OK. Clientes registrados: " . $row['cnt'];
} else {
    echo "Conexión OK pero la consulta falló: " . $mysqli->error;
}
$mysqli->close();
