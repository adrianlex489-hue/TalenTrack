-- ============================================================
-- Script de corrección: encoding + carrera en recursos
-- Ejecutar una sola vez en phpMyAdmin o consola MySQL
-- ============================================================

SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

-- 1. Agregar columna carrera a recursos_aprendizaje (si no existe)
ALTER TABLE `recursos_aprendizaje`
  ADD COLUMN IF NOT EXISTS `carrera` VARCHAR(100) DEFAULT NULL COMMENT 'NULL = aplica a todas las carreras';

-- 2. Limpiar recursos con encoding roto y reinsertarlos correctamente
DELETE FROM `recursos_aprendizaje` WHERE id_recurso <= 10;

-- 3. Insertar recursos globales (aplican a todas las carreras)
INSERT INTO `recursos_aprendizaje` (id_recurso, id_usuario, titulo, tipo, categoria, url, descripcion, completado, carrera) VALUES
(1, NULL, 'Inglés Técnico Industrial', 'curso', 'ingles', 'https://www.coursera.org/learn/technical-english', 'Curso especializado en vocabulario técnico para industria', 0, NULL),
(2, NULL, 'Comunicación Efectiva Profesional', 'curso', 'habilidades_blandas', 'https://www.coursera.org/learn/effective-communication', 'Comunicación efectiva para el entorno profesional técnico', 0, NULL),
(3, NULL, 'Growth Mindset - Carol Dweck', 'video', 'habilidades_blandas', 'https://www.ted.com/talks/carol_dweck_the_power_of_believing_that_you_can_improve', 'Charla TED sobre la mentalidad de crecimiento', 0, NULL),
(4, NULL, 'Marca Personal para Técnicos', 'articulo', 'marca_personal', 'https://www.linkedin.com/advice/3/build-personal-brand-technician', 'Guía para construir tu marca personal como técnico profesional', 0, NULL),
(5, NULL, 'Preparación Entrevistas Técnicas', 'herramienta', 'marca_personal', 'https://www.interviewbit.com', 'Plataforma de preparación para entrevistas técnicas', 0, NULL),
(6, NULL, 'Power BI para Reportes Técnicos', 'curso', 'upskilling', 'https://www.coursera.org/learn/power-bi', 'Dashboard y reportes técnicos con Power BI', 0, NULL);

-- 4. Recursos por carrera: Electricidad Industrial
INSERT INTO `recursos_aprendizaje` (id_usuario, titulo, tipo, categoria, url, descripcion, completado, carrera) VALUES
(NULL, 'LinkedIn Learning: Electricidad Industrial', 'curso', 'reskilling', 'https://www.linkedin.com/learning/electricidad-industrial', 'Curso completo de fundamentos de electricidad industrial', 0, 'Electricidad Industrial'),
(NULL, 'Certificación ISO 50001 - Gestión Energética', 'curso', 'certificacion', 'https://www.iso.org/standard/69426.html', 'Certificación internacional en gestión energética', 0, 'Electricidad Industrial'),
(NULL, 'Normas NFPA 70E - Seguridad Eléctrica', 'articulo', 'reskilling', 'https://www.nfpa.org/70E', 'Normas de seguridad eléctrica en entornos industriales', 0, 'Electricidad Industrial'),
(NULL, 'Cálculo de Conductores y Protecciones IEC', 'curso', 'upskilling', 'https://www.udemy.com/course/calculo-electrico', 'Dimensionamiento de conductores según norma IEC', 0, 'Electricidad Industrial');

-- 5. Recursos por carrera: Automatización Industrial
INSERT INTO `recursos_aprendizaje` (id_usuario, titulo, tipo, categoria, url, descripcion, completado, carrera) VALUES
(NULL, 'Automatización con PLC - Nivel Básico', 'curso', 'upskilling', 'https://www.plcacademy.com', 'Programación de PLCs para automatización industrial', 0, 'Automatización Industrial'),
(NULL, 'TIA Portal - Siemens S7-1200/1500', 'curso', 'upskilling', 'https://www.siemens.com/training', 'Programación avanzada con TIA Portal de Siemens', 0, 'Automatización Industrial'),
(NULL, 'SCADA con WinCC - Supervisión Industrial', 'curso', 'reskilling', 'https://www.udemy.com/course/scada-wincc', 'Diseño e implementación de sistemas SCADA', 0, 'Automatización Industrial'),
(NULL, 'Redes Industriales Profibus/Profinet', 'articulo', 'upskilling', 'https://www.profibus.com/training', 'Configuración de redes industriales Profibus y Profinet', 0, 'Automatización Industrial');

