<?php
$servidor = "localhost";
$usuario  = "root";
$clave    = "";                     
$base     = "jugueteria_libreria";
$puerto   = 3306;                   

$conexion = new mysqli($servidor, $usuario, $clave, $base, $puerto);
$conexion->set_charset("utf8mb4"); 
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre   = trim($_POST["nombre"] ?? "");
    $apellido = trim($_POST["apellido"] ?? "");
    $carrito  = json_decode($_POST["carrito"] ?? "", true); 

    if ($nombre == "" || $apellido == "" || !is_array($carrito) || count($carrito) == 0) {
        mostrarMensaje("Faltan datos", "Completá tu nombre y apellido, y elegí al menos un producto.");
    }

    $total = 0;
    foreach ($carrito as $i => $item) {
        $producto = $conexion->execute_query("SELECT * FROM PRODUCTO WHERE id_producto = ?", [$item["id"] ?? 0])->fetch_assoc();
        $cantidad = (int) ($item["cantidad"] ?? 0);

        if ($producto == null || $cantidad < 1) {
            mostrarMensaje("Hubo un problema", "Hay un producto del carrito que no está en la base. Revisá tu carrito.");
        }
        if ($producto["stock"] < $cantidad) {
            mostrarMensaje("No hay stock suficiente", "De " . $producto["nombre"] . " quedan " . $producto["stock"] . " unidades.");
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
        $conexion->execute_query(
            "INSERT INTO DETALLE_VENTA (cantidad, precio, id_venta, id_producto) VALUES (?, ?, ?, ?)",
            [$item["cantidad"], $p["precio"], $id_venta, $p["id_producto"]]
        );
        $conexion->execute_query("UPDATE PRODUCTO SET stock = stock - ? WHERE id_producto = ?", [$item["cantidad"], $p["id_producto"]]);
    }

    mostrarMensaje("¡Gracias por tu compra, $nombre!", "Tu compra N° $id_venta quedó registrada. Total: $" . number_format($total, 0, ",", "."), true);
}

$productos = $conexion->query("SELECT * FROM PRODUCTO ORDER BY id_producto")->fetch_all(MYSQLI_ASSOC);

header("Content-Type: text/javascript; charset=utf-8");
echo "window.PRODUCTOS_BD = " . json_encode($productos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . ";";

function mostrarMensaje($titulo, $texto, $compraOk = false) {
    $titulo = htmlspecialchars($titulo);    
    $texto  = htmlspecialchars($texto);
    $vaciarCarrito = $compraOk ? "<script>localStorage.removeItem('alomer-carrito-v1');</script>" : "";
    echo "<!DOCTYPE html>
<html lang='es-AR'>
<head>
  <meta charset='UTF-8'>
  <meta name='viewport' content='width=device-width, initial-scale=1'>
  <title>Alomer · Compra</title>
  <link rel='stylesheet' href='styles.css'>
</head>
<body>
  <main class='container compra-resultado'>
    <h1>$titulo</h1>
    <p>$texto</p>
    <a class='button button-dark' href='index.html'>Volver a la tienda</a>
  </main>
  $vaciarCarrito
</body>
</html>";
    exit;
}
