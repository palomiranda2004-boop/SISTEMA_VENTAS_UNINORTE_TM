-- =====================================================================
--  SISTEMA DE VENTAS UNINORTE - Estructura de la base de datos
--  Se puede ejecutar varias veces sin problema (CREATE TABLE IF NOT EXISTS).
--
--  En el hosting NO se crea la base de datos con este script: primero se
--  crea desde el panel del hosting, se la selecciona en phpMyAdmin y
--  recién entonces se importa este archivo.
-- =====================================================================

SET NAMES utf8mb4;

-- ---------------------------------------------------------------------
--  Tabla de productos (est: 1 = activo, 0 = eliminado lógicamente)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS tm_producto (
    prod_id    INT(11)      NOT NULL AUTO_INCREMENT,
    prod_nom   VARCHAR(150) NOT NULL,
    fech_crea  DATETIME     DEFAULT NULL,
    fech_modi  DATETIME     DEFAULT NULL,
    fech_elim  DATETIME     DEFAULT NULL,
    est        INT(1)       NOT NULL DEFAULT 1,
    PRIMARY KEY (prod_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
--  Tabla de usuarios (est: 1 = activo, 0 = eliminado lógicamente)
--  usu_clave guarda el hash generado por password_hash() (nunca la clave)
--  No se inserta ningún usuario aquí: el primero se registra desde el
--  módulo de usuarios del sistema.
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS tm_usuario (
    usu_id      INT(11)      NOT NULL AUTO_INCREMENT,
    usu_nom     VARCHAR(150) NOT NULL,
    usu_sesion  VARCHAR(150) NOT NULL,
    usu_clave   VARCHAR(255) NOT NULL,
    fech_crea   DATETIME     DEFAULT NULL,
    fech_modi   DATETIME     DEFAULT NULL,
    fech_elim   DATETIME     DEFAULT NULL,
    est         INT(1)       NOT NULL DEFAULT 1,
    PRIMARY KEY (usu_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
