<?php
// Config DB (ajusta si cambiaste credenciales)
$host = "127.0.0.1";
$dbname = "libreria_bicentenario";
$user = "root";
$pass = "";

// Conectar
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (PDOException $e) {
    die("❌ Error conexión: " . $e->getMessage());
}

// Obtener todos los usuarios
$stmt = $pdo->query("SELECT id_usuario, email, contraseña FROM usuario");
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($usuarios as $u) {
    $id   = $u['id_usuario'];
    $mail = $u['email'];
    $passActual = $u['contraseña'];

    // Si la contraseña no parece un hash (hashes de bcrypt siempre empiezan con $2y$)
    if (strpos($passActual, '$2y$') !== 0) {
        $nuevoHash = password_hash($passActual, PASSWORD_DEFAULT);

        $upd = $pdo->prepare("UPDATE usuario SET contraseña = ? WHERE id_usuario = ?");
        $upd->execute([$nuevoHash, $id]);

        echo "🔑 Contraseña del usuario $mail convertida a hash.\n";
    } else {
        echo "✔ Usuario $mail ya tiene contraseña segura.\n";
    }
}

echo "\n✅ Proceso completado.\n";
