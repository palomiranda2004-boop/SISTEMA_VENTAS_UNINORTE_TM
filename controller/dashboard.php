<?php

require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../model/Producto.php';

// Solo usuarios con sesión iniciada
requerir_login_ajax();

$op = isset($_GET['op']) ? $_GET['op'] : '';

try {

    switch ($op) {

        // Cantidades de productos obtenidas con consultas SQL (no son datos fijos)
        case 'resumen':
            $producto = new Producto();
            responder_json('ok', '', $producto->get_resumen());
            break;

        default:
            http_response_code(400);
            responder_json('error', 'Operación no válida.');
    }

} catch (Exception $ex) {
    http_response_code(500);
    responder_json('error', mensaje_error_servidor($ex));
}

?>
