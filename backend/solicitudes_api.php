<?php
session_start();
require_once __DIR__ . "/db.php";

// Gracefully handle DB connection errors
if ($conn->connect_error) {
    header('Content-Type: application/json');
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed: ' . $conn->connect_error]);
    exit;
}

require_once __DIR__ . "/auth_check.php";

require_login();

// GET request handler for fetching requests
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // This endpoint is used by both admins and users.
    $solicitudes = [];
    
    if ($_SESSION['rol'] === 'admin') {
        // Admin: Get all requests and join with user names
        $sql = "SELECT s.id, s.id_usuario, u.nombre, u.apellido, s.tipo, s.fecha_inicio, s.fecha_fin, s.motivo, s.estado, s.fecha_creacion 
                FROM solicitudes s
                JOIN usuarios u ON s.id_usuario = u.id
                ORDER BY s.fecha_creacion DESC";
        $result = $conn->query($sql);
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $solicitudes[] = $row;
            }
        }
    } else {
        // Regular user (ejecutivo): Get only their own requests
        $id_usuario = $_SESSION['user_id'];
        $sql = "SELECT id, tipo, fecha_inicio, fecha_fin, motivo, estado, fecha_creacion 
                FROM solicitudes 
                WHERE id_usuario = ? 
                ORDER BY fecha_creacion DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id_usuario);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $solicitudes[] = $row;
            }
        }
    }
    
    header('Content-Type: application/json');
    echo json_encode($solicitudes);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_GET['action'] ?? 'create';

    if ($action === 'create') {
        $data = json_decode(file_get_contents('php://input'), true);
    
        $tipo = $data['request_type'] ?? '';
        $fecha_inicio = $data['start_date'] ?? '';
        $fecha_fin = $data['end_date'] ?? '';
        $motivo = $data['reason'] ?? '';
        $id_usuario = $_SESSION['user_id'];
        $user_name = $_SESSION['nombre'] ?? 'un usuario';

        if (empty($tipo) || empty($fecha_inicio) || empty($fecha_fin) || empty($motivo)) {
            echo json_encode(['success' => false, 'message' => 'Por favor, completa todos los campos de la solicitud.']);
            exit;
        }

        // 1. Insert the request into the 'solicitudes' table
        $stmt = $conn->prepare("INSERT INTO solicitudes (id_usuario, tipo, fecha_inicio, fecha_fin, motivo) VALUES (?, ?, ?, ?, ?)");
        if ($stmt === false) {
            echo json_encode(['success' => false, 'message' => 'Error al preparar la solicitud.']);
            exit;
        }
        
        $stmt->bind_param("issss", $id_usuario, $tipo, $fecha_inicio, $fecha_fin, $motivo);

        if ($stmt->execute()) {
            // 2. If successful, insert a notification for the admin
            // Get admin user ID for notification
            $admin_id = 1; // Assuming admin user ID is 1, or fetch dynamically if multiple admins

            $titulo_notif = "Nueva Solicitud de {$tipo}";
            $mensaje_notif = "El usuario {$user_name} ha enviado una nueva solicitud de '{$tipo}'.";
            $stmt_notif = $conn->prepare("INSERT INTO notificaciones (id_usuario, titulo, mensaje) VALUES (?, ?, ?)");
            if ($stmt_notif) {
                $stmt_notif->bind_param("iss", $admin_id, $titulo_notif, $mensaje_notif);
                $stmt_notif->execute();
            }
            
            echo json_encode(['success' => true, 'message' => 'Solicitud enviada con éxito.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al enviar la solicitud.']);
        }
    }
    elseif ($action === 'update_status') {
        require_role('admin');
        $updates = json_decode(file_get_contents('php://input'), true);

        if (empty($updates)) {
            echo json_encode(['success' => false, 'message' => 'No hay cambios para guardar.']);
            exit;
        }

        $conn->begin_transaction();
        try {
            $stmt_update = $conn->prepare("UPDATE solicitudes SET estado = ? WHERE id = ?");
            $stmt_delete = $conn->prepare("DELETE FROM solicitudes WHERE id = ?");
            $stmt_notif = $conn->prepare("INSERT INTO notificaciones (id_usuario, titulo, mensaje) VALUES (?, ?, ?)");

            foreach ($updates as $update) {
                $estado = $update['estado'];
                $id = $update['id'];
                $id_usuario = $update['id_usuario'];
                $tipo = $update['tipo'];

                // Update the request status
                $stmt_update->bind_param("si", $estado, $id);
                $stmt_update->execute();

                // Send notification back to the user
                $titulo_notif = "Solicitud Actualizada";
                $mensaje = "Tu solicitud de '{$tipo}' ha sido actualizada a: {$estado}.";
                $stmt_notif->bind_param("iss", $id_usuario, $titulo_notif, $mensaje);
                $stmt_notif->execute();

                // If the request is approved, delete it
                if ($estado === 'Aprobada') {
                    $stmt_delete->bind_param("i", $id);
                    $stmt_delete->execute();
                }
            }

            $conn->commit();
            echo json_encode(['success' => true, 'message' => 'Cambios guardados con éxito.']);

        } catch (Exception $e) {
            $conn->rollback();
            echo json_encode(['success' => false, 'message' => 'Error al guardar los cambios: ' . $e->getMessage()]);
        }
        exit;
    }
}
?>