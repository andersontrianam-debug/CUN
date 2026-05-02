<?php
header('Content-Type: application/json');
require_once 'conexion.php';

$origen = isset($_GET['origen']) ? $conn->real_escape_string($_GET['origen']) : '';
$destino = isset($_GET['destino']) ? $conn->real_escape_string($_GET['destino']) : '';

if (!$origen || !$destino) {
    echo json_encode(['success' => false, 'message' => 'Origen y destino requeridos']);
    exit;
}

$sql = "SELECT precio FROM tarifas WHERE origen = '$origen' AND destino = '$destino'";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo json_encode([
        'success' => true, 
        'precio' => $row['precio'],
        'origen' => $origen,
        'destino' => $destino
    ]);
} else {
    // Buscar tarifa inversa (destino a origen)
    $sql_inv = "SELECT precio FROM tarifas WHERE origen = '$destino' AND destino = '$origen'";
    $result_inv = $conn->query($sql_inv);
    
    if ($result_inv && $result_inv->num_rows > 0) {
        $row = $result_inv->fetch_assoc();
        echo json_encode([
            'success' => true, 
            'precio' => $row['precio'],
            'origen' => $origen,
            'destino' => $destino,
            'nota' => 'Tarifa aplica en ambos sentidos'
        ]);
    } else {
        echo json_encode([
            'success' => false, 
            'message' => 'No hay tarifa disponible para esta ruta',
            'precio' => null
        ]);
    }
}

$conn->close();
?>