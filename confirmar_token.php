<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $codigo_usuario = trim($_POST['codigo']);
    $ahora = date("Y-m-d H:i:s");

    // 1. Buscamos usando la columna 'Estado' y verificamos que esté 'inactivo'
    $sql = "SELECT email FROM usuarios WHERE email = ? AND token_activacion = ? AND token_expiracion > ? AND Estado = 'inactivo'";
    
    $stmt = $conexion->prepare($sql);

    if (!$stmt) {
        die("Error en la consulta SQL (SELECT): " . $conexion->error);
    }

    $stmt->bind_param("sss", $email, $codigo_usuario, $ahora);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        // 2. ACTUALIZAR: Cambiamos 'Estado' a 'activo' 
        // También limpiamos los tokens para que no se puedan reutilizar
        $sql_update = "UPDATE usuarios SET Estado = 'activo', token_activacion = NULL, token_expiracion = NULL WHERE email = ?";
        $activar = $conexion->prepare($sql_update);
        
        if (!$activar) {
            die("Error en la consulta SQL (UPDATE): " . $conexion->error);
        }

        $activar->bind_param("s", $email);
        $activar->execute();

        echo "<script>
                alert('¡Excelente! Tu cuenta ha sido activada correctamente.');
                window.location='login.php';
              </script>";
    } else {
        echo "<script>
                alert('El código es incorrecto, ya fue usado o ha expirado.');
                window.history.back();
              </script>";
    }
} else {
    header("Location: login.php");
    exit();
}

$conexion->close();
?>