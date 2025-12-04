<?php
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . "/db.php";
require_once __DIR__ . "/auth_check.php";
require_login(); // Any logged-in user can access their schedule

$user_id = $_SESSION['user_id'] ?? 'UNKNOWN'; // Add null coalescing for safety

error_log("horario_usuario_api.php: user_id from session: " . $user_id);

try {
    // 1. Find the most recent 'oficial' generation overall.
    $sql_gen = "
        SELECT id as generacion_id
        FROM generaciones_horario
        WHERE estado = 'oficial'
        ORDER BY anio DESC, mes DESC, fecha_creacion DESC
        LIMIT 1
    ";
    error_log("horario_usuario_api.php: SQL_GEN query (overall latest): " . $sql_gen);

    $stmt_gen = $conn->prepare($sql_gen);
    if (!$stmt_gen) {
        error_log("horario_usuario_api.php: Prepare failed: " . $conn->error);
        throw new Exception("Failed to prepare statement for generacion_id.");
    }
    $stmt_gen->execute();
    $result_gen = $stmt_gen->get_result()->fetch_assoc();
    $generacion_id = $result_gen['generacion_id'] ?? null;

    error_log("horario_usuario_api.php: Found overall latest generacion_id: " . ($generacion_id ?? 'null'));

    if ($generacion_id === null) {
        echo json_encode(['success' => true, 'data' => null, 'message' => 'No hay horarios oficiales publicados en el sistema.']);
        exit;
    }

    // 2. Get all users and their shifts for that specific generation
    $sql = "
        SELECT
            u.id as usuario_id,
            u.nombre,
            u.apellido,
            h.fecha,
            h.hora_inicio,
            h.hora_fin
        FROM horarios_generados h
        JOIN usuarios u ON h.usuario_id = u.id
        WHERE h.generacion_id = ?
        ORDER BY u.apellido, u.nombre, h.fecha
    ";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $generacion_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $schedule_data = [];
    $all_dates = [];
    $all_users = [];

    while ($row = $result->fetch_assoc()) {
        $uid = $row['usuario_id'];
        $user_name = $row['nombre'] . ' ' . $row['apellido'];
        $date = new DateTime($row['fecha']);
        $date_str = $date->format('Y-m-d');
        
        $start_time = new DateTime($row['hora_inicio']);
        $end_time = new DateTime($row['hora_fin']);
        $shift = $start_time->format('H:i') . '-' . $end_time->format('H:i');

        if (!isset($schedule_data[$uid])) {
            $schedule_data[$uid] = [];
            $all_users[$uid] = $user_name;
        }
        $schedule_data[$uid][$date_str] = $shift;
        $all_dates[$date_str] = true;
    }

    ksort($all_dates);
    $date_keys = array_keys($all_dates);
    
    // Re-structure data for easier consumption by the frontend grid
    $grid = [
        'users' => $all_users,
        'dates' => $date_keys,
        'schedule' => $schedule_data
    ];

    $executive_message = null;
    if (!isset($grid['users'][$user_id])) {
        $executive_message = "No estás incluido en este horario. Consulta con tu administrador.";
    } else if (empty($grid['schedule'][$user_id])) {
        $executive_message = "Estás en este horario, pero no tienes turnos asignados. ¡Disfruta tu tiempo libre!";
    }

    echo json_encode(['success' => true, 'data' => $grid, 'executive_message' => $executive_message]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
} finally {
    $conn->close();
}
?>