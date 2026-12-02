<?php
// Reportes (solo administradores):
//   reportes.php?tipo=ventas&desde=2026-11-01&hasta=2026-11-30   ventas entre dos fechas, con la cuenta que compró
//   reportes.php?tipo=stock&categoria=Juegos de mesa              stock de los productos a la venta
require __DIR__ . "/comun.php";
permitir("GET");
exigirAdmin();
$tipo = $_GET["tipo"] ?? "";

if ($tipo == "ventas") {
    $desde = fecha("desde", "1000-01-01");   // si se deja vacía: desde la primera venta
    $hasta = fecha("hasta", "9999-12-31");   // si se deja vacía: hasta la última
    if ($desde > $hasta) fallar("La fecha Desde no puede ser posterior a la fecha Hasta.");
    responder(200, consultar(
        "SELECT v.id_venta AS id, v.fecha, CONCAT(c.nombre, ' ', c.apellido) AS cliente, c.dni, CONCAT(e.nombre, ' ', e.apellido) AS empleado, v.total
         FROM VENTA v
         JOIN CLIENTE c  ON c.id_cliente = v.id_cliente
         JOIN EMPLEADO e ON e.id_empleado = v.id_empleado
         WHERE v.fecha BETWEEN ? AND ?
         ORDER BY v.fecha DESC, v.id_venta DESC", [$desde, $hasta]));
}
if ($tipo == "stock") {
    $categoria = is_string($_GET["categoria"] ?? null) ? $_GET["categoria"] : "";   // vacía = todas
    responder(200, consultar("SELECT nombre, categoria, stock, stock_minimo FROM PRODUCTO WHERE activo = 1 AND (categoria = ? OR ? = '') ORDER BY stock, nombre", [$categoria, $categoria]));
}
fallar("Ese reporte no existe.", 404);
