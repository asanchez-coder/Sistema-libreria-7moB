<?php
// ABM de productos (solo administradores):
//   GET = leer    POST = agregar    PUT = modificar    DELETE = dar de baja    PATCH = volver a dar de alta
require __DIR__ . "/comun.php";
permitir("GET", "POST", "PUT", "DELETE", "PATCH");
exigirAdmin();

if ($metodo == "GET") {
    responder(200, consultar("SELECT id_producto AS id, nombre, descripcion, precio, categoria, stock, stock_minimo, imagen, activo FROM PRODUCTO ORDER BY activo DESC, categoria, nombre"));
}
if ($metodo == "DELETE" || $metodo == "PATCH") {   // baja lógica: no se borra, deja de verse en la tienda
    consultar("UPDATE PRODUCTO SET activo = ? WHERE id_producto = ?", [$metodo == "PATCH" ? 1 : 0, existente("PRODUCTO", "id_producto")]);
    responder(200, ["mensaje" => $metodo == "PATCH" ? "El producto volvió a la tienda." : "El producto se dio de baja: ya no se ve en la tienda."]);
}
$id      = $metodo == "PUT" ? existente("PRODUCTO", "id_producto") : 0;
$valores = [texto("nombre", 100), texto("descripcion", 255, false), precio(), categoria(), entero("stock"), entero("stock_minimo"), imagen()];
if ($metodo == "POST") {
    consultar("INSERT INTO PRODUCTO (nombre, descripcion, precio, categoria, stock, stock_minimo, imagen) VALUES (?, ?, ?, ?, ?, ?, ?)", $valores);
    responder(200, ["mensaje" => "El producto se agregó."]);
}
consultar("UPDATE PRODUCTO SET nombre = ?, descripcion = ?, precio = ?, categoria = ?, stock = ?, stock_minimo = ?, imagen = ? WHERE id_producto = ?", [...$valores, $id]);
responder(200, ["mensaje" => "El producto se modificó."]);
