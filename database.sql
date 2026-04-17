
CREATE DATABASE IF NOT EXISTS jcramirez CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE jcramirez;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    correo VARCHAR(150) UNIQUE NOT NULL,
    telefono VARCHAR(20),
    dui VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    rol ENUM('cliente','admin') DEFAULT 'cliente',
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT
);

CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(20) UNIQUE NOT NULL,
    nombre VARCHAR(200) NOT NULL,
    descripcion TEXT,
    precio_detalle DECIMAL(10,2) NOT NULL,
    precio_mayoreo DECIMAL(10,2) NOT NULL,
    min_mayoreo INT DEFAULT 10,
    stock INT DEFAULT 0,
    foto VARCHAR(255),
    categoria_id INT,
    activo TINYINT(1) DEFAULT 1,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id)
);

CREATE TABLE pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero_ticket VARCHAR(20) UNIQUE NOT NULL,
    usuario_id INT,
    nombre_cliente VARCHAR(150),
    dui_cliente VARCHAR(20),
    telefono_cliente VARCHAR(20),
    tipo_venta ENUM('detalle','mayoreo') DEFAULT 'detalle',
    total DECIMAL(10,2) NOT NULL,
    estado ENUM('pendiente','confirmado','entregado','cancelado') DEFAULT 'pendiente',
    motivo_cancelacion TEXT NULL,
    cancelado_por ENUM('cliente','admin') NULL,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

CREATE TABLE pedido_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT NOT NULL,
    producto_id INT NOT NULL,
    cantidad INT NOT NULL,
    precio_unitario DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (pedido_id) REFERENCES pedidos(id),
    FOREIGN KEY (producto_id) REFERENCES productos(id)
);

-- ★ ACTUALIZADO: reservaciones ahora vincula al usuario registrado
CREATE TABLE reservaciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero_reserva VARCHAR(20) UNIQUE NOT NULL,
    usuario_id INT NULL,                          -- NULL si reservó sin cuenta
    nombre VARCHAR(150) NOT NULL,
    dui VARCHAR(20),
    telefono VARCHAR(20) NOT NULL,
    modelo_moto VARCHAR(150) NOT NULL,
    descripcion_moto TEXT,
    problema TEXT NOT NULL,
    fecha_cita DATE NOT NULL,
    hora_cita TIME NOT NULL,
    estado ENUM('pendiente','confirmada','completada','cancelada') DEFAULT 'pendiente',
    notas_taller TEXT,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL
);

-- Admin por defecto (pass: password)
INSERT INTO usuarios (nombre, correo, telefono, password, rol) VALUES
('Administrador J&C', 'admin@jcramirez.com', '60052272',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

INSERT INTO categorias (nombre) VALUES
('Frenos'), ('Motor'), ('Llantas'), ('Electricidad'), ('Accesorios'), ('Suspensión');

