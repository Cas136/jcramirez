<?php
require_once '../includes/config.php';
requireLogin(); define('CURRENT_PAGE','perfil'); $pageTitle='Mi Perfil';
$db=getDB(); $error=''; $success='';
$u=$db->prepare("SELECT * FROM usuarios WHERE id=?"); $u->execute([$_SESSION['usuario_id']]); $u=$u->fetch();
if($_SERVER['REQUEST_METHOD']==='POST'){
  $act=$_POST['action']??'';
  if($act==='perfil'){
    $n=trim($_POST['nombre']??''); $t=trim($_POST['telefono']??''); $d=trim($_POST['dui']??'');
    if(!$n||!$t||!$d) $error='Todos los campos son obligatorios.';
    else{ $db->prepare("UPDATE usuarios SET nombre=?,telefono=?,dui=? WHERE id=?")->execute([$n,$t,$d,$_SESSION['usuario_id']]); $_SESSION['nombre']=$n; $success='Perfil actualizado.'; $u['nombre']=$n;$u['telefono']=$t;$u['dui']=$d; }
  } elseif($act==='password'){
    $a=$_POST['password_actual']??''; $nv=$_POST['password_nueva']??''; $c=$_POST['password_confirm']??'';
    if(!password_verify($a,$u['password'])) $error='La contraseña actual no es correcta.';
    elseif(strlen($nv)<6) $error='La nueva contraseña debe tener al menos 6 caracteres.';
    elseif($nv!==$c) $error='Las contraseñas no coinciden.';
    else{ $db->prepare("UPDATE usuarios SET password=? WHERE id=?")->execute([password_hash($nv,PASSWORD_DEFAULT),$_SESSION['usuario_id']]); $success='Contraseña actualizada.'; }
  }
}
$tPed=$db->prepare("SELECT COUNT(*) FROM pedidos WHERE usuario_id=?"); $tPed->execute([$_SESSION['usuario_id']]); $tPed=$tPed->fetchColumn();
$tGas=$db->prepare("SELECT COALESCE(SUM(total),0) FROM pedidos WHERE usuario_id=? AND estado!='cancelado'"); $tGas->execute([$_SESSION['usuario_id']]); $tGas=$tGas->fetchColumn();
$tPend=$db->prepare("SELECT COUNT(*) FROM pedidos WHERE usuario_id=? AND estado='pendiente'"); $tPend->execute([$_SESSION['usuario_id']]); $tPend=$tPend->fetchColumn();
?>
<?php include '../includes/header.php'; ?>

<div style="background:linear-gradient(135deg,var(--jc-azul-dark),var(--jc-azul));padding:3.5rem 1.5rem;text-align:center;color:#fff;">
  <div style="width:84px;height:84px;background:var(--jc-amarillo);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:2.2rem;margin:0 auto .9rem;border:4px solid rgba(255,255,255,.25);font-family:'Montserrat',sans-serif;font-weight:900;color:var(--jc-azul-dark);">
    <?= strtoupper(mb_substr($u['nombre'],0,1)) ?>
  </div>
  <h2 style="font-family:'Montserrat',sans-serif;font-weight:900;margin-bottom:.2rem;"><?= htmlspecialchars($u['nombre']) ?></h2>
  <p style="color:rgba(255,255,255,.65);font-size:.88rem;"><i class="bi bi-calendar3 me-1"></i>Cliente desde <?= date('d/m/Y',strtotime($u['creado_en'])) ?></p>
  <?php if($tPend>0): ?>
  <span style="display:inline-block;margin-top:.5rem;background:var(--jc-amarillo);color:var(--jc-azul-dark);padding:5px 18px;border-radius:20px;font-weight:700;font-size:.85rem;">
    <i class="bi bi-clock me-1"></i><?= $tPend ?> pedido<?= $tPend!=1?'s':'' ?> pendiente<?= $tPend!=1?'s':'' ?>
  </span>
  <?php endif; ?>
</div>

