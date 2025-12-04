<?php
// backend/handle_login.php

session_start();

// Incluir el archivo de conexión a la base de datos
require_once 'db.php';

// Redirigir si el usuario ya está logueado
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['rol'] === 'admin') {
        header('Location: ../pages/admin/dashboard-admin.php');
    } else {
        header('Location: ../pages/usuario/Ejecutivo.php');
    }
    exit;
}

// Procesar solo si el formulario fue enviado (método POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // Validar que los campos no estén vacíos
    if (empty($email) || empty($password)) {
        header('Location: ../pages/inicio/ingreso.php?error=empty_fields');
        exit;
    }

    try {
        // Buscar el usuario por email usando una consulta preparada
        $stmt = $pdo->prepare("SELECT id, nombre, email, password_hash, rol FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        // Verificar si el usuario existe y si la contraseña es correcta
        if ($user && password_verify($password, $user['password_hash'])) {
            // La contraseña es correcta, iniciar sesión
            
            // Regenerar el ID de sesión para prevenir fijación de sesión
            session_regenerate_id(true);

            // Guardar datos del usuario en la sesión
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nombre'] = $user['nombre'];
            $_SESSION['rol'] = $user['rol'];

            // Redirigir según el rol
            if ($user['rol'] === 'admin') {
                header('Location: ../pages/admin/dashboard-admin.php');
            } else {
                header('Location: ../pages/usuario/Ejecutivo.php');
            }
            exit;

        } else {
            // Usuario no encontrado o contraseña incorrecta
            header('Location: ../pages/inicio/ingreso.php?error=invalid_credentials');
            exit;
        }

    } catch (PDOException $e) {
        // Manejar errores de la base de datos
        error_log("Error de login: " . $e->getMessage());
        header('Location: ../pages/inicio/ingreso.php?error=db_error');
        exit;
    }

} else {
    // Si alguien intenta acceder al script directamente sin POST, redirigir
    header('Location: ../pages/inicio/ingreso.php');
    exit;
}
?>
