-- Script de Inserción de 30 Ejecutivos y sus Disponibilidades
USE `syncwork_db`;

-- =========================================================
-- Grupo 1: 12 Ejecutivos de 44 horas (Martes a Domingo)
-- =========================================================
INSERT INTO `usuarios` (`id`, `rut`, `nombre`, `apellido`, `correo`, `contrasena`, `rol`,
`estado`, `jornada_tipo`, `horas_max_semanales`, `activo`) VALUES
(3, '12.345.678-5', 'Sofía', 'González', 'sofia.gonzalez@syncwork.cl', 'SyncWork321_', 'ejecutivo','activo','completa',44,1),
(4, '16.782.934-3', 'Benjamín', 'Rojas', 'benjamin.rojas@syncwork.cl', 'SyncWork321_', 'ejecutivo','activo','completa',44,1),
(5, '18.905.221-7', 'Isidora', 'Soto', 'isidora.soto@syncwork.cl', 'SyncWork321_', 'ejecutivo','activo','completa',44,1),
(6, '13.569.877-2', 'Vicente', 'Díaz', 'vicente.diaz@syncwork.cl', 'SyncWork321_', 'ejecutivo','activo','completa',44,1),
(7, '17.443.220-1', 'Emilia', 'Pérez', 'emilia.perez@syncwork.cl', 'SyncWork321_', 'ejecutivo','activo','completa',44,1),
(8, '15.908.332-4', 'Joaquín', 'Silva', 'joaquin.silva@syncwork.cl', 'SyncWork321_', 'ejecutivo','activo','completa',44,1),
(9, '19.774.119-6', 'Antonella', 'Martínez', 'antonella.martinez@syncwork.cl', 'SyncWork321_', 'ejecutivo','activo','completa',44,1),
(10, '21.334.556-8', 'Agustín', 'Romero', 'agustin.romero@syncwork.cl', 'SyncWork321_', 'ejecutivo','activo','completa',44,1),
(11, '14.220.998-9', 'Florencia', 'Morales', 'florencia.morales@syncwork.cl', 'SyncWork321_', 'ejecutivo','activo','completa',44,1),
(12, '17.889.110-5', 'Mateo', 'Núñez', 'mateo.nunez@syncwork.cl', 'SyncWork321_', 'ejecutivo','activo','completa',44,1),
(13, '20.111.744-K', 'Maite', 'Castro', 'maite.castro@syncwork.cl', 'SyncWork321_', 'ejecutivo','activo','completa',44,1),
(14, '22.559.331-2', 'Gaspar', 'Castillo', 'gaspar.castillo@syncwork.cl', 'SyncWork321_', 'ejecutivo','activo','completa',44,1);

-- (Disponibilidades se mantienen igual)

-- =========================================================
-- Grupo 2: 4 Ejecutivos de 30 horas (Martes a Viernes)
-- =========================================================
INSERT INTO `usuarios` (`id`, `rut`, `nombre`, `apellido`, `correo`, `contrasena`, `rol`,
`estado`, `jornada_tipo`, `horas_max_semanales`, `activo`) VALUES
(15, '13.667.421-4', 'Amanda', 'Vargas', 'amanda.vargas@syncwork.cl', 'SyncWork321_', 'ejecutivo','activo','parcial_30',30,1),
(16, '12.908.334-1', 'Lucas', 'Herrera', 'lucas.herrera@syncwork.cl', 'SyncWork321_', 'ejecutivo','activo','parcial_30',30,1),
(17, '17.004.992-3', 'Isabella', 'Reyes', 'isabella.reyes@syncwork.cl', 'SyncWork321_', 'ejecutivo','activo','parcial_30',30,1),
(18, '19.556.008-7', 'Martín', 'Muñoz', 'martin.munoz@syncwork.cl', 'SyncWork321_', 'ejecutivo','activo','parcial_30',30,1);

-- (Disponibilidades se mantienen igual)

