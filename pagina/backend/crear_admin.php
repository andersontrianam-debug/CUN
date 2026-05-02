<?php
require_once 'conexion.php';

// Datos del administrador
$nombre = "Administrador";
$email = "admin@melgarviaja.com";
$telefono = "3000000000";
$password = "admin123";  // Cambia esta contraseña si quieres
$rol = "admin";

// Verificar si ya existe
$check = $conn->query("SELECT id_usuario FROM usuarios WHERE email = '$email'");

if ($check->num_rows > 0) {
    // Actualizar contraseña y rol del admin existente
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $sql = "UPDATE usuarios SET contrasena = '$hashed_password', rol = 'admin', es_conductor = 0 WHERE email = '$email'";
    
    if ($conn->query($sql)) {
        echo "✅ Administrador actualizado correctamente<br>";
        echo "Email: $email<br>";
        echo "Contraseña: $password<br>";
    } else {
        echo "❌ Error al actualizar: " . $conn->error . "<br>";
    }
} else {
    // Crear nuevo administrador
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO usuarios (nombre_completo, email, telefono, contrasena, es_conductor, rol) 
            VALUES ('$nombre', '$email', '$telefono', '$hashed_password', 0, '$rol')";
    
    if ($conn->query($sql)) {
        echo "✅ Administrador creado correctamente<br>";
        echo "Email: $email<br>";
        echo "Contraseña: $password<br>";
    } else {
        echo "❌ Error al crear: " . $conn->error . "<br>";
    }
}

// Verificar que la contraseña funciona
echo "<hr>";
echo "<h3>Verificación:</h3>";
$test = $conn->query("SELECT contrasena FROM usuarios WHERE email = '$email'");
$user = $test->fetch_assoc();

if (password_verify($password, $user['contrasena'])) {
    echo "✅ La contraseña '$password' funciona correctamente!<br>";
    echo "<a href='/pagina/login.html'>Ir al login</a>";
} else {
    echo "❌ Error: La contraseña no se verificó correctamente";
}

$conn->close();
?>