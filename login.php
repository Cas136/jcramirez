<?php
require_once 'includes/config.php';
define('CURRENT_PAGE','login'); $pageTitle='Ingresar';
$db=getDB(); $error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $correo=trim($_POST['correo']??''); $pass=$_POST['password']??'';
  $stmt=$db->prepare("SELECT * FROM usuarios WHERE correo=?"); $stmt->execute([$correo]); $u=$stmt->fetch();
  if($u&&password_verify($pass,$u['password'])){
    $_SESSION['usuario_id']=$u['id']; $_SESSION['nombre']=$u['nombre']; $_SESSION['correo']=$u['correo']; $_SESSION['rol']=$u['rol'];
    header('Location:'.($u['rol']==='admin'?SITE_URL.'/admin/index.php':SITE_URL.'/index.php')); exit;
  } else $error='Correo o contraseña incorrectos.';
}
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Ingresar — J&C Ramírez</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="<?= SITE_URL ?>/css/style.css">
</head>
<body>

<section class="jc-auth-wrap py-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12 col-sm-10 col-md-7 col-lg-5">
        <div class="jc-auth-card">

          <div class="jc-auth-logo">
            <img src="<?= SITE_URL ?>/images/logo.jpg" alt="J&C Ramírez">
          </div>

          <h2 class="text-center mb-1" style="font-family:'Bebas Neue',cursive;font-size:2rem;letter-spacing:2px;color:var(--jc-azul-dark);">Iniciar Sesión</h2>
          <p class="text-center mb-4" style="font-size:.85rem;color:var(--jc-muted);">J&amp;C Ramírez — Taller &amp; Accesorios</p>

          <?php if($error): ?>
          <div class="jc-alert jc-alert-err mb-3">
            <i class="bi bi-exclamation-triangle-fill"></i><?= htmlspecialchars($error) ?>
          </div>
          <?php endif; ?>

          <form method="POST" autocomplete="off">
            <div class="mb-3">
              <label class="jc-label">Correo Electrónico</label>
              <div class="input-group">
                <span class="input-group-text" style="background:var(--jc-azul-dark);border-color:var(--jc-azul-dark);border-radius:9px 0 0 9px;">
                  <i class="bi bi-envelope text-white"></i>
                </span>
                <input type="email" name="correo" class="jc-input" style="border-radius:0 9px 9px 0;"
                  placeholder="tucorreo@email.com" required value="<?= htmlspecialchars($_POST['correo']??'') ?>">
              </div>
            </div>
            <div class="mb-4">
              <label class="jc-label">Contraseña</label>
              <div class="input-group">
                <span class="input-group-text" style="background:var(--jc-azul-dark);border-color:var(--jc-azul-dark);border-radius:9px 0 0 9px;">
                  <i class="bi bi-lock text-white"></i>
                </span>
                <input type="password" name="password" class="jc-input" style="border-radius:0 9px 9px 0;" placeholder="••••••••" required>
              </div>
            </div>
            <button type="submit" class="btn btn-jc btn-jc-blue w-100 py-2 mb-3" style="font-size:1rem;">
              <i class="bi bi-box-arrow-in-right me-2"></i>Ingresar
            </button>
          </form>

          <div style="height:1px;background:var(--jc-borde);margin:1rem 0;"></div>
          <p class="text-center mb-2" style="font-size:.85rem;color:var(--jc-muted);">¿No tenés cuenta?</p>
          <a href="registro.php" class="btn btn-jc btn-jc-yellow w-100">
            <i class="bi bi-person-plus me-2"></i>Crear cuenta gratis
          </a>
          <div class="text-center mt-3">
            <a href="index.php" style="font-size:.82rem;color:var(--jc-muted);text-decoration:none;">
              <i class="bi bi-arrow-left me-1"></i>Volver al inicio
            </a>
          </div>

        </div>
      </div>
    </div>
  </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
