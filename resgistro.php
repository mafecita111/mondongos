<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro Parqueadero</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; }
        form { background: white; padding: 20px; border-radius: 10px; width: 400px; margin: auto; margin-top: 50px; box-shadow: 0px 0px 10px gray; }
        input, select { width: 100%; padding: 8px; margin: 8px 0; border-radius: 5px; border: 1px solid #ccc; }
        button { background: #2c7; color: white; border: none; padding: 10px; border-radius: 8px; cursor: pointer; width: 100%; }
        button:hover { background: #28a745; }
    </style>
</head>
<body>
    <form action="guardar.php" method="POST">
        <h2>Registro Parqueadero</h2>
        
        <label>Nombre del Cliente:</label>
        <input type="text" name="nombre_cliente" required>

        <label>Documento:</label>
        <input type="text" name="documento" required>

        <label>Teléfono:</label>
        <input type="text" name="telefono">

        <label>Placa:</label>
        <input type="text" name="placa" required>

        <label>Tipo de Vehículo:</label>
        <select name="tipo_vehiculo" required>
            <option value="Carro">Carro</option>
            <option value="Moto">Moto</option>
        </select>

        <label>Fecha y Hora de Ingreso:</label>
        <input type="datetime-local" name="fecha_ingreso" required>

        <label>Fecha y Hora de Salida:</label>
        <input type="datetime-local" name="fecha_salida">

        <button type="submit">Registrar</button>
    </form>
</body>
</html>