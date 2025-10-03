<?php
session_start();
include("../config/db.php");


if ($_SESSION['rol'] != 'profesor') {
    header("Location: ../index.php");
    exit;
}


require('../includes/fpdf/fpdf.php');


if (!isset($_GET['grupo_id']) || empty($_GET['grupo_id'])) {
    die("No se especificó un grupo.");
}

$grupo_id = intval($_GET['grupo_id']);


$grupo = $conn->query("
    SELECT g.id, m.nombre AS materia, u.nombre AS profesor
    FROM grupos g
    JOIN materias m ON g.materia_id = m.id
    JOIN profesores pr ON g.profesor_id = pr.id
    JOIN usuarios u ON pr.usuario_id = u.id
    WHERE g.id='$grupo_id'
")->fetch_assoc();

if (!$grupo) die("Grupo no encontrado.");


$alumnos = $conn->query("
    SELECT i.id AS inscripcion_id, u.nombre, c.parcial1, c.parcial2, c.parcial3, c.promedio
    FROM inscripciones i
    JOIN alumnos a ON i.alumno_id=a.id
    JOIN usuarios u ON a.usuario_id=u.id
    LEFT JOIN calificaciones c ON i.id=c.inscripcion_id
    WHERE i.grupo_id='$grupo_id'
");


$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);


$pdf->Cell(0,10,'Calificaciones de '.$grupo['materia'],0,1,'C');
$pdf->SetFont('Arial','',12);
$pdf->Cell(0,10,'Profesor: '.$grupo['profesor'],0,1,'C');
$pdf->Ln(5);


$pdf->SetFont('Arial','B',12);
$pdf->Cell(60,10,'Alumno',1,0,'C');
$pdf->Cell(30,10,'Parcial 1',1,0,'C');
$pdf->Cell(30,10,'Parcial 2',1,0,'C');
$pdf->Cell(30,10,'Parcial 3',1,0,'C');
$pdf->Cell(30,10,'Promedio',1,1,'C');


$pdf->SetFont('Arial','',12);
while($a = $alumnos->fetch_assoc()){
    $pdf->Cell(60,10,utf8_decode($a['nombre']),1,0);
    $pdf->Cell(30,10,$a['parcial1'] ?? '-',1,0,'C');
    $pdf->Cell(30,10,$a['parcial2'] ?? '-',1,0,'C');
    $pdf->Cell(30,10,$a['parcial3'] ?? '-',1,0,'C');
    $pdf->Cell(30,10,$a['promedio'] ?? '-',1,1,'C');
}


$pdf->Output('I','Calificaciones_'.$grupo['materia'].'.pdf');
exit;
?>
