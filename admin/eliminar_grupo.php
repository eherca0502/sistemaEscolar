<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) header("Location: grupos.php");

$stmt = $conn->prepare("DELETE FROM grupos WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

header("Location: grupos.php?msg=eliminado");
exit;
