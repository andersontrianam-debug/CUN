<?php
session_start();
header('Content-Type: application/json');
require_once 'conexion.php';

$usuarios = $conn->query("SELECT id_usuario, nombre_completo, email, telefono, rol FROM usuarios")->fetch_all(MYSQLI_ASSOC);
echo json_encode(['usuarios' => $usuarios]);
$conn->close();
?>