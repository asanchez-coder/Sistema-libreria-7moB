<?php
require "conexion.php";
$titulo = "Reporte de ventas";

$rango = $conexion->query("SELECT MIN(fecha) AS primera, MAX(fecha) AS ultima FROM VENTA")->fetch_assoc();
$desde = ($_GET["desde"] ?? "") ?: $rango["primera"];
$hasta = ($_GET["hasta"] ?? "") ?: $rango["ultima"];

$ventas = $conexion->execute_query(
    "SELECT v.id_venta, v.fecha, v.total, c.nombre, c.apellido, e.nombre AS empleado
     FROM VENTA v
     JOIN CLIENTE c  ON c.id_cliente = v.id_cliente
     JOIN EMPLEADO e ON e.id_empleado = v.id_empleado
     WHERE v.fecha BETWEEN ? AND ?
     ORDER BY v.fecha DESC, v.id_venta DESC", [$desde, $hasta])->fetch_all(MYSQLI_ASSOC);
$total = array_sum(array_column($ventas, "total"));

require "menu.php";
?>
    <form class="form-gestion" method="GET">
      <label>Desde <input type="date" name="desde" required value="<?= mostrar($desde) ?>"></label>
      <label>Hasta <input type="date" name="hasta" required value="<?= mostrar($hasta) ?>"></label>
      <button class="button button-dark">Filtrar</button>
    </form>

    <p class="aviso"><?= count($ventas) ?> ventas · Total: $<?= number_format($total, 0, ",", ".") ?></p>

    <table class="tabla">
      <tr><th>N°</th><th>Fecha</th><th>Cliente</th><th>Vendió</th><th>Total</th></tr>
      <?php foreach ($ventas as $v) { ?>
      <tr>
        <td><?= $v["id_venta"] ?></td>
        <td><?= date("d/m/Y", strtotime($v["fecha"])) ?></td>
        <td><?= mostrar($v["nombre"] . " " . $v["apellido"]) ?></td>
        <td><?= mostrar($v["empleado"]) ?></td>
        <td>$<?= number_format($v["total"], 0, ",", ".") ?></td>
      </tr>
      <?php } ?>
    </table>
  </main>
</body>
</html>
