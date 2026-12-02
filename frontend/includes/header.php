<?php
// Encabezado de todas las páginas. Antes de incluirlo, cada página define:
//   $usuario (la cuenta que ingresó, o null), $pagina, $titulo y $scripts (sus archivos de JavaScript)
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
  <link rel="stylesheet" href="frontend/estilos.css?v=5">
  <script src="frontend/scripts/api.js?v=5" defer></script>
  <script src="frontend/scripts/cuenta.js?v=5" defer></script>
<?php foreach ($scripts as $script): ?>
  <script src="frontend/scripts/<?= $script ?>?v=5" defer></script>
<?php endforeach; ?>
</head>
<!-- data-csrf: código secreto de la sesión. api.js lo manda en cada pedido -->
<body data-csrf="<?= $_SESSION["csrf"] ?>">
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
<?php if ($usuario && $usuario["rol"] == "admin"): ?>
        <a href="admin">Panel</a><!-- solo lo ven los administradores -->
<?php endif; ?>
      </nav>
      <div class="header-actions">
<?php if ($usuario): ?>
        <!-- Tocando el nombre se abre Mi perfil (en el celular se ve solo el ícono) -->
        <a class="cart-trigger" href="perfil" aria-label="Ver mi perfil"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg><span class="cart-trigger-label">Hola, <?= htmlspecialchars(explode(" ", $usuario["nombre"])[0]) ?></span></a>
        <button type="button" class="cart-trigger" id="salir" aria-label="Salir de tu cuenta"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 4h5v16h-5M10 8l-4 4 4 4M6 12h10"/></svg><span class="cart-trigger-label">Salir</span></button>
<?php else: ?>
        <a class="cart-trigger" href="ingresar" aria-label="Ingresar a tu cuenta"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg><span class="cart-trigger-label">Ingresar</span></a>
<?php endif; ?>
<?php if ($pagina == "inicio"): ?>
        <button type="button" class="social-link social-instagram" data-contacto="instagram" aria-label="Instagram de Alomer"></button>
        <button type="button" class="cart-trigger" id="open-cart" aria-haspopup="dialog" aria-controls="cart-dialog"><span data-cart-icon></span><span class="cart-trigger-label">Carrito</span><span class="cart-badge" id="cart-count">0</span></button>
<?php endif; ?>
      </div>
    </div>
  </header>
