-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 20-11-2025 a las 00:30:58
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
-- Base de datos: `sistema_gestion`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id` int(11) UNSIGNED NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `ruc` varchar(20) DEFAULT NULL,
  `direccion` text DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `estado` enum('Activo','Inactivo') DEFAULT 'Activo',
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id`, `nombre`, `ruc`, `direccion`, `telefono`, `email`, `estado`, `fecha_creacion`) VALUES
(1, 'anibal cardenas', '71423765', 'calle 108', '956328668', 'anibalc216@gmail.com', 'Activo', '2025-11-11 07:17:59');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `notas_salida`
--

CREATE TABLE `notas_salida` (
  `id` int(11) UNSIGNED NOT NULL,
  `numero_orden` varchar(20) NOT NULL,
  `cliente_id` int(11) UNSIGNED NOT NULL,
  `user_id` int(11) UNSIGNED DEFAULT NULL,
  `fecha_emision` timestamp NOT NULL DEFAULT current_timestamp(),
  `subtotal` decimal(10,2) NOT NULL,
  `igv` decimal(10,2) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `estado` enum('Pendiente','Completada','Cancelada') DEFAULT 'Pendiente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `notas_salida`
--

INSERT INTO `notas_salida` (`id`, `numero_orden`, `cliente_id`, `user_id`, `fecha_emision`, `subtotal`, `igv`, `total`, `estado`) VALUES
(3, 'NS-0000000001', 1, 3, '2025-11-13 04:06:48', 14544.00, 0.00, 14544.00, 'Pendiente'),
(4, 'NS-0000000004', 1, 3, '2025-11-13 04:31:29', 210.00, 0.00, 210.00, 'Pendiente'),
(5, 'NS-0000000005', 1, 3, '2025-11-13 05:04:42', 282.00, 0.00, 282.00, 'Pendiente'),
(6, 'NS-0000000006', 1, 1, '2025-11-18 03:15:24', 618075.00, 0.00, 618075.00, 'Pendiente');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `nota_salida_detalle`
--

CREATE TABLE `nota_salida_detalle` (
  `id` int(11) UNSIGNED NOT NULL,
  `nota_salida_id` int(11) UNSIGNED NOT NULL,
  `producto_id` int(11) UNSIGNED NOT NULL,
  `cajas` int(11) NOT NULL,
  `peso` decimal(10,2) NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL,
  `importe` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `nota_salida_detalle`
--

INSERT INTO `nota_salida_detalle` (`id`, `nota_salida_id`, `producto_id`, `cajas`, `peso`, `precio_unitario`, `importe`) VALUES
(4, 3, 1, 12, 1212.00, 12.00, 14544.00),
(5, 4, 1, 1, 14.00, 15.00, 210.00),
(6, 5, 1, 10, 0.00, 15.00, 150.00),
(7, 5, 2, 10, 12.00, 11.00, 132.00),
(8, 6, 2, 1300, 1205.00, 15.00, 18075.00),
(9, 6, 1, 5000, 0.00, 120.00, 600000.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ordenes_compra`
--

CREATE TABLE `ordenes_compra` (
  `id` int(11) UNSIGNED NOT NULL,
  `numero_orden` varchar(255) NOT NULL,
  `proveedor_id` int(11) UNSIGNED DEFAULT NULL,
  `user_id` int(11) UNSIGNED DEFAULT NULL,
  `fecha_emision` datetime DEFAULT current_timestamp(),
  `fecha_entrega` date DEFAULT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `igv` decimal(10,2) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `estado` enum('Pendiente','Completada','Cancelada','En Proceso') DEFAULT 'Pendiente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ordenes_compra`
--

INSERT INTO `ordenes_compra` (`id`, `numero_orden`, `proveedor_id`, `user_id`, `fecha_emision`, `fecha_entrega`, `subtotal`, `igv`, `total`, `estado`) VALUES
(16, 'OC-0000000016', 1, 3, '2025-11-12 23:16:29', NULL, 1728.00, 0.00, 1728.00, 'Pendiente'),
(17, 'OC-0000000017', 1, 3, '2025-11-12 23:52:19', NULL, 180.00, 0.00, 180.00, 'Pendiente'),
(18, 'OC-0000000018', 1, 1, '2025-11-13 23:07:41', NULL, 340000.00, 0.00, 340000.00, 'Pendiente'),
(19, 'OC-0000000019', 1, 1, '2025-11-13 23:12:50', NULL, 34000.00, 0.00, 34000.00, 'Pendiente');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `orden_detalle`
--

CREATE TABLE `orden_detalle` (
  `id` int(11) UNSIGNED NOT NULL,
  `orden_id` int(11) UNSIGNED DEFAULT NULL,
  `producto_id` int(11) UNSIGNED DEFAULT NULL,
  `cajas` int(11) NOT NULL,
  `peso` decimal(10,2) NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL,
  `importe` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `orden_detalle`
--

INSERT INTO `orden_detalle` (`id`, `orden_id`, `producto_id`, `cajas`, `peso`, `precio_unitario`, `importe`) VALUES
(10, 16, 2, 12, 12.00, 12.00, 1728.00),
(11, 17, 2, 12, 10.00, 15.00, 180.00),
(12, 18, 2, 20000, 34000.00, 10.00, 340000.00),
(13, 19, 2, 200, 3400.00, 10.00, 34000.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(11) UNSIGNED NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `precio_venta` decimal(10,2) DEFAULT NULL,
  `precio_costo` decimal(10,2) DEFAULT NULL,
  `unidad_medida` varchar(10) NOT NULL,
  `codigo_interno` varchar(20) NOT NULL,
  `estado` enum('Activo','Inactivo') DEFAULT 'Activo',
  `stock` int(11) NOT NULL DEFAULT 0,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `imagen` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `nombre`, `precio_venta`, `precio_costo`, `unidad_medida`, `codigo_interno`, `estado`, `stock`, `fecha_creacion`, `imagen`) VALUES
(1, 'Pollo', NULL, NULL, 'Cajas', 'POLL', 'Activo', -4811, '2025-11-11 06:29:36', NULL),
(2, 'Carne de Res', 12.00, 10.00, 'Kg', 'CRES', 'Activo', 19259, '2025-11-12 02:16:54', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proveedores`
--

CREATE TABLE `proveedores` (
  `id` int(11) UNSIGNED NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `ruc` varchar(20) NOT NULL,
  `direccion` text DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `contacto_nombre` varchar(100) DEFAULT NULL,
  `contacto_telefono` varchar(20) DEFAULT NULL,
  `estado` enum('Activo','Inactivo') DEFAULT 'Activo',
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `proveedores`
--

INSERT INTO `proveedores` (`id`, `nombre`, `ruc`, `direccion`, `telefono`, `email`, `contacto_nombre`, `contacto_telefono`, `estado`, `fecha_creacion`) VALUES
(1, 'Halema', '20101465', 'Callao', '956328668', 'halema@halema.com', NULL, NULL, 'Activo', '2025-11-11 06:41:55');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` int(11) UNSIGNED NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Administrador','Usuario') NOT NULL DEFAULT 'Usuario',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `email` varchar(100) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`, `updated_at`, `email`) VALUES
(1, 'admin', '$2y$10$adruR8bDGcHBlltaRJHy.uEgyUDQ4X.Maa.rIf8g1i0BzlkWdUNc2', 'Administrador', '2025-11-11 06:10:24', '2025-11-11 06:30:40', 'admin@frigochin.com'),
(3, 'usuario', '$2y$10$r9RStT0lSqaOsZNOB0flpeg.1WXOl4t.XRo7iOuD6goP4t3KohVI6', '', '2025-11-13 04:06:09', '2025-11-13 04:06:09', 'usuario@frigochin.com');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `notas_salida`
--
ALTER TABLE `notas_salida`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cliente_id` (`cliente_id`),
  ADD KEY `fk_notas_salida_user` (`user_id`);

--
-- Indices de la tabla `nota_salida_detalle`
--
ALTER TABLE `nota_salida_detalle`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nota_salida_id` (`nota_salida_id`),
  ADD KEY `producto_id` (`producto_id`);

--
-- Indices de la tabla `ordenes_compra`
--
ALTER TABLE `ordenes_compra`
  ADD PRIMARY KEY (`id`),
  ADD KEY `proveedor_id` (`proveedor_id`),
  ADD KEY `fk_ordenes_compra_user` (`user_id`);

--
-- Indices de la tabla `orden_detalle`
--
ALTER TABLE `orden_detalle`
  ADD PRIMARY KEY (`id`),
  ADD KEY `orden_id` (`orden_id`),
  ADD KEY `producto_id` (`producto_id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `notas_salida`
--
ALTER TABLE `notas_salida`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `nota_salida_detalle`
--
ALTER TABLE `nota_salida_detalle`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `ordenes_compra`
--
ALTER TABLE `ordenes_compra`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT de la tabla `orden_detalle`
--
ALTER TABLE `orden_detalle`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `notas_salida`
--
ALTER TABLE `notas_salida`
  ADD CONSTRAINT `fk_notas_salida_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `notas_salida_ibfk_1` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`);

--
-- Filtros para la tabla `nota_salida_detalle`
--
ALTER TABLE `nota_salida_detalle`
  ADD CONSTRAINT `nota_salida_detalle_ibfk_1` FOREIGN KEY (`nota_salida_id`) REFERENCES `notas_salida` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `nota_salida_detalle_ibfk_2` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`);

--
-- Filtros para la tabla `ordenes_compra`
--
ALTER TABLE `ordenes_compra`
  ADD CONSTRAINT `fk_ordenes_compra_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `ordenes_compra_ibfk_1` FOREIGN KEY (`proveedor_id`) REFERENCES `proveedores` (`id`);

--
-- Filtros para la tabla `orden_detalle`
--
ALTER TABLE `orden_detalle`
  ADD CONSTRAINT `orden_detalle_ibfk_1` FOREIGN KEY (`orden_id`) REFERENCES `ordenes_compra` (`id`),
  ADD CONSTRAINT `orden_detalle_ibfk_2` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
