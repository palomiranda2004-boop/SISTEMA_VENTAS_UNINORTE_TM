<?php

// La clase Usuario hereda las funciones de la clase Conectar
class Usuario extends Conectar
{
    // Obtiene todos los usuarios activos (est = 1). Nunca devuelve la contraseña
    public function get_usuario()
    {
        $conectar = parent::conexion();
        parent::set_names();

        $sql = "SELECT usu_id, usu_nom, usu_sesion, fech_crea, fech_modi
                FROM tm_usuario
                WHERE est = 1
                ORDER BY usu_id ASC";

        $sql = $conectar->prepare($sql);
        $sql->execute();

        return $sql->fetchAll();
    }

    // Obtiene un usuario activo mediante su ID
    public function get_usuario_x_id($usu_id)
    {
        $conectar = parent::conexion();
        parent::set_names();

        $sql = "SELECT usu_id, usu_nom, usu_sesion
                FROM tm_usuario
                WHERE usu_id = ? AND est = 1";

        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $usu_id);
        $sql->execute();

        return $sql->fetchAll();
    }

    // Busca un usuario activo por su nombre de sesión (para evitar duplicados).
    // $excluir_id permite ignorar al propio usuario cuando se está editando
    public function get_usuario_x_sesion($usu_sesion, $excluir_id = 0)
    {
        $conectar = parent::conexion();
        parent::set_names();

        $sql = "SELECT usu_id
                FROM tm_usuario
                WHERE usu_sesion = ? AND est = 1 AND usu_id <> ?";

        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $usu_sesion);
        $sql->bindValue(2, $excluir_id);
        $sql->execute();

        return $sql->fetchAll();
    }

    // Registra un usuario nuevo. La contraseña se guarda con password_hash()
    public function insert_usuario($usu_nom, $usu_sesion, $usu_clave)
    {
        $conectar = parent::conexion();
        parent::set_names();

        $sql = "INSERT INTO tm_usuario
                (usu_id, usu_nom, usu_sesion, usu_clave, fech_crea, fech_modi, fech_elim, est)
                VALUES (NULL, ?, ?, ?, now(), NULL, NULL, 1)";

        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $usu_nom);
        $sql->bindValue(2, $usu_sesion);
        $sql->bindValue(3, password_hash($usu_clave, PASSWORD_DEFAULT));
        $sql->execute();

        return $sql->rowCount();
    }

    // Actualiza nombre y sesión. La contraseña solo se cambia si se envía una nueva
    public function update_usuario($usu_id, $usu_nom, $usu_sesion, $usu_clave = '')
    {
        $conectar = parent::conexion();
        parent::set_names();

        if ($usu_clave !== '') {
            $sql = "UPDATE tm_usuario
                    SET usu_nom = ?, usu_sesion = ?, usu_clave = ?, fech_modi = now()
                    WHERE usu_id = ? AND est = 1";

            $sql = $conectar->prepare($sql);
            $sql->bindValue(1, $usu_nom);
            $sql->bindValue(2, $usu_sesion);
            $sql->bindValue(3, password_hash($usu_clave, PASSWORD_DEFAULT));
            $sql->bindValue(4, $usu_id);
        } else {
            $sql = "UPDATE tm_usuario
                    SET usu_nom = ?, usu_sesion = ?, fech_modi = now()
                    WHERE usu_id = ? AND est = 1";

            $sql = $conectar->prepare($sql);
            $sql->bindValue(1, $usu_nom);
            $sql->bindValue(2, $usu_sesion);
            $sql->bindValue(3, $usu_id);
        }

        $sql->execute();

        return $sql->rowCount();
    }

    // Eliminación LÓGICA: est = 0 y se registra la fecha. No se borra el registro
    public function delete_usuario($usu_id)
    {
        $conectar = parent::conexion();
        parent::set_names();

        $sql = "UPDATE tm_usuario
                SET est = 0, fech_elim = now()
                WHERE usu_id = ? AND est = 1";

        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $usu_id);
        $sql->execute();

        return $sql->rowCount();
    }

    // Valida las credenciales del Login. Solo pueden entrar usuarios activos (est = 1)
    // Devuelve los datos del usuario (sin la clave) o false si son incorrectas
    public function login($usu_sesion, $usu_clave)
    {
        $conectar = parent::conexion();
        parent::set_names();

        $sql = "SELECT usu_id, usu_nom, usu_sesion, usu_clave
                FROM tm_usuario
                WHERE usu_sesion = ? AND est = 1
                LIMIT 1";

        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $usu_sesion);
        $sql->execute();

        $fila = $sql->fetch();

        // password_verify compara la clave escrita contra el hash guardado
        if ($fila && password_verify($usu_clave, $fila['usu_clave'])) {
            unset($fila['usu_clave']);
            return $fila;
        }

        return false;
    }

    // Cantidad de usuarios activos
    public function contar_activos()
    {
        $conectar = parent::conexion();
        parent::set_names();

        $sql = "SELECT COUNT(*) FROM tm_usuario WHERE est = 1";

        $sql = $conectar->prepare($sql);
        $sql->execute();

        return (int)$sql->fetchColumn();
    }
}

?>
