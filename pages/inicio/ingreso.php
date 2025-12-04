<?php
// Iniciar sesión para manejar errores y redirecciones
session_start();

// Si el usuario ya está logueado, redirigir a su dashboard
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['rol'] === 'admin') {
        header('Location: ../admin/dashboard-admin.php');
    } else {
        header('Location: ../usuario/Ejecutivo.php');
    }
    exit;
}

// Procesar mensajes de error desde la URL
$error_message = '';
if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'empty_fields':
            $error_message = 'Por favor, completa todos los campos.';
            break;
        case 'invalid_credentials':
            $error_message = 'Email o contraseña incorrectos.';
            break;
        case 'db_error':
            $error_message = 'Error en el sistema. Por favor, intenta más tarde.';
            break;
        case 'login_required':
            $error_message = 'Debes iniciar sesión para acceder a esa página.';
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Ingreso Trabajador - SyncWork</title>
    <!-- La hoja de estilo 'style.css' está en la misma carpeta 'inicio' -->
    <link rel="stylesheet" href="/syncwork_project/pages/inicio/style.css">
  </head>
  <body class="ingreso">
    <div class="left">
      <div class="card">
        <img src="/syncwork_project/assets/img/logo.png" alt="SyncWork Logo" class="login-logo">
        <h2>Ingreso Trabajador</h2>

        <?php if ($error_message): ?>
          <div class="error-banner">
            <p><?php echo htmlspecialchars($error_message); ?></p>
          </div>
        <?php endif; ?>

        <form method="POST" action="../../backend/simple_login.php">
          <!-- Cambiado a tipo 'email' y con el atributo 'name' requerido por el backend -->
          <input type="email" name="email" placeholder="Email" required />
          <!-- Añadido el atributo 'name' requerido por el backend -->
          <input type="password" name="password" placeholder="Contraseña" required />
          <button type="submit">Ingresar</button>
        </form>

        <!-- Corregido para apuntar al index en la misma carpeta -->
        <a href="index.html" class="back-home" aria-label="Volver al inicio">← Volver al inicio</a>
      </div>
    </div>
  </body>
</html>