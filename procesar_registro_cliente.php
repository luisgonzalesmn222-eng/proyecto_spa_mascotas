<?php
// 1. Cargar librerías y conexión
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'libs/vendor/autoload.php';
include("conexion.php");

// 2. Verificar que los datos vengan por POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Recoger y limpiar datos
    $email = trim($_POST['email']);
    $password_raw = $_POST['password'];
    $ci_cliente = trim($_POST['ci_cliente']);
    $nombre = trim($_POST['nombre']);
    $telefono = trim($_POST['telefono']);
    $direccion = trim($_POST['direccion']);
    
    // Encriptar contraseña y definir rol
    $password_hash = password_hash($password_raw, PASSWORD_DEFAULT);
    $id_rol = "ROL-3"; 

    // 3. Verificar si el correo ya existe antes de empezar
    $stmt_check = $conexion->prepare("SELECT email FROM usuarios WHERE email = ?");
    $stmt_check->bind_param("s", $email);
    $stmt_check->execute();
    if ($stmt_check->get_result()->num_rows > 0) {
        echo "<script>alert('Este correo ya está registrado.'); window.history.back();</script>";
        exit();
    }
    $stmt_check->close();

    // 4. Iniciar Transacción en la Base de Datos
    $conexion->begin_transaction();

    try {
        // Generar código de 6 dígitos y expiración (15 min)
        $codigo_verificacion = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
        $expiracion = date("Y-m-d H:i:s", strtotime('+15 minutes'));

        // INSERTAR EN USUARIOS (Estado inactivo por defecto)
        $sql_user = "INSERT INTO usuarios (email, password_hash, id_rol, token_activacion, token_expiracion) VALUES (?, ?, ?, ?, ?)";
        $stmt1 = $conexion->prepare($sql_user);
        $stmt1->bind_param("sssss", $email, $password_hash, $id_rol, $codigo_verificacion, $expiracion);
        $stmt1->execute();

        // INSERTAR EN CLIENTES
        $sql_client = "INSERT INTO clientes (ci_cliente, nombre, telefono, direccion, email_usuario) VALUES (?, ?, ?, ?, ?)";
        $stmt2 = $conexion->prepare($sql_client);
        $stmt2->bind_param("sssss", $ci_cliente, $nombre, $telefono, $direccion, $email);
        $stmt2->execute();

        // Guardar cambios en la BD
        $conexion->commit();

        // 5. Configurar envío de correo real
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'luis.gonzalesmn222@gmail.com';
        $mail->Password   = 'mtfzxjoazlftpkpx'; 
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom('luis.gonzalesmn222@gmail.com', 'Spa Mascotas');
        $mail->addAddress($email, $nombre);
        $mail->isHTML(true);
        $mail->Subject = "Codigo de activacion: " . $codigo_verificacion;

        // Construcción del mensaje sin saltos de línea extraños
        $msg = "<h2>Bienvenido al Spa de Mascotas</h2>";
        $msg .= "<p>Tu codigo de activacion es: <b style='font-size:24px; color:#0d6efd;'>" . $codigo_verificacion . "</b></p>";
        $msg .= "<p>Este codigo expira en 15 minutos.</p>";
        
        $mail->Body = $msg;
        $mail->send();

        // 6. Redirigir a la pantalla de verificación
        header("Location: verificar_codigo.php?email=" . urlencode($email));
        exit();

    } catch (Exception $e) {
        // Si algo falla, deshacer cambios en la BD
        $conexion->rollback();
        echo "Hubo un error en el registro: " . $e->getMessage();
    }
} else {
    header("Location: registro.php");
    exit();
}

$conexion->close();
?>