<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

// Obtener materias y profesores para los select
$materias = $conn->query("SELECT id, nombre FROM materias ORDER BY nombre ASC");
$profesores = $conn->query("
    SELECT p.id, u.nombre 
    FROM profesores p 
    JOIN usuarios u ON p.usuario_id = u.id 
    ORDER BY u.nombre ASC
");

$msg = '';
if (isset($_POST['agregar'])) {
    $materia_id = intval($_POST['materia_id']);
    $profesor_id = intval($_POST['profesor_id']);

    if ($materia_id && $profesor_id) {
        $stmt = $conn->prepare("INSERT INTO grupos (materia_id, profesor_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $materia_id, $profesor_id);
        if ($stmt->execute()) {
            $msg = "Grupo agregado correctamente";
        } else {
            $msg = "Error al agregar grupo";
        }
        $stmt->close();
    } else {
        $msg = "Selecciona una materia y un profesor";
    }
}

include("../includes/header.php");
?>

<h1 class="text-3xl font-bold text-blue-900 mb-6">Agregar Nuevo Grupo</h1>

<?php if($msg): ?>
    <div class="mb-4 p-2 bg-green-200 text-green-800 rounded"><?= $msg ?></div>
<?php endif; ?>

<form method="post" class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <select name="materia_id" required class="border p-2 rounded-lg focus:ring-2 focus:ring-blue-500">
        <option value="">Selecciona Materia</option>
        <?php while($m = $materias->fetch_assoc()): ?>
            <option value="<?= $m['id'] ?>"><?= $m['nombre'] ?></option>
        <?php endwhile; ?>
    </select>

    <select name="profesor_id" required class="border p-2 rounded-lg focus:ring-2 focus:ring-blue-500">
        <option value="">Selecciona Profesor</option>
        <?php while($p = $profesores->fetch_assoc()): ?>
            <option value="<?= $p['id'] ?>"><?= $p['nombre'] ?></option>
        <?php endwhile; ?>
    </select>

    <button type="submit" name="agregar" class="bg-green-600 text-white p-2 rounded-lg hover:bg-green-500 transition col-span-2">Agregar Grupo</button>
</form>

<a href="grupos.php" class="mt-4 inline-block bg-gray-600 text-white p-2 rounded-lg hover:bg-gray-500">⬅️ Volver a Grupos</a>

<?php include("../includes/footer.php"); ?>
