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
SELECT m.nombre AS materia, m.clave, m.creditos,
       c.parcial1, c.parcial2, c.parcial3, c.final,
       ROUND((c.parcial1 + c.parcial2 + c.parcial3 + c.final)/4,2) AS promedio
FROM calificaciones c
JOIN inscripciones i ON c.inscripcion_id=i.id
JOIN grupos g ON i.grupo_id=g.id
JOIN materias m ON g.materia_id=m.id
WHERE i.alumno_id='$alumno_id'
";

$result = $conn->query($query);
?>

<h1 class="text-3xl font-bold text-blue-900 mb-6">Kardex</h1>

<div class="overflow-x-auto">
    <table class="min-w-full bg-white rounded-lg shadow">
        <thead class="bg-blue-900 text-white">
            <tr class="text-center">
                <th class="py-2 px-4 border-b">Materia</th>
                <th class="py-2 px-4 border-b">Clave</th>
                <th class="py-2 px-4 border-b">Créditos</th>
                <th class="py-2 px-4 border-b">P1</th>
                <th class="py-2 px-4 border-b">P2</th>
                <th class="py-2 px-4 border-b">P3</th>
                <th class="py-2 px-4 border-b">Final</th>
                <th class="py-2 px-4 border-b">Promedio</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr class="text-center hover:bg-gray-100">
                    <td class="border-b py-2 px-4"><?= $row['materia'] ?></td>
                    <td class="border-b py-2 px-4"><?= $row['clave'] ?></td>
                    <td class="border-b py-2 px-4"><?= $row['creditos'] ?></td>
                    <td class="border-b py-2 px-4"><?= $row['parcial1'] ?></td>
                    <td class="border-b py-2 px-4"><?= $row['parcial2'] ?></td>
                    <td class="border-b py-2 px-4"><?= $row['parcial3'] ?></td>
                    <td class="border-b py-2 px-4"><?= $row['final'] ?></td>
                    <td class="border-b py-2 px-4 font-bold"><?= $row['promedio'] ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<div class="mt-4">
    <a href="kardex_pdf.php" class="bg-blue-900 text-white px-4 py-2 rounded-lg hover:bg-blue-800 transition">Generar PDF</a>
</div>

<?php include("../includes/footer.php"); ?>
