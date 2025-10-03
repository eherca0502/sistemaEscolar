<?php
session_start();
include("../config/db.php");

if ($_SESSION['rol'] != 'alumno') {
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT id FROM alumnos WHERE usuario_id='$user_id'";
$res = $conn->query($sql);
$alumno = $res->fetch_assoc();

include("../includes/header.php");

if (!$alumno): ?>
    <div class="text-center mt-10">
        <p class="text-red-600 font-bold text-xl">No hay alumno vinculado a este usuario.</p>
    </div>
<?php
    include("../includes/footer.php");
    exit;
endif;

$alumno_id = $alumno['id'];

$query = "
SELECT m.nombre AS materia, h.dia, h.hora_inicio, h.hora_fin
FROM inscripciones i
JOIN grupos g ON i.grupo_id = g.id
JOIN materias m ON g.materia_id = m.id
JOIN horarios h ON g.id = h.grupo_id
WHERE i.alumno_id = '$alumno_id'
ORDER BY FIELD(h.dia, 'Lunes','Martes','Miércoles','Jueves','Viernes'), h.hora_inicio
";

$result = $conn->query($query);

$horarios = [];

while($row = $result->fetch_assoc()) {
    $materia = $row['materia'];
    $dia = $row['dia'];
    $hora = date("H:i", strtotime($row['hora_inicio'])) . " - " . date("H:i", strtotime($row['hora_fin']));
    $horarios[$materia][$dia][] = $hora;
}
?>

<h1 class="text-3xl font-bold text-blue-900 mb-6">Mi Horario</h1>

<div class="overflow-x-auto">
    <table class="min-w-full bg-white rounded-lg shadow">
        <thead class="bg-blue-900 text-white">
            <tr class="text-center">
                <th class="py-2 px-4 border-b">Materia</th>
                <th class="py-2 px-4 border-b">Lunes</th>
                <th class="py-2 px-4 border-b">Martes</th>
                <th class="py-2 px-4 border-b">Miércoles</th>
                <th class="py-2 px-4 border-b">Jueves</th>
                <th class="py-2 px-4 border-b">Viernes</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($horarios)): ?>
                <?php foreach($horarios as $materia => $dias): ?>
                    <tr class="text-center hover:bg-gray-100">
                        <td class="border-b py-2 px-4 font-bold"><?= $materia ?></td>
                        <?php foreach(['Lunes','Martes','Miércoles','Jueves','Viernes'] as $d): ?>
                            <td class="border-b py-2 px-4">
                                <?= isset($dias[$d]) ? implode("<br>", $dias[$d]) : "" ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center py-4 text-gray-600">No tienes horarios asignados</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include("../includes/footer.php"); ?>
