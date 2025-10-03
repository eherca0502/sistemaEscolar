<?php
require('../includes/fpdf/fpdf.php');
include("../config/db.php");
session_start();

if ($_SESSION['rol'] != 'alumno') {
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$alumno = $conn->query("SELECT id, nombre_usuario FROM alumnos a JOIN usuarios u ON a.usuario_id=u.id WHERE a.usuario_id='$user_id'")->fetch_assoc();
$alumno_id = $alumno['id'];

$query = "
SELECT m.nombre AS materia, m.clave, m.creditos,
       c.parcial1, c.parcial2, c.parcial3, c.final,
       ROUND((c.parcial1 + c.parcial2 + c.parcial3 + c.final)/4,2) AS promedio
FROM calificaciones c
JOIN inscripciones i ON c.inscripcion_id=i.id
JOIN grupos g ON i.grupo_id=g.id
JOIN materias m ON g.materia_id=m.id
WHERE i.alumno_id='$alumno_id'
";

$result = $conn->query($query);

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'Kardex de '.$alumno['nombre_usuario'],0,1,'C');

$pdf->SetFont('Arial','B',12);
$pdf->Cell(50,10,'Materia',1);
$pdf->Cell(20,10,'Clave',1);
$pdf->Cell(20,10,'Cred.',1);
$pdf->Cell(20,10,'P1',1);
$pdf->Cell(20,10,'P2',1);
$pdf->Cell(20,10,'P3',1);
$pdf->Cell(20,10,'Final',1);
$pdf->Cell(20,10,'Prom',1);
$pdf->Ln();

$pdf->SetFont('Arial','',12);
while($row = $result->fetch_assoc()){
    $pdf->Cell(50,10,$row['materia'],1);
    $pdf->Cell(20,10,$row['clave'],1);
    $pdf->Cell(20,10,$row['creditos'],1);
    $pdf->Cell(20,10,$row['parcial1'],1);
    $pdf->Cell(20,10,$row['parcial2'],1);
    $pdf->Cell(20,10,$row['parcial3'],1);
    $pdf->Cell(20,10,$row['final'],1);
    $pdf->Cell(20,10,$row['promedio'],1);
    $pdf->Ln();
}

$pdf->Output();
