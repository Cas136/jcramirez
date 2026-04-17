<?php
require_once 'includes/config.php';
define('CURRENT_PAGE',''); $pageTitle='Checkout';
$db=getDB(); $error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $nombre=trim($_POST['nombre']??''); $dui=trim($_POST['dui']??'');
  $tel=trim($_POST['telefono']??''); $items=json_decode($_POST['items']??'[]',true); $total=floatval($_POST['total']??0);
  if(!$nombre||!$dui||!$tel||empty($items)) $error='Por favor completá todos los campos.';
  else{
    foreach($items as $item){
      $p=$db->prepare("SELECT stock,nombre FROM productos WHERE id=? AND activo=1"); $p->execute([$item['id']]); $pd=$p->fetch();
      if(!$pd){$error="Producto no disponible.";break;}
      if($pd['stock']<$item['cantidad']){$error="Stock insuficiente para \"{$pd['nombre']}\". Solo quedan {$pd['stock']} unidades.";break;}
    }
    if(!$error){
      $tipo='detalle';
      foreach($items as $i){ if(($i['cantidad']??0)>=($i['minMayoreo']??999)){$tipo='mayoreo';break;} }
      $ticket=generarTicket(); $uid=isLoggedIn()?$_SESSION['usuario_id']:null;
      $db->beginTransaction();
      try{
        $db->prepare("INSERT INTO pedidos (numero_ticket,usuario_id,nombre_cliente,dui_cliente,telefono_cliente,tipo_venta,total) VALUES(?,?,?,?,?,?,?)")->execute([$ticket,$uid,$nombre,$dui,$tel,$tipo,$total]);
        $pid=$db->lastInsertId();
        foreach($items as $item){
          $p=$db->prepare("SELECT precio_detalle,precio_mayoreo,min_mayoreo FROM productos WHERE id=?"); $p->execute([$item['id']]); $pd=$p->fetch();
          if(!$pd) continue;
          $precio=$item['cantidad']>=$pd['min_mayoreo']?$pd['precio_mayoreo']:$pd['precio_detalle'];
          $sub=$precio*$item['cantidad'];
          $db->prepare("INSERT INTO pedido_items (pedido_id,producto_id,cantidad,precio_unitario,subtotal) VALUES(?,?,?,?,?)")->execute([$pid,$item['id'],$item['cantidad'],$precio,$sub]);
          $db->prepare("UPDATE productos SET stock=stock-? WHERE id=?")->execute([$item['cantidad'],$item['id']]);
        }
        $db->commit(); header("Location: ticket.php?id=$pid"); exit;
      } catch(Exception $e){ $db->rollBack(); $error='Error al procesar. Intentá de nuevo.'; }
    }
  }
}
?>
<?php include 'includes/header.php'; ?>

