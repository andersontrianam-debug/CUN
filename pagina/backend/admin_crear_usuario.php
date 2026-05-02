<?php
session_start();
header('Content-Type: application/json');
require_once 'conexion.php';

$data = json_decode(file_get_contents('php://input'), true);
$nombre = $data['nombre'];
$email = $data['email'];
$telefono = $data['telefono'];
$password = password_hash($data['password'], PASSWORD_DEFAULT);
$rol = $data['rol'];
$es_conductor = ($rol === 'conductor') ? 1 : 0;

$sql = "INSERT INTO usuarios (nombre_completo, email, telefono, contrasena, es_conductor, rol) 
        VALUES ('$nombre', '$email', '$telefono', '$password', $es_conductor, '$rol')";

if ($conn->query($sql)) {
    $id = $conn->insert_id;
    if ($rol === 'conductor') {
        $conn->query("INSERT INTO conductores (id_usuario, verificado) VALUES ($id, 0)");
    }
    echo json_encode(['success' => true, 'message' => 'Usuario creado']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $conn->error]);
}
$conn->close();
?>