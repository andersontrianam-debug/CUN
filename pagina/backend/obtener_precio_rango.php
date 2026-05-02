<?php
header('Content-Type: application/json');
require_once 'conexion.php';

$id_ruta = isset($_GET['id_ruta']) ? intval($_GET['id_ruta']) : 0;

if (!$id_ruta) {
    echo json_encode(['success' => false, 'message' => 'ID de ruta requerido']);
    exit;
}

$sql = "SELECT precio_min, precio_max FROM tarifas WHERE id_ruta = $id_ruta";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo json_encode([
        'success' => true,
        'precio_min' => $row['precio_min'],
        'precio_max' => $row['precio_max']
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'No hay tarifa para esta ruta'
    ]);
}

$conn->close();
?>