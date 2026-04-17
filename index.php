<?php
require_once 'includes/config.php';
define('CURRENT_PAGE', 'inicio');
$pageTitle = 'Inicio';
$db = getDB();
$productos = $db->query("SELECT * FROM productos WHERE activo=1 AND stock>0 ORDER BY RAND() LIMIT 4")->fetchAll();
?>
<?php include 'includes/header.php'; ?>

<!-- ════════ HERO ════════ -->
<section class="jc-hero py-5">
  <div class="pattern"></div>
  <div class="container position-relative py-3">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 order-2 order-lg-1">
        <h1 class="jc-hero-title mb-3">
          Taller &amp; Repuestos<br>
          <span class="accent">de Motos</span>
        </h1>
        <p class="jc-hero-sub mb-4">
          En J&amp;C Ramírez encontrás todo lo que necesitás para tu moto. Repuestos
          originales, accesorios y el mejor servicio técnico de la zona.
        </p>
        <div class="d-flex flex-wrap gap-3 mb-4">
          <a href="tienda.php" class="btn btn-jc btn-jc-red btn-lg">
            <i class="bi bi-shop me-2"></i>Ver Tienda
          </a>
          <a href="reservacion.php" class="btn btn-jc btn-jc-ghost btn-lg">
            <i class="bi bi-calendar-check me-2"></i>Reservar Taller
          </a>
        </div>
        <div class="d-flex gap-4">
          <div style="color:rgba(255,255,255,.75);font-size:.88rem;">
            <i class="bi bi-telephone-fill me-1" style="color:var(--jc-amarillo)"></i>
            <strong style="color:#fff;font-size:1rem;">6005-2272</strong>
          </div>
          <div style="color:rgba(255,255,255,.75);font-size:.88rem;">
            <i class="bi bi-clock-fill me-1" style="color:var(--jc-amarillo)"></i>
            Lun–Sáb 8am–6pm
          </div>
        </div>
      </div>
      <div class="col-lg-6 order-1 order-lg-2 text-center">
        <img src="images/logo.jpg" alt="J&C Ramírez" class="jc-hero-logo img-fluid"
             onerror="this.style.opacity='.5'"
             style="border-radius:50%;background:rgba(255,255,255,.06);border:5px solid rgba(255,255,255,.12);">
      </div>
    </div>
  </div>
</section>

<!-- ════════ QUIÉNES SOMOS ════════ -->
<section class="py-5" id="nosotros">
  <div class="container">
    <div class="text-center mb-4">
      <h2 class="section-title">Quiénes <span class="red">Somos</span></h2>
      <div class="jc-divider mx-auto"></div>
      <p class="text-muted">Tu taller de confianza en Santa Ana — calidad y honestidad ante todo</p>
    </div>
    <div class="row g-4">
      <?php
      $cards = [
        ['bi-tools',            'var(--jc-azul)', '#e8f0fe', 'Taller Especializado',
         'Mecánicos con experiencia y equipo de diagnóstico moderno para todo tipo de motos.'],
        ['bi-box-seam',         'var(--jc-rojo)', '#fdecea', 'Repuestos Originales',
         'Amplio inventario de repuestos y accesorios para las principales marcas del mercado.'],
        ['bi-tags-fill',        'var(--jc-amarillo)', '#fffbeb', 'Precios al Mayor',
         'Precios especiales al por mayor para talleres, negocios y clientes frecuentes.'],
        ['bi-calendar2-check',  '#7c3aed', '#f5f3ff', 'Citas Online',
         'Agendá tu cita en el taller desde la página, sin filas y en tu horario ideal.'],
      ];
      foreach ($cards as $c): ?>
      <div class="col-sm-6 col-lg-3">
        <div class="jc-info-card h-100">
          <div class="jc-icon-circle" style="background:<?= $c[2] ?>;color:<?= $c[1] ?>">
            <i class="bi <?= $c[0] ?>"></i>
          </div>
          <h5 style="font-weight:800;color:var(--jc-azul-dark);margin-bottom:.45rem;"><?= $c[3] ?></h5>
          <p class="text-muted mb-0" style="font-size:.87rem;line-height:1.65;"><?= $c[4] ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ════════ PRODUCTOS DESTACADOS ════════ -->
<?php if (!empty($productos)): ?>
<section class="py-5">
  <div class="container">
    <div class="text-center mb-4">
      <h2 class="section-title">Productos <span class="red">Destacados</span></h2>
      <div class="jc-divider mx-auto"></div>
      <p class="text-muted">Los más buscados de nuestra tienda</p>
    </div>
    <div class="row g-4">
      <?php foreach ($productos as $p): ?>
      <div class="col-sm-6 col-lg-3">
        <div class="jc-prod-card">
          <div class="jc-prod-img">
            <?php if ($p['foto']): ?>
              <img src="images/productos/<?= htmlspecialchars($p['foto']) ?>"
                   alt="<?= htmlspecialchars($p['nombre']) ?>">
            <?php else: ?>
              <i class="bi bi-gear-fill" style="font-size:3.5rem;color:var(--jc-azul);opacity:.2;"></i>
            <?php endif; ?>
            <span class="badge-cod position-absolute" style="top:10px;left:10px;">
              <?= htmlspecialchars($p['codigo']) ?>
            </span>
          </div>
          <div class="jc-prod-body">
            <div class="jc-prod-name"><?= htmlspecialchars($p['nombre']) ?></div>
            <div class="jc-prod-desc"><?= htmlspecialchars(substr($p['descripcion'],0,75)) ?>...</div>
            <div class="d-flex gap-1 flex-wrap mb-3">
              <span class="badge-det">Detalle $<?= number_format($p['precio_detalle'],2) ?></span>
              <span class="badge-may">Mayor $<?= number_format($p['precio_mayoreo'],2) ?></span>
            </div>
            <button class="btn btn-jc btn-jc-red w-100 btn-sm"
              onclick="agregarAlCarrito(<?= $p['id'] ?>,'<?= htmlspecialchars(addslashes($p['nombre'])) ?>',<?= $p['precio_detalle'] ?>,<?= $p['precio_mayoreo'] ?>,<?= $p['min_mayoreo'] ?>)">
              <i class="bi bi-cart-plus me-1"></i>Agregar al carrito
            </button>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-4">
      <a href="tienda.php" class="btn btn-jc btn-jc-blue btn-lg px-5">
        <i class="bi bi-shop me-2"></i>Ver toda la tienda
      </a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ════════ CONTACTO ════════ -->
