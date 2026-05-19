<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Verificar Código - Spa Mascotas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow mx-auto" style="max-width: 400px; border-radius: 15px;">
        <div class="card-body p-4 text-center">
            <h3 class="fw-bold">Verifica tu correo</h3>
            <p class="text-muted">Hemos enviado un código de 6 dígitos a:<br> <b><?php echo $_GET['email']; ?></b></p>
            
            <form action="confirmar_token.php" method="POST">
                <input type="hidden" name="email" value="<?php echo $_GET['email']; ?>">
                <div class="mb-4">
                    <input type="text" name="codigo" class="form-control form-control-lg text-center" 
                           placeholder="000000" maxlength="6" pattern="\d{6}" required 
                           style="letter-spacing: 15px; font-size: 2rem; font-weight: bold;">
                </div>
                <button type="submit" class="btn btn-primary w-100 fw-bold py-2">Activar Cuenta</button>
            </form>
            
            <div class="mt-3">
                <a href="registro.php" class="text-decoration-none small">¿No te llegó? Volver a intentar</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>