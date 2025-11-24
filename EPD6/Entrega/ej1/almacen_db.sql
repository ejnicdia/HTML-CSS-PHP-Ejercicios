-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 24-11-2025 a las 12:03:11
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `almacen_db`
--
CREATE DATABASE IF NOT EXISTS `almacen_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `almacen_db`;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `logs`
--

CREATE TABLE `logs` (
  `id` int(11) NOT NULL,
  `descripcion` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `logs`
--

INSERT INTO `logs` (`id`, `descripcion`) VALUES
(1, 'Usuario con ID:2 ha creado un operario con email:manolitoPerez@almacen.com en fecha:2025-11-23 10:19:27'),
(2, 'El usuario con id:2ha realizado una lectura de la lista de productos en fecha:2025-11-23 18:29:25'),
(3, 'El usuario con id:2ha realizado una lectura de la lista de productos en fecha:2025-11-23 18:29:47'),
(4, 'El usuario con id:2ha realizado una lectura de la lista de productos en fecha:2025-11-23 18:29:52'),
(5, 'El usuario con id:2ha realizado una lectura de la lista de productos en fecha:2025-11-23 18:30:00'),
(6, 'El usuario con id:2ha realizado una lectura de la lista de productos en fecha:2025-11-23 18:30:08'),
(7, 'El usuario con id:2ha realizado una lectura de la lista de productos en fecha:2025-11-23 21:44:35'),
(8, 'Se ha regsitrado un usuario con email:emi@almacen.com en fecha:2025-11-24 08:46:04'),
(9, 'El usuario con id:5ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 08:46:25'),
(10, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 08:47:32'),
(11, 'El usuario con id:2ha realizado una lectura de la lista de productos en fecha:2025-11-24 08:48:51'),
(12, 'El usuario con id:2ha realizado una lectura de la lista de productos en fecha:2025-11-24 08:49:04'),
(13, 'El usuario con id:2ha realizado una lectura de la lista de productos en fecha:2025-11-24 08:49:06'),
(14, 'El usuario con id:2ha realizado una lectura de la lista de productos en fecha:2025-11-24 09:09:02'),
(15, 'El usuario con id:2ha realizado una lectura de la lista de productos en fecha:2025-11-24 09:09:44'),
(16, 'El usuario con id:2ha realizado una lectura de la lista de productos en fecha:2025-11-24 09:12:43'),
(17, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 09:45:16'),
(18, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:10:58'),
(19, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:11:02'),
(20, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 10:11:02'),
(21, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:13:24'),
(22, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 10:13:25'),
(23, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:13:48'),
(24, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 10:13:48'),
(25, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:15:10'),
(26, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:15:14'),
(27, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:16:44'),
(28, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:18:14'),
(29, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:18:46'),
(30, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:19:20'),
(31, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:35:09'),
(32, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 10:35:09'),
(33, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:35:17'),
(34, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 10:35:17'),
(35, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:40:15'),
(36, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 10:40:15'),
(37, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:40:19'),
(38, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 10:40:19'),
(39, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:40:24'),
(40, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 10:40:24'),
(41, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:40:29'),
(42, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:40:32'),
(43, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 10:40:32'),
(44, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:40:38'),
(45, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 10:40:38'),
(46, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:40:49'),
(47, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 10:40:49'),
(48, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:44:51'),
(49, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 10:44:51'),
(50, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:44:53'),
(51, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 10:44:53'),
(52, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:44:57'),
(53, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 10:44:57'),
(54, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:46:29'),
(55, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 10:46:29'),
(56, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:46:35'),
(57, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 10:46:35'),
(58, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:46:38'),
(59, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 10:46:38'),
(60, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:46:43'),
(61, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 10:46:43'),
(62, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:46:58'),
(63, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:47:02'),
(64, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 10:47:02'),
(65, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:47:04'),
(66, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 10:47:04'),
(67, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:50:49'),
(68, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 10:50:49'),
(69, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:53:50'),
(70, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 10:53:50'),
(71, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:53:57'),
(72, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 10:53:57'),
(73, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:55:50'),
(74, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 10:55:50'),
(75, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:55:54'),
(76, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 10:55:54'),
(77, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:56:00'),
(78, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 10:56:00'),
(79, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:56:25'),
(80, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 10:56:25'),
(81, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:56:29'),
(82, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 10:56:29'),
(83, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:56:33'),
(84, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:56:54'),
(85, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 10:56:54'),
(86, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:57:13'),
(87, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 10:57:13'),
(88, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:57:23'),
(89, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 10:57:23'),
(90, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:57:25'),
(91, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 10:57:25'),
(92, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:57:29'),
(93, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 10:57:29'),
(94, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:57:33'),
(95, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 10:57:33'),
(96, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:57:37'),
(97, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 10:57:37'),
(98, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:57:37'),
(99, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 10:57:37'),
(100, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:57:38'),
(101, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 10:57:38'),
(102, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:57:39'),
(103, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 10:57:39'),
(104, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:57:39'),
(105, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 10:57:39'),
(106, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:57:41'),
(107, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 10:57:41'),
(108, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:57:41'),
(109, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 10:57:41'),
(110, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:57:42'),
(111, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 10:57:42'),
(112, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:57:43'),
(113, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 10:57:43'),
(114, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:57:47'),
(115, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 10:57:47'),
(116, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:57:50'),
(117, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 10:57:50'),
(118, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:59:46'),
(119, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 10:59:46'),
(120, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 10:59:55'),
(121, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 11:00:19'),
(122, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 11:01:12'),
(123, 'Usuario con ID:2 ha creado un operario con email:irene@almacen.com en fecha:2025-11-24 11:01:12'),
(124, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 11:01:15'),
(125, 'Usuario con ID:2 ha creado un operario con email:irene@almacen.com en fecha:2025-11-24 11:01:15'),
(126, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 11:02:06'),
(127, 'Usuario con ID:2 ha creado un usuario con email:paltru@almacen.com en fecha:2025-11-24 11:02:06'),
(128, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 11:03:04'),
(129, 'Usuario con ID:2 ha creado un usuario con email:paltru@almacen.com en fecha:2025-11-24 11:03:05'),
(130, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 11:03:08'),
(131, 'Usuario con ID:2 ha creado un usuario con email:paltru@almacen.com en fecha:2025-11-24 11:03:08'),
(132, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 11:03:10'),
(133, 'Usuario con ID:2 ha creado un usuario con email:paltru@almacen.com en fecha:2025-11-24 11:03:10'),
(134, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 11:05:57'),
(135, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 11:06:02'),
(136, 'El usuario con id:2ha realizado una lectura de la lista de productos en fecha:2025-11-24 11:06:33'),
(137, 'El usuario con id:2ha realizado una lectura de la lista de productos en fecha:2025-11-24 11:06:35'),
(138, 'El usuario con id:2ha realizado una lectura de la lista de productos en fecha:2025-11-24 11:06:40'),
(139, 'El usuario con id:2ha realizado una lectura de la lista de productos en fecha:2025-11-24 11:06:57'),
(140, 'El usuario con id:2ha realizado una lectura de la lista de productos en fecha:2025-11-24 11:07:18'),
(141, 'El usuario con id:2ha realizado una lectura de la lista de productos en fecha:2025-11-24 11:08:43'),
(142, 'El usuario con id:2ha realizado una lectura de la lista de productos en fecha:2025-11-24 11:09:11'),
(143, 'El usuario con id:2ha realizado una lectura de la lista de productos en fecha:2025-11-24 11:09:37'),
(144, 'El usuario con id:2ha realizado una lectura de la lista de productos en fecha:2025-11-24 11:09:38'),
(145, 'Usuario con ID:2 ha realizado una operacion de modificacion a un producto de descripcion:Patatas en fecha:2025-11-24 11:10:06'),
(146, 'Usuario con ID:2 ha realizado una operacion de modificacion a un producto de descripcion:Hola en fecha:2025-11-24 11:10:06'),
(147, 'Usuario con ID:2 ha realizado una operacion de modificacion a un producto de descripcion:Agua en fecha:2025-11-24 11:10:06'),
(148, 'Usuario con ID:2 ha realizado una operacion de modificacion a un producto de descripcion:Ordenador Portatil en fecha:2025-11-24 11:10:06'),
(149, 'Usuario con ID:2 ha realizado una operacion de modificacion a un producto de descripcion:Tablet Samsung en fecha:2025-11-24 11:10:06'),
(150, 'Usuario con ID:2 ha realizado una operacion de modificacion a un producto de descripcion:Pack de tenedores en fecha:2025-11-24 11:10:06'),
(151, 'El usuario con id:2ha realizado una lectura de la lista de productos en fecha:2025-11-24 11:10:11'),
(152, 'El usuario con id:2ha realizado una lectura de la lista de productos en fecha:2025-11-24 11:11:00'),
(153, 'Usuario con ID:2 ha realizado una operacion de modificacion a un producto de descripcion:Calabacin fresco en fecha:2025-11-24 11:11:29'),
(154, 'Usuario con ID:2 ha realizado una operacion de modificacion a un producto de descripcion:Bolsa 3kg Patatas en fecha:2025-11-24 11:11:29'),
(155, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 11:11:31'),
(156, 'El usuario con id:2ha realizado una lectura de la lista de productos en fecha:2025-11-24 11:11:35'),
(157, 'El usuario con id:2ha realizado una lectura de la lista de productos en fecha:2025-11-24 11:11:37'),
(158, 'Usuario con ID:2 ha realizado una operacion de alta a un producto de descripcion:Camara web en fecha:2025-11-24 11:13:35'),
(159, 'Usuario con ID:2 ha realizado una operacion de alta a un producto de descripcion:Chaqueton Pluma en fecha:2025-11-24 11:13:35'),
(160, 'Usuario con ID:2 ha realizado una operacion de alta a un producto de descripcion:Chaqueta vaquera en fecha:2025-11-24 11:13:35'),
(161, 'Usuario con ID:2 ha realizado una operacion de alta a un producto de descripcion:Botines Nike en fecha:2025-11-24 11:13:35'),
(162, 'El usuario con id:2ha realizado una lectura de la lista de productos en fecha:2025-11-24 11:13:39'),
(163, 'El usuario con id:2ha realizado una lectura de la lista de productos en fecha:2025-11-24 11:13:41'),
(164, 'Usuario con ID:2 ha realizado una operacion de alta a un producto de descripcion:Teclado Inalambrico en fecha:2025-11-24 11:14:14'),
(165, 'El usuario con id:2ha realizado una lectura de la lista de productos en fecha:2025-11-24 11:14:18'),
(166, 'El usuario con id:2ha realizado una lectura de la lista de productos en fecha:2025-11-24 11:14:19'),
(167, 'El usuario con id:2ha realizado una lectura de la lista de productos en fecha:2025-11-24 11:14:23'),
(168, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 11:21:23'),
(169, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 11:21:35'),
(170, 'Usuario con ID:2 ha eliminado un usuario con email:paltru@almacen.com en fecha:2025-11-24 11:21:35'),
(171, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 11:21:40'),
(172, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 11:21:56'),
(173, 'Usuario con ID:2 ha creado un usuario con email:paltru@almacen.com en fecha:2025-11-24 11:21:57'),
(174, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 11:22:40'),
(175, 'Usuario con ID:2 ha creado un usuario con email:fedelop@almacen.com en fecha:2025-11-24 11:22:41'),
(176, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 11:22:47'),
(177, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 11:22:57'),
(178, 'Usuario con ID:2 ha eliminado un usuario con email:irene@almacen.com en fecha:2025-11-24 11:22:57'),
(179, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 11:23:13'),
(180, 'Usuario con ID:2 ha creado un operario con email:irene@almacen.com en fecha:2025-11-24 11:23:13'),
(181, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 11:23:17'),
(182, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 11:23:25'),
(183, 'Usuario con ID:2 ha eliminado un usuario con email:irene@almacen.com en fecha:2025-11-24 11:23:25'),
(184, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 11:24:05'),
(185, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 11:24:46'),
(186, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 11:24:46'),
(187, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 11:24:46'),
(188, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 11:57:24'),
(189, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 11:57:27'),
(190, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 11:57:34'),
(191, 'Usuario con ID:2 ha actualizado su usuario en fecha:2025-11-24 11:57:34'),
(192, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 11:57:34'),
(193, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 11:58:50'),
(194, 'Usuario con ID:2 ha creado un operario con email:juan@almacen.com en fecha:2025-11-24 11:58:50'),
(195, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 11:58:50'),
(196, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 11:58:52'),
(197, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 11:59:39'),
(198, 'Usuario con ID:2 ha creado un usuario con email:emilio@almacen.com en fecha:2025-11-24 11:59:39'),
(199, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 11:59:39'),
(200, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 12:00:29'),
(201, 'Usuario con ID:2 ha actualizado un operario con email:manuel@almacen.com en fecha:2025-11-24 12:00:29'),
(202, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 12:00:29'),
(203, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 12:01:19'),
(204, 'Usuario con ID:2 ha creado un usuario con email:ignacio@almacen.com en fecha:2025-11-24 12:01:20'),
(205, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 12:01:20'),
(206, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 12:02:28'),
(207, 'Usuario con ID:2 ha creado un usuario con email:marisabel@almacen.com en fecha:2025-11-24 12:02:28'),
(208, 'El usuario con id:2ha realizado una lectura de la lista de usuarios al meterse en su perfil en fecha:2025-11-24 12:02:28'),
(209, 'El usuario con id:2ha realizado una lectura de la lista de productos en fecha:2025-11-24 12:02:47');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `producto`
--

CREATE TABLE `producto` (
  `sku` int(11) NOT NULL,
  `descripcion` varchar(255) NOT NULL,
  `num_pasillo` int(11) NOT NULL,
  `num_estanteria` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `producto`
--

INSERT INTO `producto` (`sku`, `descripcion`, `num_pasillo`, `num_estanteria`, `cantidad`) VALUES
(1, 'Bolsa 3kg Patatas', 34, 11, 30),
(4, 'Agua', 34, 12, 10),
(5, 'Ordenador Portatil', 12, 45, 10),
(6, 'Calabacin fresco', 34, 12, 18),
(7, 'Tablet Samsung', 9, 7, 20),
(9, 'Pack de tenedores', 10, 7, 34),
(10, 'Camara web', 16, 19, 16),
(11, 'Chaqueton Pluma', 9, 3, 12),
(12, 'Chaqueta vaquera', 6, 45, 10),
(13, 'Botines Nike', 7, 34, 23),
(14, 'Teclado Inalambrico', 34, 23, 24);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rol`
--

