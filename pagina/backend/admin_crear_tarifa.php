<?php
session_start();
header('Content-Type: application/json');
require_once 'conexion.php';

$data = json_decode(file_get_contents('php://input'), true);
$origen = $data['origen'];
$destino = $data['destino'];
$precio = $data['precio'];

$sql = "INSERT INTO tarifas (origen, destino, precio) VALUES ('$origen', '$destino', $precio)";
if ($conn->query($sql)) {
    echo json_encode(['success' => true, 'message' => 'Tarifa creada']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error']);
}
$conn->close();
?>