<?php
require_once '../includes/config.php'; requireAdmin(); $db=getDB();
$error=''; $success='';
$id=(int)($_GET['id']??0);
$prod=$db->prepare("SELECT * FROM productos WHERE id=?"); $prod->execute([$id]); $prod=$prod->fetch();
if(!$prod){header('Location: productos.php');exit;}
$categorias=$db->query("SELECT * FROM categorias ORDER BY nombre")->fetchAll();
if($_SERVER['REQUEST_METHOD']==='POST'){
  $nombre=trim($_POST['nombre']??''); $descripcion=trim($_POST['descripcion']??'');
  $precio_detalle=floatval($_POST['precio_detalle']??0); $precio_mayoreo=floatval($_POST['precio_mayoreo']??0);
  $min_mayoreo=(int)($_POST['min_mayoreo']??10); $stock=(int)($_POST['stock']??0);
  $categoria_id=(int)($_POST['categoria_id']??0)?:null;
  if(!$nombre||$precio_detalle<=0||$precio_mayoreo<=0){ $error='Completá todos los campos requeridos.'; }
  else{
    $foto=$prod['foto'];
    if(!empty($_FILES['foto']['name'])){
      $ext=strtolower(pathinfo($_FILES['foto']['name'],PATHINFO_EXTENSION));
      if(in_array($ext,['jpg','jpeg','png','webp','gif'])){
        $dir=__DIR__.'/../images/productos/';
        if(!is_dir($dir)) mkdir($dir,0755,true);
        $foto=uniqid('prod_').'.'.$ext;
        move_uploaded_file($_FILES['foto']['tmp_name'],$dir.$foto);
      }
    }
    $db->prepare("UPDATE productos SET nombre=?,descripcion=?,precio_detalle=?,precio_mayoreo=?,min_mayoreo=?,stock=?,categoria_id=?,foto=? WHERE id=?")->execute([$nombre,$descripcion,$precio_detalle,$precio_mayoreo,$min_mayoreo,$stock,$categoria_id,$foto,$id]);
    $success='Producto actualizado correctamente.';
    $prod=$db->prepare("SELECT * FROM productos WHERE id=?"); $prod->execute([$id]); $prod=$prod->fetch();
  }
}
?>
<!DOCTYPE html><html lang="es"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Editar Producto — Admin J&C Ramírez</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="<?= SITE_URL ?>/css/style.css">
</head><body>
<div class="d-flex">
  <?php include 'sidebar.php'; ?>
  <div class="jc-admin-content">
    <div class="jc-admin-topbar">
      <span class="jc-admin-title"><i class="bi bi-pencil me-2"></i>Editar Producto</span>
      <a href="productos.php" class="btn btn-sm" style="background:#f3f4f6;color:#374151;border:none;font-weight:600;"><i class="bi bi-arrow-left me-1"></i>Volver</a>
    </div>
    <div class="jc-admin-main">
      <div style="max-width:720px;">
        <?php if($error): ?><div class="jc-alert jc-alert-err mb-3"><i class="bi bi-exclamation-triangle-fill"></i><?= $error ?></div><?php endif; ?>
        <?php if($success): ?><div class="jc-alert jc-alert-ok mb-3"><i class="bi bi-check-circle-fill"></i><?= $success ?></div><?php endif; ?>
        <div class="jc-card" style="border-radius:16px;overflow:hidden;">
          <!-- Header con info del producto -->
          <div style="background:linear-gradient(120deg,var(--jc-azul-dark),var(--jc-azul));padding:1rem 1.5rem;display:flex;align-items:center;gap:14px;">
            <?php if($prod['foto']): ?>
            <img src="<?= SITE_URL ?>/images/productos/<?= htmlspecialchars($prod['foto']) ?>" style="width:52px;height:52px;object-fit:cover;border-radius:10px;border:2px solid rgba(255,255,255,.3);">
            <?php else: ?>
            <div style="width:52px;height:52px;background:rgba(255,255,255,.12);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;">🔩</div>
            <?php endif; ?>
            <div>
              <div style="font-family:'Bebas Neue',cursive;font-size:1rem;color:var(--jc-amarillo);letter-spacing:1.5px;"><?= htmlspecialchars($prod['codigo']) ?></div>
              <div style="font-weight:700;color:#fff;font-size:.95rem;"><?= htmlspecialchars($prod['nombre']) ?></div>
            </div>
          </div>
          <div style="padding:1.5rem;">
            <form method="POST" enctype="multipart/form-data">
              <div class="row g-3">
                <div class="col-12">
                  <label class="jc-label">Nombre del producto *</label>
                  <input type="text" name="nombre" class="jc-input" required value="<?= htmlspecialchars($prod['nombre']) ?>">
                </div>
                <div class="col-md-6">
                  <label class="jc-label">Categoría</label>
                  <select name="categoria_id" class="jc-input">
                    <option value="">— Sin categoría —</option>
                    <?php foreach($categorias as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= $prod['categoria_id']==$c['id']?'selected':'' ?>><?= htmlspecialchars($c['nombre']) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="col-md-6">
                  <label class="jc-label">Stock actual</label>
                  <input type="number" name="stock" class="jc-input" min="0" value="<?= $prod['stock'] ?>">
                </div>
                <div class="col-12">
                  <label class="jc-label">Descripción</label>
                  <textarea name="descripcion" class="jc-input"><?= htmlspecialchars($prod['descripcion']) ?></textarea>
                </div>
                <div class="col-md-6">
                  <label class="jc-label">Precio Detalle ($)</label>
                  <input type="number" name="precio_detalle" class="jc-input" step="0.01" min="0.01" value="<?= $prod['precio_detalle'] ?>">
                </div>
                <div class="col-md-6">
                  <label class="jc-label">Precio Mayoreo ($)</label>
                  <input type="number" name="precio_mayoreo" class="jc-input" step="0.01" min="0.01" value="<?= $prod['precio_mayoreo'] ?>">
                </div>
                <div class="col-md-6">
                  <label class="jc-label">Mínimo para Mayoreo</label>
                  <input type="number" name="min_mayoreo" class="jc-input" min="1" value="<?= $prod['min_mayoreo'] ?>">
                </div>
                <div class="col-md-6">
                  <label class="jc-label">Nueva foto (opcional)</label>
                  <input type="file" name="foto" class="jc-input" accept="image/*" style="padding:.5rem .9rem;">
                  <small style="color:var(--jc-muted);font-size:.75rem;">Dejá vacío para mantener la foto actual.</small>
                </div>
              </div>
              <div style="border-top:1px solid var(--jc-borde);padding-top:1.25rem;margin-top:1.25rem;display:flex;gap:.75rem;">
                <button type="submit" class="btn btn-jc btn-jc-blue"><i class="bi bi-save me-1"></i>Guardar Cambios</button>
                <a href="productos.php" class="btn btn-sm" style="background:#f3f4f6;color:#374151;border:none;font-weight:600;padding:.65rem 1.25rem;">Cancelar</a>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
