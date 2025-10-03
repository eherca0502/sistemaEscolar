<?php
session_start();
include("../config/db.php");

if ($_SESSION['rol'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: materias.php");
    exit;
}

$id = intval($_GET['id']);


$stmt = $conn->prepare("SELECT * FROM materias WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$materia = $result->fetch_assoc();

if (!$materia) {
    header("Location: materias.php");
    exit;
}

if (isset($_POST['guardar'])) {
    $nombre = $_POST['nombre'];

    $stmt = $conn->prepare("UPDATE materias SET nombre = ? WHERE id = ?");
    $stmt->bind_param("si", $nombre, $id);
    $stmt->execute();

    header("Location: materias.php");
    exit;
}

include("../includes/header.php");
?>

<h1 class="text-3xl font-bold text-blue-900 mb-6">Editar Materia</h1>

<form method="post" class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
    <input type="text" name="nombre" 
           value="<?= htmlspecialchars($materia['nombre']) ?>" 
           placeholder="Nombre de la materia"
           class="border p-2 rounded-lg focus:ring-2 focus:ring-blue-500" required>
    <button type="submit" name="guardar"
            class="bg-blue-600 text-white p-2 rounded-lg hover:bg-blue-500 transition">Guardar Cambios</button>
    <a href="materias.php" 
       class="bg-gray-600 text-white p-2 rounded-lg hover:bg-gray-500 transition text-center">Cancelar</a>
</form>

<?php include("../includes/footer.php"); ?>
