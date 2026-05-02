<?php
session_start();
header('Content-Type: application/json');
require_once 'conexion.php';

$tarifas = $conn->query("SELECT * FROM tarifas")->fetch_all(MYSQLI_ASSOC);
echo json_encode(['tarifas' => $tarifas]);
$conn->close();
?>