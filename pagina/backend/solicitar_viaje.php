<?php
// backend/solicitar_viaje.php
header('Content-Type: application/json');
session_start();
require_once 'conexion.php';

// Verificar si el usuario está logueado
if (!isset($_SESSION['usuario'])) {
    echo json_encode(['success' => false, 'message' => 'Debes iniciar sesión para solicitar un viaje']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['origen']) || !isset($data['destino']) || !isset($data['precio'])) {
    echo json_encode(['success' => false, 'message' => 'Datos incompletos']);
    exit;
}

$id_usuario = $_SESSION['usuario']['id'];
$origen = $conn->real_escape_string($data['origen']);
$destino = $conn->real_escape_string($data['destino']);
$precio = intval($data['precio']);

// Buscar id_tarifa si existe
$tarifa_sql = "SELECT id_tarifa FROM tarifas WHERE origen = '$origen' AND destino = '$destino'";
$tarifa_result = $conn->query($tarifa_sql);
$id_tarifa = ($tarifa_result && $tarifa_result->num_rows > 0) ? $tarifa_result->fetch_assoc()['id_tarifa'] : null;

$sql = "INSERT INTO viajes (id_usuario, id_tarifa, origen_texto, destino_texto, precio_final, estado) 
        VALUES ($id_usuario, " . ($id_tarifa ? $id_tarifa : 'NULL') . ", '$origen', '$destino', $precio, 'pendiente')";

if ($conn->query($sql)) {
    echo json_encode(['success' => true, 'message' => 'Viaje solicitado exitosamente', 'id_viaje' => $conn->insert_id]);
} else {
    echo json_encode(['success' => false, 'message' => 'Error al solicitar viaje: ' . $conn->error]);
}

$conn->close();
?>