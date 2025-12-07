-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 07-12-2025 a las 01:20:26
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
-- Base de datos: `backend2test`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `contactos`
--

CREATE TABLE `contactos` (
  `id` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `correo` varchar(150) NOT NULL,
  `asunto` varchar(150) NOT NULL,
  `mensaje` text NOT NULL,
  `tipo_consulta` enum('General','Soporte','Ventas','Otro') NOT NULL DEFAULT 'General',
  `leido` tinyint(1) NOT NULL DEFAULT 0,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `contactos`
--

INSERT INTO `contactos` (`id`, `nombre`, `correo`, `asunto`, `mensaje`, `tipo_consulta`, `leido`, `creado_en`) VALUES
(1, 'Andres Avila', 'andres@gmail.com', 'asdasd', 'asd', 'General', 1, '2025-12-05 00:53:48'),
(2, 'tester', 'tester@gmail.com', 'adsasd', 'aaaaaaa', 'General', 1, '2025-12-06 23:32:06'),
(3, 'tester2', 'tester@gmail.com', 'adsasd', 'aaaaaaa', 'General', 0, '2025-12-06 23:32:09'),
(4, 'Andres Avila', 'asas@gmail.com', 'sadsad', 'saqdaq', 'Ventas', 0, '2025-12-06 23:49:43'),
(5, 'alert(\'XSS\')', 'a@gmail.com', 'alert(\'XSS\')', 'alert(\'XSS\')', 'Soporte', 0, '2025-12-06 23:54:32'),
(6, 'xamppler', 'xamppler1@gmail.com', 'xampp ler1', 'alert(\'XSS\')', 'Otro', 1, '2025-12-07 00:11:51');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(10) UNSIGNED NOT NULL,
  `correo` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `correo`, `password`, `creado_en`) VALUES
(1, 'andress@gmail.com', '123123', '2025-12-05 01:34:43'),
(2, 'test@gmail.com', '123456', '2025-12-06 02:32:24'),
(4, 'test2@gmail.com', '$2y$10$z8n4lLT7.4HK3VCD/chQIOYtmEMwCXGkQSFof.7L6MNmzg9OBixUu', '2025-12-06 02:34:32'),
(5, 'asd@gmail.com', '$2y$10$IIONu9KpsVMQGd7uMkMhF.ApnKi2F8IViQIMiig9VijhHLfJJ/vzO', '2025-12-06 23:25:40'),
(6, 'sadsad@gmail.com', '$2y$10$IUJEuhkdnpYaMdfg/kersuqBa.Sq9b.DlsBLBoAHLAfBb4.l0ApqS', '2025-12-07 00:10:40');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `contactos`
--
ALTER TABLE `contactos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `correo` (`correo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `contactos`
--
ALTER TABLE `contactos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
