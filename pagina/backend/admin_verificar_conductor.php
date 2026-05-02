<?php
session_start();
header('Content-Type: application/json');
require_once 'conexion.php';

$data = json_decode(file_get_contents('php://input'), true);
$id = $data['id_usuario'];

$conn->query("UPDATE conductores SET verificado = 1 WHERE id_usuario = $id");
echo json_encode(['success' => true, 'message' => 'Conductor verificado']);
$conn->close();
?>