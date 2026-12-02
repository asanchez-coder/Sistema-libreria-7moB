<?php
// Ingresar con email y contraseña. Dirección: /ingresar
require __DIR__ . "/../backend/conn.php";
$usuario = usuarioActual();
if ($usuario) {                       // ya ingresó: no tiene sentido mostrar el formulario
    header("Location: inicio");
    exit;
}
$pagina  = "ingresar";
$titulo  = "Ingresar · Alomer";
$scripts = [];
include __DIR__ . "/includes/header.php";
?>
  <main class="container gestion cuenta" id="contenido">
    <h1>Ingresar</h1>
    <p>Con tu cuenta podés comprar y cada compra queda a tu nombre.</p>
    <!-- data-cuenta: cuenta.js manda este formulario a backend/login.php -->
    <form class="form-gestion" data-cuenta="login.php">
      <label>Email <input name="email" type="email" required maxlength="100" autocomplete="username"></label>
      <label>Contraseña <input name="clave" type="password" required maxlength="72" autocomplete="current-password"></label>
      <button class="button button-dark">Ingresar</button>
    </form>
    <p class="aviso error" id="aviso" role="alert"></p>
    <p>¿No tenés cuenta? <a href="registro">Creá una acá</a>.</p>
  </main>
<?php include __DIR__ . "/includes/pie.php"; ?>
