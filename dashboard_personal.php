<?php
session_start();
include("conexion.php");

// SEGURIDAD: Solo ROL-2 (Personal) o ROL-1 (Admin) pueden entrar
if (!isset($_SESSION['usuario_rol']) || ($_SESSION['usuario_rol'] !== 'ROL-2' && $_SESSION['usuario_rol'] !== 'ROL-1')) {
    header("Location: login.php?error=acceso_prohibido");
    exit();
}

$mostrar_alerta = isset($_SESSION['clave_temporal']) && $_SESSION['clave_temporal'] === true;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Operativo - Spa Mascotas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow">
    <div class="container">
        <span class="navbar-brand"><i class="bi bi-scissors"></i> PANEL OPERATIVO</span>
        
        <div class="d-flex align-items-center">
            <!-- BOTÓN DE PERFIL/SEGURIDAD AÑADIDO -->
            <a href="cambiar_password.php" class="btn btn-success me-2 border-0" title="Configuración de Seguridad">
                <i class="bi bi-shield-lock-fill"></i>
            </a>
            
            <span class="text-white me-3 d-none d-md-inline small"><?php echo $_SESSION['usuario_email']; ?></span>
            <a href="logout.php" class="btn btn-outline-light btn-sm">Cerrar Sesión</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <!-- ALERTA CON BOTÓN DE ACCIÓN DIRECTA -->
    <?php if($mostrar_alerta): ?>
    <div class="alert alert-warning alert-dismissible fade show shadow-sm border-0 d-flex align-items-center" role="alert">
        <i class="bi bi-shield-lock-fill me-3 fs-4"></i>
        <div>
            <strong>¡Seguridad importante!</strong> Estás usando una contraseña temporal. 
            <a href="cambiar_password.php" class="alert-link ms-2">Cambiar contraseña ahora <i class="bi bi-arrow-right"></i></a>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <div class="row">
        <!-- Resumen de Tareas -->
        <div class="col-md-4">
            <div class="card border-0 mb-3 shadow-sm">
                <div class="card-body text-center py-4">
                    <h5 class="text-muted">Citas de Hoy</h5>
                    <p class="display-4 fw-bold text-success">8</p>
                    <i class="bi bi-calendar-check text-success fs-1"></i>
                </div>
            </div>
            
            <!-- ACCESO RÁPIDO A SEGURIDAD (Lateral) -->
            <div class="list-group shadow-sm">
                <a href="cambiar_password.php" class="list-group-item list-group-item-action">
                    <i class="bi bi-key me-2"></i> Cambiar mi contraseña
                </a>
                <a href="#" class="list-group-item list-group-item-action text-muted italic small">
                    <i class="bi bi-person me-2"></i> Mis datos personales
                </a>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold py-3">
                    <i class="bi bi-list-stars me-2"></i> Próximos Servicios (Grooming / Baño)
                </div>
                <div class="card-body">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Hora</th>
                                <th>Mascota</th>
                                <th>Servicio</th>
                                <th>Estado</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>09:00</td>
                                <td>Toby (Caniche)</td>
                                <td>Corte y Baño</td>
                                <td><span class="badge bg-warning text-dark">Pendiente</span></td>
                                <td><button class="btn btn-sm btn-success px-3">Iniciar</button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL CON BOTÓN DE "IR A CAMBIAR" -->
<div class="modal fade" id="modalPassword" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-body text-center p-5">
        <i class="bi bi-shield-exclamation text-warning" style="font-size: 4rem;"></i>
        <h3 class="mt-3 fw-bold">Actualiza tu clave</h3>
        <p class="text-muted">Por motivos de seguridad, es obligatorio cambiar la contraseña temporal asignada.</p>
        <div class="d-grid gap-2 mt-4">
            <a href="cambiar_password.php" class="btn btn-primary py-2 fw-bold">Cambiar ahora</a>
            <button type="button" class="btn btn-light py-2 small" data-bs-dismiss="modal">Recordar más tarde</button>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<?php if($mostrar_alerta): ?>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var myModal = new bootstrap.Modal(document.getElementById('modalPassword'));
        myModal.show();
    });
</script>
<?php endif; ?>

</body>
</html>