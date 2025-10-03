<?php 
session_start(); 
if (!isset($_SESSION['rol'])) { 
    header("Location: index.php"); 
    exit; 
} 

include("config/db.php"); 

$rol = $_SESSION['rol']; 
$user_id = $_SESSION['user_id']; 

$userQuery = $conn->query("SELECT nombre FROM usuarios WHERE id='$user_id'"); 
$user = $userQuery->fetch_assoc(); 
$nombre = $user['nombre']; 

include("includes/header.php"); 
?> 

<h1 class="text-3xl font-bold text-blue-900 mb-6"> 
    <?php 
    switch($rol){
        case 'alumno': 
            echo "Bienvenido $nombre"; 
            break; 
        case 'profesor': 
            echo "Bienvenido Profesor $nombre"; 
            break; 
        case 'tutor': 
            echo "Bienvenido Sr(a) $nombre"; 
            break; 
        case 'admin': 
            echo "Bienvenido Administrador"; 
            break; 
    } 
    ?> 
</h1> 

<div class="grid grid-cols-1 md:grid-cols-3 gap-4"> 

    <?php if($rol == 'alumno'): ?> 
        <?php 
        $examenes = $conn->query("
            SELECT m.nombre AS materia, e.fecha, e.hora 
            FROM examenes e 
            JOIN grupos g ON e.grupo_id = g.id 
            JOIN materias m ON g.materia_id = m.id 
            JOIN inscripciones i ON i.grupo_id = g.id 
            WHERE i.alumno_id = '$user_id' 
            ORDER BY e.fecha ASC
        "); 
        ?> 
        <?php if($examenes->num_rows > 0): ?> 
            <div class="md:col-span-3 bg-yellow-100 border-l-4 border-yellow-500 p-4 rounded-lg shadow mb-4"> 
                <h2 class="font-bold text-yellow-700 mb-2">📢 Próximos Exámenes</h2> 
                <ul class="list-disc pl-5"> 
                    <?php while($ex = $examenes->fetch_assoc()): ?> 
                        <li> 
                            <span class="font-semibold"><?= $ex['materia'] ?></span> → <?= date("d/m/Y", strtotime($ex['fecha'])) ?> a las <?= $ex['hora'] ?> 
                        </li> 
                    <?php endwhile; ?> 
                </ul> 
            </div> 
        <?php else: ?> 
            <div class="md:col-span-3 bg-green-100 border-l-4 border-green-500 p-4 rounded-lg shadow mb-4"> 
                <p class="text-green-700">No tienes exámenes próximos 🎉</p> 
            </div> 
        <?php endif; ?> 

        <a href="alumno/calificaciones.php" class="bg-blue-900 text-white p-4 rounded-lg shadow hover:bg-blue-800 text-center transition">Ver Calificaciones</a> 
        <a href="alumno/horario.php" class="bg-gray-700 text-white p-4 rounded-lg shadow hover:bg-gray-600 text-center transition">Ver Horario</a> 
        <a href="alumno/kardex.php" class="bg-green-600 text-white p-4 rounded-lg shadow hover:bg-green-500 text-center transition">Kardex</a> 

    <?php elseif($rol == 'profesor'): ?> 
        <a href="profesor/subir_calificaciones.php" class="bg-blue-900 text-white p-4 rounded-lg shadow hover:bg-blue-800 text-center transition">Subir Calificaciones</a> 
        <a href="profesor/alumnos.php" class="bg-gray-700 text-white p-4 rounded-lg shadow hover:bg-gray-600 text-center transition">Lista de Alumnos</a> 
        <a href="profesor/examenes.php" class="bg-green-700 text-white p-4 rounded-lg shadow hover:bg-green-600 text-center transition">Calendarizar Exámenes</a> 

    <?php elseif($rol == 'tutor'): ?> 
        <?php 
        $hijos = $conn->query("
            SELECT a.id AS alumno_id, u.nombre AS alumno_nombre 
            FROM tutor_alumno ta 
            JOIN alumnos a ON ta.alumno_id = a.id 
            JOIN usuarios u ON a.usuario_id = u.id 
            WHERE ta.tutor_id = '$user_id'
        "); 

        $examenes_totales = []; 
        $alertas_totales = []; 

        if($hijos->num_rows > 0){
            while($hijo = $hijos->fetch_assoc()){
                $alumno_id = $hijo['alumno_id']; 
                $alumno_nombre = $hijo['alumno_nombre']; 

                $examenes = $conn->query("
                    SELECT m.nombre AS materia, e.fecha, e.hora 
                    FROM examenes e 
                    JOIN grupos g ON e.grupo_id = g.id 
                    JOIN materias m ON g.materia_id = m.id 
                    JOIN inscripciones i ON i.grupo_id = g.id 
                    WHERE i.alumno_id = '$alumno_id' 
                    ORDER BY e.fecha ASC
                "); 
                while($ex = $examenes->fetch_assoc()){
                    $ex['alumno'] = $alumno_nombre; 
                    $examenes_totales[] = $ex; 
                } 

                $alertas = $conn->query("
                    SELECT m.nombre AS materia, c.promedio 
                    FROM calificaciones c 
                    JOIN inscripciones i ON c.inscripcion_id = i.id 
                    JOIN grupos g ON i.grupo_id = g.id 
                    JOIN materias m ON g.materia_id = m.id 
                    WHERE i.alumno_id = '$alumno_id' AND c.promedio < 6
                "); 
                while($al = $alertas->fetch_assoc()){
                    $al['alumno'] = $alumno_nombre; 
                    $alertas_totales[] = $al; 
                } 
            } 
        } 
        ?> 

        <?php if(count($examenes_totales) > 0): ?> 
            <div class="bg-yellow-100 border-l-4 border-yellow-500 p-4 rounded-lg shadow mb-4"> 
                <h2 class="font-bold text-yellow-700 mb-2">📢 Próximos Exámenes de Todos Tus Hijos</h2> 
                <ul class="list-disc pl-5"> 
                    <?php foreach($examenes_totales as $ex): ?> 
                        <li><span class="font-semibold"><?= $ex['alumno'] ?></span> → <?= $ex['materia'] ?> (<?= date("d/m/Y", strtotime($ex['fecha'])) ?> a las <?= $ex['hora'] ?>)</li> 
                    <?php endforeach; ?> 
                </ul> 
            </div> 
        <?php else: ?> 
            <div class="bg-green-100 border-l-4 border-green-500 p-4 rounded-lg shadow mb-4"> 
                <p class="text-green-700">No hay exámenes próximos de tus hijos 🎉</p> 
            </div> 
        <?php endif; ?> 

        <?php if(count($alertas_totales) > 0): ?> 
            <div class="bg-red-100 border-l-4 border-red-500 p-4 rounded-lg shadow mb-4"> 
                <h2 class="font-bold text-red-700 mb-2">⚠️ Alertas de Desempeño</h2> 
                <ul class="list-disc pl-5 text-red-600"> 
                    <?php foreach($alertas_totales as $al): ?> 
                        <li><span class="font-semibold"><?= $al['alumno'] ?></span> → <?= $al['materia'] ?> → Promedio <?= $al['promedio'] ?></li> 
                    <?php endforeach; ?> 
                </ul> 
            </div> 
        <?php endif; ?> 

        <a href="tutor/calificaciones.php" class="bg-blue-900 text-white p-4 rounded-lg shadow hover:bg-blue-800 text-center transition block mb-2"> Ver Calificaciones </a> 

    <?php elseif($rol == 'admin'): ?> 
        <a href="admin/usuarios.php" class="bg-blue-900 text-white p-4 rounded-lg shadow hover:bg-blue-800 text-center transition">Gestionar Usuarios</a> 
        <a href="admin/materias.php" class="bg-gray-700 text-white p-4 rounded-lg shadow hover:bg-gray-600 text-center transition">Gestionar Materias</a> 
        <a href="admin/gestionar_grupo.php" class="bg-green-600 text-white p-4 rounded-lg shadow hover:bg-green-500 text-center transition">Gestionar Grupos</a> 

        
        <a href="admin/seleccionar_grupo.php" class="bg-yellow-500 text-white p-4 rounded-lg shadow hover:bg-yellow-400 text-center transition">
            Configurar Horarios
        </a>

        <a href="admin/inscribir_alumno.php" class="bg-purple-700 text-white p-4 rounded-lg shadow hover:bg-purple-600 text-center transition mt-2">Inscribir Alumnos</a> 
    <?php endif; ?> 

</div> 

<?php include("includes/footer.php"); ?>
