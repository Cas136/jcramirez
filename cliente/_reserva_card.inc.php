<div class="mr-card">
  <div class="mr-head <?= $r['estado'] ?>">
    <div>
      <div class="mr-num"><i class="bi bi-calendar-check me-1"></i><?= htmlspecialchars($r['numero_reserva']) ?></div>
      <div style="color:rgba(255,255,255,.6);font-size:.75rem;margin-top:2px;">Registrada: <?= date('d/m/Y',strtotime($r['creado_en'])) ?></div>
    </div>
    <div class="d-flex flex-column align-items-end gap-1">
      <span class="mr-estado-pill <?= $r['estado'] ?>"><?= ucfirst($r['estado']) ?></span>
      <span class="mr-fecha-pill"><i class="bi bi-calendar3"></i><?= date('d/m/Y',strtotime($r['fecha_cita'])) ?> · <?= date('h:i A',strtotime($r['hora_cita'])) ?></span>
    </div>
  </div>
  <div class="mr-body">
    <div class="mr-field"><label><i class="bi bi-bicycle me-1"></i>Moto</label><span><?= htmlspecialchars($r['modelo_moto']) ?><?= $r['descripcion_moto']?' — '.htmlspecialchars($r['descripcion_moto']):'' ?></span></div>
    <div class="mr-field"><label><i class="bi bi-telephone me-1"></i>Teléfono</label><span><?= htmlspecialchars($r['telefono']) ?></span></div>
    <div class="mr-field"><label><i class="bi bi-person me-1"></i>Nombre</label><span><?= htmlspecialchars($r['nombre']) ?></span></div>
  </div>
  <div class="mr-problema">
    <div style="font-size:.68rem;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:#9ca3af;margin-bottom:.4rem;"><i class="bi bi-tools me-1"></i>Problema reportado</div>
    <div class="mr-problema-box"><?= nl2br(htmlspecialchars($r['problema'])) ?></div>
  </div>
  <?php if($r['notas_taller']): ?>
  <div class="mr-notas">
    <div style="font-size:.68rem;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:#1e40af;margin-bottom:.4rem;"><i class="bi bi-chat-text me-1"></i>Notas del taller</div>
    <div class="mr-notas-box"><?= nl2br(htmlspecialchars($r['notas_taller'])) ?></div>
  </div>
  <?php endif; ?>
  <div class="mr-footer">
    <div style="font-size:.78rem;color:var(--jc-muted);">Reserva #<?= $r['id'] ?></div>
    <a href="../reservacion.php" class="btn btn-sm" style="background:#f0f5ff;color:var(--jc-azul);border:1.5px solid #bfdbfe;font-weight:700;font-size:.8rem;border-radius:8px;"><i class="bi bi-plus-circle me-1"></i>Nueva Reserva</a>
  </div>
</div>
