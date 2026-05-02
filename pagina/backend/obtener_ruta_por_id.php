<?php
header('Content-Type: application/json');
require_once 'conexion.php';

$id_ruta = isset($_GET['id_ruta']) ? intval($_GET['id_ruta']) : 0;

$sql = "SELECT origen, destino, duracion_estimada FROM rutas WHERE id_ruta = $id_ruta";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo json_encode(['success' => true, ...$row]);
} else {
    echo json_encode(['success' => false]);
}

$conn->close();
?>