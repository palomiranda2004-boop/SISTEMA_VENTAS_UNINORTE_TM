
<?php

require_once("config/conexion.php");

$conexion = new Conectar();
$pdo = $conexion->conexion();

if ($pdo) {
    echo "<h2>¡Conexión exitosa!</h2>";
    echo "<p>PHP se conectó correctamente a MySQL.</p>";

    $consulta = $pdo->query("SELECT DATABASE()");
    $base = $consulta->fetchColumn();

    echo "<p>Base de datos: " . htmlspecialchars($base) . "</p>";
}
?>
