-- Esquema de Ciber Delicias para MySQL 8.4 (CodeIgniter 4).
-- Docker Compose lo importa solo al crear el volumen de la base por primera vez.
-- Para una instalación local sin Docker: crea antes la base `ciberdelicias`
-- (CREATE DATABASE ciberdelicias CHARACTER SET utf8mb4;) y ejecuta este archivo en ella.
-- Contraseña inicial de ambos usuarios: admin
SET NAMES utf8mb4;

CREATE TABLE `tbl_rol` (
  `id_rol` INT NOT NULL AUTO_INCREMENT,
  `nombre_rol` VARCHAR(150) NOT NULL,
  PRIMARY KEY (`id_rol`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `tbl_users` (
  `id_user` INT NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(150) NOT NULL,
  `password` VARCHAR(255) NOT NULL COMMENT 'password_hash(); se aceptan MD5 heredados y se convierten al iniciar sesion',
  `nombres` VARCHAR(150) NOT NULL,
  `apellidos` VARCHAR(150) NOT NULL,
  `telefono` VARCHAR(150) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `tipo` INT NOT NULL COMMENT '1=Administrador | 2=Cliente',
  `estado_usuario` TINYINT(1) NOT NULL,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `uq_users_username` (`username`),
  FOREIGN KEY (`tipo`) REFERENCES `tbl_rol` (`id_rol`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `product` (
  `product_id` INT NOT NULL AUTO_INCREMENT,
  `product_name` VARCHAR(100) DEFAULT NULL,
  `product_description` VARCHAR(300) DEFAULT NULL,
  `product_price` DECIMAL(10,2) NOT NULL,
  `category` ENUM('menu','extras') NOT NULL DEFAULT 'extras' COMMENT 'menu=Menú | extras=Extras',
  `product_image` VARCHAR(100) NOT NULL,
  `status` TINYINT(1) NOT NULL,
  PRIMARY KEY (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `orders` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `customer_id` INT DEFAULT NULL COMMENT 'NULL = pedido sin cuenta desde la página de inicio',
  `guest_name` VARCHAR(150) DEFAULT NULL COMMENT 'Nombre de quien pide sin cuenta',
  `guest_phone` VARCHAR(20) DEFAULT NULL COMMENT 'Teléfono de quien pide sin cuenta',
  `grand_total` DECIMAL(10,2) NOT NULL,
  `created` DATETIME NOT NULL,
  `modified` DATETIME NOT NULL,
  `status` ENUM('1','0') NOT NULL DEFAULT '1' COMMENT '1=Pendiente | 0=Atendido',
  PRIMARY KEY (`id`),
  FOREIGN KEY (`customer_id`) REFERENCES `tbl_users` (`id_user`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `order_items` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `order_id` INT NOT NULL,
  `product_id` INT NOT NULL,
  `quantity` INT NOT NULL,
  `sub_total` DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  FOREIGN KEY (`product_id`) REFERENCES `product` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `tbl_rol` (`id_rol`, `nombre_rol`) VALUES
(1, 'Administrador'),
(2, 'Cliente');

INSERT INTO `tbl_users` (`id_user`, `username`, `password`, `nombres`, `apellidos`, `telefono`, `email`, `tipo`, `estado_usuario`) VALUES
(1, 'admin', '$2y$12$cW6RO1xc2Cl/uHU2JaDEbOoCfH20oOwsrnZ1jWKGb.7ace34n3AhK', 'Camilo Renato', 'Núñez Alaynia', '932035462', '71714264@ucsm.edu.pe', 1, 1),
(2, 'vale', '$2y$12$cW6RO1xc2Cl/uHU2JaDEbOoCfH20oOwsrnZ1jWKGb.7ace34n3AhK', 'Valeria Yolanda', 'Valdivia Urquizo', '993728431', '71058662@ucsm.edu.pe', 2, 1);
