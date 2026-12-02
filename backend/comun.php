<?php
// Lo que comparten todos los archivos de la API: respuestas en JSON, errores, permisos y validaciones.
ini_set("display_errors", "0");   // un aviso de PHP en la respuesta rompería el JSON
require __DIR__ . "/conn.php";

class ErrorApi extends Exception {}   // errores nuestros: datos mal, sin permiso, sin stock...

$metodo = $_SERVER["REQUEST_METHOD"];                             // GET, POST, PUT, DELETE o PATCH
$datos  = json_decode(file_get_contents("php://input"), true);   // lo que mandó la página, en JSON
if (!is_array($datos)) $datos = [];

// ===== 1) Errores: si algo falla en cualquier archivo, se contesta con un mensaje en JSON =====
set_exception_handler(function ($error) {
    $codigo = $error->getCode();
    if ($error instanceof ErrorApi) responder($codigo, ["mensaje" => $error->getMessage()]);
    error_log($error->getMessage());   // los errores inesperados quedan anotados en el log de PHP
    if ($error instanceof mysqli_sql_exception) {
        if ($codigo == 1062) responder(409, ["mensaje" => "Ya existe una cuenta con ese DNI o ese email."]);
        if ($codigo == 1451) responder(409, ["mensaje" => "No se puede borrar porque tiene compras registradas."]);
        if ($codigo == 1205 || $codigo == 1213) responder(409, ["mensaje" => "Hubo otra compra al mismo tiempo. Probá de nuevo."]);
        responder(500, ["mensaje" => "Hubo un problema con la base de datos."]);
    }
    responder(500, ["mensaje" => "Hubo un error inesperado."]);
});

// ===== 2) Protección CSRF: los pedidos que cambian datos tienen que traer el código secreto de la sesión =====
// La página lo recibe en <body data-csrf> y api.js lo manda. Otra página no lo conoce, así que no puede usar tu sesión.
if ($metodo != "GET" && !hash_equals($_SESSION["csrf"], $_SERVER["HTTP_X_CSRF_TOKEN"] ?? "")) {
    fallar("La página quedó desactualizada. Recargala y probá de nuevo.", 403);
}

// ===== 3) Respuestas =====
function responder($codigo, $datos) {
    http_response_code($codigo);
    header("Content-Type: application/json; charset=utf-8");
    header("Cache-Control: no-store");
    echo json_encode($datos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

function fallar($mensaje, $codigo = 400) {
    throw new ErrorApi($mensaje, $codigo);
}

// ===== 4) Permisos =====
function permitir(...$metodos) {
    global $metodo;
    if (!in_array($metodo, $metodos)) fallar("Ese método no está permitido.", 405);
}

function exigirLogin() {
    $usuario = usuarioActual();
    if (!$usuario) fallar("Tenés que ingresar con tu cuenta.", 401);
    return $usuario;
}

function exigirAdmin() {
    $usuario = exigirLogin();
    if ($usuario["rol"] != "admin") fallar("Solo los administradores pueden hacer esto.", 403);
    return $usuario;
}

function iniciarSesion($id_cliente) {
    session_regenerate_id(true);   // al ingresar se cambia el código de la sesión: nadie puede usar uno viejo
    $_SESSION["id_cliente"] = $id_cliente;
}

// ===== 5) Validaciones: revisan un dato que mandó la página y, si está mal, cortan con un mensaje =====
function etiqueta($campo) {   // cómo se llama el campo en los mensajes
    return ["dni" => "DNI", "direccion" => "dirección", "clave" => "contraseña", "descripcion" => "descripción", "stock_minimo" => "stock mínimo"][$campo] ?? $campo;
}

function texto($campo, $largo, $obligatorio = true) {
    global $datos;
    $valor = is_scalar($datos[$campo] ?? null) ? trim((string) $datos[$campo]) : "";
    if ($obligatorio && $valor == "") fallar("Completá el campo " . etiqueta($campo) . ".");
    if (mb_strlen($valor) > $largo) fallar("El campo " . etiqueta($campo) . " puede tener hasta $largo letras.");
    return $valor;
}

function dni() {
    $valor = str_replace(".", "", texto("dni", 10));   // acepta 40.111.222 o 40111222
    if (!preg_match("/^\d{7,8}$/", $valor)) fallar("El DNI tiene que tener 7 u 8 números.");
    return $valor;
}

function nombre($campo) {   // nombre o apellido de una persona: solo letras
    $valor = texto($campo, 50);
    if (!preg_match("/^[\p{L}' -]+$/u", $valor)) fallar("El campo $campo solo puede tener letras.");
    return $valor;
}

function email() {
    $valor = mb_strtolower(texto("email", 100));
    if (!filter_var($valor, FILTER_VALIDATE_EMAIL)) fallar("Escribí un email válido, con @ y punto. Ejemplo: ana@ejemplo.com");
    return $valor;
}

function claveHasheada() {
    $clave = texto("clave", 72);
    if (strlen($clave) < 8 || !preg_match("/[A-Za-z]/", $clave) || !preg_match("/[0-9]/", $clave)) fallar("La contraseña tiene que tener 8 caracteres o más, con letras y números.");
    return password_hash($clave, PASSWORD_DEFAULT);   // en la base se guarda el hash, nunca la contraseña
}

function entero($campo, $minimo = 0) {
    global $datos;
    $valor = filter_var($datos[$campo] ?? null, FILTER_VALIDATE_INT, ["options" => ["min_range" => $minimo, "max_range" => 999999]]);
    if ($valor === false) fallar("El campo " . etiqueta($campo) . " tiene que ser un número entero de $minimo o más.");
    return $valor;
}

function precio() {
    global $datos;
    $valor = filter_var($datos["precio"] ?? null, FILTER_VALIDATE_FLOAT);
    if ($valor === false || $valor < 0.01 || $valor > 99999999) fallar("El precio tiene que ser un número mayor a 0.");
    return round($valor, 2);
}

function categoria() {
    $valor = texto("categoria", 50);
    if (!consultar("SELECT id_producto FROM PRODUCTO WHERE categoria = ? LIMIT 1", [$valor])) fallar("Esa categoría no existe.");
    return $valor;
}

function imagen() {
    $valor = texto("imagen", 100, false);
    if ($valor == "") return null;
    if (!preg_match("#^img/[^/\\\\]+\.(png|jpg|jpeg|webp)$#iu", $valor) || !is_file(__DIR__ . "/../$valor")) fallar("Esa imagen no está en la carpeta img. Ejemplo: img/Lapiz.png");
    return $valor;
}

function fecha($campo, $siEstaVacia) {
    $valor = is_string($_GET[$campo] ?? null) ? $_GET[$campo] : "";
    if ($valor == "") return $siEstaVacia;
    $fecha = DateTime::createFromFormat("Y-m-d", $valor);
    if (!$fecha || $fecha->format("Y-m-d") != $valor) fallar("La fecha $campo no es válida.");
    return $valor;
}

function existente($tabla, $campoId) {   // revisa que el id que mandó la página exista en la tabla
    $id = entero("id", 1);
    if (!consultar("SELECT 1 FROM $tabla WHERE $campoId = ?", [$id])) fallar("Ese registro no existe.", 404);
    return $id;
}
