<?php
session_start();
include("../config/db.php");


if ($_SESSION['rol'] != 'profesor') {
    header("Location: ../index.php");
    exit;
}

require('../includes/fpdf/fpdf.php'); 

$user_id = $_SESSION['user_id'];
$prof = $conn->query("SELECT id FROM profesores WHERE usuario_id='$user_id'")->fetch_assoc();
$prof_id = $prof['id'];


$grupos = $conn->query("
    SELECT g.id, m.nombre AS materia, m.unidades
    FROM grupos g
    JOIN materias m ON g.materia_id = m.id
    WHERE g.profesor_id='$prof_id'
");


$msg = '';
if(isset($_POST['guardar'])){
    foreach($_POST['cal'] as $id => $parciales){
        $suma = 0;
        $count = count($parciales);
        foreach($parciales as $nota) $suma += $nota;
        $promedio = $count ? round($suma/$count,2) : 0;

    
        $p1 = $parciales[0] ?? 0;
        $p2 = $parciales[1] ?? 0;
        $p3 = $parciales[2] ?? 0;

        $stmt = $conn->prepare("REPLACE INTO calificaciones (inscripcion_id, parcial1, parcial2, parcial3, promedio) VALUES (?,?,?,?,?)");
        $stmt->bind_param("idddi", $id, $p1, $p2, $p3, $promedio);
        $stmt->execute();
        $stmt->close();
    }
    $msg = "Calificaciones guardadas correctamente.";
}

include("../includes/header.php");
?>

<h1 class="text-3xl font-bold text-blue-900 mb-6">Subir Calificaciones</h1>

<?php if($msg): ?>
    <div class="bg-green-200 text-green-800 p-3 rounded-lg mb-4 transition-all"><?= $msg ?></div>
<?php endif; ?>

<form method="get" class="mb-6">
    <select name="grupo_id" class="border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-500">
        <option value="">Selecciona una materia</option>
        <?php while($g = $grupos->fetch_assoc()): ?>
            <option value="<?= $g['id'] ?>" data-unidades="<?= $g['unidades'] ?>"
                <?= (isset($_GET['grupo_id']) && $_GET['grupo_id']==$g['id']) ? 'selected' : '' ?>>
                <?= $g['materia'] ?>
            </option>
        <?php endwhile; ?>
    </select>
    <button type="submit" class="bg-blue-900 text-white p-2 rounded-lg hover:bg-blue-800 transition">Ver Alumnos</button>
</form>

<?php
if(isset($_GET['grupo_id']) && $_GET['grupo_id'] != ''){
    $grupo_id = $_GET['grupo_id'];

    $unidades = $conn->query("SELECT m.unidades FROM grupos g JOIN materias m ON g.materia_id=m.id WHERE g.id='$grupo_id'")->fetch_assoc()['unidades'] ?? 3;

    
    $alumnos = $conn->query("
        SELECT i.id AS inscripcion_id, u.nombre
        FROM inscripciones i
        JOIN alumnos a ON i.alumno_id=a.id
        JOIN usuarios u ON a.usuario_id=u.id
        WHERE i.grupo_id='$grupo_id'
    ");

    $calificaciones = [];
    $res = $conn->query("SELECT * FROM calificaciones");
    while($c = $res->fetch_assoc()){
        $calificaciones[$c['inscripcion_id']] = $c;
    }
?>

<a href="exportar_pdf.php?grupo_id=<?= $grupo_id ?>" class="bg-red-600 text-white p-2 rounded-lg hover:bg-red-500 mb-4 inline-block transition">Exportar PDF</a>

<form method="post" class="overflow-x-auto">
    <table class="min-w-full bg-white rounded-lg shadow">
        <thead class="bg-blue-900 text-white">
            <tr>
                <th class="py-2 px-4 border-b">Alumno</th>
                <?php for($i=1;$i<=$unidades;$i++): ?>
                    <th class="py-2 px-4 border-b">Unidad <?= $i ?></th>
                <?php endfor; ?>
                <th class="py-2 px-4 border-b">Promedio</th>
            </tr>
        </thead>
        <tbody>
            <?php if($alumnos->num_rows > 0): ?>
                <?php while($a = $alumnos->fetch_assoc()): 
                    $c = $calificaciones[$a['inscripcion_id']] ?? [];
                ?>
                    <tr class="text-center hover:bg-gray-100">
                        <td class="border-b py-2 px-4"><?= $a['nombre'] ?></td>
                        <?php for($i=0;$i<$unidades;$i++): 
                            $nota = $c["parcial".($i+1)] ?? 0;
                        ?>
                            <td class="border-b py-2 px-4">
                                <input type="number" min="0" max="100" step="0.01" name="cal[<?= $a['inscripcion_id'] ?>][<?= $i ?>]" class="border rounded p-1 w-20 parcial" value="<?= $nota ?>">
                            </td>
                        <?php endfor; ?>
                        <td class="border-b py-2 px-4">
                            <span class="promedio" id="promedio-<?= $a['inscripcion_id'] ?>">
                                <?= $c['promedio'] ?? 0 ?>
                            </span>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="<?= $unidades+2 ?>" class="text-center py-4">No hay alumnos en este grupo.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <?php if($alumnos->num_rows > 0): ?>
        <button type="submit" name="guardar" class="bg-green-600 text-white p-2 rounded-lg hover:bg-green-500 mt-4 transition">Guardar Calificaciones</button>
    <?php endif; ?>
</form>

<script>
document.querySelectorAll('.parcial').forEach(input => {
    input.addEventListener('input', () => {
        const row = input.closest('tr');
        const id = row.querySelector('.promedio').id.split('-')[1];
        let suma = 0, count = 0;
        row.querySelectorAll('input[name^="cal['+id+']"]').forEach(i=>{
            suma += parseFloat(i.value) || 0;
            count++;
        });
        const promedio = count ? (suma/count).toFixed(2) : 0;
        row.querySelector('.promedio').textContent = promedio;
    });
});
</script>

<?php } ?>

<?php include("../includes/footer.php"); ?>
