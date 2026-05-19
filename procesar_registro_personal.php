<?php
session_start();
// Importar librerías de PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'libs/vendor/autoload.php';
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Limpieza de datos para evitar Inyección SQL
    $email = mysqli_real_escape_string($conexion, $_POST['email']);
    $password_plana = $_POST['password']; 
    // Hasheamos la contraseña para seguridad en la base de datos
    $password_hash = password_hash($password_plana, PASSWORD_DEFAULT); 
    
    $ci_empleado = mysqli_real_escape_string($conexion, $_POST['ci_empleado']);
    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $cargo = mysqli_real_escape_string($conexion, $_POST['cargo_especialidad']);
    $turno = mysqli_real_escape_string($conexion, $_POST['turno']);

    // Iniciamos transacción para que no se cree el usuario si el correo falla
    mysqli_begin_transaction($conexion);

    try {
        // 2. Insertar en tabla USUARIOS
        // Nota: He incluido 'activo' en Estado. 
        $sqlUser = "INSERT INTO usuarios (email, password_hash, id_rol, Estado) 
                    VALUES ('$email', '$password_hash', 'ROL-2', 'activo')";
        
        if (!mysqli_query($conexion, $sqlUser)) {
            throw new Exception("Error al insertar en usuarios: " . mysqli_error($conexion));
        }

        // 3. Insertar en tabla PERSONAL
        $sqlPerso = "INSERT INTO personal (ci_empleado, nombre, especialidad, turno, email_usuario) 
                     VALUES ('$ci_empleado', '$nombre', '$cargo', '$turno', '$email')";
        
        if (!mysqli_query($conexion, $sqlPerso)) {
            throw new Exception("Error al insertar en personal: " . mysqli_error($conexion));
        }

        // 4. Configuración de PHPMailer
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'luis.gonzalesmn222@gmail.com';
        $mail->Password   = 'mtfzxjoazlftpkpx'; // Tu Password de Aplicación de Google
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;
        $mail->CharSet    = 'UTF-8';

        // Remitente y Destinatario
        $mail->setFrom('luis.gonzalesmn222@gmail.com', 'Sistema Spa Mascotas');
        $mail->addAddress($email, $nombre);

        // Contenido del correo
        $mail->isHTML(true);
        $mail->Subject = "🔑 Tus credenciales de acceso - Spa Mascotas";

        $cuerpo = "
        <div style='font-family: Arial, sans-serif; border: 1px solid #ddd; padding: 25px; border-radius: 12px; max-width: 500px;'>
            <div style='text-align: center;'>
                <h2 style='color: #198754;'>¡Bienvenido(a), $nombre!</h2>
                <p style='color: #555;'>Te has unido al equipo de <strong>Spa Mascotas</strong>. Aquí tienes tus datos de acceso al sistema operativo.</p>
            </div>
            <hr style='border: 0; border-top: 1px solid #eee;'>
            <div style='padding: 10px 0;'>
                <p><strong>Usuario/Email:</strong> <br><span style='color: #0d6efd;'>$email</span></p>
                <p><strong>Contraseña Temporal:</strong> <br><code style='background: #f8f9fa; padding: 5px 10px; border: 1px solid #ccc; border-radius: 4px; font-size: 1.1rem;'>$password_plana</code></p>
            </div>
            <hr style='border: 0; border-top: 1px solid #eee;'>
            <div style='background: #fff3cd; color: #856404; padding: 15px; border-radius: 8px; font-size: 0.9rem;'>
                <strong>⚠️ Importante:</strong> Por motivos de seguridad, el sistema te solicitará cambiar esta contraseña en tu primer inicio de sesión.
            </div>
            <p style='margin-top: 20px; font-size: 0.8rem; color: #999; text-align: center;'>Este es un mensaje automático, por favor no respondas a este correo.</p>
        </div>";

        $mail->Body = $cuerpo;
        $mail->send();

        // Si todo salió bien, confirmamos los cambios en la BD
        mysqli_commit($conexion);

        echo "<script>
                alert('Registro exitoso. Se enviaron las credenciales a: $email');
                window.location='dashboard_admin.php';
              </script>";

    } catch (Exception $e) {
        // Si algo falla (BD o Correo), deshacemos todo para no dejar datos incompletos
        mysqli_rollback($conexion);
        
        echo "<script>
                alert('Error crítico: " . $e->getMessage() . "');
                window.history.back();
              </script>";
    }
} else {
    header("Location: dashboard_admin.php");
    exit();
}
?>