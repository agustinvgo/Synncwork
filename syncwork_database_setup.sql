-- Script de Base de Datos Completo para SyncWork
-- Versión: 1.0
-- Este script crea la base de datos, todas las tablas necesarias,
-- y dos usuarios iniciales (admin y ejecutivo).

--
-- Base de datos: `syncwork_db`
--
CREATE DATABASE IF NOT EXISTS `syncwork_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `syncwork_db`;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--
CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `rut` varchar(255) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `apellido` varchar(255) NOT NULL,
  `correo` varchar(255) NOT NULL,
  `telefono` varchar(255) DEFAULT NULL,
  `contrasena` varchar(255) NOT NULL,
  `rol` varchar(50) NOT NULL,
  `estado` varchar(50) NOT NULL,
  `cargo` varchar(255) DEFAULT NULL,
  `foto_perfil` varchar(255) DEFAULT NULL,
  `jornada_tipo` varchar(50) DEFAULT NULL,
  `incluir_en_horario` tinyint(1) DEFAULT 1,
  `tipo_contrato` varchar(50) DEFAULT NULL,
  `horas_max_semanales` int(11) DEFAULT NULL,
  `horas_min_semanales` int(11) DEFAULT NULL,
  `activo` tinyint(1) DEFAULT 1,
  `domingos_trabajados_mes` int(11) DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `rut` (`rut`),
  UNIQUE KEY `correo` (`correo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `usuarios`
--
INSERT INTO `usuarios` (`id`, `rut`, `nombre`, `apellido`, `correo`, `telefono`, `contrasena`, `rol`, `estado`, `cargo`, `foto_perfil`, `jornada_tipo`, `incluir_en_horario`, `tipo_contrato`, `horas_max_semanales`, `horas_min_semanales`, `activo`, `domingos_trabajados_mes`) VALUES
(1, '1-9', 'Admin', 'SyncWork', 'admin@syncwork.cl', '987654321', 'SyncWork321_', 'admin', 'activo', 'Administrador', NULL, 'completa', 1, 'Indefinido', 44, 40, 1, 0),
(2, '2-7', 'Juan', 'Perez', 'juan.perez@syncwork.cl', '123456789', 'SyncWork321_', 'ejecutivo', 'activo', 'Ejecutivo de Ventas', NULL, 'completa', 1, 'Indefinido', 44, 40, 1, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `notificaciones`
--
CREATE TABLE `notificaciones` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_usuario` int(11) NOT NULL,
  `titulo` varchar(255) DEFAULT 'Notificación',
  `mensaje` text NOT NULL,
  `leido` tinyint(1) NOT NULL DEFAULT 0,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `id_usuario` (`id_usuario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `solicitudes`
--
CREATE TABLE `solicitudes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_usuario` int(11) NOT NULL,
  `tipo` varchar(50) NOT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date NOT NULL,
  `motivo` text NOT NULL,
  `estado` varchar(50) NOT NULL DEFAULT 'Pendiente',
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_respuesta` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `id_usuario` (`id_usuario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `disponibilidades`
--
CREATE TABLE `disponibilidades` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_usuario` int(11) NOT NULL,
  `dia_semana` ENUM('Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo') NOT NULL,
  `hora_inicio` time NOT NULL,
  `hora_fin` time NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_usuario` (`id_usuario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `requerimientos_turno`
--
CREATE TABLE `requerimientos_turno` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fecha` date NOT NULL,
  `franja` varchar(255) NOT NULL,
  `rol` varchar(255) NOT NULL,
  `cantidad_min_personas` int(11) NOT NULL,
  `cantidad_max_personas` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `parametros_operacion`
--
CREATE TABLE `parametros_operacion` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `local_sede` varchar(255) DEFAULT NULL,
  `hora_apertura` time NOT NULL,
  `hora_cierre` time NOT NULL,
  `descanso_min_entre_jornadas` int(11) NOT NULL,
  `max_dias_seguidos` int(11) NOT NULL,
  `permitir_horas_extra` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `feriados`
--
CREATE TABLE `feriados` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fecha` date NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `fecha` (`fecha`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `horarios_generados`
--
CREATE TABLE `horarios_generados` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `usuario_id` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `hora_inicio` time NOT NULL,
  `hora_fin` time NOT NULL,
  `franja` varchar(255) DEFAULT NULL,
  `generacion_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `usuario_id` (`usuario_id`),
  KEY `generacion_id` (`generacion_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `generaciones_horario`
--
CREATE TABLE `generaciones_horario` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `mes` int(11) NOT NULL,
  `anio` int(11) NOT NULL,
  `fecha_generacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `generado_por` int(11) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `estado` ENUM('prototipo', 'oficial') NOT NULL DEFAULT 'prototipo',
  `fecha_creacion` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `generado_por` (`generado_por`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- AUTO_INCREMENT para las tablas volcadas
--

ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Filtros para las tablas
--

ALTER TABLE `notificaciones`
  ADD CONSTRAINT `notificaciones_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

ALTER TABLE `solicitudes`
  ADD CONSTRAINT `solicitudes_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

ALTER TABLE `disponibilidades`
  ADD CONSTRAINT `disponibilidades_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

ALTER TABLE `horarios_generados`
  ADD CONSTRAINT `horarios_generados_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `horarios_generados_ibfk_2` FOREIGN KEY (`generacion_id`) REFERENCES `generaciones_horario` (`id`) ON DELETE CASCADE;

ALTER TABLE `generaciones_horario`
  ADD CONSTRAINT `generaciones_horario_ibfk_1` FOREIGN KEY (`generado_por`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;
