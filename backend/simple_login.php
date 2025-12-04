<?php
session_start();
require_once('db.php'); // I will create this file next

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        header('Location: ../pages/inicio/ingreso.php?error=empty_fields');
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header('Location: ../pages/inicio/ingreso.php?error=invalid_credentials');
        exit;
    }

    $sql = "SELECT * FROM usuarios WHERE correo = ? AND contrasena = ? AND estado = 'activo'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['rol'] = $user['rol'];
        $_SESSION['nombre'] = $user['nombre'];
        $_SESSION['correo'] = $user['correo'];

        if ($user['rol'] == 'admin') {
            header("Location: ../pages/admin/dashboard-admin.php");
        } else {
            header("Location: ../pages/usuario/Ejecutivo.php");
        }
    } else {
        header('Location: ../pages/inicio/ingreso.php?error=invalid_credentials');
    }

    $stmt->close();
    $conn->close();
} else {
    header('Location: ../pages/inicio/ingreso.php');
    exit;
}
?>