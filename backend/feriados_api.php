<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . '/db.php';

// Pequeña función para estandarizar la salida JSON
function json_output($data, $code = 200) {
    http_response_code($code);
    echo json_encode($data);
    exit();
}

$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($method) {
        case 'GET':
            // Listar todos los feriados
            $result = $conn->query("SELECT fecha, descripcion FROM feriados ORDER BY fecha ASC");
            $feriados = [];
            while ($row = $result->fetch_assoc()) {
                $feriados[] = $row;
            }
            json_output(['success' => true, 'feriados' => $feriados]);
            break;

        case 'POST':
            // Crear un nuevo feriado
            $input = json_decode(file_get_contents('php://input'), true);
            $fecha = $input['fecha'] ?? null;
            $descripcion = $input['descripcion'] ?? null;

            if (!$fecha || !$descripcion) {
                json_output(['success' => false, 'message' => 'La fecha y la descripción son obligatorias.'], 400);
            }

            // Validar formato de fecha YYYY-MM-DD
            $d = DateTime::createFromFormat('Y-m-d', $fecha);
            if (!$d || $d->format('Y-m-d') !== $fecha) {
                 json_output(['success' => false, 'message' => 'Formato de fecha inválido. Use YYYY-MM-DD.'], 400);
            }

            $stmt = $conn->prepare("INSERT INTO feriados (fecha, descripcion) VALUES (?, ?)");
            $stmt->bind_param("ss", $fecha, $descripcion);
            
            if ($stmt->execute()) {
                json_output(['success' => true, 'message' => 'Feriado guardado con éxito.']);
            } else {
                // Manejar error de duplicado
                if ($conn->errno == 1062) {
                    json_output(['success' => false, 'message' => 'El feriado para esta fecha ya existe.'], 409);
                }
                json_output(['success' => false, 'message' => 'Error al guardar el feriado.'], 500);
            }
            $stmt->close();
            break;

        case 'DELETE':
            // Eliminar un feriado
            // La fecha se pasará como un parámetro en la URL, ej: /feriados_api.php?fecha=2025-12-25
            $fecha = $_GET['fecha'] ?? null;

            if (!$fecha) {
                json_output(['success' => false, 'message' => 'La fecha es obligatoria para eliminar.'], 400);
            }

            $stmt = $conn->prepare("DELETE FROM feriados WHERE fecha = ?");
            $stmt->bind_param("s", $fecha);

            if ($stmt->execute()) {
                if ($stmt->affected_rows > 0) {
                    json_output(['success' => true, 'message' => 'Feriado eliminado con éxito.']);
                } else {
                    json_output(['success' => false, 'message' => 'No se encontró un feriado en esa fecha.'], 404);
                }
            } else {
                json_output(['success' => false, 'message' => 'Error al eliminar el feriado.'], 500);
            }
            $stmt->close();
            break;

        default:
            json_output(['success' => false, 'message' => 'Método no permitido.'], 405);
            break;
    }
} catch (Exception $e) {
    json_output(['success' => false, 'message' => 'Excepción: ' . $e->getMessage()], 500);
}

$conn->close();
?>
