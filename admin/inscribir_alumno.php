<?php
session_start();
include("../config/db.php");

if ($_SESSION['rol'] != 'admin') {
    header("Location: ../index.php");
    exit;
}


if(isset($_POST['inscribir'])){
    $alumno_id = $_POST['alumno_id'];
    $grupo_id = $_POST['grupo_id'];


    $check = $conn->prepare("SELECT id FROM inscripciones WHERE alumno_id = ? AND grupo_id = ?");
    $check->bind_param("ii", $alumno_id, $grupo_id);
    $check->execute();
    $res = $check->get_result();
    if($res->num_rows == 0){
        $insert = $conn->prepare("INSERT INTO inscripciones (alumno_id, grupo_id) VALUES (?, ?)");
        $insert->bind_param("ii", $alumno_id, $grupo_id);
        $insert->execute();
        $insert->close();
        $msg = "Alumno inscrito correctamente.";
    } else {
        $msg = "El alumno ya está inscrito en este grupo.";
    }
    $check->close();
}


if(isset($_GET['eliminar_id'])){
    $id = intval($_GET['eliminar_id']);
    $del = $conn->prepare("DELETE FROM inscripciones WHERE id = ?");
    $del->bind_param("i", $id);
    $del->execute();
    $del->close();
    header("Location: inscribir_alumno.php");
    exit;
}


$alumnos = $conn->query("
    SELECT a.id, u.nombre 
    FROM alumnos a
    JOIN usuarios u ON a.usuario_id = u.id
");

$grupos = $conn->query("
    SELECT g.id, m.nombre AS materia, u.nombre AS profesor, g.horario
    FROM grupos g
    JOIN materias m ON g.materia_id = m.id
    JOIN profesores pr ON g.profesor_id = pr.id
    JOIN usuarios u ON pr.usuario_id = u.id
");

$inscripciones = $conn->query("
    SELECT i.id, u.nombre AS alumno, m.nombre AS materia, u2.nombre AS profesor
    FROM inscripciones i
    JOIN alumnos a ON i.alumno_id = a.id
    JOIN usuarios u ON a.usuario_id = u.id
    JOIN grupos g ON i.grupo_id = g.id
    JOIN materias m ON g.materia_id = m.id
    JOIN profesores pr ON g.profesor_id = pr.id
    JOIN usuarios u2 ON pr.usuario_id = u2.id
");

include("../includes/header.php");
?>

<h1 class="text-3xl font-bold text-blue-900 mb-6">Inscribir Alumnos en Grupos</h1>

<?php if(isset($msg)): ?>
    <div class="bg-green-200 text-green-800 p-3 rounded-lg mb-4"><?= $msg ?></div>
<?php endif; ?>

<form method="post" class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <select name="alumno_id" required class="border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-500">
        <option value="">Selecciona Alumno</option>
        <?php while($a = $alumnos->fetch_assoc()): ?>
            <option value="<?= $a['id'] ?>"><?= $a['nombre'] ?></option>
        <?php endwhile; ?>
    </select>

    <select name="grupo_id" required class="border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-500">
        <option value="">Selecciona Grupo</option>
        <?php while($g = $grupos->fetch_assoc()): ?>
            <option value="<?= $g['id'] ?>"><?= $g['materia'] ?> - <?= $g['profesor'] ?> (<?= $g['horario'] ?>)</option>
        <?php endwhile; ?>
    </select>

    <button type="submit" name="inscribir" class="bg-green-600 text-white p-2 rounded-lg hover:bg-green-500 transition">Inscribir</button>
</form>

<div class="overflow-x-auto">
    <table class="min-w-full bg-white rounded-lg shadow">
        <thead class="bg-blue-900 text-white">
            <tr>
                <th class="py-2 px-4 border-b">Alumno</th>
                <th class="py-2 px-4 border-b">Materia</th>
                <th class="py-2 px-4 border-b">Profesor</th>
                <th class="py-2 px-4 border-b">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while($i = $inscripciones->fetch_assoc()): ?>
                <tr class="text-center hover:bg-gray-100">
                    <td class="border-b py-2 px-4"><?= $i['alumno'] ?></td>
                    <td class="border-b py-2 px-4"><?= $i['materia'] ?></td>
                    <td class="border-b py-2 px-4"><?= $i['profesor'] ?></td>
                    <td class="border-b py-2 px-4">
                        <a href="inscribir_alumno.php?eliminar_id=<?= $i['id'] ?>" 
                           onclick="return confirm('¿Seguro que quieres eliminar esta inscripción?');"
                           class="text-red-600 hover:text-red-800">🗑️ Eliminar</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include("../includes/footer.php"); ?>
