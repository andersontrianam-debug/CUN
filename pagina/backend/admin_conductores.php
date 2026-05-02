<?php
session_start();
header('Content-Type: application/json');
require_once 'conexion.php';

$conductores = $conn->query("
    SELECT u.id_usuario, u.nombre_completo, u.email, u.telefono, c.verificado
    FROM usuarios u
    JOIN conductores c ON u.id_usuario = c.id_usuario
    WHERE u.rol = 'conductor'
")->fetch_all(MYSQLI_ASSOC);

echo json_encode(['conductores' => $conductores]);
$conn->close();
?>