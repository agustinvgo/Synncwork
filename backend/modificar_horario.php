<?php
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . "/db.php";
require_once __DIR__ . "/auth_check.php";
require_role('admin');

function json_out($arr, $code = 200) {
    http_response_code($code);
    echo json_encode($arr, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_out(['success' => false, 'message' => 'Método no permitido.'], 405);
}

$input = json_decode(file_get_contents('php://input'), true);
$generacion_id = intval($input['generacion_id'] ?? 0);
$shifts = $input['shifts'] ?? [];

if ($generacion_id <= 0) {
    json_out(['success' => false, 'message' => 'ID de generación no válido.'], 400);
}
if (empty($shifts)) {
    json_out(['success' => false, 'message' => 'No se recibieron datos de turnos para guardar.'], 400);
}

$conn->begin_transaction();

try {
    // 1. Delete all existing shifts for this generation
    $stmt_delete = $conn->prepare("DELETE FROM horarios_generados WHERE generacion_id = ?");
    $stmt_delete->bind_param("i", $generacion_id);
    $stmt_delete->execute();

    // 2. Prepare the statement for inserting new shifts
    $stmt_insert = $conn->prepare("INSERT INTO horarios_generados (usuario_id, fecha, hora_inicio, hora_fin, generacion_id) VALUES (?, ?, ?, ?, ?)");

    // 3. Iterate and insert new shifts
    foreach ($shifts as $shift_data) {
        $user_id = intval($shift_data['user_id'] ?? 0);
        $date = $shift_data['date'] ?? null;
        $shift_text = trim($shift_data['shift'] ?? 'Libre');

        if ($user_id <= 0 || $date === null || strtolower($shift_text) === 'libre' || $shift_text === '') {
            continue; // Skip invalid or "Libre" shifts
        }

        // Validate and parse shift text like "09:00-18:00"
        if (preg_match('/^(\d{2}:\d{2})-(\d{2}:\d{2})$/', $shift_text, $matches)) {
            $hora_inicio = $matches[1] . ':00';
            $hora_fin = $matches[2] . ':00';

            $stmt_insert->bind_param("isssi", $user_id, $date, $hora_inicio, $hora_fin, $generacion_id);
            $stmt_insert->execute();
        } else {
            // Optional: Handle invalid shift formats if needed
            // For now, we just ignore them
        }
    }

    // 4. Commit the transaction
    $conn->commit();

    json_out(['success' => true, 'message' => 'Horario modificado correctamente.']);

} catch (Exception $e) {
    $conn->rollback();
    json_out(['success' => false, 'message' => 'Error al modificar el horario: ' . $e->getMessage()], 500);
} finally {
    $conn->close();
}
?>
