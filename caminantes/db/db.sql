CREATE DATABASE explora_caminantes;
USE explora_caminates;

--
-- Base de datos: `explora_caminantes`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `places`
--

CREATE TABLE places (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    description VARCHAR(100) NOT NULL,
    location VARCHAR(100) NOT NULL,
    category VARCHAR(20),
    image_url VARCHAR(255),
    dificult INT
);