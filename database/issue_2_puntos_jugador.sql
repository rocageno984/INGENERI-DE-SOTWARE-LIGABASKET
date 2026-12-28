-- ============================================================================
-- Issue #2: Registrar puntos por jugador
-- Fecha: 2026-12-27
-- Descripción:
--   Crea la tabla `puntos_jugadores` para registrar los puntos anotados por
--   cada jugador en un partido y calcular estadísticas individuales.
-- ============================================================================

USE `liga_basquetbol`;

CREATE TABLE IF NOT EXISTS `puntos_jugadores` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_partido` int(11) NOT NULL,
  `id_jugador` int(11) NOT NULL,
  `puntos` int(11) NOT NULL DEFAULT 0,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_actualizacion` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_partido_jugador` (`id_partido`, `id_jugador`),
  KEY `fk_puntos_partido` (`id_partido`),
  KEY `fk_puntos_jugador` (`id_jugador`),
  CONSTRAINT `fk_puntos_partido` FOREIGN KEY (`id_partido`) REFERENCES `partidos` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_puntos_jugador` FOREIGN KEY (`id_jugador`) REFERENCES `jugadores` (`id`) ON DELETE CASCADE,
  CONSTRAINT `chk_puntos_no_negativos` CHECK (`puntos` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
