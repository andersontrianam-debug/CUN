<?php
session_start();
header('Content-Type: application/json');
require_once 'conexion.php';

$total_usuarios = $conn->query("SELECT COUNT(*) as total FROM usuarios")->fetch_assoc()['total'];
$total_viajes = $conn->query("SELECT COUNT(*) as total FROM viajes")->fetch_assoc()['total'];
$viajes_pendientes = $conn->query("SELECT COUNT(*) as total FROM viajes WHERE estado = 'pendiente'")->fetch_assoc()['total'];
$ganancias = $conn->query("SELECT SUM(precio_final) as total FROM viajes WHERE estado = 'completado'")->fetch_assoc()['total'];

$ultimos_viajes = $conn->query("
    SELECT v.*, u.nombre_completo as pasajero_nombre 
    FROM viajes v 
    JOIN usuarios u ON v.id_usuario = u.id_usuario 
    ORDER BY v.fecha_solicitud DESC 
    LIMIT 10
")->fetch_all(MYSQLI_ASSOC);

echo json_encode([
    'total_usuarios' => $total_usuarios,
    'total_viajes' => $total_viajes,
    'viajes_pendientes' => $viajes_pendientes,
    'ganancias_totales' => $ganancias ?: 0,
    'ultimos_viajes' => $ultimos_viajes
]);
$conn->close();
?>