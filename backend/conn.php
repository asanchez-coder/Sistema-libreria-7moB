<?php
// Conexión con la base de datos y sesión. Lo incluyen todas las páginas y todos los archivos de la API.

// ===== 1) Base de datos: servidor, usuario, contraseña, nombre de la base y puerto de XAMPP =====
try {
    $conexion = new mysqli("localhost", "root", "", "jugueteria_libreria_v3", 3306);
    $conexion->set_charset("utf8mb4");
} catch (mysqli_sql_exception $error) {
    http_response_code(500);
    exit("No se pudo conectar con la base de datos. Fijate que MySQL esté prendido en XAMPP y que hayas importado los dos archivos de la carpeta db.");
}

// Hace una consulta. Los ? se reemplazan por los valores: así se evita la inyección SQL
function consultar($sql, $valores = []) {
    global $conexion;
    $resultado = $conexion->execute_query($sql, $valores);
    return $resultado === true ? true : $resultado->fetch_all(MYSQLI_ASSOC);
}

// ===== 2) Sesión: recuerda quién ingresó =====
// httponly: JavaScript no puede leer la cookie.  samesite: otras páginas no pueden usarla.
session_name("ALOMERV3");   // nombre propio: no se mezcla con la sesión de la versión anterior
session_set_cookie_params(["httponly" => true, "samesite" => "Strict"]);
session_start();
$_SESSION["csrf"] ??= bin2hex(random_bytes(16));   // código secreto de la sesión (ver comun.php)

// Devuelve la cuenta que ingresó (o null si nadie ingresó).
// Se lee de la base cada vez: si en la base le cambian el rol, vale enseguida.
function usuarioActual() {
    if (empty($_SESSION["id_cliente"])) return null;
    return consultar("SELECT id_cliente, dni, nombre, apellido, email, direccion, rol FROM CLIENTE WHERE id_cliente = ?", [$_SESSION["id_cliente"]])[0] ?? null;
}