<div class="container py-4" style="max-width:960px;">
  <!-- Stats -->
  <div class="row g-3 mb-4">
    <div class="col-4">
      <div class="card-jc p-3 text-center" style="border-top:4px solid var(--jc-azul);">
        <div style="font-family:'Montserrat',sans-serif;font-size:2.4rem;font-weight:900;color:var(--jc-azul);line-height:1;"><?= $tPed ?></div>
        <div style="font-size:.75rem;color:#6b7280;text-transform:uppercase;letter-spacing:1px;font-weight:600;margin-top:.2rem;">Pedidos</div>
      </div>
    </div>
    <div class="col-4">
      <div class="card-jc p-3 text-center" style="border-top:4px solid var(--jc-rojo);">
        <div style="font-family:'Montserrat',sans-serif;font-size:1.7rem;font-weight:900;color:var(--jc-rojo);line-height:1;">$<?= number_format($tGas,2) ?></div>
        <div style="font-size:.75rem;color:#6b7280;text-transform:uppercase;letter-spacing:1px;font-weight:600;margin-top:.2rem;">Gastado</div>
      </div>
    </div>
    <div class="col-4">
      <div class="card-jc p-3 text-center" style="border-top:4px solid var(--jc-amarillo);">
        <div style="font-family:'Montserrat',sans-serif;font-size:2.4rem;font-weight:900;color:#92400e;line-height:1;"><?= $tPend ?></div>
        <div style="font-size:.75rem;color:#6b7280;text-transform:uppercase;letter-spacing:1px;font-weight:600;margin-top:.2rem;">Pendientes</div>
      </div>
    </div>
  </div>

  <?php if($error): ?><div class="alert-jc-error mb-3"><i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <?php if($success): ?><div class="alert-jc-success mb-3"><i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($success) ?></div><?php endif; ?>

  <div class="row g-4">
    <!-- Editar datos -->
    <div class="col-md-6">
      <div class="card-jc p-4">
        <h5 style="font-family:'Montserrat',sans-serif;font-weight:700;color:var(--jc-azul-dark);margin-bottom:1.25rem;"><i class="bi bi-pencil-square me-2"></i>Editar mis datos</h5>
        <form method="POST">
          <input type="hidden" name="action" value="perfil">
          <div class="mb-3">
            <label class="form-label-jc">Nombre completo *</label>
            <div class="input-group"><span class="input-group-text"><i class="bi bi-person"></i></span>
            <input type="text" name="nombre" class="form-control form-control-jc" required value="<?= htmlspecialchars($u['nombre']) ?>"></div>
          </div>
          <div class="mb-3">
            <label class="form-label-jc">Correo electrónico</label>
            <div class="input-group"><span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" class="form-control" value="<?= htmlspecialchars($u['correo']) ?>" disabled style="background:#f9fafb;color:#9ca3af;"></div>
            <small class="text-muted" style="font-size:.75rem;"><i class="bi bi-lock me-1"></i>El correo no puede modificarse.</small>
          </div>
          <div class="mb-3">
            <label class="form-label-jc">Teléfono *</label>
            <div class="input-group"><span class="input-group-text"><i class="bi bi-telephone"></i></span>
            <input type="tel" name="telefono" class="form-control form-control-jc" required placeholder="0000-0000" value="<?= htmlspecialchars($u['telefono']??'') ?>"></div>
          </div>
          <div class="mb-4">
            <label class="form-label-jc">DUI *</label>
            <div class="input-group"><span class="input-group-text"><i class="bi bi-card-text"></i></span>
            <input type="text" name="dui" class="form-control form-control-jc" required placeholder="00000000-0" value="<?= htmlspecialchars($u['dui']??'') ?>"></div>
          </div>
          <button type="submit" class="btn btn-jc-primary w-100 py-2"><i class="bi bi-save me-2"></i>Guardar cambios</button>
        </form>
      </div>
    </div>

    <div class="col-md-6 d-flex flex-column gap-4">
      <!-- Cambiar contraseña -->
      <div class="card-jc p-4">
        <h5 style="font-family:'Montserrat',sans-serif;font-weight:700;color:var(--jc-azul-dark);margin-bottom:1.25rem;"><i class="bi bi-shield-lock me-2"></i>Cambiar contraseña</h5>
        <form method="POST">
          <input type="hidden" name="action" value="password">
          <div class="mb-3">
            <label class="form-label-jc">Contraseña actual *</label>
            <input type="password" name="password_actual" class="form-control form-control-jc" required placeholder="••••••••">
          </div>
          <div class="mb-3">
            <label class="form-label-jc">Nueva contraseña *</label>
            <input type="password" name="password_nueva" class="form-control form-control-jc" required placeholder="Mín. 6 caracteres">
          </div>
          <div class="mb-4">
            <label class="form-label-jc">Confirmar nueva *</label>
            <input type="password" name="password_confirm" class="form-control form-control-jc" required placeholder="Repetí la contraseña">
          </div>
          <button type="submit" class="btn btn-jc-azul w-100 py-2"><i class="bi bi-lock me-2"></i>Actualizar contraseña</button>
        </form>
      </div>

      <!-- Accesos rápidos -->
      <div class="card-jc p-4">
        <h5 style="font-family:'Montserrat',sans-serif;font-weight:700;color:var(--jc-azul-dark);margin-bottom:1rem;"><i class="bi bi-lightning me-2"></i>Accesos rápidos</h5>
        <div class="d-flex flex-column gap-2">
          <a href="mis-pedidos.php" class="btn d-flex align-items-center" style="background:var(--jc-gris-bg);color:var(--jc-azul-dark);text-align:left;font-weight:600;">
            <i class="bi bi-bag-check me-2"></i>Mis Pedidos
            <?php if($tPend>0): ?><span class="ms-auto badge" style="background:var(--jc-amarillo);color:var(--jc-azul-dark);"><?= $tPend ?> pendiente<?= $tPend!=1?'s':'' ?></span><?php else: ?><span class="ms-auto badge" style="background:var(--jc-azul);color:#fff;"><?= $tPed ?></span><?php endif; ?>
          </a>
          <a href="../tienda.php" class="btn d-flex align-items-center" style="background:var(--jc-gris-bg);color:var(--jc-azul-dark);font-weight:600;"><i class="bi bi-shop me-2"></i>Ir a la tienda</a>
          <a href="../reservacion.php" class="btn d-flex align-items-center" style="background:var(--jc-gris-bg);color:var(--jc-azul-dark);font-weight:600;"><i class="bi bi-calendar-check me-2"></i>Reservar taller</a>
          <a href="https://wa.me/50360052272" target="_blank" class="btn d-flex align-items-center" style="background:#25D366;color:#fff;font-weight:600;"><i class="bi bi-whatsapp me-2"></i>WhatsApp del taller</a>
          <a href="../logout.php" class="btn d-flex align-items-center" style="background:#fef2f2;color:var(--jc-rojo);border:1px solid #fca5a5;font-weight:600;"><i class="bi bi-box-arrow-right me-2"></i>Cerrar sesión</a>
        </div>
      </div>
    </div>
  </div>
</div>
<?php include '../includes/footer.php'; ?>
