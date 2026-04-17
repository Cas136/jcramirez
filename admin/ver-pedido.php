<?php
require_once '../includes/config.php'; requireAdmin(); $db=getDB();
$id=(int)($_GET['id']??0);
$pedido=$db->prepare("SELECT * FROM pedidos WHERE id=?"); $pedido->execute([$id]); $pedido=$pedido->fetch();
if(!$pedido){header('Location: pedidos.php');exit;}
$items=$db->prepare("SELECT pi.*,p.nombre,p.codigo FROM pedido_items pi JOIN productos p ON pi.producto_id=p.id WHERE pi.pedido_id=?");
$items->execute([$id]); $items=$items->fetchAll();
?>
<!DOCTYPE html><html lang="es"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Pedido <?= htmlspecialchars($pedido['numero_ticket']) ?> — Admin J&C</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="<?= SITE_URL ?>/css/style.css">
<style>
.vp-ticket { max-width:680px; margin:0 auto; background:#fff; border-radius:18px; overflow:hidden; box-shadow:0 8px 40px rgba(15,36,96,.15); }
.vp-head { padding:1.75rem 2rem; text-align:center; color:#fff; }
.vp-head.pendiente  { background:linear-gradient(120deg,#92400e,#d97706); }
.vp-head.confirmado { background:linear-gradient(120deg,#065f46,#059669); }
.vp-head.entregado  { background:linear-gradient(120deg,#1e3a8a,#2563eb); }
.vp-head.cancelado  { background:linear-gradient(120deg,#7f1d1d,#dc2626); }
.vp-num { font-family:'Bebas Neue',cursive; font-size:1.6rem; letter-spacing:3px; color:#fff; margin:.4rem 0; }
.vp-date { font-size:.82rem; color:rgba(255,255,255,.6); }
.vp-section { padding:1.1rem 1.75rem; border-bottom:1px solid var(--jc-borde); }
.vp-section-title { font-size:.68rem; font-weight:800; text-transform:uppercase; letter-spacing:1.5px; color:#9ca3af; margin-bottom:.7rem; }
.vp-grid { display:grid; grid-template-columns:1fr 1fr; gap:.5rem; font-size:.88rem; }
.vp-grid .label { color:var(--jc-muted); font-size:.78rem; }
.vp-grid strong { color:var(--jc-azul-dark); }
.vp-product-row { display:grid; grid-template-columns:1fr auto auto auto; gap:.75rem; padding:9px 12px; font-size:.87rem; align-items:center; border-bottom:1px solid var(--jc-borde); }
.vp-product-row:last-child { border-bottom:none; }
.vp-product-head { background:var(--jc-azul-dark); color:#fff; font-size:.72rem; font-weight:700; text-transform:uppercase; letter-spacing:.3px; border-radius:6px 6px 0 0; }
.vp-total { background:linear-gradient(135deg,var(--jc-azul-dark),var(--jc-azul)); padding:1.1rem 1.75rem; display:flex; justify-content:space-between; align-items:center; }
</style>
</head><body>
<div class="d-flex">
  <?php include 'sidebar.php'; ?>
  <div class="jc-admin-content">
    <div class="jc-admin-topbar">
      <span class="jc-admin-title"><i class="bi bi-receipt me-2"></i>Detalle de Pedido</span>
      <div class="d-flex gap-2 no-print">
        <button onclick="window.print()" class="btn btn-jc btn-jc-blue btn-sm"><i class="bi bi-printer me-1"></i>Imprimir</button>
        <a href="<?= SITE_URL ?>/ticket.php?id=<?= $pedido['id'] ?>" target="_blank" class="btn btn-sm" style="background:#f0fdf4;color:#166534;border:1.5px solid #86efac;font-weight:700;border-radius:8px;"><i class="bi bi-eye me-1"></i>Ver Ticket Cliente</a>
        <a href="pedidos.php" class="btn btn-sm" style="background:#f3f4f6;color:#374151;border:none;font-weight:600;"><i class="bi bi-arrow-left me-1"></i>Volver</a>
      </div>
    </div>
    <div class="jc-admin-main">
      <div class="vp-ticket">

        <!-- CABECERA -->
        <div class="vp-head <?= $pedido['estado'] ?>">
          <div style="font-size:.72rem;letter-spacing:2px;text-transform:uppercase;color:rgba(255,255,255,.55);margin-bottom:.3rem;">J&C Ramírez — Panel Admin</div>
          <div style="font-size:1.2rem;font-weight:800;font-family:'Montserrat',sans-serif;">DETALLE DE PEDIDO</div>
          <div class="vp-num"><?= htmlspecialchars($pedido['numero_ticket']) ?></div>
          <div class="vp-date"><i class="bi bi-calendar3 me-1"></i><?= date('d/m/Y H:i',strtotime($pedido['creado_en'])) ?></div>
          <div class="mt-2 d-flex gap-2 justify-content-center flex-wrap">
            <span class="badge rounded-pill px-3 est-<?= $pedido['estado'] ?>" style="font-size:.78rem;"><?= strtoupper($pedido['estado']) ?></span>
            <span class="badge rounded-pill px-3" style="font-size:.78rem;<?= $pedido['tipo_venta']==='mayoreo'?'background:#fdecea;color:var(--jc-rojo);':'background:#e8f0fe;color:var(--jc-azul);' ?>">
              <?= strtoupper($pedido['tipo_venta']) ?>
            </span>
          </div>
        </div>

        <!-- CLIENTE -->
        <div class="vp-section">
          <div class="vp-section-title"><i class="bi bi-person-fill me-1"></i>Datos del Cliente</div>
          <div class="vp-grid">
            <div><div class="label">Nombre</div><strong><?= htmlspecialchars($pedido['nombre_cliente']) ?></strong></div>
            <div><div class="label">DUI</div><strong><?= htmlspecialchars($pedido['dui_cliente']) ?></strong></div>
            <div><div class="label">Teléfono</div><strong><a href="tel:<?= $pedido['telefono_cliente'] ?>" style="color:var(--jc-azul);text-decoration:none;"><?= htmlspecialchars($pedido['telefono_cliente']) ?></a></strong></div>
          </div>
          <?php if($pedido['estado']==='cancelado'&&$pedido['motivo_cancelacion']): ?>
          <div class="jc-alert jc-alert-err mt-2" style="font-size:.83rem;">
            <i class="bi bi-chat-text-fill"></i>
            <div><strong>Motivo de cancelación<?= $pedido['cancelado_por']==='admin'?' (taller)':' (cliente)' ?>:</strong> <?= htmlspecialchars($pedido['motivo_cancelacion']) ?></div>
          </div>
          <?php endif; ?>
        </div>

        <!-- PRODUCTOS -->
        <div class="vp-section" style="padding-bottom:0;">
          <div class="vp-section-title" style="padding:0 0 .5rem;"><i class="bi bi-box-seam me-1"></i>Productos</div>
          <div class="vp-product-row vp-product-head" style="border-radius:8px 8px 0 0;">
            <span>Producto</span><span style="text-align:center;">Cant.</span><span style="text-align:right;">P. Unit.</span><span style="text-align:right;">Subtotal</span>
          </div>
          <?php foreach($items as $i=>$it): ?>
          <div class="vp-product-row" style="background:<?= $i%2===0?'#fff':'#f8faff' ?>;">
            <div>
              <div style="font-weight:600;color:var(--jc-azul-dark);"><?= htmlspecialchars($it['nombre']) ?></div>
              <div style="font-size:.72rem;color:#9ca3af;"><?= htmlspecialchars($it['codigo']) ?></div>
            </div>
            <span style="text-align:center;font-weight:700;"><?= $it['cantidad'] ?></span>
            <span style="text-align:right;color:var(--jc-muted);">$<?= number_format($it['precio_unitario'],2) ?></span>
            <span style="text-align:right;font-weight:800;color:var(--jc-azul-dark);">$<?= number_format($it['subtotal'],2) ?></span>
          </div>
          <?php endforeach; ?>
        </div>

        <!-- TOTAL -->
        <div class="vp-total">
          <div>
            <div style="font-size:.72rem;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:rgba(255,255,255,.55);">Total del Pedido</div>
            <div style="font-size:.8rem;color:rgba(255,255,255,.5);margin-top:2px;"><?= count($items) ?> producto<?= count($items)!=1?'s':'' ?> · <?= strtoupper($pedido['tipo_venta']) ?></div>
          </div>
          <div style="font-family:'Montserrat',sans-serif;font-weight:900;font-size:2.2rem;color:var(--jc-amarillo);line-height:1;">$<?= number_format($pedido['total'],2) ?></div>
        </div>

        <!-- FOOTER INFO -->
        <div class="text-center py-3" style="font-size:.78rem;color:#9ca3af;">
          <i class="bi bi-telephone me-1"></i>6005-2272 &nbsp;|&nbsp; <i class="bi bi-envelope me-1"></i>jctaller01@gmail.com
        </div>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
