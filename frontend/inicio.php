<?php
// Tienda: catálogo, carrito y compra. Dirección: /inicio
// Esta página no habla con el backend: cuenta.js le pregunta a la API quién ingresó.
$pagina  = "inicio";
$titulo  = "Alomer · Juguetería & Librería";
$scripts = ["productos.js", "carrito.js", "tienda.js"];
include __DIR__ . "/includes/header.php";
?>
  <main id="contenido">
    <section class="intro container" id="inicio" aria-labelledby="intro-title">
      <div class="intro-copy">
        <span class="eyebrow"><span class="mini-star" aria-hidden="true">✳</span> UN NEGOCIO, MUCHAS IDEAS</span>
        <h1 id="intro-title">Para <em class="toy-text">jugar.</em><br>Para <em class="school-text">crear.</em></h1>
        <p>Pequeños descubrimientos, grandes momentos.<br class="desktop-break"> Encontrá juguetes y artículos de librería en un solo lugar.</p>
        <div class="intro-actions">
          <a class="button button-dark" href="#jugueteria">Ver juguetes</a>
          <a class="button button-outline" href="#libreria">Ver librería</a>
        </div>
        <div class="intro-footnote"><span class="line-accent" aria-hidden="true"></span> Elegí una categoría y descubrí sus productos.</div>
      </div>
      <div class="department-covers">
        <a class="department-cover toy-cover" href="#jugueteria">
          <div class="cover-photo sprite sprite-toys" style="--col:1;--row:0" role="img" aria-label="Juguetes de Alomer: bloques, peluche, sonajero y camión"></div>
          <div class="cover-label"><span>UN MUNDO PARA JUGAR</span><h2>Juguetería</h2></div>
        </a>
        <a class="department-cover school-cover" href="#libreria">
          <div class="cover-photo sprite sprite-school" style="--col:0;--row:0" role="img" aria-label="Librería de Alomer: cuadernos, marcadores y mochila"></div>
          <div class="cover-label"><span>IDEAS QUE TOMAN FORMA</span><h2>Librería</h2></div>
        </a>
      </div>
    </section>

    <div class="catalog-start container" id="catalogo">
      <div><span class="eyebrow">NUESTRO CATÁLOGO</span><h2>¿Qué estás buscando?</h2></div>
      <p>De la primera idea al próximo juego.</p>
    </div>
    <section id="jugueteria" class="catalog-department container" aria-labelledby="toys-title">
      <div class="department-heading"><div><span class="section-index toy-text">01 / PARA JUGAR</span><h2 id="toys-title">Juguetería<span class="heading-dot toy-text">.</span></h2></div><span class="category-count">6 categorías</span></div>
      <nav id="toy-categories" class="category-nav" aria-label="Categorías de juguetería"></nav>
      <div id="toy-products"></div>
    </section>
    <section id="libreria" class="catalog-department container stationery-department" aria-labelledby="school-title">
      <div class="department-heading"><div><span class="section-index school-text">02 / PARA CREAR</span><h2 id="school-title">Librería<span class="heading-dot school-text">.</span></h2></div><span class="category-count">6 categorías</span></div>
      <nav id="school-categories" class="category-nav" aria-label="Categorías de librería"></nav>
      <div id="school-products"></div>
    </section>
    <noscript><div class="container noscript-note">Activá JavaScript para ver los productos y ampliar sus imágenes.</div></noscript>
  </main>

  <dialog id="product-dialog" class="product-dialog" aria-labelledby="dialog-title">
    <button class="dialog-close" type="button" aria-label="Cerrar vista ampliada"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg></button>
    <div class="dialog-layout"><div id="dialog-image" class="dialog-image"></div><div class="dialog-info"><span class="eyebrow" id="dialog-category"></span><h2 id="dialog-title"></h2><p id="dialog-description"></p><span class="price-label">PRECIO DE MUESTRA</span><p class="dialog-price" id="dialog-price"></p><p class="product-stock" id="dialog-stock"></p><p class="dialog-note">La imagen y el precio son ilustrativos.</p><button type="button" class="button button-dark" id="dialog-add">Agregar al carrito</button><button type="button" class="button button-outline dialog-back">Volver al catálogo</button><p id="dialog-feedback" class="dialog-feedback" role="status" aria-live="polite"></p></div></div>
  </dialog>

  <dialog id="cart-dialog" class="cart-dialog" aria-labelledby="cart-title">
    <div class="cart-heading"><div><span class="eyebrow">TU SELECCIÓN</span><h2 id="cart-title">Tu carrito</h2></div><button type="button" class="icon-button" id="close-cart" aria-label="Cerrar carrito">×</button></div>
    <div class="cart-empty" id="cart-empty"><span data-cart-icon></span><h3>Tu carrito está vacío</h3><p>Elegí productos del catálogo para armar tu pedido.</p><button type="button" class="button button-dark" data-close-cart>Explorar productos</button></div>
    <div id="cart-content" hidden><ul class="cart-items" id="cart-items"></ul><div class="cart-summary"><div class="cart-total-row" aria-live="polite" aria-atomic="true"><span>Total de productos</span><strong id="cart-total">$ 0</strong></div><p class="cart-sample-note" id="cart-sample-note">Total ilustrativo: los productos y precios son de muestra.</p>
      <!-- Con cuenta: JavaScript manda el carrito a la API (backend/comprar.php) y la venta queda a nombre de esta cuenta.
           cuenta.js muestra este formulario o el de abajo según haya cuenta o no -->
      <form class="form-compra" id="form-compra" data-con-cuenta hidden>
        <p>Comprás con tu cuenta: <strong data-nombre-completo></strong> (DNI <span data-dni></span>)</p>
        <button type="submit" class="button button-dark">Confirmar compra</button>
      </form>
      <!-- Sin cuenta no se puede comprar -->
      <div class="form-compra" data-sin-cuenta>
        <p>Para comprar necesitás una cuenta.</p>
        <a class="button button-dark" href="ingresar">Ingresar</a>
        <a class="button button-outline" href="registro">Crear cuenta</a>
      </div>
      <a id="cart-order" class="button whatsapp-order" target="_blank" rel="noopener noreferrer" hidden>Consultar pedido por WhatsApp</a><p class="cart-contact-note" id="cart-contact-note" hidden>El contacto de WhatsApp estará disponible próximamente.</p><button type="button" class="button button-outline continue-shopping" data-close-cart>Seguir eligiendo</button></div></div>
  </dialog>

  <dialog id="compra-dialog" class="contact-dialog" aria-label="Resultado de la compra"><p id="compra-mensaje"></p><form method="dialog"><button class="button button-dark">Aceptar</button></form></dialog>
  <dialog id="contact-dialog" class="contact-dialog" aria-labelledby="contact-title"><button type="button" class="dialog-close" id="close-contact" aria-label="Cerrar aviso">×</button><h2 id="contact-title">Contacto próximamente</h2><p id="contact-message"></p></dialog>
  <button type="button" class="whatsapp-floating" data-contacto="whatsapp" aria-label="Consultas y pedidos por WhatsApp"><span data-whatsapp-icon></span><span class="whatsapp-floating-label">¿Te ayudamos?</span></button>
  <div id="cart-announcement" class="cart-announcement" role="status" aria-live="polite" aria-atomic="true"></div>

<?php include __DIR__ . "/includes/pie.php"; ?>
