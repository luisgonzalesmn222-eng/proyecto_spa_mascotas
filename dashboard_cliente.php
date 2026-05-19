<?php
session_start();
// SEGURIDAD: Solo entra el ROL-3
if (!isset($_SESSION['usuario_rol']) || $_SESSION['usuario_rol'] !== 'ROL-3') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Perfil - Spa Mascotas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="#"><i class="bi bi-heart-fill"></i> Mi Spa</a>
        <a href="logout.php" class="btn btn-outline-light btn-sm">Salir</a>
    </div>
</nav>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm text-center p-5">
                <i class="bi bi-person-circle display-1 text-primary"></i>
                <h2 class="mt-3">¡Hola de nuevo!</h2>
                <p class="lead"><?php echo $_SESSION['usuario_email']; ?></p>
                <hr>
                <div class="row mt-4">
                    <div class="col-md-6">
                        <button class="btn btn-outline-primary p-4 w-100">
                            <i class="bi bi-calendar-check fs-2"></i><br>Mis Citas
                        </button>
                    </div>
                    <div class="col-md-6">
                        <button class="btn btn-outline-primary p-4 w-100">
                            <i class="bi bi-paw fs-2"></i><br>Mis Mascotas
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>