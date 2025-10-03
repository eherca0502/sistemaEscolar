<?php
session_start();
include("../config/db.php");

if ($_SESSION['rol'] != 'admin') {
    header("Location: ../index.php");
    exit;
}


if(isset($_POST['agregar'])){
    $nombre = $_POST['nombre'];
    $conn->query("INSERT INTO materias (nombre) VALUES ('$nombre')");
}

$materias = $conn->query("SELECT * FROM materias");
include("../includes/header.php");
?>

<h1 class="text-3xl font-bold text-blue-900 mb-6">Gestión de Materias</h1>

<form method="post" class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
  <input type="text" name="nombre" placeholder="Nombre de la materia" class="border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-500" required>
  <button type="submit" name="agregar" class="bg-green-600 text-white p-2 rounded-lg hover:bg-green-500 transition">Agregar</button>
</form>

<div class="overflow-x-auto">
  <table id="tablaMaterias" class="min-w-full bg-white rounded-lg shadow">
    <thead class="bg-blue-900 text-white">
      <tr>
        <th class="py-2 px-4 border-b">Nombre</th>
      </tr>
    </thead>
    <tbody>
      <?php while($m = $materias->fetch_assoc()): ?>
      <tr data-id="<?= $m['id'] ?>" class="text-center hover:bg-gray-100 cursor-pointer">
        <td class="border-b py-2 px-4"><?= $m['nombre'] ?></td>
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
#contextMenu ul li a#eliminarMateria {
  color: red;
}
</style>

<div id="contextMenu">
  <ul>
    <li><a href="#" id="editarMateria">✏️ Editar</a></li>
    <li><a href="#" id="eliminarMateria">🗑️ Eliminar</a></li>
  </ul>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const tabla = document.getElementById("tablaMaterias");
    const menu = document.getElementById("contextMenu");
    let materiaId = null;

    tabla.addEventListener("contextmenu", function (e) {
        e.preventDefault();
        const fila = e.target.closest("tr[data-id]");
        if (!fila) return;

        materiaId = fila.getAttribute("data-id");

        const rect = fila.getBoundingClientRect();
        menu.style.top = (window.scrollY + rect.top) + "px";
        menu.style.left = (window.scrollX + rect.right + 5) + "px";
        menu.style.display = "block";
    });

    document.addEventListener("click", function () {
        menu.style.display = "none";
    });

    document.getElementById("editarMateria").addEventListener("click", function (e) {
        e.preventDefault();
        window.location.href = "editar_materia.php?id=" + materiaId;
    });

    document.getElementById("eliminarMateria").addEventListener("click", function (e) {
        e.preventDefault();
        if (confirm("¿Seguro que quieres eliminar esta materia?")) {
            window.location.href = "eliminar_materia.php?id=" + materiaId;
        }
    });
});
</script>

<?php include("../includes/footer.php"); ?>
