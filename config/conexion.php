
<?php

class Conectar
{
    protected $dbh;

    public function conexion()
    {
        try {
            $host = "localhost";
            $dbname = "ventas";
            $user = "root";
            $password = "";

            $this->dbh = new PDO(
                "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
                $user,
                $password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );

            return $this->dbh;

        } catch (PDOException $e) {
            die("Error de conexión a la base de datos: " . $e->getMessage());
        }
    }

    public function set_names()
    {
        return $this->dbh->exec("SET NAMES utf8mb4");
    }
}
?>
