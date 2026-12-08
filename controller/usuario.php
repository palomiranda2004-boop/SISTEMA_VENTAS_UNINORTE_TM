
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

require_once __DIR__ . "/../config/conexion.php";
require_once __DIR__ . "/../model/Usuario.php";

header("Content-Type: application/json; charset=utf-8");

$usuario = new Usuario();

try {

    $op = $_GET["op"] ?? "";

    switch ($op) {

        // LISTAR USUARIOS ACTIVOS
        case "listar":

            $datos = $usuario->get_usuario();
            $data = [];

            foreach ($datos as $row) {

                $id = (int)$row["usu_id"];

                $nombre = htmlspecialchars(
                    $row["usu_nom"],
                    ENT_QUOTES,
                    "UTF-8"
                );

                $sesion = htmlspecialchars(
                    $row["usu_sesion"],
                    ENT_QUOTES,
                    "UTF-8"
                );

                $fechaCreacion = $row["fech_crea"]
                    ? htmlspecialchars($row["fech_crea"], ENT_QUOTES, "UTF-8")
                    : "No disponible";

                $fechaModificacion = $row["fech_modi"]
                    ? htmlspecialchars($row["fech_modi"], ENT_QUOTES, "UTF-8")
                    : "Sin modificaciones";

                $estado = ((int)$row["est"] === 1)
                    ? '<span class="badge badge-success">Activo</span>'
                    : '<span class="badge badge-secondary">Inactivo</span>';

                $acciones = '
                    <button type="button"
                        class="btn btn-outline-primary btn-sm"
                        onclick="editar('.$id.')"
                        title="Editar usuario">
                        <i class="fa fa-pencil"></i> Editar
                    </button>

                    <button type="button"
                        class="btn btn-outline-danger btn-sm"
                        onclick="eliminar('.$id.')"
                        title="Eliminar usuario">
                        <i class="fa fa-trash"></i> Eliminar
                    </button>
                ';

                $data[] = [
                    $nombre,
                    $sesion,
                    $fechaCreacion,
                    $fechaModificacion,
                    $estado,
                    $acciones
                ];
            }

            echo json_encode([
                "sEcho" => 1,
                "iTotalRecords" => count($data),
                "iTotalDisplayRecords" => count($data),
                "aaData" => $data
            ]);

            break;


        // REGISTRAR O EDITAR USUARIO
        case "guardaryeditar":

            $id = (int)($_POST["usu_id"] ?? 0);
            $nombre = trim($_POST["usu_nom"] ?? "");
            $sesion = trim($_POST["usu_sesion"] ?? "");
            $clave = $_POST["usu_clave"] ?? "";

            if ($nombre === "" || $sesion === "") {
                echo json_encode([
                    "success" => false,
                    "message" => "Completá el nombre y el usuario."
                ]);
                break;
            }

            if (mb_strlen($nombre) > 150 || mb_strlen($sesion) > 150) {
                echo json_encode([
                    "success" => false,
                    "message" => "El nombre y el usuario admiten hasta 150 caracteres."
                ]);
                break;
            }

            if ($id === 0 && $clave === "") {
                echo json_encode([
                    "success" => false,
                    "message" => "La contraseña es obligatoria."
                ]);
                break;
            }

            if ($clave !== "" && strlen($clave) < 6) {
                echo json_encode([
                    "success" => false,
                    "message" => "La contraseña debe tener al menos 6 caracteres."
                ]);
                break;
            }

            if ($usuario->existe_sesion($sesion, $id)) {
                echo json_encode([
                    "success" => false,
                    "message" => "Ese nombre de usuario ya está registrado."
                ]);
                break;
            }

            if ($id === 0) {

                $ok = $usuario->insert_usuario(
                    $nombre,
                    $sesion,
                    $clave
                );

                $mensaje = "Usuario registrado correctamente.";

            } else {

                $ok = $usuario->update_usuario(
                    $id,
                    $nombre,
                    $sesion,
                    $clave
                );

                $mensaje = "Usuario actualizado correctamente.";
            }

            echo json_encode([
                "success" => (bool)$ok,
                "message" => $ok
                    ? $mensaje
                    : "No se pudo guardar el usuario."
            ]);

            break;


        // OBTENER UN USUARIO PARA EDITAR
        case "mostrar":

            $id = (int)($_POST["usu_id"] ?? 0);

            $datos = $usuario->get_usuario_x_id($id);

            echo json_encode($datos ?: []);

            break;


        // ELIMINACIÓN LÓGICA
        case "eliminar":

            $id = (int)($_POST["usu_id"] ?? 0);

            $ok = $usuario->delete_usuario($id);

            echo json_encode([
                "success" => (bool)$ok,
                "message" => $ok
                    ? "Usuario eliminado correctamente."
                    : "No se pudo eliminar el usuario."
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
        "message" => "Error al procesar la solicitud."
    ]);
}

?>
