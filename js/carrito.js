// js/carrito.js
let carrito = JSON.parse(localStorage.getItem('jcr_carrito') || '[]');

function guardarCarrito() {
  localStorage.setItem('jcr_carrito', JSON.stringify(carrito));
  actualizarUI();
}

function agregarAlCarrito(id, nombre, precioDetalle, precioMayoreo, minMayoreo) {
  const existente = carrito.find(i => i.id === id);
  if (existente) {
    existente.cantidad++;
  } else {
    carrito.push({ id, nombre, cantidad: 1, precioDetalle, precioMayoreo, minMayoreo });
  }
  guardarCarrito();
  abrirCarrito();
  mostrarToast('✅ ' + nombre + ' agregado al carrito');
}

function cambiarCantidad(id, delta) {
  const item = carrito.find(i => i.id === id);
  if (!item) return;
  item.cantidad += delta;
  if (item.cantidad <= 0) {
    carrito = carrito.filter(i => i.id !== id);
  }
  guardarCarrito();
}

function eliminarItem(id) {
  carrito = carrito.filter(i => i.id !== id);
  guardarCarrito();
}

function getPrecio(item) {
  return item.cantidad >= item.minMayoreo ? item.precioMayoreo : item.precioDetalle;
}

function getTipoVenta(item) {
  return item.cantidad >= item.minMayoreo ? 'mayoreo' : 'detalle';
}

function actualizarUI() {
  const count = carrito.reduce((s, i) => s + i.cantidad, 0);
  const total = carrito.reduce((s, i) => s + getPrecio(i) * i.cantidad, 0);
  
  const countEl = document.getElementById('carritoCount');
  if (countEl) countEl.textContent = count;
  
  const totalEl = document.getElementById('carritoTotal');
  if (totalEl) totalEl.textContent = '$' + total.toFixed(2);
  
  const itemsEl = document.getElementById('carritoItems');
  if (!itemsEl) return;
  
  if (carrito.length === 0) {
    itemsEl.innerHTML = '<p style="text-align:center;color:#888;padding:2rem;">Tu carrito está vacío</p>';
    return;
  }
  
  itemsEl.innerHTML = carrito.map(item => {
    const precio = getPrecio(item);
    const tipo = getTipoVenta(item);
    const esMayoreo = tipo === 'mayoreo';
    return `
      <div class="jc-cart-item" style="display:flex;gap:10px;align-items:flex-start;">
        <div style="flex:1">
          <div style="font-weight:700;font-size:.9rem;color:var(--jc-azul-dark);margin-bottom:3px;">${item.nombre}</div>
          <div style="font-size:.8rem;color:var(--jc-muted);margin-bottom:6px;">
            $${precio.toFixed(2)} c/u
            <span style="background:${esMayoreo?'rgba(192,57,43,0.1)':'rgba(26,60,143,0.1)'};color:${esMayoreo?'var(--jc-rojo)':'var(--jc-azul)'};font-size:.68rem;padding:2px 7px;border-radius:10px;font-weight:700;margin-left:4px;">${esMayoreo?'MAYOREO':'DETALLE'}</span>
          </div>
          <div style="display:flex;align-items:center;gap:8px;">
            <button class="qty-btn" onclick="cambiarCantidad(${item.id}, -1)">−</button>
            <span style="font-weight:700;min-width:24px;text-align:center;">${item.cantidad}</span>
            <button class="qty-btn" onclick="cambiarCantidad(${item.id}, 1)">+</button>
            <span style="margin-left:auto;font-weight:800;color:var(--jc-azul-dark);">$${(precio * item.cantidad).toFixed(2)}</span>
          </div>
          ${esMayoreo ? '' : `<div style="font-size:.7rem;color:var(--jc-muted);margin-top:4px;">Mayoreo a partir de ${item.minMayoreo} uds.</div>`}
        </div>
        <button onclick="eliminarItem(${item.id})" style="background:none;border:none;color:var(--jc-rojo);cursor:pointer;font-size:1.2rem;padding:4px;align-self:flex-start;" title="Eliminar">🗑</button>
      </div>
    `;
  }).join('');
}

function abrirCarrito() {
  const panel = document.getElementById('carritoPanel');
  const overlay = document.getElementById('carritoOverlay');
  if (panel) {
    // Usar Bootstrap Offcanvas si está disponible, si no manejar manualmente
    if (typeof bootstrap !== 'undefined') {
      bootstrap.Offcanvas.getOrCreateInstance(panel).show();
    } else {
      panel.classList.add('show');
      panel.style.visibility = 'visible';
    }
  }
  if (overlay) overlay.style.display = 'block';
}

function cerrarCarrito() {
  const panel = document.getElementById('carritoPanel');
  const overlay = document.getElementById('carritoOverlay');
  if (panel) {
    if (typeof bootstrap !== 'undefined') {
      const instance = bootstrap.Offcanvas.getInstance(panel);
      if (instance) instance.hide();
    } else {
      panel.classList.remove('show');
      panel.style.visibility = 'hidden';
    }
  }
  if (overlay) overlay.style.display = 'none';
}

function toggleCarrito(e) {
  if (e) e.preventDefault();
  const panel = document.getElementById('carritoPanel');
  if (!panel) return;
  if (typeof bootstrap !== 'undefined') {
    bootstrap.Offcanvas.getOrCreateInstance(panel).toggle();
  } else {
    panel.classList.contains('show') ? cerrarCarrito() : abrirCarrito();
  }
  // Sincronizar overlay
  const overlay = document.getElementById('carritoOverlay');
  if (overlay) {
    setTimeout(() => {
      overlay.style.display = panel.classList.contains('show') ? 'block' : 'none';
    }, 50);
  }
}

function mostrarToast(msg) {
  const toast = document.createElement('div');
  toast.textContent = msg;
  toast.style.cssText = `
    position:fixed; bottom:2rem; left:50%; transform:translateX(-50%);
    background:var(--azul-oscuro); color:white; padding:12px 24px;
    border-radius:30px; font-weight:600; font-size:0.9rem;
    z-index:9999; box-shadow:0 8px 32px rgba(0,0,0,0.25);
    animation: fadeInUp 0.3s ease;
  `;
  document.body.appendChild(toast);
  setTimeout(() => toast.remove(), 2500);
}

// Función para obtener carrito (usada en checkout)
function getCarrito() { return carrito; }
function limpiarCarrito() { carrito = []; guardarCarrito(); }

// Sincronizar overlay con eventos de Bootstrap Offcanvas
document.addEventListener('DOMContentLoaded', function() {
  actualizarUI();
  const panel = document.getElementById('carritoPanel');
  const overlay = document.getElementById('carritoOverlay');
  if (panel && overlay) {
    panel.addEventListener('show.bs.offcanvas',  () => overlay.style.display = 'block');
    panel.addEventListener('hide.bs.offcanvas',  () => overlay.style.display = 'none');
  }
});
