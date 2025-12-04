<?php
// Simple script to seed the database with test users.
// To run, navigate to: http://localhost/syncwork_projec/backend/seed_users.php

header("Content-Type: text/plain; charset=UTF-8");
require_once __DIR__ . "/db.php";

echo "--- Iniciando el proceso de creación de usuarios de prueba ---\n";

// --- Data for generation ---
$first_names = ['Ana', 'Luis', 'Elena', 'Carlos', 'Sofía', 'Miguel', 'Valentina', 'Javier', 'Camila', 'Diego', 'Isabella', 'Andrés', 'Gabriela', 'Juan', 'Martina', 'Pedro', 'Daniela', 'Ricardo', 'Valeria', 'José'];
$last_names = ['González', 'Rodríguez', 'Gómez', 'Fernández', 'López', 'Díaz', 'Martínez', 'Pérez', 'García', 'Sánchez', 'Romero', 'Torres', 'Álvarez', 'Ruiz', 'Ramírez', 'Flores', 'Acosta', 'Benítez', 'Medina', 'Herrera'];
const DEFAULT_PASSWORD = 'SyncWork321_';

// --- Main Seeding Logic ---
try {
    $conn->begin_transaction();

    $stmt = $conn->prepare(
        "INSERT INTO usuarios (rut, nombre, apellido, correo, contrasena, rol, estado, jornada_tipo, incluir_en_horario)" .
        " VALUES (?, ?, ?, ?, ?, 'ejecutivo', 'activo', ?, 1)"
    );

    $created_count = 0;
    for ($i = 0; $i < 40; $i++) {
        $first_name = $first_names[array_rand($first_names)];
        $last_name = $last_names[array_rand($last_names)];
        $rut_num = rand(7000000, 25000000);
        $rut = $rut_num . '-' . rand(0, 9);
        $email = strtolower($first_name) . '.' . strtolower($last_name) . rand(10, 99) . '@example.com';
        
        if ($i < 25) {
            $jornada_tipo = 'completa';
        } else {
            $jornada_tipo = (rand(0, 1) == 0) ? 'parcial_30' : 'parcial_20';
        }

        $stmt->bind_param(
            "ssssss",
            $rut,
            $first_name,
            $last_name,
            $email,
            DEFAULT_PASSWORD,
            $jornada_tipo
        );

        // Execute and ignore duplicate errors for simplicity
        if ($stmt->execute()) {
            $created_count++;
        }
    }

    $conn->commit();
    echo "Proceso completado.\n";
    echo "Se crearon exitosamente $created_count de 40 usuarios.\n";
    echo "(Si el número es menor a 40, es probable que algunos RUTs/correos duplicados fueran omitidos, lo cual es normal).\n";

} catch (Exception $e) {
    $conn->rollback();
    http_response_code(500);
    echo "ERROR: Ocurrió una excepción durante el proceso.\n";
    echo "Mensaje: " . $e->getMessage() . "\n";
}

echo "--- Fin del proceso ---";
?>
