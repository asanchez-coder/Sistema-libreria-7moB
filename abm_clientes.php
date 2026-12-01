<?php
require "conexion.php";
$titulo  = "Clientes";
$mensaje = isset($_GET["ok"]) ? "Los cambios se guardaron." : "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $accion   = $_POST["accion"] ?? "";
    $id       = $_POST["id"] ?? "";
    $nombre   = trim($_POST["nombre"] ?? "");
    $apellido = trim($_POST["apellido"] ?? "");
    try {
        if ($accion == "borrar") {                             
            $conexion->execute_query("DELETE FROM CLIENTE WHERE id_cliente = ?", [$id]);
        } elseif ($nombre == "" || $apellido == "") {
            throw new Exception("Completá el nombre y el apellido.");
        } elseif ($id == "") {                                    
            $conexion->execute_query("INSERT INTO CLIENTE (nombre, apellido) VALUES (?, ?)", [$nombre, $apellido]);
        } else {                                                
            $conexion->execute_query("UPDATE CLIENTE SET nombre = ?, apellido = ? WHERE id_cliente = ?", [$nombre, $apellido, $id]);
        }
        header("Location: abm_clientes.php?ok=1");
        exit;
    } catch (mysqli_sql_exception $error) {
        $mensaje = $accion == "borrar" ? "No se puede borrar: ese cliente tiene ventas registradas." : "No se pudo guardar. Revisá los datos.";
    } catch (Exception $error) {
        $mensaje = $error->getMessage();
    }
}

$editar   = $conexion->execute_query("SELECT * FROM CLIENTE WHERE id_cliente = ?", [$_GET["editar"] ?? 0])->fetch_assoc();
$clientes = $conexion->query("SELECT * FROM CLIENTE ORDER BY apellido, nombre")->fetch_all(MYSQLI_ASSOC);

require "menu.php";
?>
    <p class="aviso"><?= mostrar($mensaje) ?></p>

    <form class="form-gestion" method="POST">
      <h2><?= $editar ? "Modificar cliente" : "Agregar cliente" ?></h2>
      <input type="hidden" name="accion" value="guardar">
      <input type="hidden" name="id" value="<?= $editar["id_cliente"] ?? "" ?>">
      <label>Nombre <input name="nombre" required maxlength="50" value="<?= mostrar($editar["nombre"] ?? "") ?>"></label>
      <label>Apellido <input name="apellido" required maxlength="50" value="<?= mostrar($editar["apellido"] ?? "") ?>"></label>
      <button class="button button-dark">Guardar</button>
    </form>

    <table class="tabla">
      <tr><th>N°</th><th>Apellido</th><th>Nombre</th><th></th></tr>
      <?php foreach ($clientes as $c) { ?>
      <tr>
        <td><?= $c["id_cliente"] ?></td>
        <td><?= mostrar($c["apellido"]) ?></td>
        <td><?= mostrar($c["nombre"]) ?></td>
        <td>
          <form method="POST" action="abm_clientes.php" onsubmit="return confirm('¿Borrar este cliente?')">
            <a href="abm_clientes.php?editar=<?= $c["id_cliente"] ?>">Modificar</a>
            <input type="hidden" name="accion" value="borrar">
            <input type="hidden" name="id" value="<?= $c["id_cliente"] ?>">
            <button>Borrar</button>
          </form>
        </td>
      </tr>
      <?php } ?>
    </table>
  </main>
</body>
</html>
