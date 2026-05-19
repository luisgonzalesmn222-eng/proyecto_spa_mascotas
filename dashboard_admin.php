<?php
session_start();

// 1. Verificación de Rol
if (!isset($_SESSION['usuario_rol']) || $_SESSION['usuario_rol'] !== 'ROL-1') {
    header("Location: login.php");
    exit();
}

// 2. Lógica de 2FA: Si no existe la variable de verificado, la ponemos en false por defecto
if (!isset($_SESSION['2fa_verificado'])) {
    $_SESSION['2fa_verificado'] = false;
}

include("conexion.php");

// Consultas para los contadores
$total_personal = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(*) as total FROM personal"))['total'];
$total_clientes = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(*) as total FROM usuarios WHERE id_rol = 'ROL-3'"))['total']; 
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Administrativo - Spa Mascotas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        .card-counter { border-radius: 15px; transition: transform 0.3s; }
        .card-counter:hover { transform: translateY(-5px); }
        .nav-tabs .nav-link { color: #495057; font-weight: 500; }
        .nav-tabs .nav-link.active { color: #0d6efd; border-bottom: 3px solid #0d6efd; }

        /* Estilo para bloquear el fondo si no está verificado */
        .blur-content {
            filter: blur(8px);
            pointer-events: none;
            user-select: none;
        }
    </style>
</head>
<body class="bg-light">

<!-- MODAL DE VERIFICACIÓN 2FA -->
<div class="modal fade" id="modal2FA" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="bi bi-shield-lock-fill me-2"></i>Verificación de Seguridad</h5>
            </div>
            <div class="modal-body p-4">
                <p class="text-center">Se ha enviado un código de 6 dígitos a su correo electrónico institucional.</p>
                <div class="mb-3">
                    <label class="form-label fw-bold">Ingrese el código:</label>
                    <input type="text" id="codigo_2fa" class="form-control form-control-lg text-center" placeholder="000000" maxlength="6" style="letter-spacing: 10px; font-size: 2rem;">
                </div>
                <div id="mensaje_error" class="alert alert-danger d-none small">
                    Código incorrecto. Intente nuevamente.
                </div>
                <button type="button" onclick="verificarCodigo()" class="btn btn-primary w-100 btn-lg">Validar Acceso</button>
            </div>
            <div class="modal-footer justify-content-center border-0">
                <small class="text-muted">¿No recibió el código? <a href="#" onclick="location.reload()">Reenviar</a></small>
            </div>
        </div>
    </div>
</div>

<!-- Contenedor Principal (Se le aplica blur si no está verificado) -->
<div id="contenido-principal" class="<?php echo !$_SESSION['2fa_verificado'] ? 'blur-content' : ''; ?>">
    
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
        <div class="container">
            <a class="navbar-brand" href="#"><i class="bi bi-shield-check text-primary"></i> SPA ADMIN</a>
            <div class="d-flex align-items-center">
                <span class="text-white me-3 small">Admin: <?php echo $_SESSION['usuario_email']; ?></span>
                <a href="logout.php" class="btn btn-outline-danger btn-sm">Cerrar Sesión</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Fila de Indicadores Rápidos -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card card-counter shadow-sm border-0 bg-primary text-white p-3">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-uppercase small">Personal Activo</h6>
                            <h2 class="mb-0"><?php echo $total_personal; ?></h2>
                        </div>
                        <i class="bi bi-people-fill fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-counter shadow-sm border-0 bg-success text-white p-3">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-uppercase small">Clientes Registrados</h6>
                            <h2 class="mb-0"><?php echo $total_clientes; ?></h2>
                        </div>
                        <i class="bi bi-person-heart fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-counter shadow-sm border-0 bg-info text-white p-3 text-center">
                    <a href="registro_personal.php" class="text-white text-decoration-none">
                        <i class="bi bi-plus-circle fs-2"></i>
                        <p class="mb-0 fw-bold">Nuevo Empleado</p>
                    </a>
                </div>
            </div>
        </div>

        <!-- Sección de Gestión con Pestañas -->
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <ul class="nav nav-tabs mb-4" id="adminTab" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active" id="personal-tab" data-bs-toggle="tab" data-bs-target="#personal" type="button">
                            <i class="bi bi-person-badge"></i> Gestión de Personal
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" id="clientes-tab" data-bs-toggle="tab" data-bs-target="#clientes" type="button">
                            <i class="bi bi-person-video3"></i> Usuarios Clientes
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="adminTabContent">
                    <!-- PANEL DE PERSONAL -->
                    <div class="tab-pane fade show active" id="personal" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>C.I.</th>
                                        <th>Nombre</th>
                                        <th>Cargo</th>
                                        <th>Turno</th>
                                        <th>Correo</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $res = mysqli_query($conexion, "SELECT * FROM personal");
                                    while($row = mysqli_fetch_assoc($res)){
                                        echo "<tr>
                                            <td>{$row['ci_empleado']}</td>
                                            <td><strong>{$row['nombre']}</strong></td>
                                            <td><span class='badge bg-light text-dark border'>{$row['especialidad']}</span></td>
                                            <td>{$row['turno']}</td>
                                            <td>{$row['email_usuario']}</td>
                                            <td>
                                                <button class='btn btn-sm btn-success' onclick='cambiarEstadoDemo(this)'>Activo</button>
                                            </td>
                                        </tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- PANEL DE CLIENTES -->
                    <div class="tab-pane fade" id="clientes" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>C.I. Cliente</th>
                                        <th>Nombre</th>
                                        <th>Teléfono</th>
                                        <th>Correo</th>
                                        <th>Fecha Registro</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql_cli = "SELECT u.email, u.estado, c.ci_cliente, c.nombre, c.telefono 
                                                FROM usuarios u 
                                                LEFT JOIN clientes c ON u.email = c.email_usuario 
                                                WHERE u.id_rol = 'ROL-3'";
                                    $res_cli = mysqli_query($conexion, $sql_cli);
                                    
                                    if(mysqli_num_rows($res_cli) > 0){
                                        while($cli = mysqli_fetch_assoc($res_cli)){
                                            echo "<tr>
                                                <td>" . ($cli['ci_cliente'] ?? '---') . "</td>
                                                <td><strong>" . ($cli['nombre'] ?? 'Sin Nombre') . "</strong></td>
                                                <td>" . ($cli['telefono'] ?? '---') . "</td>
                                                <td>{$cli['email']}</td>
                                                <td>2026-05-08</td> 
                                                <td>
                                                    <button class='btn btn-sm btn-success' onclick='cambiarEstadoDemo(this)'>Activo</button>
                                                </td>
                                            </tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='6' class='text-center text-muted'>No hay clientes registrados aún.</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SECCIÓN DE LOG DE AUDITORÍA -->
    <div class="container-fluid mt-4">
        <div class="card shadow border-0">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-journal-text me-2"></i>Log de Auditoría</h5>
                <span class="badge bg-primary">Registros Recientes</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Fecha/Hora</th>
                                <th>Usuario</th>
                                <th>Acción Realizada</th>
                                <th>IP / Navegador</th>
                                <th>Detalles</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query_logs = "SELECT * FROM log_auditoria ORDER BY fecha_hora DESC LIMIT 50";
                            $result_logs = mysqli_query($conexion, $query_logs);
                            while ($log = mysqli_fetch_assoc($result_logs)) {
                                $browser_short = substr($log['navegador'], 0, 30) . "...";
                                echo "<tr>";
                                echo "<td><small>" . date('d/m/Y H:i:s', strtotime($log['fecha_hora'])) . "</small></td>";
                                echo "<td><span class='badge bg-info text-dark'>" . $log['usuario_email'] . "</span></td>";
                                echo "<td><b>" . $log['accion'] . "</b></td>";
                                echo "<td>
                                        <div class='small text-muted'>IP: {$log['ip_direccion']}</div>
                                        <div style='font-size: 0.7rem;' title='{$log['navegador']}'>$browser_short</div>
                                      </td>";
                                echo "<td><small class='text-muted'>" . ($log['detalles'] ? $log['detalles'] : '-') . "</small></td>";
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div> <!-- Cierre Contenido Principal -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
// --- LÓGICA DEL MODAL 2FA ---

const modal2FA = new bootstrap.Modal(document.getElementById('modal2FA'));

// Si no está verificado en la sesión de PHP, mostramos el modal al cargar la página
window.onload = function() {
    <?php if (!$_SESSION['2fa_verificado']): ?>
        modal2FA.show();
    <?php endif; ?>
};

function verificarCodigo() {
    const codigo = document.getElementById('codigo_2fa').value;
    const alertError = document.getElementById('mensaje_error');

    if(codigo.length === 6) {
        // Aquí usamos fetch para validar sin recargar la página
        fetch('verificar_codigo_ajax.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'codigo=' + codigo
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                // Éxito: Quitamos el blur y cerramos modal
                document.getElementById('contenido-principal').classList.remove('blur-content');
                modal2FA.hide();
            } else {
                alertError.classList.remove('d-none');
            }
        });
    } else {
        alert("Por favor ingrese los 6 dígitos.");
    }
}

function cambiarEstadoDemo(btn) {
    if (btn.innerText.trim() === 'Activo') {
        btn.innerText = 'Inactivo';
        btn.classList.replace('btn-success', 'btn-secondary');
    } else {
        btn.innerText = 'Activo';
        btn.classList.replace('btn-secondary', 'btn-success');
    }
}
</script>

</body>
</html>