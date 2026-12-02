<?php
// Productos que están a la venta. Los pide la tienda al abrirse: api("tienda.php")
require __DIR__ . "/comun.php";
permitir("GET");

responder(200, consultar("SELECT id_producto, nombre, descripcion, precio, categoria, stock, imagen FROM PRODUCTO WHERE activo = 1 ORDER BY id_producto"));
