<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Diagnóstico de conexión</h2>";

$host = 'localhost';
$user = 'root';
$password = '123456';
$database = 'melgarviaja_db';

echo "Intentando conectar a MySQL con:<br>";
echo "Host: $host<br>";
echo "User: $user<br>";
echo "Password: " . ($password ? '***' : '(vacío)') . "<br>";
echo "Database: $database<br><br>";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    echo "❌ ERROR: " . $conn->connect_error . "<br>";
    echo "<br>Posibles soluciones:<br>";
    echo "1. Verifica que MySQL esté corriendo en XAMPP<br>";
    echo "2. Cambia la contraseña en este archivo<br>";
    echo "3. Crea la base de datos 'melgarviaja_db'<br>";
} else {
    echo "✅ Conexión exitosa!<br>";
    
    // Verificar si la tabla usuarios existe
    $result = $conn->query("SHOW TABLES LIKE 'usuarios'");
    if ($result->num_rows > 0) {
        echo "✅ Tabla 'usuarios' existe<br>";
    } else {
        echo "❌ Tabla 'usuarios' NO existe. Debes crearla.<br>";
    }
    
    $conn->close();
}
?>