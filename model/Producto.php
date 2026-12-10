<?php

// La clase Producto hereda las funciones de la clase Conectar
class Producto extends Conectar
{
    // Obtiene todos los productos activos de la base de datos
    public function get_producto()
    {
        // Establece la conexión con la base de datos
        $conectar = parent::conexion();

        // Configura la codificación de caracteres
        parent::set_names();

        // Consulta SQL para obtener los productos activos
        $sql = "SELECT * FROM tm_producto WHERE est = 1 ORDER BY prod_id ASC";

        // Prepara y ejecuta la consulta
        $sql = $conectar->prepare($sql);
        $sql->execute();

        // Obtiene y retorna todos los registros encontrados
        return $sql->fetchAll();
    }

    // Obtiene un producto específico mediante su ID
    public function get_producto_x_id($prod_id)
    {
        $conectar = parent::conexion();
        parent::set_names();

        // Consulta SQL utilizando un parámetro
        $sql = "SELECT * FROM tm_producto WHERE prod_id = ?";

        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $prod_id);
        $sql->execute();

        return $sql->fetchAll();
    }

    // Elimina un producto según su ID (eliminación lógica)
    public function delete_producto($prod_id)
    {
        $conectar = parent::conexion();
        parent::set_names();

        $sql = "UPDATE tm_producto
                SET
                    est = 0,
                    fech_elim = now()
                WHERE
                    prod_id = ?";

        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $prod_id);
        $sql->execute();

        return $sql->rowCount();
    }

    // Inserta un nuevo producto
    public function insert_producto($prod_nom)
    {
        $conectar = parent::conexion();
        parent::set_names();

        $sql = "INSERT INTO tm_producto
                (prod_id, prod_nom, fech_crea, fech_modi, fech_elim, est)
                VALUES (NULL, ?, now(), NULL, NULL, 1)";

        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $prod_nom);
        $sql->execute();

        return $sql->rowCount();
    }

    // Actualiza el nombre de un producto y su fecha de modificación
    public function update_producto($prod_id, $prod_nom)
    {
        $conectar = parent::conexion();
        parent::set_names();

        $sql = "UPDATE tm_producto
                SET
                    prod_nom = ?,
                    fech_modi = now()
                WHERE
                    prod_id = ?";

        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $prod_nom);
        $sql->bindValue(2, $prod_id);
        $sql->execute();

        return $sql->rowCount();
    }

    // Cantidades para las tarjetas del Dashboard: activos, inactivos y total registrados
    public function get_resumen()
    {
        $conectar = parent::conexion();
        parent::set_names();

        $sql = "SELECT
                    COALESCE(SUM(CASE WHEN est = 1 THEN 1 ELSE 0 END), 0) AS activos,
                    COALESCE(SUM(CASE WHEN est = 0 THEN 1 ELSE 0 END), 0) AS inactivos,
                    COUNT(*) AS total
                FROM tm_producto";

        $sql = $conectar->prepare($sql);
        $sql->execute();

        $fila = $sql->fetch();

        return [
            'activos'   => (int)$fila['activos'],
            'inactivos' => (int)$fila['inactivos'],
            'total'     => (int)$fila['total'],
        ];
    }
}

?>
