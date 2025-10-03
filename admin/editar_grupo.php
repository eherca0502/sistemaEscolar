<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) header("Location: grupos.php");

$gruposRes = $conn->prepare("SELECT * FROM grupos WHERE id=?");
$gruposRes->bind_param("i", $id);
$gruposRes->execute();
$result = $gruposRes->get_result();
$grupo = $result->fetch_assoc();
if(!$grupo) header("Location: grupos.php");

$materias = $conn->query("SELECT * FROM materias");
$profesores = $conn->query("
    SELECT pr.id, u.nombre 
    FROM profesores pr
    JOIN usuarios u ON pr.usuario_id = u.id
");

if(isset($_POST['editar'])){
    $materia_id = $_POST['materia_id'];
    $profesor_id = $_POST['profesor_id'];
    $horario = $_POST['horario'];

    $stmt = $conn->prepare("UPDATE grupos SET materia_id=?, profesor_id=?, horario=? WHERE id=?");
    $stmt->bind_param("iisi", $materia_id, $profesor_id, $horario, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: grupos.php?msg=editado");
    exit;
}

include("../includes/header.php");
?>

<h1 class="text-3xl font-bold text-blue-900 mb-6">Editar Grupo</h1>

<form method="post" class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <select name="materia_id" required class="border p-2 rounded-lg focus:ring-2 focus:ring-blue-500">
        <?php while($m = $materias->fetch_assoc()): ?>
            <option value="<?= $m['id'] ?>" <?= $grupo['materia_id']==$m['id'] ? "selected" : "" ?>><?= $m['nombre'] ?></option>
        <?php endwhile; ?>
    </select>

    <select name="profesor_id" required class="border p-2 rounded-lg focus:ring-2 focus:ring-blue-500">
        <?php while($pr = $profesores->fetch_assoc()): ?>
            <option value="<?= $pr['id'] ?>" <?= $grupo['profesor_id']==$pr['id'] ? "selected" : "" ?>><?= $pr['nombre'] ?></option>
        <?php endwhile; ?>
    </select>

    <input type="text" name="horario" value="<?= $grupo['horario'] ?>" required class="border p-2 rounded-lg focus:ring-2 focus:ring-blue-500">

    <button type="submit" name="editar" class="bg-blue-600 text-white p-2 rounded-lg hover:bg-blue-500 transition">Guardar Cambios</button>
</form>

<?php include("../includes/footer.php"); ?>
