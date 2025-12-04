<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . "/db.php";

// --- Helper Functions ---
function json_out($data, $code = 200) {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

function get_hour($time_str) {
    return (int)explode(':', $time_str)[0];
}

// --- Main Logic ---
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_out(['success' => false, 'message' => 'Método no permitido.'], 405);
}

$input = json_decode(file_get_contents('php://input'), true);

// 1. Get Parameters
$user_ids = $input['userIds'] ?? [];
$hora_apertura = get_hour($input['apertura'] ?? '09:00');
$hora_cierre = get_hour($input['cierre'] ?? '21:00');
$min_personal = intval($input['minPersonal'] ?? 1);
$tipo_horario = $input['tipoHorario'] ?? 'semanal';
$incluir_fines_de_semana = $input['incluirFinesDeSemana'] ?? true;

if (empty($user_ids) || !is_array($user_ids)) {
    json_out(['success' => false, 'message' => 'No se seleccionaron usuarios válidos.'], 400);
}

// 2. Fetch Users and Pre-process Availability
$placeholders = implode(',', array_fill(0, count($user_ids), '?'));
$users_sql = "SELECT id, nombre, apellido, jornada_tipo FROM usuarios WHERE id IN ($placeholders)";
$stmt_users = $conn->prepare($users_sql);
$stmt_users->bind_param(str_repeat('i', count($user_ids)), ...$user_ids);
$stmt_users->execute();
$users_result = $stmt_users->get_result();

$users = [];
while ($row = $users_result->fetch_assoc()) {
    $max_hours = ($row['jornada_tipo'] === 'parcial_30') ? 30 : (($row['jornada_tipo'] === 'parcial_20') ? 20 : 44);
    $users[$row['id']] = [
        'id' => $row['id'],
        'nombre' => $row['nombre'] . ' ' . $row['apellido'],
        'max_hours' => $max_hours,
        'assigned_hours' => 0
    ];
}

$availability_sql = "SELECT id_usuario, dia_semana, hora_inicio, hora_fin FROM disponibilidades WHERE id_usuario IN ($placeholders)";
$stmt_avail = $conn->prepare($availability_sql);
$stmt_avail->bind_param(str_repeat('i', count($user_ids)), ...$user_ids);
$stmt_avail->execute();
$availability_result = $stmt_avail->get_result();

$availability_by_hour = []; // [day][hour] => [user_id, user_id, ...]
while ($row = $availability_result->fetch_assoc()) {
    $user_id = $row['id_usuario'];
    $day = $row['dia_semana'];
    $start = get_hour($row['hora_inicio']);
    $end = get_hour($row['hora_fin']);
    for ($hour = $start; $hour < $end; $hour++) {
        $availability_by_hour[$day][$hour][] = $user_id;
    }
}

// 3. Generate Schedule
$days_map_es = ['Monday' => 'Lunes', 'Tuesday' => 'Martes', 'Wednesday' => 'Miércoles', 'Thursday' => 'Jueves', 'Friday' => 'Viernes', 'Saturday' => 'Sábado', 'Sunday' => 'Domingo'];
$schedule_days = [];
$schedule_dates = [];

if ($tipo_horario === 'semanal') {
    for ($i = 0; $i < 7; $i++) {
        $date = new DateTime('monday this week +'.$i.' days');
        $schedule_dates[] = $date;
    }
} else { // Mensual
    $month_start = new DateTime('first day of this month');
    $month_end = new DateTime('last day of this month');
    $current = clone $month_start;
    while ($current <= $month_end) {
        $schedule_dates[] = clone $current;
        $current->modify('+1 day');
    }
}

$hourly_assignments = [];
$missing_staff_per_day = [];

foreach ($schedule_dates as $date) {
    $day_name_en = $date->format('l');
    $day_name_es = $days_map_es[$day_name_en];
    $day_key = ($tipo_horario === 'semanal') ? $day_name_es : $day_name_es . ' ' . $date->format('d');

    if (!$incluir_fines_de_semana && in_array($day_name_es, ['Sábado', 'Domingo'])) continue;
    
    $schedule_days[] = $day_key;
    $missing_staff_per_day[$day_key] = 0;

    for ($hour = $hora_apertura; $hour < $hora_cierre; $hour++) {
        $potential_users = $availability_by_hour[$day_name_es][$hour] ?? [];
        shuffle($potential_users);
        
        $assigned_for_hour = [];
        foreach ($potential_users as $user_id) {
            if (count($assigned_for_hour) >= $min_personal) break;
            if ($users[$user_id]['assigned_hours'] < $users[$user_id]['max_hours']) {
                $assigned_for_hour[] = $user_id;
            }
        }
        
        foreach($assigned_for_hour as $user_id) {
            $users[$user_id]['assigned_hours']++;
        }

        $hourly_assignments[$day_key][$hour] = $assigned_for_hour;
        $deficit = $min_personal - count($assigned_for_hour);
        if ($deficit > $missing_staff_per_day[$day_key]) {
            $missing_staff_per_day[$day_key] = $deficit;
        }
    }
}

// 4. Consolidate shifts
$final_schedule_rows = [];
foreach ($users as $user) {
    $row = ['userName' => $user['nombre'], 'shifts' => []];
    foreach ($schedule_days as $day_key) {
        $start_hour = null;
        $shift_str = '';
        if (isset($hourly_assignments[$day_key])) {
            for ($hour = $hora_apertura; $hour <= $hora_cierre; $hour++) {
                $is_assigned = isset($hourly_assignments[$day_key][$hour]) && in_array($user['id'], $hourly_assignments[$day_key][$hour]);
                if ($is_assigned && $start_hour === null) {
                    $start_hour = $hour;
                } elseif (!$is_assigned && $start_hour !== null) {
                    $end_hour = $hour;
                    $shift_str .= ($shift_str ? ', ' : '') . str_pad($start_hour, 2, '0', STR_PAD_LEFT) . ':00-' . str_pad($end_hour, 2, '0', STR_PAD_LEFT) . ':00';
                    $start_hour = null;
                }
            }
        }
        $row['shifts'][$day_key] = $shift_str;
    }
    $final_schedule_rows[] = $row;
}

// 5. Return JSON
json_out([
    'success' => true,
    'schedule' => [
        'headers' => $schedule_days,
        'rows' => $final_schedule_rows,
        'missing_staff' => $missing_staff_per_day
    ]
]);
?>
