<?php
require_once __DIR__ . "/db.php";
require_once __DIR__ . "/auth_check.php";
require_role('admin');

$generacion_id = intval($_GET['generacion_id'] ?? 0);

if ($generacion_id <= 0) {
    http_response_code(400);
    echo "ID de generación no válido.";
    exit;
}

try {
    // 1. Get all users and their shifts for this generation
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
        $user_id = $row['usuario_id'];
        $user_name = $row['apellido'] . ', ' . $row['nombre'];
        $date = new DateTime($row['fecha']);
        $date_str = $date->format('Y-m-d');
        
        $start_time = new DateTime($row['hora_inicio']);
        $end_time = new DateTime($row['hora_fin']);
        $shift = $start_time->format('H:i') . ' - ' . $end_time->format('H:i');

        if (!isset($schedule_data[$user_id])) {
            $schedule_data[$user_id] = [];
            $all_users[$user_id] = $user_name;
        }
        $schedule_data[$user_id][$date_str] = $shift;
        $all_dates[$date_str] = true;
    }

    if (empty($schedule_data)) {
        http_response_code(404);
        echo "No se encontraron datos para este horario.";
        exit;
    }

    ksort($all_dates);
    $date_keys = array_keys($all_dates);

    // 2. Set headers for CSV download
    $filename = "horario_" . $generacion_id . "_" . date('Y-m-d') . ".csv";
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');

    // 3. Output CSV data
    $output = fopen('php://output', 'w');
    
    // BOM for UTF-8
    fputs($output, "\xEF\xBB\xBF");

    // Write header row
    $header = ['Ejecutivo'];
    foreach ($date_keys as $date_str) {
        $header[] = (new DateTime($date_str))->format('d/m/Y');
    }
    fputcsv($output, $header, ';');

    // Write data rows
    foreach ($all_users as $user_id => $user_name) {
        $row = [$user_name];
        foreach ($date_keys as $date_str) {
            $row[] = $schedule_data[$user_id][$date_str] ?? 'Libre';
        }
        fputcsv($output, $row, ';');
    }

    fclose($output);

} catch (Exception $e) {
    http_response_code(500);
    echo "Error al generar el archivo CSV: " . $e->getMessage();
} finally {
    $conn->close();
}
?>
