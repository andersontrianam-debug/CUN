<?php
session_start();
header('Content-Type: application/json');
require_once 'conexion.php';

$data = json_decode(file_get_contents('php://input'), true);
$id = $data['id_viaje'];
$estado = $data['estado'];

$sql = "UPDATE viajes SET estado = '$estado' WHERE id_viaje = $id";
if ($conn->query($sql)) {
    echo json_encode(['success' => true, 'message' => 'Estado actualizado']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error']);
}
$conn->close();
?>