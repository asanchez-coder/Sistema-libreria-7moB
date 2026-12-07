<?php
// Encabezado de todas las páginas. Antes de incluirlo, cada página define $pagina, $titulo y $scripts.
// Este archivo NO habla con el backend: cuenta.js le pregunta a la API quién ingresó y muestra lo que corresponde.
$tienda = $pagina == "inicio" ? "" : "inicio";   // en la tienda, el menú solo baja hasta la sección
?>
<!DOCTYPE html>
<html lang="es-AR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#f8f9f6">
  <meta name="description" content="Explorá el catálogo de Alomer: juegos de mesa, juguetes, cuadernos, carpetas y útiles escolares. Armá tu carrito y consultá tu pedido.">
  <title><?= $titulo ?></title>
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%23e95336'/%3E%3Ctext x='16' y='25' text-anchor='middle' fill='white' font-size='30' font-family='Georgia'%3Ea%3C/text%3E%3C/svg%3E">
  <link rel="stylesheet" href="frontend/estilos.css?v=7">
  <script src="frontend/scripts/api.js?v=7" defer></script>
  <script src="frontend/scripts/cuenta.js?v=7" defer></script>
<?php foreach ($scripts as $script): ?>
  <script src="frontend/scripts/<?= $script ?>?v=7" defer></script>
<?php endforeach; ?>
</head>
<body data-pagina="<?= $pagina ?>">
  <a class="skip-link" href="#contenido">Ir al contenido</a>
  <div class="sample-banner">Catálogo de muestra <span aria-hidden="true">·</span> Imágenes y precios ilustrativos</div>
  <header class="site-header">
    <div class="container header-inner">
      <a class="brand" href="<?= $tienda ?>#inicio" aria-label="Alomer, inicio">
        <span class="brand-name" data-store-name>Alomer<span class="brand-dot">.</span></span>
        <span class="brand-subtitle">JUGUETERÍA & LIBRERÍA</span>
      </a>
      <nav class="main-nav" aria-label="Navegación principal">
        <a href="<?= $tienda ?>#jugueteria">Juguetería</a>
        <a href="<?= $tienda ?>#libreria">Librería</a>
        <a href="admin" data-solo-admin hidden>Panel</a><!-- solo lo ven los administradores -->
      </nav>
      <div class="header-actions">
        <!-- Con cuenta: el nombre (abre Mi perfil) y Salir. Sin cuenta: Ingresar. Lo decide cuenta.js -->
        <a class="cart-trigger" href="perfil" data-con-cuenta hidden aria-label="Ver mi perfil"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg><span class="cart-trigger-label" data-saludo>Hola</span></a>
        <button type="button" class="cart-trigger" id="salir" data-con-cuenta hidden aria-label="Salir de tu cuenta"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 4h5v16h-5M10 8l-4 4 4 4M6 12h10"/></svg><span class="cart-trigger-label">Salir</span></button>
        <a class="cart-trigger" href="ingresar" data-sin-cuenta aria-label="Ingresar a tu cuenta"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg><span class="cart-trigger-label">Ingresar</span></a>
<?php if ($pagina == "inicio"): ?>
        <button type="button" class="social-link social-instagram" data-contacto="instagram" aria-label="Instagram de Alomer"></button>
        <button type="button" class="cart-trigger" id="open-cart" aria-haspopup="dialog" aria-controls="cart-dialog"><span data-cart-icon></span><span class="cart-trigger-label">Carrito</span><span class="cart-badge" id="cart-count">0</span></button>
<?php endif; ?>
      </div>
    </div>
  </header>
