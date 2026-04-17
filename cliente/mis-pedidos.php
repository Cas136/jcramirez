<?php
require_once '../includes/config.php';
requireLogin(); define('CURRENT_PAGE','mispedidos'); $pageTitle='Mis Pedidos';
$db=getDB();
if($_SERVER['REQUEST_METHOD']==='POST'&&($_POST['action']??'')==='cancelar'){
  $pid=(int)$_POST['pedido_id']; $motivo=trim($_POST['motivo']??'Sin motivo especificado');
  $c=$db->prepare("SELECT id,estado FROM pedidos WHERE id=? AND usuario_id=?"); $c->execute([$pid,$_SESSION['usuario_id']]); $ped=$c->fetch();
  if($ped&&$ped['estado']==='pendiente'){
    $items=$db->prepare("SELECT producto_id,cantidad FROM pedido_items WHERE pedido_id=?"); $items->execute([$pid]);
    foreach($items->fetchAll() as $item){ $db->prepare("UPDATE productos SET stock=stock+? WHERE id=?")->execute([$item['cantidad'],$item['producto_id']]); }
    $db->prepare("UPDATE pedidos SET estado='cancelado',motivo_cancelacion=?,cancelado_por='cliente' WHERE id=?")->execute([$motivo,$pid]);
  }
  header('Location: mis-pedidos.php?ok=1'); exit;
}
$q=trim($_GET['q']??'');
$mes=trim($_GET['mes']??'');
$where=['usuario_id=?'];
$params=[$_SESSION['usuario_id']];
if($q!==''){
  $qLike="%$q%";
  $where[]="(numero_ticket LIKE ? OR nombre_cliente LIKE ? OR dui_cliente LIKE ? OR telefono_cliente LIKE ? OR DATE(creado_en)=? )";
  array_push($params,$qLike,$qLike,$qLike,$qLike,$q);
}
if(preg_match('/^\d{4}-\d{2}$/',$mes)){
  $where[]="DATE_FORMAT(creado_en,'%Y-%m')=?";
  $params[]=$mes;
}
$sql="SELECT * FROM pedidos WHERE ".implode(' AND ',$where)." ORDER BY creado_en DESC";
$pedidos=$db->prepare($sql);
$pedidos->execute($params);
$pedidos=$pedidos->fetchAll();
?>
<?php include '../includes/header.php'; ?>

