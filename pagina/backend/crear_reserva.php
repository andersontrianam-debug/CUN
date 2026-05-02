<?php
session_start();
header('Content-Type: application/json');
require_once 'conexion.php';

if (!isset($_SESSION['usuario'])) {
    echo json_encode(['success' => false, 'message' => 'Debes iniciar sesión']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

$id_viaje = $data['id_viaje'] ?? 0;
$cantidad_asientos = $data['cantidad_asientos'] ?? 1;
$id_usuario = $_SESSION['usuario']['id'];

if (!$id_viaje) {
    echo json_encode(['success' => false, 'message' => 'Viaje no especificado']);
    exit;
}

// Llamar al procedimiento almacenado
$sql = "CALL crear_reserva($id_viaje, $id_usuario, $cantidad_asientos)";
if ($conn->query($sql)) {
    echo json_encode(['success' => true, 'message' => 'Reserva creada exitosamente']);
} else {
    echo json_encode(['success' => false, 'message' => $conn->error]);
}

$conn->close();
?>