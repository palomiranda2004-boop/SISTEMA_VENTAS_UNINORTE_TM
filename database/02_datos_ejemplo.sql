-- =====================================================================
--  OPCIONAL: productos de ejemplo para probar el CRUD y el Dashboard.
--  Ejecutar SOLO si la tabla tm_producto está vacía.
--  (No se cargan usuarios: el usuario de prueba debe crearse desde el
--  módulo de usuarios del sistema.)
-- =====================================================================

SET NAMES utf8mb4;

INSERT INTO tm_producto (prod_nom, fech_crea, fech_modi, fech_elim, est) VALUES
('Gaseosa Coca Cola 2L', NOW(), NULL, NULL, 1),
('Agua en Botella 1L',   NOW(), NULL, NULL, 1),
('Arroz Tipo 1 - 1 kg',  NOW(), NULL, NULL, 1),
('Aceite de Girasol 900 ml', NOW(), NULL, NULL, 1),
('Yerba Mate 1 kg',      NOW(), NULL, NULL, 1),
('Galletas de Agua',     NOW(), NULL, NULL, 1),
('Producto descontinuado A', NOW(), NULL, NOW(), 0),
('Producto descontinuado B', NOW(), NULL, NOW(), 0);
