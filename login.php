<?php
session_start();
date_default_timezone_set('America/La_Paz');

$bloqueado = false;
$mensaje_alerta = "";

// 1. Lógica de Bloqueo
if (isset($_SESSION['bloqueo_hasta'])) {
    $ahora = time();
    if ($ahora < $_SESSION['bloqueo_hasta']) {
        // Cálculo de tiempo restante
        $segundos_restantes = $_SESSION['bloqueo_hasta'] - $ahora;
        $minutos_restantes = ceil($segundos_restantes / 60);
        
        $bloqueado = true;
        $mensaje_alerta = "<div class='alert alert-danger text-center shadow-sm'>
            <i class='bi bi-clock-history fs-4 d-block mb-2'></i>
            <strong>Acceso Restringido</strong><br>
            Has agotado los 5 intentos permitidos.<br>
            Vuelve a intentarlo en <b>$minutos_restantes minutos</b>.
        </div>";
    } else {
        // El tiempo de castigo expiró
        unset($_SESSION['bloqueo_hasta']);
        $_SESSION['intentos_restantes'] = 5;
    }
}

// 2. Lógica de advertencia de intentos (si no está bloqueado)
if (!$bloqueado && isset($_SESSION['intentos_restantes']) && $_SESSION['intentos_restantes'] < 5) {
    $intentos = $_SESSION['intentos_restantes'];
    $clase = ($intentos <= 1) ? 'danger' : 'warning';
    $mensaje_alerta = "<div class='alert alert-$clase text-center p-2 small shadow-sm'>
        <i class='bi bi-exclamation-triangle'></i> Te quedan <b>$intentos</b> intentos.
    </div>";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Spa Mascotas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }
        .login-container { margin-top: 80px; max-width: 400px; }
        .input-group-text { cursor: pointer; background-color: white; }
        .card { border: none; border-radius: 15px; }
    </style>
</head>
<body>

<div class="container login-container">
    
    <!-- Mostrar la alerta dinámica aquí -->
    <?php echo $mensaje_alerta; ?>

    <div class="card shadow-lg mt-3">
        <div class="card-body p-5">
            <div class="text-center mb-4">
                <i class="bi bi-person-circle text-primary" style="font-size: 3rem;"></i>
                <h3 class="mt-2">Iniciar Sesión</h3>
            </div>
            
            <form action="autenticar.php" method="POST">
                <div class="mb-3">
                    <label class="form-label fw-bold">Correo Electrónico</label>
                    <input type="email" name="email" class="form-control" placeholder="ejemplo@gmail.com" required <?php echo $bloqueado ? 'disabled' : ''; ?>>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Contraseña</label>
                    <div class="input-group">
                        <input type="password" name="password" id="password" class="form-control" required <?php echo $bloqueado ? 'disabled' : ''; ?>>
                        <span class="input-group-text" id="togglePassword">
                            <i class="bi bi-eye-slash"></i>
                        </span>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 fw-bold py-2" <?php echo $bloqueado ? 'disabled' : ''; ?>>
                    <?php echo $bloqueado ? 'Sistema Bloqueado' : 'Entrar'; ?>
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#password');
    const icon = document.querySelector('#togglePassword i');

    togglePassword.addEventListener('click', function () {
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        icon.classList.toggle('bi-eye');
        icon.classList.toggle('bi-eye-slash');
    });
</script>

</body>
</html>