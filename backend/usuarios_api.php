<?php
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . "/db.php"; // Using the new db.php file

$method = $_SERVER['REQUEST_METHOD'];
const DEFAULT_PASSWORD = 'SyncWork321_';

function json_out($arr, $code = 200) {
  http_response_code($code);
  echo json_encode($arr, JSON_UNESCAPED_UNICODE);
  exit;
}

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

  return "/syncwork_project/uploads/" . $name;
}

if ($method === 'POST') {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true) ?? [];

    // Check if it's an update action
    if (isset($_GET['action']) && $_GET['action'] === 'update') {
        $id = intval($data['id'] ?? 0);
        $rut = trim($data['rut'] ?? '');
        $nombre = trim($data['nombre'] ?? '');
        $apellido = trim($data['apellido'] ?? '');
        $correo = trim($data['correo'] ?? '');
        $telefono = trim($data['telefono'] ?? '');
        $cargo = trim($data['cargo'] ?? '');
        $rol = trim($data['rol'] ?? ''); // Rol might be updated by admin
        $jornada_tipo = trim($data['jornada_tipo'] ?? 'completa');
        $incluir_en_horario = intval($data['incluir_en_horario'] ?? 1);
        $foto_b64 = $data['foto'] ?? null; // Can be null if no change, or base64 string

        if ($id <= 0) {
            json_out(['success' => false, 'message' => 'ID de usuario no válido para actualizar.'], 400);
        }

        $errors = [];

        // Validations
        if (empty($rut)) $errors[] = 'El RUT es obligatorio.';
        else if (!preg_match('/^\d{7,8}[0-9Kk]$/', str_replace(['.', '-'], '', $rut))) $errors[] = 'Formato de RUT inválido.';

        if (empty($nombre)) $errors[] = 'El Nombre es obligatorio.';
        if (empty($apellido)) $errors[] = 'El Apellido es obligatorio.';

        if (empty($correo)) $errors[] = 'El Correo es obligatorio.';
        else if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) $errors[] = 'Formato de Correo inválido.';

        if (!empty($telefono) && !preg_match('/^\d{7,15}$/', str_replace([' ', '-', '(', ')'], '', $telefono))) $errors[] = 'El Teléfono debe contener entre 7 y 15 dígitos numéricos.';

        if (!empty($errors)) {
            json_out(['success' => false, 'message' => implode(' ', $errors)], 400);
        }

        // Check for duplicate RUT or correo, excluding the current user
        $stmt = $conn->prepare("SELECT id FROM usuarios WHERE (rut=? OR correo=?) AND id != ?");
        $stmt->bind_param("ssi", $rut, $correo, $id);
        $stmt->execute();
        if ($stmt->get_result()->fetch_assoc()) {
            json_out(['success' => false, 'message' => 'RUT o correo ya registrado por otro usuario.'], 409);
        }

        $foto_path = null;
        // Fetch current photo path
        $stmt = $conn->prepare("SELECT foto_perfil FROM usuarios WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $current_user_data = $stmt->get_result()->fetch_assoc();
        $current_foto_path = $current_user_data['foto_perfil'] ?? null;

        if ($foto_b64 !== null) { // If a new photo is provided (can be empty string for removal)
            // Delete old photo if exists
            if ($current_foto_path) {
                $abs_path = __DIR__ . "/../" . $current_foto_path;
                if (is_file($abs_path)) @unlink($abs_path);
            }
            if (!empty($foto_b64)) { // If new photo data is not empty
                $foto_path = save_base64_image($foto_b64, $uploadsDir);
            }
            // If foto_b64 is empty string, foto_path remains null, effectively removing the photo
        } else {
            $foto_path = $current_foto_path; // Keep existing photo if not provided
        }

        $update_sql = "UPDATE usuarios SET rut=?, nombre=?, apellido=?, correo=?, telefono=?, cargo=?, rol=?, foto_perfil=?, jornada_tipo=?, incluir_en_horario=? WHERE id=?";
        $stmt = $conn->prepare($update_sql);
        $stmt->bind_param(
            "ssssssssssi",
            $rut,
            $nombre,
            $apellido,
            $correo,
            $telefono,
            $cargo,
            $rol,
            $foto_path,
            $jornada_tipo,
            $incluir_en_horario,
            $id
        );

        if ($stmt->execute()) {
            json_out(['success' => true, 'message' => 'Usuario actualizado correctamente.']);
        } else {
            json_out(['success' => false, 'message' => 'Error al actualizar usuario en la base de datos.', 'error_db' => $stmt->error], 500);
        }
        exit; // Exit after handling update action
    } else { // This is the create user logic
        $rut = trim($data['rut'] ?? '');
        $nombre = trim($data['nombre'] ?? '');
        $apellido = trim($data['apellido'] ?? '');
        $correo = trim($data['correo'] ?? '');
        $telefono = trim($data['telefono'] ?? ''); // New: Get telefono
        $cargo = trim($data['cargo'] ?? '');
        $rol = trim($data['rol'] ?? 'ejecutivo');
        $jornada_tipo = trim($data['jornada_tipo'] ?? 'completa');
        $incluir_en_horario = intval($data['incluir_en_horario'] ?? 1);
        $foto_b64 = $data['foto'] ?? null;
        $estado = 'activo';

        $errors = [];

        // Validations
        if (empty($rut)) $errors[] = 'El RUT es obligatorio.';
        else if (!preg_match('/^\d{7,8}[0-9Kk]$/', str_replace(['.', '-'], '', $rut))) $errors[] = 'Formato de RUT inválido.';

        if (empty($nombre)) $errors[] = 'El Nombre es obligatorio.';
        if (empty($apellido)) $errors[] = 'El Apellido es obligatorio.';

        if (empty($correo)) $errors[] = 'El Correo es obligatorio.';
        else if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) $errors[] = 'Formato de Correo inválido.';

        if (!empty($telefono) && !preg_match('/^\d{7,15}$/', str_replace([' ', '-', '(', ')'], '', $telefono))) $errors[] = 'El Teléfono debe contener entre 7 y 15 dígitos numéricos.';

        if (!empty($errors)) {
            json_out(['success' => false, 'message' => implode(' ', $errors)], 400);
        }

        // Check for duplicates
        $stmt = $conn->prepare("SELECT id FROM usuarios WHERE rut=? OR correo=?");
        $stmt->bind_param("ss", $rut, $correo);
        $stmt->execute();
        if ($stmt->get_result()->fetch_assoc()) {
            json_out(['success' => false, 'message' => 'RUT o correo ya registrado'], 409);
        }

        $foto_path = null;
        if ($foto_b64) {
            $foto_path = save_base64_image($foto_b64, $uploadsDir);
        }

        $contrasena = DEFAULT_PASSWORD;

        $stmt = $conn->prepare(
          "INSERT INTO usuarios (rut, nombre, apellido, correo, telefono, contrasena, rol, estado, cargo, foto_perfil, jornada_tipo, incluir_en_horario)
           VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param(
          "sssssssssssi",
          $rut,
          $nombre,
          $apellido,
          $correo,
          $telefono,
          $contrasena,
          $rol,
          $estado,
          $cargo,
          $foto_path,
          $jornada_tipo,
          $incluir_en_horario
        );

        if ($stmt->execute()) {
            json_out([
                'success' => true,
                'message' => 'Usuario agregado correctamente',
                'usuario_generado' => $nombre,
                'password_por_defecto' => DEFAULT_PASSWORD
            ]);
        } else {
            json_out([
                'success' => false,
                'message' => 'Error al insertar usuario en la base de datos.',
                'error_db' => $stmt->error
            ], 500);
        }
    }
}

