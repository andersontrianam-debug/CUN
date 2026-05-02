<?php
session_start();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Leer datos
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!$data && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = $_POST;
}

if (!$data && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $data = $_GET;
}

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'No se recibieron datos']);
    exit;
}

$identificador = trim($data['identificador'] ?? $data['email'] ?? $data['telefono'] ?? '');
$password = $data['password'] ?? $data['contrasena'] ?? '';

if (empty($identificador) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Credenciales incompletas']);
    exit;
}

require_once 'conexion.php';

if (!isset($conn) || $conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Error de conexión a BD']);
    exit;
}

$identificador_escaped = $conn->real_escape_string($identificador);
$sql = "SELECT id_usuario, nombre_completo, email, telefono, contrasena, es_conductor 
        FROM usuarios 
        WHERE email = '$identificador_escaped' OR telefono = '$identificador_escaped'";
$result = $conn->query($sql);

if (!$result || $result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Usuario no encontrado']);
    $conn->close();
    exit;
}

$user = $result->fetch_assoc();

if (password_verify($password, $user['contrasena'])) {
    $_SESSION['usuario'] = [
        'id' => $user['id_usuario'],
        'nombre' => $user['nombre_completo'],
        'email' => $user['email'],
        'telefono' => $user['telefono'],
        'es_conductor' => (int)$user['es_conductor'],
        'rol' => $user['rol']  // Agregar el rol
    ];
    
    // Redirigir según el rol
    switch($user['rol']) {
        case 'admin':
            $redirect = '/pagina/admin/dashboard.html';
            break;
        case 'conductor':
            $redirect = '/pagina/conductor/dashboard.html';
            break;
        default:
            $redirect = '/pagina/pasajero/dashboard.html';
    }
    
    echo json_encode([
        'success' => true, 
        'message' => 'Inicio de sesión exitoso', 
        'usuario' => $_SESSION['usuario'],
        'redirect' => $redirect
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Contraseña incorrecta']);
}

$conn->close();
?>