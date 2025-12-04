<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . "/db.php";
require_once __DIR__ . "/auth_check.php";

// require_role('admin'); // Desactivado para depuración

// FUNCIÓN DE NORMALIZACIÓN: Para comparar textos sin importar tildes o mayúsculas
function normalize_string($str) {
    $str = strtolower($str);
    $str = str_replace(
        ['á', 'é', 'í', 'ó', 'ú', 'ü'],
        ['a', 'e', 'i', 'o', 'u', 'u'],
        $str
    );
    return $str;
}

function json_out($data, $code = 200) {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        json_out(['success' => false, 'message' => 'Método no permitido.'], 405);
    }

    $input = json_decode(file_get_contents('php://input'), true);
    $user_ids = $input['userIds'] ?? [];
    $hora_apertura = $input['apertura'] ?? '09:00';
    $hora_cierre = $input['cierre'] ?? '21:00';
    $min_personal_por_dia = $input['minPersonalPorDia'] ?? []; // MODIFICADO
    $tipo_horario = $input['tipoHorario'] ?? 'semanal';
    $incluir_fines_de_semana = $input['incluirFinesDeSemana'] ?? true;

    if (empty($user_ids)) {
        json_out(['success' => false, 'message' => 'No se seleccionaron usuarios.'], 400);
    }

    // =================================================================
    // PASO 1: OBTENER TODOS LOS DATOS NECESARIOS DE LA BD
    // =================================================================

    $placeholders = implode(',', array_fill(0, count($user_ids), '?'));
    $users_sql = "SELECT id, nombre, apellido, tipo_contrato, horas_max_semanales, domingos_trabajados_mes FROM usuarios WHERE id IN ($placeholders)";
    $stmt_users = $conn->prepare($users_sql);
    $stmt_users->bind_param(str_repeat('i', count($user_ids)), ...$user_ids);
    $stmt_users->execute();
    $users_result = $stmt_users->get_result();
    $users = [];
    while ($row = $users_result->fetch_assoc()) {
        $users[$row['id']] = $row;
        $users[$row['id']]['assigned_hours'] = 0;
        $users[$row['id']]['consecutive_days'] = 0;
        $users[$row['id']]['sundays_worked_this_generation'] = 0;
    }

    $availability_sql = "SELECT id_usuario, dia_semana, hora_inicio, hora_fin FROM disponibilidades WHERE id_usuario IN ($placeholders)";
    $stmt_avail = $conn->prepare($availability_sql);
    $stmt_avail->bind_param(str_repeat('i', count($user_ids)), ...$user_ids);
    $stmt_avail->execute();
    $availability_result = $stmt_avail->get_result();
    $availability = [];
    while ($row = $availability_result->fetch_assoc()) {
        $availability[$row['id_usuario']][] = $row;
    }

    $params_sql = "SELECT * FROM parametros_operacion LIMIT 1";
    $params_result = $conn->query($params_sql);
    $parametros_operacion = $params_result->fetch_assoc() ?: [
        'max_dias_seguidos' => 5,
        'descanso_min_entre_jornadas' => 11,
        'domingos_libres_obligatorios_mes' => 2
    ];
    $parametros_operacion['hora_apertura'] = $hora_apertura;
    $parametros_operacion['hora_cierre'] = $hora_cierre;
    // El min_personal ahora se maneja por día, esta línea se elimina.

    $req_sql = "SELECT * FROM requerimientos_turno";
    $req_result = $conn->query($req_sql);
    $requerimientos = [];
    while($row = $req_result->fetch_assoc()){ $requerimientos[] = $row; }

    $feriados_sql = "SELECT fecha FROM feriados";
    $feriados_result = $conn->query($feriados_sql);
    $feriados = [];
    while($row = $feriados_result->fetch_assoc()){ $feriados[] = $row['fecha']; }

    $ausencias_sql = "SELECT id_usuario, fecha_inicio, fecha_fin FROM solicitudes WHERE estado = 'Aprobada' AND id_usuario IN ($placeholders)";
    $stmt_aus = $conn->prepare($ausencias_sql);
    $stmt_aus->bind_param(str_repeat('i', count($user_ids)), ...$user_ids);
    $stmt_aus->execute();
    $ausencias_result = $stmt_aus->get_result();
    $ausencias = [];
    while ($row = $ausencias_result->fetch_assoc()) {
        $ausencias[$row['id_usuario']][] = $row;
    }

    // =================================================================
    // PASO 2: PRE-CÁLCULOS Y CONFIGURACIÓN DEL PERIODO
    // =================================================================

    $dias_semana_en_a_es = ['Monday'=>'Lunes', 'Tuesday'=>'Martes', 'Wednesday'=>'Miércoles', 'Thursday'=>'Jueves', 'Friday'=>'Viernes', 'Saturday'=>'Sábado', 'Sunday'=>'Domingo'];

    if ($tipo_horario === 'semanal') {
        $start_date = new DateTime('monday this week');
        $num_days = 7;
    } else {
        $start_date = new DateTime('first day of this month');
        $num_days = (int)$start_date->format('t');
    }

    $sundays_in_month = 0;
    $temp_date = clone $start_date;
    for ($i = 0; $i < $num_days; $i++) {
        if ($temp_date->format('l') === 'Sunday') {
            $sundays_in_month++;
        }
        $temp_date->modify('+1 day');
    }
    $max_sundays_full_time = $sundays_in_month - ($parametros_operacion['domingos_libres_obligatorios_mes'] ?? 2);

    if ($tipo_horario === 'mensual' && $start_date->format('d') === '01') {
        $user_id_list = implode(',', array_map('intval', $user_ids));
        if (!empty($user_id_list)) {
            $conn->query("UPDATE usuarios SET domingos_trabajados_mes = 0 WHERE id IN ($user_id_list)");
            foreach ($users as &$user) {
                $user['domingos_trabajados_mes'] = 0;
            }
        }
    }
    
    // =================================================================
    // PASO 3: GENERACIÓN DEL HORARIO (ALGORITMO ESTRATÉGICO POR CAPAS)
    // =================================================================
    $schedule = [];
    $schedule_days = [];

    // Determinar el número máximo de pasadas (igual a la mayor dotación requerida en cualquier día)
    $max_passes = 0;
    if (!empty($min_personal_por_dia)) {
        $max_passes = max(array_map('intval', $min_personal_por_dia));
    }

    // Inicializar los días del horario en el array $schedule_days
    for ($i = 0; $i < $num_days; $i++) {
        $d = (clone $start_date)->modify("+$i days");
        $schedule_days[$d->format('d')] = $d->format('l');
    }

    // Bucle principal por "pasadas" o "capas"
    for ($pass = 1; $pass <= $max_passes; $pass++) {
        
        // Reiniciar contadores semanales al inicio de cada pasada para una reevaluación justa
        foreach ($users as &$user) {
            $user['assigned_hours'] = 0;
        }
        // Recalcular horas asignadas hasta el momento
        foreach ($schedule as $uid => $days) {
            $current_week_start = null;
            foreach ($days as $day_num => $hours) {
                $d = DateTime::createFromFormat('Y-m-d', $start_date->format('Y') . '-' . $start_date->format('m') . '-' . $day_num);
                if ($d->format('l') === 'Monday' || $current_week_start === null) {
                    $current_week_start = $d;
                    if (isset($users[$uid])) $users[$uid]['assigned_hours'] = 0;
                }
                if (isset($users[$uid])) $users[$uid]['assigned_hours'] += count($hours);
            }
        }

        // Bucle por cada día del periodo
        for ($day_offset = 0; $day_offset < $num_days; $day_offset++) {
            $date = (clone $start_date)->modify("+$day_offset days");
            $day_str = $date->format('d');
            $day_of_week_en = $date->format('l');
            $day_of_week_es = $dias_semana_en_a_es[$day_of_week_en];

            if (in_array($date->format('Y-m-d'), $feriados)) continue;
            if (!$incluir_fines_de_semana && in_array($day_of_week_en, ['Saturday', 'Sunday'])) continue;

            // Bucle por cada hora del día
            for ($hour = (int)substr($parametros_operacion['hora_apertura'], 0, 2); $hour < (int)substr($parametros_operacion['hora_cierre'], 0, 2); $hour++) {
                
                $required_staff_for_day = intval($min_personal_por_dia[$day_of_week_es] ?? 0);
                
                // Contar cuántos están ya asignados a esta hora
                $currently_assigned = 0;
                foreach ($users as $user_id => $user) {
                    if (isset($schedule[$user_id][$day_str]) && in_array($hour, $schedule[$user_id][$day_str])) {
                        $currently_assigned++;
                    }
                }

                // Si en esta pasada no necesitamos asignar a nadie más, continuamos
                if ($currently_assigned >= $pass || $currently_assigned >= $required_staff_for_day) continue;

                // Buscar un usuario para asignar en esta pasada
                foreach ($users as $user_id => &$user) {
                    
                    // --- INICIO DE VALIDACIONES ---
                    if (isset($schedule[$user_id][$day_str]) && in_array($hour, $schedule[$user_id][$day_str])) continue;
                    if ($user['assigned_hours'] >= ($user['horas_max_semanales'] ?? 44)) continue;
                    
                    $is_absent = false;
                    if (isset($ausencias[$user_id])) {
                        foreach ($ausencias[$user_id] as $aus) {
                            if ($date >= new DateTime($aus['fecha_inicio']) && $date <= new DateTime($aus['fecha_fin'])) {
                                $is_absent = true;
                                break;
                            }
                        }
                    }
                    if ($is_absent) continue;

                    if ($day_of_week_en === 'Sunday' && ($user['tipo_contrato'] === 'completa' || $user['tipo_contrato'] === 'indefinido')) {
                        if (($user['domingos_trabajados_mes'] + $user['sundays_worked_this_generation']) >= $max_sundays_full_time) {
                            continue;
                        }
                    }

                    $previous_day_str = (clone $date)->modify('-1 day')->format('d');
                    if (isset($schedule[$user_id][$previous_day_str])) {
                        $last_day_hours = $schedule[$user_id][$previous_day_str];
                        if (!empty($last_day_hours)) {
                            $last_hour_yesterday = max($last_day_hours);
                            $rest_hours = (24 - ($last_hour_yesterday + 1)) + $hour;
                            if ($rest_hours < ($parametros_operacion['descanso_min_entre_jornadas'] ?? 11)) {
                                continue;
                            }
                        }
                    }

                    $is_available = false;
                    if (isset($availability[$user_id])) {
                        foreach ($availability[$user_id] as $slot) {
                            if (normalize_string($slot['dia_semana']) == normalize_string($day_of_week_es)) {
                                $start_hour_avail = (int)substr($slot['hora_inicio'], 0, 2);
                                $end_hour_avail = (int)substr($slot['hora_fin'], 0, 2);
                                if ($hour >= $start_hour_avail && $hour < $end_hour_avail) {
                                    $is_available = true;
                                    break;
                                }
                            }
                        }
                    }
                    if (!$is_available) continue;

                    // ¡ASIGNAR USUARIO!
                    $user['assigned_hours']++;
                    $schedule[$user_id][$day_str][] = $hour;
                    if ($day_of_week_en === 'Sunday') {
                        $user['sundays_worked_this_generation']++;
                    }
                    
                    break; // Romper bucle de usuarios, solo asignamos uno por hora en cada pasada
                }
            }
        }
    }

    // Recalcular días consecutivos después de la asignación completa
    foreach ($users as $user_id => &$user) {
        $user['consecutive_days'] = 0;
        $max_consecutive = 0;
        for ($day_offset = 0; $day_offset < $num_days; $day_offset++) {
            $date = (clone $start_date)->modify("+$day_offset days");
            $day_str = $date->format('d');
            if (!empty($schedule[$user_id][$day_str])) {
                $user['consecutive_days']++;
            } else {
                $max_consecutive = max($max_consecutive, $user['consecutive_days']);
                $user['consecutive_days'] = 0;
            }
        }
        $user['consecutive_days'] = max($max_consecutive, $user['consecutive_days']);
    }


    // =================================================================
    // PASO 4: CÁLCULO DE RESUMEN DE DOTACIÓN
    // =================================================================
    $daily_summary = [];
    foreach ($schedule_days as $day_num => $day_name_en) {
        $day_name_es = $dias_semana_en_a_es[$day_name_en];
        $actual_staff = 0;
        foreach ($users as $user_id => $user_data) {
            if (!empty($schedule[$user_id][$day_num])) {
                $actual_staff++;
            }
        }
        
        $required_staff = intval($min_personal_por_dia[$day_name_es] ?? 0);
        
        $daily_summary[$day_num] = [
            'actual' => $actual_staff,
            'required' => $required_staff,
            'gap' => $required_staff - $actual_staff
        ];
    }

    // =================================================================
    // PASO 5: PERSISTENCIA EN BASE DE DATOS
    // =================================================================
    
    foreach ($users as $user_id => $user) {
        if ($user['sundays_worked_this_generation'] > 0) {
            $new_total_sundays = $user['domingos_trabajados_mes'] + $user['sundays_worked_this_generation'];
            $conn->query("UPDATE usuarios SET domingos_trabajados_mes = $new_total_sundays WHERE id = $user_id");
        }
    }

    $mes = $start_date->format('m');
    $anio = $start_date->format('Y');
    $descripcion = "Prototipo de horario para $mes/$anio";
    $generado_por = $_SESSION['user_id'] ?? 1;
    $estado_generacion = 'prototipo'; // Nuevo: estado inicial
    $stmt = $conn->prepare("INSERT INTO generaciones_horario (mes, anio, generado_por, descripcion, estado) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iiiss", $mes, $anio, $generado_por, $descripcion, $estado_generacion); // Nuevo tipo 's' para estado
    $stmt->execute();
    $generacion_id = $stmt->insert_id;

    $stmt = $conn->prepare("INSERT INTO horarios_generados (usuario_id, fecha, hora_inicio, hora_fin, generacion_id) VALUES (?, ?, ?, ?, ?)");
    if(is_array($schedule) || is_object($schedule)){
        foreach ($schedule as $user_id => $days) {
            if(is_array($days) || is_object($days)){
                foreach ($days as $day => $hours) {
                    sort($hours);
                    $start_hour = $hours[0];
                    $end_hour = $hours[count($hours) - 1] + 1;
                    $fecha = "$anio-$mes-$day";
                    $hora_inicio = str_pad($start_hour, 2, '0', STR_PAD_LEFT) . ':00:00';
                    $hora_fin = str_pad($end_hour, 2, '0', STR_PAD_LEFT) . ':00:00';
                    $stmt->bind_param("isssi", $user_id, $fecha, $hora_inicio, $hora_fin, $generacion_id);
                    $stmt->execute();
                }
            }
        }
    }

    // =================================================================
    // PASO 6: GENERACIÓN DE HTML (CON FILA DE RESUMEN)
    // =================================================================
    $html = '<div class="table-container"><table class="schedule-table">';
    $html .= '<thead><tr><th>Ejecutivo</th>';
    foreach ($schedule_days as $day_num => $day_name) {
        $class = ($day_name === 'Monday') ? ' class="week-separator"' : '';
        $html .= "<th{$class}>" . $dias_semana_en_a_es[$day_name] . " <br> $day_num</th>";
    }
    $html .= '<th>Total Horas</th>';
    $html .= '</tr></thead>';
    $html .= '<tbody>';

    foreach ($users as $user_id => $user) {
        $html .= '<tr>';
        $html .= '<td class="user-name">' . $user['nombre'] . ' ' . $user['apellido'] . '</td>';
        $total_hours = 0;
        foreach ($schedule_days as $day_num => $day_name) {
            $classes = [];
            if ($day_name === 'Monday') {
                $classes[] = 'week-separator';
            }

            if (isset($schedule[$user_id][$day_num])) {
                $hours = $schedule[$user_id][$day_num];
                sort($hours);
                $start = str_pad($hours[0], 2, '0', STR_PAD_LEFT) . ':00';
                $end = str_pad($hours[count($hours)-1] + 1, 2, '0', STR_PAD_LEFT) . ':00';
                $class_attr = !empty($classes) ? ' class="' . implode(' ', $classes) . '"' : '';
                $html .= "<td{$class_attr}>$start - $end</td>";
                $total_hours += count($hours);
            } else {
                $classes[] = 'libre';
                $class_attr = ' class="' . implode(' ', $classes) . '"';
                $html .= "<td{$class_attr}>Libre</td>";
            }
        }
        $html .= "<td>$total_hours</td>";
        $html .= '</tr>';
    }

    $html .= '</tbody>';

    // LÓGICA MEJORADA: Añadir pie de tabla con el resumen de dotación
    $html .= '<tfoot>';
    // Fila de Dotación Real
    $html .= '<tr style="background-color: #f2f2f2; font-weight: bold;"><td style="text-align: right;">Dotación Real</td>';
    foreach ($schedule_days as $day_num => $day_name) {
        $html .= '<td>' . ($daily_summary[$day_num]['actual'] ?? 0) . '</td>';
    }
    $html .= '<td></td></tr>';
    // Fila de Dotación Requerida
    $html .= '<tr style="background-color: #f2f2f2; font-weight: bold;"><td style="text-align: right;">Dotación Requerida</td>';
    foreach ($schedule_days as $day_num => $day_name) {
        $html .= '<td>' . ($daily_summary[$day_num]['required'] ?? 0) . '</td>';
    }
    $html .= '<td></td></tr>';
    // Fila de Necesidad
    $html .= '<tr style="background-color: #e9e9e9; font-weight: bold;"><td style="text-align: right;">Necesidad (Apoyo)</td>';
    foreach ($schedule_days as $day_num => $day_name) {
        $gap = $daily_summary[$day_num]['gap'] ?? 0;
        $color = $gap > 0 ? '#ffdddd' : '#ddffdd';
        $text = $gap > 0 ? "Faltan $gap" : 'OK';
        $html .= "<td style='background-color: $color;'>" . $text . '</td>';
    }
    $html .= '<td></td></tr>';

    $html .= '</tfoot></table></div>';

    json_out(['success' => true, 'html' => $html, 'generacion_id' => $generacion_id]);

} catch (Exception $e) {
    json_out(['success' => false, 'message' => $e->getMessage() . ' en ' . $e->getFile() . ' linea ' . $e->getLine()], 500);
}
?>