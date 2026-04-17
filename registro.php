<?php
require_once 'includes/config.php'; $pageTitle='Registro';
$db=getDB(); $error=''; $success='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $nombre=trim($_POST['nombre']??''); $correo=trim($_POST['correo']??'');
  $tel=trim($_POST['telefono']??''); $dui=trim($_POST['dui']??'');
  $pass=$_POST['password']??''; $conf=$_POST['confirm']??'';
  if(!$nombre||!$correo||!$tel||!$dui||!$pass) $error='Todos los campos son obligatorios.';
  elseif($pass!==$conf) $error='Las contraseñas no coinciden.';
  elseif(strlen($pass)<6) $error='La contraseña debe tener al menos 6 caracteres.';
  else{
    $e=$db->prepare("SELECT id FROM usuarios WHERE correo=?"); $e->execute([$correo]);
    if($e->fetch()) $error='Ya existe una cuenta con ese correo.';
    else{
      $db->prepare("INSERT INTO usuarios (nombre,correo,telefono,dui,password) VALUES(?,?,?,?,?)")->execute([$nombre,$correo,$tel,$dui,password_hash($pass,PASSWORD_DEFAULT)]);
      $success='¡Cuenta creada exitosamente! Ya podés iniciar sesión.';
    }
  }
}
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Registro — J&C Ramírez</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="<?= SITE_URL ?>/css/style.css">
</head>
<body>

<section class="jc-auth-wrap py-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12 col-sm-11 col-md-8 col-lg-6">
        <div class="jc-auth-card" style="max-width:560px;margin:0 auto;">

          <div class="jc-auth-logo">
            <img src="<?= SITE_URL ?>/images/logo.jpg" alt="J&C Ramírez">
          </div>

          <h2 class="text-center mb-1" style="font-family:'Bebas Neue',cursive;font-size:2rem;letter-spacing:2px;color:var(--jc-azul-dark);">Crear Cuenta</h2>
          <p class="text-center mb-4" style="font-size:.85rem;color:var(--jc-muted);">Registrate para comprar y reservar citas</p>

          <?php if($error): ?>
          <div class="jc-alert jc-alert-err mb-3">
            <i class="bi bi-exclamation-triangle-fill"></i><?= htmlspecialchars($error) ?>
          </div>
          <?php endif; ?>

          <?php if($success): ?>
          <div class="jc-alert jc-alert-ok mb-3">
            <i class="bi bi-check-circle-fill"></i>
            <?= $success ?> <a href="login.php" class="fw-bold" style="color:var(--jc-azul);">Ingresar ahora</a>
          </div>
          <?php endif; ?>

          <?php if(!$success): ?>
          <form method="POST" autocomplete="off">
            <div class="row g-3">

              <div class="col-12">
                <label class="jc-label">Nombre Completo *</label>
                <div class="input-group">
                  <span class="input-group-text" style="background:var(--jc-azul-dark);border-color:var(--jc-azul-dark);border-radius:9px 0 0 9px;">
                    <i class="bi bi-person text-white"></i>
                  </span>
                  <input type="text" name="nombre" class="jc-input" style="border-radius:0 9px 9px 0;"
                    required placeholder="Ej: Juan García" value="<?= htmlspecialchars($_POST['nombre']??'') ?>">
                </div>
              </div>

              <div class="col-12">
                <label class="jc-label">Correo Electrónico *</label>
                <div class="input-group">
                  <span class="input-group-text" style="background:var(--jc-azul-dark);border-color:var(--jc-azul-dark);border-radius:9px 0 0 9px;">
                    <i class="bi bi-envelope text-white"></i>
                  </span>
                  <input type="email" name="correo" class="jc-input" style="border-radius:0 9px 9px 0;"
                    required placeholder="correo@email.com" value="<?= htmlspecialchars($_POST['correo']??'') ?>">
                </div>
              </div>

              <div class="col-md-6">
                <label class="jc-label">Teléfono *</label>
                <input type="tel" name="telefono" class="jc-input" required placeholder="0000-0000"
                  value="<?= htmlspecialchars($_POST['telefono']??'') ?>">
              </div>

              <div class="col-md-6">
                <label class="jc-label">DUI *</label>
                <input type="text" name="dui" class="jc-input" required placeholder="00000000-0"
                  value="<?= htmlspecialchars($_POST['dui']??'') ?>">
              </div>

              <div class="col-md-6">
                <label class="jc-label">Contraseña *</label>
                <input type="password" name="password" class="jc-input" required placeholder="Mín. 6 caracteres">
              </div>

              <div class="col-md-6">
                <label class="jc-label">Confirmar Contraseña *</label>
                <input type="password" name="confirm" class="jc-input" required placeholder="Repetí la contraseña">
              </div>

              <div class="col-12 pt-1">
                <button type="submit" class="btn btn-jc btn-jc-blue w-100 py-2" style="font-size:1rem;">
                  <i class="bi bi-person-check me-2"></i>Crear mi cuenta
                </button>
              </div>

            </div>
          </form>
          <?php endif; ?>

          <div style="height:1px;background:var(--jc-borde);margin:1.25rem 0;"></div>
          <div class="text-center">
            <a href="login.php" class="btn btn-jc btn-jc-ghost w-100" style="border-color:var(--jc-azul);color:var(--jc-azul);">
              <i class="bi bi-arrow-left me-1"></i>¿Ya tenés cuenta? Ingresá aquí
            </a>
          </div>

        </div>
      </div>
    </div>
  </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
