<?php
session_start();
require_once __DIR__ . "/db.php";
require_once __DIR__ . "/auth_check.php";

require_login();

$id_usuario = $_SESSION['user_id'];

if (isset($_GET['action'])) {
    $action = $_GET['action'];

    if ($action === 'unread_count') {
        $stmt = $conn->prepare("SELECT COUNT(*) AS unread_count FROM notificaciones WHERE id_usuario = ? AND leido = 0");
        $stmt->bind_param("i", $id_usuario);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        header('Content-Type: application/json');
        echo json_encode(['unread_count' => $row['unread_count']]);
        exit;
    }

    if ($action === 'mark_as_read' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = json_decode(file_get_contents('php://input'), true);
        $notification_id = $data['notification_id'] ?? null;

        if ($notification_id) {
            $stmt = $conn->prepare("UPDATE notificaciones SET leido = 1 WHERE id = ? AND id_usuario = ?");
            $stmt->bind_param("ii", $notification_id, $id_usuario);
            if ($stmt->execute()) {
                header('Content-Type: application/json');
                echo json_encode(['success' => true, 'message' => 'Notificación marcada como leída.']);
            } else {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Error al marcar notificación como leída.']);
            }
        } else {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'ID de notificación no proporcionado.']);
        }
        exit;
    }
}

// This endpoint serves notifications for the logged-in user.
// If the user is an admin, it could show all notifications, but for now
// we will keep it simple and show notifications directed to or created by the user.

$sql = "";
if ($_SESSION['rol'] === 'admin') {
    // Admins see all notifications, joined with user info
    $sql = "SELECT n.id, n.titulo, n.mensaje, n.leido, n.fecha_creacion, u.nombre, u.apellido 
            FROM notificaciones n 
            JOIN usuarios u ON n.id_usuario = u.id 
            ORDER BY n.fecha_creacion DESC LIMIT 50";
    $stmt = $conn->prepare($sql);
} else {
    // Users see notifications where they are the subject
    $sql = "SELECT id, titulo, mensaje, leido, fecha_creacion 
            FROM notificaciones 
            WHERE id_usuario = ? 
            ORDER BY fecha_creacion DESC LIMIT 50";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_usuario);
}

$stmt->execute();
$result = $stmt->get_result();
$notifications = [];
while($row = $result->fetch_assoc()) {
    $notifications[] = $row;
}

header('Content-Type: application/json');
echo json_encode($notifications);
exit;
?>
