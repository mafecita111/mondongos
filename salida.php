<?php
$conexion = new mysqli("localhost", "root", "", "parqueadero");

if ($conexion->connect_error) {
    die("Error: " . $conexion->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $placa = $_POST['placa'];
    $salida = date("Y-m-d H:i:s");

    $sql = "SELECT * FROM registro WHERE placa='$placa' AND fecha_salida IS NULL LIMIT 1";
    $res = $conexion->query($sql);

    if ($res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $ingreso = new DateTime($row['fecha_ingreso']);
        $horaSalida = new DateTime($salida);
        $intervalo = $ingreso->diff($horaSalida);

        $horas = $intervalo->h + ($intervalo->days * 24);
        if ($horas == 0) $horas = 1; // mínimo 1 hora
        $tarifa = 3000; 
        $total = $horas * $tarifa;

        $update = "UPDATE registro SET fecha_salida='$salida', valor_pagar='$total' WHERE id=".$row['id'];
        $conexion->query($update);

        // Generar PDF
        require('pdf/pdf.php');
        $pdf = new FPDF();
        $pdf->AddPage();
        $pdf->SetFont('Arial','B',16);
        $pdf->Cell(0,10,'Factura Parqueadero',0,1,'C');
        $pdf->SetFont('Arial','',12);
        $pdf->Cell(0,10,"Cliente: ".$row['nombre_cliente'],0,1);
        $pdf->Cell(0,10,"Documento: ".$row['documento'],0,1);
        $pdf->Cell(0,10,"Vehiculo: ".$row['tipo_vehiculo']." - ".$row['placa'],0,1);
        $pdf->Cell(0,10,"Entrada: ".$row['fecha_ingreso'],0,1);
        $pdf->Cell(0,10,"Salida: ".$salida,0,1);
        $pdf->Cell(0,10,"Tiempo: $horas horas",0,1);
        $pdf->Cell(0,10,"Total a pagar: $".$total,0,1);
        $pdf->Output();

        exit;
    } else {
        echo "No se encontró vehículo con esa placa.";
    }
}
?>

<form method="POST">
    <h2>Registrar salida</h2>
    <label>Placa del vehículo:</label>
    <input type="text" name="placa" required>
    <button type="submit">Generar Factura</button>
</form>