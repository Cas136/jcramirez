<?php $cur = basename($_SERVER['PHP_SELF']); ?>
<div class="jc-admin-sidebar">
  <div class="brand">
    <img src="<?= SITE_URL ?>/images/logo.jpg" alt="J&C" onerror="this.style.display='none'">
    <div>
      <div class="brand-name">J&C Ramírez</div>
      <div class="brand-sub">Panel Admin</div>
    </div>
  </div>
  <nav class="jc-admin-nav">
    <div class="jc-admin-nav-sec">Principal</div>
    <a href="index.php" class="<?= $cur==='index.php'?'active':'' ?>"><i class="bi bi-speedometer2"></i>Dashboard</a>
    <div class="jc-admin-nav-sec">Inventario</div>
    <a href="productos.php" class="<?= $cur==='productos.php'?'active':'' ?>"><i class="bi bi-boxes"></i>Productos</a>
    <a href="producto-nuevo.php" class="<?= $cur==='producto-nuevo.php'?'active':'' ?>"><i class="bi bi-plus-circle"></i>Agregar Producto</a>
    <a href="categorias.php" class="<?= $cur==='categorias.php'?'active':'' ?>"><i class="bi bi-tags"></i>Categorías</a>
    <div class="jc-admin-nav-sec">Ventas</div>
    <a href="pedidos.php" class="<?= in_array($cur,['pedidos.php','ver-pedido.php'])?'active':'' ?>"><i class="bi bi-cart-check"></i>Pedidos</a>
    <div class="jc-admin-nav-sec">Taller</div>
    <a href="reservaciones.php" class="<?= $cur==='reservaciones.php'?'active':'' ?>"><i class="bi bi-calendar-week"></i>Reservaciones</a>
    <div class="jc-admin-nav-sec">Sistema</div>
    <a href="<?= SITE_URL ?>/index.php" target="_blank"><i class="bi bi-globe2"></i>Ver Sitio Web</a>
    <a href="<?= SITE_URL ?>/logout.php"><i class="bi bi-box-arrow-right"></i>Cerrar Sesión</a>
  </nav>
</div>
