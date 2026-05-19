<?php
include("conexion.php");

$resultado = mysqli_query($conexion, "SELECT email, password_hash FROM usuarios");

while ($row = mysqli_fetch_assoc($resultado)) {
    $email = $row['email'];
    $pass_vieja = $row['password_hash']; // Supongamos que aquí está el texto plano
    
    // Solo encriptamos si no está encriptado ya (BCrypt empieza con $)
    if (strpos($pass_vieja, '$2y$') !== 0) {
        $nuevo_hash = password_hash($pass_vieja, PASSWORD_BCRYPT);
        mysqli_query($conexion, "UPDATE usuarios SET password_hash = '$nuevo_hash' WHERE email = '$email'");
        echo "Actualizado: $email <br>";
    }
}
echo "Migración terminada.";
?>