-- Datos semilla de prueba (contrasena demo local: admin123)
USE mini_crm;

INSERT INTO usuarios (nombre, email, password_hash, rol) VALUES
('Administrador', 'admin@crm.local', '$2y$10$a2wUHfLO7KDSPr0ITP6DhO9orW6srJ4ImMoUGQOeQMkCjCkZTNHZ.', 'admin'),
('Carlos Vendedor', 'carlos@crm.local', '$2y$10$a2wUHfLO7KDSPr0ITP6DhO9orW6srJ4ImMoUGQOeQMkCjCkZTNHZ.', 'agente');

INSERT INTO clientes (nombre, empresa, telefono, email, estado, valor_estimado, creado_por) VALUES
('Roberto Martinez', 'Logistica del Norte', '6621234567', 'roberto@logistica.com', 'ganado', 15000.00, 1),
('Ana Lucia Gomez', 'Comercializadora MX', '6629876543', 'ana@comercializadora.com', 'en_negociacion', 8500.00, 2),
('Hector Valenzuela', 'Consultoria TI', '6625551234', 'hector@consultoriati.com', 'nuevo', 4200.00, 1);