-- =========================================================
-- Grupo 3: 14 Ejecutivos Part-Time 20h (Sábado y Domingo)
-- =========================================================
INSERT INTO `usuarios` (`id`, `rut`, `nombre`, `apellido`, `correo`, `contrasena`, `rol`,
`estado`, `jornada_tipo`, `horas_max_semanales`, `activo`) VALUES
(19, '16.002.341-2', 'Julieta', 'Flores', 'julieta.flores@syncwork.cl', 'SyncWork321_', 'ejecutivo','activo','parcial_20',20,1),
(20, '18.933.120-9', 'Maximiliano', 'Ruiz', 'maximiliano.ruiz@syncwork.cl', 'SyncWork321_', 'ejecutivo','activo','parcial_20',20,1),
(21, '21.443.998-5', 'Trinidad', 'Jiménez', 'trinidad.jimenez@syncwork.cl', 'SyncWork321_', 'ejecutivo','activo','parcial_20',20,1),
(22, '22.118.774-8', 'Tomás', 'Álvarez', 'tomas.alvarez@syncwork.cl', 'SyncWork321_', 'ejecutivo','activo','parcial_20',20,1),
(23, '13.440.933-K', 'Catalina', 'Vásquez', 'catalina.vasquez@syncwork.cl', 'SyncWork321_', 'ejecutivo','activo','parcial_20',20,1),
(24, '14.992.338-7', 'Sebastián', 'Contreras', 'sebastian.contreras@syncwork.cl', 'SyncWork321_', 'ejecutivo','activo','parcial_20',20,1),
(25, '19.445.110-3', 'Valentina', 'Ríos', 'valentina.rios@syncwork.cl', 'SyncWork321_', 'ejecutivo','activo','parcial_20',20,1),
(26, '18.330.221-6', 'Matías', 'Navarro', 'matias.navarro@syncwork.cl', 'SyncWork321_', 'ejecutivo','activo','parcial_20',20,1),
(27, '16.909.502-4', 'Renata', 'Bravo', 'renata.bravo@syncwork.cl', 'SyncWork321_', 'ejecutivo','activo','parcial_20',20,1),
(28, '12.773.449-8', 'Bautista', 'Soto', 'bautista.soto@syncwork.cl', 'SyncWork321_', 'ejecutivo','activo','parcial_20',20,1),
(29, '15.559.003-1', 'Elena', 'Vega', 'elena.vega@syncwork.cl', 'SyncWork321_', 'ejecutivo','activo','parcial_20',20,1),
(30, '17.440.229-K', 'Francisco', 'Aguilera', 'francisco.aguilera@syncwork.cl', 'SyncWork321_', 'ejecutivo','activo','parcial_20',20,1),
(31, '20.833.554-6', 'Josefa', 'Campos', 'josefa.campos@syncwork.cl', 'SyncWork321_', 'ejecutivo','activo','parcial_20',20,1),
(32, '21.990.003-4', 'Diego', 'Cabrera', 'diego.cabrera@syncwork.cl', 'SyncWork321_', 'ejecutivo','activo','parcial_20',20,1);

-- (Disponibilidades se mantienen igual)

ALTER TABLE `usuarios` AUTO_INCREMENT = 33;

ALTER TABLE `usuarios` AUTO_INCREMENT = 33;

