<?php
require_once 'conexion.php';

// Verificar si existe el admin
$result = $conn->query("SELECT * FROM usuarios WHERE email = 'admin@melgarviaja.com'");

if ($result->num_rows > 0) {
    $admin = $result->fetch_assoc();
    echo "<h2>Admin encontrado:</h2>";
    echo "<pre>";
    print_r($admin);
    echo "</pre>";
    
    // Probar la contraseña 'admin123'
    $test_password = 'admin123';
    if (password_verify($test_password, $admin['contrasena'])) {
        echo "<h3 style='color:green'>✅ La contraseña 'admin123' es correcta!</h3>";
    } else {
        echo "<h3 style='color:red'>❌ La contraseña 'admin123' NO es correcta</h3>";
        
        // Generar nueva contraseña hash
        $new_hash = password_hash('admin123', PASSWORD_DEFAULT);
        echo "<p>Nuevo hash para 'admin123': <code>$new_hash</code></p>";
        
        // Actualizar la contraseña
        $conn->query("UPDATE usuarios SET contrasena = '$new_hash' WHERE email = 'admin@melgarviaja.com'");
        echo "<p style='color:green'>✅ Contraseña actualizada. Ahora intenta login con 'admin123'</p>";
    }
} else {
    echo "<h2 style='color:red'>❌ Admin no encontrado. Creando...</h2>";
    $hash = password_hash('admin123', PASSWORD_DEFAULT);
    $conn->query("INSERT INTO usuarios (nombre_completo, email, telefono, contrasena, es_conductor, rol) 
                  VALUES ('Administrador', 'admin@melgarviaja.com', '3000000000', '$hash', 0, 'admin')");
    echo "<p style='color:green'>✅ Admin creado con contraseña 'admin123'</p>";
}
?>