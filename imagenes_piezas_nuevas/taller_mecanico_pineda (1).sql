-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 24-11-2025 a las 19:56:21
-- Versión del servidor: 8.3.0
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `taller_mecanico_pineda`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `administrador`
--

CREATE TABLE `administrador` (
  `id_admin` int NOT NULL,
  `nombre_usuario` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contraseña` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telefono` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tipo_usuario` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Administrador'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `administrador`
--

INSERT INTO `administrador` (`id_admin`, `nombre_usuario`, `contraseña`, `nombre`, `email`, `telefono`, `tipo_usuario`) VALUES
(1, 'gfe', '12345678', 'Alan', 'alan@gmail.com', '1234567890', 'Administrador');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cliente`
--

CREATE TABLE `cliente` (
  `id_cliente` int NOT NULL,
  `nombre` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `apellidos` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telefono` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre_usuario` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contraseña` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `direccion` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tipo_usuario` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Cliente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `cliente`
--

INSERT INTO `cliente` (`id_cliente`, `nombre`, `apellidos`, `telefono`, `email`, `nombre_usuario`, `contraseña`, `direccion`, `tipo_usuario`) VALUES
(1, 'Jose Luis', 'Velazquez Castillo', '1234567890', 'iron.luis26@gmail.com', 'lu', '123456789', 'direcionlomas', 'Cliente'),
(14, 'Alan25', 'Matinez', '1234567890', 'alan123@gmail.com', 'Halan', '123456789', 'lomasdelSur', 'Cliente'),
(15, 'ORLANDO', 'Joaquin', '4831184064', 'orlando@gmail.com', 'SMN SMN', '123456789', 'direcionlomas', 'Cliente'),
(24, 'rafael', 'Cristobal', '1234567890', 'vrg@gmail.com', 'rafa', '12345678', 'LomasCabas', 'Cliente'),
(25, 'susana', 'gonzales', '1234567890', 'gonzales@gmail.com', 'susy', '123456789', 'loma bonita', 'Cliente');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `fotografia`
--

CREATE TABLE `fotografia` (
  `id_foto` int NOT NULL,
  `id_servicio` int NOT NULL,
  `ruta_imagen` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion_foto` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `fotografia`
--

INSERT INTO `fotografia` (`id_foto`, `id_servicio`, `ruta_imagen`, `descripcion_foto`) VALUES
(1, 1, 'C:xampp	mpphp48BA.tmp', 'bien'),
(2, 6, 'ventas.jpg', 'Bien'),
(3, 12, 'logon.jpg', 'bien');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pago`
--

CREATE TABLE `pago` (
  `id_pago` int NOT NULL,
  `id_servicio` int NOT NULL,
  `monto` int NOT NULL,
  `monto_faltante` int NOT NULL,
  `fecha_pago` date NOT NULL,
  `estado_pago` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pendiente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `pago`
--

INSERT INTO `pago` (`id_pago`, `id_servicio`, `monto`, `monto_faltante`, `fecha_pago`, `estado_pago`) VALUES
(1, 2, 12007, 0, '2025-11-20', 'Completo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id_producto` int NOT NULL,
  `nombre` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `categoria` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `cantidad` int NOT NULL,
  `descripcion` text COLLATE utf8mb4_general_ci,
  `fecha_registro` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id_producto`, `nombre`, `categoria`, `precio`, `cantidad`, `descripcion`, `fecha_registro`) VALUES
(1, 'Laptop Dell Inspiron 15', 'Computadoras', 15899.99, 12, 'Laptop con procesador Intel i5, 8GB RAM y SSD de 512GB.', '2025-11-04 01:56:13'),
(2, 'Monitor Samsung 24\"', 'Periféricos', 2899.50, 25, 'Monitor LED de 24 pulgadas Full HD con puerto HDMI.', '2025-11-04 01:56:13'),
(3, 'Teclado Logitech K120', 'Periféricos', 399.00, 40, 'Teclado alámbrico resistente al derrame de líquidos.', '2025-11-04 01:56:13'),
(4, 'Mouse inalámbrico HP 200', 'Periféricos', 349.99, 50, 'Mouse ergonómico con conectividad inalámbrica USB.', '2025-11-04 01:56:13'),
(5, 'Impresora Epson EcoTank L3250', 'Impresoras', 4999.00, 8, 'Impresora multifuncional con sistema de tinta continua.', '2025-11-04 01:56:13'),
(6, 'Disco Duro Externo Seagate 1TB', 'Almacenamiento', 1399.00, 20, 'Disco duro portátil con conexión USB 3.0.', '2025-11-04 01:56:13'),
(7, 'Memoria USB Kingston 64GB', 'Almacenamiento', 249.00, 100, 'Memoria flash USB 3.1 con diseño compacto.', '2025-11-04 01:56:13'),
(8, 'Router TP-Link Archer C50', 'Redes', 899.00, 15, 'Router Wi-Fi de doble banda con velocidad de hasta 1200 Mbps.', '2025-11-04 01:56:13'),
(9, 'Audífonos Sony WH-CH520', 'Audio', 1299.00, 30, 'Audífonos inalámbricos Bluetooth con micrófono integrado.', '2025-11-04 01:56:13'),
(10, 'Proyector BenQ MS550', 'Proyección', 8999.99, 5, 'Proyector SVGA de 3600 lúmenes ideal para oficinas.', '2025-11-04 01:56:13'),
(11, 'Silla ergonómica OfficePro', 'Muebles', 3499.00, 10, 'Silla ajustable con soporte lumbar y malla transpirable.', '2025-11-04 01:56:13'),
(12, 'Cable HDMI 2.0 de 2 metros', 'Accesorios', 199.00, 60, 'Cable HDMI de alta velocidad compatible con 4K.', '2025-11-04 01:56:13'),
(13, 'Tablet Lenovo M10', 'Tablets', 4999.00, 7, 'Tablet de 10.1 pulgadas con Android 13 y 4GB RAM.', '2025-11-04 01:56:13'),
(14, 'Smartphone Xiaomi Redmi Note 12', 'Celulares', 6399.00, 18, 'Teléfono con cámara de 50MP y batería de 5000mAh.', '2025-11-04 01:56:13'),
(15, 'Cámara de Seguridad Hikvision', 'Seguridad', 1799.00, 12, 'Cámara IP con visión nocturna y detección de movimiento.', '2025-11-04 01:56:13'),
(16, 'Fuente de Poder EVGA 500W', 'Componentes', 899.00, 22, 'Fuente certificada 80 Plus White, ideal para PCs de oficina.', '2025-11-04 01:56:13'),
(17, 'Tarjeta Madre ASUS Prime B450M', 'Componentes', 2299.00, 10, 'Compatible con procesadores AMD Ryzen, soporte DDR4.', '2025-11-04 01:56:13'),
(18, 'Memoria RAM Corsair 8GB DDR4', 'Componentes', 999.00, 25, 'Módulo DDR4 a 3200 MHz para computadoras de escritorio.', '2025-11-04 01:56:13'),
(19, 'Disco SSD Kingston 480GB', 'Almacenamiento', 1199.00, 30, 'SSD SATA III de alto rendimiento para laptops y PCs.', '2025-11-04 01:56:13'),
(20, 'Smartwatch Amazfit Bip 3', 'Wearables', 1699.00, 15, 'Reloj inteligente con monitor de ritmo cardíaco y GPS.', '2025-11-04 01:56:13');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `recordatorio`
--

CREATE TABLE `recordatorio` (
  `id_recordatorio` int NOT NULL,
  `id_servicio` int NOT NULL,
  `fecha_recordatorio` date NOT NULL,
  `tipo` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `estatus` enum('pendiente','enviado','cumplido') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pendiente',
  `prioridad` enum('Baja','Media','Alta') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Media',
  `fecha_vencimiento` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicio`
--

CREATE TABLE `servicio` (
  `id_servicio` int NOT NULL,
  `id_vehiculo` int NOT NULL,
  `id_tipo_servicio` int NOT NULL,
  `fecha_servicio` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kilometraje` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion_trabajo` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `proximo_servicio_fecha` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `proximo_servicio_km` int DEFAULT NULL,
  `costo_servicio` int NOT NULL,
  `estado_servicio` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'En servicio'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `servicio`
--

INSERT INTO `servicio` (`id_servicio`, `id_vehiculo`, `id_tipo_servicio`, `fecha_servicio`, `kilometraje`, `descripcion_trabajo`, `proximo_servicio_fecha`, `proximo_servicio_km`, `costo_servicio`, `estado_servicio`) VALUES
(1, 1, 1, '2025-10-23', '1234567890', 'chidote', '2026-03-31', 1234567890, 28000, 'Finalizado'),
(2, 4, 18, '2025-10-23', '1234567890', 'chidote', '2025-12-23', 124546, 12007, 'En Servicio'),
(3, 5, 1, '2025-10-24', '4567685675', 'todo bien', '2025-12-24', 56809, 15000, '0'),
(4, 5, 15, '2025-10-24', '8479942422', 'chidote', '2025-12-24', 6684, 12000, '0'),
(6, 1, 8, '2025-11-20', '46000', 'Cambio de bujías', '2026-05-20', 52000, 1200, '0'),
(7, 6, 1, '27/12/2025', '4651648651', 'bsgkjbsrkjg', '25/12/2025', 465156132, 1000, '0'),
(8, 3, 15, '2025-11-28', '123456', 'efhjkbwaligrb', '2026-01-01', 123456, 1200, 'Finalizado'),
(9, 7, 8, '2025-11-20', '235465', '3ug5bqgon|', '2025-11-29', 122334, 1500, 'En Servicio'),
(10, 7, 16, '2025-11-19', '123456', 'rctytvgubhijn', '2025-12-24', 133654, 1200, 'En servicio'),
(11, 8, 1, '2025-11-20', '379', 'todo bien', '2026-01-21', 890, 200, 'Finalizado'),
(12, 8, 8, '2025-11-20', '390', 'chidote', '2026-01-20', 6779, 300, 'Finalizado'),
(13, 9, 1, '2025-11-21', '245767', 'le falta ', '2025-12-21', 2456, 1245, 'Finalizado');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_servicio`
--

CREATE TABLE `tipo_servicio` (
  `id_tipo_servicio` int NOT NULL,
  `descripcion` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tipo_servicio`
--

INSERT INTO `tipo_servicio` (`id_tipo_servicio`, `descripcion`) VALUES
(16, 'Acomodo'),
(15, 'Acomodo de Motor'),
(13, 'Cambio aceite2'),
(1, 'Cambio de Aceite'),
(8, 'Cambio de Bujias'),
(10, 'Cambio de Fusiles'),
(18, 'LUces Nuevas'),
(22, 'Nuevas Luces');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `vehiculo`
--

CREATE TABLE `vehiculo` (
  `id_vehiculo` int NOT NULL,
  `id_cliente` int NOT NULL,
  `marca` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `modelo` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `año` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `placas` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `numero_serie` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `estado` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Disponible'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `vehiculo`
--

INSERT INTO `vehiculo` (`id_vehiculo`, `id_cliente`, `marca`, `modelo`, `año`, `placas`, `numero_serie`, `estado`) VALUES
(1, 1, 'chida', 'Nissan', '2003', '462ghsdsdd', '123456789a', 'En reparación'),
(3, 14, 'Nike1', 'NK500', '2003', 'sddj27b3ds', '0987654321', 'Disponible'),
(4, 15, 'Chida', 'Lambo', '2017', '123456773w', '65381hdak2', 'Disponible'),
(5, 23, 'chevi', 'chevi', '2000', '23fghggjh7', '1234567897', 'Disponible'),
(6, 1, 'Toyota', 'Corolla', '2020', 'ABC123CD', 'JTDBR32E202012345', 'Disponible'),
(7, 14, 'levono', 'legion', '2024', 'aufhbai121', '1234512423', ''),
(8, 24, 'chida', 'NK500', '2003', '2894748944', '8849jd928d', 'Disponible'),
(9, 25, 'chevi', 'Nissan', '2003', '2565768786', '557g6y8tut', 'Disponible');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `administrador`
--
ALTER TABLE `administrador`
  ADD PRIMARY KEY (`id_admin`),
  ADD UNIQUE KEY `uq_admin_usuario` (`nombre_usuario`),
  ADD UNIQUE KEY `uq_admin_email` (`email`);

--
-- Indices de la tabla `cliente`
--
ALTER TABLE `cliente`
  ADD PRIMARY KEY (`id_cliente`);

--
-- Indices de la tabla `fotografia`
--
ALTER TABLE `fotografia`
  ADD PRIMARY KEY (`id_foto`),
  ADD KEY `idx_foto_servicio` (`id_servicio`);

--
-- Indices de la tabla `pago`
--
ALTER TABLE `pago`
  ADD PRIMARY KEY (`id_pago`),
  ADD KEY `idx_pago_servicio` (`id_servicio`),
  ADD KEY `idx_pago_fecha` (`fecha_pago`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id_producto`);

--
-- Indices de la tabla `recordatorio`
--
ALTER TABLE `recordatorio`
  ADD PRIMARY KEY (`id_recordatorio`),
  ADD KEY `idx_recordatorio_servicio` (`id_servicio`),
  ADD KEY `idx_recordatorio_fecha` (`fecha_recordatorio`);

--
-- Indices de la tabla `servicio`
--
ALTER TABLE `servicio`
  ADD PRIMARY KEY (`id_servicio`),
  ADD KEY `idx_servicio_vehiculo` (`id_vehiculo`),
  ADD KEY `idx_servicio_tipo` (`id_tipo_servicio`),
  ADD KEY `idx_servicio_fecha` (`fecha_servicio`);

--
-- Indices de la tabla `tipo_servicio`
--
ALTER TABLE `tipo_servicio`
  ADD PRIMARY KEY (`id_tipo_servicio`),
  ADD UNIQUE KEY `uq_tipo_servicio_descripcion` (`descripcion`);

--
-- Indices de la tabla `vehiculo`
--
ALTER TABLE `vehiculo`
  ADD PRIMARY KEY (`id_vehiculo`),
  ADD UNIQUE KEY `uq_vehiculo_placas` (`placas`),
  ADD UNIQUE KEY `uq_vehiculo_numero_serie` (`numero_serie`),
  ADD KEY `idx_vehiculo_cliente` (`id_cliente`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `administrador`
--
ALTER TABLE `administrador`
  MODIFY `id_admin` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `cliente`
--
ALTER TABLE `cliente`
  MODIFY `id_cliente` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT de la tabla `fotografia`
--
ALTER TABLE `fotografia`
  MODIFY `id_foto` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `pago`
--
ALTER TABLE `pago`
  MODIFY `id_pago` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id_producto` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `recordatorio`
--
ALTER TABLE `recordatorio`
  MODIFY `id_recordatorio` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `servicio`
--
ALTER TABLE `servicio`
  MODIFY `id_servicio` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `tipo_servicio`
--
ALTER TABLE `tipo_servicio`
  MODIFY `id_tipo_servicio` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT de la tabla `vehiculo`
--
ALTER TABLE `vehiculo`
  MODIFY `id_vehiculo` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
