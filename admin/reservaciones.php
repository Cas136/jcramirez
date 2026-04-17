<?php
require_once '../includes/config.php'; requireAdmin(); $db=getDB();
$msg='';
if(($_POST['action']??'')==='estado'){
  $id=(int)$_POST['id']; $ne=$_POST['estado']; $notas=$_POST['notas']??'';
  $db->prepare("UPDATE reservaciones SET estado=?,notas_taller=? WHERE id=?")->execute([$ne,$notas,$id]);
  $msg='ok';
  header('Location: reservaciones.php?filtro='.($_GET['filtro']??'pendiente').'&saved=1'); exit;
}
$f=$_GET['filtro']??'pendiente';
$q=trim($_GET['q']??'');
$mes=trim($_GET['mes']??'');
$where=[];
$params=[];
if($f!=='todas'){
  $where[]='r.estado=?';
  $params[]=$f;
}
if($q!==''){
  $qLike="%$q%";
  $where[]="(r.numero_reserva LIKE ? OR r.nombre LIKE ? OR u.nombre LIKE ? OR r.dui LIKE ? OR r.telefono LIKE ? OR r.modelo_moto LIKE ? OR r.descripcion_moto LIKE ? OR r.problema LIKE ? OR r.fecha_cita LIKE ? )";
  array_push($params,$qLike,$qLike,$qLike,$qLike,$qLike,$qLike,$qLike,$qLike,$qLike);
}
if(preg_match('/^\d{4}-\d{2}$/',$mes)){
  $where[]="DATE_FORMAT(r.fecha_cita,'%Y-%m')=?";
  $params[]=$mes;
}
$sql="SELECT r.*,u.nombre as usuario_nombre FROM reservaciones r LEFT JOIN usuarios u ON r.usuario_id=u.id";
if($where){ $sql.=' WHERE '.implode(' AND ',$where); }
$sql.= $f==='todas' ? " ORDER BY r.fecha_cita DESC,r.hora_cita DESC" : " ORDER BY r.fecha_cita ASC,r.hora_cita ASC";
$stmt=$db->prepare($sql);
$stmt->execute($params);
$reservas=$stmt->fetchAll();
// Conteos por estado
$cnts=$db->query("SELECT estado,COUNT(*) as n FROM reservaciones GROUP BY estado")->fetchAll(PDO::FETCH_KEY_PAIR);
$total=array_sum($cnts);
?>
<!DOCTYPE html><html lang="es"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Reservaciones — Admin J&C Ramírez</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;800;900&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= SITE_URL ?>/css/style.css">
<style>
/* ── Stats de reservaciones ── */
.res-stat { background:#fff;border-radius:12px;padding:.9rem 1.1rem;border:1px solid var(--jc-borde);display:flex;align-items:center;gap:12px;transition:transform .15s; }
.res-stat:hover { transform:translateY(-2px); }
.res-stat-icon { width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.1rem;flex-shrink:0; }
.res-stat-num { font-family:'Montserrat',sans-serif;font-weight:900;font-size:1.6rem;line-height:1; }
.res-stat-lbl { font-size:.68rem;font-weight:800;text-transform:uppercase;letter-spacing:.5px;color:#9ca3af; }

/* ── Tarjeta de reserva admin ── */
.adm-res-card { background:#fff;border-radius:16px;box-shadow:0 4px 20px rgba(15,36,96,.08);border:1px solid var(--jc-borde);overflow:hidden;transition:box-shadow .2s; }
.adm-res-card:hover { box-shadow:0 8px 32px rgba(15,36,96,.14); }
.adm-res-head { display:flex;justify-content:space-between;align-items:center;padding:.9rem 1.3rem;flex-wrap:wrap;gap:.5rem; }
.adm-res-head.pendiente  { background:linear-gradient(120deg,#fffbeb,#fef3c7);border-bottom:2px solid #fcd34d; }
.adm-res-head.confirmada { background:linear-gradient(120deg,#f0fdf4,#d1fae5);border-bottom:2px solid #6ee7b7; }
.adm-res-head.completada { background:linear-gradient(120deg,#eff6ff,#dbeafe);border-bottom:2px solid #93c5fd; }
.adm-res-head.cancelada  { background:linear-gradient(120deg,#fef2f2,#fee2e2);border-bottom:2px solid #fca5a5; }

.adm-res-num { font-family:'Montserrat',sans-serif;font-weight:900;font-size:1rem; }
.adm-res-num.pendiente  { color:#92400e; }
.adm-res-num.confirmada { color:#065f46; }
.adm-res-num.completada { color:#1e40af; }
.adm-res-num.cancelada  { color:#991b1b; }

.adm-res-body { padding:1.1rem 1.3rem;display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:.85rem; }
.adm-field label { font-size:.65rem;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:#9ca3af;display:block;margin-bottom:3px; }
.adm-field .val { font-size:.87rem;font-weight:700;color:var(--jc-azul-dark); }
.adm-field .sub { font-size:.75rem;color:var(--jc-muted); }

.adm-res-prob { padding:0 1.3rem .9rem; }
.adm-res-prob-box { background:var(--jc-gris);border-left:4px solid var(--jc-amarillo);border-radius:0 10px 10px 0;padding:.65rem .9rem;font-size:.84rem;color:var(--jc-texto);line-height:1.55; }

.adm-res-form { padding:.9rem 1.3rem;background:#f8faff;border-top:1px solid var(--jc-borde);display:flex;gap:.75rem;align-items:flex-end;flex-wrap:wrap; }

.est-badge { display:inline-flex;align-items:center;gap:5px;border-radius:20px;padding:3px 12px;font-size:.72rem;font-weight:800;text-transform:uppercase; }
.est-badge.pendiente  { background:#fef3c7;color:#92400e;border:1px solid #fcd34d; }
.est-badge.confirmada { background:#d1fae5;color:#065f46;border:1px solid #6ee7b7; }
.est-badge.completada { background:#dbeafe;color:#1e40af;border:1px solid #93c5fd; }
.est-badge.cancelada  { background:#fee2e2;color:#991b1b;border:1px solid #fca5a5; }
</style>
</head><body>
<div class="d-flex">
  <?php include 'sidebar.php'; ?>
  <div class="jc-admin-content">

    <!-- TOPBAR -->
    <div class="jc-admin-topbar" style="flex-wrap:wrap;gap:.5rem;">
      <span class="jc-admin-title"><i class="bi bi-calendar-week me-2"></i>Reservaciones de Taller</span>
      <div class="d-flex gap-1 flex-wrap">
        <?php foreach(['pendiente'=>'Pendientes','confirmada'=>'Confirmadas','completada'=>'Completadas','cancelada'=>'Canceladas','todas'=>'Todas'] as $v=>$l):
          $n=$v==='todas'?$total:($cnts[$v]??0); ?>
        <a href="?filtro=<?= $v ?>" class="btn btn-sm <?= $f===$v?'btn-jc btn-jc-blue':'' ?>"
           style="<?= $f!==$v?'background:#f3f4f6;color:#374151;border:none;':'' ?>font-weight:700;font-size:.82rem;">
          <?= $l ?>
          <?php if($n>0): ?><span class="badge rounded-pill ms-1" style="background:<?= $f===$v?'rgba(255,255,255,.3)':'var(--jc-azul)' ?>;color:#fff;font-size:.65rem;"><?= $n ?></span><?php endif; ?>
        </a>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="jc-admin-main">
      <div class="mb-3">
        <form method="GET" class="row g-2 align-items-center">
          <input type="hidden" name="filtro" value="<?= htmlspecialchars($f) ?>">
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
            <button type="submit" class="btn btn-sm btn-jc btn-jc-blue">Filtrar</button>
          </div>
          <div class="col-auto">
            <a href="reservaciones.php?filtro=<?= htmlspecialchars($f) ?>" class="btn btn-sm btn-outline-secondary">Limpiar</a>
          </div>
        </form>
      </div>

      <?php if(isset($_GET['saved'])): ?>
      <div class="jc-alert jc-alert-ok mb-3"><i class="bi bi-check-circle-fill"></i>Reservación actualizada correctamente.</div>
      <?php endif; ?>

      <!-- STATS -->
      <div class="row g-3 mb-4">
        <?php
        $statDef=[
          'pendiente' =>['bi-hourglass-split','#92400e','#fffbeb'],
          'confirmada'=>['bi-check-circle-fill','#065f46','#f0fdf4'],
          'completada'=>['bi-bicycle','#1e40af','#eff6ff'],
          'cancelada' =>['bi-x-circle-fill','#991b1b','#fef2f2'],
        ];
        foreach($statDef as $est=>[$ico,$col,$bg]):
          $n=$cnts[$est]??0; ?>
        <div class="col-6 col-lg-3">
          <div class="res-stat">
            <div class="res-stat-icon" style="background:<?= $bg ?>;"><i class="bi <?= $ico ?>" style="color:<?= $col ?>;"></i></div>
            <div>
              <div class="res-stat-num" style="color:<?= $col ?>;"><?= $n ?></div>
              <div class="res-stat-lbl"><?= ucfirst($est) ?><?= $n!=1?'s':'' ?></div>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <!-- LISTA -->
      <?php if(empty($reservas)): ?>
      <div style="background:#fff;border-radius:16px;padding:4rem 2rem;text-align:center;border:1px solid var(--jc-borde);">
        <i class="bi bi-calendar-x" style="font-size:3.5rem;color:#d1d5db;display:block;margin-bottom:.75rem;"></i>
        <h6 style="color:#6b7280;font-family:'Montserrat',sans-serif;font-weight:800;">Sin reservaciones <?= $f!=='todas'?ucfirst($f).'s':'' ?></h6>
      </div>
      <?php else: ?>
      <div class="d-flex flex-column gap-3">
        <?php foreach($reservas as $r): ?>
        <div class="adm-res-card">

          <!-- CABECERA -->
          <div class="adm-res-head <?= $r['estado'] ?>">
            <div>
              <div class="d-flex align-items-center gap-2 flex-wrap">
                <span class="adm-res-num <?= $r['estado'] ?>"><?= htmlspecialchars($r['numero_reserva']) ?></span>
                <span class="est-badge <?= $r['estado'] ?>"><?= ucfirst($r['estado']) ?></span>
              </div>
              <div style="font-size:.75rem;color:var(--jc-muted);margin-top:2px;">
                Registrada: <?= date('d/m/Y',strtotime($r['creado_en'])) ?>
                <?php if($r['usuario_nombre']): ?> · <i class="bi bi-person me-1"></i>Cliente: <strong><?= htmlspecialchars($r['usuario_nombre']) ?></strong><?php endif; ?>
              </div>
            </div>
            <div style="text-align:right;">
              <div style="background:var(--jc-rojo);color:#fff;border-radius:12px;padding:.45rem .9rem;font-size:.82rem;font-weight:800;display:inline-flex;align-items:center;gap:6px;">
                <i class="bi bi-calendar3"></i><?= date('d/m/Y',strtotime($r['fecha_cita'])) ?>
              </div>
              <div style="font-family:'Montserrat',sans-serif;font-weight:900;font-size:1.1rem;color:var(--jc-azul-dark);margin-top:3px;"><?= date('h:i A',strtotime($r['hora_cita'])) ?></div>
            </div>
          </div>

          <!-- DATOS -->
          <div class="adm-res-body">
            <div class="adm-field">
              <label><i class="bi bi-person me-1"></i>Cliente</label>
              <div class="val"><?= htmlspecialchars($r['nombre']) ?></div>
              <div class="sub"><?= htmlspecialchars($r['dui']??'—') ?></div>
            </div>
            <div class="adm-field">
              <label><i class="bi bi-telephone me-1"></i>Teléfono</label>
              <div class="val"><a href="tel:<?= $r['telefono'] ?>" style="color:var(--jc-azul);text-decoration:none;"><?= htmlspecialchars($r['telefono']) ?></a></div>
            </div>
            <div class="adm-field">
              <label><i class="bi bi-bicycle me-1"></i>Moto</label>
              <div class="val"><?= htmlspecialchars($r['modelo_moto']) ?></div>
              <?php if($r['descripcion_moto']): ?><div class="sub"><?= htmlspecialchars($r['descripcion_moto']) ?></div><?php endif; ?>
            </div>
            <?php if($r['notas_taller']): ?>
            <div class="adm-field">
              <label><i class="bi bi-chat-text me-1"></i>Notas del taller</label>
              <div style="font-size:.83rem;background:#eff6ff;border-radius:8px;padding:.5rem .7rem;color:#1e40af;"><?= nl2br(htmlspecialchars($r['notas_taller'])) ?></div>
            </div>
            <?php endif; ?>
          </div>

          <!-- PROBLEMA -->
          <div class="adm-res-prob">
            <div style="font-size:.65rem;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:#9ca3af;margin-bottom:.4rem;"><i class="bi bi-tools me-1"></i>Problema reportado</div>
            <div class="adm-res-prob-box"><?= nl2br(htmlspecialchars($r['problema'])) ?></div>
          </div>

          <!-- FORM ACTUALIZAR — siempre visible, preserva historial -->
          <div class="adm-res-form">
            <form method="POST" class="d-flex gap-2 align-items-end flex-wrap w-100">
              <input type="hidden" name="action" value="estado">
              <input type="hidden" name="id" value="<?= $r['id'] ?>">
              <div style="min-width:150px;">
                <label class="jc-label">Estado</label>
                <select name="estado" class="jc-input" style="padding:.42rem .8rem;font-size:.87rem;">
                  <?php foreach(['pendiente','confirmada','completada','cancelada'] as $est): ?>
                  <option value="<?= $est ?>" <?= $r['estado']===$est?'selected':'' ?>><?= ucfirst($est) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div style="flex:1;min-width:200px;">
                <label class="jc-label">Notas internas</label>
                <input type="text" name="notas" class="jc-input" style="padding:.42rem .8rem;font-size:.87rem;"
                       placeholder="Observaciones del taller..." value="<?= htmlspecialchars($r['notas_taller']??'') ?>">
              </div>
              <button type="submit" class="btn btn-jc btn-jc-blue btn-sm" style="white-space:nowrap;">
                <i class="bi bi-save me-1"></i>Actualizar
              </button>
            </form>
          </div>

        </div><!-- /adm-res-card -->
        <?php endforeach; ?>
      </div>
      <?php endif; ?>

    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
