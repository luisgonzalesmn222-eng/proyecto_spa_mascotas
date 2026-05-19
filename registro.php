<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Cuenta - Spa Mascotas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f0f2f5; }
        /* Aumentamos el ancho máximo para que quepan las dos columnas */
        .register-card { max-width: 900px; margin: 50px auto; border-radius: 15px; overflow: hidden; }
        .input-group-text { cursor: pointer; background-color: white; }
        .divider-vertical { border-left: 1px solid #dee2e6; }
        @media (max-width: 768px) { .divider-vertical { border-left: none; border-top: 1px solid #dee2e6; padding-top: 20px; } }
    </style>
</head>
<body>

<div class="container">
    <div class="card register-card shadow-lg border-0">
        <div class="row g-0">
            <!-- PANEL IZQUIERDO: Seguridad y Acceso -->
            <div class="col-md-5 bg-white p-5">
                <div class="text-center mb-4">
                    <i class="bi bi-shield-lock text-primary" style="font-size: 2.5rem;"></i>
                    <h3 class="fw-bold">Seguridad</h3>
                    <p class="text-muted small">Configura tus credenciales de acceso</p>
                </div>

                <form action="procesar_registro_cliente.php" method="POST" id="registerForm">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Correo Electrónico</label>
                        <input type="email" name="email" class="form-control" placeholder="nombre@ejemplo.com" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Contraseña</label>
                        <div class="input-group">
                            <input type="password" name="password" id="password" class="form-control" placeholder="Crea una contraseña" required>
                            <span class="input-group-text" id="togglePassword">
                                <i class="bi bi-eye-slash"></i>
                            </span>
                        </div>
                        <div class="progress mt-2" style="height: 7px;">
                            <div id="password-strength-bar" class="progress-bar" role="progressbar" style="width: 0%"></div>
                        </div>
                        <small id="password-help" class="text-muted d-block mt-1" style="font-size: 0.75rem;">Mínimo 8 caracteres, use mayúsculas, números y símbolos.</small>
                    </div>
                    
                    <button type="submit" id="btnRegistrar" class="btn btn-primary w-100 fw-bold py-2 mt-3" disabled>Registrarme</button>
                </form>

                <div class="mt-4 text-center">
                    <p class="small text-muted">O regístrate con:</p>
                    <button class="btn btn-outline-danger btn-sm w-100 mb-3">
                        <i class="bi bi-google"></i> Google
                    </button>
                    <p class="small mb-0">¿Ya tienes cuenta? <a href="login.php" class="text-decoration-none">Inicia sesión</a></p>
                </div>
            </div>

            <!-- PANEL DERECHO: Datos Personales (Se integran al mismo formulario vía ID) -->
            <div class="col-md-7 bg-light p-5 divider-vertical">
                <div class="text-center mb-4">
                    <i class="bi bi-person-vcard text-primary" style="font-size: 2.5rem;"></i>
                    <h3 class="fw-bold">Datos Personales</h3>
                    <p class="text-muted small">Información para el contacto y citas</p>
                </div>

                <!-- Usamos el atributo 'form' para vincular estos inputs al formulario de la izquierda -->
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">C.I. Cliente</label>
                        <input type="text" name="ci_cliente" form="registerForm" class="form-control" placeholder="Ej: 1234567" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Teléfono / Celular</label>
                        <input type="text" name="telefono" form="registerForm" class="form-control" placeholder="70000000" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold">Nombre Completo</label>
                        <input type="text" name="nombre" form="registerForm" class="form-control" placeholder="Nombres y Apellidos" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold">Dirección de Domicilio</label>
                        <textarea name="direccion" form="registerForm" class="form-control" rows="3" placeholder="Calle, Barrio, Nro de casa..." required></textarea>
                    </div>
                </div>

                <div class="mt-4 p-3 bg-white rounded border">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-info-circle-fill text-info me-2 fs-4"></i>
                        <p class="mb-0 small text-muted">Asegúrese de que su <b>C.I.</b> sea correcto para agilizar su atención en el Spa.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // 1. Lógica para ver/ocultar contraseña (Mantenida)
    const togglePassword = document.querySelector('#togglePassword');
    const passwordInput = document.querySelector('#password');
    const icon = document.querySelector('#togglePassword i');

    togglePassword.addEventListener('click', function () {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        icon.classList.toggle('bi-eye');
        icon.classList.toggle('bi-eye-slash');
    });

    // 2. Lógica del Medidor de Fuerza y bloqueo de botón (Mantenida)
    const strengthBar = document.querySelector('#password-strength-bar');
    const helpText = document.querySelector('#password-help');
    const btnRegistrar = document.querySelector('#btnRegistrar');

    passwordInput.addEventListener('input', function() {
        const val = passwordInput.value;
        let strength = 0;

        if (val.length >= 8) strength += 25;
        if (val.match(/[A-Z]/)) strength += 25;
        if (val.match(/[0-9]/)) strength += 25;
        if (val.match(/[^A-Za-z0-9]/)) strength += 25;

        strengthBar.style.width = strength + '%';
        
        if (strength === 0) {
            strengthBar.className = "progress-bar";
            helpText.innerText = "Mínimo 8 caracteres, use mayúsculas, números y símbolos.";
            btnRegistrar.disabled = true;
        } else if (strength <= 25) {
            strengthBar.className = "progress-bar bg-danger";
            helpText.innerText = "Muy débil";
            btnRegistrar.disabled = true;
        } else if (strength <= 50) {
            strengthBar.className = "progress-bar bg-warning";
            helpText.innerText = "Débil";
            btnRegistrar.disabled = true;
        } else if (strength <= 75) {
            strengthBar.className = "progress-bar bg-info";
            helpText.innerText = "Fuerte (falta algún símbolo o número)";
            btnRegistrar.disabled = true;
        } else {
            strengthBar.className = "progress-bar bg-success";
            helpText.innerText = "¡Contraseña segura!";
            btnRegistrar.disabled = false;
        }
    });
</script>

</body>
</html>