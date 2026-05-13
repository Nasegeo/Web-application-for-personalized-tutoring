-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 05-08-2025 a las 22:27:46
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- Base de datos: `tutorias`

-- --------------------------------------------------------

--
-- Tabla `actividades`
--

CREATE TABLE `actividades` (
  `id` int(11) NOT NULL,
  `idcurso` int(11) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `descripcion` text NOT NULL,
  `fecha_limite` date NOT NULL,
  `archivo` varchar(255) NOT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Datos para la tabla `actividades`
--

INSERT INTO `actividades` (`id`, `idcurso`, `titulo`, `descripcion`, `fecha_limite`, `archivo`, `fecha_creacion`) VALUES
(1, 4, 'Actividad de inducción', 'qweqw', '2025-07-31', '', '2025-07-31 04:00:20'),
(2, 3, 'Actividad de inducción', 'Induccion', '2025-07-31', 'actividades/688b8bb4edf72_Carta no plagio.docx', '2025-07-31 15:28:52'),
(3, 3, 'Carta no plagio', 'Subir la carta No plagio, firmada.', '2025-08-02', 'PK\\0\\0\\0\\0\\0!\\0GO?x\\0\\0\\0\\0\\0[Content_Types].xml ?(?\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0\\0', '2025-07-31 17:13:19'),
(4, 3, 'Practica 1', 'Sube el reporte de la practica.', '2025-08-13', 'files/688edd2e1edd0_MSXXI_232011019.pdf', '2025-08-03 03:53:18');

-- --------------------------------------------------------

--
-- Tabla `alumno`
--

CREATE TABLE `alumno` (
  `id` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `apellidos` varchar(255) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `contrasena` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Datos para la tabla `alumno`
--

INSERT INTO `alumno` (`id`, `nombre`, `apellidos`, `correo`, `contrasena`) VALUES
(1, 'Juan', 'Pérez', 'juan@gmail.com', '123'),
(2, 'Fabian', '', 'fabian@gmail.com', '$2y$10$NzB8sr142qO6M.gAKzYNZ..PA4cBeUmxBY.omz2OlksfRVtsCrHpm'),
(3, 'Alexis', '', 'alexis@gmail.com', '$2y$10$9pcx5ygi0DRpgB2lOV9FhuLGT7fGekbO16FzfhDU.J8IYHiKjE4Fe');

-- --------------------------------------------------------

--
-- Tabla `alumnos_curso`
--

CREATE TABLE `alumnos_curso` (
  `id` int(11) NOT NULL,
  `idalumno` int(255) NOT NULL,
  `idcurso` int(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Datos para la tabla `alumnos_curso`
--

INSERT INTO `alumnos_curso` (`id`, `idalumno`, `idcurso`) VALUES
(1, 1, 1),
(2, 2, 1),
(3, 2, 3),
(4, 3, 5);

-- --------------------------------------------------------

--
-- Tabla `curso`
--

CREATE TABLE `curso` (
  `id` int(11) NOT NULL,
  `nombre_curso` varchar(255) NOT NULL,
  `idtutor` int(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Datos para la tabla `curso`
--

INSERT INTO `curso` (`id`, `nombre_curso`, `idtutor`) VALUES
(1, 'Curso de Programación', 1),
(3, 'Curso de ajedrez', 4),
(4, 'Curso de ingles', 4),
(5, 'Curso de python', 5);

-- --------------------------------------------------------

--
-- Tabla `entregas`
--

CREATE TABLE `entregas` (
  `id` int(11) NOT NULL,
  `idactividad` int(11) NOT NULL,
  `idalumno` int(255) NOT NULL,
  `archivo` varchar(255) NOT NULL,
  `fecha_entrega` timestamp NOT NULL DEFAULT current_timestamp(),
  `calificacion` decimal(5,2) NOT NULL,
  `observaciones` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Datos para la tabla `entregas`
--

INSERT INTO `entregas` (`id`, `idactividad`, `idalumno`, `archivo`, `fecha_entrega`, `calificacion`, `observaciones`) VALUES
(9, 4, 2, 'files/6890dd6ea1c42_Practica2_Memoria_4x2.docx', '2025-08-04 16:18:54', 0.00, '');

-- --------------------------------------------------------

--
-- Tabla `mensajes`
--

CREATE TABLE `mensajes` (
  `id` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `nombre_usuario` varchar(100) NOT NULL,
  `mensaje` text NOT NULL,
  `fecha` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Datos para la tabla `mensajes`
--

INSERT INTO `mensajes` (`id`, `id_usuario`, `nombre_usuario`, `mensaje`, `fecha`) VALUES
(1, 0, 'fabian@gmail.com', 'hola', '2025-07-28 11:22:53'),
(2, 0, 'fabian@gmail.com', 'Buenas tardes', '2025-07-28 11:24:00'),
(3, 0, '<br />\r\n<b>Warning</b>:  Undefined array key ', 'hola \r\n', '2025-07-28 11:24:35'),
(4, 0, 'demian@gmail.com', 'hola', '2025-07-28 11:27:15'),
(5, 0, 'demian@gmail.com', 'Hola a todos', '2025-07-29 09:44:26'),
(6, 0, 'cesar@gmail.com', 'Hola a todos', '2025-07-29 11:16:44'),
(7, 0, 'demian@gmail.com', 'Hola', '2025-07-30 21:12:08'),
(8, 0, 'fabian@gmail.com', 'hola a todos', '2025-07-30 21:22:40');

-- --------------------------------------------------------

--
-- Tabla `mensajes_grupo`
--

CREATE TABLE `mensajes_grupo` (
  `id` int(11) NOT NULL,
  `idusuario` int(11) NOT NULL,
  `nombre_usuario` varchar(255) NOT NULL,
  `apellidos` varchar(255) NOT NULL,
  `idcurso` int(11) NOT NULL,
  `mensaje` text NOT NULL,
  `fecha` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Datos para la tabla `mensajes_grupo`
--

INSERT INTO `mensajes_grupo` (`id`, `idusuario`, `nombre_usuario`, `apellidos`, `idcurso`, `mensaje`, `fecha`) VALUES
(1, 4, 'demian', '', 3, 'Sea bienvenidos al curso de ajedrez!', '2025-07-29 10:56:12'),
(2, 2, 'Fabian', '', 3, 'Hola a todos\r\n', '2025-07-29 11:14:00'),
(3, 5, 'Cesar', '', 5, 'Les doy una bienvenida a mi curso!', '2025-07-29 11:17:34'),
(4, 4, 'demian', '', 4, 'Hola a todos', '2025-07-30 21:15:06'),
(5, 4, 'demian', '', 3, 'hola\r\n', '2025-07-30 21:23:13'),
(6, 2, 'Fabian', '', 3, 'hola', '2025-07-30 21:23:39');

-- --------------------------------------------------------

--
-- Tabla `tutor`
--

CREATE TABLE `tutor` (
  `id` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `apellidos` varchar(255) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `contrasena` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Datos para la tabla `tutor`
--

INSERT INTO `tutor` (`id`, `nombre`, `apellidos`, `correo`, `contrasena`) VALUES
(1, 'Juanito', 'Cortez', 'juanito@gmail.com', '123'),
(4, 'demian', '', 'demian@gmail.com', '$2y$10$zfvqbSDu.5AHFOetHvqeY.AyRk0rsMkDsHySlJeTjVvtccSFdnCqe'),
(5, 'Cesar', '', 'cesar@gmail.com', '$2y$10$ODlPoUiJ4pe4lR/Vv5Vy0.eWtx9mRUOGhSrTwkEFqUKugJO4bOYNm');

--
-- Índices para tablas :
--

--
-- Indices de la tabla `actividades`
--
ALTER TABLE `actividades`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idcurso` (`idcurso`);

--
-- Indices de la tabla `alumno`
--
ALTER TABLE `alumno`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`correo`);

--
-- Indices de la tabla `alumnos_curso`
--
ALTER TABLE `alumnos_curso`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idalumno` (`idalumno`),
  ADD KEY `idcurso` (`idcurso`);

--
-- Indices de la tabla `curso`
--
ALTER TABLE `curso`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idtutor` (`idtutor`);

--
-- Indices de la tabla `entregas`
--
ALTER TABLE `entregas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idactividad` (`idactividad`),
  ADD KEY `idalumno` (`idalumno`);

--
-- Indices de la tabla `mensajes`
--
ALTER TABLE `mensajes`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `mensajes_grupo`
--
ALTER TABLE `mensajes_grupo`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `tutor`
--
ALTER TABLE `tutor`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`correo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `actividades`
--
ALTER TABLE `actividades`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `alumno`
--
ALTER TABLE `alumno`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `alumnos_curso`
--
ALTER TABLE `alumnos_curso`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `curso`
--
ALTER TABLE `curso`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `entregas`
--
ALTER TABLE `entregas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `mensajes`
--
ALTER TABLE `mensajes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `mensajes_grupo`
--
ALTER TABLE `mensajes_grupo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `tutor`
--
ALTER TABLE `tutor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Restricciones para tablas :
--

--
-- Filtros para la tabla `actividades`
--
ALTER TABLE `actividades`
  ADD CONSTRAINT `actividades_ibfk_1` FOREIGN KEY (`idcurso`) REFERENCES `curso` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `alumnos_curso`
--
ALTER TABLE `alumnos_curso`
  ADD CONSTRAINT `alumnos_curso_ibfk_1` FOREIGN KEY (`idalumno`) REFERENCES `alumno` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `alumnos_curso_ibfk_2` FOREIGN KEY (`idcurso`) REFERENCES `curso` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `curso`
--
ALTER TABLE `curso`
  ADD CONSTRAINT `curso_ibfk_2` FOREIGN KEY (`idtutor`) REFERENCES `tutor` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `entregas`
--
ALTER TABLE `entregas`
  ADD CONSTRAINT `entregas_ibfk_1` FOREIGN KEY (`idalumno`) REFERENCES `alumno` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `entregas_ibfk_2` FOREIGN KEY (`idactividad`) REFERENCES `actividades` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
