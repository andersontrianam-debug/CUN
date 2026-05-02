<?php
session_start();
header('Content-Type: application/json');
require_once 'conexion.php';

$data = json_decode(file_get_contents('php://input'), true);
$id = $data['id_usuario'];

$conn->query("DELETE FROM viajes WHERE id_usuario = $id");
$conn->query("DELETE FROM conductores WHERE id_usuario = $id");
$conn->query("DELETE FROM usuarios WHERE id_usuario = $id");

echo json_encode(['success' => true, 'message' => 'Usuario eliminado']);
$conn->close();
?>