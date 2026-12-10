<?php

require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../model/Producto.php';

// Solo usuarios con sesión iniciada
requerir_login_ajax();

$producto = new Producto();

$op = isset($_GET['op']) ? $_GET['op'] : '';

// Las operaciones que reciben datos solo se aceptan por POST
if (in_array($op, ['guardaryeditar', 'mostrar', 'eliminar'], true) && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    responder_json('error', 'Método no permitido.');
}

try {

    switch ($op) {

        // Datos para el DataTable: solo productos activos
        case "listar":
            $datos = $producto->get_producto();

            $data = Array();

            foreach ($datos as $row) {
                $sub_array = array();

                $sub_array[] = (int)$row["prod_id"];
                $sub_array[] = e($row["prod_nom"]);
                $sub_array[] = formato_fecha($row["fech_crea"]);
                $sub_array[] = formato_fecha($row["fech_modi"]);
                $sub_array[] = '<button type="button" onClick="editar(' . (int)$row["prod_id"] . ');" class="btn btn-outline-primary btn-icon mg-r-5" title="Editar"><div class="fa fa-edit"></div></button>'
                             . '<button type="button" onClick="eliminar(' . (int)$row["prod_id"] . ');" class="btn btn-outline-danger btn-icon" title="Eliminar"><div class="fa fa-trash"></div></button>';

                $data[] = $sub_array;
            }

            $results = array(
                "sEcho" => 1,
                "iTotalRecords" => count($data),
                "iTotalDisplayRecords" => count($data),
                "aaData" => $data
            );

            header('Content-Type: application/json; charset=utf-8');
            echo json_encode($results);

        break;

        // Registrar (prod_id vacío) o editar (prod_id con valor)
        case "guardaryeditar":
            $prod_id  = (isset($_POST["prod_id"]) && $_POST["prod_id"] !== '') ? (int)$_POST["prod_id"] : 0;
            $prod_nom = isset($_POST["prod_nom"]) ? trim($_POST["prod_nom"]) : '';

            if ($prod_nom === '') {
                responder_json('error', 'Ingrese el nombre del producto.');
            }

            if (mb_strlen($prod_nom) > 150) {
                responder_json('error', 'El nombre del producto no puede superar los 150 caracteres.');
            }

            if ($prod_id === 0) {
                $producto->insert_producto($prod_nom);
                responder_json('ok', 'Producto registrado correctamente.');
            }

            $datos = $producto->get_producto_x_id($prod_id);
            if (count($datos) === 0 || (int)$datos[0]["est"] !== 1) {
                responder_json('error', 'El producto no existe o ya fue eliminado.');
            }

            $producto->update_producto($prod_id, $prod_nom);
            responder_json('ok', 'Producto actualizado correctamente.');
        break;

        // Carga los datos del producto en el formulario de edición
        case "mostrar":
            $prod_id = isset($_POST["prod_id"]) ? (int)$_POST["prod_id"] : 0;
            $datos   = $producto->get_producto_x_id($prod_id);

            if (count($datos) === 0 || (int)$datos[0]["est"] !== 1) {
                responder_json('error', 'El producto no existe o ya fue eliminado.');
            }

            responder_json('ok', '', [
                'prod_id'  => (int)$datos[0]["prod_id"],
                'prod_nom' => $datos[0]["prod_nom"],
            ]);
        break;

        // Eliminación lógica (est = 0 y fech_elim = fecha actual)
        case "eliminar":
            $prod_id = isset($_POST["prod_id"]) ? (int)$_POST["prod_id"] : 0;
            $datos   = $producto->get_producto_x_id($prod_id);

            if (count($datos) === 0 || (int)$datos[0]["est"] !== 1) {
                responder_json('error', 'El producto no existe o ya fue eliminado.');
            }

            $producto->delete_producto($prod_id);
            responder_json('ok', 'Producto eliminado correctamente.');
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
