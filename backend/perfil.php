<?php
// Mi perfil (solo la cuenta que ingresó):
//   GET = mis datos y mis pedidos    PUT = cambiar mi dirección
require __DIR__ . "/comun.php";
permitir("GET", "PUT");
$usuario = exigirLogin();

if ($metodo == "PUT") {
    // solo se cambia la dirección, y siempre la de quien ingresó (el id sale de la sesión)
    consultar("UPDATE CLIENTE SET direccion = ? WHERE id_cliente = ?", [texto("direccion", 150), $usuario["id_cliente"]]);
    responder(200, ["mensaje" => "Tu dirección se actualizó."]);
}

// Mis pedidos: las ventas de esta cuenta, cada una con sus productos
$pedidos = consultar("SELECT id_venta AS id, fecha, total FROM VENTA WHERE id_cliente = ? ORDER BY fecha DESC, id_venta DESC", [$usuario["id_cliente"]]);
foreach ($pedidos as $i => $pedido) {
    $pedidos[$i]["productos"] = consultar(
        "SELECT p.nombre, d.cantidad, d.precio
         FROM DETALLE_VENTA d
         JOIN PRODUCTO p ON p.id_producto = d.id_producto
         WHERE d.id_venta = ?", [$pedido["id"]]);
}
responder(200, ["cuenta" => $usuario, "pedidos" => $pedidos]);
