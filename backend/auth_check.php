<?php
// backend/auth_check.php

// Iniciar la sesión en cada página que use este middleware
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Verifica si un usuario ha iniciado sesión.
 * Si no, lo redirige a la página de login.
 */
function require_login() {
    if (!isset($_SESSION['user_id'])) {
        // El usuario no está logueado, redirigir a la página de ingreso
        header('Location: ../pages/inicio/ingreso.php?error=login_required');
        exit;
    }
}

/**
 * Verifica si un usuario tiene un rol específico.
 * Llama a require_login() primero para asegurar que hay una sesión.
 *
 * @param string $required_role El rol requerido ('admin' o 'ejecutivo').
 */
function require_role($required_role) {
    // 1. Asegurarse de que el usuario está logueado
    require_login();

    // 2. Verificar el rol
    if ($_SESSION['rol'] !== $required_role) {
        // El usuario no tiene el rol adecuado. 
        // Opcional: podrías redirigir a una página de "acceso denegado".
        // Por ahora, lo enviamos de vuelta a su propio dashboard o al login.
        if ($_SESSION['rol'] === 'admin') {
            header('Location: ../pages/admin/dashboard-admin.php');
        } else {
            header('Location: ../pages/usuario/Ejecutivo.php');
        }
        exit;
    }
}

/**
 * Devuelve el nombre del usuario logueado.
 * @return string El nombre del usuario o un string vacío.
 */
function get_user_name() {
    return $_SESSION['nombre'] ?? '';
}

?>
