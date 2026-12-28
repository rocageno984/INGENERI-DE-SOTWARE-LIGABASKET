-- ============================================================================
-- Issue #1: Restringir la gestión de la liga al administrador
-- Fecha: 2026-12-27
-- Descripción:
--   1. Agrega la columna `rol` a la tabla `usuarios` con valores 'admin' y 'usuario'.
--   2. Asigna el rol 'admin' al usuario administrador principal (admin@liga.pe).
--   3. Actualiza el hash de contraseña si aún conserva el placeholder inicial
--      ('clave_segura_hash') por el hash bcrypt de 'admin123'.
--   4. Si no existe 'admin@liga.pe', lo inserta como administrador.
-- ============================================================================

USE `liga_basquetbol`;

-- 1. Agregar columna de rol (por defecto todos los usuarios son 'usuario')
ALTER TABLE `usuarios`
    ADD COLUMN IF NOT EXISTS `rol` ENUM('admin', 'usuario') NOT NULL DEFAULT 'usuario' AFTER `contrasena`;

-- 2. Asignar rol 'admin' al usuario administrador existente
UPDATE `usuarios`
SET `rol` = 'admin'
WHERE `correo_electronico` = 'admin@liga.pe';

-- 3. Reemplazar el placeholder de contraseña inicial por un hash bcrypt válido (clave: admin123)
UPDATE `usuarios`
SET `contrasena` = '$2y$10$7MgUBzuFgTk6Vufc9pmpZ.cvIua648hSvZ4B7rc5afqX8fShpquhO'
WHERE `correo_electronico` = 'admin@liga.pe'
  AND `contrasena` = 'clave_segura_hash';

-- 4. Insertar cuenta administradora si no existiera en la base de datos (clave: admin123)
INSERT INTO `usuarios` (`nombre`, `correo_electronico`, `contrasena`, `rol`)
SELECT 'Administrador', 'admin@liga.pe', '$2y$10$7MgUBzuFgTk6Vufc9pmpZ.cvIua648hSvZ4B7rc5afqX8fShpquhO', 'admin'
WHERE NOT EXISTS (
    SELECT 1 FROM `usuarios` WHERE `correo_electronico` = 'admin@liga.pe'
);
