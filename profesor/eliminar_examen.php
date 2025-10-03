<?php
session_start();
include("../config/db.php");

if ($_SESSION['rol'] != 'profesor') {
    header("Location: ../index.php");
    exit;
}

if(!isset($_GET['id'])) {
    $_SESSION['mensaje'] = [
        'tipo' => 'error',
        'texto' => 'ID de examen no proporcionado.'
    ];
    header("Location: examenes.php");
    exit;
}

$examen_id = $_GET['id'];


$stmt = $conn->prepare("DELETE FROM examenes WHERE id = ?");
$stmt->bind_param("i", $examen_id);

if($stmt->execute()) {
    $_SESSION['mensaje'] = [
        'tipo' => 'success',
        'texto' => 'Examen eliminado correctamente.'
    ];
} else {
    $_SESSION['mensaje'] = [
        'tipo' => 'error',
        'texto' => 'Error al eliminar el examen. Puede que tenga relaciones en la base de datos.'
    ];
}

$stmt->close();
header("Location: examenes.php");
exit;
?>

