<?php
// Desactivar errores en pantalla para producción
error_reporting(0);
ini_set('display_errors', 0);

$host = 'localhost';
$user = 'root';
$password = '123456';
$database = 'melgarviaja_db';

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    // En lugar de morir, devolvemos JSON de error
    echo json_encode(['success' => false, 'error' => 'Conexión fallida: ' . $conn->connect_error]);
    exit;
}

$conn->set_charset("utf8mb4");
?>