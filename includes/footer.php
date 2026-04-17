<?php // footer ?>
<footer class="jc-footer mt-5">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-4">
        <div class="f-brand">
          <img src="<?= SITE_URL ?>/images/logo.jpg" alt="J&C Ramírez"
               onerror="this.src='<?= SITE_URL ?>/images/logo.jpg'">
          <span class="f-brand-name">J&C Ramírez</span>
        </div>
        <p style="font-size:.87rem;line-height:1.75;">
          Taller y Accesorios de Motos.<br>
          Tu confianza es nuestro motor. <i class="bi bi-heart-fill" style="color:var(--jc-rojo)"></i>
        </p>
      </div>
      <div class="col-md-4">
        <div class="f-title">Navegación</div>
        <ul>
          <li><a href="<?= SITE_URL ?>/index.php"><i class="bi bi-chevron-right me-1" style="font-size:.7rem;color:var(--jc-amarillo)"></i>Inicio</a></li>
          <li><a href="<?= SITE_URL ?>/tienda.php"><i class="bi bi-chevron-right me-1" style="font-size:.7rem;color:var(--jc-amarillo)"></i>Tienda</a></li>
          <li><a href="<?= SITE_URL ?>/reservacion.php"><i class="bi bi-chevron-right me-1" style="font-size:.7rem;color:var(--jc-amarillo)"></i>Reservar Taller</a></li>
          <li><a href="<?= SITE_URL ?>/cliente/perfil.php"><i class="bi bi-chevron-right me-1" style="font-size:.7rem;color:var(--jc-amarillo)"></i>Mi Perfil</a></li>
          <li><a href="<?= SITE_URL ?>/cliente/mis-pedidos.php"><i class="bi bi-chevron-right me-1" style="font-size:.7rem;color:var(--jc-amarillo)"></i>Mis Pedidos</a></li>
        </ul>
      </div>
      <div class="col-md-4">
        <div class="f-title">Contacto</div>
        <ul>
          <li><i class="bi bi-geo-alt me-2" style="color:var(--jc-amarillo)"></i>Santa Ana, El Salvador</li>
          <li><i class="bi bi-telephone me-2" style="color:var(--jc-amarillo)"></i>
              <a href="tel:+50360052272">6005-2272</a></li>
          <li><i class="bi bi-envelope me-2" style="color:var(--jc-amarillo)"></i>
              <a href="mailto:jctaller01@gmail.com">jctaller01@gmail.com</a></li>
          <li><i class="bi bi-clock me-2" style="color:var(--jc-amarillo)"></i>Lun–Sáb: 8am – 6pm</li>
          <li class="mt-2">
            <a href="https://wa.me/50360052272" target="_blank"
               class="btn btn-sm fw-bold px-3"
               style="background:#25D366;color:#fff;border-radius:20px;">
              <i class="bi bi-whatsapp me-1"></i>WhatsApp
            </a>
            <a href="https://maps.app.goo.gl/tSCfKdTo4fBFhwMm6" target="_blank"
               class="btn btn-sm fw-bold px-3 ms-1"
               style="background:var(--jc-rojo);color:#fff;border-radius:20px;">
              <i class="bi bi-geo-alt me-1"></i>Google Maps
            </a>
          </li>
        </ul>
      </div>
    </div>
    <div class="f-bottom">
      &copy; <?= date('Y') ?> J&C Ramírez — Taller y Accesorios de Motos. Todos los derechos reservados.
    </div>
  </div>
</footer>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="<?= SITE_URL ?>/js/carrito.js"></script>
</body>
</html>
