<?php
session_start();
require_once __DIR__ . "/db.php";
require_once __DIR__ . "/auth_check.php";

require_login();

$uploadsDir = __DIR__ . "/../uploads";
if (!is_dir($uploadsDir)) { @mkdir($uploadsDir, 0777, true); }

function save_base64_image($dataUrl, $uploadsDir) {
    if (!is_string($dataUrl) || $dataUrl === '') return null;
    if (!preg_match('/^data:(image\/[a-zA-Z0-9.+-]+);base64,(.+)$/', $dataUrl, $m)) return null;

    $mime = $m[1];
    $data = base64_decode($m[2]);
    if ($data === false) return null;

    $ext = 'png';
    if ($mime === 'image/jpeg' || $mime === 'image/jpg') $ext = 'jpg';
    elseif ($mime === 'image/webp') $ext = 'webp';

    $name = "u_" . uniqid('', true) . "." . $ext;
    $path = rtrim($uploadsDir, "/\\") . DIRECTORY_SEPARATOR . $name;

    if (file_put_contents($path, $data) === false) return null;

    return "uploads/" . $name;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $user_id = $_SESSION['user_id'];

    // --- Validation ---
    $errors = [];
    $nombre = trim($data['nombre'] ?? '');
    if (empty($nombre)) {
        $errors[] = 'El nombre es requerido.';
    }

    $apellido = trim($data['apellido'] ?? '');
    if (empty($apellido)) {
        $errors[] = 'El apellido es requerido.';
    }

    $correo = trim($data['correo'] ?? '');
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'El formato del correo es inválido.';
    }

    $telefono = trim($data['telefono'] ?? '');
    if (!empty($telefono) && !preg_match('/^\d{7,15}$/', str_replace([' ', '-', '(', ')'], '', $telefono))) {
        $errors[] = 'El teléfono debe contener entre 7 y 15 dígitos numéricos.';
    }

    if (!empty($errors)) {
        echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
        exit;
    }

    // Check for duplicate email (excluding current user)
    $stmt = $conn->prepare("SELECT id FROM usuarios WHERE correo = ? AND id != ?");
    $stmt->bind_param("si", $correo, $user_id);
    $stmt->execute();
    if ($stmt->get_result()->fetch_assoc()) {
        echo json_encode(['success' => false, 'message' => 'El correo ya está registrado por otro usuario.']);
        exit;
    }
    
    $foto_b64 = $data['foto'] ?? null;
    $foto_path_to_update = null; // This will be the final path to use in UPDATE query

    // Fetch current photo path
    $stmt = $conn->prepare("SELECT foto_perfil FROM usuarios WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $current_user_data = $stmt->get_result()->fetch_assoc();
    $current_foto_path = $current_user_data['foto_perfil'] ?? null;

    if ($foto_b64 !== null) { // If 'foto' key was sent in the payload (meaning user interacted with photo input)
        // Delete old photo if exists
        if ($current_foto_path) {
            $abs_path = __DIR__ . "/../" . $current_foto_path;
            if (is_file($abs_path)) @unlink($abs_path);
        }
        if (!empty($foto_b64)) { // If new photo data is not empty (user uploaded a new one)
            $foto_path_to_update = save_base64_image($foto_b64, $uploadsDir);
        } else {
            $foto_path_to_update = null; // User explicitly removed photo (sent empty string)
        }
    } else { // If 'foto' key was NOT sent, means no change to photo, keep existing
        $foto_path_to_update = $current_foto_path;
    }

    $stmt = $conn->prepare("UPDATE usuarios SET nombre = ?, apellido = ?, correo = ?, telefono = ?, foto_perfil = ? WHERE id = ?");
    $stmt->bind_param("sssssi", $nombre, $apellido, $correo, $telefono, $foto_path_to_update, $user_id);

    if ($stmt->execute()) {
        $_SESSION['nombre'] = $nombre;
        echo json_encode(['success' => true, 'message' => 'Perfil actualizado con éxito.']);
    } else {
        // Provide more specific error message for debugging
        echo json_encode(['success' => false, 'message' => 'Error al actualizar el perfil: ' . $stmt->error]);
    }
}
?>