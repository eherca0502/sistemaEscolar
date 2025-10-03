<?php
session_start();
include("../config/db.php");

if ($_SESSION['rol'] != 'tutor') {
    header("Location: ../index.php");
    exit;
}

$tutor_id = $_SESSION['user_id'];

$hijos = $conn->query("
    SELECT a.id AS alumno_id, u.nombre AS alumno_nombre
    FROM tutor_alumno ta
    JOIN alumnos a ON ta.alumno_id = a.id
    JOIN usuarios u ON a.usuario_id = u.id
    WHERE ta.tutor_id = '$tutor_id'
");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calificaciones de Mis Hijos</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen font-sans">

<div class="container mx-auto p-6">

    <h1 class="text-3xl font-bold text-blue-900 mb-6 text-center">Calificaciones</h1>

    <?php if($hijos->num_rows > 0): ?>
        <form method="get" class="mb-6 max-w-md mx-auto">
            <label for="alumno" class="block mb-2 font-semibold text-gray-700">Selecciona a tu hijo:</label>
            <select name="alumno_id" id="alumno"
                    class="border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-500 w-full">
                <option value="">-- Selecciona --</option>
                <?php while($hijo = $hijos->fetch_assoc()): ?>
                    <option value="<?= $hijo['alumno_id'] ?>" <?= (isset($_GET['alumno_id']) && $_GET['alumno_id']==$hijo['alumno_id']) ? 'selected' : '' ?>>
                        <?= $hijo['alumno_nombre'] ?>
                    </option>
                <?php endwhile; ?>
            </select>
            <button type="submit" class="bg-blue-900 text-white w-full mt-4 p-2 rounded-lg hover:bg-blue-800 transition">Ver Calificaciones</button>
        </form>

        <?php
        if(isset($_GET['alumno_id']) && !empty($_GET['alumno_id'])){
            $alumno_id = $_GET['alumno_id'];

           
            $stmt = $conn->prepare("
                SELECT m.nombre AS materia, c.parcial1, c.parcial2, c.parcial3, c.promedio
                FROM calificaciones c
                JOIN inscripciones i ON c.inscripcion_id = i.id
                JOIN grupos g ON i.grupo_id = g.id
                JOIN materias m ON g.materia_id = m.id
                WHERE i.alumno_id = ?
                ORDER BY m.nombre ASC
            ");
            $stmt->bind_param("i", $alumno_id);
            $stmt->execute();
            $result = $stmt->get_result();
        ?>
            <div class="overflow-x-auto mt-6">
                <table class="min-w-full bg-white rounded-lg shadow">
                    <thead class="bg-blue-900 text-white">
                        <tr>
                            <th class="py-2 px-4 border-b">Materia</th>
                            <th class="py-2 px-4 border-b">Parcial 1</th>
                            <th class="py-2 px-4 border-b">Parcial 2</th>
                            <th class="py-2 px-4 border-b">Parcial 3</th>
                            <th class="py-2 px-4 border-b">Final</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($result->num_rows > 0): ?>
                            <?php while($row = $result->fetch_assoc()): ?>
                                <?php
                                    
                                    $color = ($row['promedio'] >= 6) ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800';
                                ?>
                                <tr class="text-center hover:bg-gray-100">
                                    <td class="border-b py-2 px-4"><?= $row['materia'] ?></td>
                                    <td class="border-b py-2 px-4"><?= $row['parcial1'] ?></td>
                                    <td class="border-b py-2 px-4"><?= $row['parcial2'] ?></td>
                                    <td class="border-b py-2 px-4"><?= $row['parcial3'] ?></td>
                                    <td class="border-b py-2 px-4 <?= $color ?>"><?= $row['promedio'] ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="5" class="text-center py-2 text-red-600 font-semibold">No hay calificaciones registradas.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            
            <form method="post" action="exportar_calificaciones.php" class="mt-4 max-w-md mx-auto">
                <input type="hidden" name="alumno_id" value="<?= $alumno_id ?>">
                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-500 transition w-full">
                    📄 Exportar Calificaciones
                </button>
            </form>

        <?php $stmt->close(); } ?>

    <?php else: ?>
        <p class="text-red-600 font-semibold text-center mt-6">No tienes hijos asignados.</p>
    <?php endif; ?>

</div>

</body>
</html>
