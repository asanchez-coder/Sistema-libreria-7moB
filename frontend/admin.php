<?php
// Panel de administración: solo entran los administradores. Dirección: /admin
// Esta página no habla con el backend: cuenta.js le pregunta a la API quién ingresó.
// Si nadie ingresó, te manda a ingresar. Si es un usuario común, admin.js muestra "Sin permiso".
// Aunque alguien viera esta página, cada archivo del backend vuelve a revisar que sea admin (exigirAdmin).
$pagina  = "admin";
$titulo  = "Panel · Alomer";
$scripts = ["productos.js", "admin.js"];
include __DIR__ . "/includes/header.php";
?>
  <!-- Se muestra si la cuenta es de usuario común -->
  <main class="container gestion" id="sin-permiso" hidden>
    <h1>Sin permiso</h1>
    <p>El panel es solo para administradores. Tu cuenta es de usuario: podés comprar en la tienda.</p>
    <a class="button button-dark" href="inicio">Volver a la tienda</a>
  </main>

  <!-- Menú del panel: cada botón muestra una pantalla (admin.js). Se muestra solo si la cuenta es de administrador -->
  <nav class="menu-gestion" id="menu-panel" aria-label="Menú del panel" hidden>
    <button type="button" data-ir="productos">Productos</button>
    <button type="button" data-ir="clientes">Clientes</button>
    <button type="button" data-ir="ventas">Reporte de ventas</button>
    <button type="button" data-ir="stock">Reporte de stock</button>
  </nav>

  <main class="container gestion" id="contenido" hidden>
    <p class="aviso" id="aviso" role="status"></p>

    <section id="productos" hidden>
      <h1>Productos</h1>
      <form class="form-gestion" data-abm="productos">
        <input type="hidden" name="id">
        <label>Nombre <input name="nombre" required maxlength="100"></label>
        <label>Descripción <input name="descripcion" maxlength="255"></label>
        <label>Precio <input name="precio" type="number" required min="0.01" max="99999999" step="0.01"></label>
        <label>Categoría <select name="categoria" required data-categorias></select></label>
        <label>Stock <input name="stock" type="number" required min="0" max="999999"></label>
        <label>Stock mínimo <input name="stock_minimo" type="number" required min="0" max="999999"></label>
        <label>Imagen <input name="imagen" maxlength="100" placeholder="img/foto.png"></label>
        <button class="button button-dark">Guardar</button>
        <button class="button button-outline" type="reset">Limpiar</button>
      </form>
      <table class="tabla"></table>
    </section>

    <section id="clientes" hidden>
      <h1>Clientes</h1>
      <p>Las cuentas nuevas son de rol usuario. Para que una sea administrador hay que cambiarlo en la base de datos.</p>
      <form class="form-gestion" data-abm="clientes">
        <input type="hidden" name="id">
        <label>DNI <input name="dni" required inputmode="numeric" maxlength="10" pattern="[0-9.]{7,10}" title="7 u 8 números" autocomplete="off"></label>
        <label>Nombre <input name="nombre" required maxlength="50" autocomplete="off"></label>
        <label>Apellido <input name="apellido" required maxlength="50" autocomplete="off"></label>
        <label>Email <input name="email" type="email" required maxlength="100" autocomplete="off"></label>
        <label>Dirección <input name="direccion" required maxlength="150" autocomplete="off"></label>
        <label>Contraseña <input name="clave" type="password" maxlength="72" autocomplete="new-password" placeholder="Vacía = no cambia"></label>
        <button class="button button-dark">Guardar</button>
        <button class="button button-outline" type="reset">Limpiar</button>
      </form>
      <table class="tabla"></table>
    </section>

    <section id="ventas" hidden>
      <h1>Reporte de ventas</h1>
      <p>Elegí desde qué día hasta qué día. Si dejás una fecha vacía, no se limita por ese lado.</p>
      <form class="form-gestion" data-reporte="ventas">
        <label>Desde <input type="date" name="desde"></label>
        <label>Hasta <input type="date" name="hasta"></label>
        <button class="button button-dark">Filtrar</button>
      </form>
      <p class="resumen"></p>
      <table class="tabla"></table>
    </section>

    <section id="stock" hidden>
      <h1>Reporte de stock</h1>
      <form class="form-gestion" data-reporte="stock">
        <label>Categoría <select name="categoria" data-categorias><option value="">Todas</option></select></label>
        <button class="button button-dark">Filtrar</button>
      </form>
      <p class="resumen"></p>
      <table class="tabla"></table>
    </section>
  </main>
<?php include __DIR__ . "/includes/pie.php"; ?>
