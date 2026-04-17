<?php
require_once '../includes/config.php';
requireLogin(); define('CURRENT_PAGE','misreservas'); $pageTitle='Mis Reservaciones';
$db=getDB();
$q=trim($_GET['q']??'');
$mes=trim($_GET['mes']??'');
$where=['usuario_id=?'];
$params=[$_SESSION['usuario_id']];
if($q!==''){
  $qLike="%$q%";
  $where[]="(numero_reserva LIKE ? OR nombre LIKE ? OR dui LIKE ? OR telefono LIKE ? OR modelo_moto LIKE ? OR descripcion_moto LIKE ? OR problema LIKE ? OR fecha_cita LIKE ? )";
  array_push($params,$qLike,$qLike,$qLike,$qLike,$qLike,$qLike,$qLike,$qLike);
}
if(preg_match('/^\d{4}-\d{2}$/',$mes)){
  $where[]="DATE_FORMAT(fecha_cita,'%Y-%m')=?";
  $params[]=$mes;
}
$sql="SELECT * FROM reservaciones WHERE ".implode(' AND ',$where)." ORDER BY creado_en DESC";
$reservas=$db->prepare($sql);
$reservas->execute($params); $reservas=$reservas->fetchAll();
$pendientes=array_filter($reservas,fn($r)=>in_array($r['estado'],['pendiente','confirmada']));
$historial=array_filter($reservas,fn($r)=>in_array($r['estado'],['completada','cancelada']));
?>
<?php include '../includes/header.php'; ?>

