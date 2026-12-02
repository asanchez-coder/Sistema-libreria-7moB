<?php
// Comprar: api("comprar.php", "POST", { carrito: [{ id, cantidad }, ...] })
// La venta queda a nombre de la cuenta que ingresó. Sin cuenta no se puede comprar.
require __DIR__ . "/comun.php";
permitir("POST");
$usuario = exigirLogin();

const EMPLEADO_WEB = 4;   // el empleado que registra las ventas de la página

$pedido = [];   // id del producto => cantidad (si un producto viene repetido, se suma)
foreach (is_array($datos["carrito"] ?? null) ? $datos["carrito"] : [] as $item) {
    $id       = filter_var($item["id"] ?? null, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
    $cantidad = filter_var($item["cantidad"] ?? null, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1, "max_range" => 999]]);
    if (!$id || !$cantidad) fallar("El carrito tiene un producto o una cantidad que no es válida.");
    $pedido[$id] = ($pedido[$id] ?? 0) + $cantidad;
}
if (!$pedido) fallar("Elegí al menos un producto.");
ksort($pedido);   // siempre en el mismo orden, para que dos compras no se traben entre sí

$conexion->begin_transaction();   // TRANSACCIÓN: se guarda todo o no se guarda nada
try {
    consultar("INSERT INTO VENTA (fecha, total, id_empleado, id_cliente) VALUES (CURDATE(), 0, ?, ?)", [EMPLEADO_WEB, $usuario["id_cliente"]]);
    $id_venta = $conexion->insert_id;

    $total = 0;
    foreach ($pedido as $id => $cantidad) {
        // FOR UPDATE: si llega otra compra del mismo producto, espera a que termine esta
        $p = consultar("SELECT * FROM PRODUCTO WHERE id_producto = ? AND activo = 1 FOR UPDATE", [$id])[0] ?? null;
        if (!$p) fallar("Un producto de tu carrito ya no está a la venta. Recargá la página.", 409);
        $quedan = $p["stock"] == 1 ? "queda 1 unidad" : "quedan {$p["stock"]} unidades";
        if ($p["stock"] < $cantidad) fallar("No hay stock suficiente: de {$p["nombre"]} $quedan.", 409);
        consultar("INSERT INTO DETALLE_VENTA (cantidad, precio, id_venta, id_producto) VALUES (?, ?, ?, ?)", [$cantidad, $p["precio"], $id_venta, $id]);
        consultar("UPDATE PRODUCTO SET stock = stock - ? WHERE id_producto = ?", [$cantidad, $id]);
        $total += $p["precio"] * $cantidad;
    }
    // total es DECIMAL(10,2): más de 99.999.999,99 no entra y MySQL lo recortaría sin avisar
    if ($total > 99999999.99) fallar("El total es demasiado grande para una sola compra. Hacela en partes.");
    consultar("UPDATE VENTA SET total = ? WHERE id_venta = ?", [$total, $id_venta]);
    $conexion->commit();          // salió todo bien: se guarda
} catch (Throwable $error) {
    $conexion->rollback();        // algo falló: se deshace todo
    throw $error;
}
responder(200, ["mensaje" => "¡Gracias por tu compra, {$usuario["nombre"]} {$usuario["apellido"]}! Quedó registrada con el N° $id_venta. Total: $" . number_format($total, 2, ",", ".")]);
