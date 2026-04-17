# Changelog — J&C Ramírez Sistema Web

Historial completo de versiones del proyecto.  
Formato basado en [Keep a Changelog](https://keepachangelog.com/es/1.0.0/)  
Versionado basado en [Semantic Versioning](https://semver.org/lang/es/)

---

## [2.0.0] — 2025-04-15 — Rediseño UI completo

### Agregado
- Hero renovado: badge de confianza, fondo con radiales, anillos animados alrededor del logo, chips de contacto, wave SVG de transición
- Stats strip animado con contadores JavaScript (IntersectionObserver) al hacer scroll
- Sección "Nuestros Servicios" con cards de acento de color por servicio y hover elevation
- Banner CTA rojo con patrón de fondo para llamada a reservación
- Sección "¿Por qué elegirnos?" con 4 puntos de diferenciación
- Variables CSS `--jc-service-icon` con `color-mix()` para íconos proporcionales
- Clases utilitarias: `jc-service-card`, `jc-cta-banner`, `jc-why-card`, `jc-hero-badge`, `jc-hero-chips`

### Modificado
- Logo con `background: #fff` (fondo blanco) en hero, navbar y admin sidebar
- Hero: eliminado espacio muerto, texto compactado, párrafo acortado
- `style.css` reescrito por completo: sistema de variables, clases `jc-*` unificadas
- Auth pages (`login.php`, `registro.php`): reemplazadas clases rotas por `jc-auth-wrap`, `jc-auth-card`, `jc-label`, `jc-input`
- `tienda.php`: `page-hero` → `jc-page-hero`, `producto-card` → `jc-prod-card`
- `reservacion.php`: secciones con íconos de color, layout con `py-5 container`
- `cliente/perfil.php`: `card-jc` → `jc-card`, `Montserrat` → `Bebas Neue`, botones corregidos
- `cliente/mis-pedidos.php`: layout limpio con `section > container`, clases `jc-*` correctas
- Navbar: logo en fondo blanco con `padding: 2px`

### Corregido
- Clases CSS inexistentes en login, registro, tienda, reservacion y perfil
- `font-family: 'Montserrat'` (no cargada) reemplazada por `'Bebas Neue'` en todos los archivos
- Botones `btn-jc-primary` / `btn-jc-azul` → `btn-jc btn-jc-blue` / `btn-jc btn-jc-red`

---

## [1.2.0] — 2025-04-10 — Dashboard con gráficas y filtros

### Agregado
- Gráfica de ingresos con Chart.js 4.4 en el dashboard administrativo
- Filtros de período: últimos 7 días, semanas, y mes seleccionable con `<input type="month">`
- Card "Producto más vendido" en el período seleccionado
- Selector de mes con formulario GET en el dashboard
- KPI de "Total Ventas en período" con color dinámico

### Modificado
- `admin/index.php`: lógica PHP de consultas dinámicas por período (`dia`, `semana`, `mes`)
- Dashboard: consultas agrupadas por `DATE()` o `YEAR()` + `WEEK()` según filtro activo

### Base de datos
- Sin cambios de esquema (usa tablas existentes `pedidos` con `creado_en`)

---

## [1.1.0] — 2025-04-05 — Cancelaciones y vinculación de reservaciones

### Agregado
- Cancelación de pedidos desde `mis-pedidos.php` con campo de motivo opcional
- Restauración de stock automática al cancelar pedido (cliente o admin)
- `mis-reservaciones.php`: historial de citas del taller para clientes registrados
- `_reserva_card.inc.php`: componente reutilizable para tarjeta de reservación
- Campo `cancelado_por` (cliente/admin) en tabla `pedidos`

### Modificado
- `reservacion.php`: vincula `usuario_id` al crear reservación si el cliente está logueado
- `admin/reservaciones.php`: muestra cliente vinculado cuando aplica
- `cliente/mis-pedidos.php`: botón de cancelación con formulario inline

### Base de datos
- `migracion_v2.sql`: agrega `usuario_id` a `reservaciones` con FK a `usuarios`
- `migracion_v2.sql`: agrega `motivo_cancelacion` y `cancelado_por` a `pedidos`
- Usa `ALTER TABLE ... ADD COLUMN IF NOT EXISTS` para seguridad en upgrades

---

## [1.0.0] — 2025-03-28 — Primera versión estable

### Incluye
- Sistema completo de tienda en línea con carrito (localStorage)
- Módulo de reservaciones del taller con selección de fecha y hora
- Autenticación de usuarios (login/registro con bcrypt)
- Panel administrativo con CRUD de productos, categorías, pedidos y reservaciones
- Historial de pedidos del cliente (`mis-pedidos.php`)
- Perfil de cliente editable (`perfil.php`)
- Tickets de compra imprimibles
- Sistema dual de precios (detalle / mayoreo por cantidad)

---

## [0.4.0] — 2025-03-22 — Panel administrativo

### Agregado
- `admin/index.php`: Dashboard con KPIs y tablas de últimos pedidos y próximas citas
- `admin/productos.php`: listado con búsqueda y paginación
- `admin/producto-nuevo.php`: alta con código auto-generado (prefijo REP-)
- `admin/producto-editar.php`: edición completa incluyendo foto
- `admin/categorias.php`: CRUD de categorías
- `admin/pedidos.php`: listado con filtros por estado
- `admin/ver-pedido.php`: detalle individual y cambio de estado
- `admin/reservaciones.php`: gestión de citas con notas del taller
- `admin/sidebar.php`: menú lateral responsivo con íconos Bootstrap Icons

### Seguridad
- `requireAdmin()` en todas las rutas del panel admin
- Subida de imágenes con validación de tipo MIME y extensión

---

## [0.3.0] — 2025-03-18 — Checkout y tickets

### Agregado
- `checkout.php`: formulario de datos del cliente y resumen de compra
- `ticket.php`: ticket imprimible con número único (TKT-YYYYMMDD-XXXX)
- Detección automática de tipo de venta: detalle vs mayoreo
- Guardado de `pedido_items` con precio unitario al momento de compra
- Descuento de stock al confirmar pedido

---

## [0.2.0] — 2025-03-14 — Tienda y carrito

### Agregado
- `tienda.php`: catálogo con búsqueda por nombre/código, filtro por categoría
- Barra de stock visual con color por nivel (verde/amarillo/rojo)
- Badge de "¡Últimas unidades!" para stock ≤ 3
- `js/carrito.js`: carrito en localStorage con offcanvas lateral
- Cálculo automático de tipo de venta según `min_mayoreo` por producto
- Badges de precio: detalle (azul) y mayoreo (rojo)

---

## [0.1.0] — 2025-03-10 — Estructura base

### Agregado
- `database.sql`: esquema completo con tablas `usuarios`, `productos`, `categorias`, `pedidos`, `pedido_items`, `reservaciones`
- `includes/config.php`: conexión PDO, funciones de sesión y generadores de código
- `includes/header.php`: navbar responsivo con carrito offcanvas
- `includes/footer.php`: pie de página con contacto y mapa
- `login.php` y `registro.php`: autenticación con bcrypt
- `logout.php`: cierre de sesión seguro
- `index.php`: página de inicio
- `css/style.css`: sistema de diseño con variables CSS (azul/rojo/amarillo)
- Usuario admin inicial: `admin@jcramirez.com` / `password`

---

## Notas de Migración

### De v1.x a v2.0
Solo es necesario reemplazar los archivos PHP y `css/style.css`. No hay cambios en la base de datos.

### De v0.x a v1.0
Ejecutar `migracion_v2.sql` antes de reemplazar archivos PHP:
```sql
mysql -u root -p jcramirez < migracion_v2.sql
```

### Instalación limpia
```sql
mysql -u root -p < database.sql
```

---

*Mantenido por el equipo de desarrollo J&C Ramírez*
