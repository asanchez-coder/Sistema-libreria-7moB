<?php
// Mi perfil: mis datos, cambiar mi dirección y mis pedidos. Dirección: /perfil
require __DIR__ . "/../backend/conn.php";
$usuario = usuarioActual();
if (!$usuario) {                      // nadie ingresó: primero tiene que ingresar
    header("Location: ingresar");
    exit;
}
$pagina  = "perfil";
$titulo  = "Mi perfil · Alomer";
$scripts = ["perfil.js"];
include __DIR__ . "/includes/header.php";
?>
  <main class="container gestion perfil" id="contenido">
    <h1>Mi perfil</h1>
    <p class="aviso" id="aviso" role="status"></p>

    <!-- perfil.js completa los datos y los pedidos pidiéndolos a backend/perfil.php -->
    <section>
      <h2>Mis datos</h2>
      <dl class="mis-datos">
        <dt>Nombre</dt><dd id="dato-nombre"></dd>
        <dt>DNI</dt><dd id="dato-dni"></dd>
        <dt>Email</dt><dd id="dato-email"></dd>
      </dl>
      <form class="form-gestion" id="form-direccion">
        <label>Dirección <input name="direccion" required maxlength="150" autocomplete="street-address"></label>
        <button class="button button-dark">Guardar dirección</button>
      </form>
    </section>

    <section>
      <h2>Mis pedidos</h2>
      <p class="resumen" id="resumen-pedidos"></p>
      <table class="tabla" id="tabla-pedidos"></table>
    </section>
  </main>
<?php include __DIR__ . "/includes/pie.php"; ?>
