<?php
session_start();
include("conexion.php");
include("enviar.php"); // <--- AGREGA ESTO AQUÍ

// Seteamos zona horaria para Bolivia
date_default_timezone_set('America/La_Paz');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Captura de datos y limpieza básica
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password_ingresada = isset($_POST['password']) ? $_POST['password'] : '';

    if (empty($email) || empty($password_ingresada)) {
        header("Location: login.php?error=campos_vacios");
        exit();
    }

    // 2. Consulta preparada: Buscamos solo por Email para obtener el Hash
    // Ya no comparamos la contraseña en el WHERE porque es un Hash.
    $stmt = $conexion->prepare("SELECT email, password_hash, id_rol FROM usuarios WHERE email = ? AND Estado = 'activo'");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($usuario = $resultado->fetch_assoc()) {
        
        // 3. VALIDACIÓN CON HASHING SEGURO (BCrypt)
        // Compara el texto plano ingresado con el hash almacenado en la BD
        if (password_verify($password_ingresada, $usuario['password_hash'])) {// --- LOGIN EXITOSO ---
            $_SESSION['usuario_email'] = $usuario['email'];
            $_SESSION['usuario_rol'] = $usuario['id_rol'];
            $_SESSION['intentos_restantes'] = 5;

            // Alerta de cambio de clave para ROL-2 (Personal)
            if ($usuario['id_rol'] === 'ROL-2') {
                $_SESSION['clave_temporal'] = true; 
            }

            // Auditoría
            if (file_exists("funciones_auditoria.php")) {
                include_once("funciones_auditoria.php");
                registrar_log($conexion, "Inicio de Sesión", "Ingreso exitoso: " . $usuario['id_rol']);
            }

            // Redirección limpia según el rol
            switch ($usuario['id_rol']) {
                case 'ROL-1': 
                    // Generación del código 2FA
                    $codigo = rand(100000, 999999);
                    $_SESSION['codigo_verificacion'] = $codigo;
                    $_SESSION['2fa_verificado'] = false;
                   
                    
                    // LLAMADA A LA FUNCIÓN (Corregido)
                    // Asegúrate de definir esta función al final de tu archivo o en un include
                    enviarCorreo2FA($usuario['email'], $codigo);
                    
            
                    header("Location: dashboard_admin.php"); 
                    break;

                case 'ROL-2': 
                    header("Location: dashboard_personal.php"); 
                    break;

                case 'ROL-3': 
                    header("Location: dashboard_cliente.php"); 
                    break;

                default: 
                    header("Location: login.php?error=rol_desconocido"); 
                    break;
            }
            exit();
            } else {
            // Contraseña incorrecta (el hash no coincide)
            manejarIntentos();
        }
    } else {
        // Usuario no encontrado o inactivo
        manejarIntentos();
    }
    $stmt->close();
}

/**
 * Función para controlar el sistema de bloqueo por intentos fallidos
 */
function manejarIntentos() {
    if (!isset($_SESSION['intentos_restantes'])) {
        $_SESSION['intentos_restantes'] = 5;
    }
    
    $_SESSION['intentos_restantes']--;

    if ($_SESSION['intentos_restantes'] <= 0) {
        // Bloqueo por 15 minutos
        $_SESSION['bloqueo_hasta'] = time() + 900; 
    }

    header("Location: login.php");
    exit();
}


// Cerrar conexión al final
if (isset($conexion)) { 
    $conexion->close(); 
}
?>