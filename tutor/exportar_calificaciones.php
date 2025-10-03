<?php
session_start();
include("../config/db.php");


if(!isset($_POST['alumno_id']) || empty($_POST['alumno_id'])){
    $_SESSION['mensaje'] = [
        'tipo' => 'error',
        'texto' => 'Alumno no seleccionado para exportar.'
    ];
    header("Location: calificaciones.php");
    exit;
}

$alumno_id = $_POST['alumno_id'];


$stmtAlumno = $conn->prepare("
    SELECT u.nombre AS alumno_nombre
    FROM alumnos a
    JOIN usuarios u ON a.usuario_id = u.id
    WHERE a.id = ?
");
$stmtAlumno->bind_param("i", $alumno_id);
$stmtAlumno->execute();
$alumno = $stmtAlumno->get_result()->fetch_assoc();
$stmtAlumno->close();

$alumno_nombre = $alumno['alumno_nombre'] ?? 'Alumno';


$stmt = $conn->prepare("
    SELECT m.nombre AS materia, c.parcial1, c.parcial2, c.parcial3, c.promedio
    FROM calificaciones c
    JOIN inscripciones i ON c.inscripcion_id = i.id
    JOIN grupos g ON i.grupo_id = g.id
    JOIN materias m ON g.materia_id = m.id
    WHERE i.alumno_id = ?
    ORDER BY m.nombre ASC
");
$stmt->bind_param("i", $alumno_id);
$stmt->execute();
$result = $stmt->get_result();


require('../includes/fpdf/fpdf.php');


$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);

$pdf->Cell(0,10,"Calificaciones de $alumno_nombre",0,1,'C');
$pdf->Ln(5);


$pdf->SetFont('Arial','B',12);
$pdf->SetFillColor(44,82,130); 
$pdf->SetTextColor(255,255,255);
$pdf->Cell(50,10,'Materia',1,0,'C',true);
$pdf->Cell(30,10,'Parcial 1',1,0,'C',true);
$pdf->Cell(30,10,'Parcial 2',1,0,'C',true);
$pdf->Cell(30,10,'Parcial 3',1,0,'C',true);
$pdf->Cell(30,10,'Final',1,1,'C',true);


$pdf->SetFont('Arial','',12);
$pdf->SetTextColor(0,0,0);

if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
   
        if($row['promedio'] >= 6){
            $pdf->SetFillColor(198,246,213); 
        } else {
            $pdf->SetFillColor(254,215,215);
        }

        $pdf->Cell(50,10,$row['materia'],1,0,'C',false);
        $pdf->Cell(30,10,$row['parcial1'],1,0,'C',false);
        $pdf->Cell(30,10,$row['parcial2'],1,0,'C',false);
        $pdf->Cell(30,10,$row['parcial3'],1,0,'C',false);
        $pdf->Cell(30,10,$row['promedio'],1,1,'C',true);
    }
}else{
    $pdf->Cell(170,10,'No hay calificaciones registradas',1,1,'C',false);
}


$pdf->Output('I','calificaciones_'.$alumno_id.'.pdf');

$stmt->close();
?>
