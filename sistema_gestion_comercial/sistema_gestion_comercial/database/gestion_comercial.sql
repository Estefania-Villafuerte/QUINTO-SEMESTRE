CREATE DATABASE IF NOT EXISTS gestion_comercial CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gestion_comercial;

CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  correo VARCHAR(120) NOT NULL UNIQUE,
  clave VARCHAR(255) NOT NULL,
  rol ENUM('Administrador','Empleado') NOT NULL DEFAULT 'Empleado',
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE clientes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(120) NOT NULL,
  cedula VARCHAR(20) NOT NULL UNIQUE,
  telefono VARCHAR(30),
  correo VARCHAR(120),
  direccion VARCHAR(180),
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE proveedores (
  id INT AUTO_INCREMENT PRIMARY KEY,
  empresa VARCHAR(140) NOT NULL,
  contacto VARCHAR(120) NOT NULL,
  telefono VARCHAR(30),
  correo VARCHAR(120),
  direccion VARCHAR(180),
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categorias (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL UNIQUE,
  descripcion VARCHAR(255),
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE productos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(140) NOT NULL,
  descripcion VARCHAR(255),
  precio DECIMAL(10,2) NOT NULL DEFAULT 0,
  stock INT NOT NULL DEFAULT 0,
  categoria_id INT,
  proveedor_id INT,
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_producto_categoria FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT fk_producto_proveedor FOREIGN KEY (proveedor_id) REFERENCES proveedores(id) ON UPDATE CASCADE ON DELETE SET NULL
);

-- Datos de demostración
INSERT INTO usuarios (nombre, correo, clave, rol) VALUES
('Administrador Demo','admin@demo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrador');
INSERT INTO clientes (nombre, cedula, telefono, correo, direccion) VALUES
('María López','1600000001','0991234567','maria@example.com','Puyo, Pastaza');
INSERT INTO proveedores (empresa, contacto, telefono, correo, direccion) VALUES
('Distribuidora Amazónica','Carlos Pérez','0987654321','ventas@example.com','Puyo, Pastaza');
INSERT INTO categorias (nombre, descripcion) VALUES
('Tecnología','Equipos y accesorios tecnológicos'),('Oficina','Materiales de oficina');
INSERT INTO productos (nombre, descripcion, precio, stock, categoria_id, proveedor_id) VALUES
('Mouse inalámbrico','Mouse óptico USB',12.50,25,1,1);
