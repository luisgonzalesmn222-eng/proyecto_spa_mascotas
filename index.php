<?php 
// Incluimos el archivo de conexión que creamos antes
include("conexion.php"); 
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <title>Spa - Nuestros Servicios</title>
</head>
<body>
    <h1>Catálogo de Servicios del Spa</h1>

    <table border="1">
        <tr>
            <th>Nombre</th>
            <th>Duración (min)</th>
            <th>Precio (Bs.)</th>
        </tr>

        <?php
        // 1. Escribimos la consulta SQL
        $query = "SELECT * FROM servicios";
        
        // 2. Ejecutamos la consulta
        $resultado = mysqli_query($conexion, $query);

        // 3. Recorremos los resultados y los mostramos en la tabla
        while($fila = mysqli_fetch_array($resultado)) {
            echo "<tr>";
            echo "<td>" . $fila['nombre_servicio'] . "</td>";
            echo "<td>" . $fila['duracion_minutos'] . "</td>";
            echo "<td>" . $fila['precio_sugerido'] . "</td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>