<?php
header('Content-Type: application/json');
require_once 'conexion.php';

$query = "SELECT * FROM vista_viajes_disponibles ORDER BY fecha_salida ASC";
$result = $conn->query($query);

$viajes = [];
while ($row = $result->fetch_assoc()) {
    $viajes[] = $row;
}

echo json_encode([
    'success' => true,
    'viajes' => $viajes
]);

$conn->close();
?>