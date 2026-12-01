CREATE DATABASE IF NOT EXISTS indumarket CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE indumarket;

-- Reinstalación limpia: borra las tablas si ya existían
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS pedido_detalle, pedidos, carrito, calificaciones, transacciones, mensajes, materiales, usuarios;
SET FOREIGN_KEY_CHECKS = 1;


CREATE TABLE usuarios (
  id_usuario INT(11) NOT NULL AUTO_INCREMENT,
  nombre_empresa VARCHAR(150) NOT NULL,
  correo VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  rol ENUM('comprador','vendedor','admin') NOT NULL DEFAULT 'comprador',
  ciudad VARCHAR(100) DEFAULT NULL,
  descripcion TEXT,
  fecha_registro TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_usuario)
) ENGINE=InnoDB;

CREATE TABLE materiales (
  id_material INT(11) NOT NULL AUTO_INCREMENT,
  nombre_material VARCHAR(255) NOT NULL,
  categoria ENUM('Metales','Plásticos','Madera','Químicos','Textiles','Electrónicos','Otros') NOT NULL DEFAULT 'Otros',
  estado ENUM('Nuevo','Usado','Sobrante','Residuo') NOT NULL DEFAULT 'Nuevo',
  precio DECIMAL(12,2) NOT NULL DEFAULT 0,
  cantidad DECIMAL(10,2) NOT NULL DEFAULT 0,
  unidad_medida ENUM('kg','ton','m','m2','m3','pieza','litro') NOT NULL DEFAULT 'kg',
  ubicacion VARCHAR(255) DEFAULT NULL,
  foto_ruta VARCHAR(255) DEFAULT NULL,
  descripcion TEXT,
  id_vendedor INT(11) NOT NULL,
  estatus ENUM('Disponible','Reservado','Vendido') NOT NULL DEFAULT 'Disponible',
  fecha_publicacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_material),
  CONSTRAINT fk_mat_vendedor FOREIGN KEY (id_vendedor) REFERENCES usuarios(id_usuario) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE mensajes (
  id_mensaje INT(11) NOT NULL AUTO_INCREMENT,
  id_remitente INT(11) NOT NULL,
  id_destinatario INT(11) NOT NULL,
  id_material INT(11) DEFAULT NULL,
  mensaje TEXT NOT NULL,
  leido TINYINT(1) NOT NULL DEFAULT 0,
  fecha TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_mensaje),
  CONSTRAINT fk_msg_rem FOREIGN KEY (id_remitente) REFERENCES usuarios(id_usuario) ON DELETE CASCADE,
  CONSTRAINT fk_msg_des FOREIGN KEY (id_destinatario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE,
  CONSTRAINT fk_msg_mat FOREIGN KEY (id_material) REFERENCES materiales(id_material) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE transacciones (
  id_transaccion INT(11) NOT NULL AUTO_INCREMENT,
  id_material INT(11) NOT NULL,
  id_comprador INT(11) NOT NULL,
  fecha_contacto TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_transaccion),
  CONSTRAINT fk_tr_mat FOREIGN KEY (id_material) REFERENCES materiales(id_material) ON DELETE CASCADE,
  CONSTRAINT fk_tr_comp FOREIGN KEY (id_comprador) REFERENCES usuarios(id_usuario) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE calificaciones (
  id INT(11) NOT NULL AUTO_INCREMENT,
  id_vendedor INT(11) NOT NULL,
  id_comprador INT(11) NOT NULL,
  calificacion INT(11) NOT NULL,
  comentario TEXT,
  PRIMARY KEY (id),
  CONSTRAINT chk_calif CHECK (calificacion BETWEEN 1 AND 5),
  CONSTRAINT fk_cal_vend FOREIGN KEY (id_vendedor) REFERENCES usuarios(id_usuario) ON DELETE CASCADE,
  CONSTRAINT fk_cal_comp FOREIGN KEY (id_comprador) REFERENCES usuarios(id_usuario) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE carrito (
  id_carrito INT(11) NOT NULL AUTO_INCREMENT,
  id_usuario INT(11) NOT NULL,
  id_material INT(11) NOT NULL,
  cantidad DECIMAL(10,2) NOT NULL DEFAULT 1,
  PRIMARY KEY (id_carrito),
  UNIQUE KEY uq_carrito (id_usuario, id_material),
  CONSTRAINT fk_car_usr FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE,
  CONSTRAINT fk_car_mat FOREIGN KEY (id_material) REFERENCES materiales(id_material) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE pedidos (
  id_pedido INT(11) NOT NULL AUTO_INCREMENT,
  id_comprador INT(11) NOT NULL,
  total DECIMAL(12,2) NOT NULL,
  metodo_pago ENUM('credito','debito') NOT NULL,
  marca_tarjeta VARCHAR(20) DEFAULT NULL,
  ultimos4 CHAR(4) DEFAULT NULL,
  titular VARCHAR(100) DEFAULT NULL,
  fecha TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_pedido),
  CONSTRAINT fk_ped_comp FOREIGN KEY (id_comprador) REFERENCES usuarios(id_usuario) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE pedido_detalle (
  id_detalle INT(11) NOT NULL AUTO_INCREMENT,
  id_pedido INT(11) NOT NULL,
  id_material INT(11) DEFAULT NULL,
  id_vendedor INT(11) NOT NULL,
  nombre_material VARCHAR(255) NOT NULL,
  cantidad DECIMAL(10,2) NOT NULL,
  precio_unitario DECIMAL(12,2) NOT NULL,
  subtotal DECIMAL(12,2) NOT NULL,
  PRIMARY KEY (id_detalle),
  CONSTRAINT fk_det_ped FOREIGN KEY (id_pedido) REFERENCES pedidos(id_pedido) ON DELETE CASCADE,
  CONSTRAINT fk_det_mat FOREIGN KEY (id_material) REFERENCES materiales(id_material) ON DELETE SET NULL,
  CONSTRAINT fk_det_vend FOREIGN KEY (id_vendedor) REFERENCES usuarios(id_usuario) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE INDEX idx_mat_categoria ON materiales(categoria);
CREATE INDEX idx_mat_estatus ON materiales(estatus);
CREATE INDEX idx_msg_dest ON mensajes(id_destinatario, leido);
CREATE INDEX idx_det_vend ON pedido_detalle(id_vendedor);

