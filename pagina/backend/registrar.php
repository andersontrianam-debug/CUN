<?php
// backend/registrar.php
session_start();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Responder a OPTIONS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Obtener datos (funciona con GET, POST, o JSON)
$data = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    if (!$data) {
        $data = $_POST;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $data = $_GET;
}

// Verificar datos
if (!$data || empty($data)) {
    echo json_encode([
        'success' => false, 
        'message' => 'No se recibieron datos',
        'method' => $_SERVER['REQUEST_METHOD']
    ]);
    exit;
}

// Extraer campos
$nombre = trim($data['nombre'] ?? $data['name'] ?? '');
$email = trim($data['email'] ?? '');
$telefono = trim($data['telefono'] ?? $data['phone'] ?? '');
$password = $data['password'] ?? $data['contrasena'] ?? '';
$es_conductor = isset($data['es_conductor']) ? (int)$data['es_conductor'] : 0;

// Validaciones
if (empty($nombre) || empty($email) || empty($telefono) || empty($password)) {
    echo json_encode([
        'success' => false, 
        'message' => 'Todos los campos son requeridos',
        'recibido' => ['nombre' => !empty($nombre), 'email' => !empty($email), 'telefono' => !empty($telefono), 'password' => !empty($password)]
    ]);
    exit;
}

if (strlen($password) < 6) {
    echo json_encode(['success' => false, 'message' => 'La contraseña debe tener al menos 6 caracteres']);
    exit;
}

// Conectar a BD
require_once 'conexion.php';

if (!isset($conn) || $conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Error de conexión a BD: ' . ($conn->connect_error ?? 'desconocido')]);
    exit;
}

// Verificar si existe
$email_escaped = $conn->real_escape_string($email);
$telefono_escaped = $conn->real_escape_string($telefono);
$check = $conn->query("SELECT id_usuario FROM usuarios WHERE email = '$email_escaped' OR telefono = '$telefono_escaped'");

if ($check && $check->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'El email o teléfono ya está registrado']);
    $conn->close();
    exit;
}

// Registrar usuario
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$nombre_escaped = $conn->real_escape_string($nombre);

$sql = "INSERT INTO usuarios (nombre_completo, email, telefono, contrasena, es_conductor) 
        VALUES ('$nombre_escaped', '$email_escaped', '$telefono_escaped', '$hashed_password', $es_conductor)";

if ($conn->query($sql)) {
    echo json_encode(['success' => true, 'message' => '✅ Usuario registrado exitosamente']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error al registrar: ' . $conn->error]);
}

$conn->close();
?>