if ($method === 'GET') {
    // 1. Fetch all users
    $user_sql = "SELECT id, rut, nombre, apellido, correo, rol, foto_perfil, telefono, jornada_tipo, incluir_en_horario FROM usuarios ORDER BY nombre ASC, apellido ASC";
    $user_res = $conn->query($user_sql);
    $users = [];
    while ($row = $user_res->fetch_assoc()) {
        $row['disponibilidades'] = []; // Initialize availability array
        $users[$row['id']] = $row;
    }

    // 2. Fetch all availabilities
    $disp_sql = "SELECT id_usuario, dia_semana, hora_inicio, hora_fin FROM disponibilidades ORDER BY id_usuario, FIELD(dia_semana, 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo')";
    $disp_res = $conn->query($disp_sql);
    while ($row = $disp_res->fetch_assoc()) {
        if (isset($users[$row['id_usuario']])) {
            $users[$row['id_usuario']]['disponibilidades'][] = $row;
        }
    }

    json_out(array_values($users));
}

if ($method === 'DELETE') {
    $id = intval($_GET['id'] ?? 0);
    if ($id <= 0) {
        json_out(['success' => false, 'message' => 'Falta id'], 400);
    }

    // Delete photo if it exists
    $stmt = $conn->prepare("SELECT foto_perfil FROM usuarios WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $r = $stmt->get_result()->fetch_assoc();
    if ($r && $r['foto_perfil']) {
      $abs = __DIR__ . "/../" . $r['foto_perfil'];
      if (is_file($abs)) @unlink($abs);
    }

    $stmt = $conn->prepare("DELETE FROM usuarios WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    json_out(['success' => true, 'message' => 'Usuario eliminado']);
}

?>