-- 6. Recursos por carrera: Electrónica
INSERT INTO `recursos_aprendizaje` (id_usuario, titulo, tipo, categoria, url, descripcion, completado, carrera) VALUES
(NULL, 'Diseño de PCB con KiCad', 'curso', 'upskilling', 'https://www.udemy.com/course/kicad-pcb', 'Diseño profesional de circuitos impresos con KiCad', 0, 'Electrónica'),
(NULL, 'Microcontroladores Arduino y STM32', 'curso', 'reskilling', 'https://www.coursera.org/learn/arduino', 'Programación de microcontroladores para proyectos electrónicos', 0, 'Electrónica'),
(NULL, 'Electrónica de Potencia - Fundamentos', 'curso', 'upskilling', 'https://www.edx.org/course/power-electronics', 'Rectificadores, inversores y convertidores DC-DC', 0, 'Electrónica'),
(NULL, 'Proteus y Multisim - Simulación', 'curso', 'reskilling', 'https://www.udemy.com/course/proteus-simulation', 'Simulación de circuitos electrónicos con Proteus', 0, 'Electrónica');

-- 7. Recursos por carrera: Mecánica de Mantenimiento
INSERT INTO `recursos_aprendizaje` (id_usuario, titulo, tipo, categoria, url, descripcion, completado, carrera) VALUES
(NULL, 'Mantenimiento Industrial - Curso Completo', 'curso', 'reskilling', 'https://www.udemy.com/course/industrial-maintenance', 'Curso integral de mantenimiento industrial', 0, 'Mecánica de Mantenimiento'),
(NULL, 'Mantenimiento Predictivo - Vibraciones', 'curso', 'upskilling', 'https://www.udemy.com/course/predictive-maintenance', 'Análisis de vibraciones y termografía industrial', 0, 'Mecánica de Mantenimiento'),
(NULL, 'RCM - Mantenimiento Centrado en Confiabilidad', 'articulo', 'upskilling', 'https://www.reliabilityweb.com/rcm', 'Implementación de planes RCM en planta industrial', 0, 'Mecánica de Mantenimiento'),
(NULL, 'Lubricación Industrial y Análisis de Aceites', 'curso', 'reskilling', 'https://www.machinerylubrication.com', 'Técnicas de lubricación y análisis de aceites industriales', 0, 'Mecánica de Mantenimiento');

-- 8. Recursos por carrera: Electromecánica
INSERT INTO `recursos_aprendizaje` (id_usuario, titulo, tipo, categoria, url, descripcion, completado, carrera) VALUES
(NULL, 'Variadores de Frecuencia - Configuración', 'curso', 'upskilling', 'https://www.udemy.com/course/variadores-frecuencia', 'Configuración y mantenimiento de variadores de velocidad', 0, 'Electromecánica'),
(NULL, 'Sistemas Electrohidráulicos y Neumáticos', 'curso', 'reskilling', 'https://www.festo.com/training', 'Mantenimiento de sistemas hidráulicos y neumáticos', 0, 'Electromecánica'),
(NULL, 'Grupos Electrógenos - Operación y Mantenimiento', 'articulo', 'reskilling', 'https://www.cummins.com/training', 'Operación y mantenimiento de grupos electrógenos', 0, 'Electromecánica');

-- 9. Recursos por carrera: Instrumentación Industrial
INSERT INTO `recursos_aprendizaje` (id_usuario, titulo, tipo, categoria, url, descripcion, completado, carrera) VALUES
(NULL, 'Calibración de Instrumentos ISA', 'curso', 'upskilling', 'https://www.isa.org/training', 'Calibración según normas ISA-5.1 e ISA-88', 0, 'Instrumentación Industrial'),
(NULL, 'Transmisores HART y Fieldbus', 'curso', 'reskilling', 'https://www.emerson.com/training', 'Configuración de transmisores inteligentes HART', 0, 'Instrumentación Industrial'),
(NULL, 'Control PID - Sintonización Avanzada', 'curso', 'upskilling', 'https://www.udemy.com/course/pid-control', 'Sintonización de controladores PID en procesos industriales', 0, 'Instrumentación Industrial');

