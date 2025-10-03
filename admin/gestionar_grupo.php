<?php
session_start();
include("../config/db.php");

if ($_SESSION['rol'] != 'admin' && $_SESSION['rol'] != 'profesor') {
    header("Location: ../index.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: grupos.php");
    exit;
}

$grupo_id = $_GET['id'];


$sql = "SELECT m.nombre AS materia FROM grupos g 
        JOIN materias m ON g.materia_id=m.id 
        WHERE g.id='$grupo_id'";
$res = $conn->query($sql);
$grupo = $res->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $dia = $_POST['dia'];
    $hora_inicio = $_POST['hora_inicio'];
    $hora_fin = $_POST['hora_fin'];

    $stmt = $conn->prepare("INSERT INTO grupo_horarios (grupo_id, dia, hora_inicio, hora_fin) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $grupo_id, $dia, $hora_inicio, $hora_fin);
    $stmt->execute();
}


if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM grupo_horarios WHERE id='$id'");
}

include("../includes/header.php");
?>

<h1 class="text-2xl font-bold mb-4">Gestionar Horarios - <?= $grupo['materia'] ?></h1>

<form method="POST" class="bg-white p-4 rounded shadow mb-4">
    <label class="block mb-2">Día:</label>
    <select name="dia" class="border p-2 w-full mb-2" required>
        <option value="">Seleccionar</option>
        <option value="Lunes">Lunes</option>
        <option value="Martes">Martes</option>
        <option value="Miércoles">Miércoles</option>
        <option value="Jueves">Jueves</option>
        <option value="Viernes">Viernes</option>
    </select>

    <label class="block mb-2">Hora inicio:</label>
    <input type="time" name="hora_inicio" class="border p-2 w-full mb-2" required>

    <label class="block mb-2">Hora fin:</label>
    <input type="time" name="hora_fin" class="border p-2 w-full mb-2" required>

    <button type="submit" class="bg-blue-900 text-white px-4 py-2 rounded">Agregar</button>
</form>

<h2 class="text-xl font-semibold mb-2">Horarios asignados</h2>
<table class="min-w-full bg-white rounded shadow">
    <thead class="bg-blue-900 text-white">
        <tr>
            <th class="py-2 px-4 border">Día</th>
            <th class="py-2 px-4 border">Inicio</th>
            <th class="py-2 px-4 border">Fin</th>
            <th class="py-2 px-4 border">Acción</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $horarios = $conn->query("SELECT * FROM grupo_horarios WHERE grupo_id='$grupo_id' ORDER BY FIELD(dia,'Lunes','Martes','Miércoles','Jueves','Viernes'), hora_inicio");
        while ($h = $horarios->fetch_assoc()):
        ?>
            <tr class="text-center">
                <td class="border py-2 px-4"><?= $h['dia'] ?></td>
                <td class="border py-2 px-4"><?= $h['hora_inicio'] ?></td>
                <td class="border py-2 px-4"><?= $h['hora_fin'] ?></td>
                <td class="border py-2 px-4">
                    <a href="gestionar_grupo.php?id=<?= $grupo_id ?>&delete=<?= $h['id'] ?>" class="text-red-600 font-bold">Eliminar</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include("../includes/footer.php"); ?>
