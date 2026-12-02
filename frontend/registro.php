<?php
// Crear cuenta: DNI, nombre, apellido, email, dirección y contraseña. Dirección: /registro
require __DIR__ . "/../backend/conn.php";
$usuario = usuarioActual();
if ($usuario) {                       // ya ingresó: no tiene sentido mostrar el formulario
    header("Location: inicio");
    exit;
}
$pagina  = "registro";
$titulo  = "Crear cuenta · Alomer";
$scripts = [];
include __DIR__ . "/includes/header.php";
?>
  <main class="container gestion cuenta" id="contenido">
    <h1>Crear cuenta</h1>
    <p>Completá tus datos. Después vas a ingresar con tu email y tu contraseña.</p>
    <!-- data-cuenta: cuenta.js manda este formulario a backend/registro.php -->
    <form class="form-gestion" data-cuenta="registro.php">
      <label>DNI <input name="dni" required inputmode="numeric" maxlength="10" pattern="[0-9.]{7,10}" title="7 u 8 números" autocomplete="off"></label>
      <label>Nombre <input name="nombre" required maxlength="50" autocomplete="given-name"></label>
      <label>Apellido <input name="apellido" required maxlength="50" autocomplete="family-name"></label>
      <label>Email <input name="email" type="email" required maxlength="100" autocomplete="username"></label>
      <label>Dirección <input name="direccion" required maxlength="150" autocomplete="street-address"></label>
      <label>Contraseña <input name="clave" type="password" required minlength="8" maxlength="72" autocomplete="new-password" placeholder="8 o más, con letras y números"></label>
      <button class="button button-dark">Crear cuenta</button>
    </form>
    <p class="aviso error" id="aviso" role="alert"></p>
    <p>¿Ya tenés cuenta? <a href="ingresar">Ingresá acá</a>.</p>
  </main>
<?php include __DIR__ . "/includes/pie.php"; ?>
