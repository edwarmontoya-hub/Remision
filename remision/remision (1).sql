-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 20-03-2026 a las 15:48:49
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
-- Base de datos: `remision`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `barrios`
--

CREATE TABLE `barrios` (
  `Codigo` varchar(2) NOT NULL,
  `descripcion` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `eps`
--

CREATE TABLE `eps` (
  `codigo_eps` varchar(6) NOT NULL,
  `nombre_eps` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `Estado` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `remision_pyp`
--

CREATE TABLE `remision_pyp` (
  `Codigo` varchar(2) NOT NULL,
  `descripcion` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `remision_pyp_ingreso`
--

CREATE TABLE `remision_pyp_ingreso` (
  `Codigo` varchar(2) NOT NULL,
  `descripcion` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `remision_secretaria`
--

CREATE TABLE `remision_secretaria` (
  `Codigo` varchar(2) NOT NULL,
  `descripcion` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `remision_secretaria_ingreso`
--

CREATE TABLE `remision_secretaria_ingreso` (
  `Codigo` varchar(2) NOT NULL,
  `descripcion` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tbl_remision`
--

CREATE TABLE `tbl_remision` (
  `Id` int(11) NOT NULL,
  `Tipo_id` varchar(2) NOT NULL,
  `Identificacion` varchar(15) NOT NULL,
  `Fecha_visita` date NOT NULL,
  `Fecha_digitacion` date NOT NULL,
  `Edad` int(3) NOT NULL,
  `Programa` varchar(50) NOT NULL,
  `Institucion_educativa` varchar(50) DEFAULT NULL,
  `Grado` varchar(10) DEFAULT NULL,
  `Regimen` varchar(30) NOT NULL,
  `Aseguradora` varchar(100) NOT NULL,
  `Crecimiento_desarrollo` varchar(100) DEFAULT NULL,
  `Aten_prim_infa` varchar(100) DEFAULT NULL,
  `F_Aten_prim_infa` date NOT NULL,
  `Aten_Infancia` varchar(100) DEFAULT NULL,
  `F_Aten_Infancia` date NOT NULL,
  `Aten_Adolescente` varchar(100) DEFAULT NULL,
  `F_Aten_Adolescente` date NOT NULL,
  `Joven` varchar(100) DEFAULT NULL,
  `Aten_adultez` varchar(100) DEFAULT NULL,
  `F_Aten_adultez` date NOT NULL,
  `Adulto` varchar(100) DEFAULT NULL,
  `Planificacion` varchar(100) DEFAULT NULL,
  `Embarazo` varchar(100) DEFAULT NULL,
  `Cuello_uterino` varchar(100) DEFAULT NULL,
  `Dete_cancer_pros` varchar(100) DEFAULT NULL,
  `F_Dete_cancer_pros` date NOT NULL,
  `Salud_oral` varchar(100) DEFAULT NULL,
  `Vacunacion` varchar(100) DEFAULT NULL,
  `Agudeza_visual` varchar(100) DEFAULT NULL,
  `Alteraciones_mama` varchar(100) DEFAULT NULL,
  `Aseguradora_adicciones` varchar(100) DEFAULT NULL,
  `F_Aseguradora_adicciones` date NOT NULL,
  `Aseguradora_salud_mental` varchar(100) DEFAULT NULL,
  `F_Aseguradora_salud_mental` date NOT NULL,
  `Observacion_ingreso_aseguradora` varchar(180) DEFAULT NULL,
  `Programa_cardio` varchar(100) DEFAULT NULL,
  `F_Programa_cardio` date NOT NULL,
  `Aten_salu_bucal` varchar(100) DEFAULT NULL,
  `F_Aten_salu_bucal` date NOT NULL,
  `Forti_case_micron` varchar(100) DEFAULT NULL,
  `F_Forti_case_micron` date NOT NULL,
  `Suple_con_micronut` varchar(100) DEFAULT NULL,
  `F_Suple_con_micronut` date NOT NULL,
  `Despara_intestinal` varchar(100) DEFAULT NULL,
  `F_Despara_intestinal` date NOT NULL,
  `Suple_con_hierro` varchar(100) DEFAULT NULL,
  `F_Suple_con_hierro` date NOT NULL,
  `Tamiz_con_ADN_VPH` varchar(100) DEFAULT NULL,
  `F_Tamiz_con_ADN_VPH` date NOT NULL,
  `Tamiz_cancer_colon` varchar(100) DEFAULT NULL,
  `F_Tamiz_cancer_colon` date NOT NULL,
  `Aten_sal_prom_lac_mat` varchar(100) DEFAULT NULL,
  `F_Aten_sal_prom_lac_mat` date NOT NULL,
  `Educaci_grupal` varchar(100) DEFAULT NULL,
  `F_Educaci_grupal` date NOT NULL,
  `Educaci_individu` varchar(100) DEFAULT NULL,
  `F_Educaci_individu` date NOT NULL,
  `Educaci_familia` varchar(100) DEFAULT NULL,
  `F_Educaci_familia` date NOT NULL,
  `Aten_preconcepcional` varchar(100) DEFAULT NULL,
  `F_Aten_preconcepcional` date NOT NULL,
  `Aten_nutri_embarazo` varchar(100) DEFAULT NULL,
  `F_Aten_nutri_embarazo` date NOT NULL,
  `Aten_rec_nacido` varchar(100) DEFAULT NULL,
  `F_Aten_rec_nacido` date NOT NULL,
  `Salud_mental` varchar(100) DEFAULT NULL,
  `Adicciones` varchar(100) DEFAULT NULL,
  `Ases_psiqui_pac_sin_SGSSS` varchar(100) DEFAULT NULL,
  `F_Ases_psiqui_pac_sin_SGSSS` date NOT NULL,
  `Sin_sgsss` varchar(100) DEFAULT NULL,
  `Roedores` varchar(100) DEFAULT NULL,
  `Vectores` varchar(100) DEFAULT NULL,
  `Cas_sospe_den_zika_chi` varchar(100) DEFAULT NULL,
  `F_Cas_sospe_den_zika_chi` date NOT NULL,
  `Sintom_respiratorio` varchar(100) DEFAULT NULL,
  `F_Sintom_respiratorio` date NOT NULL,
  `Manipulacion_alimentos` varchar(100) DEFAULT NULL,
  `Bioseguridad` varchar(100) DEFAULT NULL,
  `Defi_con_hig_san_hume` varchar(100) DEFAULT NULL,
  `F_Defi_con_hig_san_hume` date NOT NULL,
  `Vacu_anti_can_fel` varchar(100) DEFAULT NULL,
  `F_Vacu_anti_can_fel` date NOT NULL,
  `Red_lactancia` varchar(100) DEFAULT NULL,
  `Enfermedad_cronica` varchar(100) DEFAULT NULL,
  `Pani_gestantes` varchar(100) DEFAULT NULL,
  `Mana` varchar(100) DEFAULT NULL,
  `Progra_CAMI` varchar(100) DEFAULT NULL,
  `F_Progra_CAMI` date NOT NULL,
  `Ver_mejor` varchar(100) DEFAULT NULL,
  `F_Ver_mejor` date NOT NULL,
  `Sonreir_mejor` varchar(100) DEFAULT NULL,
  `F_Sonreir_mejor` date NOT NULL,
  `Observacion_gestion_servicios` varchar(180) DEFAULT NULL,
  `Ayuda_social` varchar(100) DEFAULT NULL,
  `F_Ayuda_social` date NOT NULL,
  `Red_cuidadores` varchar(100) DEFAULT NULL,
  `F_Red_cuidadores` date NOT NULL,
  `Familias_seismil` varchar(100) DEFAULT NULL,
  `F_Familias_seismil` date NOT NULL,
  `Observacion_seis_mil_familias` varchar(180) DEFAULT NULL,
  `Embarazo_menos_19_anos` varchar(100) DEFAULT NULL,
  `F_Embarazo_menos_19_anos` date NOT NULL,
  `Prue_rap_VIH_Sif_HB` varchar(100) DEFAULT NULL,
  `F_Prue_rap_VIH_Sif_HB` date NOT NULL,
  `Ase_SSyR_PIC` varchar(100) DEFAULT NULL,
  `F_Ase_SSyR_PIC` date NOT NULL,
  `Observacion_ingreso_salud` varchar(180) DEFAULT NULL,
  `Obras_publicas` varchar(100) DEFAULT NULL,
  `Educacion_primaria` varchar(100) DEFAULT NULL,
  `Educacion_secundaria` varchar(100) DEFAULT NULL,
  `Edu_cic_lec_esp` varchar(100) DEFAULT NULL,
  `F_Edu_cic_lec_esp` date NOT NULL,
  `Emprendimiento` varchar(100) DEFAULT NULL,
  `Formulacion_proyecto` varchar(100) DEFAULT NULL,
  `Sec_muj_vio_gen` varchar(100) DEFAULT NULL,
  `F_Sec_muj_vio_gen` date NOT NULL,
  `Asesoria_juridica` varchar(100) DEFAULT NULL,
  `Embarazo_adolescente` varchar(100) DEFAULT NULL,
  `Comedores` varchar(100) DEFAULT NULL,
  `Discapacidad` varchar(100) DEFAULT NULL,
  `Adulto_mayor` varchar(100) DEFAULT NULL,
  `Subsidio_adulto` varchar(100) DEFAULT NULL,
  `Observacion_ingreso_bienestar` varchar(180) DEFAULT NULL,
  `fauna_silvestre` varchar(100) DEFAULT NULL,
  `Asesoria_ambiente` varchar(100) DEFAULT NULL,
  `F_Crecimiento_desarrollo` date NOT NULL,
  `F_Joven` date NOT NULL,
  `F_Adulto` date NOT NULL,
  `F_Planificacion` date NOT NULL,
  `F_Embarazo` date NOT NULL,
  `F_Cuello_uterino` date NOT NULL,
  `F_Salud_oral` date NOT NULL,
  `F_Vacunacion` date NOT NULL,
  `F_Agudeza_visual` date NOT NULL,
  `F_Alteraciones_mama` date NOT NULL,
  `F_Salud_mental` date NOT NULL,
  `F_Adicciones` date NOT NULL,
  `F_Sin_sgsss` date NOT NULL,
  `F_Roedores` date NOT NULL,
  `F_Vectores` date NOT NULL,
  `F_Manipulacion_alimentos` date NOT NULL,
  `F_Bioseguridad` date NOT NULL,
  `F_Red_lactancia` date NOT NULL,
  `F_Enfermedad_cronica` date NOT NULL,
  `F_Pani_gestantes` date NOT NULL,
  `F_Mana` date NOT NULL,
  `F_Obras_publicas` date NOT NULL,
  `F_Educacion_primaria` date NOT NULL,
  `F_Educacion_secundaria` date NOT NULL,
  `F_Emprendimiento` date NOT NULL,
  `F_Formulacion_proyecto` date NOT NULL,
  `F_Asesoria_juridica` date NOT NULL,
  `F_Embarazo_adolescente` date NOT NULL,
  `F_Comedores` date NOT NULL,
  `F_Discapacidad` date NOT NULL,
  `F_Adulto_mayor` date NOT NULL,
  `F_Subsidio_adulto` date NOT NULL,
  `F_fauna_silvestre` date NOT NULL,
  `F_Asesoria_ambiente` date NOT NULL,
  `Observacion_aseguradora` varchar(180) NOT NULL,
  `Observacion_dllo_economico` varchar(180) NOT NULL,
  `Observacion_bienestar_social` varchar(180) NOT NULL,
  `Observacion_educacion` varchar(180) NOT NULL,
  `Observacion_equidad` varchar(180) NOT NULL,
  `Observacion_ambiente` varchar(180) NOT NULL,
  `Observacion_obras_publicas` varchar(180) NOT NULL,
  `Observacion_adicciones` varchar(180) NOT NULL,
  `Observacion_aseguramiento` varchar(180) NOT NULL,
  `Observacion_factores_riesgo` varchar(180) NOT NULL,
  `Observacion_salud_publica` varchar(180) NOT NULL,
  `Observacion_seg_alimentaria` varchar(180) NOT NULL,
  `Observacion_HMUA` varchar(180) NOT NULL,
  `Pro_AIEPI` varchar(100) DEFAULT NULL,
  `F_Pro_AIEPI` date NOT NULL,
  `Dete_cancer_colon` varchar(100) DEFAULT NULL,
  `F_Dete_cancer_colon` date NOT NULL,
  `Cer_Discapacidad` varchar(100) DEFAULT NULL,
  `F_Cer_Discapacidad` date NOT NULL,
  `Cap_empleo` varchar(100) DEFAULT NULL,
  `F_Cap_empleo` date NOT NULL,
  `Age_empleo` varchar(100) DEFAULT NULL,
  `F_Age_empleo` date NOT NULL,
  `Cir_solidarios` varchar(100) DEFAULT NULL,
  `F_Cir_solidarios` date NOT NULL,
  `Sec_muj_asesoria` varchar(100) DEFAULT NULL,
  `F_Sec_muj_asesoria` date NOT NULL,
  `Empoderamiento_mujer` varchar(100) DEFAULT NULL,
  `F_Empoderamiento_mujer` date NOT NULL,
  `Encuesta_SISBEN` varchar(100) DEFAULT NULL,
  `F_Encuesta_SISBEN` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tbl_usuario`
--

CREATE TABLE `tbl_usuario` (
  `Tipo_id` varchar(2) NOT NULL,
  `Identificacion` varchar(15) NOT NULL,
  `Primer_nombre` varchar(30) NOT NULL,
  `Segundo_nombre` varchar(30) DEFAULT NULL,
  `Primer_apellido` varchar(30) NOT NULL,
  `Segundo_apellido` varchar(30) DEFAULT NULL,
  `Sexo` varchar(15) NOT NULL,
  `Fecha_nacimiento` date NOT NULL,
  `Identificacion_cotizante` varchar(15) DEFAULT NULL,
  `Direccion` varchar(30) NOT NULL,
  `Telefono` varchar(15) DEFAULT NULL,
  `Celular` varchar(10) DEFAULT NULL,
  `Barrio` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tbl_usuario_vacunacion`
--

CREATE TABLE `tbl_usuario_vacunacion` (
  `Tipo_id` varchar(2) NOT NULL,
  `Identificacion` varchar(15) NOT NULL,
  `Fecha_nacimiento` date NOT NULL,
  `Sexo` varchar(15) NOT NULL,
  `Primer_nombre` varchar(30) NOT NULL,
  `Segundo_nombre` varchar(30) DEFAULT NULL,
  `Primer_apellido` varchar(30) NOT NULL,
  `Segundo_apellido` varchar(30) DEFAULT NULL,
  `Regimen` varchar(15) DEFAULT NULL,
  `E_Aseguradora` varchar(100) DEFAULT NULL,
  `Etnia` varchar(50) DEFAULT NULL,
  `Departamento_nac` varchar(30) DEFAULT NULL,
  `Municipio_nac` varchar(30) DEFAULT NULL,
  `Departamento_res` varchar(30) DEFAULT NULL,
  `Municipio_res` varchar(30) DEFAULT NULL,
  `Area_res` varchar(20) DEFAULT NULL,
  `Barrio` varchar(30) NOT NULL,
  `Direccion` varchar(30) NOT NULL,
  `Telefono` varchar(15) DEFAULT NULL,
  `Celular` varchar(10) DEFAULT NULL,
  `Telefono2` varchar(15) DEFAULT NULL,
  `Con_desplaz` varchar(2) DEFAULT NULL,
  `Con_discap` varchar(2) DEFAULT NULL,
  `Estudia` varchar(2) DEFAULT NULL,
  `Escolaridad` varchar(20) DEFAULT NULL,
  `Correo` varchar(30) NOT NULL,
  `Biologico` varchar(20) DEFAULT NULL,
  `Asistio` varchar(2) DEFAULT NULL,
  `Observacion` varchar(250) DEFAULT NULL,
  `JORNADA` varchar(30) DEFAULT NULL,
  `Dosis` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tbl_vacunacion`
--

CREATE TABLE `tbl_vacunacion` (
  `Id` int(11) NOT NULL,
  `Tipo_id` varchar(2) NOT NULL,
  `Identificacion` varchar(15) NOT NULL,
  `Fecha_vacuna` date NOT NULL,
  `Edad` int(3) NOT NULL,
  `Institucion_aplicacion` varchar(50) DEFAULT NULL,
  `Etapa` varchar(10) NOT NULL,
  `Laboratorio` varchar(30) NOT NULL,
  `Dosis` varchar(20) NOT NULL,
  `Lote_vac` varchar(10) NOT NULL,
  `Jeringa` varchar(15) NOT NULL,
  `Lote_jer` varchar(10) NOT NULL,
  `Tipo_carne` varchar(20) NOT NULL,
  `Esquema_comp` varchar(2) NOT NULL,
  `Causa_no_apl` varchar(30) NOT NULL,
  `Sintomas_reportados` varchar(100) NOT NULL,
  `Nom_ape_vacunador` varchar(60) DEFAULT NULL,
  `Fecha_proxima_vac` date NOT NULL,
  `Observacion` varchar(255) NOT NULL,
  `Aseguradora` varchar(100) DEFAULT NULL,
  `Asistio` varchar(2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `login` varchar(100) NOT NULL DEFAULT '',
  `clave` varchar(15) DEFAULT NULL,
  `Tipo` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario_opcion`
--

CREATE TABLE `usuario_opcion` (
  `login` varchar(100) NOT NULL COMMENT 'Login',
  `opcion` varchar(200) NOT NULL COMMENT 'Opcion',
  `Pagina` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Opciones de usuario';

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `tbl_remision`
--
ALTER TABLE `tbl_remision`
  ADD PRIMARY KEY (`Id`),
  ADD KEY `Identificacion` (`Identificacion`);

--
-- Indices de la tabla `tbl_usuario`
--
ALTER TABLE `tbl_usuario`
  ADD PRIMARY KEY (`Identificacion`);

--
-- Indices de la tabla `tbl_usuario_vacunacion`
--
ALTER TABLE `tbl_usuario_vacunacion`
  ADD PRIMARY KEY (`Identificacion`);

--
-- Indices de la tabla `tbl_vacunacion`
--
ALTER TABLE `tbl_vacunacion`
  ADD PRIMARY KEY (`Id`),
  ADD KEY `Identificacion` (`Identificacion`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`login`);

--
-- Indices de la tabla `usuario_opcion`
--
ALTER TABLE `usuario_opcion`
  ADD UNIQUE KEY `ui_usuario_opcion` (`login`,`opcion`),
  ADD KEY `login` (`login`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `tbl_remision`
--
ALTER TABLE `tbl_remision`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `tbl_vacunacion`
--
ALTER TABLE `tbl_vacunacion`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `tbl_remision`
--
ALTER TABLE `tbl_remision`
  ADD CONSTRAINT `tbl_remision_ibfk_1` FOREIGN KEY (`Identificacion`) REFERENCES `tbl_usuario` (`Identificacion`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
