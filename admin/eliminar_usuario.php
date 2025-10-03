<?php

session_start();
include("../config/db.php");

if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    header("Location: usuarios.php?err=invalid_id");
    exit;
}


$del1 = $conn->prepare("DELETE FROM tutor_alumno WHERE tutor_id = ?");
$del1->bind_param("i", $id);
$del1->execute();
$del1->close();


$alumnoCheck = $conn->prepare("SELECT id FROM alumnos WHERE usuario_id = ?");
$alumnoCheck->bind_param("i",$id);
$alumnoCheck->execute();
$alRes = $alumnoCheck->get_result();
if ($alRes && $alRes->num_rows) {
    $alRow = $alRes->fetch_assoc();
    $alumno_id = $alRow['id'];
    $delTutorAlumno = $conn->prepare("DELETE FROM tutor_alumno WHERE alumno_id = ?");
    $delTutorAlumno->bind_param("i", $alumno_id);
    $delTutorAlumno->execute();
    $delTutorAlumno->close();

 
    $delAl = $conn->prepare("DELETE FROM alumnos WHERE id = ?");
    $delAl->bind_param("i", $alumno_id);
    $delAl->execute();
    $delAl->close();
}
$alumnoCheck->close();


$delProf = $conn->prepare("DELETE FROM profesores WHERE usuario_id = ?");
$delProf->bind_param("i", $id);
$delProf->execute();
$delProf->close();


$delUser = $conn->prepare("DELETE FROM usuarios WHERE id = ?");
$delUser->bind_param("i", $id);
$delUser->execute();
$delUser->close();

header("Location: usuarios.php?msg=eliminado");
exit;
