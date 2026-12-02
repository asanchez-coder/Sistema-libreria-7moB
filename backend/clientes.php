<?php
// ABM de clientes (solo administradores):   GET = leer    POST = agregar    PUT = modificar    DELETE = borrar
// El rol no se cambia desde acá: las cuentas nuevas son 'usuario' y para hacer un administrador hay que cambiarlo en la base.
require __DIR__ . "/comun.php";
permitir("GET", "POST", "PUT", "DELETE");
$admin = exigirAdmin();

if ($metodo == "GET") {   // la contraseña nunca se manda
    responder(200, consultar("SELECT id_cliente AS id, dni, nombre, apellido, email, direccion, rol FROM CLIENTE ORDER BY apellido, nombre"));
}
$id = $metodo == "POST" ? 0 : existente("CLIENTE", "id_cliente");
if ($metodo == "DELETE") {
    if ($id == $admin["id_cliente"]) fallar("No podés borrar tu propia cuenta.", 409);
    consultar("DELETE FROM CLIENTE WHERE id_cliente = ?", [$id]);   // si tiene compras, la base no deja borrarlo
    responder(200, ["mensaje" => "El cliente se borró."]);
}
$valores = [dni(), nombre("nombre"), nombre("apellido"), email(), texto("direccion", 150)];
if ($metodo == "POST") {
    consultar("INSERT INTO CLIENTE (dni, nombre, apellido, email, direccion, clave) VALUES (?, ?, ?, ?, ?, ?)", [...$valores, claveHasheada()]);
    responder(200, ["mensaje" => "El cliente se agregó (con rol usuario)."]);
}
$hash = ($datos["clave"] ?? "") === "" ? null : claveHasheada();   // si la contraseña se deja vacía, sigue la de antes
consultar("UPDATE CLIENTE SET dni = ?, nombre = ?, apellido = ?, email = ?, direccion = ?, clave = COALESCE(?, clave) WHERE id_cliente = ?", [...$valores, $hash, $id]);
responder(200, ["mensaje" => "El cliente se modificó."]);
