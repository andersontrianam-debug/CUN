<?php
session_start();
header('Content-Type: application/json');
require_once 'conexion.php';

if (!isset($_SESSION['usuario'])) {
    echo json_encode(['es_admin' => false]);
    exit;
}

$id = $_SESSION['usuario']['id'];
$sql = "SELECT nombre_completo, rol FROM usuarios WHERE id_usuario = $id";
$result = $conn->query($sql);
$user = $result->fetch_assoc();

if ($user['rol'] === 'admin') {
    echo json_encode(['es_admin' => true, 'nombre' => $user['nombre_completo']]);
} else {
    echo json_encode(['es_admin' => false]);
}
$conn->close();
?>