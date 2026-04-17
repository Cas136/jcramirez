<?php
require_once 'includes/config.php'; $pageTitle='Ticket de Compra'; $db=getDB();
$id=isset($_GET['id'])?(int)$_GET['id']:0;
$pedido=$db->prepare("SELECT * FROM pedidos WHERE id=?"); $pedido->execute([$id]); $pedido=$pedido->fetch();
if(!$pedido){header('Location:'.SITE_URL.'/index.php');exit;}
$items=$db->prepare("SELECT pi.*,p.nombre,p.codigo FROM pedido_items pi JOIN productos p ON pi.producto_id=p.id WHERE pi.pedido_id=?"); $items->execute([$id]); $items=$items->fetchAll();
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Ticket <?= htmlspecialchars($pedido['numero_ticket']) ?> — J&C Ramírez</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="<?= SITE_URL ?>/css/style.css">
</head><body style="background:var(--jc-gris-bg);padding:2rem;">
<div style="max-width:660px;margin:0 auto;">
  <div class="d-flex gap-2 mb-3 no-print">
    <button onclick="window.print()" class="btn btn-jc-azul"><i class="bi bi-printer me-2"></i>Imprimir</button>
    <a href="tienda.php" class="btn btn-jc-primary"><i class="bi bi-shop me-2"></i>Seguir Comprando</a>
    <a href="cliente/mis-pedidos.php" class="btn" style="background:#f3f4f6;color:#374151;"><i class="bi bi-bag-check me-2"></i>Mis Pedidos</a>
  </div>
  <div class="ticket-box">
    <div class="ticket-head">
      <img src="<?= SITE_URL ?>/images/logo.jpg" onerror="this.src=SITE_URL.'/images/logo.jpg'" style="width:60px;height:60px;border-radius:50%;border:2px solid rgba(255,255,255,.3);margin-bottom:.75rem;" alt="J&C Ramírez">
      <div style="font-size:.78rem;color:rgba(255,255,255,.55);letter-spacing:2px;text-transform:uppercase;">J&amp;C Ramírez — Taller y Accesorios</div>
      <h3 style="font-family:'Montserrat',sans-serif;font-weight:900;margin:.5rem 0 .25rem;">TICKET DE COMPRA</h3>
      <div class="ticket-num"><?= htmlspecialchars($pedido['numero_ticket']) ?></div>
      <div style="font-size:.82rem;color:rgba(255,255,255,.55);margin-top:.3rem;"><i class="bi bi-calendar3 me-1"></i><?= date('d/m/Y H:i',strtotime($pedido['creado_en'])) ?></div>
      <div class="mt-2">
        <span class="badge badge-<?= $pedido['estado'] ?> rounded-pill px-3 me-1"><?= strtoupper($pedido['estado']) ?></span>
        <span class="badge <?= $pedido['tipo_venta']==='mayoreo'?'badge-cancelado':'badge-entregado' ?> rounded-pill"><?= strtoupper($pedido['tipo_venta']) ?></span>
      </div>
    </div>
    <div style="background:#f8faff;padding:1.25rem 1.75rem;">
      <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#9ca3af;margin-bottom:.6rem;">Datos del Cliente</div>
      <div class="row g-2" style="font-size:.88rem;">
        <div class="col-6"><span class="text-muted">Nombre:</span><br><strong><?= htmlspecialchars($pedido['nombre_cliente']) ?></strong></div>
        <div class="col-6"><span class="text-muted">DUI:</span><br><strong><?= htmlspecialchars($pedido['dui_cliente']) ?></strong></div>
        <div class="col-6"><span class="text-muted">Teléfono:</span><br><strong><?= htmlspecialchars($pedido['telefono_cliente']) ?></strong></div>
      </div>
    </div>
    <div class="ticket-body">
      <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#9ca3af;margin-bottom:.75rem;">Productos</div>
      <div style="background:var(--jc-azul-dark);color:#fff;display:grid;grid-template-columns:1fr auto auto auto;gap:.75rem;padding:8px 12px;border-radius:6px 6px 0 0;font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.3px;">
        <span>Producto</span><span>Cant.</span><span>P.Unit.</span><span>Total</span>
      </div>
      <?php foreach($items as $i=>$it): ?>
      <div style="display:grid;grid-template-columns:1fr auto auto auto;gap:.75rem;padding:9px 12px;background:<?= $i%2===0?'#fff':'#f8faff' ?>;font-size:.88rem;align-items:center;border-bottom:1px solid #e5e7eb;">
        <div><div style="font-weight:600;"><?= htmlspecialchars($it['nombre']) ?></div><div style="font-size:.72rem;color:#9ca3af;"><?= htmlspecialchars($it['codigo']) ?></div></div>
        <span class="text-center fw-bold"><?= $it['cantidad'] ?></span>
        <span class="text-end">$<?= number_format($it['precio_unitario'],2) ?></span>
        <span class="text-end fw-bold" style="color:var(--jc-azul-dark);">$<?= number_format($it['subtotal'],2) ?></span>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="ticket-total-bar">
      <span style="font-family:'Montserrat',sans-serif;font-weight:800;font-size:1rem;text-transform:uppercase;letter-spacing:1px;">Total a Pagar</span>
      <span style="font-family:'Montserrat',sans-serif;font-weight:900;font-size:1.8rem;color:var(--jc-amarillo);">$<?= number_format($pedido['total'],2) ?></span>
    </div>
    <div class="text-center py-3" style="font-size:.8rem;color:#9ca3af;">
      <p class="mb-1"><i class="bi bi-telephone me-1"></i>6005-2272 &nbsp;|&nbsp; <i class="bi bi-envelope me-1"></i>jctaller01@gmail.com</p>
      <p class="mb-0">¡Gracias por tu compra en J&amp;C Ramírez! <i class="bi bi-heart-fill" style="color:var(--jc-rojo)"></i></p>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= SITE_URL ?>/js/carrito.js"></script>
<script>limpiarCarrito();</script>
</body></html>