<style>
/* ══════════════════════════ CHECKOUT ══════════════════════════ */
.co-hero {
  background: linear-gradient(135deg, var(--jc-azul-dark) 0%, var(--jc-azul) 65%, var(--jc-azul-light) 100%);
  padding: 3rem 1.5rem 5.5rem; text-align: center; position: relative; overflow: hidden;
}
.co-hero::before {
  content: ''; position: absolute; inset: 0;
  background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/svg%3E");
}
.co-hero-badge { display:inline-flex;align-items:center;gap:6px;background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.22);color:rgba(255,255,255,.85);border-radius:30px;padding:4px 16px;font-size:.78rem;font-weight:700;text-transform:uppercase;letter-spacing:1px;margin-bottom:.9rem;position:relative; }
.co-hero h1 { font-family:'Montserrat',sans-serif;font-weight:900;font-size:clamp(1.8rem,4vw,2.4rem);color:#fff;margin:0 0 .3rem;position:relative; }
.co-hero h1 .accent { color:var(--jc-amarillo); }
.co-hero p { color:rgba(255,255,255,.6);font-size:.9rem;position:relative; }
.co-wrap { max-width:980px;margin:-4rem auto 3rem;padding:0 1rem;position:relative;z-index:2; }

/* Info de pasos */
.co-info {
  background: linear-gradient(135deg,var(--jc-azul-dark),var(--jc-azul));
  border-radius: 20px; padding: 1.4rem 1.6rem; margin-bottom: 1.75rem; position: relative; overflow: hidden;
}
.co-info::after { content:'🛒';position:absolute;right:1.5rem;top:50%;transform:translateY(-50%);font-size:5rem;opacity:.05;line-height:1; }
.co-info-title { font-family:'Montserrat',sans-serif;font-weight:800;font-size:.85rem;text-transform:uppercase;letter-spacing:1px;color:var(--jc-amarillo);margin-bottom:.9rem;display:flex;align-items:center;gap:8px; }
.co-steps { display:grid;grid-template-columns:repeat(auto-fit,minmax(175px,1fr));gap:.6rem; }
.co-step { background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.1);border-radius:12px;padding:.8rem .9rem;display:flex;gap:10px;align-items:flex-start; }
.co-step-icon { font-size:1.25rem;flex-shrink:0;line-height:1.2; }
.co-step-text { font-size:.78rem;color:rgba(255,255,255,.78);line-height:1.5; }
.co-step-text strong { color:#fff;display:block;margin-bottom:2px; }
.co-contact { margin-top:.85rem;background:rgba(243,156,18,.12);border:1px solid rgba(243,156,18,.28);border-radius:10px;padding:.6rem 1rem;font-size:.82rem;color:rgba(255,255,255,.72);display:flex;align-items:center;gap:8px; }
.co-contact a { color:var(--jc-amarillo);font-weight:700;text-decoration:none; }

/* Cards del formulario y resumen */
.co-card { background:#fff;border-radius:20px;box-shadow:0 8px 40px rgba(15,36,96,.12);overflow:hidden; }
.co-card-head { background:linear-gradient(120deg,var(--jc-azul-dark),var(--jc-azul));padding:1rem 1.4rem;display:flex;align-items:center;gap:10px;color:#fff;font-family:'Montserrat',sans-serif;font-weight:800;font-size:.92rem; }
.co-card-body { padding:1.4rem; }

/* Botón confirmar */
.co-btn { width:100%;background:linear-gradient(135deg,var(--jc-rojo),#e84042);color:#fff;border:none;border-radius:12px;padding:.9rem;font-family:'Montserrat',sans-serif;font-weight:800;font-size:1rem;cursor:pointer;transition:transform .2s,box-shadow .2s;display:flex;align-items:center;justify-content:center;gap:8px; }
.co-btn:hover { transform:translateY(-2px);box-shadow:0 8px 28px rgba(192,57,43,.38); }

/* Items resumen */
.co-item { display:flex;justify-content:space-between;align-items:flex-start;padding:.75rem 0;border-bottom:1px dashed #e5e7eb;gap:10px;font-size:.88rem; }
.co-item:last-child { border-bottom:none; }
.co-item-name { font-weight:700;color:var(--jc-azul-dark);margin-bottom:2px; }
.co-item-meta { font-size:.78rem;color:var(--jc-muted); }
.co-item-price { font-weight:800;color:var(--jc-azul-dark);white-space:nowrap; }
.co-total-box { background:linear-gradient(135deg,var(--jc-azul-dark),var(--jc-azul));border-radius:14px;padding:.9rem 1.2rem;display:flex;align-items:center;justify-content:space-between;margin-top:.75rem; }
.co-total-label { font-size:.72rem;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:rgba(255,255,255,.6); }
.co-total-amount { font-family:'Montserrat',sans-serif;font-weight:900;font-size:1.9rem;color:var(--jc-amarillo);line-height:1; }
</style>

<!-- HERO -->
<div class="co-hero">
  <div class="co-hero-badge"><i class="bi bi-bag-check-fill"></i> Checkout</div>
  <h1>Finalizar <span class="accent">Pedido</span></h1>
  <p>Revisá tu carrito y completá tus datos para confirmar</p>
</div>

<div class="co-wrap">

  <!-- ERROR -->
  <?php if($error): ?>
  <div class="jc-alert jc-alert-err mb-4">
    <i class="bi bi-exclamation-triangle-fill" style="font-size:1rem;flex-shrink:0;"></i>
    <?= htmlspecialchars($error) ?>
  </div>
  <?php endif; ?>

  <!-- INFO PASOS -->
  <div class="co-info">
    <div class="co-info-title"><i class="bi bi-info-circle-fill"></i> Antes de confirmar tu pedido</div>
    <div class="co-steps">
      <div class="co-step"><div class="co-step-icon">⏳</div><div class="co-step-text"><strong>Queda Pendiente</strong>El taller lo revisará antes de confirmarlo.</div></div>
      <div class="co-step"><div class="co-step-icon">✅</div><div class="co-step-text"><strong>Estado Confirmado</strong>Significa que ya podés pasar a recogerlo.</div></div>
      <div class="co-step"><div class="co-step-icon">⏱️</div><div class="co-step-text"><strong>24 horas para retirar</strong>Después se anula automáticamente.</div></div>
      <div class="co-step"><div class="co-step-icon">❌</div><div class="co-step-text"><strong>Podés cancelar</strong>Desde "Mis Pedidos" mientras esté Pendiente.</div></div>
    </div>
    <div class="co-contact">
      <i class="bi bi-telephone-fill" style="color:var(--jc-amarillo);"></i>
      ¿Dudas? <a href="tel:+50360052272">6005-2272</a> &nbsp;·&nbsp; <a href="mailto:jctaller01@gmail.com">jctaller01@gmail.com</a>
    </div>
  </div>

  <!-- COLUMNAS -->
  <div class="row g-4">

    <!-- Formulario -->
    <div class="col-lg-6">
      <div class="co-card">
        <div class="co-card-head"><i class="bi bi-person-lines-fill"></i>Datos del Cliente</div>
        <div class="co-card-body">
          <form id="checkoutForm" method="POST">
            <div class="mb-3">
              <label class="jc-label">Nombre completo *</label>
              <input type="text" name="nombre" id="chkNombre" class="jc-input" required value="<?= isLoggedIn()?htmlspecialchars($_SESSION['nombre']):'' ?>" placeholder="Tu nombre completo">
            </div>
            <div class="mb-3">
              <label class="jc-label">DUI *</label>
              <input type="text" name="dui" id="chkDui" class="jc-input" required placeholder="00000000-0">
            </div>
            <div class="mb-4">
              <label class="jc-label">Teléfono *</label>
              <input type="tel" name="telefono" id="chkTel" class="jc-input" required placeholder="0000-0000">
            </div>
            <input type="hidden" name="items" id="chkItems">
            <input type="hidden" name="total" id="chkTotal">
            <button type="button" onclick="procesarPedido()" class="co-btn">
              <i class="bi bi-check-circle-fill"></i>Confirmar Pedido
            </button>
          </form>
          <div class="text-center mt-3">
            <a href="tienda.php" style="font-size:.83rem;color:var(--jc-muted);text-decoration:none;"><i class="bi bi-arrow-left me-1"></i>Volver a la tienda</a>
          </div>
        </div>
      </div>
    </div>

    <!-- Resumen -->
    <div class="col-lg-6">
      <div class="co-card">
        <div class="co-card-head"><i class="bi bi-receipt"></i>Resumen del Pedido</div>
        <div class="co-card-body">
          <div id="resumenItems">
            <div class="text-center py-4" style="color:var(--jc-muted);">
              <i class="bi bi-cart3" style="font-size:2.5rem;opacity:.3;display:block;margin-bottom:.5rem;"></i>
              <span style="font-size:.88rem;">Cargando carrito...</span>
            </div>
          </div>
          <div class="co-total-box">
            <div>
              <div class="co-total-label">Total a Pagar</div>
            </div>
            <div class="co-total-amount" id="resumenTotal">$0.00</div>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>

<?php include 'includes/footer.php'; ?>
<script>
function getPrecio(i){ return i.cantidad >= i.minMayoreo ? i.precioMayoreo : i.precioDetalle; }

function renderResumen(){
  const c = getCarrito();
  const el = document.getElementById('resumenItems');
  if(!c.length){
    el.innerHTML = '<div class="text-center py-4" style="color:var(--jc-muted);"><i class="bi bi-cart-x" style="font-size:2.5rem;opacity:.3;display:block;margin-bottom:.5rem;"></i><span style="font-size:.88rem;">El carrito está vacío</span></div>';
    return;
  }
  let t = 0, h = '';
  c.forEach(i => {
    const p = getPrecio(i), s = p * i.cantidad;
    t += s;
    const esMay = i.cantidad >= i.minMayoreo;
    const pill = esMay
      ? '<span style="background:#fdecea;color:var(--jc-rojo);font-size:.68rem;font-weight:800;padding:1px 8px;border-radius:20px;margin-left:6px;">MAYOREO</span>'
      : '<span style="background:#e8f0fe;color:var(--jc-azul);font-size:.68rem;font-weight:800;padding:1px 8px;border-radius:20px;margin-left:6px;">DETALLE</span>';
    h += `<div class="co-item">
      <div style="flex:1;min-width:0;">
        <div class="co-item-name">${i.nombre}${pill}</div>
        <div class="co-item-meta">×${i.cantidad} unid. · $${p.toFixed(2)} c/u</div>
      </div>
      <div class="co-item-price">$${s.toFixed(2)}</div>
    </div>`;
  });
  el.innerHTML = h;
  document.getElementById('resumenTotal').textContent = '$' + t.toFixed(2);
  document.getElementById('chkTotal').value = t.toFixed(2);
}

function procesarPedido(){
  const c = getCarrito();
  if(!c.length){ alert('El carrito está vacío.'); return; }
  document.getElementById('chkItems').value = JSON.stringify(c);
  document.getElementById('checkoutForm').submit();
}

document.addEventListener('DOMContentLoaded', renderResumen);
</script>