-- =========================================================
-- Disponibilidades generadas aleatoriamente (amplias)
-- =========================================================
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (3, 'Lunes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (3, 'Martes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (3, 'Miércoles', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (3, 'Jueves', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (3, 'Viernes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (3, 'Sábado', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (3, 'Domingo', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (4, 'Lunes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (4, 'Martes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (4, 'Miércoles', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (4, 'Jueves', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (4, 'Viernes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (4, 'Sábado', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (4, 'Domingo', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (5, 'Lunes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (5, 'Martes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (5, 'Miércoles', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (5, 'Jueves', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (5, 'Viernes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (5, 'Sábado', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (5, 'Domingo', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (6, 'Lunes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (6, 'Martes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (6, 'Miércoles', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (6, 'Jueves', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (6, 'Viernes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (6, 'Sábado', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (6, 'Domingo', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (7, 'Lunes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (7, 'Martes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (7, 'Miércoles', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (7, 'Jueves', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (7, 'Viernes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (7, 'Sábado', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (7, 'Domingo', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (8, 'Lunes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (8, 'Martes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (8, 'Miércoles', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (8, 'Jueves', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (8, 'Viernes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (8, 'Sábado', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (8, 'Domingo', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (9, 'Lunes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (9, 'Martes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (9, 'Miércoles', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (9, 'Jueves', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (9, 'Viernes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (9, 'Sábado', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (9, 'Domingo', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (10, 'Lunes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (10, 'Martes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (10, 'Miércoles', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (10, 'Jueves', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (10, 'Viernes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (10, 'Sábado', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (10, 'Domingo', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (11, 'Lunes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (11, 'Martes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (11, 'Miércoles', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (11, 'Jueves', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (11, 'Viernes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (11, 'Sábado', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (11, 'Domingo', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (12, 'Lunes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (12, 'Martes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (12, 'Miércoles', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (12, 'Jueves', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (12, 'Viernes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (12, 'Sábado', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (12, 'Domingo', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (13, 'Lunes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (13, 'Martes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (13, 'Miércoles', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (13, 'Jueves', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (13, 'Viernes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (13, 'Sábado', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (13, 'Domingo', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (14, 'Lunes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (14, 'Martes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (14, 'Miércoles', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (14, 'Jueves', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (14, 'Viernes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (14, 'Sábado', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (14, 'Domingo', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (15, 'Lunes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (15, 'Martes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (15, 'Miércoles', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (15, 'Jueves', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (15, 'Viernes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (15, 'Sábado', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (16, 'Lunes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (16, 'Martes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (16, 'Miércoles', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (16, 'Jueves', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (16, 'Viernes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (16, 'Domingo', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (17, 'Lunes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (17, 'Martes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (17, 'Miércoles', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (17, 'Jueves', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (17, 'Sábado', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (17, 'Domingo', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (18, 'Lunes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (18, 'Miércoles', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (18, 'Jueves', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (18, 'Viernes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (18, 'Sábado', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (18, 'Domingo', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (19, 'Martes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (19, 'Miércoles', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (19, 'Viernes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (19, 'Sábado', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (19, 'Domingo', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (20, 'Lunes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (20, 'Miércoles', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (20, 'Jueves', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (20, 'Sábado', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (20, 'Domingo', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (21, 'Lunes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (21, 'Martes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (21, 'Jueves', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (21, 'Sábado', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (21, 'Domingo', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (22, 'Lunes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (22, 'Miércoles', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (22, 'Viernes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (22, 'Sábado', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (22, 'Domingo', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (23, 'Martes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (23, 'Jueves', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (23, 'Viernes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (23, 'Sábado', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (23, 'Domingo', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (24, 'Lunes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (24, 'Martes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (24, 'Jueves', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (24, 'Sábado', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (24, 'Domingo', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (25, 'Lunes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (25, 'Miércoles', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (25, 'Viernes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (25, 'Sábado', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (25, 'Domingo', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (26, 'Martes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (26, 'Miércoles', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (26, 'Jueves', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (26, 'Sábado', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (26, 'Domingo', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (27, 'Lunes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (27, 'Martes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (27, 'Viernes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (27, 'Sábado', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (27, 'Domingo', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (28, 'Lunes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (28, 'Miércoles', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (28, 'Jueves', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (28, 'Sábado', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (28, 'Domingo', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (29, 'Martes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (29, 'Miércoles', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (29, 'Viernes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (29, 'Sábado', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (29, 'Domingo', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (30, 'Lunes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (30, 'Miércoles', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (30, 'Jueves', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (30, 'Sábado', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (30, 'Domingo', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (31, 'Lunes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (31, 'Martes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (31, 'Jueves', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (31, 'Sábado', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (31, 'Domingo', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (32, 'Lunes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (32, 'Miércoles', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (32, 'Viernes', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (32, 'Sábado', '08:00:00', '21:00:00');
INSERT INTO `disponibilidades` (`id_usuario`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES (32, 'Domingo', '08:00:00', '21:00:00');
