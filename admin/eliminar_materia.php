<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    header("Location: materias.php");
    exit;
}

$stmt = $conn->prepare("DELETE FROM materias WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

header("Location: materias.php?msg=eliminado");
exit;
