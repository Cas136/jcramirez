<?php
require_once 'includes/config.php'; define('CURRENT_PAGE','reservacion'); $pageTitle='Reservar Taller';
$db=getDB(); $error=''; $success=false; $reserva=null;
if($_SERVER['REQUEST_METHOD']==='POST'){
  $n=trim($_POST['nombre']??''); $d=trim($_POST['dui']??''); $t=trim($_POST['telefono']??'');
  $m=trim($_POST['modelo_moto']??''); $dm=trim($_POST['desc_moto']??'');
  $prob=trim($_POST['problema']??''); $fc=$_POST['fecha_cita']??''; $hc=$_POST['hora_cita']??'';
  if(!$n||!$d||!$t||!$m||!$prob||!$fc||!$hc) $error='Por favor completá todos los campos obligatorios.';
  elseif(strtotime($fc)<strtotime(date('Y-m-d'))) $error='La fecha debe ser hoy o posterior.';
  else{
    $c=$db->prepare("SELECT COUNT(*) FROM reservaciones WHERE fecha_cita=? AND hora_cita=? AND estado NOT IN ('cancelada')"); $c->execute([$fc,$hc]);
    if($c->fetchColumn()>=3) $error='Ese horario ya está lleno. Por favor elegí otra hora.';
    else{
      $nr=generarReserva();
      $uid=isLoggedIn()?$_SESSION['usuario_id']:null;
      $db->prepare("INSERT INTO reservaciones (numero_reserva,usuario_id,nombre,dui,telefono,modelo_moto,descripcion_moto,problema,fecha_cita,hora_cita) VALUES(?,?,?,?,?,?,?,?,?,?)")->execute([$nr,$uid,$n,$d,$t,$m,$dm,$prob,$fc,$hc]);
      $rid=$db->lastInsertId();
      $reserva=$db->prepare("SELECT * FROM reservaciones WHERE id=?"); $reserva->execute([$rid]); $reserva=$reserva->fetch(); $success=true;
    }
  }
}
$horarios=['08:00','09:00','10:00','11:00','12:00','13:00','14:00','15:00','16:00','17:00'];
// Pre-llenar datos si está logueado
$preNombre=isLoggedIn()?$_SESSION['nombre']:'';
$preTel=''; $preDui='';
if(isLoggedIn()){
  $u=$db->prepare("SELECT telefono,dui FROM usuarios WHERE id=?"); $u->execute([$_SESSION['usuario_id']]); $u=$u->fetch();
  $preTel=$u['telefono']??''; $preDui=$u['dui']??'';
}
?>
<?php include 'includes/header.php'; ?>

