<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

include("../config/db.php");
include("../includes/header.php");
?>

<h1 class="text-3xl font-bold text-blue-900 mb-6">Selecciona un Grupo para Configurar Horarios</h1>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <?php
    $grupos = $conn->query("
        SELECT g.id, m.nombre AS materia, u.nombre AS profesor
        FROM grupos g
        JOIN materias m ON g.materia_id = m.id
        JOIN profesores p ON g.profesor_id = p.id
        JOIN usuarios u ON p.usuario_id = u.id
        ORDER BY m.nombre ASC
    ");

    while($g = $grupos->fetch_assoc()):
    ?>
        <a href="horarios_grupo.php?id=<?= $g['id'] ?>" 
           class="bg-blue-700 text-white p-4 rounded-lg shadow hover:bg-blue-600 text-center transition">
            <?= $g['materia'] ?> <br>
            <span class="text-sm">Profesor: <?= $g['profesor'] ?></span>
        </a>
    <?php endwhile; ?>
</div>

<a href="dashboard.php" class="mt-4 inline-block bg-gray-600 text-white p-2 rounded-lg hover:bg-gray-500">⬅️ Volver al Dashboard</a>

<?php include("../includes/footer.php"); ?>
