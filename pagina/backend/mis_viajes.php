<?php
// backend/mis_viajes.php
header('Content-Type: application/json');
session_start();
require_once 'conexion.php';

if (!isset($_SESSION['usuario'])) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

$id_usuario = $_SESSION['usuario']['id'];

$sql = "SELECT id_viaje, origen_texto, destino_texto, precio_final, estado, fecha_solicitud 
        FROM viajes 
        WHERE id_usuario = $id_usuario 
        ORDER BY fecha_solicitud DESC";
$result = $conn->query($sql);

$viajes = [];
while ($row = $result->fetch_assoc()) {
    $viajes[] = $row;
}

echo json_encode(['success' => true, 'viajes' => $viajes]);

$conn->close();
?>