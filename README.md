# J&C Ramírez - Sistema de Tienda en Línea y Gestión de Tickets

## Estructura de Archivos

```
jcramirez/
├── index.php              # Página principal (inicio, quiénes somos, mapa, contacto)
├── tienda.php             # Tienda con productos y carrito
├── checkout.php           # Proceso de compra
├── ticket.php             # Ticket de compra generado
├── reservacion.php        # Reserva de cita para taller
├── login.php              # Inicio de sesión
├── registro.php           # Registro de clientes
├── logout.php             # Cerrar sesión
├── database.sql           # Script de base de datos
├── css/
│   └── style.css          # Estilos globales (colores azul/rojo/amarillo del logo)
├── js/
│   └── carrito.js         # Lógica del carrito (localStorage)
├── images/
│   ├── logo.jpg           # ← PONER AQUÍ EL LOGO DE J&C RAMÍREZ
│   └── productos/         # Fotos de productos (auto-generado)
├── includes/
│   ├── config.php         # Configuración BD y funciones
│   ├── header.php         # Cabecera con navbar y carrito lateral
│   └── footer.php         # Pie de página
├── admin/
│   ├── index.php          # Dashboard administrador
│   ├── sidebar.php        # Menú lateral del admin
│   ├── productos.php      # Lista de productos
│   ├── producto-nuevo.php # Agregar producto (código auto-generado)
│   ├── producto-editar.php# Editar producto
│   ├── categorias.php     # Gestión de categorías
│   ├── pedidos.php        # Ver y gestionar pedidos
│   ├── ver-pedido.php     # Detalle de pedido individual
│   └── reservaciones.php  # Gestión de citas del taller
└── cliente/
    └── mis-pedidos.php    # Historial de pedidos del cliente
```

## Instalación

### 1. Requisitos
- PHP 7.4+
- MySQL 5.7+ / MariaDB 10.3+
- Apache/Nginx con mod_rewrite
- XAMPP, WAMP o similar para local

### 2. Base de Datos
```sql
-- Ejecutar en phpMyAdmin o línea de comandos:
mysql -u root -p < database.sql
```

### 3. Configuración
Editar `includes/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'tu_usuario');
define('DB_PASS', 'tu_contraseña');
define('DB_NAME', 'jcramirez');
define('SITE_URL', 'http://localhost/jcramirez');  // cambiar en producción
```

### 4. Logo
Copiar el logo de J&C Ramírez como:
```
images/logo.jpg
```

### 5. Acceso Admin
- URL: `http://localhost/jcramirez/login.php`
- Correo: `admin@jcramirez.com`
- Contraseña: `password`
⚠️ **Cambiar la contraseña del admin inmediatamente después de instalar.**

## Funcionalidades

### Portal del Cliente
- 🏠 **Inicio** — Quiénes somos, estadísticas, productos destacados, mapa y contacto
- 🛒 **Tienda** — Catálogo con búsqueda, filtro por categoría, precios detalle/mayoreo
- 🛒 **Carrito** — Carrito lateral con ajuste automático de precio según cantidad
- 💳 **Checkout** — Formulario con nombre, DUI, teléfono
- 🎫 **Ticket** — Ticket generado automáticamente, imprimible
- 📅 **Reservaciones** — Agendar cita en el taller con fecha y hora
- 👤 **Mi Cuenta** — Login, registro, historial de pedidos

### Portal Admin
- 📊 **Dashboard** — Estadísticas, últimos pedidos, próximas citas
- 📦 **Productos** — CRUD completo, código auto-generado, foto opcional
- 🏷️ **Categorías** — Gestión de categorías
- 🛒 **Pedidos** — Ver todos los tickets, cambiar estado
- 📅 **Reservaciones** — Ver citas, agregar notas, cambiar estado

## Precios Mayoreo
El sistema detecta automáticamente si aplica precio de mayoreo según la cantidad mínima configurada por producto. Esto se muestra visualmente en el carrito y en el ticket.

## Seguridad
- Contraseñas con bcrypt (password_hash)
- Consultas con PDO + prepared statements (previene SQL injection)
- htmlspecialchars en toda salida de datos
- Validación de sesiones en rutas protegidas
