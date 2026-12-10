<?php

/*
 * Autenticación y manejo de sesiones.
 * Se incluye al inicio de cada vista y de cada controlador.
 */

require_once __DIR__ . '/conexion.php';

// Zona horaria de PHP (para mostrar fecha y hora en el dashboard)
if (defined('APP_TIMEZONE')) {
    date_default_timezone_set(APP_TIMEZONE);
}

// Inicia la sesión (la cookie no es accesible desde JavaScript)
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    session_start();
}

// Escapa texto antes de imprimirlo en HTML (evita XSS)
function e($texto)
{
    return htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8');
}

// Da formato dd/mm/aaaa hh:mm a una fecha de MySQL (o "-" si está vacía)
function formato_fecha($valor)
{
    if (empty($valor)) {
        return '-';
    }

    return date('d/m/Y H:i', strtotime($valor));
}

// Devuelve la ruta base del proyecto (funciona en la raíz del dominio o en una subcarpeta)
function base_url()
{
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);

    foreach (['/view/', '/controller/'] as $carpeta) {
        $pos = strpos($script, $carpeta);
        if ($pos !== false) {
            return substr($script, 0, $pos) . '/';
        }
    }

    return rtrim(str_replace('\\', '/', dirname($script)), '/') . '/';
}

// ¿Hay un usuario con la sesión iniciada?
function usuario_logueado()
{
    return isset($_SESSION['usu_id']);
}

// Guarda en la sesión los datos del usuario que inició sesión
function iniciar_sesion_usuario($usuario)
{
    // Genera un nuevo identificador de sesión (evita la fijación de sesión)
    session_regenerate_id(true);

    $_SESSION['usu_id']     = (int)$usuario['usu_id'];
    $_SESSION['usu_nom']    = $usuario['usu_nom'];
    $_SESSION['usu_sesion'] = $usuario['usu_sesion'];
}

// Cierra la sesión y destruye todos los datos
function cerrar_sesion()
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }

    session_destroy();
}

// Solo cuando la tabla no tiene ningún usuario activo se permite entrar al módulo
// de usuarios sin iniciar sesión, para poder registrar el primer usuario desde el CRUD.
function hay_usuarios_activos()
{
    require_once __DIR__ . '/../model/Usuario.php';
    $usuario = new Usuario();
    return $usuario->contar_activos() > 0;
}

// Protege una VISTA: si no hay sesión, redirige al Login
function requerir_login($permitir_primer_usuario = false)
{
    // Evita que el navegador muestre páginas internas desde la caché después de cerrar sesión
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');

    if (usuario_logueado()) {
        return;
    }

    if ($permitir_primer_usuario && !hay_usuarios_activos()) {
        return;
    }

    header('Location: ' . base_url() . 'view/Login/index.php');
    exit;
}

// Protege un CONTROLADOR (AJAX): si no hay sesión responde 401 en formato JSON
function requerir_login_ajax($permitir_primer_usuario = false)
{
    if (usuario_logueado()) {
        return;
    }

    if ($permitir_primer_usuario && !hay_usuarios_activos()) {
        return;
    }

    http_response_code(401);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'status' => 'error',
        'msg'    => 'La sesión expiró. Vuelve a iniciar sesión.',
        'login'  => base_url() . 'view/Login/index.php',
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// Envía una respuesta JSON estándar {status, msg, ...} y termina
function responder_json($status, $msg, $extra = [])
{
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(array_merge(['status' => $status, 'msg' => $msg], $extra), JSON_UNESCAPED_UNICODE);
    exit;
}

// Mensaje de error para el usuario (con detalle técnico solo en modo debug)
function mensaje_error_servidor($excepcion)
{
    error_log($excepcion->getMessage());

    if (defined('APP_DEBUG') && APP_DEBUG) {
        return 'Error del servidor: ' . $excepcion->getMessage();
    }

    return 'Ocurrió un error en el servidor. Intente nuevamente.';
}

?>
