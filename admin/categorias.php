<?php
require_once '../includes/config.php'; requireAdmin(); $db=getDB();
$error=''; $success='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  if($_POST['action']==='crear'){
    $nombre=trim($_POST['nombre']??''); $desc=trim($_POST['descripcion']??'');
    if($nombre){ $db->prepare("INSERT INTO categorias (nombre,descripcion) VALUES(?,?)")->execute([$nombre,$desc]); $success='Categoría creada correctamente.'; }
    else{ $error='El nombre es requerido.'; }
  } elseif($_POST['action']==='eliminar'){
    $db->prepare("DELETE FROM categorias WHERE id=?")->execute([(int)$_POST['id']]); $success='Categoría eliminada.';
  }
}
$categorias=$db->query("SELECT c.*,COUNT(p.id) as total_prods FROM categorias c LEFT JOIN productos p ON p.categoria_id=c.id GROUP BY c.id ORDER BY c.nombre")->fetchAll();
?>
<!DOCTYPE html><html lang="es"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Categorías — Admin J&C Ramírez</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="<?= SITE_URL ?>/css/style.css">
</head><body>
<div class="d-flex">
  <?php include 'sidebar.php'; ?>
  <div class="jc-admin-content">
    <div class="jc-admin-topbar">
      <span class="jc-admin-title"><i class="bi bi-tags me-2"></i>Categorías</span>
    </div>
    <div class="jc-admin-main">
      <div class="row g-4" style="align-items:start;">
        <!-- Formulario -->
        <div class="col-lg-5">
          <div class="jc-card" style="border-radius:16px;overflow:hidden;">
            <div style="background:linear-gradient(120deg,var(--jc-azul-dark),var(--jc-azul));padding:1rem 1.5rem;color:#fff;font-family:'Montserrat',sans-serif;font-weight:800;font-size:.95rem;display:flex;align-items:center;gap:8px;">
              <i class="bi bi-plus-circle" style="opacity:.8;"></i>Nueva Categoría
            </div>
            <div style="padding:1.5rem;">
              <?php if($error): ?><div class="jc-alert jc-alert-err mb-3"><i class="bi bi-exclamation-triangle-fill"></i><?= htmlspecialchars($error) ?></div><?php endif; ?>
              <?php if($success): ?><div class="jc-alert jc-alert-ok mb-3"><i class="bi bi-check-circle-fill"></i><?= htmlspecialchars($success) ?></div><?php endif; ?>
              <form method="POST">
                <input type="hidden" name="action" value="crear">
                <div class="mb-3">
                  <label class="jc-label">Nombre *</label>
                  <input type="text" name="nombre" class="jc-input" required placeholder="Ej: Frenos">
                </div>
                <div class="mb-3">
                  <label class="jc-label">Descripción</label>
                  <textarea name="descripcion" class="jc-input" placeholder="Descripción opcional (corta)"></textarea>
                </div>
                <button type="submit" class="btn btn-jc btn-jc-blue w-100"><i class="bi bi-plus-circle me-1"></i>Crear Categoría</button>
              </form>
            </div>
          </div>
        </div>

        <!-- Lista -->
        <div class="col-lg-7">
          <div class="jc-card" style="border-radius:16px;overflow:hidden;">
            <div style="padding:1rem 1.5rem;border-bottom:1px solid var(--jc-borde);font-family:'Montserrat',sans-serif;font-weight:800;color:var(--jc-azul-dark);font-size:.95rem;display:flex;align-items:center;gap:8px;">
              <i class="bi bi-list-ul" style="color:var(--jc-azul);"></i>Categorías Existentes
              <span class="badge rounded-pill ms-auto" style="background:var(--jc-azul);color:#fff;font-size:.7rem;"><?= count($categorias) ?></span>
            </div>
            <div class="table-responsive">
              <table class="jc-table w-100">
                <thead><tr><th>Nombre</th><th>Descripción</th><th style="text-align:center;">Productos</th><th>Acción</th></tr></thead>
                <tbody>
                  <?php if(empty($categorias)): ?><tr><td colspan="4" class="text-center text-muted py-4" style="font-size:.88rem;">Sin categorías creadas</td></tr><?php endif; ?>
                  <?php foreach($categorias as $c): ?>
                  <tr>
                    <td style="font-weight:700;color:var(--jc-azul-dark);"><?= htmlspecialchars($c['nombre']) ?></td>
                    <td style="font-size:.83rem;color:var(--jc-muted);"><?= htmlspecialchars($c['descripcion']?:'—') ?></td>
                    <td style="text-align:center;">
                      <span class="badge rounded-pill" style="background:<?= $c['total_prods']>0?'#e8f0fe':'#f3f4f6' ?>;color:<?= $c['total_prods']>0?'var(--jc-azul)':'#9ca3af' ?>;font-size:.75rem;font-weight:700;"><?= $c['total_prods'] ?></span>
                    </td>
                    <td>
                      <?php if($c['total_prods']==0): ?>
                      <form method="POST" onsubmit="return confirm('¿Eliminar esta categoría?')" class="d-inline">
                        <input type="hidden" name="action" value="eliminar">
                        <input type="hidden" name="id" value="<?= $c['id'] ?>">
                        <button type="submit" class="btn btn-sm" style="background:#fee2e2;color:#991b1b;border:none;border-radius:7px;font-weight:700;"><i class="bi bi-trash3"></i></button>
                      </form>
                      <?php else: ?>
                      <span style="font-size:.75rem;color:#9ca3af;font-style:italic;">En uso</span>
                      <?php endif; ?>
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
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
