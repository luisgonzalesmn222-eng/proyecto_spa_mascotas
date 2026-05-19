<?php
session_start();
if (!isset($_SESSION['usuario_rol']) || $_SESSION['usuario_rol'] !== 'ROL-1') {
    header("Location: login.php");
    exit();
}
include("conexion.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Personal - Spa Mascotas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow border-0">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0 text-center">Nuevo Registro de Personal</h5>
                </div>
                <div class="card-body p-4">
                    <form action="procesar_registro_personal.php" method="POST">
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">C.I. Empleado</label>
                                <input type="text" name="ci_empleado" class="form-control" required placeholder="Carnet de Identidad">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Nombre Completo</label>
                                <input type="text" name="nombre" class="form-control" required placeholder="Nombres y Apellidos">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Correo Electronico</label>
                            <input type="email" name="email" class="form-control" required placeholder="ejemplo@spa.com">
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Contraseña Temporal</label>
                                <div class="input-group">
                                    <input type="text" name="password" id="password" class="form-control" required readonly placeholder="Click en Generar">
                                    <button class="btn btn-outline-secondary" type="button" onclick="generarPassword()">
                                        <i class="bi bi-arrow-clockwise"></i> Generar
                                    </button>
                                </div>
                                <small class="text-muted">Copia esta clave para el empleado.</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Cargo</label>
                                <select name="cargo_especialidad" class="form-select" required>
                                    <option value="">Seleccione un cargo...</option>
                                    <option value="Recepcionista">Recepcionista</option>
                                    <option value="Groomer">Groomer / Estilista</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Turno Asignado</label>
                            <select name="turno" class="form-select" required>
                                <option value="Mañana">Mañana</option>
                                <option value="Tarde">Tarde</option>
                                <option value="Noche">Noche</option>
                            </select>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="dashboard_admin.php" class="btn btn-outline-secondary px-4">Cancelar</a>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-envelope-plus"></i> Guardar y Enviar Credenciales
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function generarPassword() {
    const minsculas = "abcdefghijklmnopqrstuvwxyz";
    const mayusculas = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
    const numeros = "0123456789";
    const especiales = "!@#$%^&*()_+";
    
    // Asegurar al menos uno de cada tipo requerido
    let password = "";
    password += mayusculas.charAt(Math.floor(Math.random() * mayusculas.length));
    password += numeros.charAt(Math.floor(Math.random() * numeros.length));
    password += especiales.charAt(Math.floor(Math.random() * especiales.length));
    
    // Completar hasta 10 caracteres con mezcla aleatoria
    const todos = minsculas + mayusculas + numeros + especiales;
    for (let i = 0; i < 7; i++) {
        password += todos.charAt(Math.floor(Math.random() * todos.length));
    }
    
    // Desordenar el resultado para que el orden no sea predecible
    password = password.split('').sort(() => 0.5 - Math.random()).join('');
    
    document.getElementById("password").value = password;
}
</script>

</body>
</html>