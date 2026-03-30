-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 20-01-2026 a las 17:29:17
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `libreria_bicentenario`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `autores`
--

CREATE TABLE `autores` (
  `id_autor` int(11) NOT NULL,
  `nombre_autor` varchar(100) NOT NULL,
  `apellido_paterno` varchar(100) NOT NULL,
  `apellido_materno` varchar(100) DEFAULT NULL,
  `celular` varchar(20) DEFAULT NULL,
  `nacionalidad` varchar(100) DEFAULT NULL,
  `direccion` varchar(150) DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `autores`
--

INSERT INTO `autores` (`id_autor`, `nombre_autor`, `apellido_paterno`, `apellido_materno`, `celular`, `nacionalidad`, `direccion`, `fecha_registro`) VALUES
(2, 'PLATON', '---', '', '', 'GRIEGA', '', '2025-10-23 16:59:43'),
(3, 'FRIEDRICH ', 'NIETZSCHE', '', '', 'ALEMANA', '', '2025-10-23 17:01:53'),
(4, 'MARCO', 'AURELIO', '', '', 'ROMANOS', '', '2025-10-23 17:02:19'),
(5, 'Yuval  ', 'Noah', 'Harari', '', '', '', '2026-01-19 13:55:22'),
(6, 'Ernst ', 'H.', 'Gombrich', '', 'Alemania', '', '2026-01-19 13:56:13'),
(7, 'David Graeber  ', 'David Wengrow', '', '75245987', 'ITALIANA', '', '2026-01-19 15:02:47');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categoria`
--

CREATE TABLE `categoria` (
  `id_categoria` int(11) NOT NULL,
  `nombre_categoria` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_croatian_ci;

--
-- Volcado de datos para la tabla `categoria`
--

INSERT INTO `categoria` (`id_categoria`, `nombre_categoria`, `descripcion`) VALUES
(2, 'FILOSOFIA', ''),
(3, 'LITERATURA', ''),
(4, 'HISTORIA', 'Universal');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cliente`
--

CREATE TABLE `cliente` (
  `id_cliente` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `ci` varchar(20) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `direccion` text DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `fecha_registro` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_croatian_ci;

--
-- Volcado de datos para la tabla `cliente`
--

INSERT INTO `cliente` (`id_cliente`, `nombre`, `apellido`, `ci`, `telefono`, `direccion`, `email`, `fecha_registro`) VALUES
(2, 'ROLANDO', 'ARUQUIPA', '9909123', '60533701', '', '', '2025-10-23 13:06:33'),
(3, 'GABRIEL', 'RAMIREZ', '456897', '60533701', '', '', '2025-11-03 22:44:04'),
(4, 'ENYA', 'ALVAREZ', '658966', '76250375', 'ZONA VILLA VICTORIA', '', '2025-11-03 22:47:24');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_venta`
--

CREATE TABLE `detalle_venta` (
  `id_detalle` int(11) NOT NULL,
  `id_venta` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL CHECK (`cantidad` > 0),
  `precio_unitario` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_croatian_ci;

--
-- Volcado de datos para la tabla `detalle_venta`
--

INSERT INTO `detalle_venta` (`id_detalle`, `id_venta`, `id_producto`, `cantidad`, `precio_unitario`, `subtotal`) VALUES
(7, 6, 7, 1, 65.00, 65.00),
(8, 7, 6, 1, 68.00, 68.00),
(9, 8, 6, 3, 68.00, 204.00),
(10, 8, 7, 2, 65.00, 130.00),
(11, 9, 6, 2, 68.00, 136.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `historial_stock`
--

CREATE TABLE `historial_stock` (
  `id_historial` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `stock_anterior` int(11) NOT NULL,
  `stock_nuevo` int(11) NOT NULL,
  `diferencia` int(11) NOT NULL,
  `fecha_movimiento` datetime DEFAULT current_timestamp(),
  `motivo` varchar(255) DEFAULT 'Ajuste manual'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `historial_stock`
--

INSERT INTO `historial_stock` (`id_historial`, `id_producto`, `id_usuario`, `stock_anterior`, `stock_nuevo`, `diferencia`, `fecha_movimiento`, `motivo`) VALUES
(1, 2, 1, 8, 8, 0, '2025-10-08 19:37:49', 'Ingreso de inventario'),
(2, 2, 1, 4, 6, 2, '2025-10-08 19:41:05', 'Ingreso de inventario'),
(3, 3, 1, 39, 39, 0, '2025-10-08 21:41:46', 'Ingreso de inventario'),
(4, 3, 1, 10, 20, 10, '2025-10-08 21:43:32', 'Ingreso de inventario'),
(5, 3, 1, 19, 1, -18, '2025-10-08 22:37:30', 'Ingreso de inventario'),
(6, 3, 1, 1, 21, 20, '2025-10-08 22:38:20', 'Ingreso de inventario'),
(7, 2, 1, 4, 6, 2, '2025-10-09 01:12:55', 'Ingreso de inventario'),
(8, 3, 1, 21, 52, 31, '2025-10-09 08:41:57', 'Ingreso de inventario'),
(9, 2, 1, 6, 16, 10, '2025-10-09 08:43:28', 'Ingreso de inventario'),
(10, 1, 1, 10, 20, 10, '2025-10-09 08:46:28', 'Ingreso de inventario'),
(11, 2, 1, 5, 15, 10, '2025-10-14 11:09:52', 'Ingreso de inventario');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ingreso_inventario`
--

CREATE TABLE `ingreso_inventario` (
  `id_ingreso` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `id_proveedor` int(11) DEFAULT NULL,
  `id_usuario` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL CHECK (`cantidad` > 0),
  `fecha_ingreso` datetime DEFAULT current_timestamp(),
  `costo_total` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_croatian_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `producto`
--

CREATE TABLE `producto` (
  `id_producto` int(11) NOT NULL,
  `codigo_barras` varchar(50) DEFAULT NULL,
  `nombre` varchar(150) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `id_categoria` int(11) DEFAULT NULL,
  `id_autor` int(11) DEFAULT NULL,
  `precio_compra` decimal(10,2) NOT NULL,
  `precio_venta` decimal(10,2) NOT NULL,
  `stock_actual` int(11) DEFAULT 0,
  `stock_minimo` int(11) DEFAULT 5,
  `estado` enum('activo','inactivo') DEFAULT 'activo',
  `fecha_ingreso` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_croatian_ci;

--
-- Volcado de datos para la tabla `producto`
--

INSERT INTO `producto` (`id_producto`, `codigo_barras`, `nombre`, `descripcion`, `id_categoria`, `id_autor`, `precio_compra`, `precio_venta`, `stock_actual`, `stock_minimo`, `estado`, `fecha_ingreso`) VALUES
(5, '123', 'LA REPUBLICA', 'Una obra clásica donde Platón explora la justicia, la política ideal y la naturaleza del conocimiento mediante los diálogos de Sócrates.', 2, 2, 23.00, 42.00, 5, 1, 'activo', '2025-10-23 13:03:34'),
(6, '234', 'MAS ALLA DEL BIEN Y DEL MAL', 'Una crítica profunda a la moral tradicional occidental y una invitación a crear nuevos valores basados en la libertad individual.', 2, 3, 44.00, 68.00, 0, 1, 'activo', '2025-10-23 13:04:40'),
(7, '345', 'MEDITACIONES', 'Reflexiones personales del emperador romano sobre la virtud, el deber y la serenidad, base del pensamiento estoico.', 2, 4, 33.00, 65.00, 7, 1, 'activo', '2025-10-23 13:05:48'),
(8, 'H3', 'Sapiens. De animales a dioses', '', 4, 5, -233.00, -400.00, 15, 2, 'activo', '2026-01-19 10:00:02'),
(9, 'H4', 'Breve historia del mundo', 'En Breve historia del mundo, Ernst H. Gombrich narra con sencillez y cercanía los grandes momentos de la humanidad, invitándonos a descubrir la historia como una aventura viva y apasionante, pensada para mentes curiosas de cualquier edad.', 4, 6, 200.00, 369.00, 8, 2, 'activo', '2026-01-19 10:01:45'),
(10, 'H5', 'El amanecer de todo: Una nueva historia de la humanidad', '', 4, 7, 100.00, 180.00, 8, 0, 'inactivo', '2026-01-19 11:04:19');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proveedor`
--

CREATE TABLE `proveedor` (
  `id_proveedor` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `contacto` varchar(100) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `direccion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_croatian_ci;

--
-- Volcado de datos para la tabla `proveedor`
--

INSERT INTO `proveedor` (`id_proveedor`, `nombre`, `contacto`, `telefono`, `email`, `direccion`) VALUES
(1, 'juan perez', 'celu', '76985423', 'juan@local', 'El Alto');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `contraseña` varchar(255) NOT NULL,
  `rol` enum('administrador','cajero','inventario') NOT NULL,
  `fecha_registro` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_croatian_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`id_usuario`, `nombre`, `apellido`, `email`, `contraseña`, `rol`, `fecha_registro`) VALUES
(1, 'Marcelo', 'Pinedo', 'umsa@gmail.com', '$2y$10$3OJ3FLrLW25kHBFQiTBD1umZuTirZdXdWddy0j1i5XhCB6D8gPs36', 'administrador', '2025-09-29 08:41:18'),
(2, 'juan ', 'perez', 'juan@gmail.com', '$2y$10$6Sw17ZgciwlFWjxeUiWDo.kPGAflGy/aJSko.9bbbKZtT4cGSIK3.', 'administrador', '2026-01-20 12:13:28');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `venta`
--

CREATE TABLE `venta` (
  `id_venta` int(11) NOT NULL,
  `id_cliente` int(11) DEFAULT NULL,
  `id_usuario` int(11) NOT NULL,
  `fecha_venta` datetime DEFAULT current_timestamp(),
  `total_venta` decimal(10,2) NOT NULL,
  `estado` enum('completada','anulada') DEFAULT 'completada'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_croatian_ci;

--
-- Volcado de datos para la tabla `venta`
--

INSERT INTO `venta` (`id_venta`, `id_cliente`, `id_usuario`, `fecha_venta`, `total_venta`, `estado`) VALUES
(1, NULL, 1, '2025-10-01 07:17:37', 6.00, ''),
(2, NULL, 1, '2025-10-08 19:40:33', 18.00, ''),
(3, NULL, 1, '2025-10-08 19:41:41', 3.00, ''),
(4, NULL, 1, '2025-10-08 19:47:46', 12.00, ''),
(5, NULL, 1, '2025-10-08 22:26:16', 15.00, ''),
(6, 2, 1, '2025-10-23 13:07:28', 65.00, ''),
(7, 3, 1, '2025-11-03 22:44:34', 68.00, ''),
(8, 4, 1, '2025-11-03 22:48:24', 334.00, ''),
(9, 4, 1, '2025-11-04 11:55:52', 136.00, '');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `autores`
--
ALTER TABLE `autores`
  ADD PRIMARY KEY (`id_autor`);

--
-- Indices de la tabla `categoria`
--
ALTER TABLE `categoria`
  ADD PRIMARY KEY (`id_categoria`),
  ADD UNIQUE KEY `nombre_categoria` (`nombre_categoria`);

--
-- Indices de la tabla `cliente`
--
ALTER TABLE `cliente`
  ADD PRIMARY KEY (`id_cliente`),
  ADD UNIQUE KEY `ci` (`ci`),
  ADD KEY `idx_cliente_ci` (`ci`);

--
-- Indices de la tabla `detalle_venta`
--
ALTER TABLE `detalle_venta`
  ADD PRIMARY KEY (`id_detalle`),
  ADD KEY `id_venta` (`id_venta`),
  ADD KEY `id_producto` (`id_producto`);

--
-- Indices de la tabla `historial_stock`
--
ALTER TABLE `historial_stock`
  ADD PRIMARY KEY (`id_historial`),
  ADD KEY `id_producto` (`id_producto`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `ingreso_inventario`
--
ALTER TABLE `ingreso_inventario`
  ADD PRIMARY KEY (`id_ingreso`),
  ADD KEY `id_producto` (`id_producto`),
  ADD KEY `id_proveedor` (`id_proveedor`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `producto`
--
ALTER TABLE `producto`
  ADD PRIMARY KEY (`id_producto`),
  ADD UNIQUE KEY `codigo_barras` (`codigo_barras`),
  ADD KEY `id_categoria` (`id_categoria`),
  ADD KEY `idx_producto_nombre` (`nombre`),
  ADD KEY `idx_producto_codigo` (`codigo_barras`),
  ADD KEY `fk_producto_autor` (`id_autor`);

--
-- Indices de la tabla `proveedor`
--
ALTER TABLE `proveedor`
  ADD PRIMARY KEY (`id_proveedor`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indices de la tabla `venta`
--
ALTER TABLE `venta`
  ADD PRIMARY KEY (`id_venta`),
  ADD KEY `id_cliente` (`id_cliente`),
  ADD KEY `id_usuario` (`id_usuario`),
  ADD KEY `idx_venta_fecha` (`fecha_venta`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `autores`
--
ALTER TABLE `autores`
  MODIFY `id_autor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `categoria`
--
ALTER TABLE `categoria`
  MODIFY `id_categoria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `cliente`
--
ALTER TABLE `cliente`
  MODIFY `id_cliente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `detalle_venta`
--
ALTER TABLE `detalle_venta`
  MODIFY `id_detalle` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `historial_stock`
--
ALTER TABLE `historial_stock`
  MODIFY `id_historial` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `ingreso_inventario`
--
ALTER TABLE `ingreso_inventario`
  MODIFY `id_ingreso` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `producto`
--
ALTER TABLE `producto`
  MODIFY `id_producto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `proveedor`
--
ALTER TABLE `proveedor`
  MODIFY `id_proveedor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `venta`
--
ALTER TABLE `venta`
  MODIFY `id_venta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `detalle_venta`
--
ALTER TABLE `detalle_venta`
  ADD CONSTRAINT `detalle_venta_ibfk_1` FOREIGN KEY (`id_venta`) REFERENCES `venta` (`id_venta`) ON DELETE CASCADE,
  ADD CONSTRAINT `detalle_venta_ibfk_2` FOREIGN KEY (`id_producto`) REFERENCES `producto` (`id_producto`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `historial_stock`
--
ALTER TABLE `historial_stock`
  ADD CONSTRAINT `historial_stock_ibfk_2` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`);

--
-- Filtros para la tabla `ingreso_inventario`
--
ALTER TABLE `ingreso_inventario`
  ADD CONSTRAINT `ingreso_inventario_ibfk_1` FOREIGN KEY (`id_producto`) REFERENCES `producto` (`id_producto`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `ingreso_inventario_ibfk_2` FOREIGN KEY (`id_proveedor`) REFERENCES `proveedor` (`id_proveedor`) ON DELETE SET NULL,
  ADD CONSTRAINT `ingreso_inventario_ibfk_3` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`) ON DELETE CASCADE;

--
-- Filtros para la tabla `producto`
--
ALTER TABLE `producto`
  ADD CONSTRAINT `fk_producto_autor` FOREIGN KEY (`id_autor`) REFERENCES `autores` (`id_autor`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `producto_ibfk_1` FOREIGN KEY (`id_categoria`) REFERENCES `categoria` (`id_categoria`) ON DELETE SET NULL;

--
-- Filtros para la tabla `venta`
--
ALTER TABLE `venta`
  ADD CONSTRAINT `venta_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `cliente` (`id_cliente`) ON DELETE SET NULL,
  ADD CONSTRAINT `venta_ibfk_2` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
