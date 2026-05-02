<?php
session_start();
header('Content-Type: application/json');
require_once 'conexion.php';

$data = json_decode(file_get_contents('php://input'), true);
$id = $data['id_tarifa'];

$conn->query("DELETE FROM tarifas WHERE id_tarifa = $id");
echo json_encode(['success' => true, 'message' => 'Tarifa eliminada']);
$conn->close();
?>