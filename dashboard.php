<?php
session_start();

// Si la variable de sesión no existe, lo mandamos de vuelta al login
if (!isset($_SESSION['usuario_email'])) {
    header("Location: login.php");
    exit();
}
error_reporting(E_ALL);
ini_set('display_errors', 1);



include("conexion.php"); 

// CONSULTA 1: Contar clientes
$consulta_cli = mysqli_query($conexion, "SELECT COUNT(*) as total FROM clientes");
$datos_cli = mysqli_fetch_assoc($consulta_cli);
$conteo_clientes = $datos_cli['total']; 

// Cambia esto:
$lista_clientes = mysqli_query($conexion, "SELECT nombre, ci_cliente, telefono FROM clientes LIMIT 5");

// CONSULTA 2: Contar personal
$consulta_per = mysqli_query($conexion, "SELECT COUNT(*) as total FROM personal");
$datos_per = mysqli_fetch_assoc($consulta_per);
$conteo_personal = $datos_per['total'];
?>

<span>Bienvenido: <?php echo $_SESSION['usuario_email']; ?></span>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Spa - Bolivia</title>
    
    <!-- PASO A: Cargamos Bootstrap desde Internet -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- PASO B: Cargamos Iconos (para que se vea más bonito) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">

    <!-- PASO C: Barra de navegación superior -->
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="bi bi-paw"></i> SPA MASCOTAS
            </a>
        </div>
    </nav>

    <div class="container">
        <div class="row">
            <div class="col-12 mb-3">
                <h3>Resumen de Actividades</h3>
            </div>

            <!-- TARJETA 1: Clientes -->
            <div class="col-md-6 mb-4">
                <div class="card shadow border-0">
                    <div class="card-body text-center">
                        <h5 class="text-muted">Total Clientes</h5>
                        <!-- Aquí imprimimos el número 15 -->
                        <h2 class="display-4 fw-bold text-primary">
                            <?php echo $conteo_clientes; ?>
                        </h2>
                        <p>Personas registradas en el sistema</p>
                    </div>
                </div>
            </div>

            <!-- TARJETA 2: Personal -->
            <div class="col-md-6 mb-4">
                <div class="card shadow border-0">
                    <div class="card-body text-center">
                        <h5 class="text-muted">Personal Activo</h5>
                        <!-- Aquí imprimimos el número 5 -->
                        <h2 class="display-4 fw-bold text-success">
                            <?php echo $conteo_personal; ?>
                        </h2>
                        <p>Empleados trabajando actualmente</p>
                    </div>
                </div>
            </div>
            
        </div>
    </div>

    <div class="row mt-5">
    <div class="col-12">
        <div class="card shadow border-0">
            <div class="card-header bg-white">
                <h5 class="mb-0">Últimos Clientes Registrados</h5>
            </div>
            <div class="card-body">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Nombre</th>
                            <th>CI</th>
                            <th>Teléfono</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($fila = mysqli_fetch_assoc($lista_clientes)) { ?>
                        <tr>
                            <td><?php echo $fila['nombre']; ?></td>
                            <td><?php echo $fila['ci_cliente']; ?></td>
                            <td><?php echo $fila['telefono']; ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

    <!-- PASO D: Script de Bootstrap (obligatorio para cosas interactivas) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>