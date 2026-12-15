-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 09-12-2026 a las 18:40:39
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
-- Base de datos: `servalia`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alumnos`
--

CREATE TABLE `alumnos` (
  `idAlumno` int(11) NOT NULL,
  `APaterno` varchar(100) NOT NULL,
  `AMaterno` varchar(100) NOT NULL,
  `Nombre` varchar(100) NOT NULL,
  `estatura` float NOT NULL,
  `edad` int(11) NOT NULL,
  `grupo` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `alumnos`
--

INSERT INTO `alumnos` (`idAlumno`, `APaterno`, `AMaterno`, `Nombre`, `estatura`, `edad`, `grupo`) VALUES
(1, 'Diaz', 'Ortega', 'Luis', 185, 15, '5dm'),
(2, 'Mendez', 'Gamboa', 'Sebastian', 167, 16, '5dm'),
(3, 'Diaz', 'Ortega', 'Diego', 185, 16, '5dm'),
(4, 'Mendez', 'Figueroa', 'Santiago', 167, 16, '5dm'),
(5, 'Diaz', 'Ortega', 'Diego', 185, 16, '5dm'),
(6, 'Diaz', 'Ortega', 'Diego', 185, 16, '5dm'),
(7, 'Mendez', 'Figueroa', 'Santiago', 167, 16, '5dm'),
(8, 'Mendez', 'Figueroa', 'diego', 167, 16, '5dm');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `IDCategoria` int(20) NOT NULL,
  `NombreCategoria` varchar(30) NOT NULL,
  `Descripcion` varchar(50) NOT NULL,
  `Etiqueta` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `num_cliente` int(11) NOT NULL,
  `nombres` varchar(100) NOT NULL,
  `apellidos` varchar(100) NOT NULL,
  `telefono` int(11) NOT NULL,
  `correo` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`num_cliente`, `nombres`, `apellidos`, `telefono`, `correo`) VALUES
(1, 'ss', '1', 1, 'ddd@gmail.com');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `empleados`
--

CREATE TABLE `empleados` (
  `Id_empleado` int(11) NOT NULL,
  `apellidos` varchar(100) NOT NULL,
  `nombres` varchar(100) NOT NULL,
  `edad` int(11) NOT NULL,
  `correo` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `empleados`
--

INSERT INTO `empleados` (`Id_empleado`, `apellidos`, `nombres`, `edad`, `correo`) VALUES
(1, '1', 'sss', 1, 'llll@sss.com'),
(6, '1', '1', 1, 'ggg@gmail.com');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `encuentros`
--

CREATE TABLE `encuentros` (
  `ID_Encuentro` int(11) NOT NULL,
  `ID_Transaccion` int(11) NOT NULL,
  `Producto_Recibido` varchar(256) NOT NULL,
  `Producto_Ofrecido` varchar(256) NOT NULL,
  `FechaHora_Encuentro` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `encuentros`
--

INSERT INTO `encuentros` (`ID_Encuentro`, `ID_Transaccion`, `Producto_Recibido`, `Producto_Ofrecido`, `FechaHora_Encuentro`) VALUES
(5, 1, 'Chocolate', 'Banana', '2000-12-12 20:00:00'),
(7, 2, 'Llave Inglesa', 'Gato', '2020-04-25 22:30:00'),
(8, 3, 'Laptop Gamer', 'RAM', '2016-07-15 17:30:00'),
(9, 4, 'Cable Ethernet', 'Cable POWER', '2014-02-09 12:15:00'),
(10, 5, 'Mouse', 'Teclado', '2026-11-10 09:06:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `IDProducto` int(10) NOT NULL,
  `Imagen` varchar(255) NOT NULL,
  `Nombre_Producto` varchar(20) NOT NULL,
  `Precio` int(5) NOT NULL,
  `Stock` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`IDProducto`, `Imagen`, `Nombre_Producto`, `Precio`, `Stock`) VALUES
(3, 'Favicon.ico', 'Sledge Hammer', 1500, 15),
(4, 'Brocoli.png', 'Broncolin', 50, 20),
(21, 'Mouse.png', 'Mouse', 15, 1),
(22, 'Oscar.png', 'Oscar', 69, 0),
(44, 'Tacos al Pastor.png', 'Tacos de Asada', 30, 45),
(46, 'Testing.png', 'Testing', 1515, 1135);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proveedor`
--

