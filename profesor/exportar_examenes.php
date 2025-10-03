<?php
session_start();
include("../config/db.php");
require("../includes/fpdf/fpdf.php");

if ($_SESSION['rol'] != 'profesor') {
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$profesor = $conn->query("SELECT id FROM profesores WHERE usuario_id = '$user_id'")->fetch_assoc();
$profesor_id = $profesor['id'];


$query = $conn->query("
    SELECT m.nombre AS materia, g.horario, e.fecha, e.hora
    FROM examenes e
    JOIN grupos g ON e.grupo_id = g.id
    JOIN materias m ON g.materia_id = m.id
    WHERE g.profesor_id = '$profesor_id'
    ORDER BY e.fecha ASC
");

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, 'Examenes Programados', 0, 1, 'C');
$pdf->Ln(5);

$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(60, 10, 'Materia', 1);
$pdf->Cell(40, 10, 'Horario', 1);
$pdf->Cell(40, 10, 'Fecha', 1);
$pdf->Cell(40, 10, 'Hora', 1);
$pdf->Ln();

$pdf->SetFont('Arial', '', 10);
while ($row = $query->fetch_assoc()) {
    $pdf->Cell(60, 10, $row['materia'], 1);
    $pdf->Cell(40, 10, $row['horario'], 1);
    $pdf->Cell(40, 10, $row['fecha'], 1);
    $pdf->Cell(40, 10, $row['hora'], 1);
    $pdf->Ln();
}

$pdf->Output("D", "examenes_programados.pdf");
exit;
