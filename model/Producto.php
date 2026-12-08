
<?php

class Producto extends Conectar
{
    // Listar solamente los productos activos
    public function get_producto()
    {
        $conectar = parent::conexion();
        parent::set_names();

        $sql = "SELECT prod_id, prod_nom
                FROM tm_producto
                WHERE est = 1
                ORDER BY prod_id DESC";

        $consulta = $conectar->prepare($sql);
        $consulta->execute();

        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    // Buscar un producto por su ID
    public function get_producto_x_id($prod_id)
    {
        $conectar = parent::conexion();
        parent::set_names();

        $sql = "SELECT prod_id, prod_nom
                FROM tm_producto
                WHERE prod_id = ? AND est = 1";

        $consulta = $conectar->prepare($sql);
        $consulta->execute([$prod_id]);

        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    // Registrar un producto
    public function insert_producto($prod_nom)
    {
        $conectar = parent::conexion();
        parent::set_names();

        $sql = "INSERT INTO tm_producto
                (prod_nom, fech_crea, fech_modi, fech_elim, est)
                VALUES (?, NOW(), NULL, NULL, 1)";

        $consulta = $conectar->prepare($sql);
        return $consulta->execute([$prod_nom]);
    }

    // Actualizar un producto
    public function update_producto($prod_id, $prod_nom)
    {
        $conectar = parent::conexion();
        parent::set_names();

        $sql = "UPDATE tm_producto
                SET prod_nom = ?, fech_modi = NOW()
                WHERE prod_id = ? AND est = 1";

        $consulta = $conectar->prepare($sql);
        return $consulta->execute([$prod_nom, $prod_id]);
    }

    // Eliminar lógicamente un producto
    public function delete_producto($prod_id)
    {
        $conectar = parent::conexion();
        parent::set_names();

        $sql = "UPDATE tm_producto
                SET est = 0, fech_elim = NOW()
                WHERE prod_id = ? AND est = 1";

        $consulta = $conectar->prepare($sql);
        return $consulta->execute([$prod_id]);
    }
}
?>