CREATE TABLE `proveedor` (
  `num_proveedor` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `direccion` varchar(100) NOT NULL,
  `telefono` int(10) NOT NULL,
  `correo` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `proveedor`
--

INSERT INTO `proveedor` (`num_proveedor`, `nombre`, `direccion`, `telefono`, `correo`) VALUES
(1, '1', '1', 1, 'test@gmail.com'),
(2, '2', '2', 2, 'test2@gmail.com');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `resenas`
--

CREATE TABLE `resenas` (
  `ID_Resena` int(11) NOT NULL,
  `ID_Solicitud` int(11) NOT NULL,
  `ID_Usuario` int(11) NOT NULL,
  `Receptor` varchar(256) NOT NULL,
  `Calificacion` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `resenas`
--

INSERT INTO `resenas` (`ID_Resena`, `ID_Solicitud`, `ID_Usuario`, `Receptor`, `Calificacion`) VALUES
(5, 2, 2, 'Santiago Ramses Hidalgo Araujo', 9),
(6, 1, 1, 'Roberto Gonzales Davila', 8),
(7, 3, 3, 'Martin Isaac Arellano', 7),
(8, 4, 4, 'Victoriano Esparza Ortiz', 6),
(9, 5, 5, 'Oscar He Lin', 10);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `transacciones`
--

CREATE TABLE `transacciones` (
  `ID_Transaccion` int(11) NOT NULL,
  `ID_Solicitud` int(11) NOT NULL,
  `ID_MetodoPago` varchar(256) NOT NULL,
  `MandoTotal` int(11) NOT NULL,
  `Estatus_Transaccion` varchar(256) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `transacciones`
--

INSERT INTO `transacciones` (`ID_Transaccion`, `ID_Solicitud`, `ID_MetodoPago`, `MandoTotal`, `Estatus_Transaccion`) VALUES
(1, 1, 'Tarjeta', 10000, 'Pendiente'),
(3, 2, 'Tarjeta', 200000, 'Pendiente'),
(4, 3, 'Tarjeta', 1000, 'Pagado'),
(5, 4, 'Efectivo', 200, 'Pagado'),
(6, 5, 'Tarjeta', 7777777, 'Pagado');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `ID_Usuario` int(11) NOT NULL,
  `Nombre_Completo` varchar(256) NOT NULL,
  `Correo_Electronico` varchar(256) NOT NULL,
  `Num_Celular` int(10) NOT NULL,
  `Fecha_Nacimiento` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`ID_Usuario`, `Nombre_Completo`, `Correo_Electronico`, `Num_Celular`, `Fecha_Nacimiento`) VALUES
(8, 'Santiago Ramses Hidalgo Araujo', 'santiagoramseshidalgoaraujo@gmail.com', 2147483647, '0000-00-00'),
(9, 'Oscar He Lin', 'he.l.oscar.2024@cetis58.edu.mx', 2147483647, '0000-00-00'),
(10, 'Roberto Gonzales Davila', 'robertogonzalesxd@gmail.com', 2147483647, '2009-07-03'),
(11, 'Martin Isaac Arellano', 'Martineslolazos@gmail.com', 2147483647, '2009-08-25'),
(12, 'Victoriano Esparza Ortiz', 'chikibeibi3000@gmail.com', 2147483647, '2009-04-23');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `alumnos`
--
ALTER TABLE `alumnos`
  ADD PRIMARY KEY (`idAlumno`);

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`IDCategoria`);

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`num_cliente`);

--
-- Indices de la tabla `empleados`
--
ALTER TABLE `empleados`
  ADD PRIMARY KEY (`Id_empleado`);

--
-- Indices de la tabla `encuentros`
--
ALTER TABLE `encuentros`
  ADD PRIMARY KEY (`ID_Encuentro`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`IDProducto`);

--
-- Indices de la tabla `proveedor`
--
ALTER TABLE `proveedor`
  ADD PRIMARY KEY (`num_proveedor`);

--
-- Indices de la tabla `resenas`
--
ALTER TABLE `resenas`
  ADD PRIMARY KEY (`ID_Resena`);

--
-- Indices de la tabla `transacciones`
--
ALTER TABLE `transacciones`
  ADD PRIMARY KEY (`ID_Transaccion`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`ID_Usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `alumnos`
--
ALTER TABLE `alumnos`
  MODIFY `idAlumno` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `IDCategoria` int(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `num_cliente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `empleados`
--
ALTER TABLE `empleados`
  MODIFY `Id_empleado` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `encuentros`
--
ALTER TABLE `encuentros`
  MODIFY `ID_Encuentro` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `IDProducto` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT de la tabla `proveedor`
--
ALTER TABLE `proveedor`
  MODIFY `num_proveedor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `resenas`
--
ALTER TABLE `resenas`
  MODIFY `ID_Resena` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `transacciones`
--
ALTER TABLE `transacciones`
  MODIFY `ID_Transaccion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `ID_Usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;