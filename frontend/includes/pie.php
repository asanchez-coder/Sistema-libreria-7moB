  <footer class="site-footer">
    <div class="container footer-inner">
      <div>
        <a class="brand footer-brand" href="<?= $tienda ?>#inicio"><span class="brand-name" data-store-name>Alomer<span class="brand-dot">.</span></span><span class="brand-subtitle">JUGUETERÍA & LIBRERÍA</span></a>
        <p>Un lugar para jugar, aprender y crear.</p>
<?php if ($pagina == "inicio"): ?>
        <div class="footer-socials"><button type="button" class="social-link" data-contacto="whatsapp" aria-label="Consultar por WhatsApp"></button><button type="button" class="social-link social-instagram" data-contacto="instagram" aria-label="Instagram de Alomer"></button></div>
<?php endif; ?>
      </div>
      <nav aria-label="Navegación del pie"><a href="<?= $tienda ?>#jugueteria">Juguetería</a><a href="<?= $tienda ?>#libreria">Librería</a><a href="<?= $tienda ?>#inicio">Volver al inicio</a></nav>
    </div>
    <div class="container footer-bottom"><span>© <span id="current-year"><?= date("Y") ?></span> <span data-store-title>Alomer</span></span><span class="sample-footer">Productos y precios de ejemplo. No representan el stock del negocio.</span></div>
  </footer>
</body>
</html>
