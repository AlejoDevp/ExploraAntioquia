-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 30-11-2025 a las 02:47:22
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
-- Base de datos: `explora_caminantes`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `places`
--

CREATE TABLE `places` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `description` varchar(100) NOT NULL,
  `information` text NOT NULL,
  `includes` varchar(200) NOT NULL,
  `location` varchar(100) NOT NULL,
  `category` varchar(200) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `dificult` int(11) DEFAULT NULL,
  `price` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `places`
--

INSERT INTO `places` (`id`, `name`, `description`, `information`, `includes`, `location`, `category`, `image_url`, `dificult`, `price`) VALUES
(13, 'Cerro Corcovado', 'Es un lugar de senderismo en los municipios de La Ceja y El Retiro, conocido por sus vistas panorámi', 'La actividad de senderismo hacia la cumbre del cerro Corcovado en La Ceja es un hermoso recorrido por senderos montañosos y de bosque alto andino. En su camino se podrá avistar una gran variedad de flora y fauna y en su cumbre, podremos avistar el majestuoso Valle de San Nicolás lo que antiguamente fue un enorme lago. ', 'Seguro de viaje, Guia, Recordatorio, Snack, Fotografia', 'La Ceja', 'senderismo', 'corcovado.jpg', 4, '65.000'),
(23, 'Cristo Rey', 'Cerro cristo rey ubicado a 20150msnm es una de las maravillas del suroeste	', 'El Cristo Rey de Támesis es una escultura religiosa ubicada en la cima del cerro del mismo nombre, en Antioquia, Colombia, que ofrece vistas panorámicas espectaculares del valle del río Cartama.', 'Seguro de viaje, Guia, Recordatorio, Snack, Fotografia, Transporte', 'Tamesis', 'senderismo, montaña', 'tamesis.jpeg', 4, '160.000'),
(30, 'Paramo de Baldias', 'El páramo más pequeño del mundo es el Páramo de Las Baldías, ubicado en Antioquia, Colombia. Aunque ', ' El Páramo de las Baldías, tiene una extensión de 860 hectáreas y se encuentra ubicado en la zona rural del Área Metropolitana del Valle de Aburrá, específicamente en el corregimiento San Sebastián de Palmitas.', 'Seguro de viaje, Guia, Snack, Fotografia', 'San  Félix - Medellín', 'senderismo', 'Serranía_de_las_Baldías.jpg', 3, '65.000');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `places`
--
ALTER TABLE `places`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `places`
--
ALTER TABLE `places`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
