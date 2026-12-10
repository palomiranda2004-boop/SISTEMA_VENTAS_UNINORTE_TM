<?php

require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../model/Usuario.php';

$op = isset($_GET['op']) ? $_GET['op'] : '';

switch ($op) {

    // Inicio de sesión (se llama por AJAX desde view/Login)
    case 'login':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            responder_json('error', 'Método no permitido.');
        }

        $usu_sesion = isset($_POST['usu_sesion']) ? trim($_POST['usu_sesion']) : '';
        $usu_clave  = isset($_POST['usu_clave']) ? (string)$_POST['usu_clave'] : '';

        if ($usu_sesion === '' || $usu_clave === '') {
            responder_json('error', 'Ingrese su usuario y su contraseña.');
        }

        try {
            $usuario = new Usuario();
            $datos = $usuario->login($usu_sesion, $usu_clave);

            if ($datos === false) {
                // Mensaje genérico: no revela si el usuario existe, está eliminado o la clave es incorrecta
                responder_json('error', 'Usuario o contraseña incorrectos.');
            }

            iniciar_sesion_usuario($datos);

            responder_json('ok', 'Bienvenido, ' . $datos['usu_nom'], [
                'redirect' => base_url() . 'view/HOME/index.php',
            ]);
        } catch (Exception $ex) {
            responder_json('error', mensaje_error_servidor($ex));
        }
        break;

    // Cierre de sesión (enlace del menú)
    case 'logout':
        cerrar_sesion();
        header('Location: ' . base_url() . 'view/Login/index.php');
        exit;

    default:
        http_response_code(400);
        responder_json('error', 'Operación no válida.');
}

?>
