<?php
require_once '../includes/config.php'; requireAdmin(); $db=getDB();
if(($_POST['action']??'')==='toggle'){ $db->prepare("UPDATE productos SET activo=NOT activo WHERE id=?")->execute([(int)$_POST['id']]); header('Location: productos.php'); exit; }
$productos=$db->query("SELECT p.*,c.nombre as cat FROM productos p LEFT JOIN categorias c ON p.categoria_id=c.id ORDER BY p.nombre")->fetchAll();
$criticos=array_filter($productos,fn($p)=>$p['activo']&&(int)$p['stock']<=5);
?>
<!DOCTYPE html><html lang="es"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Productos — Admin J&C Ramírez</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="<?= SITE_URL ?>/css/style.css">
</head><body>
<div class="d-flex">
  <?php include 'sidebar.php'; ?>
  <div class="jc-admin-content">
    <div class="jc-admin-topbar">
      <span class="jc-admin-title"><i class="bi bi-boxes me-2"></i>Inventario de Productos</span>
      <a href="producto-nuevo.php" class="btn btn-jc btn-jc-blue btn-sm"><i class="bi bi-plus-circle me-1"></i>Nuevo Producto</a>
    </div>
    <div class="jc-admin-main">
      <?php if(!empty($criticos)): ?>
      <div class="jc-alert jc-alert-warn mb-3">
        <i class="bi bi-exclamation-triangle-fill" style="font-size:1rem;flex-shrink:0;margin-top:2px;"></i>
        <div style="font-size:.88rem;">
          <strong>Stock crítico en <?= count($criticos) ?> producto<?= count($criticos)!=1?'s':'' ?>:</strong>
          <?= implode(', ',array_map(fn($p)=>"<strong>{$p['nombre']}</strong> ({$p['stock']} u.)",$criticos)) ?>
        </div>
      </div>
      <?php endif; ?>
      <div class="jc-card" style="border-radius:14px;overflow:hidden;">
        <div class="table-responsive">
          <table class="jc-table w-100">
            <thead><tr><th>Código</th><th>Foto</th><th>Producto</th><th>Categoría</th><th>P. Detalle</th><th>P. Mayoreo</th><th>Stock</th><th>Estado</th><th>Acciones</th></tr></thead>
            <tbody>
              <?php if(empty($productos)): ?><tr><td colspan="9" class="text-center py-4 text-muted" style="font-size:.88rem;">Sin productos. <a href="producto-nuevo.php">Agregar</a></td></tr><?php endif; ?>
              <?php foreach($productos as $p):
                $s=(int)$p['stock'];
                if($s===0){$c='#dc2626';$w=0;$l='Agotado';}
                elseif($s<=3){$c='#f97316';$w=12;$l="Crítico ($s)";}
                elseif($s<=10){$c='#eab308';$w=32;$l="Bajo ($s)";}
                elseif($s<=30){$c='#22c55e';$w=60;$l="Normal ($s)";}
                else{$c='#16a34a';$w=100;$l="Bueno ($s)";}
              ?>
              <tr style="<?= $s===0&&$p['activo']?'background:#fff8f8;':'' ?>">
                <td><span style="font-family:'Montserrat',sans-serif;font-size:.78rem;font-weight:700;color:var(--jc-azul);"><?= htmlspecialchars($p['codigo']) ?></span></td>
                <td><?php if($p['foto']): ?><img src="<?= SITE_URL ?>/images/productos/<?= htmlspecialchars($p['foto']) ?>" style="width:40px;height:40px;object-fit:cover;border-radius:8px;border:1px solid var(--jc-borde);"><?php else: ?><div style="width:40px;height:40px;background:#f3f4f6;border-radius:8px;display:flex;align-items:center;justify-content:center;"><i class="bi bi-gear-fill text-muted"></i></div><?php endif; ?></td>
                <td>
                  <div style="font-weight:600;font-size:.88rem;color:var(--jc-azul-dark);"><?= htmlspecialchars($p['nombre']) ?></div>
                  <div style="font-size:.75rem;color:#9ca3af;"><?= htmlspecialchars(substr($p['descripcion'],0,45)) ?>...</div>
                </td>
                <td style="font-size:.85rem;"><?= htmlspecialchars($p['cat']??'—') ?></td>
                <td style="font-weight:700;color:var(--jc-azul);font-size:.88rem;">$<?= number_format($p['precio_detalle'],2) ?></td>
                <td style="font-weight:700;color:var(--jc-rojo);font-size:.88rem;">$<?= number_format($p['precio_mayoreo'],2) ?></td>
                <td style="min-width:110px;">
                  <div style="height:6px;background:#e5e7eb;border-radius:3px;overflow:hidden;margin-bottom:4px;">
                    <div style="height:100%;width:<?= $w ?>%;background:<?= $c ?>;border-radius:3px;"></div>
                  </div>
                  <span style="font-size:.72rem;font-weight:700;color:<?= $c ?>;"><?= $l ?></span>
                </td>
                <td>
                  <span class="badge rounded-pill" style="font-size:.72rem;<?= $p['activo']?'background:#d1fae5;color:#065f46;':'background:#fee2e2;color:#991b1b;' ?>">
                    <?= $p['activo']?'Activo':'Inactivo' ?>
                  </span>
                </td>
                <td>
                  <div class="d-flex gap-1">
                    <a href="producto-editar.php?id=<?= $p['id'] ?>" class="btn btn-jc btn-jc-blue btn-sm"><i class="bi bi-pencil"></i></a>
                    <form method="POST" class="d-inline">
                      <input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= $p['id'] ?>">
                      <button type="submit" class="btn btn-sm" style="background:<?= $p['activo']?'#fef3c7':'#d1fae5' ?>;color:<?= $p['activo']?'#92400e':'#065f46' ?>;border:none;border-radius:7px;font-weight:700;">
                        <i class="bi bi-<?= $p['activo']?'pause':'play' ?>-fill"></i>
                      </button>
                    </form>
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
