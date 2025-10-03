<?php
session_start();
include("../config/db.php");


if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header("Location: ../index.php");
    exit;
}


if (!isset($_GET['id']) || !isset($_GET['grupo_id'])) {
    header("Location: seleccionar_grupo.php");
    exit;
}

$horario_id = intval($_GET['id']);
$grupo_id = intval($_GET['grupo_id']);


$stmt = $conn->prepare("DELETE FROM horarios WHERE id = ?");
$stmt->bind_param("i", $horario_id);
$stmt->execute();
$stmt->close();


header("Location: horarios_grupo.php?id=$grupo_id");
exit;
?>
