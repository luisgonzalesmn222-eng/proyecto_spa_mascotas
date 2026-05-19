<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'libs/vendor/autoload.php';

// Añadimos parámetros: $email_destino y $codigo_dinamico
function enviarCorreo2FA($email_destino, $codigo_dinamico) {
    $mail = new PHPMailer(true);

    try {
        // Configuraciones del Servidor (Tus configuraciones que ya funcionan)
        $mail->SMTPDebug = SMTP::DEBUG_OFF;
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'luis.gonzalesmn222@gmail.com';
        $mail->Password   = 'mtfzxjoazlftpkpx';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;

        // Remitente y Destinatario DINÁMICO
        $mail->setFrom('luis.gonzalesmn222@gmail.com', 'Seguridad - Spa Mascotas');
        $mail->addAddress($email_destino); // <--- Aquí usamos la variable

        // Contenido DINÁMICO
        $mail->isHTML(true);
        $mail->Subject = 'Codigo de Verificacion - Acceso Administrativo';
        $mail->Body    = "Su codigo de acceso es: <b style='font-size: 24px;'>$codigo_dinamico</b>";
        $mail->AltBody = "Su codigo de acceso es: $codigo_dinamico";

        $mail->send();
        return true; // Si todo sale bien, devuelve verdadero
    } catch (Exception $e) {
        return false; // Si falla, devuelve falso
    }
}