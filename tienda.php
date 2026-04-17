<?php
require_once 'includes/config.php';
define('CURRENT_PAGE','tienda'); $pageTitle='Tienda';
$db=getDB();
$cat=isset($_GET['cat'])?(int)$_GET['cat']:0;
$buscar=isset($_GET['q'])?trim($_GET['q']):'';
$where="WHERE p.activo=1"; $params=[];
if($cat>0){$where.=" AND p.categoria_id=?"; $params[]=$cat;}
if($buscar){$where.=" AND (p.nombre LIKE ? OR p.codigo LIKE ? OR p.descripcion LIKE ?)"; $params[]="%$buscar%"; $params[]="%$buscar%"; $params[]="%$buscar%";}
$stmt=$db->prepare("SELECT p.*,c.nombre as cat_nombre FROM productos p LEFT JOIN categorias c ON p.categoria_id=c.id $where ORDER BY p.nombre");
$stmt->execute($params); $productos=$stmt->fetchAll();
$categorias=$db->query("SELECT * FROM categorias ORDER BY nombre")->fetchAll();
?>
<?php include 'includes/header.php'; ?>

<!-- Page Hero -->
<section class="jc-page-hero py-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 text-center">
        <h1><i class="bi bi-shop me-2"></i>Nuestra <span class="accent">Tienda</span></h1>
        <p class="mb-4">Repuestos y accesorios para tu moto al mejor precio</p>
        <form method="GET" class="d-flex gap-2 justify-content-center" style="max-width:500px;margin:0 auto;">
          <input type="text" name="q" value="<?= htmlspecialchars($buscar) ?>"
            placeholder="Buscar producto o código..."
            class="jc-input" style="border-radius:50px;">
          <button class="btn btn-jc btn-jc-yellow px-4" type="submit" style="border-radius:50px;">
            <i class="bi bi-search"></i>
          </button>
          <?php if($buscar||$cat): ?>
          <a href="tienda.php" class="btn btn-jc btn-jc-ghost" style="border-radius:50px;">
            <i class="bi bi-x-lg"></i>
          </a>
          <?php endif; ?>
        </form>
      </div>
    </div>
  </div>
</section>

