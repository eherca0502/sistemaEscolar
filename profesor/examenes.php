<?php
session_start();
include("../config/db.php");


if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'profesor') {
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];


$profesor = $conn->query("SELECT id FROM profesores WHERE usuario_id = '$user_id'")->fetch_assoc();
$profesor_id = $profesor['id'] ?? null;

if (!$profesor_id) {
    $_SESSION['mensaje'] = [
        'tipo' => 'error',
        'texto' => 'Profesor no encontrado.'
    ];
    header("Location: ../index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guardar'])) {
    $grupo_id = $_POST['grupo_id'];
    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];

    $getMateria = $conn->prepare("SELECT materia_id FROM grupos WHERE id = ?");
    $getMateria->bind_param("i", $grupo_id);
    $getMateria->execute();
    $getMateria->bind_result($materia_id);
    $getMateria->fetch();
    $getMateria->close();

    if ($materia_id) {
        
        $stmt = $conn->prepare("INSERT INTO examenes (grupo_id, materia_id, fecha, hora) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiss", $grupo_id, $materia_id, $fecha, $hora);

        if ($stmt->execute()) {
            $_SESSION['mensaje'] = [
                'tipo' => 'success',
                'texto' => '✅ Examen programado correctamente.'
            ];
        } else {
            $_SESSION['mensaje'] = [
                'tipo' => 'error',
                'texto' => 'Error al programar examen. Revisa los datos o la base de datos.'
            ];
        }

        $stmt->close();
    } else {
        $_SESSION['mensaje'] = [
            'tipo' => 'error',
            'texto' => 'No se encontró la materia del grupo seleccionado.'
        ];
    }

    header("Location: examenes.php");
    exit;
}


$grupos = $conn->query("
    SELECT g.id AS grupo_id, m.nombre AS materia, g.horario
    FROM grupos g
    JOIN materias m ON g.materia_id = m.id
    WHERE g.profesor_id = '$profesor_id'
    ORDER BY m.nombre ASC
");


$examenes = $conn->query("
    SELECT e.id, m.nombre AS materia, g.horario, e.fecha, e.hora
    FROM examenes e
    JOIN grupos g ON e.grupo_id = g.id
    JOIN materias m ON g.materia_id = m.id
    WHERE g.profesor_id = '$profesor_id'
    ORDER BY e.fecha ASC
");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Programar Exámenes</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
<div class="max-w-5xl mx-auto bg-white shadow-lg rounded-lg p-6">
    <h1 class="text-2xl font-bold text-blue-900 mb-4">📅 Programar Exámenes</h1>

    
    <?php if(isset($_SESSION['mensaje'])): ?>
        <div class="mb-4 p-4 rounded 
            <?= $_SESSION['mensaje']['tipo'] === 'success' 
                ? 'bg-green-100 border-l-4 border-green-500 text-green-700' 
                : 'bg-red-100 border-l-4 border-red-500 text-red-700' ?>">
            <?= $_SESSION['mensaje']['texto'] ?>
        </div>
        <?php unset($_SESSION['mensaje']); ?>
    <?php endif; ?>

    <form method="post" class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div>
            <label class="block mb-2 font-semibold">Grupo / Materia:</label>
            <select name="grupo_id" required class="border border-gray-300 rounded-lg w-full p-2">
                <option value="">-- Selecciona --</option>
                <?php while($g = $grupos->fetch_assoc()): ?>
                    <option value="<?= $g['grupo_id'] ?>">
                        <?= $g['materia'] ?> (<?= $g['horario'] ?>)
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div>
            <label class="block mb-2 font-semibold">Fecha:</label>
            <input type="date" name="fecha" required class="border border-gray-300 rounded-lg w-full p-2">
        </div>

        <div>
            <label class="block mb-2 font-semibold">Hora:</label>
            <input type="time" name="hora" required class="border border-gray-300 rounded-lg w-full p-2">
        </div>

        <div class="md:col-span-3">
            <button type="submit" name="guardar" class="bg-blue-900 text-white px-4 py-2 rounded-lg hover:bg-blue-800 transition">
                Guardar Examen
            </button>
        </div>
    </form>

 
    <form method="post" action="exportar_examenes.php" class="mb-6">
        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-500 transition">
            📄 Exportar Exámenes a PDF
        </button>
    </form>

  
    <h2 class="text-xl font-bold text-gray-700 mb-3">📌 Exámenes Programados</h2>
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border rounded-lg shadow">
            <thead class="bg-blue-900 text-white">
            <tr>
                <th class="py-2 px-4">Materia</th>
                <th class="py-2 px-4">Horario</th>
                <th class="py-2 px-4">Fecha</th>
                <th class="py-2 px-4">Hora</th>
                <th class="py-2 px-4">Acciones</th>
            </tr>
            </thead>
            <tbody>
            <?php if($examenes->num_rows > 0): ?>
                <?php while($ex = $examenes->fetch_assoc()): ?>
                    <tr class="text-center border-t hover:bg-gray-50">
                        <td class="py-2 px-4"><?= $ex['materia'] ?></td>
                        <td class="py-2 px-4"><?= $ex['horario'] ?></td>
                        <td class="py-2 px-4"><?= date("d/m/Y", strtotime($ex['fecha'])) ?></td>
                        <td class="py-2 px-4"><?= $ex['hora'] ?></td>
                        <td class="py-2 px-4">
                            <a href="eliminar_examen.php?id=<?= $ex['id'] ?>" 
                               class="bg-red-600 text-white px-3 py-1 rounded-lg hover:bg-red-500 transition"
                               onclick="return confirm('¿Seguro que deseas eliminar este examen?');">
                                ❌ Eliminar
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5" class="text-center py-3">No hay exámenes programados</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
