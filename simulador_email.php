<?php
session_start();
if(!isset($_SESSION['correo_simulado'])) {
    header("Location: registrar_personal.php");
    exit();
}
$email = $_SESSION['correo_simulado'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Correo Enviado - Spa Mascotas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #555; }
        .mail-window { max-width: 700px; margin: 40px auto; background: white; border-radius: 10px; overflow: hidden; }
        .mail-header { background: #f1f3f4; padding: 15px; border-bottom: 1px solid #ddd; }
        .mail-content { padding: 30px; font-family: 'Arial', sans-serif; }
    </style>
</head>
<body>

<div class="container">
    <div class="mail-window shadow-lg">
        <div class="mail-header d-flex justify-content-between align-items-center">
            <div>
                <span class="badge bg-success mb-1">Confirmación de Envío</span>
                <h6 class="mb-0"><strong>Asunto:</strong> Credenciales de Acceso - Spa Mascotas</h6>
            </div>
            <div class="text-end text-muted small">
                <?php echo $email['fecha']; ?>
            </div>
        </div>

        <div class="mail-content">
            <h3 style="color: #0d6efd;">¡Bienvenido al equipo, <?php echo $email['nombre_empleado']; ?>!</h3>
            <p>Se ha creado tu cuenta administrativa para el <strong>Spa de Mascotas</strong>.</p>
            <p>A continuación, tus datos para ingresar al sistema:</p>
            
            <div style="background: #f8f9fa; border: 1px solid #eee; padding: 15px; border-radius: 5px;">
                <p class="mb-1"><strong>Usuario:</strong> <?php echo $email['destinatario']; ?></p>
                <p class="mb-0"><strong>Contraseña:</strong> <span class="badge bg-dark"><?php echo $email['pass']; ?></span></p>
            </div>
            
            <p class="mt-3"><strong>Tu Cargo:</strong> <?php echo $email['cargo']; ?></p>
            <hr>
            <p class="small text-muted text-center">Este es un mensaje generado automáticamente por el sistema de gestión de recursos humanos.</p>
        </div>

        <div class="card-footer bg-light p-3 text-center border-top">
            <p class="text-success small mb-2"><i class="bi bi-check-circle"></i> El correo ha sido interceptado por el simulador de desarrollo.</p>
            <a href="dashboard_admin.php" class="btn btn-dark w-100">Cerrar y Volver al Dashboard</a>
        </div>
    </div>
</div>

</body>
</html>