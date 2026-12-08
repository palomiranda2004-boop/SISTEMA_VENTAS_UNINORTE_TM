
<?php
class Usuario extends Conectar
{
    public function get_usuario()
    {
        $db = parent::conexion();

        $sql = "SELECT
                    usu_id,
                    usu_nom,
                    usu_sesion,
                    fech_crea,
                    fech_modi,
                    est
                FROM tm_usuario
                WHERE est = 1
                ORDER BY usu_id DESC";

        $stmt = $db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function get_usuario_x_id($id)
    {
        $db = parent::conexion();

        $sql = "SELECT usu_id, usu_nom, usu_sesion
                FROM tm_usuario
                WHERE usu_id = ? AND est = 1";

        $stmt = $db->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function existe_sesion($sesion, $id = 0)
    {
        $db = parent::conexion();

        $sql = "SELECT COUNT(*) FROM tm_usuario
                WHERE usu_sesion = ? AND est = 1 AND usu_id != ?";

        $stmt = $db->prepare($sql);
        $stmt->execute([$sesion, $id]);

        return (int)$stmt->fetchColumn() > 0;
    }

    public function insert_usuario($nombre, $sesion, $clave)
    {
        $db = parent::conexion();

        $sql = "INSERT INTO tm_usuario
                (usu_nom, usu_sesion, usu_clave, fech_crea, est)
                VALUES (?, ?, ?, NOW(), 1)";

        $stmt = $db->prepare($sql);

        return $stmt->execute([
            $nombre,
            $sesion,
            password_hash($clave, PASSWORD_DEFAULT)
        ]);
    }

    public function update_usuario($id, $nombre, $sesion, $clave = "")
    {
        $db = parent::conexion();

        if ($clave !== "") {
            $sql = "UPDATE tm_usuario
                    SET usu_nom = ?, usu_sesion = ?,
                        usu_clave = ?, fech_modi = NOW()
                    WHERE usu_id = ? AND est = 1";

            $stmt = $db->prepare($sql);

            return $stmt->execute([
                $nombre,
                $sesion,
                password_hash($clave, PASSWORD_DEFAULT),
                $id
            ]);
        }

        $sql = "UPDATE tm_usuario
                SET usu_nom = ?, usu_sesion = ?, fech_modi = NOW()
                WHERE usu_id = ? AND est = 1";

        $stmt = $db->prepare($sql);

        return $stmt->execute([$nombre, $sesion, $id]);
    }

    public function delete_usuario($id)
    {
        $db = parent::conexion();

        $sql = "UPDATE tm_usuario
                SET est = 0, fech_elim = NOW()
                WHERE usu_id = ? AND est = 1";

        $stmt = $db->prepare($sql);

        return $stmt->execute([$id]);
    }
}
?>
