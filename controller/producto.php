
<?php

session_start();

if (!isset($_SESSION["usu_id"])) {
    http_response_code(401);
    header("Content-Type: application/json; charset=utf-8");
    echo json_encode([
        "success" => false,
        "message" => "Debés iniciar sesión."
    ]);
    exit;
}

require_once("../config/conexion.php");
require_once("../model/Producto.php");

header("Content-Type: application/json; charset=utf-8");

$producto = new Producto();

try {

    $op = $_GET["op"] ?? "";

    switch ($op) {

        // LISTAR PRODUCTOS
        case "listar":

            $datos = $producto->get_producto();
            $data = [];

            foreach ($datos as $row) {

                $id = (int) $row["prod_id"];

                $sub_array = [];

                $sub_array[] = htmlspecialchars(
                    $row["prod_nom"],
                    ENT_QUOTES,
                    "UTF-8"
                );

                $sub_array[] = '
                    <button type="button"
                        onclick="editar('.$id.')"
                        class="btn btn-outline-primary btn-icon">
                        <i class="fa fa-edit"></i>
                    </button>';

                $sub_array[] = '
                    <button type="button"
                        onclick="eliminar('.$id.')"
                        class="btn btn-outline-danger btn-icon">
                        <i class="fa fa-trash"></i>
                    </button>';

                $data[] = $sub_array;
            }

            echo json_encode([
                "sEcho" => 1,
                "iTotalRecords" => count($data),
                "iTotalDisplayRecords" => count($data),
                "aaData" => $data
            ]);

            break;


        // REGISTRAR O ACTUALIZAR
        case "guardaryeditar":

            $prod_nom = trim($_POST["prod_nom"] ?? "");
            $prod_id = $_POST["prod_id"] ?? "";

            if ($prod_nom === "") {
                echo json_encode([
                    "success" => false,
                    "message" => "El nombre del producto es obligatorio."
                ]);
                break;
            }

            if (mb_strlen($prod_nom) > 150) {
                echo json_encode([
                    "success" => false,
                    "message" => "El nombre no puede superar los 150 caracteres."
                ]);
                break;
            }

            if ($prod_id === "") {

                $resultado = $producto->insert_producto($prod_nom);

                $mensaje = "Producto registrado correctamente.";

            } else {

                $resultado = $producto->update_producto(
                    (int) $prod_id,
                    $prod_nom
                );

                $mensaje = "Producto actualizado correctamente.";
            }

            echo json_encode([
                "success" => (bool) $resultado,
                "message" => $resultado
                    ? $mensaje
                    : "No se pudo guardar el producto."
            ]);

            break;


        // MOSTRAR UN PRODUCTO
        case "mostrar":

            $prod_id = (int) ($_POST["prod_id"] ?? 0);

            $datos = $producto->get_producto_x_id($prod_id);

            echo json_encode($datos ?: []);

            break;


        // ELIMINAR PRODUCTO
        case "eliminar":

            $prod_id = (int) ($_POST["prod_id"] ?? 0);

            $resultado = $producto->delete_producto($prod_id);

            echo json_encode([
                "success" => (bool) $resultado,
                "message" => $resultado
                    ? "Producto eliminado correctamente."
                    : "No se pudo eliminar el producto."
            ]);

            break;


        default:

            http_response_code(400);

            echo json_encode([
                "success" => false,
                "message" => "Operación no válida."
            ]);

            break;
    }

} catch (Throwable $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Ocurrió un error al procesar la operación."
    ]);
}
?>
