<?php
session_start();
header('Content-Type: application/json');
require_once 'conexion.php';

$data = json_decode(file_get_contents('php://input'), true);
$id = $data['id_viaje'];

$conn->query("DELETE FROM viajes WHERE id_viaje = $id");
echo json_encode(['success' => true, 'message' => 'Viaje eliminado']);
$conn->close();
?>