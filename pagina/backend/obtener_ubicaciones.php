<?php
header('Content-Type: application/json');
require_once 'conexion.php';

// Obtener todas las ubicaciones únicas de origen y destino
$query = "SELECT DISTINCT origen as ubicacion FROM tarifas 
          UNION 
          SELECT DISTINCT destino as ubicacion FROM tarifas 
          ORDER BY ubicacion";

$result = $conn->query($query);
$ubicaciones = [];

while ($row = $result->fetch_assoc()) {
    $ubicaciones[] = $row['ubicacion'];
}

echo json_encode([
    'success' => true,
    'ubicaciones' => $ubicaciones
]);

$conn->close();
?>