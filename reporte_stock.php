<?php
require "conexion.php";
$titulo = "Reporte de stock";

$categoria = $_GET["categoria"] ?? "";

$categorias = $conexion->query("SELECT DISTINCT categoria FROM PRODUCTO ORDER BY categoria")->fetch_all(MYSQLI_ASSOC);
$productos  = $conexion->execute_query(
    "SELECT nombre, categoria, stock, stock_minimo FROM PRODUCTO
     WHERE categoria = ? OR ? = ''
     ORDER BY stock", [$categoria, $categoria])->fetch_all(MYSQLI_ASSOC);

require "menu.php";
?>
    <form class="form-gestion" method="GET">
      <label>Categoría
        <select name="categoria">
          <option value="">Todas</option>
          <?php foreach ($categorias as $c) { ?>
          <option <?= $c["categoria"] == $categoria ? "selected" : "" ?>><?= mostrar($c["categoria"]) ?></option>
          <?php } ?>
        </select>
      </label>
      <button class="button button-dark">Filtrar</button>
    </form>

    <p class="aviso"><?= count($productos) ?> productos · <?= array_sum(array_column($productos, "stock")) ?> unidades</p>

    <table class="tabla">
      <tr><th>Producto</th><th>Categoría</th><th>Stock</th><th>Mínimo</th><th>Estado</th></tr>
      <?php foreach ($productos as $p) { ?>
      <tr>
        <td><?= mostrar($p["nombre"]) ?></td>
        <td><?= mostrar($p["categoria"]) ?></td>
        <td><?= $p["stock"] ?></td>
        <td><?= $p["stock_minimo"] ?></td>
        <td><?= $p["stock"] <= $p["stock_minimo"] ? "<strong>Reponer</strong>" : "Bien" ?></td>
      </tr>
      <?php } ?>
    </table>
  </main>
</body>
</html>