<style>
.mr-hero { background:linear-gradient(135deg,var(--jc-azul-dark) 0%,var(--jc-azul) 60%,var(--jc-azul-light) 100%); padding:3rem 1.5rem 5.5rem; text-align:center; position:relative; overflow:hidden; }
.mr-hero::before { content:''; position:absolute; inset:0; background:url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/svg%3E"); }
.mr-hero-badge { display:inline-flex;align-items:center;gap:6px;background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.2);color:rgba(255,255,255,.85);border-radius:30px;padding:4px 16px;font-size:.78rem;font-weight:700;text-transform:uppercase;letter-spacing:1px;margin-bottom:.9rem;position:relative; }
.mr-hero h1 { font-family:'Montserrat',sans-serif;font-weight:900;font-size:2.2rem;color:#fff;margin:0 0 .3rem;position:relative; }
.mr-hero h1 .accent { color:var(--jc-amarillo); }
.mr-hero p { color:rgba(255,255,255,.65);font-size:.9rem;position:relative; }
.mr-wrap { max-width:900px;margin:-4rem auto 3rem;padding:0 1rem;position:relative;z-index:2; }

/* Tarjeta de reserva */
.mr-card { background:#fff; border-radius:18px; box-shadow:0 6px 28px rgba(15,36,96,.11); overflow:hidden; border:1px solid var(--jc-borde); transition:transform .2s,box-shadow .2s; }
.mr-card:hover { transform:translateY(-3px); box-shadow:0 12px 36px rgba(15,36,96,.16); }
.mr-head { padding:1rem 1.4rem; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:.5rem; }
.mr-head.pendiente  { background:linear-gradient(120deg,#92400e,#d97706); }
.mr-head.confirmada { background:linear-gradient(120deg,#065f46,#059669); }
.mr-head.completada { background:linear-gradient(120deg,#1e3a8a,#2563eb); }
.mr-head.cancelada  { background:linear-gradient(120deg,#7f1d1d,#dc2626); }
.mr-num { font-family:'Montserrat',sans-serif;font-weight:900;font-size:.95rem;color:#fff; }
.mr-fecha-pill { display:inline-flex;align-items:center;gap:6px;background:rgba(255,255,255,.2);border-radius:20px;padding:4px 12px;color:#fff;font-size:.8rem;font-weight:700; }
.mr-body { padding:1.1rem 1.4rem; display:grid; grid-template-columns:repeat(auto-fit,minmax(155px,1fr)); gap:.85rem; }
.mr-field label { font-size:.67rem;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:#9ca3af;display:block;margin-bottom:3px; }
.mr-field span { font-size:.87rem;font-weight:700;color:var(--jc-azul-dark); }
.mr-problema { padding:0 1.4rem 1.1rem; }
.mr-problema-box { background:var(--jc-gris);border-left:4px solid var(--jc-amarillo);border-radius:0 10px 10px 0;padding:.7rem 1rem;font-size:.85rem;color:var(--jc-texto);line-height:1.55; }
.mr-footer { padding:.7rem 1.4rem;background:var(--jc-gris);border-top:1px solid var(--jc-borde);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.5rem; }
.mr-notas { padding:0 1.4rem .75rem; }
.mr-notas-box { background:#eff6ff;border:1.5px solid #bfdbfe;border-radius:10px;padding:.7rem 1rem;font-size:.83rem;color:#1e40af; }

.mr-section-title { font-family:'Montserrat',sans-serif;font-weight:900;font-size:1rem;color:var(--jc-azul-dark);margin-bottom:1rem;display:flex;align-items:center;gap:8px; }
.mr-section-title::after { content:'';flex:1;height:2px;background:var(--jc-borde);border-radius:1px; }
.mr-estado-pill { display:inline-flex;align-items:center;gap:5px;border-radius:20px;padding:3px 12px;font-size:.72rem;font-weight:800;text-transform:uppercase; }
.mr-estado-pill.pendiente  { background:#fef3c7;color:#92400e;border:1px solid #fcd34d; }
.mr-estado-pill.confirmada { background:#d1fae5;color:#065f46;border:1px solid #6ee7b7; }
.mr-estado-pill.completada { background:#dbeafe;color:#1e40af;border:1px solid #93c5fd; }
.mr-estado-pill.cancelada  { background:#fee2e2;color:#991b1b;border:1px solid #fca5a5; }
</style>

<!-- HERO -->
<div class="mr-hero">
  <div class="mr-hero-badge"><i class="bi bi-calendar-week-fill"></i> Portal del Cliente</div>
  <h1>Mis <span class="accent">Reservaciones</span></h1>
  <p><?= htmlspecialchars($_SESSION['nombre']) ?> · <?= count($reservas) ?> reserva<?= count($reservas)!=1?'s':'' ?> registrada<?= count($reservas)!=1?'s':'' ?></p>
</div>

<div class="mr-wrap">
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
        <a href="mis-reservaciones.php" class="btn btn-outline-secondary btn-sm">Limpiar</a>
      </div>
    </form>
  </div>

  <!-- CTA si no tiene reservas -->
  <?php if(empty($reservas)): ?>
  <div style="background:#fff;border-radius:22px;box-shadow:0 8px 40px rgba(15,36,96,.09);padding:4rem 2rem;text-align:center;">
    <i class="bi bi-calendar-x" style="font-size:4.5rem;color:#d1d5db;display:block;margin-bottom:.75rem;"></i>
    <h5 style="color:#6b7280;font-family:'Montserrat',sans-serif;font-weight:800;">Aún no tenés reservaciones</h5>
    <p style="font-size:.9rem;color:var(--jc-muted);">Agendá tu cita de taller fácilmente</p>
    <a href="../reservacion.php" class="btn btn-jc btn-jc-red mt-2"><i class="bi bi-calendar-plus me-2"></i>Reservar Ahora</a>
  </div>

  <?php else: ?>

  <!-- ACTIVAS -->
  <?php if(!empty($pendientes)): ?>
  <div class="mr-section-title"><i class="bi bi-clock-fill" style="color:var(--jc-amarillo);"></i>Reservas Activas <span class="badge rounded-pill ms-1" style="background:var(--jc-amarillo);color:var(--jc-azul-dark);font-size:.7rem;"><?= count($pendientes) ?></span></div>
  <div class="d-flex flex-column gap-3 mb-4">
    <?php foreach($pendientes as $r): ?>
    <?php include '_reserva_card.inc.php'; ?>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <!-- HISTORIAL -->
  <div class="mr-section-title"><i class="bi bi-archive-fill" style="color:var(--jc-azul);"></i>Historial <span class="badge rounded-pill ms-1" style="background:var(--jc-azul);color:#fff;font-size:.7rem;"><?= count($historial) ?></span></div>
  <?php if(empty($historial)): ?>
  <p style="color:var(--jc-muted);font-size:.88rem;text-align:center;padding:1.5rem 0;">Aún no hay reservas completadas o canceladas</p>
  <?php else: ?>
  <div class="d-flex flex-column gap-3 mb-4">
    <?php foreach($historial as $r): ?>
    <?php include '_reserva_card.inc.php'; ?>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <div class="text-center mt-2">
    <a href="../reservacion.php" class="btn btn-jc btn-jc-red"><i class="bi bi-calendar-plus me-2"></i>Nueva Reserva</a>
  </div>

  <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
