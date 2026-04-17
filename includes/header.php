<?php
if (!defined('CURRENT_PAGE')) define('CURRENT_PAGE', '');
$base = SITE_URL;
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle).' — ' : '' ?>J&C Ramírez</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Montserrat:wght@700;800;900&family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= $base ?>/css/style.css">
</head>
<body>

<nav class="jc-navbar navbar navbar-expand-lg">
  <div class="container-xxl">
    <a class="navbar-brand" href="<?= $base ?>/index.php">
      <img src="<?= $base ?>/images/logo.jpg" alt="J&C Ramírez" onerror="this.style.display='none'">
      <span>J&C <em>Ramírez</em></span>
    </a>
    <button class="navbar-toggler border-0 p-1" type="button" data-bs-toggle="collapse" data-bs-target="#jcNav">
      <i class="bi bi-list" style="color:#fff;font-size:1.5rem;"></i>
    </button>
    <div class="collapse navbar-collapse" id="jcNav">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
        <li class="nav-item">
          <a class="nav-link <?= CURRENT_PAGE==='inicio'?'active':'' ?>" href="<?= $base ?>/index.php">
            <i class="bi bi-house-door me-1"></i>Inicio
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= CURRENT_PAGE==='tienda'?'active':'' ?>" href="<?= $base ?>/tienda.php">
            <i class="bi bi-shop me-1"></i>Tienda
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= CURRENT_PAGE==='reservacion'?'active':'' ?>" href="<?= $base ?>/reservacion.php">
            <i class="bi bi-calendar-check me-1"></i>Reservar Taller
          </a>
        </li>

        <?php if (isLoggedIn()): ?>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle d-flex align-items-center gap-2 <?= in_array(CURRENT_PAGE,['perfil','mispedidos','misreservas'])?'active':'' ?>"
             href="#" role="button" data-bs-toggle="dropdown" data-bs-auto-close="true" aria-expanded="false">
            <span class="jc-avatar"><?= strtoupper(mb_substr($_SESSION['nombre'],0,1)) ?></span>
            <?= htmlspecialchars(explode(' ', trim($_SESSION['nombre']))[0]) ?>
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li>
              <a class="dropdown-item" href="<?= $base ?>/cliente/perfil.php">
                <i class="bi bi-person-circle"></i> Mi Perfil
              </a>
            </li>
            <li>
              <a class="dropdown-item" href="<?= $base ?>/cliente/mis-pedidos.php">
                <i class="bi bi-bag-check"></i> Mis Pedidos
              </a>
            </li>
            <li>
              <a class="dropdown-item" href="<?= $base ?>/cliente/mis-reservaciones.php">
                <i class="bi bi-calendar-week"></i> Mis Reservaciones
              </a>
            </li>
            <?php if (isAdmin()): ?>
            <li><hr class="dropdown-divider"></li>
            <li>
              <a class="dropdown-item" href="<?= $base ?>/admin/index.php" style="color:var(--jc-amarillo)">
                <i class="bi bi-gear-wide-connected"></i> Panel Admin
              </a>
            </li>
            <?php endif; ?>
            <li><hr class="dropdown-divider"></li>
            <li>
              <a class="dropdown-item danger" href="<?= $base ?>/logout.php">
                <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
              </a>
            </li>
          </ul>
        </li>

        <?php else: ?>
        <li class="nav-item">
          <a class="nav-link <?= CURRENT_PAGE==='login'?'active':'' ?>" href="<?= $base ?>/login.php">
            <i class="bi bi-person me-1"></i>Ingresar
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?= $base ?>/registro.php">
            <i class="bi bi-person-plus me-1"></i>Registrarse
          </a>
        </li>
        <?php endif; ?>

        <li class="nav-item ms-lg-2">
          <a class="nav-link btn-carrito px-3 py-2" href="#" onclick="toggleCarrito(event)" style="position:relative;">
            <i class="bi bi-cart3 me-1"></i>Carrito
            <span class="carrito-badge" id="carritoCount">0</span>
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div id="carritoOverlay" onclick="cerrarCarrito()"
     style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:1040;"></div>

<div id="carritoPanel" class="offcanvas offcanvas-end jc-offcanvas" style="width:400px;">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title"><i class="bi bi-cart3 me-2"></i>Mi Carrito</h5>
    <button type="button" class="btn-close btn-close-white" onclick="cerrarCarrito()"></button>
  </div>
  <div class="offcanvas-body d-flex flex-column p-3" style="background:var(--jc-gris);">
    <div id="carritoItems" style="flex:1;overflow-y:auto;"></div>
    <div class="pt-3 border-top bg-white rounded-3 p-3 mt-2">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <span class="jc-cart-total-label">Total</span>
        <span class="jc-cart-total-amount" id="carritoTotal">$0.00</span>
      </div>
      <a href="<?= $base ?>/checkout.php" class="btn btn-jc btn-jc-red w-100 py-2 fs-6">
        <i class="bi bi-credit-card me-2"></i>Proceder al Pago
      </a>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= $base ?>/js/carrito.js"></script>
