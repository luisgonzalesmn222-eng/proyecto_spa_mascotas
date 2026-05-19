<?php

function registrar_log($conexion, $accion, $detalles = "") {
    $email = isset($_SESSION['usuario_email']) ? $_SESSION['usuario_email'] : 'Invitado/Sistema';
    $ip = $_SERVER['REMOTE_ADDR'];
    $navegador = $_SERVER['HTTP_USER_AGENT'];

    $stmt = $conexion->prepare("INSERT INTO log_auditoria (usuario_email, accion, ip_direccion, navegador, detalles) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $email, $accion, $ip, $navegador, $detalles);
    $stmt->execute();
    $stmt->close();
}


$host = "localhost";
$user = "root";
$pass = ""; // En XAMPP por defecto está vacío
$db   = "spa_mascotas_db"; // CAMBIA ESTO por el nombre que le diste en Workbench

// Crear la conexión
$conexion = mysqli_connect($host, $user, $pass, $db);

// Verificar si funcionó
if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Opcional: Mensaje de éxito para probar (borrar después)
// echo "Conexión exitosa a la base de datos del Spa"; 
?>