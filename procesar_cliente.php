<?php
include("conexion.php");

// 1. Consultar cuántos clientes hay para generar el siguiente número
$consulta_id = mysqli_query($conexion, "SELECT COUNT(*) as total FROM clientes");
$datos = mysqli_fetch_array($consulta_id);
$nuevo_numero = $datos['total'] + 2;
$id_personalizado = "CLI-" . $nuevo_numero; // Resultado: CLI-3, CLI-4...

// 2. Recibir el resto de los datos
$nombre = $_POST['nombre'];
$ci_nit = $_POST['ci_nit'];
$telefono = $_POST['telefono'];
$id_usuario = $_POST['id_usuario'];
$id_usuario = "USR-1"; 

// Tu consulta SQL
$sql = "INSERT INTO clientes (id_cliente, nombre, ci_nit, telefono, id_usuario) 
        VALUES ('$id_personalizado', '$nombre', '$ci_nit', '$telefono', '$id_usuario')";

if (mysqli_query($conexion, $sql)) {
    echo "¡Éxito! Cliente registrado y asociado al usuario USR-1";
} else {
    echo "Error: " . mysqli_error($conexion);
}
?>