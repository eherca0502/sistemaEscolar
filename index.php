<?php
session_start();
include("config/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $pass = md5($_POST['password']);

    $sql = "SELECT * FROM usuarios WHERE email='$email' AND password='$pass'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['rol'] = $user['rol'];
        $_SESSION['nombre'] = $user['nombre'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Usuario o contraseña incorrectos";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Login - Control Escolar</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

  <div class="w-full max-w-md">
    <div class="bg-white p-8 rounded-xl shadow-lg">
      <h2 class="text-2xl font-bold text-blue-900 mb-6 text-center">Control Escolar</h2>
      <form method="post" class="space-y-4">
        <div>
          <label class="block text-gray-700 mb-1">Email</label>
          <input type="email" name="email" required
                 class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-500">
        </div>
        <div>
          <label class="block text-gray-700 mb-1">Contraseña</label>
          <input type="password" name="password" required
                 class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-500">
        </div>
        <?php if(isset($error)) echo "<div class='text-red-600 font-semibold'>$error</div>"; ?>
        
        <button type="submit"
                class="w-full bg-blue-900 text-white py-2 rounded-lg hover:bg-blue-800 transition-colors">
          Ingresar
        </button>

       
        <p class="text-center mt-2 text-sm text-gray-600">
            ¿Olvidaste tu contraseña? 
            <a href="mailto:sistemas@escuela.com" class="text-blue-700 hover:underline">Contacta a Sistemas Escolares</a>
        </p>
      </form>
    </div>
  </div>

</body>
</html>