<section class="py-5" id="contacto" style="background:var(--jc-gris);">
  <div class="container">
    <div class="text-center mb-4">
      <h2 class="section-title">Ubicación y <span class="red">Contacto</span></h2>
      <div class="jc-divider mx-auto"></div>
      <p class="text-muted">Visitanos o escribinos, con gusto te atendemos</p>
    </div>
    <div class="row g-4 align-items-start">
      <!-- Mapa Google Maps embed — ubicación real del taller -->
      <div class="col-lg-7">
        <div class="jc-gmaps-embed" style="height:360px;">
          <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3871.63651688239!2d-89.5619674!3d13.9802282!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8f62e9007edb87d9%3A0xbaaae549aa758576!2sTaller%20de%20motos%20J%26CRam%C3%ADrez!5e0!3m2!1ses-419!2sus!4v1775509073742!5m2!1ses-419!2sus"
            width="100%" height="360" style="border:0;display:block;" allowfullscreen=""
            loading="lazy" referrerpolicy="no-referrer-when-downgrade"
            title="Taller de motos J&C Ramírez"></iframe>
        </div>
        <p class="text-muted mt-2" style="font-size:.82rem;">
          <i class="bi bi-geo-alt-fill me-1" style="color:var(--jc-rojo)"></i>
          Taller de motos J&C Ramírez
          <a href="https://maps.app.goo.gl/tSCfKdTo4fBFhwMm6" target="_blank" style="color:var(--jc-azul);font-weight:700;margin-left:.35rem;">
            Abrir en Google Maps <i class="bi bi-box-arrow-up-right ms-1"></i>
          </a>
        </p>
      </div>

      <!-- Datos de contacto -->
      <div class="col-lg-5">
        <div class="jc-card p-4">
          <h5 style="font-weight:800;color:var(--jc-azul-dark);margin-bottom:1.25rem;">
            <i class="bi bi-headset me-2" style="color:var(--jc-azul)"></i>Contáctanos
          </h5>
          <div class="d-flex flex-column gap-3">
            <!-- Tel -->
            <div class="d-flex align-items-center gap-3 p-3 rounded-3" style="background:var(--jc-gris);">
              <div class="jc-contact-icon-box" style="background:var(--jc-azul);">
                <i class="bi bi-telephone-fill text-white"></i>
              </div>
              <div>
                <div style="font-size:.72rem;font-weight:800;text-transform:uppercase;color:var(--jc-muted);">Teléfono / WhatsApp</div>
                <a href="tel:+50360052272" style="color:var(--jc-azul-dark);font-weight:800;font-size:1.05rem;text-decoration:none;">6005-2272</a>
              </div>
            </div>
            <!-- Email -->
            <div class="d-flex align-items-center gap-3 p-3 rounded-3" style="background:var(--jc-gris);">
              <div class="jc-contact-icon-box" style="background:var(--jc-rojo);">
                <i class="bi bi-envelope-fill text-white"></i>
              </div>
              <div>
                <div style="font-size:.72rem;font-weight:800;text-transform:uppercase;color:var(--jc-muted);">Correo Electrónico</div>
                <a href="mailto:jctaller01@gmail.com" style="color:var(--jc-azul-dark);font-weight:700;text-decoration:none;">jctaller01@gmail.com</a>
              </div>
            </div>
            <!-- Horario -->
            <div class="d-flex align-items-center gap-3 p-3 rounded-3" style="background:var(--jc-gris);">
              <div class="jc-contact-icon-box" style="background:var(--jc-amarillo);">
                <i class="bi bi-clock-fill" style="color:var(--jc-azul-dark);"></i>
              </div>
              <div>
                <div style="font-size:.72rem;font-weight:800;text-transform:uppercase;color:var(--jc-muted);">Horario</div>
                <div style="color:var(--jc-azul-dark);font-weight:700;">Lun a Sáb: 8:00am – 6:00pm</div>
              </div>
            </div>
            <!-- Botones -->
            <a href="https://wa.me/50360052272?text=Hola!%20Vengo%20del%20sitio%20de%20J%26C%20Ram%C3%ADrez."
               target="_blank" class="btn w-100 fw-bold py-2"
               style="background:#25D366;color:#fff;border-radius:10px;font-size:.95rem;">
              <i class="bi bi-whatsapp me-2"></i>Escribinos por WhatsApp
            </a>
            <a href="reservacion.php" class="btn btn-jc btn-jc-blue w-100 py-2">
              <i class="bi bi-calendar-check me-2"></i>Reservar cita en el taller
            </a>
            <a href="https://maps.app.goo.gl/tSCfKdTo4fBFhwMm6" target="_blank"
               class="btn btn-jc btn-jc-red w-100 py-2">
              <i class="bi bi-geo-alt me-2"></i>Cómo llegar — Google Maps
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
