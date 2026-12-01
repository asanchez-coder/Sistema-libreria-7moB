<?php
require "conexion.php";
$titulo  = "Productos";
$mensaje = isset($_GET["ok"]) ? "Los cambios se guardaron." : "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $accion = $_POST["accion"] ?? "";
    $id     = $_POST["id"] ?? "";
    $datos  = [trim($_POST["nombre"] ?? ""), $_POST["descripcion"] ?? "", $_POST["precio"] ?? 0, $_POST["categoria"] ?? "",
               $_POST["stock"] ?? 0, $_POST["stock_minimo"] ?? 0, $_POST["imagen"] ?? ""];
    try {
        if ($accion == "borrar") {                                
            $conexion->execute_query("DELETE FROM PRODUCTO WHERE id_producto = ?", [$id]);
        } elseif ($datos[0] == "" || $datos[3] == "" || !is_numeric($datos[2]) || !is_numeric($datos[4]) || !is_numeric($datos[5]) || $datos[2] <= 0 || $datos[4] < 0 || $datos[5] < 0) {
            throw new Exception("Revisá los datos: falta el nombre o la categoría, o el precio o el stock no son válidos.");
        } elseif ($id == "") {                                   
            $conexion->execute_query("INSERT INTO PRODUCTO (nombre, descripcion, precio, categoria, stock, stock_minimo, imagen) VALUES (?, ?, ?, ?, ?, ?, ?)", $datos);
        } else {                                                
            $datos[] = $id;
            $conexion->execute_query("UPDATE PRODUCTO SET nombre = ?, descripcion = ?, precio = ?, categoria = ?, stock = ?, stock_minimo = ?, imagen = ? WHERE id_producto = ?", $datos);
        }
        header("Location: abm_productos.php?ok=1");
        exit;
    } catch (mysqli_sql_exception $error) {
        $mensaje = $accion == "borrar" ? "No se puede borrar: ese producto tiene ventas, compras o proveedores cargados." : "No se pudo guardar. Revisá los datos.";
    } catch (Exception $error) {
        $mensaje = $error->getMessage();
    }
}


$editar     = $conexion->execute_query("SELECT * FROM PRODUCTO WHERE id_producto = ?", [$_GET["editar"] ?? 0])->fetch_assoc();
$categorias = $conexion->query("SELECT DISTINCT categoria FROM PRODUCTO ORDER BY categoria")->fetch_all(MYSQLI_ASSOC);
$productos  = $conexion->query("SELECT * FROM PRODUCTO ORDER BY categoria, nombre")->fetch_all(MYSQLI_ASSOC);

require "menu.php";
?>
    <p class="aviso"><?= mostrar($mensaje) ?></p>

    <form class="form-gestion" method="POST">
      <h2><?= $editar ? "Modificar producto" : "Agregar producto" ?></h2>
      <input type="hidden" name="accion" value="guardar">
      <input type="hidden" name="id" value="<?= $editar["id_producto"] ?? "" ?>">
      <label>Nombre <input name="nombre" required maxlength="100" value="<?= mostrar($editar["nombre"] ?? "") ?>"></label>
      <label>Descripción <input name="descripcion" maxlength="255" value="<?= mostrar($editar["descripcion"] ?? "") ?>"></label>
      <label>Precio <input name="precio" type="number" min="0.01" max="99999999" step="0.01" required value="<?= $editar["precio"] ?? "" ?>"></label>
      <label>Categoría
        <select name="categoria" required>
          <?php foreach ($categorias as $c) { ?>
          <option <?= $c["categoria"] == ($editar["categoria"] ?? "") ? "selected" : "" ?>><?= mostrar($c["categoria"]) ?></option>
          <?php } ?>
        </select>
      </label>
      <label>Stock <input name="stock" type="number" min="0" max="999999" required value="<?= $editar["stock"] ?? 0 ?>"></label>
      <label>Stock mínimo <input name="stock_minimo" type="number" min="0" max="999999" required value="<?= $editar["stock_minimo"] ?? 0 ?>"></label>
      <label>Imagen <input name="imagen" maxlength="100" placeholder="img/foto.png" value="<?= mostrar($editar["imagen"] ?? "") ?>"></label>
      <button class="button button-dark">Guardar</button>
    </form>

    <table class="tabla">
      <tr><th>N°</th><th>Producto</th><th>Categoría</th><th>Precio</th><th>Stock</th><th></th></tr>
      <?php foreach ($productos as $p) { ?>
      <tr>
        <td><?= $p["id_producto"] ?></td>
        <td><?= mostrar($p["nombre"]) ?></td>
        <td><?= mostrar($p["categoria"]) ?></td>
        <td>$<?= number_format($p["precio"], 0, ",", ".") ?></td>
        <td><?= $p["stock"] ?></td>
        <td>
          <form method="POST" action="abm_productos.php" onsubmit="return confirm('¿Borrar este producto?')">
            <a href="abm_productos.php?editar=<?= $p["id_producto"] ?>">Modificar</a>
            <input type="hidden" name="accion" value="borrar">
            <input type="hidden" name="id" value="<?= $p["id_producto"] ?>">
            <button>Borrar</button>
          </form>
        </td>
      </tr>
      <?php } ?>
    </table>
  </main>
</body>
</html>
