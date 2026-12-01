<?php
require "conexion.php";
if ($_SERVER["REQUEST_METHOD"] == "GET") {
    responder(200, $conexion->query("SELECT * FROM PRODUCTO ORDER BY id_producto")->fetch_all(MYSQLI_ASSOC));
}
$nombre   = trim($_POST["nombre"] ?? "");
$apellido = trim($_POST["apellido"] ?? "");
$carrito  = json_decode($_POST["carrito"] ?? "", true);

if ($nombre == "" || $apellido == "" || !is_array($carrito) || count($carrito) == 0) {
    responder(400, ["mensaje" => "Completá tu nombre y apellido, y elegí al menos un producto."]);
}

$total = 0;
foreach ($carrito as $i => $item) {
    $producto = $conexion->execute_query("SELECT * FROM PRODUCTO WHERE id_producto = ?", [$item["id"] ?? 0])->fetch_assoc();
    $cantidad = (int) ($item["cantidad"] ?? 0);

    if ($producto == null || $cantidad < 1) {
        responder(400, ["mensaje" => "Hay un producto del carrito que no está en la base. Revisá tu carrito."]);
    }
    if ($producto["stock"] < $cantidad) {
        responder(400, ["mensaje" => "No hay stock suficiente: de " . $producto["nombre"] . " quedan " . $producto["stock"] . " unidades."]);
    }

    $carrito[$i] = ["producto" => $producto, "cantidad" => $cantidad];
    $total = $total + $producto["precio"] * $cantidad;
}

$conexion->execute_query("INSERT INTO CLIENTE (nombre, apellido) VALUES (?, ?)", [$nombre, $apellido]);
$id_cliente = $conexion->insert_id;
$conexion->execute_query("INSERT INTO VENTA (fecha, total, id_empleado, id_cliente) VALUES (CURDATE(), ?, 4, ?)", [$total, $id_cliente]);
$id_venta = $conexion->insert_id;

foreach ($carrito as $item) {
    $p = $item["producto"];
    $conexion->execute_query("INSERT INTO DETALLE_VENTA (cantidad, precio, id_venta, id_producto) VALUES (?, ?, ?, ?)", [$item["cantidad"], $p["precio"], $id_venta, $p["id_producto"]]);
    $conexion->execute_query("UPDATE PRODUCTO SET stock = stock - ? WHERE id_producto = ?", [$item["cantidad"], $p["id_producto"]]);
}

responder(201, ["mensaje" => "¡Gracias por tu compra, $nombre! Quedó registrada con el N° $id_venta. Total: $" . number_format($total, 0, ",", ".")]);

function responder($codigo, $datos) {
    http_response_code($codigo);
    header("Content-Type: application/json; charset=utf-8");
    echo json_encode($datos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}
