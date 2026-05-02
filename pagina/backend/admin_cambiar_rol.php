<?php
session_start();
header('Content-Type: application/json');
require_once 'conexion.php';

$data = json_decode(file_get_contents('php://input'), true);
$id = $data['id_usuario'];
$rol = $data['rol'];

$sql = "UPDATE usuarios SET rol = '$rol' WHERE id_usuario = $id";
if ($conn->query($sql)) {
    echo json_encode(['success' => true, 'message' => 'Rol actualizado']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error']);
}
$conn->close();
?>