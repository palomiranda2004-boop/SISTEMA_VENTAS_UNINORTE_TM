<?php
/*
 * PLANTILLA de configuración.
 *
 * 1) Copia este archivo con el nombre  config/config.php
 * 2) Completa los datos de tu base de datos (local o del hosting).
 *
 * config/config.php está en el .gitignore: NUNCA se sube al repositorio,
 * así no se publican las credenciales de la base de datos.
 */

define('DB_HOST', 'localhost');   // En el hosting: el host MySQL que indica el panel (ej. sql123.infinityfree.com)
define('DB_NAME', 'ventas');      // En el hosting: el nombre completo de la BD (con prefijo)
define('DB_USER', 'root');        // En el hosting: el usuario MySQL del panel
define('DB_PASS', '');            // En el hosting: la contraseña MySQL del panel

define('APP_TIMEZONE', 'America/Asuncion'); // Zona horaria de PHP (fechas del dashboard)
define('DB_TIMEZONE', '-03:00');            // Zona horaria de MySQL (fech_crea, fech_modi, fech_elim)

// true  = muestra el detalle de los errores (útil mientras desarrollas)
// false = muestra un mensaje genérico (recomendado en el hosting)
define('APP_DEBUG', true);
