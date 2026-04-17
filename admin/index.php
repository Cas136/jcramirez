<?php
require_once '../includes/config.php'; requireAdmin(); $pageTitle='Dashboard'; $db=getDB();
$tProd=$db->query("SELECT COUNT(*) FROM productos WHERE activo=1")->fetchColumn();
$tPed=$db->query("SELECT COUNT(*) FROM pedidos")->fetchColumn();
$tRes=$db->query("SELECT COUNT(*) FROM reservaciones WHERE estado='pendiente'")->fetchColumn();
$period = isset($_GET['period']) ? $_GET['period'] : 'mes';
if(!in_array($period,['dia','semana','mes'])){ $period='mes'; }
$month = isset($_GET['month']) ? $_GET['month'] : date('Y-m');
if(!preg_match('/^\d{4}-\d{2}$/',$month)) { $month = date('Y-m'); }
$chartLabels=[];
$chartValues=[];
$rangeStart='';
$rangeEnd='';
if($period==='dia'){
  $end = new DateTime('today 23:59:59');
  $start = (clone $end)->modify('-6 days')->setTime(0,0,0);
  $cursor = clone $start;
  while($cursor <= $end){
    $key = $cursor->format('Y-m-d');
    $chartLabels[] = $cursor->format('d M');
    $chartValues[$key] = 0;
    $cursor->modify('+1 day');
  }
  $rangeStart = $start->format('Y-m-d H:i:s');
  $rangeEnd = $end->format('Y-m-d H:i:s');
  $sales = $db->prepare("SELECT DATE(creado_en) AS label, COALESCE(SUM(total),0) AS total FROM pedidos WHERE estado!='cancelado' AND creado_en BETWEEN ? AND ? GROUP BY DATE(creado_en) ORDER BY DATE(creado_en)");
  $sales->execute([$rangeStart,$rangeEnd]);
  foreach($sales->fetchAll() as $row){ $chartValues[$row['label']] = $row['total']; }
  $periodLabel = 'Últimos 7 días';
} elseif($period==='semana'){
  $end = new DateTime('today 23:59:59');
  $start = (clone $end)->modify('-7 weeks')->setTime(0,0,0);
  $weekStart = clone $start;
  while($weekStart <= $end){
    $label = $weekStart->format('o-W');
    $chartLabels[] = $weekStart->format('d M');
    $chartValues[$label] = 0;
    $weekStart->modify('+1 week');
  }
  $rangeStart = $start->format('Y-m-d H:i:s');
  $rangeEnd = $end->format('Y-m-d H:i:s');
  $sales = $db->prepare("SELECT YEAR(creado_en) AS yr, WEEK(creado_en,1) AS wk, CONCAT(YEAR(creado_en),'-W',LPAD(WEEK(creado_en,1),2,'0')) AS label, COALESCE(SUM(total),0) AS total FROM pedidos WHERE estado!='cancelado' AND creado_en BETWEEN ? AND ? GROUP BY yr,wk ORDER BY yr,wk");
  $sales->execute([$rangeStart,$rangeEnd]);
  foreach($sales->fetchAll() as $row){ if(isset($chartValues[$row['label']])) { $chartValues[$row['label']] = $row['total']; } }
  $periodLabel = 'Últimas semanas';
} else {
  $rangeStart = $month . '-01 00:00:00';
  $rangeEnd = (new DateTime($rangeStart))->modify('last day of this month')->setTime(23,59,59)->format('Y-m-d H:i:s');
  $cursor = new DateTime($rangeStart);
  $end = new DateTime($rangeEnd);
  while($cursor <= $end){
    $key = $cursor->format('Y-m-d');
    $chartLabels[] = $cursor->format('d M');
    $chartValues[$key] = 0;
    $cursor->modify('+1 day');
  }
  $sales = $db->prepare("SELECT DATE(creado_en) AS label, COALESCE(SUM(total),0) AS total FROM pedidos WHERE estado!='cancelado' AND creado_en BETWEEN ? AND ? GROUP BY DATE(creado_en) ORDER BY DATE(creado_en)");
  $sales->execute([$rangeStart,$rangeEnd]);
  foreach($sales->fetchAll() as $row){ $chartValues[$row['label']] = $row['total']; }
  $periodLabel = 'Mes seleccionado';
}
$tVen = $db->prepare("SELECT COALESCE(SUM(total),0) FROM pedidos WHERE estado!='cancelado' AND creado_en BETWEEN ? AND ?");
$tVen->execute([$rangeStart,$rangeEnd]);
$tVen = $tVen->fetchColumn();
$topProductStmt = $db->prepare("SELECT pr.nombre, SUM(pi.cantidad) AS cantidad_vendida FROM pedido_items pi JOIN productos pr ON pi.producto_id=pr.id JOIN pedidos p ON pi.pedido_id=p.id WHERE p.estado!='cancelado' AND p.creado_en BETWEEN ? AND ? GROUP BY pr.id ORDER BY cantidad_vendida DESC LIMIT 1");
$topProductStmt->execute([$rangeStart,$rangeEnd]);
$topProduct = $topProductStmt->fetch();
$pedidos=$db->query("SELECT * FROM pedidos ORDER BY creado_en DESC LIMIT 5")->fetchAll();
$reservas=$db->query("SELECT * FROM reservaciones WHERE fecha_cita>=CURDATE() AND estado='pendiente' ORDER BY fecha_cita,hora_cita LIMIT 5")->fetchAll();
$stockBajo=$db->query("SELECT * FROM productos WHERE activo=1 AND stock<=5 ORDER BY stock ASC LIMIT 5")->fetchAll();
?>
<!DOCTYPE html><html lang="es"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Dashboard — Admin J&C Ramírez</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="<?= SITE_URL ?>/css/style.css">
<style>
.stat-card { background:#fff; border-radius:14px; padding:1.25rem 1.4rem; border:1px solid var(--jc-borde); box-shadow:0 2px 12px rgba(26,60,143,.07); border-left-width:4px; }
.stat-icon { width:44px;height:44px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.2rem; }
.stat-num { font-family:'Bebas Neue',cursive;font-size:2rem;line-height:1; }
.stat-lbl { font-size:.72rem;color:#9ca3af;text-transform:uppercase;letter-spacing:.5px;margin-top:2px; }
.stat-link { font-size:.78rem;font-weight:600;text-decoration:none;margin-top:.4rem;display:inline-block; }
</style>
</head><body>
<div class="d-flex">
  <?php include 'sidebar.php'; ?>
  <div class="jc-admin-content">
    <div class="jc-admin-topbar">
      <span class="jc-admin-title"><i class="bi bi-speedometer2 me-2"></i>Dashboard</span>
      <div class="d-flex align-items-center gap-2">
        <span style="font-size:.85rem;color:var(--jc-muted);"><i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($_SESSION['nombre']) ?></span>
        <a href="<?= SITE_URL ?>/logout.php" class="btn btn-sm" style="background:#f3f4f6;color:#374151;border:none;"><i class="bi bi-box-arrow-right"></i></a>
      </div>
    </div>
    <div class="jc-admin-main">

      <!-- STATS -->
      <div class="row g-3 mb-4">
        <?php
        $stats=[
          ['bi-boxes','var(--jc-azul)','#e8f0fe',$tProd,'Productos Activos','productos.php'],
          ['bi-cart-check','var(--jc-rojo)','#fdecea',$tPed,'Pedidos Totales','pedidos.php'],
          ['bi-calendar-event','#f59e0b','#fffbeb',$tRes,'Citas Pendientes','reservaciones.php'],
          ['bi-cash-coin','#16a34a','#f0fdf4','$'.number_format($tVen,2),'Total Ventas','pedidos.php'],
        ];
        foreach($stats as $s): ?>
        <div class="col-sm-6 col-xl-3">
          <div class="stat-card" style="border-left-color:<?= $s[1] ?>;">
            <div class="d-flex justify-content-between align-items-start mb-2">
              <div class="stat-icon" style="background:<?= $s[2] ?>;"><i class="bi <?= $s[0] ?>" style="color:<?= $s[1] ?>;"></i></div>
            </div>
            <div class="stat-num" style="color:<?= $s[1] ?>;"><?= $s[3] ?></div>
            <div class="stat-lbl"><?= $s[4] ?></div>
            <a href="<?= $s[5] ?>" class="stat-link" style="color:<?= $s[1] ?>;">Ver todos <i class="bi bi-arrow-right"></i></a>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <div class="mb-4 p-3 bg-white rounded-4 border" style="border-color:rgba(15,23,42,.08);">
        <div class="d-flex flex-column flex-md-row justify-content-between gap-3 align-items-start">
          <div>
            <h5 class="mb-1" style="font-weight:800;color:var(--jc-azul-dark);">Control de ventas</h5>
            <p class="mb-0 text-muted" style="font-size:.92rem;">Ver ingresos por día, semana o mes y revisar el producto más vendido en el periodo.</p>
          </div>
          <div class="d-flex gap-2 flex-wrap">
            <?php foreach(['dia'=>'7 días','semana'=>'Semanas','mes'=>'Mes'] as $key=>$label): ?>
              <a href="?period=<?= $key ?>&month=<?= urlencode($month) ?>" class="btn btn-sm <?= $period===$key ? 'btn-jc btn-jc-blue' : 'btn-outline-secondary' ?>"><?= $label ?></a>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="row g-3 align-items-center mt-3">
          <div class="col-md-4">
            <div class="stat-card" style="border-left-color:var(--jc-cian);">
              <div class="stat-num" style="color:var(--jc-cian);">$<?= number_format($tVen,2) ?></div>
              <div class="stat-lbl">Ventas en el periodo</div>
              <div class="mt-2 text-muted" style="font-size:.88rem;"><?= htmlspecialchars($periodLabel) ?></div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="stat-card" style="border-left-color:var(--jc-amarillo);">
              <div class="stat-num" style="color:var(--jc-amarillo);"><?= $topProduct ? htmlspecialchars($topProduct['cantidad_vendida']) : '0' ?></div>
              <div class="stat-lbl">Unidades del producto más vendido</div>
              <div class="mt-2 text-muted" style="font-size:.88rem;"><?= $topProduct ? htmlspecialchars($topProduct['nombre']) : 'Sin ventas aún' ?></div>
            </div>
          </div>
          <div class="col-md-4">
            <form method="GET" class="d-flex gap-2 align-items-center">
              <input type="hidden" name="period" value="mes">
              <label class="mb-0" for="monthPicker" style="font-weight:700;color:var(--jc-azul-dark);font-size:.88rem;">Mes:</label>
              <input id="monthPicker" type="month" name="month" class="form-control form-control-sm" style="max-width:170px;" value="<?= htmlspecialchars($month) ?>">
              <button class="btn btn-sm btn-jc btn-jc-blue">Ver</button>
            </form>
          </div>
        </div>
      </div>
      <div class="jc-card mb-4" style="border-radius:14px;overflow:hidden;">
        <div class="p-3 d-flex justify-content-between align-items-center" style="border-bottom:1px solid var(--jc-borde);background:#fff;">
          <div>
            <div style="font-size:.95rem;font-weight:800;color:var(--jc-azul-dark);margin-bottom:.15rem;"><i class="bi bi-graph-up me-2" style="color:var(--jc-azul);"></i>Ingresos</div>
            <div style="font-size:.82rem;color:#6b7280;">Periodo: <?= $period==='semana' ? 'Semanas' : ($period==='dia' ? 'Últimos 7 días' : 'Mes seleccionado') ?></div>
          </div>
          <span style="font-size:.82rem;color:#475569;font-weight:700;">Total: $<?= number_format($tVen,2) ?></span>
        </div>
        <div class="p-3" style="background:#fff;max-height:230px;">
          <canvas id="ventasChart" height="150" style="width:100%;max-height:180px;"></canvas>
        </div>
      </div>

      <!-- ALERTA STOCK BAJO -->
      <?php if(!empty($stockBajo)): ?>
      <div class="jc-alert jc-alert-warn mb-4">
        <i class="bi bi-exclamation-triangle-fill" style="font-size:1rem;flex-shrink:0;margin-top:2px;"></i>
        <div>
          <strong>Stock bajo en <?= count($stockBajo) ?> producto<?= count($stockBajo)!=1?'s':'' ?>:</strong>
          <?= implode(' · ',array_map(fn($p)=>"<strong>{$p['nombre']}</strong> ({$p['stock']} u.)",$stockBajo)) ?>
          <a href="productos.php" style="display:block;font-size:.82rem;font-weight:700;color:var(--jc-azul-dark);margin-top:4px;">Ir al inventario <i class="bi bi-arrow-right"></i></a>
        </div>
      </div>
      <?php endif; ?>

      <!-- TABLAS -->
      <div class="row g-4">
        <div class="col-lg-6">
          <div class="jc-card" style="border-radius:14px;overflow:hidden;">
            <div class="p-3 d-flex justify-content-between align-items-center" style="border-bottom:1px solid var(--jc-borde);background:#fff;">
              <h6 style="font-family:'Montserrat',sans-serif;font-weight:700;margin:0;color:var(--jc-azul-dark);"><i class="bi bi-cart-check me-2" style="color:var(--jc-azul);"></i>Últimos Pedidos</h6>
              <a href="pedidos.php" style="font-size:.8rem;color:var(--jc-azul);text-decoration:none;font-weight:600;">Ver todos <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="table-responsive">
              <table class="jc-table w-100">
                <thead><tr><th>Ticket</th><th>Cliente</th><th>Total</th><th>Estado</th></tr></thead>
                <tbody>
                  <?php if(empty($pedidos)): ?><tr><td colspan="4" class="text-center text-muted py-3" style="font-size:.88rem;">Sin pedidos</td></tr><?php endif; ?>
                  <?php foreach($pedidos as $p): ?>
                  <tr>
                    <td><a href="ver-pedido.php?id=<?= $p['id'] ?>" style="color:var(--jc-azul);font-weight:700;font-size:.82rem;text-decoration:none;"><?= htmlspecialchars($p['numero_ticket']) ?></a></td>
                    <td style="font-size:.85rem;"><?= htmlspecialchars($p['nombre_cliente']) ?></td>
                    <td style="font-weight:700;color:var(--jc-rojo);font-size:.88rem;">$<?= number_format($p['total'],2) ?></td>
                    <td><span class="badge rounded-pill px-2 est-<?= $p['estado'] ?>" style="font-size:.72rem;"><?= ucfirst($p['estado']) ?></span></td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="jc-card" style="border-radius:14px;overflow:hidden;">
            <div class="p-3 d-flex justify-content-between align-items-center" style="border-bottom:1px solid var(--jc-borde);background:#fff;">
              <h6 style="font-family:'Montserrat',sans-serif;font-weight:700;margin:0;color:var(--jc-azul-dark);"><i class="bi bi-calendar-event me-2" style="color:var(--jc-azul);"></i>Próximas Citas</h6>
              <a href="reservaciones.php" style="font-size:.8rem;color:var(--jc-azul);text-decoration:none;font-weight:600;">Ver todas <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="table-responsive">
              <table class="jc-table w-100">
                <thead><tr><th>Reserva</th><th>Cliente</th><th>Fecha</th><th>Hora</th></tr></thead>
                <tbody>
                  <?php if(empty($reservas)): ?><tr><td colspan="4" class="text-center text-muted py-3" style="font-size:.88rem;">Sin citas próximas</td></tr><?php endif; ?>
                  <?php foreach($reservas as $r): ?>
                  <tr>
                    <td style="font-size:.8rem;font-weight:700;color:var(--jc-azul);"><?= htmlspecialchars($r['numero_reserva']) ?></td>
                    <td style="font-size:.85rem;"><?= htmlspecialchars($r['nombre']) ?></td>
                    <td style="font-size:.85rem;"><?= date('d/m/Y',strtotime($r['fecha_cita'])) ?></td>
                    <td style="font-weight:700;color:var(--jc-rojo);font-size:.85rem;"><?= date('h:i A',strtotime($r['hora_cita'])) ?></td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
  const ventasLabels = <?= json_encode(array_values($chartLabels), JSON_UNESCAPED_UNICODE) ?>;
  const ventasData = <?= json_encode(array_values($chartValues), JSON_NUMERIC_CHECK) ?>;
  const ctx = document.getElementById('ventasChart');
  if(ctx){
    new Chart(ctx, {
      type: 'line',
      data: {
        labels: ventasLabels,
        datasets: [{
          label: 'Ventas',
          data: ventasData,
          borderColor: '#2563eb',
          backgroundColor: 'rgba(37,99,235,0.18)',
          fill: true,
          tension: 0.35,
          pointRadius: 4,
          pointBackgroundColor: '#1d4ed8',
          pointHoverRadius: 6,
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: { display: false },
          tooltip: { mode: 'index', intersect: false }
        },
        scales: {
          x: { grid: { display: false }, ticks: { color: '#334155' } },
          y: { beginAtZero: true, grid: { color: 'rgba(148,163,184,0.16)' }, ticks: { color: '#334155' } }
        }
      }
    });
  }
</script>
