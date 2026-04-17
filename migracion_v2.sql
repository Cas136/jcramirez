-- ══════════════════════════════════════════════════════════════
--  MIGRACIÓN v2 — J&C Ramírez
--  Ejecutá esto si ya tenés la base de datos instalada.
--  Solo agrega las columnas/relaciones nuevas sin borrar datos.
-- ══════════════════════════════════════════════════════════════

USE jcramirez;

-- 1. Agregar usuario_id a reservaciones para vincular al cliente
ALTER TABLE reservaciones 
  ADD COLUMN IF NOT EXISTS usuario_id INT NULL AFTER numero_reserva;

ALTER TABLE reservaciones 
  ADD CONSTRAINT IF NOT EXISTS fk_res_usuario 
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL;

-- 2. (Por si acaso) Columnas de pedidos que se agregaron antes
ALTER TABLE pedidos 
  ADD COLUMN IF NOT EXISTS motivo_cancelacion TEXT NULL AFTER estado;

ALTER TABLE pedidos 
  ADD COLUMN IF NOT EXISTS cancelado_por ENUM('cliente','admin') NULL AFTER motivo_cancelacion;

-- ══════════════════════════════════════════════════════════════
--  Verificación: debería mostrar usuario_id en la tabla
-- ══════════════════════════════════════════════════════════════
-- DESCRIBE reservaciones;
