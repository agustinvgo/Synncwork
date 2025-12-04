<?php
session_start();
require_once __DIR__ . "/db.php";
require_once __DIR__ . "/auth_check.php";

require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $availability = $data['availability'] ?? [];
    $user_id = $_SESSION['user_id'];
    $user_name = $_SESSION['nombre'];

    // Clear previous availability
    $stmt = $conn->prepare("DELETE FROM disponibilidades WHERE id_usuario = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();

    // Insert new availability
    $stmt = $conn->prepare("INSERT INTO disponibilidades (id_usuario, dia_semana, hora_inicio, hora_fin) VALUES (?, ?, ?, ?)");
    foreach ($availability as $slot) {
        $stmt->bind_param("isss", $user_id, $slot['day'], $slot['start'], $slot['end']);
        $stmt->execute();
    }

    // Insert notification for admin
    $mensaje = "El usuario " . $user_name . " ha actualizado su disponibilidad.";
    $stmt = $conn->prepare("INSERT INTO notificaciones (id_usuario, mensaje) VALUES (?, ?)");
    if ($stmt) {
        $stmt->bind_param("is", $user_id, $mensaje);
        $stmt->execute();
    }

    echo json_encode(['success' => true, 'message' => 'Disponibilidad guardada con éxito.']);
}
?>