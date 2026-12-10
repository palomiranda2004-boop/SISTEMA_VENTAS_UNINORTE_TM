<?php

require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../model/Usuario.php';

// Solo con sesión iniciada. Excepción: si todavía no existe ningún usuario activo,
// se permite registrar el primero desde este mismo CRUD (ver config/auth.php)
requerir_login_ajax(true);

// Largo mínimo de la contraseña
define('CLAVE_MINIMA', 6);

$usuario = new Usuario();

$op = isset($_GET['op']) ? $_GET['op'] : '';

// Las operaciones que modifican datos solo se aceptan por POST
if (in_array($op, ['guardaryeditar', 'mostrar', 'eliminar'], true) && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    responder_json('error', 'Método no permitido.');
}

try {

    switch ($op) {

        // Datos para el DataTable: solo usuarios activos
        case 'listar':
            $datos = $usuario->get_usuario();

            $data = array();

            foreach ($datos as $row) {
                $sub_array = array();

                $sub_array[] = (int)$row['usu_id'];
                $sub_array[] = e($row['usu_nom']);
                $sub_array[] = e($row['usu_sesion']);
                $sub_array[] = formato_fecha($row['fech_crea']);
                $sub_array[] = formato_fecha($row['fech_modi']);
                $sub_array[] = '<span class="badge badge-success">Activo</span>';
                $sub_array[] = '<button type="button" onClick="editar(' . (int)$row['usu_id'] . ');" class="btn btn-outline-primary btn-icon mg-r-5" title="Editar"><div class="fa fa-edit"></div></button>'
                             . '<button type="button" onClick="eliminar(' . (int)$row['usu_id'] . ');" class="btn btn-outline-danger btn-icon" title="Eliminar"><div class="fa fa-trash"></div></button>';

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

        // Registrar (usu_id vacío) o editar (usu_id con valor)
        case 'guardaryeditar':
            $usu_id     = (isset($_POST['usu_id']) && $_POST['usu_id'] !== '') ? (int)$_POST['usu_id'] : 0;
            $usu_nom    = isset($_POST['usu_nom']) ? trim($_POST['usu_nom']) : '';
            $usu_sesion = isset($_POST['usu_sesion']) ? trim($_POST['usu_sesion']) : '';
            $usu_clave  = isset($_POST['usu_clave']) ? (string)$_POST['usu_clave'] : '';

            // Campos obligatorios
            if ($usu_nom === '' || $usu_sesion === '') {
                responder_json('error', 'Complete los campos obligatorios: nombre y usuario (sesión).');
            }

            if (mb_strlen($usu_nom) > 150 || mb_strlen($usu_sesion) > 150) {
                responder_json('error', 'El nombre y el usuario no pueden superar los 150 caracteres.');
            }

            if (!preg_match('/^[A-Za-z0-9._@-]+$/', $usu_sesion)) {
                responder_json('error', 'El usuario (sesión) solo admite letras, números y los símbolos . _ - @ (sin espacios).');
            }

            // El nombre de sesión no debe estar registrado previamente (entre usuarios activos)
            $repetido = $usuario->get_usuario_x_sesion($usu_sesion, $usu_id);
            if (count($repetido) > 0) {
                responder_json('error', 'El nombre de sesión "' . $usu_sesion . '" ya está registrado. Elija otro.');
            }

            if ($usu_id === 0) {
                // ---- Registro nuevo ----
                if ($usu_clave === '') {
                    responder_json('error', 'La contraseña es obligatoria.');
                }
                if (strlen($usu_clave) < CLAVE_MINIMA) {
                    responder_json('error', 'La contraseña debe tener al menos ' . CLAVE_MINIMA . ' caracteres.');
                }

                $usuario->insert_usuario($usu_nom, $usu_sesion, $usu_clave);
                responder_json('ok', 'Usuario registrado correctamente.');
            }

            // ---- Edición ----
            if (count($usuario->get_usuario_x_id($usu_id)) === 0) {
                responder_json('error', 'El usuario no existe o ya fue eliminado.');
            }

            // La contraseña es opcional al editar: vacía = se mantiene la actual
            if ($usu_clave !== '' && strlen($usu_clave) < CLAVE_MINIMA) {
                responder_json('error', 'La nueva contraseña debe tener al menos ' . CLAVE_MINIMA . ' caracteres.');
            }

            $usuario->update_usuario($usu_id, $usu_nom, $usu_sesion, $usu_clave);

            // Si editó su propio usuario, se actualiza el nombre que muestra el menú
            if (isset($_SESSION['usu_id']) && $_SESSION['usu_id'] === $usu_id) {
                $_SESSION['usu_nom']    = $usu_nom;
                $_SESSION['usu_sesion'] = $usu_sesion;
            }

            responder_json('ok', 'Usuario actualizado correctamente.');
            break;

        // Carga los datos del usuario en el formulario de edición (nunca envía la contraseña)
        case 'mostrar':
            $usu_id = isset($_POST['usu_id']) ? (int)$_POST['usu_id'] : 0;
            $datos  = $usuario->get_usuario_x_id($usu_id);

            if (count($datos) === 0) {
                responder_json('error', 'El usuario no existe o ya fue eliminado.');
            }

            responder_json('ok', '', [
                'usu_id'     => (int)$datos[0]['usu_id'],
                'usu_nom'    => $datos[0]['usu_nom'],
                'usu_sesion' => $datos[0]['usu_sesion'],
            ]);
            break;

        // Eliminación lógica (est = 0 y fech_elim = fecha actual)
        case 'eliminar':
            $usu_id = isset($_POST['usu_id']) ? (int)$_POST['usu_id'] : 0;

            if ($usu_id <= 0 || count($usuario->get_usuario_x_id($usu_id)) === 0) {
                responder_json('error', 'El usuario no existe o ya fue eliminado.');
            }

            // Evita que el usuario elimine la cuenta con la que está trabajando
            if (isset($_SESSION['usu_id']) && $_SESSION['usu_id'] === $usu_id) {
                responder_json('error', 'No puede eliminar el usuario con el que inició sesión.');
            }

            $usuario->delete_usuario($usu_id);
            responder_json('ok', 'Usuario eliminado correctamente.');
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
