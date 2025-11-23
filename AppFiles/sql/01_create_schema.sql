-- ================================================
-- BASE DE DATOS
-- ================================================
CREATE DATABASE IF NOT EXISTS miapp_clientes
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE miapp_clientes;

-- ================================================
-- TABLA USUARIOS
-- ================================================
DROP TABLE IF EXISTS usuarios;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    rol ENUM('agente','cliente') NOT NULL,
    estado ENUM('Activo','Inactivo') DEFAULT 'Activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ================================================
-- TABLA CLIENTES
-- ================================================
DROP TABLE IF EXISTS clientes;

CREATE TABLE clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    rut VARCHAR(12) NOT NULL UNIQUE,
    nombre VARCHAR(80) NOT NULL,
    direccion VARCHAR(150) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    tipo_plan ENUM('normal','bueno','excelente','oferta') NOT NULL,
    tipo_cambio ENUM('actualizacion','cambio_plan') DEFAULT 'actualizacion',
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ================================================
-- TABLA CREDITOS
-- ================================================
DROP TABLE IF EXISTS creditos;

CREATE TABLE creditos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT NOT NULL,
    monto DECIMAL(12,2) NOT NULL,
    fecha_consumo DATE NOT NULL,
    FOREIGN KEY (id_cliente) REFERENCES clientes(id) ON DELETE CASCADE,
    INDEX idx_cliente_fecha (id_cliente, fecha_consumo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ================================================
-- VISTA PROMEDIO MENSUAL
-- ================================================
DROP VIEW IF EXISTS vw_promedio_credito_mensual;

CREATE VIEW vw_promedio_credito_mensual AS
SELECT
  c.id AS cliente_id,
  c.rut,
  c.nombre,
  m.periodo,
  IFNULL(ROUND(AVG(m.monto),2),0) AS promedio_mensual
FROM clientes c
LEFT JOIN (
  SELECT id_cliente, monto, DATE_FORMAT(fecha_consumo, '%Y-%m') AS periodo
  FROM creditos
) m ON m.id_cliente = c.id
GROUP BY c.id, c.rut, c.nombre, m.periodo;

-- ================================================
-- DATOS DE PRUEBA
-- ================================================
INSERT INTO usuarios (username, email, password_hash, rol, estado)
VALUES
-- AGENTES
('AgenteJuan', 'juan.agente@enlinea.cl', SHA2('Agente$Juan1', 256), 'agente', 'Activo'),
('AgenteAna',  'ana.agente@enlinea.cl',  SHA2('Agente$Ana1',  256), 'agente', 'Activo'),

-- CLIENTES
('ClientePedro', 'pedro.cliente@correo.cl', SHA2('Pedro$2024',256), 'cliente', 'Activo'),
('ClienteMaria', 'maria.cliente@correo.cl', SHA2('Maria$2024',256), 'cliente', 'Activo'),
('ClienteJose',  'jose.cliente@correo.cl',  SHA2('Jose$2024',256),  'cliente', 'Activo');

-- ================================================
-- CLIENTES DATOS PERSONALES
-- ================================================
INSERT INTO clientes (id_usuario, rut, nombre, direccion, email, telefono, tipo_plan, tipo_cambio)
VALUES
(3, '12.345.678-9', 'Pedro Martínez', 'Av. Central 100', 'pedro.cliente@correo.cl', '987654321', 'bueno', 'actualizacion'),
(4, '11.111.111-1', 'Maria López',    'Calle Norte 50', 'maria.cliente@correo.cl', '965432100', 'excelente', 'cambio_plan'),
(5, '22.222.222-2', 'José Ramos',     'Calle Sur 200',  'jose.cliente@correo.cl',  '912343434', 'normal', 'actualizacion');

-- ================================================
-- CREDITOS
-- ================================================
INSERT INTO creditos (id_cliente, monto, fecha_consumo)
VALUES
-- Pedro (ID cliente 1)
(1, 15000, '2025-01-05'),
(1, 18000, '2025-02-10'),
(1, 20000, '2025-03-15'),

-- María (ID cliente 2)
(2, 30000, '2025-01-20'),
(2, 32000, '2025-02-19'),
(2, 31000, '2025-03-11'),

-- José (ID cliente 3)
(3, 10000, '2025-01-03'),
(3, 9000,  '2025-02-14'),
(3, 11000, '2025-03-20');
