<?php
session_start();
include("conexion.php");

// 1. Seguridad: Verificar que el usuario esté logueado
if (!isset($_SESSION['usuario_email'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 2. Recibir la nueva contraseña
    $email = $_SESSION['usuario_email'];
    $nueva_pass = $_POST['nueva_pass'];

    // 3. (Opcional pero recomendado) Hashear la contraseña para seguridad
    // Si en tu login usas texto plano, deja la variable así. 
    // Si prefieres seguridad pro, usa: $pass_final = password_hash($nueva_pass, PASSWORD_DEFAULT);
    $pass_final = $nueva_pass; 

    // 4. Actualizar la base de datos
    // Buscamos al usuario por su email que está en la sesión
    $stmt = $conexion->prepare("UPDATE usuarios SET password_hash = ? WHERE email = ?");
    $stmt->bind_param("ss", $pass_final, $email);

    if ($stmt->execute()) {
        // --- ¡ÉXITO! ---
        
        // 5. APAGAMOS LA ALERTA: Quitamos la bandera de la sesión
        unset($_SESSION['clave_temporal']); 
        // O también: $_SESSION['clave_temporal'] = false;

        echo "<script>
                alert('¡Contraseña actualizada con éxito! Ya puedes usar tu cuenta de forma segura.');
                window.location.href = 'dashboard_personal.php';
              </script>";
    } else {
        // Error en la base de datos
        echo "<script>
                alert('Error al actualizar: " . $conexion->error . "');
                window.history.back();
              </script>";
    }

    $stmt->close();
} else {
    // Si intentan entrar al archivo sin enviar el formulario
    header("Location: dashboard_personal.php");
}

$conexion->close();
?>