-- 10. Recursos por carrera: Energías Renovables
INSERT INTO `recursos_aprendizaje` (id_usuario, titulo, tipo, categoria, url, descripcion, completado, carrera) VALUES
(NULL, 'Sistemas Solares Fotovoltaicos - PVsyst', 'curso', 'upskilling', 'https://www.pvsyst.com/training', 'Diseño y simulación de sistemas solares con PVsyst', 0, 'Energías Renovables'),
(NULL, 'Normativa Peruana Generación Distribuida', 'articulo', 'reskilling', 'https://www.minem.gob.pe', 'R.M. N° 012-2024 y normativa de generación distribuida en Perú', 0, 'Energías Renovables'),
(NULL, 'Dimensionamiento de Baterías y Respaldo', 'curso', 'upskilling', 'https://www.udemy.com/course/solar-battery', 'Cálculo y dimensionamiento de bancos de baterías solares', 0, 'Energías Renovables');

-- 11. Recursos por carrera: Soldadura Industrial
INSERT INTO `recursos_aprendizaje` (id_usuario, titulo, tipo, categoria, url, descripcion, completado, carrera) VALUES
(NULL, 'Soldadura MIG/MAG y TIG - Técnicas Avanzadas', 'curso', 'upskilling', 'https://www.lincolnelectric.com/training', 'Técnicas avanzadas de soldadura MIG/MAG y TIG', 0, 'Soldadura Industrial'),
(NULL, 'Normas AWS D1.1 - Soldadura Estructural', 'articulo', 'certificacion', 'https://www.aws.org/standards', 'Normas AWS para soldadura estructural y calificación', 0, 'Soldadura Industrial'),
(NULL, 'Ensayos No Destructivos - Líquidos Penetrantes', 'curso', 'reskilling', 'https://www.asnt.org/training', 'Técnicas de END: líquidos penetrantes y ultrasonido', 0, 'Soldadura Industrial');

-- 12. Recursos por carrera: Refrigeración y Climatización
INSERT INTO `recursos_aprendizaje` (id_usuario, titulo, tipo, categoria, url, descripcion, completado, carrera) VALUES
(NULL, 'HVAC - Diagnóstico de Fallas', 'curso', 'reskilling', 'https://www.udemy.com/course/hvac-troubleshooting', 'Diagnóstico y reparación de sistemas HVAC', 0, 'Refrigeración y Climatización'),
(NULL, 'Refrigerantes Ecológicos R-32 y R-290', 'articulo', 'upskilling', 'https://www.ashrae.org/training', 'Manejo seguro de refrigerantes ecológicos según ASHRAE 34', 0, 'Refrigeración y Climatización'),
(NULL, 'Cálculo de Cargas Térmicas', 'curso', 'upskilling', 'https://www.udemy.com/course/thermal-load', 'Balanceo de cargas térmicas y dimensionamiento de equipos', 0, 'Refrigeración y Climatización');

-- 13. Recursos por carrera: Redes y Telecomunicaciones
INSERT INTO `recursos_aprendizaje` (id_usuario, titulo, tipo, categoria, url, descripcion, completado, carrera) VALUES
(NULL, 'Cisco CCNA - Redes LAN/WAN', 'curso', 'certificacion', 'https://www.cisco.com/c/en/us/training-events/training-certifications/certifications/associate/ccna.html', 'Certificación CCNA para redes Cisco', 0, 'Redes y Telecomunicaciones'),
(NULL, 'Fibra Óptica - Fusiones y OTDR', 'curso', 'reskilling', 'https://www.udemy.com/course/fiber-optic', 'Instalación y certificación de fibra óptica', 0, 'Redes y Telecomunicaciones'),
(NULL, 'Cableado Estructurado TIA/EIA-568', 'articulo', 'upskilling', 'https://www.bicsi.org/training', 'Normativa de cableado estructurado TIA/EIA-568', 0, 'Redes y Telecomunicaciones');
