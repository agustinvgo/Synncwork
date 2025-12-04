<?php
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . "/db.php";
require_once __DIR__ . "/auth_check.php";
require_role('admin'); // Only admins can publish schedules

function json_out($arr, $code = 200) {
    http_response_code($code);
    echo json_encode($arr, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $generacion_id = intval($input['generacion_id'] ?? 0);

    if ($generacion_id <= 0) {
        json_out(['success' => false, 'message' => 'ID de generación de horario no válido.'], 400);
    }

    try {
        // Update the status of the generation to 'oficial'
        $stmt = $conn->prepare("UPDATE generaciones_horario SET estado = 'oficial' WHERE id = ?");
        $stmt->bind_param("i", $generacion_id);

        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                // --- START NOTIFICATION LOGIC ---
                
                // 1. Get schedule details (month, year)
                $stmt_details = $conn->prepare("SELECT mes, anio FROM generaciones_horario WHERE id = ?");
                $stmt_details->bind_param("i", $generacion_id);
                $stmt_details->execute();
                $details_result = $stmt_details->get_result()->fetch_assoc();
                $mes = $details_result['mes'] ?? 'Mes';
                $anio = $details_result['anio'] ?? 'Año';

                // 2. Get all users involved in this schedule
                $stmt_users = $conn->prepare("SELECT DISTINCT usuario_id FROM horarios_generados WHERE generacion_id = ?");
                $stmt_users->bind_param("i", $generacion_id);
                $stmt_users->execute();
                $users_result = $stmt_users->get_result();
                
                $user_ids = [];
                while ($row = $users_result->fetch_assoc()) {
                    $user_ids[] = $row['usuario_id'];
                }

                // 3. Insert notification for each user
                if (!empty($user_ids)) {
                    $titulo = "Horario Publicado";
                    $mensaje = "El horario oficial para $mes/$anio ha sido publicado. Ya puedes revisarlo en la sección 'Mi Horario'.";
                    
                    $stmt_notif = $conn->prepare("INSERT INTO notificaciones (id_usuario, titulo, mensaje) VALUES (?, ?, ?)");
                    
                    foreach ($user_ids as $user_id) {
                        $stmt_notif->bind_param("iss", $user_id, $titulo, $mensaje);
                        $stmt_notif->execute();
                    }
                }
                // --- END NOTIFICATION LOGIC ---

                json_out(['success' => true, 'message' => 'Horario publicado y usuarios notificados correctamente.']);
            } else {
                json_out(['success' => false, 'message' => 'No se encontró el horario o ya estaba publicado.'], 404);
            }
        } else {
            json_out(['success' => false, 'message' => 'Error al publicar el horario.', 'error_db' => $stmt->error], 500);
        }
    } catch (Exception $e) {
        json_out(['success' => false, 'message' => $e->getMessage()], 500);
    } finally {
        $conn->close();
    }
} else {
    json_out(['success' => false, 'message' => 'Método no permitido.'], 405);
}
?>