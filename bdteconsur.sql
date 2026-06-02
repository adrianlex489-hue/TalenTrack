-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 30-05-2026 a las 14:24:50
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
-- Base de datos: `bdteconsur`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `autodiagnostico`
--

CREATE TABLE `autodiagnostico` (
  `id_autodiagnostico` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `fecha` datetime NOT NULL DEFAULT current_timestamp(),
  `version` int(11) NOT NULL DEFAULT 1,
  `completado` tinyint(1) NOT NULL DEFAULT 0,
  `competencia_tecnica_1` varchar(100) DEFAULT NULL COMMENT 'Fortaleza t??cnica 1',
  `competencia_tecnica_2` varchar(100) DEFAULT NULL COMMENT 'Fortaleza t??cnica 2',
  `competencia_tecnica_3` varchar(100) DEFAULT NULL COMMENT 'Fortaleza t??cnica 3',
  `area_mejora_tecnica_1` varchar(100) DEFAULT NULL COMMENT 'Debilidad t??cnica 1',
  `area_mejora_tecnica_2` varchar(100) DEFAULT NULL COMMENT 'Debilidad t??cnica 2',
  `habilidad_blanda_1` varchar(100) DEFAULT NULL COMMENT 'Habilidad blanda principal',
  `habilidad_blanda_2` varchar(100) DEFAULT NULL COMMENT 'Habilidad blanda secundaria',
  `habilidad_blanda_mejora` varchar(100) DEFAULT NULL COMMENT 'Habilidad blanda a mejorar',
  `ingles_nivel` enum('basico','intermedio','avanzado','nativo') DEFAULT 'basico',
  `ingles_area_mejora` text DEFAULT NULL,
  `valor_profesional_1` varchar(100) DEFAULT NULL,
  `valor_profesional_2` varchar(100) DEFAULT NULL,
  `valor_profesional_3` varchar(100) DEFAULT NULL,
  `autoevaluacion_general` int(11) DEFAULT NULL COMMENT 'Nota 1-10',
  `analisis_fortalezas` text DEFAULT NULL,
  `analisis_debilidades` text DEFAULT NULL,
  `analisis_oportunidades` text DEFAULT NULL,
  `analisis_amenazas` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `autodiagnostico`
--

INSERT INTO `autodiagnostico` (`id_autodiagnostico`, `id_usuario`, `fecha`, `version`, `completado`, `competencia_tecnica_1`, `competencia_tecnica_2`, `competencia_tecnica_3`, `area_mejora_tecnica_1`, `area_mejora_tecnica_2`, `habilidad_blanda_1`, `habilidad_blanda_2`, `habilidad_blanda_mejora`, `ingles_nivel`, `ingles_area_mejora`, `valor_profesional_1`, `valor_profesional_2`, `valor_profesional_3`, `autoevaluacion_general`, `analisis_fortalezas`, `analisis_debilidades`, `analisis_oportunidades`, `analisis_amenazas`) VALUES
(1, 1, '2026-05-29 10:46:49', 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'basico', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(2, 3, '2026-05-30 07:12:28', 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'basico', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cv_perfil`
--

CREATE TABLE `cv_perfil` (
  `id_cv` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `fecha` datetime NOT NULL DEFAULT current_timestamp(),
  `titulo_profesional` varchar(200) DEFAULT NULL,
  `resumen_profesional` text DEFAULT NULL,
  `experiencia_1_puesto` varchar(150) DEFAULT NULL,
  `experiencia_1_empresa` varchar(150) DEFAULT NULL,
  `experiencia_1_inicio` date DEFAULT NULL,
  `experiencia_1_fin` date DEFAULT NULL,
  `experiencia_1_logros` text DEFAULT NULL,
  `experiencia_2_puesto` varchar(150) DEFAULT NULL,
  `experiencia_2_empresa` varchar(150) DEFAULT NULL,
  `experiencia_2_inicio` date DEFAULT NULL,
  `experiencia_2_fin` date DEFAULT NULL,
  `experiencia_2_logros` text DEFAULT NULL,
  `educacion_1_titulo` varchar(150) DEFAULT NULL,
  `educacion_1_institucion` varchar(150) DEFAULT NULL,
  `educacion_1_anio` varchar(10) DEFAULT NULL,
  `educacion_2_titulo` varchar(150) DEFAULT NULL,
  `educacion_2_institucion` varchar(150) DEFAULT NULL,
  `educacion_2_anio` varchar(10) DEFAULT NULL,
  `certificaciones` text DEFAULT NULL,
  `habilidades_tecnicas` text DEFAULT NULL,
  `idiomas` varchar(200) DEFAULT NULL,
  `linkedin_url` varchar(255) DEFAULT NULL,
  `linkedin_optimizado` tinyint(1) DEFAULT 0,
  `cv_archivo` varchar(255) DEFAULT NULL COMMENT 'Ruta del archivo PDF generado',
  `completado` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `cv_perfil`
--

INSERT INTO `cv_perfil` (`id_cv`, `id_usuario`, `fecha`, `titulo_profesional`, `resumen_profesional`, `experiencia_1_puesto`, `experiencia_1_empresa`, `experiencia_1_inicio`, `experiencia_1_fin`, `experiencia_1_logros`, `experiencia_2_puesto`, `experiencia_2_empresa`, `experiencia_2_inicio`, `experiencia_2_fin`, `experiencia_2_logros`, `educacion_1_titulo`, `educacion_1_institucion`, `educacion_1_anio`, `educacion_2_titulo`, `educacion_2_institucion`, `educacion_2_anio`, `certificaciones`, `habilidades_tecnicas`, `idiomas`, `linkedin_url`, `linkedin_optimizado`, `cv_archivo`, `completado`) VALUES
(1, 1, '2026-05-29 18:55:25', 'Técnico en Ingeniería de Software', 'Estudiante de Ingeniería de Software con conocimientos en análisis, diseño y desarrollo de sistemas informáticos. Poseo habilidades en programación, bases de datos y resolución de problemas, con interés en la creación de soluciones tecnológicas que optimicen procesos empresariales. Me caracterizo por mi capacidad de aprendizaje continuo, trabajo en equipo, responsabilidad y adaptación a nuevas tecnologías. Busco desarrollar mi experiencia profesional contribuyendo al crecimiento y transformación digital de las organizaciones.\r\n', 'Desarrollador de Software Junior (Proyecto Académico)', 'Inversiones CH Computer SRL', '2026-02-16', '2026-06-20', 'Desarrollé sistemas de gestión para el control de inventarios, compras, ventas y caja utilizando bases de datos relacionales.\r\n\r\nDiseñé e implementé bases de datos optimizadas para la gestión eficiente de información empresarial.\r\n\r\nElaboré interfaces intuitivas que mejoraron la experiencia de usuario y agilizaron los procesos operativos.\r\n\r\nParticipé en el análisis de requerimientos, diseño, desarrollo y pruebas de aplicaciones informáticas.\r\n\r\nAplicé buenas prácticas de programación y documentación durante el desarrollo de los proyecto', '', '', NULL, NULL, '', 'Ingenería de Software', 'SENATI', '2026', 'Curso de base de datos', 'SENATI', '2025', 'Ninguna', 'Programación (PHP, Java, Python, JavaScript).\r\nBases de datos (MySQL, SQL Server).\r\nDesarrollo Web (HTML, CSS, Bootstrap).\r\nAnálisis y Diseño de Software.\r\nModelado de Bases de Datos y UML.\r\nGit y GitHub.\r\nMetodologías Ágiles (Scrum).\r\nDesarrollo de Sistemas de Gestión Empresarial.', 'Inglés Nivel Intermedio', 'no tengo por ahora Linkedin', 0, NULL, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `elevator_pitch`
--

CREATE TABLE `elevator_pitch` (
  `id_pitch` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `fecha` datetime NOT NULL DEFAULT current_timestamp(),
  `guion_pitch` text DEFAULT NULL,
  `duracion_segundos` int(11) DEFAULT NULL,
  `archivo_video` varchar(255) DEFAULT NULL,
  `url_video` varchar(500) DEFAULT NULL,
  `feedback_texto` text DEFAULT NULL,
  `completado` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `elevator_pitch`
--

INSERT INTO `elevator_pitch` (`id_pitch`, `id_usuario`, `fecha`, `guion_pitch`, `duracion_segundos`, `archivo_video`, `url_video`, `feedback_texto`, `completado`) VALUES
(1, 1, '2026-05-29 18:57:07', 'Hola, mi nombre es Adrián Alexander Romero Mendoza y soy estudiante de Ingeniería de Software. Me especializo en el análisis, diseño y desarrollo de sistemas de información orientados a la optimización de procesos empresariales. Durante mi formación académica he desarrollado proyectos de gestión de inventarios, compras, ventas y control de caja, aplicando bases de datos y tecnologías web para brindar soluciones eficientes. Me considero una persona responsable, analítica y comprometida con el aprendizaje continuo. Mi objetivo es integrarme a una organización donde pueda aportar mis conocimientos, adquirir experiencia profesional y contribuir al desarrollo de soluciones tecnológicas innovadoras que generen valor para la empresa.\r\n', 45, NULL, 'no hay', 'Debo reducir la velocidad al hablar\r\nDebo mejorar el contacto visual', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `metas_smart`
--

CREATE TABLE `metas_smart` (
  `id_meta` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `fecha` datetime NOT NULL DEFAULT current_timestamp(),
  `meta_1_descripcion` varchar(255) DEFAULT NULL,
  `meta_1_especifico` text DEFAULT NULL,
  `meta_1_medible` varchar(200) DEFAULT NULL,
  `meta_1_alcanzable` text DEFAULT NULL,
  `meta_1_relevante` text DEFAULT NULL,
  `meta_1_temporal` varchar(100) DEFAULT NULL,
  `meta_1_cumplida` tinyint(1) DEFAULT 0,
  `meta_2_descripcion` varchar(255) DEFAULT NULL,
  `meta_2_especifico` text DEFAULT NULL,
  `meta_2_medible` varchar(200) DEFAULT NULL,
  `meta_2_alcanzable` text DEFAULT NULL,
  `meta_2_relevante` text DEFAULT NULL,
  `meta_2_temporal` varchar(100) DEFAULT NULL,
  `meta_2_cumplida` tinyint(1) DEFAULT 0,
  `meta_3_descripcion` varchar(255) DEFAULT NULL,
  `meta_3_especifico` text DEFAULT NULL,
  `meta_3_medible` varchar(200) DEFAULT NULL,
  `meta_3_alcanzable` text DEFAULT NULL,
  `meta_3_relevante` text DEFAULT NULL,
  `meta_3_temporal` varchar(100) DEFAULT NULL,
  `meta_3_cumplida` tinyint(1) DEFAULT 0,
  `completado` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `metas_smart`
--

INSERT INTO `metas_smart` (`id_meta`, `id_usuario`, `fecha`, `meta_1_descripcion`, `meta_1_especifico`, `meta_1_medible`, `meta_1_alcanzable`, `meta_1_relevante`, `meta_1_temporal`, `meta_1_cumplida`, `meta_2_descripcion`, `meta_2_especifico`, `meta_2_medible`, `meta_2_alcanzable`, `meta_2_relevante`, `meta_2_temporal`, `meta_2_cumplida`, `meta_3_descripcion`, `meta_3_especifico`, `meta_3_medible`, `meta_3_alcanzable`, `meta_3_relevante`, `meta_3_temporal`, `meta_3_cumplida`, `completado`) VALUES
(1, 1, '2026-05-29 19:06:31', 'Mejorar mi capacidad para comunicar soluciones técnicas a clientes y usuarios no técnicos.', 'Mejorar mi capacidad para comunicar soluciones técnicas a clientes y usuarios no técnicos.', 'Realizar al menos 5 exposiciones o presentaciones de proyectos durante el semestre y obtener una evaluación positiva de docentes o compañeros.', 'Participar en exposiciones académicas, cursos de comunicación efectiva y presentaciones de proyectos universitarios.', 'Una comunicación efectiva es fundamental para comprender las necesidades de los clientes y transmitir soluciones tecnológicas de manera adecuada.', '6 meses (diciembre de 2026).', 0, 'Fortalecer mis habilidades de trabajo en equipo en proyectos de desarrollo de software.', 'Participar activamente en proyectos colaborativos aplicando metodologías ágiles y herramientas de gestión de equipos.', 'Completar al menos 3 proyectos grupales asumiendo responsabilidades específicas y cumpliendo el 100% de las tareas asignadas.', 'Utilizar herramientas como GitHub, Trello o Jira y colaborar con compañeros de estudio en proyectos académicos.', 'El desarrollo de software requiere una coordinación efectiva entre programadores, analistas, diseñadores y otros profesionales.', '8 meses (febrero de 2027).', 0, 'Mejorar mi desempeño en equipos de desarrollo remotos.', 'Aprender y aplicar herramientas de colaboración remota para participar eficientemente en proyectos distribuidos.', 'Participar en al menos 2 proyectos remotos utilizando plataformas colaborativas y mantener una comunicación constante con el equipo.', 'Capacitarme en GitHub, Microsoft Teams, Slack y metodologías ágiles para trabajo remoto.', 'Muchas empresas de software trabajan bajo modalidades remotas o híbridas, por lo que esta competencia es altamente demandada.', '10 meses (abril de 2027).', 0, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `password_reset_codes`
--

CREATE TABLE `password_reset_codes` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `codigo` varchar(10) NOT NULL,
  `expira` datetime NOT NULL,
  `usado` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `password_reset_codes`
--

INSERT INTO `password_reset_codes` (`id`, `email`, `codigo`, `expira`, `usado`) VALUES
(1, 'adrianlex489@gmail.com', '775177', '2026-05-30 07:19:07', 0),
(2, 'adrianlex489@gmail.com', '002105', '2026-05-30 07:24:53', 1),
(3, 'mateoculquiperez@gmail.com', '757162', '2026-05-30 07:33:35', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `plan_carrera`
--

CREATE TABLE `plan_carrera` (
  `id_plan` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `fecha` datetime NOT NULL DEFAULT current_timestamp(),
  `puesto_actual` varchar(150) DEFAULT NULL,
  `puesto_deseado_3_anios` varchar(150) DEFAULT NULL,
  `puesto_deseado_5_anios` varchar(150) DEFAULT NULL,
  `anio_1_acciones` text DEFAULT NULL COMMENT 'Acciones a??o 1',
  `anio_1_reskilling` text DEFAULT NULL COMMENT 'Cursos reskilling a??o 1',
  `anio_1_upskilling` text DEFAULT NULL COMMENT 'Cursos upskilling a??o 1',
  `anio_1_certificaciones` text DEFAULT NULL,
  `anio_2_acciones` text DEFAULT NULL,
  `anio_2_reskilling` text DEFAULT NULL,
  `anio_2_upskilling` text DEFAULT NULL,
  `anio_2_certificaciones` text DEFAULT NULL,
  `anio_3_acciones` text DEFAULT NULL,
  `anio_3_reskilling` text DEFAULT NULL,
  `anio_3_upskilling` text DEFAULT NULL,
  `anio_3_certificaciones` text DEFAULT NULL,
  `estrategias_internacionales` text DEFAULT NULL,
  `estrategias_nacionales` text DEFAULT NULL,
  `mentoria_deseada` text DEFAULT NULL,
  `completado` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `plan_carrera`
--

INSERT INTO `plan_carrera` (`id_plan`, `id_usuario`, `fecha`, `puesto_actual`, `puesto_deseado_3_anios`, `puesto_deseado_5_anios`, `anio_1_acciones`, `anio_1_reskilling`, `anio_1_upskilling`, `anio_1_certificaciones`, `anio_2_acciones`, `anio_2_reskilling`, `anio_2_upskilling`, `anio_2_certificaciones`, `anio_3_acciones`, `anio_3_reskilling`, `anio_3_upskilling`, `anio_3_certificaciones`, `estrategias_internacionales`, `estrategias_nacionales`, `mentoria_deseada`, `completado`) VALUES
(1, 1, '2026-05-29 19:09:00', 'Estudiante de Ingeniería de Software', 'Desarrollador de Software Junior / Analista Programador', 'Desarrollador de Software Senior / Líder Técnico de Desarrollo', 'Participar en proyectos académicos y personales de desarrollo de software.\r\nColaborar en equipos utilizando metodologías ágiles (Scrum).\r\nRealizar presentaciones periódicas de proyectos para fortalecer la comunicación técnica.\r\nCrear y mantener un portafolio profesional en GitHub.\r\nParticipar en comunidades tecnológicas, hackatones o eventos de programación.', 'Comunicación efectiva para profesionales de tecnología.\r\nTrabajo colaborativo en entornos remotos.\r\nFundamentos de computación en la nube (Cloud Computing).\r\nUso de herramientas de gestión de proyectos como Trello, Jira y Microsoft Teams.', 'Desarrollo web con PHP, JavaScript y frameworks modernos.\r\nDiseño y optimización de bases de datos MySQL.\r\nControl de versiones con Git y GitHub.\r\nMetodologías ágiles (Scrum y Kanban).\r\nAnálisis y diseño de sistemas de información.', 'Scrum Fundamentals Certified (SFC).\r\nGit y GitHub para Desarrollo de Software.\r\nIntroducción a Cloud Computing (AWS, Azure o Google Cloud).\r\nCertificación en Desarrollo Web.\r\nCertificación en SQL y Bases de Datos.', 'Participar en proyectos de desarrollo de software con clientes reales o prácticas preprofesionales.\r\nAsumir responsabilidades de coordinación en equipos de trabajo.\r\nContribuir en proyectos colaborativos utilizando Git y metodologías ágiles.\r\nDesarrollar aplicaciones web completas integrando frontend, backend y bases de datos.\r\nFortalecer la comunicación con usuarios y clientes durante el levantamiento de requerimientos.', 'Computación en la nube (AWS, Azure o Google Cloud).\r\nDesarrollo de APIs RESTful.\r\nFundamentos de DevOps y automatización.\r\nSeguridad informática aplicada al desarrollo de software.\r\nInglés técnico para tecnologías de la información.', 'Arquitectura de software y patrones de diseño.\r\nDesarrollo Full Stack.\r\nGestión avanzada de bases de datos.\r\nMetodologías ágiles Scrum y gestión de proyectos.\r\nPruebas de software y aseguramiento de la calidad (QA).', 'Scrum Master Certified (SMC) o Professional Scrum Master (PSM I).\r\nAWS Cloud Practitioner o Microsoft Azure Fundamentals (AZ-900).\r\nCertificación en Desarrollo Full Stack.\r\nCertificación en Bases de Datos SQL.\r\nCertificación en Git y GitHub Avanzado.', 'Liderar proyectos de desarrollo de software o asumir el rol de líder técnico en equipos de trabajo.\r\nParticipar en proyectos de transformación digital para empresas.\r\nDesarrollar soluciones escalables aplicando buenas prácticas de arquitectura de software.\r\nMentorear a desarrolladores junior o estudiantes en proyectos colaborativos.\r\nConsolidar un portafolio profesional con proyectos empresariales y casos de éxito.', 'Inteligencia Artificial aplicada al desarrollo de software.\r\nCiencia de datos y análisis de información.\r\nDevOps y automatización de despliegues.\r\nGestión de equipos tecnológicos.\r\nComputación en la nube avanzada.', 'Arquitectura de Software Empresarial.\r\nDiseño de sistemas distribuidos y microservicios.\r\nCiberseguridad aplicada al desarrollo de software.\r\nGestión de proyectos tecnológicos.\r\nLiderazgo y dirección de equipos de desarrollo.', 'AWS Solutions Architect Associate o Microsoft Azure Administrator.\r\nProfessional Scrum Master (PSM I o PSM II).\r\nOracle Database SQL Certified Associate.\r\nCertificación en Arquitectura de Software o Microservicios.\r\nCertificación en Fundamentos de Inteligencia Artificial o Machine Learning', 'Obtener certificaciones internacionales en desarrollo de software, computación en la nube y metodologías ágiles.\r\nFortalecer mis habilidades de inglés técnico para acceder a oportunidades globales.\r\nParticipar en comunidades internacionales de desarrollo de software y proyectos de código abierto.\r\nConstruir una presencia profesional en plataformas como GitHub y LinkedIn.\r\nMantenerme actualizado en tecnologías emergentes y tendencias globales de la industria del software.', 'Participar en eventos, congresos y comunidades de tecnología e innovación en Perú.\r\nAmpliar mi red de contactos profesionales mediante LinkedIn y actividades académicas.\r\nParticipar en hackatones, ferias tecnológicas y concursos de desarrollo de software.\r\nRealizar prácticas preprofesionales y profesionales en empresas del sector tecnológico.\r\nMantener un portafolio actualizado con proyectos de software desarrollados durante mi formación.', 'Recibir mentoría de un Ingeniero de Software o Líder Técnico con experiencia en desarrollo de sistemas empresariales y gestión de proyectos tecnológicos, que me brinde orientación sobre crecimiento profesional, buenas prácticas de desarrollo, liderazgo de equipos, certificaciones relevantes y oportunidades laborales tanto en el mercado nacional como internacional.', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `preguntas_autodiagnostico`
--

CREATE TABLE `preguntas_autodiagnostico` (
  `id_pregunta` int(11) NOT NULL,
  `carrera` varchar(100) NOT NULL COMMENT 'Especialidad a la que aplica',
  `categoria` varchar(50) NOT NULL COMMENT 'competencias_tecnicas|habilidades_blandas|ingles|valores',
  `pregunta` text NOT NULL,
  `tipo_respuesta` enum('escala_1_5','opcion_unica','texto') NOT NULL DEFAULT 'escala_1_5',
  `opciones` text DEFAULT NULL COMMENT 'JSON con opciones para opcion_unica',
  `orden` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `preguntas_autodiagnostico`
--

INSERT INTO `preguntas_autodiagnostico` (`id_pregunta`, `carrera`, `categoria`, `pregunta`, `tipo_respuesta`, `opciones`, `orden`) VALUES
(1, 'Electricidad Industrial', 'competencias_tecnicas', '¿Cómo calificas tu conocimiento en interpretación de planos eléctricos industriales?', 'escala_1_5', NULL, 1),
(2, 'Electricidad Industrial', 'competencias_tecnicas', '¿Qué experiencia tienes en mantenimiento de tableros eléctricos de media tensión?', 'escala_1_5', NULL, 2),
(3, 'Electricidad Industrial', 'competencias_tecnicas', '¿Dominas el cálculo de conductores y protecciones eléctricas según norma IEC?', 'escala_1_5', NULL, 3),
(4, 'Electricidad Industrial', 'competencias_tecnicas', '¿Has trabajado con sistemas de puesta a tierra y pararrayos?', 'escala_1_5', NULL, 4),
(5, 'Electricidad Industrial', 'competencias_tecnicas', '¿Cuál es tu nivel en diagnóstico de fallas en motores eléctricos trifásicos?', 'escala_1_5', NULL, 5),
(6, 'Electricidad Industrial', 'competencias_tecnicas', '¿Conoces las normas de seguridad eléctrica (NFPA 70E, IEC 60364)?', 'escala_1_5', NULL, 6),
(7, 'Electricidad Industrial', 'competencias_tecnicas', '¿Calculas la sección de conductores según caída de tensión y corriente?', 'escala_1_5', NULL, 11),
(8, 'Electricidad Industrial', 'competencias_tecnicas', '¿Conoces esquemas de conexión de transformadores trifásicos (delta-estrella)?', 'escala_1_5', NULL, 12),
(9, 'Electricidad Industrial', 'competencias_tecnicas', '¿Interpretas diagramas unifilares de instalaciones eléctricas?', 'escala_1_5', NULL, 13),
(10, 'Electricidad Industrial', 'competencias_tecnicas', '¿Manejas normativa de puesta a tierra y sistemas de protección?', 'escala_1_5', NULL, 14),
(11, 'Electricidad Industrial', 'competencias_tecnicas', '¿Realizas balance de cargas en tableros eléctricos?', 'escala_1_5', NULL, 15),
(12, 'Electricidad Industrial', 'competencias_tecnicas', '¿Seleccionas protecciones termomagnéticas según criterios técnicos?', 'escala_1_5', NULL, 16),
(13, 'Electricidad Industrial', 'habilidades_blandas', '¿Cómo evalúas tu capacidad para coordinar trabajos en equipo en mantenimiento?', 'escala_1_5', NULL, 7),
(14, 'Electricidad Industrial', 'habilidades_blandas', '¿Qué tan efectivo eres al comunicar hallazgos técnicos a supervisores?', 'escala_1_5', NULL, 8),
(15, 'Electricidad Industrial', 'habilidades_blandas', '¿Trabajas con equipos multidisciplinarios en proyectos eléctricos?', 'escala_1_5', NULL, 17),
(16, 'Electricidad Industrial', 'habilidades_blandas', '¿Redactas informes técnicos de instalaciones eléctricas?', 'escala_1_5', NULL, 18),
(17, 'Electricidad Industrial', 'ingles', '¿Cuál es tu nivel de lectura de manuales técnicos en inglés?', 'escala_1_5', NULL, 9),
(18, 'Electricidad Industrial', 'ingles', '¿Comprendes manuales técnicos de equipos eléctricos en inglés?', 'escala_1_5', NULL, 19),
(19, 'Electricidad Industrial', 'valores', 'Selecciona el valor que más representa tu ética profesional', 'opcion_unica', '[\"Responsabilidad\",\"Calidad\",\"Seguridad\",\"Honestidad\",\"Compromiso\"]', 10),
(20, 'Electricidad Industrial', 'valores', '¿Consideras la seguridad eléctrica como prioridad en tu trabajo?', 'escala_1_5', NULL, 20),
(21, 'Automatización Industrial', 'competencias_tecnicas', '¿Qué nivel tienes en programación de PLCs (Siemens, Allen Bradley)?', 'escala_1_5', NULL, 1),
(22, 'Automatización Industrial', 'competencias_tecnicas', '¿Dominas el diseño de HMI/SCADA para supervisión de procesos?', 'escala_1_5', NULL, 2),
(23, 'Automatización Industrial', 'competencias_tecnicas', '¿Has implementado redes industriales (Profibus, Profinet, Modbus)?', 'escala_1_5', NULL, 3),
(24, 'Automatización Industrial', 'competencias_tecnicas', '¿Conoces sistemas de control PID y lógica difusa?', 'escala_1_5', NULL, 4),
(25, 'Automatización Industrial', 'competencias_tecnicas', '¿Has trabajado con robots industriales o cobots?', 'escala_1_5', NULL, 5),
(26, 'Automatización Industrial', 'competencias_tecnicas', '¿Manejas software de simulación (TIA Portal, WinCC, FactoryIO)?', 'escala_1_5', NULL, 6),
(27, 'Automatización Industrial', 'competencias_tecnicas', '¿Manejas sistemas SCADA y su configuración?', 'escala_1_5', NULL, 11),
(28, 'Automatización Industrial', 'competencias_tecnicas', '¿Programas robots industriales o cobots?', 'escala_1_5', NULL, 12),
(29, 'Automatización Industrial', 'competencias_tecnicas', '¿Conoces protocolos de comunicación industrial (Profibus, Modbus TCP)?', 'escala_1_5', NULL, 13),
(30, 'Automatización Industrial', 'competencias_tecnicas', '¿Has trabajado con sistemas de control distribuido (DCS)?', 'escala_1_5', NULL, 14),
(31, 'Automatización Industrial', 'competencias_tecnicas', '¿Configuras variadores de frecuencia para control de motores?', 'escala_1_5', NULL, 15),
(32, 'Automatización Industrial', 'competencias_tecnicas', '¿Realizas mantenimiento a sistemas de control por PLC?', 'escala_1_5', NULL, 16),
(33, 'Automatización Industrial', 'habilidades_blandas', '¿Cómo calificas tu capacidad para resolver problemas bajo presión?', 'escala_1_5', NULL, 7),
(34, 'Automatización Industrial', 'habilidades_blandas', '¿Qué tan bien documentas tus proyectos de automatización?', 'escala_1_5', NULL, 8),
(35, 'Automatización Industrial', 'habilidades_blandas', '¿Trabajas bajo presión en paradas de planta programadas?', 'escala_1_5', NULL, 17),
(36, 'Automatización Industrial', 'habilidades_blandas', '¿Documentas lógicas de control para transferencia de conocimiento?', 'escala_1_5', NULL, 18),
(37, 'Automatización Industrial', 'ingles', '¿Puedes leer y entender datasheets de componentes en inglés?', 'escala_1_5', NULL, 9),
(38, 'Automatización Industrial', 'ingles', '¿Lees documentación técnica de fabricantes internacionales de automatización?', 'escala_1_5', NULL, 19),
(39, 'Automatización Industrial', 'valores', 'Selecciona el valor que más te identifica como profesional', 'opcion_unica', '[\"Innovación\",\"Precisión\",\"Trabajo en equipo\",\"Responsabilidad\",\"Mejora continua\"]', 10),
(40, 'Automatización Industrial', 'valores', '¿Aplicas normas de seguridad en entornos industriales automatizados?', 'escala_1_5', NULL, 20),
(41, 'Electrónica', 'competencias_tecnicas', '¿Cómo calificas tu conocimiento en diseño de circuitos analógicos?', 'escala_1_5', NULL, 1),
(42, 'Electrónica', 'competencias_tecnicas', '¿Dominas el diseño de circuitos digitales y microcontroladores?', 'escala_1_5', NULL, 2),
(43, 'Electrónica', 'competencias_tecnicas', '¿Manejas herramientas de simulación (Proteus, Multisim, LTspice)?', 'escala_1_5', NULL, 3),
(44, 'Electrónica', 'competencias_tecnicas', '¿Has trabajado con sensores y actuadores industriales?', 'escala_1_5', NULL, 4),
(45, 'Electrónica', 'competencias_tecnicas', '¿Cuál es tu nivel en reparación de fuentes conmutadas y variadores?', 'escala_1_5', NULL, 5),
(46, 'Electrónica', 'competencias_tecnicas', '¿Conoces protocolos de comunicación (I2C, SPI, UART, RS-485)?', 'escala_1_5', NULL, 6),
(47, 'Electrónica', 'competencias_tecnicas', '¿Diseñas circuitos impresos (PCB) con software especializado?', 'escala_1_5', NULL, 11),
(48, 'Electrónica', 'competencias_tecnicas', '¿Realizas mediciones con osciloscopio digital y analizador de espectro?', 'escala_1_5', NULL, 12),
(49, 'Electrónica', 'competencias_tecnicas', '¿Conoces fundamentos de electrónica de potencia (rectificadores, inversores)?', 'escala_1_5', NULL, 13),
(50, 'Electrónica', 'competencias_tecnicas', '¿Programas microcontroladores (Arduino, PIC, STM32)?', 'escala_1_5', NULL, 14),
(51, 'Electrónica', 'competencias_tecnicas', '¿Diagnosticas fallas en fuentes conmutadas?', 'escala_1_5', NULL, 15),
(52, 'Electrónica', 'competencias_tecnicas', '¿Manejas protocolos de comunicación serial (I2C, SPI, UART)?', 'escala_1_5', NULL, 16),
(53, 'Electrónica', 'habilidades_blandas', '¿Cómo evalúas tu capacidad de análisis para resolver fallas complejas?', 'escala_1_5', NULL, 7),
(54, 'Electrónica', 'habilidades_blandas', '¿Qué tan ordenado eres con el mantenimiento de instrumentos de medición?', 'escala_1_5', NULL, 8),
(55, 'Electrónica', 'habilidades_blandas', '¿Trabajas en proyectos de investigación y desarrollo electrónico?', 'escala_1_5', NULL, 17),
(56, 'Electrónica', 'habilidades_blandas', '¿Presentas resultados técnicos a equipos no especializados?', 'escala_1_5', NULL, 18),
(57, 'Electrónica', 'ingles', '¿Comprendes documentación técnica de fabricantes en inglés?', 'escala_1_5', NULL, 9),
(58, 'Electrónica', 'ingles', '¿Comprendes datasheets y application notes de componentes electrónicos?', 'escala_1_5', NULL, 19),
(59, 'Electrónica', 'valores', '¿Cuál valor profesional te define mejor?', 'opcion_unica', '[\"Precisión\",\"Honestidad\",\"Responsabilidad\",\"Creatividad\",\"Calidad\"]', 10),
(60, 'Electrónica', 'valores', '¿Consideras la ética profesional en el diseño y reparación electrónica?', 'escala_1_5', NULL, 20),
(61, 'Mecánica de Mantenimiento', 'competencias_tecnicas', '¿Cómo calificas tu conocimiento en mantenimiento predictivo (vibraciones, termografía)?', 'escala_1_5', NULL, 1),
(62, 'Mecánica de Mantenimiento', 'competencias_tecnicas', '¿Dominas el alineamiento de ejes y balanceo de rotores?', 'escala_1_5', NULL, 2),
(63, 'Mecánica de Mantenimiento', 'competencias_tecnicas', '¿Has realizado mantenimiento a bombas, compresores y ventiladores?', 'escala_1_5', NULL, 3),
(64, 'Mecánica de Mantenimiento', 'competencias_tecnicas', '¿Conoces técnicas de lubricación y análisis de aceites?', 'escala_1_5', NULL, 4),
(65, 'Mecánica de Mantenimiento', 'competencias_tecnicas', '¿Manejas lectura de planos mecánicos y tolerancias?', 'escala_1_5', NULL, 5),
(66, 'Mecánica de Mantenimiento', 'competencias_tecnicas', '¿Has implementado planes RCM (Mantenimiento Centrado en Confiabilidad)?', 'escala_1_5', NULL, 6),
(67, 'Mecánica de Mantenimiento', 'habilidades_blandas', '¿Cómo calificas tu capacidad para priorizar tareas de mantenimiento críticas?', 'escala_1_5', NULL, 7),
(68, 'Mecánica de Mantenimiento', 'habilidades_blandas', '¿Qué tan bien trabajas con otros departamentos (producción, seguridad)?', 'escala_1_5', NULL, 8),
(69, 'Mecánica de Mantenimiento', 'ingles', '¿Puedes interpretar manuales de equipos mecánicos en inglés?', 'escala_1_5', NULL, 9),
(70, 'Mecánica de Mantenimiento', 'valores', '¿Cuál valor guía tu trabajo diario?', 'opcion_unica', '[\"Seguridad\",\"Responsabilidad\",\"Calidad\",\"Trabajo en equipo\",\"Eficiencia\"]', 10),
(71, 'Electromecánica', 'competencias_tecnicas', '¿Cómo calificas tu capacidad para integrar sistemas eléctricos y mecánicos?', 'escala_1_5', NULL, 1),
(72, 'Electromecánica', 'competencias_tecnicas', '¿Dominas el mantenimiento de sistemas electrohidráulicos y neumáticos?', 'escala_1_5', NULL, 2),
(73, 'Electromecánica', 'competencias_tecnicas', '¿Has realizado instalaciones eléctricas industriales completas?', 'escala_1_5', NULL, 3),
(74, 'Electromecánica', 'competencias_tecnicas', '¿Conoces variadores de velocidad y arrancadores suaves?', 'escala_1_5', NULL, 4),
(75, 'Electromecánica', 'competencias_tecnicas', '¿Manejas sistemas de control de motores (MCC, centros de control)?', 'escala_1_5', NULL, 5),
(76, 'Electromecánica', 'competencias_tecnicas', '¿Has trabajado con grupos electrógenos y sistemas de transferencia?', 'escala_1_5', NULL, 6),
(77, 'Electromecánica', 'habilidades_blandas', '¿Cómo evalúas tu capacidad de diagnóstico multidisciplinario?', 'escala_1_5', NULL, 7),
(78, 'Electromecánica', 'habilidades_blandas', '¿Qué tan organizado eres en la planificación de mantenimiento?', 'escala_1_5', NULL, 8),
(79, 'Electromecánica', 'ingles', '¿Entiendes normas internacionales eléctricas en inglés?', 'escala_1_5', NULL, 9),
(80, 'Electromecánica', 'valores', '¿Qué valor te define mejor como profesional electromecánico?', 'opcion_unica', '[\"Seguridad\",\"Responsabilidad\",\"Versatilidad\",\"Calidad\",\"Compromiso\"]', 10),
(81, 'Instrumentación Industrial', 'competencias_tecnicas', '¿Cómo calificas tu conocimiento en calibración de instrumentos (presión, temperatura, caudal)?', 'escala_1_5', NULL, 1),
(82, 'Instrumentación Industrial', 'competencias_tecnicas', '¿Dominas la configuración de transmisores inteligentes (HART, Fieldbus)?', 'escala_1_5', NULL, 2),
(83, 'Instrumentación Industrial', 'competencias_tecnicas', '¿Has trabajado con sistemas de control distribuido (DCS)?', 'escala_1_5', NULL, 3),
(84, 'Instrumentación Industrial', 'competencias_tecnicas', '¿Conoces normas de instrumentación (ISA-5.1, ISA-88)?', 'escala_1_5', NULL, 4),
(85, 'Instrumentación Industrial', 'competencias_tecnicas', '¿Manejas lazo de control PID y sintonización de controladores?', 'escala_1_5', NULL, 5),
(86, 'Instrumentación Industrial', 'competencias_tecnicas', '¿Has realizado validación y certificación de instrumentos?', 'escala_1_5', NULL, 6),
(87, 'Instrumentación Industrial', 'habilidades_blandas', '¿Cómo calificas tu atención al detalle en reportes de calibración?', 'escala_1_5', NULL, 7),
(88, 'Instrumentación Industrial', 'habilidades_blandas', '¿Qué tan efectivo eres capacitando a operadores sobre instrumentos?', 'escala_1_5', NULL, 8),
(89, 'Instrumentación Industrial', 'ingles', '¿Puedes leer y entender hojas de datos de instrumentos en inglés?', 'escala_1_5', NULL, 9),
(90, 'Instrumentación Industrial', 'valores', '¿Cuál valor profesional priorizas en tu trabajo?', 'opcion_unica', '[\"Precisión\",\"Calidad\",\"Responsabilidad\",\"Seguridad\",\"Honestidad\"]', 10),
(91, 'Energías Renovables', 'competencias_tecnicas', '¿Cómo calificas tu conocimiento en sistemas solares fotovoltaicos?', 'escala_1_5', NULL, 1),
(92, 'Energías Renovables', 'competencias_tecnicas', '¿Dominas el diseño de sistemas eólicos de pequeña escala?', 'escala_1_5', NULL, 2),
(93, 'Energías Renovables', 'competencias_tecnicas', '¿Has instalado sistemas de bombeo solar?', 'escala_1_5', NULL, 3),
(94, 'Energías Renovables', 'competencias_tecnicas', '¿Conoces normativa peruana de generación distribuida (R.M. N° 012-2024)?', 'escala_1_5', NULL, 4),
(95, 'Energías Renovables', 'competencias_tecnicas', '¿Manejas software de simulación (PVsyst, Homer, SketchUp)?', 'escala_1_5', NULL, 5),
(96, 'Energías Renovables', 'competencias_tecnicas', '¿Has dimensionado bancos de baterías y sistemas de respaldo?', 'escala_1_5', NULL, 6),
(97, 'Energías Renovables', 'habilidades_blandas', '¿Cómo calificas tu compromiso con la sostenibilidad ambiental?', 'escala_1_5', NULL, 7),
(98, 'Energías Renovables', 'habilidades_blandas', '¿Qué tan bien comunicas los beneficios de energías limpias a clientes?', 'escala_1_5', NULL, 8),
(99, 'Energías Renovables', 'ingles', '¿Lees documentación técnica de paneles e inversores en inglés?', 'escala_1_5', NULL, 9),
(100, 'Energías Renovables', 'valores', '¿Qué valor impulsa tu pasión por energías renovables?', 'opcion_unica', '[\"Sostenibilidad\",\"Innovación\",\"Responsabilidad\",\"Compromiso\",\"Liderazgo\"]', 10),
(101, 'Soldadura Industrial', 'competencias_tecnicas', '¿Cómo calificas tu dominio de soldadura SMAW (electrodo revestido)?', 'escala_1_5', NULL, 1),
(102, 'Soldadura Industrial', 'competencias_tecnicas', '¿Dominas soldadura MIG/MAG y TIG?', 'escala_1_5', NULL, 2),
(103, 'Soldadura Industrial', 'competencias_tecnicas', '¿Has trabajado con soldadura orbital y robotizada?', 'escala_1_5', NULL, 3),
(104, 'Soldadura Industrial', 'competencias_tecnicas', '¿Conoces normas AWS D1.1 y códigos de soldadura estructural?', 'escala_1_5', NULL, 4),
(105, 'Soldadura Industrial', 'competencias_tecnicas', '¿Realizas ensayos no destructivos (líquidos penetrantes, ultrasonido)?', 'escala_1_5', NULL, 5),
(106, 'Soldadura Industrial', 'competencias_tecnicas', '¿Manejas interpretación de símbolos de soldadura en planos?', 'escala_1_5', NULL, 6),
(107, 'Soldadura Industrial', 'habilidades_blandas', '¿Cómo calificas tu disciplina en seguridad durante trabajos de soldadura?', 'escala_1_5', NULL, 7),
(108, 'Soldadura Industrial', 'habilidades_blandas', '¿Qué tan preciso eres siguiendo especificaciones de soldadura (WPS)?', 'escala_1_5', NULL, 8),
(109, 'Soldadura Industrial', 'ingles', '¿Entiendes términos técnicos de soldadura en inglés?', 'escala_1_5', NULL, 9),
(110, 'Soldadura Industrial', 'valores', '¿Cuál valor es más importante en tu oficio?', 'opcion_unica', '[\"Calidad\",\"Seguridad\",\"Precisión\",\"Responsabilidad\",\"Honestidad\"]', 10),
(111, 'Refrigeración y Climatización', 'competencias_tecnicas', '¿Cómo calificas tu conocimiento en ciclos de refrigeración por compresión?', 'escala_1_5', NULL, 1),
(112, 'Refrigeración y Climatización', 'competencias_tecnicas', '¿Dominas el diagnóstico de fallas en sistemas HVAC?', 'escala_1_5', NULL, 2),
(113, 'Refrigeración y Climatización', 'competencias_tecnicas', '¿Has trabajado con refrigerantes ecológicos (R-32, R-290)?', 'escala_1_5', NULL, 3),
(114, 'Refrigeración y Climatización', 'competencias_tecnicas', '¿Conoces normativa de seguridad con refrigerantes (ASHRAE 34)?', 'escala_1_5', NULL, 4),
(115, 'Refrigeración y Climatización', 'competencias_tecnicas', '¿Realizas balanceo de cargas térmicas y cálculo de equipos?', 'escala_1_5', NULL, 5),
(116, 'Refrigeración y Climatización', 'competencias_tecnicas', '¿Manejas sistemas de control de temperatura y humedad?', 'escala_1_5', NULL, 6),
(117, 'Refrigeración y Climatización', 'habilidades_blandas', '¿Cómo evalúas tu capacidad de atención al cliente en servicio técnico?', 'escala_1_5', NULL, 7),
(118, 'Refrigeración y Climatización', 'habilidades_blandas', '¿Qué tan organizado eres con los registros de mantenimiento?', 'escala_1_5', NULL, 8),
(119, 'Refrigeración y Climatización', 'ingles', '¿Comprendes manuales técnicos de equipos HVAC en inglés?', 'escala_1_5', NULL, 9),
(120, 'Refrigeración y Climatización', 'valores', '¿Qué valor consideras fundamental en tu rubro?', 'opcion_unica', '[\"Responsabilidad\",\"Calidad\",\"Seguridad\",\"Honestidad\",\"Eficiencia\"]', 10),
(121, 'Redes y Telecomunicaciones', 'competencias_tecnicas', '¿Cómo calificas tu conocimiento en redes LAN/WAN (Cisco, MikroTik)?', 'escala_1_5', NULL, 1),
(122, 'Redes y Telecomunicaciones', 'competencias_tecnicas', '¿Dominas configuración de firewalls y VPNs?', 'escala_1_5', NULL, 2),
(123, 'Redes y Telecomunicaciones', 'competencias_tecnicas', '¿Has trabajado con fibra óptica (fusiones, OTDR)?', 'escala_1_5', NULL, 3),
(124, 'Redes y Telecomunicaciones', 'competencias_tecnicas', '¿Conoces normativa de cableado estructurado (TIA/EIA-568)?', 'escala_1_5', NULL, 4),
(125, 'Redes y Telecomunicaciones', 'competencias_tecnicas', '¿Manejas sistemas de comunicación industrial (PABX, radios)?', 'escala_1_5', NULL, 5),
(126, 'Redes y Telecomunicaciones', 'competencias_tecnicas', '¿Has implementado sistemas de CCTV y control de acceso?', 'escala_1_5', NULL, 6),
(127, 'Redes y Telecomunicaciones', 'habilidades_blandas', '¿Cómo calificas tu capacidad para explicar conceptos técnicos a no expertos?', 'escala_1_5', NULL, 7),
(128, 'Redes y Telecomunicaciones', 'habilidades_blandas', '¿Qué tan metódico eres en el cableado y documentación de red?', 'escala_1_5', NULL, 8),
(129, 'Redes y Telecomunicaciones', 'ingles', '¿Lees documentación técnica de equipos de red en inglés?', 'escala_1_5', NULL, 9),
(130, 'Redes y Telecomunicaciones', 'valores', '¿Cuál valor te representa mejor?', 'opcion_unica', '[\"Responsabilidad\",\"Precisión\",\"Trabajo en equipo\",\"Honestidad\",\"Compromiso\"]', 10),
(131, 'Ingeniería de Software', 'competencias_tecnicas', '¿Dominas alguno o varios lenguajes de programación OO (Java, C#, Python)?', 'escala_1_5', NULL, 1),
(132, 'Ingeniería de Software', 'competencias_tecnicas', '¿Tienes experiencia en diseño de bases de datos relacionales?', 'escala_1_5', NULL, 2),
(133, 'Ingeniería de Software', 'competencias_tecnicas', '¿Conoces metodologías ágiles (Scrum, Kanban)?', 'escala_1_5', NULL, 3),
(134, 'Ingeniería de Software', 'competencias_tecnicas', '¿Manejas control de versiones con Git?', 'escala_1_5', NULL, 4),
(135, 'Ingeniería de Software', 'competencias_tecnicas', '¿Has desarrollado APIs REST o servicios web?', 'escala_1_5', NULL, 5),
(136, 'Ingeniería de Software', 'competencias_tecnicas', '¿Conoces principios de arquitectura de software (MVC, microservicios)?', 'escala_1_5', NULL, 6),
(137, 'Ingeniería de Software', 'habilidades_blandas', '¿Cómo calificas tu capacidad para trabajar en equipo en proyectos de software?', 'escala_1_5', NULL, 7),
(138, 'Ingeniería de Software', 'habilidades_blandas', '¿Qué tan efectivo eres comunicando soluciones técnicas a clientes?', 'escala_1_5', NULL, 8),
(139, 'Ingeniería de Software', 'ingles', '¿Lees documentación técnica y tutoriales en inglés?', 'escala_1_5', NULL, 9),
(140, 'Ingeniería de Software', 'valores', '¿Cuál valor guía tu desarrollo profesional?', 'opcion_unica', '[\"Innovación\",\"Calidad\",\"Responsabilidad\",\"Trabajo en equipo\",\"Aprendizaje continuo\"]', 10),
(141, 'Electromecánica', 'competencias_tecnicas', '¿Qué nivel tienes en el diseño de sistemas electromecánicos asistido por computadora (CAD)?', 'escala_1_5', NULL, 11),
(142, 'Electromecánica', 'competencias_tecnicas', '¿Cómo calificas tu conocimiento en la selección de materiales para componentes mecánicos?', 'escala_1_5', NULL, 12),
(143, 'Electromecánica', 'competencias_tecnicas', '¿Qué dominio tienes de las normas de calidad ISO 9001 aplicadas a procesos electromecánicos?', 'escala_1_5', NULL, 13),
(144, 'Electromecánica', 'competencias_tecnicas', '¿Cuál es tu nivel en el diagnóstico de fallas en sistemas hidráulicos y neumáticos?', 'escala_1_5', NULL, 14),
(145, 'Electromecánica', 'competencias_tecnicas', '¿Cómo evalúas tu capacidad para elaborar planes de mantenimiento predictivo?', 'escala_1_5', NULL, 15),
(146, 'Electromecánica', 'competencias_tecnicas', '¿Qué experiencia tienes en la instalación de sistemas de control de motores eléctricos?', 'escala_1_5', NULL, 16),
(147, 'Electromecánica', 'habilidades_blandas', '¿Cómo calificas tu habilidad para coordinar equipos de trabajo multidisciplinarios?', 'escala_1_5', NULL, 17),
(148, 'Electromecánica', 'habilidades_blandas', '¿Qué nivel tienes en la redacción de informes técnicos de mantenimiento?', 'escala_1_5', NULL, 18),
(149, 'Electromecánica', 'ingles', '¿Cómo evalúas tu capacidad para interpretar manuales técnicos de equipos electromecánicos en inglés?', 'escala_1_5', NULL, 19),
(150, 'Electromecánica', 'valores', '¿Qué tan comprometido estás con la actualización continua en nuevas tecnologías electromecánicas?', 'escala_1_5', NULL, 20),
(151, 'Energías Renovables', 'competencias_tecnicas', '¿Qué nivel tienes en el diseño de sistemas fotovoltaicos conectados a red?', 'escala_1_5', NULL, 11),
(152, 'Energías Renovables', 'competencias_tecnicas', '¿Cómo calificas tu conocimiento en el dimensionamiento de bancos de baterías?', 'escala_1_5', NULL, 12),
(153, 'Energías Renovables', 'competencias_tecnicas', '¿Qué dominio tienes de la normativa peruana de generación distribuida?', 'escala_1_5', NULL, 13),
(154, 'Energías Renovables', 'competencias_tecnicas', '¿Cuál es tu nivel en el mantenimiento de paneles solares y sistemas de montaje?', 'escala_1_5', NULL, 14),
(155, 'Energías Renovables', 'competencias_tecnicas', '¿Cómo evalúas tu capacidad para realizar auditorías energéticas en instalaciones?', 'escala_1_5', NULL, 15),
(156, 'Energías Renovables', 'competencias_tecnicas', '¿Qué experiencia tienes en la instalación de sistemas eólicos de pequeña escala?', 'escala_1_5', NULL, 16),
(157, 'Energías Renovables', 'habilidades_blandas', '¿Cómo calificas tu habilidad para presentar propuestas técnicas a clientes?', 'escala_1_5', NULL, 17),
(158, 'Energías Renovables', 'habilidades_blandas', '¿Qué nivel tienes en la negociación con proveedores de equipos solares?', 'escala_1_5', NULL, 18),
(159, 'Energías Renovables', 'ingles', '¿Cómo evalúas tu capacidad para leer catálogos técnicos de equipos de energías renovables en inglés?', 'escala_1_5', NULL, 19),
(160, 'Energías Renovables', 'valores', '¿Qué tan comprometido estás con la promoción de prácticas sostenibles en tu entorno laboral?', 'escala_1_5', NULL, 20),
(161, 'Ingeniería de Software', 'competencias_tecnicas', '¿Qué nivel tienes en el uso de sistemas de control de versiones como Git?', 'escala_1_5', NULL, 11),
(162, 'Ingeniería de Software', 'competencias_tecnicas', '¿Cómo calificas tu conocimiento en metodologías ágiles (Scrum, Kanban)?', 'escala_1_5', NULL, 12),
(163, 'Ingeniería de Software', 'competencias_tecnicas', '¿Qué dominio tienes de frameworks de desarrollo backend (Laravel, Django, Spring)?', 'escala_1_5', NULL, 13),
(164, 'Ingeniería de Software', 'competencias_tecnicas', '¿Cuál es tu nivel en el diseño de APIs RESTful?', 'escala_1_5', NULL, 14),
(165, 'Ingeniería de Software', 'competencias_tecnicas', '¿Cómo evalúas tu capacidad para realizar pruebas unitarias y de integración?', 'escala_1_5', NULL, 15),
(166, 'Ingeniería de Software', 'competencias_tecnicas', '¿Qué experiencia tienes en el despliegue de aplicaciones en la nube (AWS, Azure)?', 'escala_1_5', NULL, 16),
(167, 'Ingeniería de Software', 'habilidades_blandas', '¿Cómo calificas tu habilidad para trabajar en equipos de desarrollo remotos?', 'escala_1_5', NULL, 17),
(168, 'Ingeniería de Software', 'habilidades_blandas', '¿Qué nivel tienes en la estimación de tiempos y esfuerzo de proyectos de software?', 'escala_1_5', NULL, 18),
(169, 'Ingeniería de Software', 'ingles', '¿Cómo evalúas tu capacidad para leer y redactar documentación técnica en inglés?', 'escala_1_5', NULL, 19),
(170, 'Ingeniería de Software', 'valores', '¿Qué tan comprometido estás con el aprendizaje continuo de nuevos lenguajes y tecnologías?', 'escala_1_5', NULL, 20),
(171, 'Instrumentación Industrial', 'competencias_tecnicas', '¿Qué nivel tienes en la configuración de transmisores de presión y temperatura?', 'escala_1_5', NULL, 11),
(172, 'Instrumentación Industrial', 'competencias_tecnicas', '¿Cómo calificas tu conocimiento en la calibración de caudalímetros?', 'escala_1_5', NULL, 12),
(173, 'Instrumentación Industrial', 'competencias_tecnicas', '¿Qué dominio tienes de los protocolos de comunicación industrial (HART, Profibus)?', 'escala_1_5', NULL, 13),
(174, 'Instrumentación Industrial', 'competencias_tecnicas', '¿Cuál es tu nivel en la selección de instrumentos para medición de nivel?', 'escala_1_5', NULL, 14),
(175, 'Instrumentación Industrial', 'competencias_tecnicas', '¿Cómo evalúas tu capacidad para elaborar hojas de datos de instrumentos?', 'escala_1_5', NULL, 15),
(176, 'Instrumentación Industrial', 'competencias_tecnicas', '¿Qué experiencia tienes en la instalación de sistemas SCADA?', 'escala_1_5', NULL, 16),
(177, 'Instrumentación Industrial', 'habilidades_blandas', '¿Cómo calificas tu habilidad para documentar procedimientos de calibración?', 'escala_1_5', NULL, 17),
(178, 'Instrumentación Industrial', 'habilidades_blandas', '¿Qué nivel tienes en la comunicación con proveedores de instrumentación?', 'escala_1_5', NULL, 18),
(179, 'Instrumentación Industrial', 'ingles', '¿Cómo evalúas tu capacidad para interpretar datasheets de instrumentos en inglés?', 'escala_1_5', NULL, 19),
(180, 'Instrumentación Industrial', 'valores', '¿Qué tan comprometido estás con la precisión y exactitud en las mediciones industriales?', 'escala_1_5', NULL, 20),
(181, 'Mecánica de Mantenimiento', 'competencias_tecnicas', '¿Qué nivel tienes en el diagnóstico de vibraciones en equipos rotativos?', 'escala_1_5', NULL, 11),
(182, 'Mecánica de Mantenimiento', 'competencias_tecnicas', '¿Cómo calificas tu conocimiento en la alineación de ejes con métodos de precisión?', 'escala_1_5', NULL, 12),
(183, 'Mecánica de Mantenimiento', 'competencias_tecnicas', '¿Qué dominio tienes de las técnicas de soldadura para mantenimiento?', 'escala_1_5', NULL, 13),
(184, 'Mecánica de Mantenimiento', 'competencias_tecnicas', '¿Cuál es tu nivel en la interpretación de planos mecánicos de ensamblaje?', 'escala_1_5', NULL, 14),
(185, 'Mecánica de Mantenimiento', 'competencias_tecnicas', '¿Cómo evalúas tu capacidad para elaborar programas de lubricación?', 'escala_1_5', NULL, 15),
(186, 'Mecánica de Mantenimiento', 'competencias_tecnicas', '¿Qué experiencia tienes en el mantenimiento de sistemas de transmisión por correas y cadenas?', 'escala_1_5', NULL, 16),
(187, 'Mecánica de Mantenimiento', 'habilidades_blandas', '¿Cómo calificas tu habilidad para liderar cuadrillas de mantenimiento?', 'escala_1_5', NULL, 17),
(188, 'Mecánica de Mantenimiento', 'habilidades_blandas', '¿Qué nivel tienes en la elaboración de reportes de fallas y soluciones?', 'escala_1_5', NULL, 18),
(189, 'Mecánica de Mantenimiento', 'ingles', '¿Cómo evalúas tu capacidad para leer manuales de mantenimiento de equipos en inglés?', 'escala_1_5', NULL, 19),
(190, 'Mecánica de Mantenimiento', 'valores', '¿Qué tan comprometido estás con la seguridad industrial en labores de mantenimiento?', 'escala_1_5', NULL, 20),
(191, 'Redes y Telecomunicaciones', 'competencias_tecnicas', '¿Qué nivel tienes en la configuración de routers y switches de capa 3?', 'escala_1_5', NULL, 11),
(192, 'Redes y Telecomunicaciones', 'competencias_tecnicas', '¿Cómo calificas tu conocimiento en la implementación de redes VLAN y enrutamiento?', 'escala_1_5', NULL, 12),
(193, 'Redes y Telecomunicaciones', 'competencias_tecnicas', '¿Qué dominio tienes de los protocolos de enrutamiento dinámico (OSPF, EIGRP)?', 'escala_1_5', NULL, 13),
(194, 'Redes y Telecomunicaciones', 'competencias_tecnicas', '¿Cuál es tu nivel en el diseño de cableado estructurado para edificios?', 'escala_1_5', NULL, 14),
(195, 'Redes y Telecomunicaciones', 'competencias_tecnicas', '¿Cómo evalúas tu capacidad para diagnosticar problemas de conectividad TCP/IP?', 'escala_1_5', NULL, 15),
(196, 'Redes y Telecomunicaciones', 'competencias_tecnicas', '¿Qué experiencia tienes en la implementación de redes WiFi empresariales?', 'escala_1_5', NULL, 16),
(197, 'Redes y Telecomunicaciones', 'habilidades_blandas', '¿Cómo calificas tu habilidad para explicar conceptos técnicos a usuarios no técnicos?', 'escala_1_5', NULL, 17),
(198, 'Redes y Telecomunicaciones', 'habilidades_blandas', '¿Qué nivel tienes en la elaboración de documentación de redes y diagramas?', 'escala_1_5', NULL, 18),
(199, 'Redes y Telecomunicaciones', 'ingles', '¿Cómo evalúas tu capacidad para leer documentación técnica de certificaciones CCNA en inglés?', 'escala_1_5', NULL, 19),
(200, 'Redes y Telecomunicaciones', 'valores', '¿Qué tan comprometido estás con la seguridad de la información en las redes que administras?', 'escala_1_5', NULL, 20),
(201, 'Refrigeración y Climatización', 'competencias_tecnicas', '¿Qué nivel tienes en el diseño de sistemas de aire acondicionado por conductos?', 'escala_1_5', NULL, 11),
(202, 'Refrigeración y Climatización', 'competencias_tecnicas', '¿Cómo calificas tu conocimiento en la selección de refrigerantes ecológicos?', 'escala_1_5', NULL, 12),
(203, 'Refrigeración y Climatización', 'competencias_tecnicas', '¿Qué dominio tienes de los ciclos de refrigeración por compresión y absorción?', 'escala_1_5', NULL, 13),
(204, 'Refrigeración y Climatización', 'competencias_tecnicas', '¿Cuál es tu nivel en el diagnóstico de fallas en compresores de refrigeración?', 'escala_1_5', NULL, 14),
(205, 'Refrigeración y Climatización', 'competencias_tecnicas', '¿Cómo evalúas tu capacidad para calcular cargas térmicas en edificaciones?', 'escala_1_5', NULL, 15),
(206, 'Refrigeración y Climatización', 'competencias_tecnicas', '¿Qué experiencia tienes en la instalación de sistemas VRV/VRF?', 'escala_1_5', NULL, 16),
(207, 'Refrigeración y Climatización', 'habilidades_blandas', '¿Cómo calificas tu habilidad para atender reclamos técnicos de clientes?', 'escala_1_5', NULL, 17),
(208, 'Refrigeración y Climatización', 'habilidades_blandas', '¿Qué nivel tienes en la elaboración de presupuestos de instalaciones?', 'escala_1_5', NULL, 18),
(209, 'Refrigeración y Climatización', 'ingles', '¿Cómo evalúas tu capacidad para interpretar diagramas de sistemas de refrigeración en inglés?', 'escala_1_5', NULL, 19),
(210, 'Refrigeración y Climatización', 'valores', '¿Qué tan comprometido estás con el manejo responsable de gases refrigerantes?', 'escala_1_5', NULL, 20),
(211, 'Soldadura Industrial', 'competencias_tecnicas', '¿Qué nivel tienes en la soldadura con proceso TIG en acero inoxidable?', 'escala_1_5', NULL, 11),
(212, 'Soldadura Industrial', 'competencias_tecnicas', '¿Cómo calificas tu conocimiento en la soldadura MIG/MAG en posición vertical?', 'escala_1_5', NULL, 12),
(213, 'Soldadura Industrial', 'competencias_tecnicas', '¿Qué dominio tienes de las normas AWS D1.1 para soldadura estructural?', 'escala_1_5', NULL, 13),
(214, 'Soldadura Industrial', 'competencias_tecnicas', '¿Cuál es tu nivel en la interpretación de símbolos de soldadura en planos?', 'escala_1_5', NULL, 14),
(215, 'Soldadura Industrial', 'competencias_tecnicas', '¿Cómo evalúas tu capacidad para realizar ensayos no destructivos básicos?', 'escala_1_5', NULL, 15),
(216, 'Soldadura Industrial', 'competencias_tecnicas', '¿Qué experiencia tienes en la soldadura de tuberías de presión?', 'escala_1_5', NULL, 16),
(217, 'Soldadura Industrial', 'habilidades_blandas', '¿Cómo calificas tu habilidad para supervisar equipos de soldadores?', 'escala_1_5', NULL, 17),
(218, 'Soldadura Industrial', 'habilidades_blandas', '¿Qué nivel tienes en la elaboración de procedimientos de soldadura (WPS)?', 'escala_1_5', NULL, 18),
(219, 'Soldadura Industrial', 'ingles', '¿Cómo evalúas tu capacidad para leer especificaciones técnicas de soldadura en inglés?', 'escala_1_5', NULL, 19),
(220, 'Soldadura Industrial', 'valores', '¿Qué tan comprometido estás con el uso correcto de equipos de protección personal en soldadura?', 'escala_1_5', NULL, 20);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `progreso_modulo`
--

CREATE TABLE `progreso_modulo` (
  `id_progreso` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `modulo` varchar(50) NOT NULL,
  `completado` tinyint(1) NOT NULL DEFAULT 0,
  `fecha_completado` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `progreso_modulo`
--

INSERT INTO `progreso_modulo` (`id_progreso`, `id_usuario`, `modulo`, `completado`, `fecha_completado`) VALUES
(1, 1, 'autodiagnostico', 1, '2026-05-29 15:19:54'),
(7, 1, 'propuesta_valor', 1, '2026-05-29 18:50:50'),
(8, 1, 'cv_perfil', 1, '2026-05-29 18:55:25'),
(9, 1, 'elevator_pitch', 1, '2026-05-29 19:02:11'),
(11, 1, 'metas_smart', 1, '2026-05-29 19:06:53'),
(12, 1, 'plan_carrera', 1, '2026-05-29 19:15:11'),
(13, 1, 'recursos', 1, '2026-05-29 19:15:15'),
(14, 3, 'autodiagnostico', 1, '2026-05-30 07:12:37');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `propuesta_valor`
--

CREATE TABLE `propuesta_valor` (
  `id_propuesta` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `fecha` datetime NOT NULL DEFAULT current_timestamp(),
  `proposito_profesional` text DEFAULT NULL,
  `vision_desarrollo` text DEFAULT NULL COMMENT 'Visi??n de desarrollo profesional',
  `ventaja_competitiva_1` varchar(200) DEFAULT NULL,
  `ventaja_competitiva_2` varchar(200) DEFAULT NULL,
  `ventaja_competitiva_3` varchar(200) DEFAULT NULL,
  `propuesta_valor_resumen` text DEFAULT NULL COMMENT 'Resumen de propuesta de valor',
  `publico_objetivo` varchar(200) DEFAULT NULL COMMENT 'Empresas/??reas target',
  `completado` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `propuesta_valor`
--

INSERT INTO `propuesta_valor` (`id_propuesta`, `id_usuario`, `fecha`, `proposito_profesional`, `vision_desarrollo`, `ventaja_competitiva_1`, `ventaja_competitiva_2`, `ventaja_competitiva_3`, `propuesta_valor_resumen`, `publico_objetivo`, `completado`) VALUES
(1, 1, '2026-05-29 18:50:50', 'Mi propósito como futuro Ingeniero de Software es diseñar, desarrollar e implementar soluciones tecnológicas innovadoras que contribuyan a resolver problemas reales y optimizar los procesos de las organizaciones. Busco aplicar mis conocimientos en programación, bases de datos, análisis y desarrollo de sistemas para crear software de calidad que genere valor a las empresas y a la sociedad, manteniendo siempre un compromiso con la mejora continua y el aprendizaje permanente.', 'Me visualizo como un profesional altamente capacitado en Ingeniería de Software, con experiencia en el desarrollo de sistemas y gestión de proyectos tecnológicos. Aspiro a especializarme en tecnologías emergentes, fortalecer mis habilidades técnicas y de liderazgo, participar en proyectos de gran impacto y asumir responsabilidades cada vez mayores dentro del sector tecnológico. Mi meta es convertirme en un referente profesional que contribuya al avance de la transformación digital y al desarrollo tecnológico de mi entorno.', 'Desarrollo de software y bases de datos', 'Aprendizaje continuo y adaptación tecnológica', 'Capacidad de análisis y resolución de problemas', 'Soy un futuro profesional de Ingeniería de Software comprometido con el desarrollo de soluciones tecnológicas innovadoras que contribuyan a la optimización de procesos y al crecimiento de las organizaciones. Mi propuesta de valor se basa en la capacidad de analizar necesidades, diseñar sistemas eficientes y desarrollar aplicaciones de calidad utilizando buenas prácticas de ingeniería de software. Me caracterizo por mi capacidad de aprendizaje continuo, adaptación a nuevas tecnologías y enfoque en la resolución de problemas. Busco generar valor mediante la implementación de soluciones tecnológicas que mejoren la productividad, la gestión de la información y la transformación digital de las empresas, manteniendo siempre altos estándares de responsabilidad, ética y compromiso profesional.', 'Empresas de desarrollo de software, empresas de tecnología e innovación, Áreas de sistemas, soporte y desarrollo de cualquier organización.', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `recursos_aprendizaje`
--

CREATE TABLE `recursos_aprendizaje` (
  `id_recurso` int(11) NOT NULL,
  `id_usuario` int(11) DEFAULT NULL COMMENT 'NULL = recurso global',
  `titulo` varchar(200) NOT NULL,
  `tipo` enum('curso','articulo','video','libro','webinar','herramienta') DEFAULT NULL,
  `categoria` enum('reskilling','upskilling','habilidades_blandas','ingles','certificacion','marca_personal') DEFAULT NULL,
  `url` varchar(500) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `completado` tinyint(1) DEFAULT 0,
  `fecha_registro` datetime NOT NULL DEFAULT current_timestamp(),
  `carrera` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `recursos_aprendizaje`
--

INSERT INTO `recursos_aprendizaje` (`id_recurso`, `id_usuario`, `titulo`, `tipo`, `categoria`, `url`, `descripcion`, `completado`, `fecha_registro`, `carrera`) VALUES
(11, NULL, 'Inglés Técnico Industrial', 'curso', 'ingles', 'https://www.coursera.org/learn/technical-english', 'Curso especializado en vocabulario técnico para industria', 0, '2026-05-29 08:22:56', NULL),
(12, NULL, 'Comunicación Efectiva Profesional', 'curso', 'habilidades_blandas', 'https://www.coursera.org/learn/effective-communication', 'Comunicación efectiva para el entorno profesional técnico', 0, '2026-05-29 08:22:56', NULL),
(13, NULL, 'Growth Mindset - Carol Dweck', 'video', 'habilidades_blandas', 'https://www.ted.com/talks/carol_dweck_the_power_of_believing_that_you_can_improve', 'Charla TED sobre la mentalidad de crecimiento', 1, '2026-05-29 08:22:56', NULL),
(14, NULL, 'Marca Personal para Técnicos', 'articulo', 'marca_personal', 'https://www.linkedin.com/advice/3/build-personal-brand-technician', 'Guía para construir tu marca personal como técnico profesional', 0, '2026-05-29 08:22:56', NULL),
(15, NULL, 'Preparación Entrevistas Técnicas', 'herramienta', 'marca_personal', 'https://www.interviewbit.com', 'Plataforma de preparación para entrevistas técnicas', 0, '2026-05-29 08:22:56', NULL),
(16, NULL, 'Power BI para Reportes Técnicos', 'curso', 'upskilling', 'https://www.coursera.org/learn/power-bi', 'Dashboard y reportes técnicos con Power BI', 0, '2026-05-29 08:22:56', NULL),
(17, NULL, 'LinkedIn Learning: Electricidad Industrial', 'curso', 'reskilling', 'https://www.linkedin.com/learning/electricidad-industrial', 'Curso completo de fundamentos de electricidad industrial', 0, '2026-05-29 08:22:56', 'Electricidad Industrial'),
(18, NULL, 'Certificación ISO 50001 - Gestión Energética', 'curso', 'certificacion', 'https://www.iso.org/standard/69426.html', 'Certificación internacional en gestión energética', 0, '2026-05-29 08:22:56', 'Electricidad Industrial'),
(19, NULL, 'Normas NFPA 70E - Seguridad Eléctrica', 'articulo', 'reskilling', 'https://www.nfpa.org/70E', 'Normas de seguridad eléctrica en entornos industriales', 0, '2026-05-29 08:22:56', 'Electricidad Industrial'),
(20, NULL, 'Cálculo de Conductores y Protecciones IEC', 'curso', 'upskilling', 'https://www.udemy.com/course/calculo-electrico', 'Dimensionamiento de conductores según norma IEC', 0, '2026-05-29 08:22:56', 'Electricidad Industrial'),
(21, NULL, 'Automatización con PLC - Nivel Básico', 'curso', 'upskilling', 'https://www.plcacademy.com', 'Programación de PLCs para automatización industrial', 0, '2026-05-29 08:22:56', 'Automatización Industrial'),
(22, NULL, 'TIA Portal - Siemens S7-1200/1500', 'curso', 'upskilling', 'https://www.siemens.com/training', 'Programación avanzada con TIA Portal de Siemens', 0, '2026-05-29 08:22:56', 'Automatización Industrial'),
(23, NULL, 'SCADA con WinCC - Supervisión Industrial', 'curso', 'reskilling', 'https://www.udemy.com/course/scada-wincc', 'Diseño e implementación de sistemas SCADA', 0, '2026-05-29 08:22:56', 'Automatización Industrial'),
(24, NULL, 'Redes Industriales Profibus/Profinet', 'articulo', 'upskilling', 'https://www.profibus.com/training', 'Configuración de redes industriales Profibus y Profinet', 0, '2026-05-29 08:22:56', 'Automatización Industrial'),
(25, NULL, 'Diseño de PCB con KiCad', 'curso', 'upskilling', 'https://www.udemy.com/course/kicad-pcb', 'Diseño profesional de circuitos impresos con KiCad', 0, '2026-05-29 08:22:56', 'Electrónica'),
(26, NULL, 'Microcontroladores Arduino y STM32', 'curso', 'reskilling', 'https://www.coursera.org/learn/arduino', 'Programación de microcontroladores para proyectos electrónicos', 0, '2026-05-29 08:22:56', 'Electrónica'),
(27, NULL, 'Electrónica de Potencia - Fundamentos', 'curso', 'upskilling', 'https://www.edx.org/course/power-electronics', 'Rectificadores, inversores y convertidores DC-DC', 0, '2026-05-29 08:22:56', 'Electrónica'),
(28, NULL, 'Proteus y Multisim - Simulación', 'curso', 'reskilling', 'https://www.udemy.com/course/proteus-simulation', 'Simulación de circuitos electrónicos con Proteus', 0, '2026-05-29 08:22:56', 'Electrónica'),
(29, NULL, 'Mantenimiento Industrial - Curso Completo', 'curso', 'reskilling', 'https://www.udemy.com/course/industrial-maintenance', 'Curso integral de mantenimiento industrial', 0, '2026-05-29 08:22:56', 'Mecánica de Mantenimiento'),
(30, NULL, 'Mantenimiento Predictivo - Vibraciones', 'curso', 'upskilling', 'https://www.udemy.com/course/predictive-maintenance', 'Análisis de vibraciones y termografía industrial', 0, '2026-05-29 08:22:56', 'Mecánica de Mantenimiento'),
(31, NULL, 'RCM - Mantenimiento Centrado en Confiabilidad', 'articulo', 'upskilling', 'https://www.reliabilityweb.com/rcm', 'Implementación de planes RCM en planta industrial', 0, '2026-05-29 08:22:56', 'Mecánica de Mantenimiento'),
(32, NULL, 'Lubricación Industrial y Análisis de Aceites', 'curso', 'reskilling', 'https://www.machinerylubrication.com', 'Técnicas de lubricación y análisis de aceites industriales', 0, '2026-05-29 08:22:56', 'Mecánica de Mantenimiento'),
(33, NULL, 'Variadores de Frecuencia - Configuración', 'curso', 'upskilling', 'https://www.udemy.com/course/variadores-frecuencia', 'Configuración y mantenimiento de variadores de velocidad', 0, '2026-05-29 08:22:56', 'Electromecánica'),
(34, NULL, 'Sistemas Electrohidráulicos y Neumáticos', 'curso', 'reskilling', 'https://www.festo.com/training', 'Mantenimiento de sistemas hidráulicos y neumáticos', 0, '2026-05-29 08:22:56', 'Electromecánica'),
(35, NULL, 'Grupos Electrógenos - Operación y Mantenimiento', 'articulo', 'reskilling', 'https://www.cummins.com/training', 'Operación y mantenimiento de grupos electrógenos', 0, '2026-05-29 08:22:56', 'Electromecánica'),
(36, NULL, 'Calibración de Instrumentos ISA', 'curso', 'upskilling', 'https://www.isa.org/training', 'Calibración según normas ISA-5.1 e ISA-88', 0, '2026-05-29 08:22:56', 'Instrumentación Industrial'),
(37, NULL, 'Transmisores HART y Fieldbus', 'curso', 'reskilling', 'https://www.emerson.com/training', 'Configuración de transmisores inteligentes HART', 0, '2026-05-29 08:22:56', 'Instrumentación Industrial'),
(38, NULL, 'Control PID - Sintonización Avanzada', 'curso', 'upskilling', 'https://www.udemy.com/course/pid-control', 'Sintonización de controladores PID en procesos industriales', 0, '2026-05-29 08:22:56', 'Instrumentación Industrial'),
(39, NULL, 'Sistemas Solares Fotovoltaicos - PVsyst', 'curso', 'upskilling', 'https://www.pvsyst.com/training', 'Diseño y simulación de sistemas solares con PVsyst', 0, '2026-05-29 08:22:56', 'Energías Renovables'),
(40, NULL, 'Normativa Peruana Generación Distribuida', 'articulo', 'reskilling', 'https://www.minem.gob.pe', 'R.M. N° 012-2024 y normativa de generación distribuida en Perú', 0, '2026-05-29 08:22:56', 'Energías Renovables'),
(41, NULL, 'Dimensionamiento de Baterías y Respaldo', 'curso', 'upskilling', 'https://www.udemy.com/course/solar-battery', 'Cálculo y dimensionamiento de bancos de baterías solares', 0, '2026-05-29 08:22:56', 'Energías Renovables'),
(42, NULL, 'Soldadura MIG/MAG y TIG - Técnicas Avanzadas', 'curso', 'upskilling', 'https://www.lincolnelectric.com/training', 'Técnicas avanzadas de soldadura MIG/MAG y TIG', 0, '2026-05-29 08:22:56', 'Soldadura Industrial'),
(43, NULL, 'Normas AWS D1.1 - Soldadura Estructural', 'articulo', 'certificacion', 'https://www.aws.org/standards', 'Normas AWS para soldadura estructural y calificación', 0, '2026-05-29 08:22:56', 'Soldadura Industrial'),
(44, NULL, 'Ensayos No Destructivos - Líquidos Penetrantes', 'curso', 'reskilling', 'https://www.asnt.org/training', 'Técnicas de END: líquidos penetrantes y ultrasonido', 0, '2026-05-29 08:22:56', 'Soldadura Industrial'),
(45, NULL, 'HVAC - Diagnóstico de Fallas', 'curso', 'reskilling', 'https://www.udemy.com/course/hvac-troubleshooting', 'Diagnóstico y reparación de sistemas HVAC', 0, '2026-05-29 08:22:56', 'Refrigeración y Climatización'),
(46, NULL, 'Refrigerantes Ecológicos R-32 y R-290', 'articulo', 'upskilling', 'https://www.ashrae.org/training', 'Manejo seguro de refrigerantes ecológicos según ASHRAE 34', 0, '2026-05-29 08:22:56', 'Refrigeración y Climatización'),
(47, NULL, 'Cálculo de Cargas Térmicas', 'curso', 'upskilling', 'https://www.udemy.com/course/thermal-load', 'Balanceo de cargas térmicas y dimensionamiento de equipos', 0, '2026-05-29 08:22:56', 'Refrigeración y Climatización'),
(48, NULL, 'Cisco CCNA - Redes LAN/WAN', 'curso', 'certificacion', 'https://www.cisco.com/c/en/us/training-events/training-certifications/certifications/associate/ccna.html', 'Certificación CCNA para redes Cisco', 0, '2026-05-29 08:22:56', 'Redes y Telecomunicaciones'),
(49, NULL, 'Fibra Óptica - Fusiones y OTDR', 'curso', 'reskilling', 'https://www.udemy.com/course/fiber-optic', 'Instalación y certificación de fibra óptica', 0, '2026-05-29 08:22:56', 'Redes y Telecomunicaciones'),
(50, NULL, 'Cableado Estructurado TIA/EIA-568', 'articulo', 'upskilling', 'https://www.bicsi.org/training', 'Normativa de cableado estructurado TIA/EIA-568', 0, '2026-05-29 08:22:56', 'Redes y Telecomunicaciones'),
(51, NULL, 'Programación Orientada a Objetos - Java/Python', 'curso', 'reskilling', 'https://www.coursera.org/learn/object-oriented-java', 'Fundamentos de POO con Java y Python para desarrollo profesional', 0, '2026-05-29 08:27:55', 'Ingeniería de Software'),
(52, NULL, 'Git y GitHub - Control de Versiones', 'curso', 'reskilling', 'https://www.udemy.com/course/git-github', 'Control de versiones con Git y colaboración en GitHub', 0, '2026-05-29 08:27:55', 'Ingeniería de Software'),
(53, NULL, 'Diseño de APIs REST con Node.js', 'curso', 'upskilling', 'https://www.udemy.com/course/nodejs-api-rest', 'Desarrollo de APIs RESTful con Node.js y Express', 0, '2026-05-29 08:27:55', 'Ingeniería de Software'),
(54, NULL, 'Bases de Datos SQL y NoSQL', 'curso', 'upskilling', 'https://www.coursera.org/learn/sql-for-data-science', 'Diseño y consultas en bases de datos relacionales y NoSQL', 0, '2026-05-29 08:27:55', 'Ingeniería de Software'),
(55, NULL, 'Scrum y Metodologías Ágiles', 'curso', 'habilidades_blandas', 'https://www.scrum.org/resources/scrum-guide', 'Certificación y práctica de Scrum para equipos de desarrollo', 0, '2026-05-29 08:27:55', 'Ingeniería de Software'),
(56, NULL, 'Arquitectura de Microservicios', 'curso', 'upskilling', 'https://www.udemy.com/course/microservices-architecture', 'Diseño e implementación de arquitecturas de microservicios', 0, '2026-05-29 08:27:55', 'Ingeniería de Software'),
(57, NULL, 'AWS Cloud Practitioner', 'curso', 'certificacion', 'https://aws.amazon.com/certification/certified-cloud-practitioner/', 'Certificación AWS para fundamentos de computación en la nube', 0, '2026-05-29 08:27:55', 'Ingeniería de Software'),
(58, NULL, 'Clean Code - Robert C. Martin', 'libro', 'upskilling', 'https://www.amazon.com/Clean-Code-Handbook-Software-Craftsmanship/dp/0132350882', 'Principios de código limpio y buenas prácticas de programación', 0, '2026-05-29 08:27:55', 'Ingeniería de Software');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `respuestas_autodiagnostico`
--

CREATE TABLE `respuestas_autodiagnostico` (
  `id_respuesta` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `id_pregunta` int(11) NOT NULL,
  `respuesta` text DEFAULT NULL,
  `fecha` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `respuestas_autodiagnostico`
--

INSERT INTO `respuestas_autodiagnostico` (`id_respuesta`, `id_usuario`, `id_pregunta`, `respuesta`, `fecha`) VALUES
(1, 1, 131, '3', '2026-05-29 15:19:54'),
(2, 1, 132, '3', '2026-05-29 15:19:54'),
(3, 1, 133, '3', '2026-05-29 15:19:54'),
(4, 1, 134, '3', '2026-05-29 15:19:54'),
(5, 1, 135, '3', '2026-05-29 15:19:54'),
(6, 1, 136, '3', '2026-05-29 15:19:54'),
(7, 1, 137, '4', '2026-05-29 15:19:54'),
(8, 1, 138, '3', '2026-05-29 15:19:54'),
(9, 1, 139, '2', '2026-05-29 15:19:54'),
(10, 1, 140, 'Responsabilidad', '2026-05-29 15:19:54'),
(81, 1, 161, '3', '2026-05-29 15:19:54'),
(82, 1, 162, '3', '2026-05-29 15:19:54'),
(83, 1, 163, '2', '2026-05-29 15:19:54'),
(84, 1, 164, '4', '2026-05-29 15:19:54'),
(85, 1, 165, '3', '2026-05-29 15:19:54'),
(86, 1, 166, '1', '2026-05-29 15:19:54'),
(87, 1, 167, '4', '2026-05-29 15:19:54'),
(88, 1, 168, '4', '2026-05-29 15:19:54'),
(89, 1, 169, '3', '2026-05-29 15:19:54'),
(90, 1, 170, '5', '2026-05-29 15:19:54'),
(171, 3, 1, '', '2026-05-30 07:12:37'),
(172, 3, 2, '', '2026-05-30 07:12:37'),
(173, 3, 3, '', '2026-05-30 07:12:37'),
(174, 3, 4, '', '2026-05-30 07:12:37'),
(175, 3, 5, '', '2026-05-30 07:12:37'),
(176, 3, 6, '', '2026-05-30 07:12:37'),
(177, 3, 13, '', '2026-05-30 07:12:37'),
(178, 3, 14, '', '2026-05-30 07:12:37'),
(179, 3, 17, '', '2026-05-30 07:12:37'),
(180, 3, 19, '', '2026-05-30 07:12:37'),
(181, 3, 7, '', '2026-05-30 07:12:37'),
(182, 3, 8, '', '2026-05-30 07:12:37'),
(183, 3, 9, '', '2026-05-30 07:12:37'),
(184, 3, 10, '', '2026-05-30 07:12:37'),
(185, 3, 11, '', '2026-05-30 07:12:37'),
(186, 3, 12, '', '2026-05-30 07:12:37'),
(187, 3, 15, '', '2026-05-30 07:12:37'),
(188, 3, 16, '', '2026-05-30 07:12:37'),
(189, 3, 18, '', '2026-05-30 07:12:37'),
(190, 3, 20, '', '2026-05-30 07:12:37');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nombre_completo` varchar(150) NOT NULL,
  `email` varchar(100) NOT NULL,
  `clave` varchar(255) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `especialidad` varchar(100) DEFAULT NULL COMMENT 'Especialidad t??cnica',
  `institucion` varchar(150) DEFAULT NULL COMMENT 'Instituci??n educativa',
  `foto_perfil` varchar(255) DEFAULT NULL,
  `estado` tinyint(4) NOT NULL DEFAULT 1,
  `fecha_registro` datetime NOT NULL DEFAULT current_timestamp(),
  `ultimo_acceso` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombre_completo`, `email`, `clave`, `telefono`, `especialidad`, `institucion`, `foto_perfil`, `estado`, `fecha_registro`, `ultimo_acceso`) VALUES
(1, 'Adrian Romero Mendoza', 'adrianlex489@gmail.com', '$2y$10$C7koHMNgDnVMe5XdT.N8u.7rliJDcsYRFSJNIrBvPWfXlH4Gcg.3a', '939683782', 'Ingeniería de Software', 'SENATI', NULL, 1, '2026-05-29 07:35:50', '2026-05-30 07:23:59'),
(3, 'Mateo Culqui Perez', 'mateoculquiperez@gmail.com', '$2y$10$AvteUCAGbirtc4VqJZEEPOQPDIr2SXEiN.8cbd/toNYGGWJ679jfG', '939683782', 'Electricidad Industrial', 'SENATI', NULL, 1, '2026-05-30 07:11:06', '2026-05-30 07:15:08'),
(4, 'Adrian Romero', 'adrianromero01062006@gmail.com', '$2y$10$Ga5WmDCq35y/wvaJB72ws.ZAMYet9f3p10mc4jBtoOddGI6GrYvMO', '939683782', 'Mecánica de Mantenimiento', 'SENATI', NULL, 1, '2026-05-30 07:21:10', '2026-05-30 07:23:24');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `autodiagnostico`
--
ALTER TABLE `autodiagnostico`
  ADD PRIMARY KEY (`id_autodiagnostico`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `cv_perfil`
--
ALTER TABLE `cv_perfil`
  ADD PRIMARY KEY (`id_cv`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `elevator_pitch`
--
ALTER TABLE `elevator_pitch`
  ADD PRIMARY KEY (`id_pitch`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `metas_smart`
--
ALTER TABLE `metas_smart`
  ADD PRIMARY KEY (`id_meta`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `password_reset_codes`
--
ALTER TABLE `password_reset_codes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_email_code` (`email`,`codigo`);

--
-- Indices de la tabla `plan_carrera`
--
ALTER TABLE `plan_carrera`
  ADD PRIMARY KEY (`id_plan`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `preguntas_autodiagnostico`
--
ALTER TABLE `preguntas_autodiagnostico`
  ADD PRIMARY KEY (`id_pregunta`),
  ADD KEY `carrera` (`carrera`);

--
-- Indices de la tabla `progreso_modulo`
--
ALTER TABLE `progreso_modulo`
  ADD PRIMARY KEY (`id_progreso`),
  ADD UNIQUE KEY `uk_usuario_modulo` (`id_usuario`,`modulo`);

--
-- Indices de la tabla `propuesta_valor`
--
ALTER TABLE `propuesta_valor`
  ADD PRIMARY KEY (`id_propuesta`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `recursos_aprendizaje`
--
ALTER TABLE `recursos_aprendizaje`
  ADD PRIMARY KEY (`id_recurso`);

--
-- Indices de la tabla `respuestas_autodiagnostico`
--
ALTER TABLE `respuestas_autodiagnostico`
  ADD PRIMARY KEY (`id_respuesta`),
  ADD UNIQUE KEY `uk_usuario_pregunta` (`id_usuario`,`id_pregunta`),
  ADD KEY `fk_respuesta_pregunta` (`id_pregunta`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `idx_email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `autodiagnostico`
--
ALTER TABLE `autodiagnostico`
  MODIFY `id_autodiagnostico` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `cv_perfil`
--
ALTER TABLE `cv_perfil`
  MODIFY `id_cv` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `elevator_pitch`
--
ALTER TABLE `elevator_pitch`
  MODIFY `id_pitch` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `metas_smart`
--
ALTER TABLE `metas_smart`
  MODIFY `id_meta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `password_reset_codes`
--
ALTER TABLE `password_reset_codes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `plan_carrera`
--
ALTER TABLE `plan_carrera`
  MODIFY `id_plan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `preguntas_autodiagnostico`
--
ALTER TABLE `preguntas_autodiagnostico`
  MODIFY `id_pregunta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=221;

--
-- AUTO_INCREMENT de la tabla `progreso_modulo`
--
ALTER TABLE `progreso_modulo`
  MODIFY `id_progreso` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `propuesta_valor`
--
ALTER TABLE `propuesta_valor`
  MODIFY `id_propuesta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `recursos_aprendizaje`
--
ALTER TABLE `recursos_aprendizaje`
  MODIFY `id_recurso` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT de la tabla `respuestas_autodiagnostico`
--
ALTER TABLE `respuestas_autodiagnostico`
  MODIFY `id_respuesta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=211;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `autodiagnostico`
--
ALTER TABLE `autodiagnostico`
  ADD CONSTRAINT `fk_autodiagnostico_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE;

--
-- Filtros para la tabla `cv_perfil`
--
ALTER TABLE `cv_perfil`
  ADD CONSTRAINT `fk_cv_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE;

--
-- Filtros para la tabla `elevator_pitch`
--
ALTER TABLE `elevator_pitch`
  ADD CONSTRAINT `fk_pitch_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE;

--
-- Filtros para la tabla `metas_smart`
--
ALTER TABLE `metas_smart`
  ADD CONSTRAINT `fk_metas_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE;

--
-- Filtros para la tabla `plan_carrera`
--
ALTER TABLE `plan_carrera`
  ADD CONSTRAINT `fk_plan_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE;

--
-- Filtros para la tabla `progreso_modulo`
--
ALTER TABLE `progreso_modulo`
  ADD CONSTRAINT `fk_progreso_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE;

--
-- Filtros para la tabla `propuesta_valor`
--
ALTER TABLE `propuesta_valor`
  ADD CONSTRAINT `fk_propuesta_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE;

--
-- Filtros para la tabla `respuestas_autodiagnostico`
--
ALTER TABLE `respuestas_autodiagnostico`
  ADD CONSTRAINT `fk_respuesta_pregunta` FOREIGN KEY (`id_pregunta`) REFERENCES `preguntas_autodiagnostico` (`id_pregunta`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_respuesta_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
