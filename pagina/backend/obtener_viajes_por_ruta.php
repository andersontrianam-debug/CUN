<?php
header('Content-Type: application/json');
require_once 'conexion.php';

$id_ruta = isset($_GET['id_ruta']) ? intval($_GET['id_ruta']) : 0;

$sql = "SELECT * FROM vista_viajes_disponibles WHERE id_ruta = $id_ruta ORDER BY fecha_salida ASC";
$result = $conn->query($sql);

$viajes = [];
while ($row = $result->fetch_assoc()) {
    $viajes[] = $row;
}

echo json_encode(['success' => true, 'viajes' => $viajes]);

$conn->close();
?>