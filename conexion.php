<?php
// Conecta con la base de datos. Lo usan api.php, los ABM y los reportes.
$servidor = "localhost";
$usuario  = "root";
$clave    = "";
$base     = "jugueteria_libreria";
$puerto   = 3306;

try {
    $conexion = new mysqli($servidor, $usuario, $clave, $base, $puerto);
    $conexion->set_charset("utf8mb4");
} catch (mysqli_sql_exception $error) {
    http_response_code(500);
    exit("No se pudo conectar con la base de datos. Fijate que MySQL esté prendido en XAMPP.");
}
