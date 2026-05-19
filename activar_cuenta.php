<?php
include("conexion.php");

// 1. Capturar los datos de la URL
if (isset($_GET['token']) && isset($_GET['email'])) {
    $token = $_GET['token'];
    $email = $_GET['email'];
    $ahora = date("Y-m-d H:i:s");

    // 2. Verificar si el token existe, coincide con el email y no ha expirado
    $stmt = $conexion->prepare("SELECT email FROM usuarios WHERE email = ? AND token_activacion = ? AND token_expiracion > ? AND activo = 0");
    $stmt->bind_param("sss", $email, $token, $ahora);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        // 3. El token es válido. Procedemos a activar la cuenta
        // Ponemos activo = 1 y limpiamos los tokens para que no se usen de nuevo
        $update = $conexion->prepare("UPDATE usuarios SET activo = 1, token_activacion = NULL, token_expiracion = NULL WHERE email = ?");
        $update->bind_param("s", $email);
        
        if ($update->execute()) {
            echo "
            <div style='text-align:center; margin-top:50px; font-family:sans-serif;'>
                <h2 style='color: #198754;'>¡Cuenta Activada Exitosamente!</h2>
                <p>Gracias por confirmar tu correo. Ahora puedes disfrutar de todos nuestros servicios para tu mascota.</p>
                <br>
                <a href='login.php' style='background:#0d6efd; color:white; padding:10px 20px; text-decoration:none; border-radius:5px;'>Ir al Inicio de Sesión</a>
            </div>";
        } else {
            echo "Error al intentar activar la cuenta. Inténtalo más tarde.";
        }
        $update->close();
    } else {
        // El token no existe, ya fue usado o expiró
        echo "
        <div style='text-align:center; margin-top:50px; font-family:sans-serif;'>
            <h2 style='color: #dc3545;'>Enlace inválido o expirado</h2>
            <p>El enlace de activación ya no es válido o tu cuenta ya se encuentra activa.</p>
            <p>Si el tiempo de 15 minutos expiró, por favor intenta registrarte de nuevo.</p>
            <br>
            <a href='registro.php' style='color:#0d6efd;'>Volver al registro</a>
        </div>";
    }
    $stmt->close();
} else {
    // Si alguien intenta entrar a activar.php sin parámetros
    header("Location: login.php");
    exit();
}

$conexion->close();
?>