CREATE TABLE `rol` (
  `id_rol` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `id_usuario` int(11) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `apellidos` varchar(255) NOT NULL,
  `id_rol` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`id_usuario`, `email`, `password`, `nombre`, `apellidos`, `id_rol`) VALUES
(1, 'manuel@almacen.com', '$2y$10$TaWkj5oZtbreEO0YBJHll.hbmGFLQ0MHulSCMeWSBtWxRUu9RrLFS', 'Manuel', 'Castor', 2),
(2, 'admin@almacen.com', '$2y$10$sOAmfYPQEUfgctJsOlz4f.DA/b6EJv9rR1m.uR4DahoxqGLDaAF.K', 'admin', 'admin', 3),
(3, 'administrativo@almacen.com', '$2y$10$xYeITzuhuO6uKUQA8E/aMe9wnKAy9VU8HR8Uw4ji/VS9SP1LNU6oq', 'Armando', 'Buya', 1),
(4, 'manolitoPerez@almacen.com', '$2y$10$reFahPihygp0Ofnlnv1/R.Fpsb/3VKgSw4y4ohvs.gptjWUP2nnQG', 'Manolito', 'Perez', 2),
(6, 'irene@almacen.com', '$2y$10$TDPNsi0lDOr3Z.u1utw6XOYH/.MahKaKz1vgxzHehUIu3mxVDWUcC', 'Irene', 'Ruiz', 2),
(12, 'paltru@almacen.com', '$2y$10$JcsgkB0wpoMFJQqt9Ry3hecZ6r9lxgz9y2NjKQtVozlVPkU4cu.AS', 'Paloma', 'Trueba', 1),
(13, 'fedelop@almacen.com', '$2y$10$Dyha5tT9/PTm1J3XiaAEX.CN7OQ0lqRyIRF91KtWAljR4auP7D.PK', 'Federico', 'Lopez', 1),
(15, 'juan@almacen.com', '$2y$10$b81w29ye2gfjkXk6VflkWecvWu5AViCbd954SOcnh8/01ruVxgbhq', 'Juan', 'Diaz', 2),
(16, 'emilio@almacen.com', '$2y$10$ew.xl6jhU4ljUJGFJjHxJefPuvjs4auz6DaPLxSmFJ1GUp.RJbvMi', 'Emilio Jose', 'Nicasio Diaz', 1),
(17, 'ignacio@almacen.com', '$2y$10$sGIxyPvfrlGXy4E.iXBUDukpGixt/208lBI.BCn3oCyUFoYv3fXZS', 'Ignacio', 'Garcia', 1),
(18, 'marisabel@almacen.com', '$2y$10$H8wHbXAzkD2Id2jhBl2VMO8pxv0SOAwsqd8t6pKjmFscQ9..vLk9i', 'Maria Isabel', 'Fernandez', 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `logs`
--
ALTER TABLE `logs`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `producto`
--
ALTER TABLE `producto`
  ADD PRIMARY KEY (`sku`);

--
-- Indices de la tabla `rol`
--
ALTER TABLE `rol`
  ADD PRIMARY KEY (`id_rol`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id_usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `logs`
--
ALTER TABLE `logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=210;

--
-- AUTO_INCREMENT de la tabla `producto`
--
ALTER TABLE `producto`
  MODIFY `sku` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `rol`
--
ALTER TABLE `rol`
  MODIFY `id_rol` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
