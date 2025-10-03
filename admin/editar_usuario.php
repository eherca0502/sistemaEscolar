<?php
// admin/editar_usuario.php
session_start();
include("../config/db.php");

if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    die("ID de usuario no válido.");
}

// Obtener datos del usuario
$stmt = $conn->prepare("SELECT id, nombre, email, rol FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$usuario = $res->fetch_assoc();
$stmt->close();

if (!$usuario) {
    die("Usuario no encontrado.");
}

// Obtener datos adicionales si existen
// alumno
$alumnoRow = null;
$alumnoQ = $conn->prepare("SELECT id, matricula, carrera, semestre FROM alumnos WHERE usuario_id = ?");
$alumnoQ->bind_param("i", $id);
$alumnoQ->execute();
$alumnoRes = $alumnoQ->get_result();
if ($alumnoRes && $alumnoRes->num_rows) $alumnoRow = $alumnoRes->fetch_assoc();
$alumnoQ->close();

// profesor
$profRow = null;
$profQ = $conn->prepare("SELECT id, cedula, departamento FROM profesores WHERE usuario_id = ?");
$profQ->bind_param("i", $id);
$profQ->execute();
$profRes = $profQ->get_result();
if ($profRes && $profRes->num_rows) $profRow = $profRes->fetch_assoc();
$profQ->close();

// hijos asignados (si es tutor)
$hijosAsignados = [];
$hijosQ = $conn->prepare("SELECT alumno_id FROM tutor_alumno WHERE tutor_id = ?");
$hijosQ->bind_param("i", $id);
$hijosQ->execute();
$hijosRes = $hijosQ->get_result();
while($r = $hijosRes->fetch_assoc()) $hijosAsignados[] = $r['alumno_id'];
$hijosQ->close();

// lista de todos los alumnos para selección
$listaAlumnos = $conn->query("SELECT a.id, u.nombre FROM alumnos a JOIN usuarios u ON a.usuario_id = u.id ORDER BY u.nombre");

// Procesar POST (guardar cambios)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $email = $_POST['email'] ?? '';
    $rol = $_POST['rol'] ?? '';
    $password = $_POST['password'] ?? ''; // si vacío -> no tocar

    // Actualizar usuarios (prepared)
    if (!empty($password)) {
        $pass_md5 = md5($password); // mantener compatibilidad con el sistema existente
        $stmt = $conn->prepare("UPDATE usuarios SET nombre = ?, email = ?, rol = ?, password = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $nombre, $email, $rol, $pass_md5, $id);
    } else {
        $stmt = $conn->prepare("UPDATE usuarios SET nombre = ?, email = ?, rol = ? WHERE id = ?");
        $stmt->bind_param("sssi", $nombre, $email, $rol, $id);
    }
    $stmt->execute();
    $stmt->close();

    // Si rol es alumno: insertar o actualizar fila alumnos
    if ($rol === 'alumno') {
        $matricula = $_POST['matricula'] ?? '';
        $carrera = $_POST['carrera'] ?? '';
        $semestre = $_POST['semestre'] ?? null;

        // comprobar existencia
        $chk = $conn->prepare("SELECT id FROM alumnos WHERE usuario_id = ?");
        $chk->bind_param("i", $id);
        $chk->execute();
        $chkRes = $chk->get_result();
        if ($chkRes && $chkRes->num_rows) {
            // actualizar
            $upd = $conn->prepare("UPDATE alumnos SET matricula = ?, carrera = ?, semestre = ? WHERE usuario_id = ?");
            $upd->bind_param("ssii", $matricula, $carrera, $semestre, $id);
            $upd->execute();
            $upd->close();
        } else {
            // insertar
            $ins = $conn->prepare("INSERT INTO alumnos (usuario_id, matricula, carrera, semestre) VALUES (?, ?, ?, ?)");
            $ins->bind_param("isss", $id, $matricula, $carrera, $semestre);
            // note: semestre field type in DB might be INT; if so adjust bind types accordingly
            $ins->execute();
            $ins->close();
        }
        $chk->close();
    }

    // Si rol es profesor: insertar o actualizar profesores
    if ($rol === 'profesor') {
        $cedula = $_POST['cedula'] ?? '';
        $departamento = $_POST['departamento'] ?? '';

        $chk = $conn->prepare("SELECT id FROM profesores WHERE usuario_id = ?");
        $chk->bind_param("i", $id);
        $chk->execute();
        $chkRes = $chk->get_result();
        if ($chkRes && $chkRes->num_rows) {
            $upd = $conn->prepare("UPDATE profesores SET cedula = ?, departamento = ? WHERE usuario_id = ?");
            $upd->bind_param("ssi", $cedula, $departamento, $id);
            $upd->execute();
            $upd->close();
        } else {
            $ins = $conn->prepare("INSERT INTO profesores (usuario_id, cedula, departamento) VALUES (?, ?, ?)");
            $ins->bind_param("iss", $id, $cedula, $departamento);
            $ins->execute();
            $ins->close();
        }
        $chk->close();
    }

  
    if ($rol === 'tutor') {
        $hijos = $_POST['hijos'] ?? []; 
       
        $del = $conn->prepare("DELETE FROM tutor_alumno WHERE tutor_id = ?");
        $del->bind_param("i", $id);
        $del->execute();
        $del->close();
    
        if (is_array($hijos) && count($hijos)) {
            $ins = $conn->prepare("INSERT INTO tutor_alumno (tutor_id, alumno_id) VALUES (?, ?)");
            foreach ($hijos as $h) {
                $h = intval($h);
                $ins->bind_param("ii", $id, $h);
                $ins->execute();
            }
            $ins->close();
        }
    }

   
    header("Location: usuarios.php?msg=actualizado");
    exit;
}

include("../includes/header.php");
?>

<h1 class="text-2xl font-bold text-blue-900 mb-4">Editar Usuario</h1>

<form method="post" class="bg-white p-4 rounded shadow max-w-2xl">
  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
      <label class="block text-sm font-semibold">Nombre</label>
      <input name="nombre" value="<?= htmlspecialchars($usuario['nombre']) ?>" class="w-full border p-2 rounded">
    </div>
    <div>
      <label class="block text-sm font-semibold">Email</label>
      <input name="email" value="<?= htmlspecialchars($usuario['email']) ?>" class="w-full border p-2 rounded">
    </div>
    <div>
      <label class="block text-sm font-semibold">Contraseña (dejar vacío para no cambiar)</label>
      <input type="password" name="password" class="w-full border p-2 rounded">
    </div>
    <div>
      <label class="block text-sm font-semibold">Rol</label>
      <select name="rol" id="rolSelectEdit" class="w-full border p-2 rounded">
        <option value="alumno" <?= $usuario['rol']=='alumno' ? 'selected' : '' ?>>Alumno</option>
        <option value="profesor" <?= $usuario['rol']=='profesor' ? 'selected' : '' ?>>Profesor</option>
        <option value="tutor" <?= $usuario['rol']=='tutor' ? 'selected' : '' ?>>Tutor</option>
        <option value="admin" <?= $usuario['rol']=='admin' ? 'selected' : '' ?>>Admin</option>
      </select>
    </div>
  </div>


  <div id="alumnoFieldsEdit" class="mt-4 <?= $usuario['rol']=='alumno' ? '' : 'hidden' ?>">
    <h3 class="font-semibold mb-2">Datos de Alumno</h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <input name="matricula" placeholder="Matrícula" value="<?= $alumnoRow['matricula'] ?? '' ?>" class="border p-2 rounded">
      <input name="carrera" placeholder="Carrera" value="<?= $alumnoRow['carrera'] ?? '' ?>" class="border p-2 rounded">
      <input name="semestre" placeholder="Semestre" value="<?= $alumnoRow['semestre'] ?? '' ?>" class="border p-2 rounded">
    </div>
  </div>


  <div id="profesorFieldsEdit" class="mt-4 <?= $usuario['rol']=='profesor' ? '' : 'hidden' ?>">
    <h3 class="font-semibold mb-2">Datos de Profesor</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <input name="cedula" placeholder="Cédula" value="<?= $profRow['cedula'] ?? '' ?>" class="border p-2 rounded">
      <input name="departamento" placeholder="Departamento" value="<?= $profRow['departamento'] ?? '' ?>" class="border p-2 rounded">
    </div>
  </div>

  
  <div id="tutorFieldsEdit" class="mt-4 <?= $usuario['rol']=='tutor' ? '' : 'hidden' ?>">
    <h3 class="font-semibold mb-2">Asignar Hijos (Alumnos)</h3>
    <select name="hijos[]" multiple class="border p-2 rounded w-full" size="6">
      <?php while($a = $listaAlumnos->fetch_assoc()): 
          $sel = in_array($a['id'], $hijosAsignados) ? 'selected' : '';
      ?>
        <option value="<?= $a['id'] ?>" <?= $sel ?>><?= htmlspecialchars($a['nombre']) ?></option>
      <?php endwhile; ?>
    </select>
    <p class="text-sm text-gray-500 mt-1">Mantén Ctrl/Cmd para seleccionar varios.</p>
  </div>

  <div class="mt-4">
    <button class="bg-blue-900 text-white px-4 py-2 rounded">Guardar cambios</button>
    <a href="usuarios.php" class="ml-3 text-gray-600">Cancelar</a>
  </div>
</form>

<script>

const rolSelectEdit = document.getElementById('rolSelectEdit');
const alumnoFieldsEdit = document.getElementById('alumnoFieldsEdit');
const profesorFieldsEdit = document.getElementById('profesorFieldsEdit');
const tutorFieldsEdit = document.getElementById('tutorFieldsEdit');

function toggleEditFields() {
  if (rolSelectEdit.value === 'alumno') {
    alumnoFieldsEdit.classList.remove('hidden');
    profesorFieldsEdit.classList.add('hidden');
    tutorFieldsEdit.classList.add('hidden');
  } else if (rolSelectEdit.value === 'profesor') {
    profesorFieldsEdit.classList.remove('hidden');
    alumnoFieldsEdit.classList.add('hidden');
    tutorFieldsEdit.classList.add('hidden');
  } else if (rolSelectEdit.value === 'tutor') {
    tutorFieldsEdit.classList.remove('hidden');
    alumnoFieldsEdit.classList.add('hidden');
    profesorFieldsEdit.classList.add('hidden');
  } else {
    alumnoFieldsEdit.classList.add('hidden');
    profesorFieldsEdit.classList.add('hidden');
    tutorFieldsEdit.classList.add('hidden');
  }
}
rolSelectEdit.addEventListener('change', toggleEditFields);
</script>

<?php include("../includes/footer.php"); ?>
