<?php
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . "/db.php";
require_once __DIR__ . "/auth_check.php";
require_role('admin');

try {
    $sql = "
        SELECT 
            id, 
            mes, 
            anio, 
            descripcion, 
            fecha_creacion 
        FROM generaciones_horario 
        WHERE estado = 'oficial' 
        ORDER BY anio DESC, mes DESC, fecha_creacion DESC
    ";
    
    $result = $conn->query($sql);
    
    $horarios = [];
    while ($row = $result->fetch_assoc()) {
        $horarios[] = $row;
    }
    
    echo json_encode(['success' => true, 'horarios' => $horarios]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
} finally {
    $conn->close();
}
?>