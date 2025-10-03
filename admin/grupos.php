<?php
session_start();
include("../config/db.php");

// Solo admin puede acceder
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

// Obtener todos los grupos con su materia y profesor
$grupos = $conn->query("
    SELECT g.id, m.nombre AS materia, u.nombre AS profesor
    FROM grupos g
    JOIN materias m ON g.materia_id = m.id
    JOIN profesores p ON g.profesor_id = p.id
    JOIN usuarios u ON p.usuario_id = u.id
    ORDER BY m.nombre ASC
");

include("../includes/header.php");
?>

<h1 class="text-3xl font-bold text-blue-900 mb-6">Grupos</h1>

<a href="agregar_grupo.php" class="bg-green-600 text-white p-2 rounded-lg hover:bg-green-500 inline-block mb-4">➕ Agregar Grupo</a>

<div class="overflow-x-auto">
    <table class="min-w-full bg-white rounded-lg shadow">
        <thead class="bg-blue-900 text-white">
            <tr>
                <th class="py-2 px-4 border-b">Materia</th>
                <th class="py-2 px-4 border-b">Profesor</th>
                <th class="py-2 px-4 border-b">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while($g = $grupos->fetch_assoc()): ?>
            <tr class="text-center hover:bg-gray-100">
                <td class="border-b py-2 px-4"><?= $g['materia'] ?></td>
                <td class="border-b py-2 px-4"><?= $g['profesor'] ?></td>
                <td class="border-b py-2 px-4">
                 
                    <a href="horarios_grupo.php?id=<?= $g['id'] ?>" class="text-blue-600 hover:underline">Configurar Horarios</a> |
                    <a href="editar_grupo.php?id=<?= $g['id'] ?>" class="text-yellow-600 hover:underline">Editar</a> |
                    <a href="eliminar_grupo.php?id=<?= $g['id'] ?>" class="text-red-600 hover:underline">Eliminar</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include("../includes/footer.php"); ?>
