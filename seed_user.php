<?php
// Config DB (ajusta si cambiaste credenciales)
$host = "127.0.0.1";
$dbname = "libreria_bicentenario";
$user = "root";
$pass = "";

// Datos del usuario a crear
$nombre     = "Admin Principal";
$email      = "marce@.com";
$password   = "marce1234"; // contraseña en texto plano
$rol        = "admin";
$estado     = 1;

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    // Generar hash seguro de la contraseña
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insertar usuario
    $stmt = $pdo->prepare("INSERT INTO usuario (nombre, email, contraseña, rol, estado) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$nombre, $email, $hashedPassword, $rol, $estado]);

    echo "✅ Usuario creado con éxito:\n";
    echo "  Email: $email\n";
    echo "  Contraseña: $password\n";
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
