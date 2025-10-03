<?php
session_start();
include("../config/db.php");
if ($_SESSION['rol'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

if(isset($_POST['agregar'])){
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $password = md5($_POST['password']);
    $rol = $_POST['rol'];

    $conn->query("INSERT INTO usuarios (nombre,email,password,rol) VALUES ('$nombre','$email','$password','$rol')");
    $user_id = $conn->insert_id;

    if($rol == 'alumno'){
        $matricula = $_POST['matricula'];
        $carrera = $_POST['carrera'];
        $semestre = $_POST['semestre'];
        $conn->query("INSERT INTO alumnos (usuario_id, matricula, carrera, semestre) VALUES ('$user_id','$matricula','$carrera','$semestre')");
    }

    if($rol == 'tutor' && !empty($_POST['hijo_id'])){
        $hijo_id = $_POST['hijo_id'];
        $conn->query("INSERT INTO tutor_alumno (tutor_id, alumno_id) VALUES ('$user_id','$hijo_id')");
    }

    if($rol == 'profesor'){
        $cedula = $_POST['cedula'];
        $departamento = $_POST['departamento'];
        $conn->query("INSERT INTO profesores (usuario_id, cedula, departamento) VALUES ('$user_id','$cedula','$departamento')");
    }
}

$usuarios = $conn->query("SELECT * FROM usuarios");
include("../includes/header.php");
?>

<h1 class="text-3xl font-bold text-blue-900 mb-6">Gestión de Usuarios</h1>

<form method="post" class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
  <input type="text" name="nombre" placeholder="Nombre" class="border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-500" required>
  <input type="email" name="email" placeholder="Email" class="border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-500" required>
  <input type="password" name="password" placeholder="Contraseña" class="border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-500" required>
  <select name="rol" id="rolSelect" class="border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-500" required>
    <option value="alumno">Alumno</option>
    <option value="profesor">Profesor</option>
    <option value="tutor">Tutor</option>
    <option value="admin">Admin</option>
  </select>
  <button type="submit" name="agregar" class="bg-green-600 text-white p-2 rounded-lg hover:bg-green-500 transition">Agregar</button>

  <div id="alumnoFields" class="hidden md:col-span-5 grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
    <input type="text" name="matricula" placeholder="Matrícula" class="border p-2 rounded-lg focus:ring-2 focus:ring-blue-500">
    <input type="text" name="carrera" placeholder="Carrera" class="border p-2 rounded-lg focus:ring-2 focus:ring-blue-500">
    <input type="number" name="semestre" placeholder="Semestre" class="border p-2 rounded-lg focus:ring-2 focus:ring-blue-500">
  </div>

  <div id="tutorFields" class="hidden md:col-span-5 mt-4">
    <label class="block mb-1 font-semibold">Seleccionar hijo del tutor:</label>
    <input list="alumnosList" id="hijoInput" class="border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-500 w-full" placeholder="Escribe para buscar alumno">
    <datalist id="alumnosList">
      <?php 
      $alumnos = $conn->query("SELECT a.id, u.nombre FROM alumnos a JOIN usuarios u ON a.usuario_id = u.id");
      while($a = $alumnos->fetch_assoc()): ?>
        <option value="<?= $a['nombre'] ?>"></option>
      <?php endwhile; ?>
    </datalist>
    <input type="hidden" name="hijo_id" id="hijo_id">
  </div>

  <div id="profesorFields" class="hidden md:col-span-5 grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
    <input type="text" name="cedula" placeholder="Cédula" class="border p-2 rounded-lg focus:ring-2 focus:ring-blue-500">
    <input type="text" name="departamento" placeholder="Departamento" class="border p-2 rounded-lg focus:ring-2 focus:ring-blue-500">
  </div>
</form>

<script>
const rolSelect = document.getElementById('rolSelect');
const alumnoFields = document.getElementById('alumnoFields');
const tutorFields = document.getElementById('tutorFields');
const profesorFields = document.getElementById('profesorFields');
const hijoInput = document.getElementById('hijoInput');
const hijoId = document.getElementById('hijo_id');

const alumnosMap = {};
<?php 
$alumnos = $conn->query("SELECT a.id, u.nombre FROM alumnos a JOIN usuarios u ON a.usuario_id = u.id");
while($a = $alumnos->fetch_assoc()):
  echo "alumnosMap['".addslashes($a['nombre'])."'] = {$a['id']};\n";
endwhile;
?>

hijoInput.addEventListener('input', () => {
  const id = alumnosMap[hijoInput.value] || '';
  hijoId.value = id;
});

function toggleFields() {
  if (rolSelect.value === 'alumno') {
    alumnoFields.classList.remove('hidden');
    tutorFields.classList.add('hidden');
    profesorFields.classList.add('hidden');
  } else if (rolSelect.value === 'tutor') {
    tutorFields.classList.remove('hidden');
    alumnoFields.classList.add('hidden');
    profesorFields.classList.add('hidden');
  } else if (rolSelect.value === 'profesor') {
    profesorFields.classList.remove('hidden');
    alumnoFields.classList.add('hidden');
    tutorFields.classList.add('hidden');
  } else {
    alumnoFields.classList.add('hidden');
    tutorFields.classList.add('hidden');
    profesorFields.classList.add('hidden');
  }
}
rolSelect.addEventListener('change', toggleFields);
window.addEventListener('load', toggleFields);
</script>


<div class="overflow-x-auto">
  <table id="tablaUsuarios" class="min-w-full bg-white rounded-lg shadow">
    <thead class="bg-blue-900 text-white">
      <tr>
        <th class="py-2 px-4 border-b">Nombre</th>
        <th class="py-2 px-4 border-b">Correo</th>
        <th class="py-2 px-4 border-b">Rol</th>
      </tr>
    </thead>
    <tbody>
      <?php while($u = $usuarios->fetch_assoc()): ?>
      <tr data-id="<?= $u['id'] ?>" class="text-center hover:bg-gray-100 cursor-pointer">
        <td class="border-b py-2 px-4"><?= $u['nombre'] ?></td>
        <td class="border-b py-2 px-4"><?= $u['email'] ?></td>
        <td class="border-b py-2 px-4"><?= $u['rol'] ?></td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<style>
#contextMenu {
  display: none;
  position: absolute;
  background: #fff;
  border: 1px solid #ccc;
  box-shadow: 0 2px 5px rgba(0,0,0,0.2);
  border-radius: 6px;
  z-index: 1000;
}
#contextMenu ul {
  list-style: none;
  margin: 0;
  padding: 0;
}
#contextMenu ul li a {
  display: block;
  padding: 8px 12px;
  text-decoration: none;
  color: #333;
}
#contextMenu ul li a:hover {
  background: #f0f0f0;
}
#contextMenu ul li a#eliminarUsuario {
  color: red;
}
</style>

<div id="contextMenu">
  <ul>
    <li><a href="#" id="editarUsuario">✏️ Editar</a></li>
    <li><a href="#" id="eliminarUsuario">🗑️ Eliminar</a></li>
  </ul>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const tabla = document.getElementById("tablaUsuarios");
    const menu = document.getElementById("contextMenu");
    let usuarioId = null;

    tabla.addEventListener("contextmenu", function (e) {
        e.preventDefault();
        const fila = e.target.closest("tr[data-id]");
        if (!fila) return;

        usuarioId = fila.getAttribute("data-id");

        menu.style.top = e.pageY + "px";
        menu.style.left = e.pageX + "px";
        menu.style.display = "block";
    });

    document.addEventListener("click", function () {
        menu.style.display = "none";
    });

    document.getElementById("editarUsuario").addEventListener("click", function (e) {
        e.preventDefault();
        window.location.href = "editar_usuario.php?id=" + usuarioId;
    });

    document.getElementById("eliminarUsuario").addEventListener("click", function (e) {
        e.preventDefault();
        if (confirm("¿Seguro que quieres eliminar este usuario?")) {
            window.location.href = "eliminar_usuario.php?id=" + usuarioId;
        }
    });
});
</script>

<?php include("../includes/footer.php"); ?>