<!-- Contenido principal -->
<section class="py-5">
  <div class="container">
    <div class="row g-4">

      <!-- Sidebar Filtros -->
      <div class="col-lg-3">
        <div class="jc-card p-3 sticky-top" style="top:80px;">
          <h6 class="jc-label mb-3">
            <i class="bi bi-funnel me-1" style="color:var(--jc-rojo);"></i>Categorías
          </h6>
          <div class="d-flex flex-column gap-1">
            <a href="tienda.php<?= $buscar?'?q='.urlencode($buscar):'' ?>"
              class="d-flex align-items-center gap-2 p-2 rounded-3 text-decoration-none"
              style="font-size:.88rem;<?= $cat===0?'background:var(--jc-azul-dark);color:#fff;font-weight:700;':'color:var(--jc-muted);' ?>">
              <i class="bi bi-grid-3x3-gap"></i>Todos los productos
            </a>
            <?php foreach($categorias as $c): ?>
            <a href="tienda.php?cat=<?= $c['id'] ?><?= $buscar?'&q='.urlencode($buscar):'' ?>"
              class="d-flex align-items-center gap-2 p-2 rounded-3 text-decoration-none"
              style="font-size:.88rem;<?= $cat==$c['id']?'background:var(--jc-azul-dark);color:#fff;font-weight:700;':'color:var(--jc-muted);' ?>">
              <i class="bi bi-tag"></i><?= htmlspecialchars($c['nombre']) ?>
            </a>
            <?php endforeach; ?>
          </div>
          <div style="height:1px;background:var(--jc-borde);margin:1rem 0;"></div>
          <div class="rounded-3 p-3" style="background:#eff6ff;font-size:.8rem;color:var(--jc-azul-dark);">
            <i class="bi bi-info-circle me-1"></i><strong>Precio Mayoreo</strong><br>
            Se aplica automáticamente según cantidad mínima por producto.
          </div>
        </div>
      </div>

      <!-- Productos -->
      <div class="col-lg-9">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <span style="font-size:.88rem;color:var(--jc-muted);">
            <i class="bi bi-box-seam me-1"></i>
            <strong><?= count($productos) ?></strong> producto<?= count($productos)!=1?'s':'' ?>
            <?= $buscar?" para <em>«".htmlspecialchars($buscar)."»</em>":'disponibles' ?>
          </span>
        </div>

        <?php if(empty($productos)): ?>
        <div class="jc-card text-center py-5">
          <i class="bi bi-search" style="font-size:3.5rem;color:var(--jc-borde);"></i>
          <h5 class="mt-3" style="color:var(--jc-muted);">No encontramos productos</h5>
          <p style="font-size:.88rem;color:var(--jc-muted);">Intentá con otros términos de búsqueda</p>
          <a href="tienda.php" class="btn btn-jc btn-jc-blue mt-2">Ver todos los productos</a>
        </div>
        <?php else: ?>
        <div class="row g-4">
          <?php foreach($productos as $p):
            $s=(int)$p['stock'];
            $sC=$s===0?'#dc2626':($s<=3?'#f97316':($s<=10?'#eab308':'#22c55e'));
            $sW=min(100,($s/max(1,50))*100);
            $sL=$s===0?'Sin stock':($s<=3?"Solo $s und.":($s<=10?"$s und. disponibles":"Disponible"));
          ?>
          <div class="col-sm-6 col-xl-4">
            <div class="jc-prod-card">
              <div class="jc-prod-img">
                <?php if($p['foto']): ?>
                <img src="images/productos/<?= htmlspecialchars($p['foto']) ?>" alt="<?= htmlspecialchars($p['nombre']) ?>">
                <?php else: ?>
                <i class="bi bi-gear-fill" style="font-size:3.5rem;color:var(--jc-azul);opacity:.18;"></i>
                <?php endif; ?>
                <span class="badge-cod position-absolute" style="top:10px;left:10px;"><?= htmlspecialchars($p['codigo']) ?></span>
                <?php if($s<=3&&$s>0): ?>
                <span class="position-absolute" style="top:10px;right:10px;background:var(--jc-amarillo);color:var(--jc-azul-dark);font-size:.68rem;font-weight:800;padding:3px 9px;border-radius:20px;">¡Últimas!</span>
                <?php elseif($s===0): ?>
                <span class="position-absolute" style="top:10px;right:10px;background:var(--jc-rojo);color:#fff;font-size:.68rem;font-weight:800;padding:3px 9px;border-radius:20px;">Sin stock</span>
                <?php endif; ?>
              </div>
              <div class="jc-prod-body">
                <div style="font-size:.72rem;color:#9ca3af;margin-bottom:.2rem;"><?= htmlspecialchars($p['cat_nombre']??'General') ?></div>
                <div class="jc-prod-name"><?= htmlspecialchars($p['nombre']) ?></div>
                <div class="jc-prod-desc"><?= htmlspecialchars(substr($p['descripcion'],0,85)) ?><?= strlen($p['descripcion'])>85?'...':'' ?></div>
                <div class="d-flex gap-1 flex-wrap mb-2">
                  <span class="badge-det">Detalle $<?= number_format($p['precio_detalle'],2) ?></span>
                  <span class="badge-may">Mayor (+<?= $p['min_mayoreo'] ?>u) $<?= number_format($p['precio_mayoreo'],2) ?></span>
                </div>
                <div class="mb-3">
                  <div class="d-flex justify-content-between mb-1">
                    <span class="jc-stock-txt" style="color:<?= $sC ?>;"><?= $sL ?></span>
                    <?php if($s>0&&$s<=10): ?><span style="font-size:.68rem;color:var(--jc-rojo);font-weight:700;"><i class="bi bi-lightning-fill"></i>¡Pocos!</span><?php endif; ?>
                  </div>
                  <div class="jc-stock-bar"><div class="jc-stock-fill" style="width:<?= $sW ?>%;background:<?= $sC ?>;"></div></div>
                </div>
                <?php if($s>0): ?>
                <button class="btn btn-jc btn-jc-red w-100 btn-sm"
                  onclick="agregarAlCarrito(<?= $p['id'] ?>,'<?= htmlspecialchars(addslashes($p['nombre'])) ?>',<?= $p['precio_detalle'] ?>,<?= $p['precio_mayoreo'] ?>,<?= $p['min_mayoreo'] ?>)">
                  <i class="bi bi-cart-plus me-1"></i>Agregar al carrito
                </button>
                <?php else: ?>
                <button class="btn btn-jc w-100 btn-sm" disabled
                  style="background:#f3f4f6;color:#9ca3af;cursor:not-allowed;">
                  <i class="bi bi-x-circle me-1"></i>Sin disponibilidad
                </button>
                <?php endif; ?>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>

      </div><!-- /col productos -->
    </div><!-- /row -->
  </div><!-- /container -->
</section>

<?php include 'includes/footer.php'; ?>
