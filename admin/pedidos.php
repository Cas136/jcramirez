<?php
require_once '../includes/config.php'; requireAdmin(); $db=getDB();
if(($_POST['action']??'')==='estado'){
  $ne=$_POST['estado']; $id=(int)$_POST['id'];
  $ac=$db->prepare("SELECT estado FROM pedidos WHERE id=?"); $ac->execute([$id]); $ac=$ac->fetch();
  if($ne==='cancelado'&&$ac&&$ac['estado']!=='cancelado'){
    $it=$db->prepare("SELECT producto_id,cantidad FROM pedido_items WHERE pedido_id=?"); $it->execute([$id]);
    foreach($it->fetchAll() as $i){ $db->prepare("UPDATE productos SET stock=stock+? WHERE id=?")->execute([$i['cantidad'],$i['producto_id']]); }
    $db->prepare("UPDATE pedidos SET estado='cancelado',cancelado_por='admin',motivo_cancelacion='Cancelado por el administrador' WHERE id=?")->execute([$id]);
  } else $db->prepare("UPDATE pedidos SET estado=? WHERE id=?")->execute([$ne,$id]);
  header('Location: pedidos.php?estado='.($_GET['estado']??'todos')); exit;
}
$f=$_GET['estado']??'todos';
$q=trim($_GET['q']??'');
$mes=trim($_GET['mes']??'');
$where=[];
$params=[];
if($f!=='todos'){
  $where[]='estado=?';
  $params[]=$f;
}
if($q!==''){
  $qLike="%$q%";
  $where[]="(numero_ticket LIKE ? OR nombre_cliente LIKE ? OR dui_cliente LIKE ? OR telefono_cliente LIKE ? OR tipo_venta LIKE ? )";
  array_push($params,$qLike,$qLike,$qLike,$qLike,$qLike);
}
if(preg_match('/^\d{4}-\d{2}$/',$mes)){
  $where[]="DATE_FORMAT(creado_en,'%Y-%m')=?";
  $params[]=$mes;
}
$sql="SELECT * FROM pedidos".($where?" WHERE ".implode(' AND ',$where):"")." ORDER BY creado_en DESC";
$stmt=$db->prepare($sql);
$stmt->execute($params);
$pedidos=$stmt->fetchAll();
$cnt=$db->query("SELECT estado,COUNT(*) as n FROM pedidos GROUP BY estado")->fetchAll(PDO::FETCH_KEY_PAIR);
?>
<!DOCTYPE html><html lang="es"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Pedidos — Admin J&C Ramírez</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="<?= SITE_URL ?>/css/style.css">
</head><body>
<div class="d-flex">
  <?php include 'sidebar.php'; ?>
  <div class="jc-admin-content">
    <div class="jc-admin-topbar">
      <span class="jc-admin-title"><i class="bi bi-cart-check me-2"></i>Gestión de Pedidos</span>
      <div class="d-flex gap-1 flex-wrap">
        <?php foreach(['todos'=>'Todos','pendiente'=>'Pendientes','confirmado'=>'Confirmados','entregado'=>'Entregados','cancelado'=>'Cancelados'] as $v=>$l):
          $n=$v==='todos'?array_sum($cnt):($cnt[$v]??0); ?>
        <a href="?estado=<?= $v ?>" class="btn btn-sm <?= $f===$v?'btn-jc btn-jc-blue':'' ?>" style="<?= $f!==$v?'background:#f3f4f6;color:#374151;border:none;':'' ?>font-weight:600;">
          <?= $l ?><?php if($n>0): ?> <span class="badge rounded-pill ms-1" style="background:<?= $f===$v?'rgba(255,255,255,.3)':'var(--jc-azul)' ?>;color:#fff;font-size:.65rem;"><?= $n ?></span><?php endif; ?>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="jc-admin-main">
      <div class="mb-3">
        <form method="GET" class="row g-2 align-items-center">
          <input type="hidden" name="estado" value="<?= htmlspecialchars($f) ?>">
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
            <a href="pedidos.php?estado=<?= htmlspecialchars($f) ?>" class="btn btn-sm btn-outline-secondary">Limpiar</a>
          </div>
        </form>
      </div>
      <div class="jc-card" style="border-radius:14px;overflow:hidden;">
        <div class="table-responsive">
          <table class="jc-table w-100">
            <thead><tr><th>Ticket</th><th>Cliente</th><th>DUI</th><th>Teléfono</th><th>Tipo</th><th>Total</th><th>Fecha</th><th>Estado</th><th>Acciones</th></tr></thead>
            <tbody>
              <?php if(empty($pedidos)): ?><tr><td colspan="9" class="text-center py-4 text-muted" style="font-size:.88rem;">Sin pedidos en este filtro.</td></tr><?php endif; ?>
              <?php foreach($pedidos as $p): ?>
              <tr>
                <td>
                  <a href="ver-pedido.php?id=<?= $p['id'] ?>" style="color:var(--jc-azul);font-weight:700;font-size:.82rem;text-decoration:none;"><?= htmlspecialchars($p['numero_ticket']) ?></a>
                  <?php if($p['estado']==='cancelado'&&$p['motivo_cancelacion']): ?>
                  <div style="font-size:.7rem;color:var(--jc-rojo);max-width:110px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" title="<?= htmlspecialchars($p['motivo_cancelacion']) ?>"><i class="bi bi-chat-text"></i> <?= htmlspecialchars($p['motivo_cancelacion']) ?></div>
                  <?php endif; ?>
                </td>
                <td style="font-weight:600;font-size:.85rem;"><?= htmlspecialchars($p['nombre_cliente']) ?></td>
                <td style="font-size:.82rem;"><?= htmlspecialchars($p['dui_cliente']) ?></td>
                <td style="font-size:.82rem;"><a href="tel:<?= $p['telefono_cliente'] ?>" style="color:var(--jc-azul);text-decoration:none;font-weight:600;"><?= htmlspecialchars($p['telefono_cliente']) ?></a></td>
                <td>
                  <span class="badge rounded-pill" style="font-size:.7rem;<?= $p['tipo_venta']==='mayoreo'?'background:#fdecea;color:var(--jc-rojo);':'background:#e8f0fe;color:var(--jc-azul);' ?>">
                    <?= strtoupper($p['tipo_venta']) ?>
                  </span>
                </td>
                <td style="font-weight:700;color:var(--jc-rojo);font-size:.88rem;">$<?= number_format($p['total'],2) ?></td>
                <td style="font-size:.8rem;"><?= date('d/m/Y H:i',strtotime($p['creado_en'])) ?></td>
                <td><span class="badge rounded-pill px-2 est-<?= $p['estado'] ?>" style="font-size:.72rem;"><?= ucfirst($p['estado']) ?></span></td>
                <td>
                  <div class="d-flex gap-1 flex-wrap">
                    <a href="ver-pedido.php?id=<?= $p['id'] ?>" class="btn btn-jc btn-jc-blue btn-sm"><i class="bi bi-eye"></i></a>
                    <?php if(!in_array($p['estado'],['cancelado','entregado'])): ?>
                    <form method="POST" class="d-inline">
                      <input type="hidden" name="action" value="estado"><input type="hidden" name="id" value="<?= $p['id'] ?>">
                      <select name="estado" class="form-select form-select-sm" style="width:auto;font-size:.78rem;border:1.5px solid var(--jc-borde);border-radius:8px;" onchange="this.form.submit()">
                        <?php foreach(['pendiente','confirmado','entregado','cancelado'] as $est): ?><option value="<?= $est ?>" <?= $p['estado']===$est?'selected':'' ?>><?= ucfirst($est) ?></option><?php endforeach; ?>
                      </select>
                    </form>
                    <?php endif; ?>
                  </div>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
