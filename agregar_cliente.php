<form action="procesar_cliente.php" method="POST">
    <label>Nombre:</label> 
    <input type="text" name="nombre" required><br>

    <label>Carnet de Identidad (CI/NIT):</label> 
    <input type="text" name="ci_nit" required><br>

    <label>Teléfono:</label> 
    <input type="text" name="telefono" required><br>
    
    <input type="hidden" name="id_usuario" value="USR-1"> 

    <button type="submit">Guardar Cliente</button>
</form>