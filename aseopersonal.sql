/*
Navicat MySQL Data Transfer

Source Server         : crud_2019
Source Server Version : 100417
Source Host           : localhost:3306
Source Database       : aseopersonal

Target Server Type    : MYSQL
Target Server Version : 100417
File Encoding         : 65001

Date: 2025-11-28 22:32:49
*/

SET FOREIGN_KEY_CHECKS=0;

-- ----------------------------
-- Table structure for asignacion-modulos
-- ----------------------------
DROP TABLE IF EXISTS `asignacion-modulos`;
CREATE TABLE `asignacion-modulos` (
  `id_asignacion` int(11) NOT NULL AUTO_INCREMENT,
  `id_producto` int(11) DEFAULT NULL,
  `cant` int(11) DEFAULT NULL,
  `id_modulo` int(11) DEFAULT NULL,
  PRIMARY KEY (`id_asignacion`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Records of asignacion-modulos
-- ----------------------------
INSERT INTO `asignacion-modulos` VALUES ('1', '1', '1', '32');
INSERT INTO `asignacion-modulos` VALUES ('3', '2', '5', '32');
INSERT INTO `asignacion-modulos` VALUES ('6', '1', '1', '1');
INSERT INTO `asignacion-modulos` VALUES ('7', '1', '1', '32');
INSERT INTO `asignacion-modulos` VALUES ('8', '2', '1', '1');
INSERT INTO `asignacion-modulos` VALUES ('9', '6', '1', '1');

-- ----------------------------
-- Table structure for colores
-- ----------------------------
DROP TABLE IF EXISTS `colores`;
CREATE TABLE `colores` (
  `id_color` int(11) NOT NULL AUTO_INCREMENT,
  `color` varchar(255) NOT NULL,
  PRIMARY KEY (`id_color`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Records of colores
-- ----------------------------
INSERT INTO `colores` VALUES ('1', '#00FF00');
INSERT INTO `colores` VALUES ('2', '#FFFF00');
INSERT INTO `colores` VALUES ('3', '#FF0000');

-- ----------------------------
-- Table structure for entregas
-- ----------------------------
DROP TABLE IF EXISTS `entregas`;
CREATE TABLE `entregas` (
  `id_entrega` int(11) NOT NULL AUTO_INCREMENT,
  `id_est` int(11) DEFAULT NULL,
  `id-modulo` int(11) DEFAULT NULL,
  `fecha_entrega` datetime DEFAULT current_timestamp(),
  `fecha_limite` datetime DEFAULT NULL,
  `id_estado` int(11) DEFAULT NULL,
  PRIMARY KEY (`id_entrega`),
  KEY `id_est` (`id_est`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Records of entregas
-- ----------------------------
INSERT INTO `entregas` VALUES ('6', '1', '1', '2025-11-13 22:24:40', '2025-11-30 22:24:47', '1');
INSERT INTO `entregas` VALUES ('8', '1', '1', '2025-11-25 22:50:27', '2025-11-30 22:50:35', '2');
INSERT INTO `entregas` VALUES ('9', '1', '1', '2025-11-19 22:50:45', '2025-11-30 22:50:55', '3');
INSERT INTO `entregas` VALUES ('10', '1', '1', '2025-11-05 22:17:18', '2025-11-26 22:17:22', '2');
INSERT INTO `entregas` VALUES ('11', '2', '32', '2025-11-12 00:00:00', '2025-11-28 00:00:00', '1');

-- ----------------------------
-- Table structure for estado
-- ----------------------------
DROP TABLE IF EXISTS `estado`;
CREATE TABLE `estado` (
  `id_estado` int(11) NOT NULL AUTO_INCREMENT,
  `estado` varchar(255) DEFAULT NULL,
  `id_color` int(11) DEFAULT NULL,
  PRIMARY KEY (`id_estado`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Records of estado
-- ----------------------------
INSERT INTO `estado` VALUES ('1', 'Pendiente', '2');
INSERT INTO `estado` VALUES ('2', 'Entregado', '1');
INSERT INTO `estado` VALUES ('3', 'Reintegrado', '3');

-- ----------------------------
-- Table structure for estudiantes
-- ----------------------------
DROP TABLE IF EXISTS `estudiantes`;
CREATE TABLE `estudiantes` (
  `id_est` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) DEFAULT NULL,
  `apellidos` varchar(100) DEFAULT NULL,
  `id_grupo` int(11) DEFAULT NULL,
  `sexo` char(255) DEFAULT NULL,
  PRIMARY KEY (`id_est`),
  KEY `id_grupo` (`id_grupo`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Records of estudiantes
-- ----------------------------
INSERT INTO `estudiantes` VALUES ('1', 'Juan', 'Pérez', '1', 'M');
INSERT INTO `estudiantes` VALUES ('2', 'Ana', 'Gómez', '1', 'F');
INSERT INTO `estudiantes` VALUES ('7', 'Osmel', 'Rodriguez', '4', 'M');

-- ----------------------------
-- Table structure for grupo
-- ----------------------------
DROP TABLE IF EXISTS `grupo`;
CREATE TABLE `grupo` (
  `id_grupo` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_grupo` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id_grupo`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Records of grupo
-- ----------------------------
INSERT INTO `grupo` VALUES ('1', '108A');
INSERT INTO `grupo` VALUES ('3', '208B');
INSERT INTO `grupo` VALUES ('4', '308B');

-- ----------------------------
-- Table structure for lotes
-- ----------------------------
DROP TABLE IF EXISTS `lotes`;
CREATE TABLE `lotes` (
  `id_lote` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_lote` varchar(100) NOT NULL,
  `fecha_creacion` datetime DEFAULT current_timestamp(),
  `creado_por` int(11) DEFAULT NULL,
  PRIMARY KEY (`id_lote`),
  KEY `creado_por` (`creado_por`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Records of lotes
-- ----------------------------
INSERT INTO `lotes` VALUES ('1', 'Aseo Noviembre', '2025-11-05 22:07:31', '2');

-- ----------------------------
-- Table structure for lote_detalle
-- ----------------------------
DROP TABLE IF EXISTS `lote_detalle`;
CREATE TABLE `lote_detalle` (
  `id_detalle` int(11) NOT NULL AUTO_INCREMENT,
  `id_lote` int(11) DEFAULT NULL,
  `id_producto` int(11) DEFAULT NULL,
  `cantidad_total` int(11) NOT NULL,
  PRIMARY KEY (`id_detalle`),
  KEY `id_lote` (`id_lote`),
  KEY `id_producto` (`id_producto`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Records of lote_detalle
-- ----------------------------
INSERT INTO `lote_detalle` VALUES ('1', '1', '1', '300');
INSERT INTO `lote_detalle` VALUES ('2', '1', '2', '200');
INSERT INTO `lote_detalle` VALUES ('3', '1', '3', '150');

-- ----------------------------
-- Table structure for modulo
-- ----------------------------
DROP TABLE IF EXISTS `modulo`;
CREATE TABLE `modulo` (
  `id_modulo` int(11) NOT NULL AUTO_INCREMENT,
  `modulo` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_modulo`)
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Records of modulo
-- ----------------------------
INSERT INTO `modulo` VALUES ('1', 'Modulo A');
INSERT INTO `modulo` VALUES ('32', 'Modulo B');

-- ----------------------------
-- Table structure for productos
-- ----------------------------
DROP TABLE IF EXISTS `productos`;
CREATE TABLE `productos` (
  `id_producto` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  PRIMARY KEY (`id_producto`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Records of productos
-- ----------------------------
INSERT INTO `productos` VALUES ('1', 'Jabón');
INSERT INTO `productos` VALUES ('2', 'Cepillo Dental');
INSERT INTO `productos` VALUES ('6', 'Pasta');

-- ----------------------------
-- Table structure for recepcion
-- ----------------------------
DROP TABLE IF EXISTS `recepcion`;
CREATE TABLE `recepcion` (
  `id_recepcion` int(11) NOT NULL AUTO_INCREMENT,
  `id_lote` int(11) DEFAULT NULL,
  `fecha_recepcion` datetime DEFAULT current_timestamp(),
  `recibido_por` int(11) DEFAULT NULL,
  PRIMARY KEY (`id_recepcion`),
  KEY `id_lote` (`id_lote`),
  KEY `recibido_por` (`recibido_por`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Records of recepcion
-- ----------------------------
INSERT INTO `recepcion` VALUES ('1', '1', '2025-11-05 22:07:32', '3');

-- ----------------------------
-- Table structure for roles
-- ----------------------------
DROP TABLE IF EXISTS `roles`;
CREATE TABLE `roles` (
  `id-rol` int(11) NOT NULL AUTO_INCREMENT,
  `rol` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id-rol`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Records of roles
-- ----------------------------
INSERT INTO `roles` VALUES ('1', 'admin');
INSERT INTO `roles` VALUES ('2', 'logistico');
INSERT INTO `roles` VALUES ('3', 'encargada');

-- ----------------------------
-- Table structure for stock_encargada
-- ----------------------------
DROP TABLE IF EXISTS `stock_encargada`;
CREATE TABLE `stock_encargada` (
  `id_stock` int(11) NOT NULL AUTO_INCREMENT,
  `id_producto` int(11) DEFAULT NULL,
  `cantidad_disponible` int(11) DEFAULT 0,
  PRIMARY KEY (`id_stock`),
  UNIQUE KEY `id_producto` (`id_producto`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Records of stock_encargada
-- ----------------------------
INSERT INTO `stock_encargada` VALUES ('1', '1', '300');
INSERT INTO `stock_encargada` VALUES ('2', '2', '200');
INSERT INTO `stock_encargada` VALUES ('3', '3', '150');

-- ----------------------------
-- Table structure for usuarios
-- ----------------------------
DROP TABLE IF EXISTS `usuarios`;
CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_usuario` varchar(50) NOT NULL,
  `clave` varchar(100) NOT NULL,
  `id-rol` int(11) DEFAULT NULL,
  PRIMARY KEY (`id_usuario`),
  UNIQUE KEY `nombre_usuario` (`nombre_usuario`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Records of usuarios
-- ----------------------------
INSERT INTO `usuarios` VALUES ('1', 'admin', '1234', '1');
INSERT INTO `usuarios` VALUES ('2', 'logistica01', '1234', '2');
INSERT INTO `usuarios` VALUES ('3', 'encargada01', '1234', '3');

-- ----------------------------
-- Event structure for reintegro_automatico
-- ----------------------------
DROP EVENT IF EXISTS `reintegro_automatico`;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` EVENT `reintegro_automatico` ON SCHEDULE EVERY 1 MINUTE STARTS '2025-11-05 23:07:31' ON COMPLETION NOT PRESERVE ENABLE DO UPDATE entregas
    SET estado = 'reintegrado'
    WHERE estado = 'pendiente' AND NOW() >= fecha_limite
;;
DELIMITER ;

-- ----------------------------
-- Table structure for trazas
-- ----------------------------
DROP TABLE IF EXISTS `trazas`;
CREATE TABLE `trazas` (
  `id_traza` int(11) NOT NULL AUTO_INCREMENT,
  `id_usuario` int(11) DEFAULT NULL,
  `accion` text DEFAULT NULL,
  `fecha` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id_traza`),
  KEY `id_usuario` (`id_usuario`),
  CONSTRAINT `trazas_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
