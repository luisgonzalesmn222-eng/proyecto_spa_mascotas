<?php
session_start();
// Si no hay sesión, al login
if (!isset($_SESSION['usuario_email'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualizar Contraseña - Spa Mascotas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f7f6; }
        .card { border: none; border-radius: 15px; }
        .status-icon { transition: 0.3s; }
        .text-success { color: #28a745 !important; }
        .text-danger { color: #dc3545 !important; }
        .regla { font-size: 0.9rem; margin-bottom: 5px; }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-lg">
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <i class="bi bi-shield-lock-fill text-primary" style="font-size: 3rem;"></i>
                        <h3 class="fw-bold">Nueva Contraseña</h3>
                        <p class="text-muted small">Para proteger tu cuenta, crea una clave segura.</p>
                    </div>

                    <form action="procesar_cambio_pass.php" method="POST" id="formCambio">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Escribe tu nueva contraseña</label>
                            <div class="input-group">
                                <input type="password" id="nueva_pass" name="nueva_pass" class="form-control" placeholder="........" required>
                                <span class="input-group-text" style="cursor:pointer;" id="verPass">
                                    <i class="bi bi-eye"></i>
                                </span>
                            </div>
                        </div>

                        <!-- Lista de Validaciones Visuales -->
                        <div class="bg-light p-3 rounded border mb-4">
                            <div id="minChar" class="regla text-danger">
                                <i class="bi bi-x-circle-fill me-2"></i>Mínimo 8 caracteres
                            </div>
                            <div id="mayus" class="regla text-danger">
                                <i class="bi bi-x-circle-fill me-2"></i>Al menos una Mayúscula
                            </div>
                            <div id="num" class="regla text-danger">
                                <i class="bi bi-x-circle-fill me-2"></i>Al menos un Número
                            </div>
                            <div id="especial" class="regla text-danger">
                                <i class="bi bi-x-circle-fill me-2"></i>Un carácter especial (!@#$...)
                            </div>
                        </div>

                        <button type="submit" id="btnGuardar" class="btn btn-primary w-100 fw-bold" disabled>
                            Guardar y Finalizar
                        </button>
                    </form>
                </div>
            </div>
            <div class="text-center mt-3">
                <a href="dashboard_personal.php" class="text-decoration-none text-muted small">Cancelar y volver</a>
            </div>
        </div>
    </div>
</div>

<script>
    const input = document.getElementById('nueva_pass');
    const btn = document.getElementById('btnGuardar');
    const verPass = document.getElementById('verPass');

    // Función para mostrar/ocultar contraseña
    verPass.addEventListener('click', () => {
        const type = input.type === 'password' ? 'text' : 'password';
        input.type = type;
        verPass.innerHTML = type === 'password' ? '<i class="bi bi-eye"></i>' : '<i class="bi bi-eye-slash"></i>';
    });

    // Validador en tiempo real
    input.addEventListener('input', () => {
        const val = input.value;

        // Reglas lógicas
        const checks = {
            minChar: val.length >= 8,
            mayus: /[A-Z]/.test(val),
            num: /[0-9]/.test(val),
            especial: /[!@#$%^&*(),.?":{}|<>]/.test(val)
        };

        // Actualizar UI
        for (let id in checks) {
            const el = document.getElementById(id);
            if (checks[id]) {
                el.classList.replace('text-danger', 'text-success');
                el.querySelector('i').classList.replace('bi-x-circle-fill', 'bi-check-circle-fill');
            } else {
                el.classList.replace('text-success', 'text-danger');
                el.querySelector('i').classList.replace('bi-check-circle-fill', 'bi-x-circle-fill');
            }
        }

        // Habilitar botón si todo es correcto
        btn.disabled = !(checks.minChar && checks.mayus && checks.num && checks.especial);
    });
</script>

</body>
</html>