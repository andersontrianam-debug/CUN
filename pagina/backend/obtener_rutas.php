<?php
header('Content-Type: application/json');
require_once 'conexion.php';

$query = "SELECT id_ruta, origen, destino, duracion_estimada FROM rutas ORDER BY origen, destino";
$result = $conn->query($query);

$rutas = [];
while ($row = $result->fetch_assoc()) {
    $rutas[] = $row;
}

echo json_encode([
    'success' => true,
    'rutas' => $rutas
]);

$conn->close();
?>