<style>
/* ══════════════════════════════════════════════════
   MIS PEDIDOS — Diseño Premium de Tickets
══════════════════════════════════════════════════ */
.mp-hero {
  background: linear-gradient(135deg, var(--jc-azul-dark) 0%, var(--jc-azul) 60%, var(--jc-azul-light) 100%);
  padding: 3rem 1.5rem 5rem;
  text-align: center;
  position: relative;
  overflow: hidden;
}
.mp-hero::before {
  content: '';
  position: absolute; inset: 0;
  background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
}
.mp-hero-title { font-family:'Montserrat',sans-serif; font-weight:900; font-size:2.2rem; color:#fff; margin:0 0 .4rem; position:relative; }
.mp-hero-title .accent { color:var(--jc-amarillo); }
.mp-hero-sub { color:rgba(255,255,255,.65); font-size:.95rem; position:relative; }
.mp-hero-badge {
  display:inline-flex; align-items:center; gap:6px;
  background:rgba(255,255,255,.12); border:1px solid rgba(255,255,255,.2);
  color:rgba(255,255,255,.85); border-radius:30px; padding:4px 14px;
  font-size:.78rem; font-weight:700; text-transform:uppercase; letter-spacing:1px;
  margin-bottom:1rem; position:relative;
}
.mp-wrap { max-width:900px; margin:-3.5rem auto 3rem; padding:0 1rem; position:relative; z-index:2; }

/* Guía de estados */
.mp-guide { background:#fff; border-radius:20px; box-shadow:0 8px 40px rgba(15,36,96,.12); padding:1.5rem; margin-bottom:1.75rem; }
.mp-guide-title { font-family:'Montserrat',sans-serif; font-weight:800; font-size:.92rem; color:var(--jc-azul-dark); text-transform:uppercase; letter-spacing:1px; margin-bottom:1rem; display:flex; align-items:center; gap:8px; }
.mp-state-step { border-radius:14px; padding:1rem 1rem 1rem 1.1rem; height:100%; display:flex; gap:12px; align-items:flex-start; border:1.5px solid transparent; transition:transform .2s; }
.mp-state-step:hover { transform:translateY(-2px); }
.mp-state-step.pendiente  { background:#fffbeb; border-color:#fde68a; }
.mp-state-step.confirmado { background:#f0fdf4; border-color:#bbf7d0; }
.mp-state-step.entregado  { background:#eff6ff; border-color:#bfdbfe; }
.mp-state-step.cancelado  { background:#fef2f2; border-color:#fecaca; }
.mp-state-icon  { font-size:1.6rem; flex-shrink:0; line-height:1; }
.mp-state-label { font-weight:800; font-family:'Montserrat',sans-serif; font-size:.78rem; text-transform:uppercase; margin-bottom:.25rem; }
.mp-state-desc  { font-size:.78rem; line-height:1.55; margin:0; }
.pendiente .mp-state-label  { color:#92400e; } .pendiente .mp-state-desc  { color:#78350f; }
.confirmado .mp-state-label { color:#166534; } .confirmado .mp-state-desc { color:#15803d; }
.entregado .mp-state-label  { color:#1e40af; } .entregado .mp-state-desc  { color:#1d4ed8; }
.cancelado .mp-state-label  { color:#991b1b; } .cancelado .mp-state-desc  { color:#b91c1c; }

/* ─── TICKET CARD ─── */
.ticket-card { background:#fff; border-radius:22px; box-shadow:0 8px 40px rgba(15,36,96,.13); overflow:hidden; transition:transform .25s, box-shadow .25s; position:relative; }
.ticket-card:hover { transform:translateY(-4px); box-shadow:0 16px 50px rgba(15,36,96,.18); }

.tc-head { display:flex; justify-content:space-between; align-items:center; padding:1.1rem 1.5rem; position:relative; overflow:hidden; }
.tc-head::after { content:''; position:absolute; right:-30px; top:-30px; width:140px; height:140px; border-radius:50%; background:rgba(255,255,255,.08); }
.tc-head.pendiente  { background:linear-gradient(120deg,#92400e,#d97706); }
.tc-head.confirmado { background:linear-gradient(120deg,#065f46,#059669); }
.tc-head.entregado  { background:linear-gradient(120deg,#1e3a8a,#2563eb); }
.tc-head.cancelado  { background:linear-gradient(120deg,#7f1d1d,#dc2626); }

.tc-ticket-num { font-family:'Montserrat',sans-serif; font-weight:900; font-size:1.05rem; color:#fff; letter-spacing:.5px; }
.tc-date { color:rgba(255,255,255,.65); font-size:.78rem; margin-top:2px; display:flex; align-items:center; gap:5px; }
.tc-estado-pill { display:inline-flex; align-items:center; gap:6px; border-radius:30px; padding:6px 14px; font-size:.75rem; font-weight:800; text-transform:uppercase; letter-spacing:.5px; background:rgba(255,255,255,.18); border:1.5px solid rgba(255,255,255,.3); color:#fff; white-space:nowrap; }
.tc-estado-dot { width:8px; height:8px; border-radius:50%; background:#fff; display:inline-block; animation:pulse-dot 1.5s infinite; }
@keyframes pulse-dot { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:.5;transform:scale(.7)} }

/* zona dashed */
.tc-tear-wrap { display:flex; align-items:center; padding:.55rem 1.4rem; background:#fff; overflow:hidden; }
.tc-tear-circle { width:22px; height:22px; border-radius:50%; background:var(--jc-gris); border:1.5px solid #e2e6f0; flex-shrink:0; }
.tc-dash { flex:1; border-top:2.5px dashed #e2e6f0; margin:0 .5rem; }
.tc-tear-label { font-size:.65rem; font-weight:800; text-transform:uppercase; letter-spacing:2px; color:#c8cfe0; background:#fff; padding:0 .6rem; white-space:nowrap; }

/* cuerpo */
.tc-body { padding:1.25rem 1.5rem; }
.tc-total-badge { background:linear-gradient(135deg,var(--jc-azul-dark),var(--jc-azul)); border-radius:14px; padding:.85rem 1.2rem; display:flex; align-items:center; justify-content:space-between; margin-bottom:1.1rem; }
.tc-total-label { font-size:.72rem; font-weight:800; text-transform:uppercase; letter-spacing:1px; color:rgba(255,255,255,.65); }
.tc-total-amount { font-family:'Montserrat',sans-serif; font-weight:900; font-size:1.85rem; color:var(--jc-amarillo); line-height:1; }
.tc-tipo-badge { display:inline-flex; align-items:center; gap:5px; border-radius:20px; padding:4px 12px; font-size:.7rem; font-weight:800; text-transform:uppercase; letter-spacing:.3px; margin-top:4px; }
.tc-tipo-badge.detalle { background:rgba(255,255,255,.15); color:rgba(255,255,255,.8); }
.tc-tipo-badge.mayoreo { background:var(--jc-amarillo); color:var(--jc-azul-dark); }

.tc-products-title { font-size:.7rem; font-weight:800; text-transform:uppercase; letter-spacing:1.5px; color:#9ca3af; margin-bottom:.7rem; display:flex; align-items:center; gap:6px; }
.tc-products-title::after { content:''; flex:1; height:1px; background:#e5e7eb; }
.tc-product-row { display:flex; justify-content:space-between; align-items:center; padding:8px 0; border-bottom:1px dashed #e5e7eb; font-size:.87rem; gap:12px; }
.tc-product-row:last-child { border-bottom:none; }
.tc-prod-name-wrap { flex:1; min-width:0; }
.tc-prod-name { font-weight:700; color:var(--jc-azul-dark); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.tc-prod-qty { display:inline-block; background:var(--jc-gris); border-radius:20px; padding:1px 9px; font-size:.72rem; font-weight:700; color:var(--jc-muted); border:1px solid #e2e6f0; }
.tc-prod-price { font-weight:800; color:var(--jc-azul-dark); white-space:nowrap; }

.tc-footer { padding:1rem 1.5rem; background:#f8faff; border-top:1px solid #e8edf8; display:flex; align-items:center; justify-content:space-between; gap:.75rem; flex-wrap:wrap; }
.tc-alert-confirmed { margin:0 1.5rem 1rem; background:linear-gradient(120deg,#ecfdf5,#d1fae5); border:1.5px solid #6ee7b7; border-radius:14px; padding:.9rem 1rem; display:flex; gap:10px; align-items:flex-start; }
.tc-alert-icon { width:36px; height:36px; border-radius:50%; background:#059669; color:#fff; display:flex; align-items:center; justify-content:center; font-size:1rem; flex-shrink:0; }
.tc-alert-confirmed strong { color:#065f46; display:block; margin-bottom:2px; font-size:.88rem; }
.tc-alert-confirmed span { color:#047857; font-size:.8rem; }
.tc-cancel-reason { margin:0 1.5rem 1rem; background:#fef2f2; border:1.5px solid #fca5a5; border-radius:14px; padding:.8rem 1rem; font-size:.83rem; color:#991b1b; display:flex; gap:8px; align-items:flex-start; }
.tc-cancel-form { margin:0 1.5rem 1rem; background:#fef2f2; border:1.5px solid #fca5a5; border-radius:14px; padding:1rem; display:none; }
.tc-cancel-form .q { font-size:.84rem; color:#991b1b; font-weight:700; margin-bottom:.6rem; }

.mp-empty { background:#fff; border-radius:22px; box-shadow:0 8px 40px rgba(15,36,96,.09); padding:4rem 2rem; text-align:center; }
.mp-alert-ok { background:linear-gradient(120deg,#f0fdf4,#dcfce7); border:1.5px solid #86efac; border-radius:14px; padding:.9rem 1.25rem; color:#166534; font-weight:700; display:flex; align-items:center; gap:10px; margin-bottom:1.25rem; font-size:.9rem; }
</style>

<!-- HERO -->
<div class="mp-hero">
  <div class="mp-hero-badge"><i class="bi bi-bag-check-fill"></i> Historial de Compras</div>
  <h1 class="mp-hero-title">Mis <span class="accent">Pedidos</span></h1>
  <p class="mp-hero-sub"><?= htmlspecialchars($_SESSION['nombre']) ?> · <?= count($pedidos) ?> pedido<?= count($pedidos)!==1?'s':'' ?> registrado<?= count($pedidos)!==1?'s':'' ?></p>
</div>

<div class="mp-wrap">
  <div class="mb-4">
    <form method="GET" class="row g-2 align-items-center">
      <div class="col-sm-6 col-md-5">
        <div class="input-group input-group-sm">
          <span class="input-group-text"><i class="bi bi-search"></i></span>
          <input type="search" name="q" class="form-control" placeholder="Buscar..." value="<?= htmlspecialchars($q) ?>">
        </div>
      </div>
      <div class="col-sm-4 col-md-3">
        <input type="month" name="mes" class="form-control form-control-sm" value="<?= htmlspecialchars($mes) ?>">
      </div>
      <div class="col-auto">
        <button class="btn btn-jc btn-jc-blue btn-sm">Buscar</button>
      </div>
      <div class="col-auto">
        <a href="mis-pedidos.php" class="btn btn-outline-secondary btn-sm">Limpiar</a>
      </div>
    </form>
  </div>

  <?php if(isset($_GET['ok'])): ?>
  <div class="mp-alert-ok">
    <i class="bi bi-check-circle-fill" style="font-size:1.2rem;"></i>
    Tu pedido fue cancelado correctamente y el stock fue liberado.
  </div>
  <?php endif; ?>

  <!-- GUÍA -->
  <div class="mp-guide">
    <div class="mp-guide-title"><i class="bi bi-info-circle-fill" style="color:var(--jc-azul);font-size:1rem;"></i> ¿Cómo funciona tu pedido?</div>
    <div class="row g-2">
      <div class="col-6 col-lg-3"><div class="mp-state-step pendiente"><div class="mp-state-icon">⏳</div><div><div class="mp-state-label">1. Pendiente</div><p class="mp-state-desc">Lo estamos revisando. <strong>Podés cancelarlo</strong> en este estado.</p></div></div></div>
      <div class="col-6 col-lg-3"><div class="mp-state-step confirmado"><div class="mp-state-icon">✅</div><div><div class="mp-state-label">2. Confirmado</div><p class="mp-state-desc">¡Listo! Tenés <strong>24 horas</strong> para retirarlo.</p></div></div></div>
      <div class="col-6 col-lg-3"><div class="mp-state-step entregado"><div class="mp-state-icon">🏍️</div><div><div class="mp-state-label">3. Entregado</div><p class="mp-state-desc">¡Completado! Gracias por tu compra.</p></div></div></div>
      <div class="col-6 col-lg-3"><div class="mp-state-step cancelado"><div class="mp-state-icon">❌</div><div><div class="mp-state-label">Cancelado</div><p class="mp-state-desc">Stock liberado automáticamente.</p></div></div></div>
    </div>
    <div style="margin-top:.85rem;background:#f0f5ff;border-radius:10px;padding:.7rem 1rem;font-size:.82rem;color:var(--jc-azul-dark);display:flex;align-items:center;gap:8px;">
      <i class="bi bi-telephone-fill" style="color:var(--jc-azul);"></i>
      ¿Preguntas? <strong><a href="tel:+50360052272" style="color:var(--jc-azul);">6005-2272</a></strong> · <strong><a href="mailto:jctaller01@gmail.com" style="color:var(--jc-azul);">jctaller01@gmail.com</a></strong>
    </div>
  </div>

  <!-- LISTA DE PEDIDOS -->
  <?php if(empty($pedidos)): ?>
  <div class="mp-empty">
    <i class="bi bi-bag-x" style="font-size:4.5rem;color:#d1d5db;"></i>
    <h5 class="mt-3" style="color:#6b7280;font-family:'Montserrat',sans-serif;font-weight:800;">Aún no realizaste pedidos</h5>
    <p class="text-muted" style="font-size:.9rem;">¡Explorá la tienda y encontrá lo que necesitás!</p>
    <a href="../tienda.php" class="btn btn-jc btn-jc-blue mt-2"><i class="bi bi-shop me-2"></i>Ir a la Tienda</a>
  </div>
  <?php else: ?>
  <div class="d-flex flex-column gap-4">
    <?php foreach($pedidos as $p):
      $items=$db->prepare("SELECT pi.*,pr.nombre FROM pedido_items pi JOIN productos pr ON pi.producto_id=pr.id WHERE pi.pedido_id=?"); $items->execute([$p['id']]); $items=$items->fetchAll();
      $estadoIcon=match($p['estado']){'pendiente'=>'⏳','confirmado'=>'✅','entregado'=>'🏍️','cancelado'=>'❌',default=>'📦'};
      $dotAnim=in_array($p['estado'],['pendiente','confirmado']);
    ?>
    <div class="ticket-card">

      <!-- CABECERA -->
      <div class="tc-head <?= $p['estado'] ?>">
        <div>
          <div class="tc-ticket-num"><i class="bi bi-ticket-perforated me-1"></i><?= htmlspecialchars($p['numero_ticket']) ?></div>
          <div class="tc-date"><i class="bi bi-calendar3"></i><?= date('d/m/Y · H:i',strtotime($p['creado_en'])) ?></div>
        </div>
        <div>
          <div class="tc-estado-pill">
            <?php if($dotAnim): ?><span class="tc-estado-dot"></span><?php else: ?><?= $estadoIcon ?> <?php endif; ?>
            <?= strtoupper($p['estado']) ?>
          </div>
        </div>
      </div>

      <!-- LÍNEA PERFORADA -->
      <div class="tc-tear-wrap">
        <div class="tc-tear-circle" style="margin-left:-2.4rem;"></div>
        <div class="tc-dash"></div>
        <div class="tc-tear-label">Detalle del pedido</div>
        <div class="tc-dash"></div>
        <div class="tc-tear-circle" style="margin-right:-2.4rem;"></div>
      </div>

      <!-- CUERPO -->
      <div class="tc-body">
        <div class="tc-total-badge">
          <div>
            <div class="tc-total-label">Total a pagar</div>
            <div class="tc-total-amount">$<?= number_format($p['total'],2) ?></div>
            <div class="tc-tipo-badge <?= $p['tipo_venta']==='mayoreo'?'mayoreo':'detalle' ?>">
              <i class="bi bi-<?= $p['tipo_venta']==='mayoreo'?'boxes':'bag' ?>"></i>
              <?= strtoupper($p['tipo_venta']) ?>
            </div>
          </div>
          <div style="font-size:3.5rem;opacity:.18;line-height:1;"><?= $estadoIcon ?></div>
        </div>

        <div class="tc-products-title"><i class="bi bi-box-seam"></i> Productos</div>
        <?php foreach($items as $item): ?>
        <div class="tc-product-row">
          <div class="tc-prod-name-wrap"><div class="tc-prod-name"><?= htmlspecialchars($item['nombre']) ?></div></div>
          <span class="tc-prod-qty">× <?= $item['cantidad'] ?></span>
          <span class="tc-prod-price">$<?= number_format($item['subtotal'],2) ?></span>
        </div>
        <?php endforeach; ?>
      </div>

      <!-- Alerta confirmado -->
      <?php if($p['estado']==='confirmado'): ?>
      <div class="tc-alert-confirmed">
        <div class="tc-alert-icon"><i class="bi bi-bell-fill"></i></div>
        <div>
          <strong>¡Tu pedido está listo para recoger!</strong>
          <span>Tenés <strong>24 horas</strong> para pasar al local. ¿Dudas? <a href="tel:+50360052272" style="color:#065f46;font-weight:700;">6005-2272</a></span>
        </div>
      </div>
      <?php endif; ?>

      <!-- Motivo cancelación -->
      <?php if($p['estado']==='cancelado'&&$p['motivo_cancelacion']): ?>
      <div class="tc-cancel-reason">
        <i class="bi bi-chat-text-fill" style="flex-shrink:0;margin-top:2px;"></i>
        <div><strong>Motivo<?= $p['cancelado_por']==='admin'?' (taller)':' (tuyo)' ?>:</strong> <?= htmlspecialchars($p['motivo_cancelacion']) ?></div>
      </div>
      <?php endif; ?>

      <!-- Form cancelar -->
      <?php if($p['estado']==='pendiente'): ?>
      <div class="tc-cancel-form" id="cform-<?= $p['id'] ?>">
        <div class="q"><i class="bi bi-question-circle me-1"></i>¿Por qué querés cancelar?</div>
        <form method="POST">
          <input type="hidden" name="action" value="cancelar">
          <input type="hidden" name="pedido_id" value="<?= $p['id'] ?>">
          <textarea name="motivo" class="form-control form-control-jc mb-2" rows="2" placeholder="Explicá brevemente el motivo (opcional)..."></textarea>
          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-jc btn-jc-red btn-sm" onclick="return confirm('¿Confirmás la cancelación?')"><i class="bi bi-check me-1"></i>Sí, cancelar</button>
            <button type="button" class="btn btn-sm" style="background:#e5e7eb;color:#374151;" onclick="toggleCancelar(<?= $p['id'] ?>)">Volver</button>
          </div>
        </form>
      </div>
      <?php endif; ?>

      <!-- FOOTER -->
      <div class="tc-footer">
        <a href="../ticket.php?id=<?= $p['id'] ?>" class="btn btn-jc btn-jc-blue btn-sm"><i class="bi bi-receipt me-1"></i>Ver Ticket Completo</a>
        <?php if($p['estado']==='pendiente'): ?>
        <button class="btn btn-sm" style="background:#fef2f2;color:#c0392b;border:1.5px solid #fca5a5;font-weight:700;" onclick="toggleCancelar(<?= $p['id'] ?>)"><i class="bi bi-x-circle me-1"></i>Cancelar pedido</button>
        <?php endif; ?>
      </div>

    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

</div>

<?php include '../includes/footer.php'; ?>
<script>
function toggleCancelar(id){
  var e=document.getElementById('cform-'+id);
  e.style.display=e.style.display==='none'||e.style.display===''?'block':'none';
}
</script>
