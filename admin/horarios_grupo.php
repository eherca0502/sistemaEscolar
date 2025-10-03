<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

// Validar que venga el id del grupo
if (!isset($_GET['id'])) {
    header("Location: seleccionar_grupo.php");
    exit;
}

$grupo_id = intval($_GET['id']);

// Obtener info del grupo
$grupo = $conn->query("
    SELECT g.id, m.nombre AS materia, u.nombre AS profesor
    FROM grupos g
    JOIN materias m ON g.materia_id = m.id
    JOIN profesores p ON g.profesor_id = p.id
    JOIN usuarios u ON p.usuario_id = u.id
    WHERE g.id = $grupo_id
")->fetch_assoc();

if (!$grupo) {
    echo "<p class='text-red-600'>Grupo no encontrado</p>";
    exit;
}

// Agregar horario
if (isset($_POST['agregar'])) {
    $dia = $_POST['dia'];
    $hora_inicio = $_POST['hora_inicio'];
    $hora_fin = $_POST['hora_fin'];

    $stmt = $conn->prepare("INSERT INTO horarios (grupo_id, dia, hora_inicio, hora_fin) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $grupo_id, $dia, $hora_inicio, $hora_fin);
    $stmt->execute();
    $stmt->close();

    $msg = "Horario agregado correctamente";
}

// Obtener horarios existentes
$horarios = $conn->query("
    SELECT * FROM horarios 
    WHERE grupo_id = $grupo_id 
    ORDER BY FIELD(dia,'Lunes','Martes','Miércoles','Jueves','Viernes'), hora_inicio
");

include("../includes/header.php");
?>

<h1 class="text-3xl font-bold text-blue-900 mb-6">
    Horarios del Grupo: <?= $grupo['materia'] ?> (Profesor: <?= $grupo['profesor'] ?>)
</h1>

<?php if(isset($msg)): ?>
<div class="mb-4 p-2 bg-green-200 text-green-800 rounded"><?= $msg ?></div>
<?php endif; ?>

<form method="post" class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <select name="dia" required class="border p-2 rounded-lg focus:ring-2 focus:ring-blue-500">
        <option value="">Selecciona Día</option>
        <option value="Lunes">Lunes</option>
        <option value="Martes">Martes</option>
        <option value="Miércoles">Miércoles</option>
        <option value="Jueves">Jueves</option>
        <option value="Viernes">Viernes</option>
    </select>

    <input type="time" name="hora_inicio" required class="border p-2 rounded-lg focus:ring-2 focus:ring-blue-500">
    <input type="time" name="hora_fin" required class="border p-2 rounded-lg focus:ring-2 focus:ring-blue-500">

    <button type="submit" name="agregar" class="bg-green-600 text-white p-2 rounded-lg hover:bg-green-500 transition">Agregar</button>
</form>

<div class="overflow-x-auto">
    <table class="min-w-full bg-white rounded-lg shadow">
        <thead class="bg-blue-900 text-white">
            <tr>
                <th class="py-2 px-4 border-b">Día</th>
                <th class="py-2 px-4 border-b">Hora Inicio</th>
                <th class="py-2 px-4 border-b">Hora Fin</th>
                <th class="py-2 px-4 border-b">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while($h = $horarios->fetch_assoc()): ?>
            <tr class="text-center hover:bg-gray-100">
                <td class="border-b py-2 px-4"><?= $h['dia'] ?></td>
                <td class="border-b py-2 px-4"><?= $h['hora_inicio'] ?></td>
                <td class="border-b py-2 px-4"><?= $h['hora_fin'] ?></td>
                <td class="border-b py-2 px-4">
                    <a href="eliminar_horario.php?id=<?= $h['id'] ?>&grupo_id=<?= $grupo_id ?>" 
                       class="text-red-600 hover:underline">Eliminar</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<a href="seleccionar_grupo.php" class="mt-4 inline-block bg-gray-600 text-white p-2 rounded-lg hover:bg-gray-500">
    ⬅️ Volver a Seleccionar Grupo
</a>

<?php include("../includes/footer.php"); ?>
