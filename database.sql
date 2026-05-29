CREATE DATABASE IF NOT EXISTS carola_hotel_arequipa
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE carola_hotel_arequipa;

CREATE TABLE IF NOT EXISTS clientes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL UNIQUE,
  telefono VARCHAR(30) NULL,
  documento VARCHAR(30) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS habitaciones (
  id INT AUTO_INCREMENT PRIMARY KEY,
  numero VARCHAR(20) NOT NULL UNIQUE,
  tipo VARCHAR(80) NOT NULL,
  descripcion TEXT NULL,
  capacidad INT NOT NULL DEFAULT 2,
  precio DECIMAL(10,2) NOT NULL DEFAULT 0,
  estado ENUM('disponible','ocupada','mantenimiento') NOT NULL DEFAULT 'disponible',
  imagen VARCHAR(160) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS reservas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  cliente_id INT NOT NULL,
  habitacion_id INT NOT NULL,
  fecha_entrada DATE NOT NULL,
  fecha_salida DATE NOT NULL,
  personas INT NOT NULL DEFAULT 1,
  estado ENUM('pendiente','confirmada','cancelada') NOT NULL DEFAULT 'pendiente',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_reservas_clientes FOREIGN KEY (cliente_id) REFERENCES clientes(id),
  CONSTRAINT fk_reservas_habitaciones FOREIGN KEY (habitacion_id) REFERENCES habitaciones(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL UNIQUE,
  password VARCHAR(32) NOT NULL,
  rol ENUM('admin','huesped') NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO clientes (nombre, email, telefono, documento) VALUES
('Lucía Vargas', 'huesped@hotelarequipa.com', '+51 987 654 321', 'DNI 70123456'),
('Mateo Salas', 'mateo.salas@example.com', '+51 954 222 111', 'DNI 73456120'),
('Camila Rojas', 'camila.rojas@example.com', '+51 944 555 666', 'CE 00451233')
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre), telefono = VALUES(telefono), documento = VALUES(documento);

INSERT INTO habitaciones (numero, tipo, descripcion, capacidad, precio, estado, imagen) VALUES
('101', 'Habitación Simple', 'Ambiente cálido para viajeros individuales, con escritorio, cama queen y baño privado.', 1, 180.00, 'disponible', 'img/room-simple.jpg'),
('204', 'Habitación Doble', 'Habitación luminosa con dos camas, vista urbana y detalles inspirados en sillar arequipeño.', 2, 280.00, 'disponible', 'img/room-double.jpg'),
('305', 'Suite Deluxe', 'Suite amplia con sala privada, cama king, tina de relajación y amenidades premium.', 3, 460.00, 'disponible', 'img/room-suite.jpg'),
('401', 'Suite Presidencial', 'La experiencia más exclusiva del hotel, con terraza, comedor privado y vista panorámica.', 4, 780.00, 'mantenimiento', 'img/room-presidential.jpg')
ON DUPLICATE KEY UPDATE tipo = VALUES(tipo), descripcion = VALUES(descripcion), capacidad = VALUES(capacidad), precio = VALUES(precio), estado = VALUES(estado), imagen = VALUES(imagen);

INSERT INTO usuarios (nombre, email, password, rol) VALUES
('Administrador Hotel Arequipa', 'admin@hotelarequipa.com', MD5('admin123'), 'admin'),
('Lucía Vargas', 'huesped@hotelarequipa.com', MD5('huesped123'), 'huesped')
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre), password = VALUES(password), rol = VALUES(rol);

INSERT INTO reservas (cliente_id, habitacion_id, fecha_entrada, fecha_salida, personas, estado)
SELECT c.id, h.id, '2026-06-12', '2026-06-15', 2, 'confirmada'
FROM clientes c
JOIN habitaciones h ON h.numero = '204'
WHERE c.email = 'huesped@hotelarequipa.com'
AND NOT EXISTS (
  SELECT 1 FROM reservas r
  WHERE r.cliente_id = c.id
  AND r.habitacion_id = h.id
  AND r.fecha_entrada = '2026-06-12'
);