<style>
.res-hero {
  background: linear-gradient(135deg, var(--jc-azul-dark) 0%, var(--jc-azul) 60%, var(--jc-azul-light) 100%);
  padding: 3.5rem 1.5rem 6rem; text-align: center; position: relative; overflow: hidden;
}
.res-hero::before {
  content:''; position:absolute; inset:0;
  background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/svg%3E");
}
.res-hero-icon { font-size:3.5rem; color:var(--jc-amarillo); position:relative; margin-bottom:.5rem; }
.res-hero h1 { font-family:'Montserrat',sans-serif; font-weight:900; font-size:clamp(1.8rem,4vw,2.6rem); color:#fff; margin:0 0 .3rem; position:relative; }
.res-hero h1 .accent { color:var(--jc-amarillo); }
.res-hero p { color:rgba(255,255,255,.65); font-size:.9rem; position:relative; }
.res-wrap { max-width:780px; margin:-4.5rem auto 3rem; padding:0 1rem; position:relative; z-index:2; }

/* Beneficios */
.res-benefits { background:linear-gradient(135deg,var(--jc-azul-dark),var(--jc-azul)); border-radius:18px; padding:1.25rem 1.5rem; margin-bottom:1.75rem; display:grid; grid-template-columns:repeat(auto-fit,minmax(160px,1fr)); gap:.6rem; }
.res-benefit { background:rgba(255,255,255,.08); border:1px solid rgba(255,255,255,.12); border-radius:12px; padding:.75rem 1rem; display:flex; gap:10px; align-items:center; }
.res-benefit-icon { font-size:1.4rem; flex-shrink:0; }
.res-benefit-text { font-size:.78rem; color:rgba(255,255,255,.82); font-weight:600; }

/* Sección headers del form */
.res-section-header {
  display:flex; align-items:center; gap:12px;
  margin-bottom:1rem; padding-bottom:.6rem;
  border-bottom:2px solid var(--jc-borde);
}
.res-section-num {
  width:32px; height:32px; border-radius:50%;
  display:flex; align-items:center; justify-content:center;
  font-family:'Montserrat',sans-serif; font-weight:900; font-size:.9rem; color:#fff;
  flex-shrink:0;
}
.res-section-title { font-family:'Montserrat',sans-serif; font-weight:800; font-size:1rem; color:var(--jc-azul-dark); margin:0; }

/* Horario grid */
.hora-grid { display:grid; grid-template-columns:repeat(5,1fr); gap:.5rem; }
.hora-btn { padding:.55rem; border:2px solid var(--jc-borde); border-radius:10px; text-align:center; cursor:pointer; font-size:.82rem; font-weight:700; color:var(--jc-azul-dark); transition:all .15s; background:#fff; }
.hora-btn:hover, .hora-btn.selected { background:var(--jc-azul); color:#fff; border-color:var(--jc-azul); }
.hora-btn.lleno { background:#f3f4f6; color:#9ca3af; cursor:not-allowed; border-color:#e5e7eb; text-decoration:line-through; }

/* Confirmación */
.res-confirm-card { background:#fff; border-radius:20px; box-shadow:0 8px 40px rgba(15,36,96,.15); overflow:hidden; }
.res-confirm-head { background:linear-gradient(120deg,#065f46,#059669); padding:2rem; text-align:center; color:#fff; }
.res-confirm-num { display:inline-block; background:rgba(255,255,255,.2); border:1.5px solid rgba(255,255,255,.35); border-radius:30px; padding:6px 24px; font-family:'Montserrat',sans-serif; font-weight:900; font-size:1.1rem; margin-top:.5rem; letter-spacing:1px; }
</style>

<div class="res-hero">
  <div class="res-hero-icon"><i class="bi bi-wrench-adjustable-circle-fill"></i></div>
  <h1>Reservá tu <span class="accent">Cita de Taller</span></h1>
  <p>Agendá el servicio para tu moto sin hacer fila · Atención Lun–Sáb 8am–6pm</p>
</div>

<div class="res-wrap">

  <!-- Beneficios -->
  <div class="res-benefits">
    <div class="res-benefit"><div class="res-benefit-icon">⚡</div><div class="res-benefit-text">Sin fila ni espera innecesaria</div></div>
    <div class="res-benefit"><div class="res-benefit-icon">🔧</div><div class="res-benefit-text">Técnicos especializados</div></div>
    <div class="res-benefit"><div class="res-benefit-icon">📱</div><div class="res-benefit-text">Te avisamos al teléfono</div></div>
    <div class="res-benefit"><div class="res-benefit-icon">📋</div><div class="res-benefit-text">Historial en tu perfil</div></div>
  </div>

  <?php if($success&&$reserva): ?>
  <!-- CONFIRMACIÓN -->
  <div class="res-confirm-card">
    <div class="res-confirm-head">
      <i class="bi bi-check-circle-fill" style="font-size:3.5rem;display:block;margin-bottom:.6rem;opacity:.9;"></i>
      <h4 style="font-family:'Montserrat',sans-serif;font-weight:900;font-size:1.6rem;margin-bottom:.3rem;">¡Reserva Recibida!</h4>
      <div class="res-confirm-num"><?= htmlspecialchars($reserva['numero_reserva']) ?></div>
      <p style="color:rgba(255,255,255,.7);font-size:.85rem;margin-top:.6rem;margin-bottom:0;">Te contactaremos al <?= htmlspecialchars($reserva['telefono']) ?> para confirmar tu cita</p>
    </div>
    <div style="padding:1.5rem;">
      <div class="row g-3">
        <div class="col-6">
          <div class="jc-label">Nombre</div>
          <div style="font-weight:700;"><?= htmlspecialchars($reserva['nombre']) ?></div>
        </div>
        <div class="col-6">
          <div class="jc-label">Teléfono</div>
          <div style="font-weight:700;"><?= htmlspecialchars($reserva['telefono']) ?></div>
        </div>
        <div class="col-6">
          <div style="background:linear-gradient(120deg,var(--jc-rojo-dark),var(--jc-rojo));border-radius:12px;padding:.9rem;text-align:center;">
            <div style="font-size:.68rem;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:rgba(255,255,255,.7);margin-bottom:3px;"><i class="bi bi-calendar3 me-1"></i>Fecha</div>
            <div style="font-weight:900;color:#fff;font-size:1.2rem;font-family:'Montserrat',sans-serif;"><?= date('d/m/Y',strtotime($reserva['fecha_cita'])) ?></div>
          </div>
        </div>
        <div class="col-6">
          <div style="background:linear-gradient(120deg,var(--jc-azul-dark),var(--jc-azul));border-radius:12px;padding:.9rem;text-align:center;">
            <div style="font-size:.68rem;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:rgba(255,255,255,.7);margin-bottom:3px;"><i class="bi bi-clock me-1"></i>Hora</div>
            <div style="font-weight:900;color:var(--jc-amarillo);font-size:1.2rem;font-family:'Montserrat',sans-serif;"><?= date('h:i A',strtotime($reserva['hora_cita'])) ?></div>
          </div>
        </div>
        <div class="col-12">
          <div class="jc-label"><i class="bi bi-bicycle me-1"></i>Moto</div>
          <div style="font-weight:700;"><?= htmlspecialchars($reserva['modelo_moto']) ?> <?= $reserva['descripcion_moto']?'— '.htmlspecialchars($reserva['descripcion_moto']):'' ?></div>
        </div>
        <div class="col-12">
          <div class="jc-label">Problema reportado</div>
          <div style="font-size:.88rem;background:var(--jc-gris);border-radius:10px;padding:.75rem;border-left:4px solid var(--jc-amarillo);"><?= nl2br(htmlspecialchars($reserva['problema'])) ?></div>
        </div>
      </div>
      <div class="jc-alert jc-alert-info mt-3">
        <i class="bi bi-info-circle-fill"></i>
        Guardá el número <strong><?= htmlspecialchars($reserva['numero_reserva']) ?></strong>. <?= isLoggedIn()?'También podés ver esta reserva en <a href="cliente/mis-reservaciones.php" style="color:var(--jc-azul);font-weight:700;">Mis Reservaciones</a>.':'Registrate para ver el historial de tus reservas.' ?>
      </div>
      <div class="d-flex gap-2 mt-3 flex-wrap no-print">
        <button onclick="window.print()" class="btn btn-jc btn-jc-blue btn-sm"><i class="bi bi-printer me-1"></i>Imprimir</button>
        <a href="reservacion.php" class="btn btn-jc btn-jc-yellow btn-sm"><i class="bi bi-plus-circle me-1"></i>Nueva Reserva</a>
        <?php if(isLoggedIn()): ?>
        <a href="cliente/mis-reservaciones.php" class="btn btn-sm" style="background:#f0fdf4;color:#065f46;border:1.5px solid #86efac;font-weight:700;border-radius:8px;"><i class="bi bi-calendar-week me-1"></i>Mis Reservaciones</a>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <?php else: ?>
  <!-- FORMULARIO -->
  <div class="jc-card" style="border-radius:20px;box-shadow:0 8px 40px rgba(15,36,96,.12);">
    <div style="background:linear-gradient(120deg,var(--jc-azul-dark),var(--jc-azul));padding:1.1rem 1.5rem;display:flex;align-items:center;gap:10px;">
      <i class="bi bi-calendar-plus" style="color:var(--jc-amarillo);font-size:1.2rem;"></i>
      <span style="font-family:'Montserrat',sans-serif;font-weight:800;color:#fff;font-size:.95rem;">Nueva Reserva de Taller</span>
    </div>
    <div style="padding:1.75rem;">

      <?php if($error): ?>
      <div class="jc-alert jc-alert-err mb-4"><i class="bi bi-exclamation-triangle-fill"></i><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST" id="resForm">

        <!-- 1. Datos del cliente -->
        <div class="res-section-header">
          <div class="res-section-num" style="background:var(--jc-azul-dark);">1</div>
          <h5 class="res-section-title">Datos del Cliente</h5>
        </div>
        <div class="row g-3 mb-4">
          <div class="col-md-6">
            <label class="jc-label">Nombre completo *</label>
            <input type="text" name="nombre" class="jc-input" required placeholder="Ej: Juan García" value="<?= htmlspecialchars($_POST['nombre']??$preNombre) ?>">
          </div>
          <div class="col-md-6">
            <label class="jc-label">DUI *</label>
            <input type="text" name="dui" class="jc-input" required placeholder="00000000-0" value="<?= htmlspecialchars($_POST['dui']??$preDui) ?>">
          </div>
          <div class="col-md-6">
            <label class="jc-label">Teléfono *</label>
            <input type="tel" name="telefono" class="jc-input" required placeholder="0000-0000" value="<?= htmlspecialchars($_POST['telefono']??$preTel) ?>">
          </div>
        </div>

        <!-- 2. Moto -->
        <div class="res-section-header">
          <div class="res-section-num" style="background:var(--jc-rojo);">2</div>
          <h5 class="res-section-title">Información de la Moto</h5>
        </div>
        <div class="row g-3 mb-4">
          <div class="col-md-6">
            <label class="jc-label">Modelo de la moto *</label>
            <input type="text" name="modelo_moto" class="jc-input" required placeholder="Ej: Honda CG 150 2022" value="<?= htmlspecialchars($_POST['modelo_moto']??'') ?>">
          </div>
          <div class="col-md-6">
            <label class="jc-label">Color / Placa (opcional)</label>
            <input type="text" name="desc_moto" class="jc-input" placeholder="Ej: Azul, P-123456" value="<?= htmlspecialchars($_POST['desc_moto']??'') ?>">
          </div>
          <div class="col-12">
            <label class="jc-label">Descripción del problema *</label>
            <textarea name="problema" class="jc-input" required placeholder="Describí detalladamente qué problema tiene tu moto..."><?= htmlspecialchars($_POST['problema']??'') ?></textarea>
          </div>
        </div>

        <!-- 3. Agendar -->
        <div class="res-section-header">
          <div class="res-section-num" style="background:var(--jc-amarillo);color:var(--jc-azul-dark);">3</div>
          <h5 class="res-section-title">Elegí Fecha y Hora</h5>
        </div>
        <div class="row g-3 mb-3">
          <div class="col-md-6">
            <label class="jc-label"><i class="bi bi-calendar3 me-1"></i>Fecha de la cita *</label>
            <input type="date" name="fecha_cita" id="fechaCita" class="jc-input" required min="<?= date('Y-m-d') ?>" value="<?= htmlspecialchars($_POST['fecha_cita']??'') ?>">
          </div>
          <div class="col-md-6">
            <label class="jc-label"><i class="bi bi-clock me-1"></i>Hora *</label>
            <select name="hora_cita" class="jc-input" required>
              <option value="">— Seleccioná una hora —</option>
              <?php foreach($horarios as $h): ?>
              <option value="<?= $h ?>" <?= ($_POST['hora_cita']??'')===$h?'selected':'' ?>><?= date('h:i A',strtotime($h)) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div class="jc-alert jc-alert-info mb-4">
          <i class="bi bi-clock-fill"></i>
          Atendemos <strong>Lunes a Sábado de 8:00am a 6:00pm</strong>. Máximo 3 citas por hora.
        </div>

        <button type="submit" class="btn btn-jc btn-jc-red w-100 py-2" style="font-size:1rem;font-family:'Montserrat',sans-serif;font-weight:800;">
          <i class="bi bi-calendar-check me-2"></i>Confirmar Reserva
        </button>

      </form>
    </div>
  </div>
  <?php endif; ?>

</div>

<?php include 'includes/footer.php'; ?>
