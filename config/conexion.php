<?php

// Carga los datos de conexión (host, base de datos, usuario y contraseña)
$archivo_config = __DIR__ . '/config.php';

if (!file_exists($archivo_config)) {
    http_response_code(500);
    die('Falta el archivo config/config.php. Copia config/config.example.php como config/config.php y completa tus datos.');
}

require_once $archivo_config;

// Clase encargada de realizar la conexión con la base de datos
class Conectar
{
    // Variable que almacenará la conexión PDO
    protected $dbh;

    // Método para establecer la conexión
    protected function Conexion()
    {
        try {
            // Crea una nueva conexión con MySQL mediante PDO
            $this->dbh = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
                DB_USER,
                DB_PASS,
                [
                    // Lanza excepciones cuando una consulta falla
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    // Los resultados se devuelven como arreglos asociativos
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );

            // Retorna la conexión establecida
            return $this->dbh;

        } catch (Exception $e) {

            error_log("Error BD: " . $e->getMessage());
            http_response_code(500);

            // En modo debug muestra el detalle; en producción solo un mensaje genérico
            if (defined('APP_DEBUG') && APP_DEBUG) {
                print "Error BD: " . $e->getMessage() . "<br/>";
            } else {
                print "No se pudo conectar con la base de datos.";
            }

            // Detiene la ejecución del programa
            die();
        }
    }

    // Método para configurar la codificación de caracteres y la zona horaria
    public function set_names()
    {
        // Establece la codificación UTF-8 para la conexión
        $this->dbh->exec("SET NAMES 'utf8mb4'");

        // Las fechas now() se guardan con la hora local configurada
        if (defined('DB_TIMEZONE') && DB_TIMEZONE !== '') {
            try {
                $this->dbh->exec("SET time_zone = '" . DB_TIMEZONE . "'");
            } catch (Exception $e) {
                // Si el hosting no lo permite, se usa la zona horaria del servidor
            }
        }
    }
}

?>
