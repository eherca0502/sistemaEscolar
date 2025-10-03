<?php
session_start();
include("../config/db.php");

if ($_SESSION['rol'] != 'profesor') {
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$prof = $conn->query("SELECT id FROM profesores WHERE usuario_id='$user_id'")->fetch_assoc();
$prof_id = $prof['id'];


$grupos = $conn->query("SELECT g.id, m.nombre AS materia FROM grupos g JOIN materias m ON g.materia_id=m.id WHERE g.profesor_id='$prof_id'");
?>

<?php include("../includes/header.php"); ?>

<h1 class="text-3xl font-bold text-blue-900 mb-6">Lista de Alumnos</h1>

<form method="get" class="mb-6">
    <select name="grupo_id" class="border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-500">
        <option value="">Selecciona un grupo</option>
        <?php while($g = $grupos->fetch_assoc()): ?>
            <option value="<?= $g['id'] ?>" <?= (isset($_GET['grupo_id']) && $_GET['grupo_id']==$g['id']) ? 'selected' : '' ?>>
                <?= $g['materia'] ?>
            </option>
        <?php endwhile; ?>
    </select>
    <button type="submit" class="bg-blue-900 text-white p-2 rounded-lg hover:bg-blue-800 transition">Ver Alumnos</button>
</form>

<?php
if(isset($_GET['grupo_id']) && $_GET['grupo_id'] != ''){
    $grupo_id = $_GET['grupo_id'];

    $alumnos = $conn->query("
        SELECT a.id AS alumno_id, u.nombre, a.matricula, a.carrera, a.semestre
        FROM inscripciones i
        JOIN alumnos a ON i.alumno_id = a.id
        JOIN usuarios u ON a.usuario_id = u.id
        WHERE i.grupo_id = '$grupo_id'
    ");
?>
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white rounded-lg shadow">
            <thead class="bg-blue-900 text-white">
                <tr>
                    <th class="py-2 px-4 border-b">Nombre</th>
                    <th class="py-2 px-4 border-b">Matrícula</th>
                    <th class="py-2 px-4 border-b">Carrera</th>
                    <th class="py-2 px-4 border-b">Semestre</th>
                </tr>
            </thead>
            <tbody>
                <?php if($alumnos->num_rows > 0): ?>
                    <?php while($a = $alumnos->fetch_assoc()): ?>
                        <tr class="text-center hover:bg-gray-100">
                            <td class="border-b py-2 px-4"><?= $a['nombre'] ?></td>
                            <td class="border-b py-2 px-4"><?= $a['matricula'] ?></td>
                            <td class="border-b py-2 px-4"><?= $a['carrera'] ?></td>
                            <td class="border-b py-2 px-4"><?= $a['semestre'] ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center py-4">No hay alumnos inscritos en este grupo.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php } ?>

<?php include("../includes/footer.php"); ?>
