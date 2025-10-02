<?php
$conexion = new mysqli("localhost", "root", "", "parqueadero");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$nombre = $_POST['nombre_cliente'];
$documento = $_POST['documento'];
$telefono = $_POST['telefono'];
$placa = $_POST['placa'];
$tipo = $_POST['tipo_vehiculo'];
$ingreso = $_POST['fecha_ingreso'];

$sql = "INSERT INTO registro (nombre_cliente, documento, telefono, placa, tipo_vehiculo, fecha_ingreso)
VALUES ('$nombre', '$documento', '$telefono', '$placa', '$tipo', '$ingreso')";

if ($conexion->query($sql) === TRUE) {
    echo "✅ Registro guardado. <a href='salida.php'>Registrar salida</a>";
} else {
    echo "Error: " . $conexion->error;
}

$conexion->close();
?>