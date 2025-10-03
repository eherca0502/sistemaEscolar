<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$rol = $_SESSION['rol'] ?? '';
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sistema de Control Escolar</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

<nav class="bg-blue-900 text-white p-4 shadow-md">
  <div class="container mx-auto flex justify-between items-center">
    <a href="/escolar/dashboard.php" class="text-xl font-bold">Sistema Escolar</a>
    <div class="space-x-4 flex items-center">
      <?php if($rol == 'alumno'): ?>
        <a href="/escolar/alumno/calificaciones.php" class="hover:text-yellow-400">Calificaciones</a>
        <a href="/escolar/alumno/horario.php" class="hover:text-yellow-400">Horario</a>
        <a href="/escolar/alumno/kardex.php" class="hover:text-yellow-400">Kárdex</a>
      <?php elseif($rol == 'profesor'): ?>
        <a href="/escolar/profesor/subir_calificaciones.php" class="hover:text-yellow-400">Subir Calificaciones</a>
        <a href="/escolar/profesor/alumnos.php" class="hover:text-yellow-400">Lista de Alumnos</a>
         <a href="/escolar/profesor/examenes.php" class="hover:text-yellow-400">Examen</a>
      <?php elseif($rol == 'tutor'): ?>
        <a href="/escolar/tutor/calificaciones.php" class="hover:text-yellow-400">Ver Calificaciones</a>
      <?php elseif($rol == 'admin'): ?>
        <a href="/escolar/admin/usuarios.php" class="hover:text-yellow-400">Usuarios</a>
        <a href="/escolar/admin/materias.php" class="hover:text-yellow-400">Materias</a>
        <a href="/escolar/admin/gestionar_grupo.php" class="hover:text-yellow-400">Grupos</a>
         <a href="/escolar/admin/inscribir_alumno.php" class="hover:text-yellow-400">Alta Materias</a>
              <a href="/escolar/admin/horarios_grupo.php" class="hover:text-yellow-400">Horarios</a>
                   <a href="/escolar/admin/gestionar_grupo.php" class="hover:text-yellow-400">l</a>

      <?php endif; ?>

      <a href="/escolar/logout.php" class="bg-yellow-500 px-3 py-1 rounded-lg hover:bg-yellow-600 ml-4">Salir</a>
    </div>
  </div>
</nav>

<main class="container mx-auto p-6">

