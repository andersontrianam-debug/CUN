<?php
session_start();
header('Content-Type: application/json');
require_once 'conexion.php';

$viajes = $conn->query("
    SELECT v.*, 
           p.nombre_completo as pasajero_nombre,
           c.nombre_completo as conductor_nombre
    FROM viajes v
    LEFT JOIN usuarios p ON v.id_usuario = p.id_usuario
    LEFT JOIN usuarios c ON v.id_conductor_asignado = c.id_usuario
    ORDER BY v.fecha_solicitud DESC
")->fetch_all(MYSQLI_ASSOC);

echo json_encode(['viajes' => $viajes]);
$conn->close();
?>