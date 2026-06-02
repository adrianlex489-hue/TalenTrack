<?php
require_once __DIR__ . '/database.php';
$pdo->exec("SET NAMES utf8mb4");

// Limpiar preguntas con encoding roto
$pdo->exec("DELETE FROM preguntas_autodiagnostico");
$pdo->exec("ALTER TABLE preguntas_autodiagnostico AUTO_INCREMENT = 1");

$stmt = $pdo->prepare("INSERT INTO preguntas_autodiagnostico (carrera, categoria, pregunta, tipo_respuesta, opciones, orden) VALUES (?, ?, ?, ?, ?, ?)");

$preguntas = [
// ── Electricidad Industrial ──────────────────────────────────────────────────
['Electricidad Industrial','competencias_tecnicas','¿Cómo calificas tu conocimiento en interpretación de planos eléctricos industriales?','escala_1_5',null,1],
['Electricidad Industrial','competencias_tecnicas','¿Qué experiencia tienes en mantenimiento de tableros eléctricos de media tensión?','escala_1_5',null,2],
['Electricidad Industrial','competencias_tecnicas','¿Dominas el cálculo de conductores y protecciones eléctricas según norma IEC?','escala_1_5',null,3],
['Electricidad Industrial','competencias_tecnicas','¿Has trabajado con sistemas de puesta a tierra y pararrayos?','escala_1_5',null,4],
['Electricidad Industrial','competencias_tecnicas','¿Cuál es tu nivel en diagnóstico de fallas en motores eléctricos trifásicos?','escala_1_5',null,5],
['Electricidad Industrial','competencias_tecnicas','¿Conoces las normas de seguridad eléctrica (NFPA 70E, IEC 60364)?','escala_1_5',null,6],
['Electricidad Industrial','competencias_tecnicas','¿Calculas la sección de conductores según caída de tensión y corriente?','escala_1_5',null,11],
['Electricidad Industrial','competencias_tecnicas','¿Conoces esquemas de conexión de transformadores trifásicos (delta-estrella)?','escala_1_5',null,12],
['Electricidad Industrial','competencias_tecnicas','¿Interpretas diagramas unifilares de instalaciones eléctricas?','escala_1_5',null,13],
['Electricidad Industrial','competencias_tecnicas','¿Manejas normativa de puesta a tierra y sistemas de protección?','escala_1_5',null,14],
['Electricidad Industrial','competencias_tecnicas','¿Realizas balance de cargas en tableros eléctricos?','escala_1_5',null,15],
['Electricidad Industrial','competencias_tecnicas','¿Seleccionas protecciones termomagnéticas según criterios técnicos?','escala_1_5',null,16],
['Electricidad Industrial','habilidades_blandas','¿Cómo evalúas tu capacidad para coordinar trabajos en equipo en mantenimiento?','escala_1_5',null,7],
['Electricidad Industrial','habilidades_blandas','¿Qué tan efectivo eres al comunicar hallazgos técnicos a supervisores?','escala_1_5',null,8],
['Electricidad Industrial','habilidades_blandas','¿Trabajas con equipos multidisciplinarios en proyectos eléctricos?','escala_1_5',null,17],
['Electricidad Industrial','habilidades_blandas','¿Redactas informes técnicos de instalaciones eléctricas?','escala_1_5',null,18],
['Electricidad Industrial','ingles','¿Cuál es tu nivel de lectura de manuales técnicos en inglés?','escala_1_5',null,9],
['Electricidad Industrial','ingles','¿Comprendes manuales técnicos de equipos eléctricos en inglés?','escala_1_5',null,19],
['Electricidad Industrial','valores','Selecciona el valor que más representa tu ética profesional','opcion_unica','["Responsabilidad","Calidad","Seguridad","Honestidad","Compromiso"]',10],
['Electricidad Industrial','valores','¿Consideras la seguridad eléctrica como prioridad en tu trabajo?','escala_1_5',null,20],

// ── Automatización Industrial ────────────────────────────────────────────────
['Automatización Industrial','competencias_tecnicas','¿Qué nivel tienes en programación de PLCs (Siemens, Allen Bradley)?','escala_1_5',null,1],
['Automatización Industrial','competencias_tecnicas','¿Dominas el diseño de HMI/SCADA para supervisión de procesos?','escala_1_5',null,2],
['Automatización Industrial','competencias_tecnicas','¿Has implementado redes industriales (Profibus, Profinet, Modbus)?','escala_1_5',null,3],
['Automatización Industrial','competencias_tecnicas','¿Conoces sistemas de control PID y lógica difusa?','escala_1_5',null,4],
['Automatización Industrial','competencias_tecnicas','¿Has trabajado con robots industriales o cobots?','escala_1_5',null,5],
['Automatización Industrial','competencias_tecnicas','¿Manejas software de simulación (TIA Portal, WinCC, FactoryIO)?','escala_1_5',null,6],
['Automatización Industrial','competencias_tecnicas','¿Manejas sistemas SCADA y su configuración?','escala_1_5',null,11],
['Automatización Industrial','competencias_tecnicas','¿Programas robots industriales o cobots?','escala_1_5',null,12],
['Automatización Industrial','competencias_tecnicas','¿Conoces protocolos de comunicación industrial (Profibus, Modbus TCP)?','escala_1_5',null,13],
['Automatización Industrial','competencias_tecnicas','¿Has trabajado con sistemas de control distribuido (DCS)?','escala_1_5',null,14],
['Automatización Industrial','competencias_tecnicas','¿Configuras variadores de frecuencia para control de motores?','escala_1_5',null,15],
['Automatización Industrial','competencias_tecnicas','¿Realizas mantenimiento a sistemas de control por PLC?','escala_1_5',null,16],
['Automatización Industrial','habilidades_blandas','¿Cómo calificas tu capacidad para resolver problemas bajo presión?','escala_1_5',null,7],
['Automatización Industrial','habilidades_blandas','¿Qué tan bien documentas tus proyectos de automatización?','escala_1_5',null,8],
['Automatización Industrial','habilidades_blandas','¿Trabajas bajo presión en paradas de planta programadas?','escala_1_5',null,17],
['Automatización Industrial','habilidades_blandas','¿Documentas lógicas de control para transferencia de conocimiento?','escala_1_5',null,18],
['Automatización Industrial','ingles','¿Puedes leer y entender datasheets de componentes en inglés?','escala_1_5',null,9],
['Automatización Industrial','ingles','¿Lees documentación técnica de fabricantes internacionales de automatización?','escala_1_5',null,19],
['Automatización Industrial','valores','Selecciona el valor que más te identifica como profesional','opcion_unica','["Innovación","Precisión","Trabajo en equipo","Responsabilidad","Mejora continua"]',10],
['Automatización Industrial','valores','¿Aplicas normas de seguridad en entornos industriales automatizados?','escala_1_5',null,20],

// ── Electrónica ──────────────────────────────────────────────────────────────
['Electrónica','competencias_tecnicas','¿Cómo calificas tu conocimiento en diseño de circuitos analógicos?','escala_1_5',null,1],
['Electrónica','competencias_tecnicas','¿Dominas el diseño de circuitos digitales y microcontroladores?','escala_1_5',null,2],
['Electrónica','competencias_tecnicas','¿Manejas herramientas de simulación (Proteus, Multisim, LTspice)?','escala_1_5',null,3],
['Electrónica','competencias_tecnicas','¿Has trabajado con sensores y actuadores industriales?','escala_1_5',null,4],
['Electrónica','competencias_tecnicas','¿Cuál es tu nivel en reparación de fuentes conmutadas y variadores?','escala_1_5',null,5],
['Electrónica','competencias_tecnicas','¿Conoces protocolos de comunicación (I2C, SPI, UART, RS-485)?','escala_1_5',null,6],
['Electrónica','competencias_tecnicas','¿Diseñas circuitos impresos (PCB) con software especializado?','escala_1_5',null,11],
['Electrónica','competencias_tecnicas','¿Realizas mediciones con osciloscopio digital y analizador de espectro?','escala_1_5',null,12],
['Electrónica','competencias_tecnicas','¿Conoces fundamentos de electrónica de potencia (rectificadores, inversores)?','escala_1_5',null,13],
['Electrónica','competencias_tecnicas','¿Programas microcontroladores (Arduino, PIC, STM32)?','escala_1_5',null,14],
['Electrónica','competencias_tecnicas','¿Diagnosticas fallas en fuentes conmutadas?','escala_1_5',null,15],
['Electrónica','competencias_tecnicas','¿Manejas protocolos de comunicación serial (I2C, SPI, UART)?','escala_1_5',null,16],
['Electrónica','habilidades_blandas','¿Cómo evalúas tu capacidad de análisis para resolver fallas complejas?','escala_1_5',null,7],
['Electrónica','habilidades_blandas','¿Qué tan ordenado eres con el mantenimiento de instrumentos de medición?','escala_1_5',null,8],
['Electrónica','habilidades_blandas','¿Trabajas en proyectos de investigación y desarrollo electrónico?','escala_1_5',null,17],
['Electrónica','habilidades_blandas','¿Presentas resultados técnicos a equipos no especializados?','escala_1_5',null,18],
['Electrónica','ingles','¿Comprendes documentación técnica de fabricantes en inglés?','escala_1_5',null,9],
['Electrónica','ingles','¿Comprendes datasheets y application notes de componentes electrónicos?','escala_1_5',null,19],
['Electrónica','valores','¿Cuál valor profesional te define mejor?','opcion_unica','["Precisión","Honestidad","Responsabilidad","Creatividad","Calidad"]',10],
['Electrónica','valores','¿Consideras la ética profesional en el diseño y reparación electrónica?','escala_1_5',null,20],

// ── Mecánica de Mantenimiento ────────────────────────────────────────────────
['Mecánica de Mantenimiento','competencias_tecnicas','¿Cómo calificas tu conocimiento en mantenimiento predictivo (vibraciones, termografía)?','escala_1_5',null,1],
['Mecánica de Mantenimiento','competencias_tecnicas','¿Dominas el alineamiento de ejes y balanceo de rotores?','escala_1_5',null,2],
['Mecánica de Mantenimiento','competencias_tecnicas','¿Has realizado mantenimiento a bombas, compresores y ventiladores?','escala_1_5',null,3],
['Mecánica de Mantenimiento','competencias_tecnicas','¿Conoces técnicas de lubricación y análisis de aceites?','escala_1_5',null,4],
['Mecánica de Mantenimiento','competencias_tecnicas','¿Manejas lectura de planos mecánicos y tolerancias?','escala_1_5',null,5],
['Mecánica de Mantenimiento','competencias_tecnicas','¿Has implementado planes RCM (Mantenimiento Centrado en Confiabilidad)?','escala_1_5',null,6],
['Mecánica de Mantenimiento','habilidades_blandas','¿Cómo calificas tu capacidad para priorizar tareas de mantenimiento críticas?','escala_1_5',null,7],
['Mecánica de Mantenimiento','habilidades_blandas','¿Qué tan bien trabajas con otros departamentos (producción, seguridad)?','escala_1_5',null,8],
['Mecánica de Mantenimiento','ingles','¿Puedes interpretar manuales de equipos mecánicos en inglés?','escala_1_5',null,9],
['Mecánica de Mantenimiento','valores','¿Cuál valor guía tu trabajo diario?','opcion_unica','["Seguridad","Responsabilidad","Calidad","Trabajo en equipo","Eficiencia"]',10],

// ── Electromecánica ──────────────────────────────────────────────────────────
['Electromecánica','competencias_tecnicas','¿Cómo calificas tu capacidad para integrar sistemas eléctricos y mecánicos?','escala_1_5',null,1],
['Electromecánica','competencias_tecnicas','¿Dominas el mantenimiento de sistemas electrohidráulicos y neumáticos?','escala_1_5',null,2],
['Electromecánica','competencias_tecnicas','¿Has realizado instalaciones eléctricas industriales completas?','escala_1_5',null,3],
['Electromecánica','competencias_tecnicas','¿Conoces variadores de velocidad y arrancadores suaves?','escala_1_5',null,4],
['Electromecánica','competencias_tecnicas','¿Manejas sistemas de control de motores (MCC, centros de control)?','escala_1_5',null,5],
['Electromecánica','competencias_tecnicas','¿Has trabajado con grupos electrógenos y sistemas de transferencia?','escala_1_5',null,6],
['Electromecánica','habilidades_blandas','¿Cómo evalúas tu capacidad de diagnóstico multidisciplinario?','escala_1_5',null,7],
['Electromecánica','habilidades_blandas','¿Qué tan organizado eres en la planificación de mantenimiento?','escala_1_5',null,8],
['Electromecánica','ingles','¿Entiendes normas internacionales eléctricas en inglés?','escala_1_5',null,9],
['Electromecánica','valores','¿Qué valor te define mejor como profesional electromecánico?','opcion_unica','["Seguridad","Responsabilidad","Versatilidad","Calidad","Compromiso"]',10],

// ── Instrumentación Industrial ───────────────────────────────────────────────
['Instrumentación Industrial','competencias_tecnicas','¿Cómo calificas tu conocimiento en calibración de instrumentos (presión, temperatura, caudal)?','escala_1_5',null,1],
['Instrumentación Industrial','competencias_tecnicas','¿Dominas la configuración de transmisores inteligentes (HART, Fieldbus)?','escala_1_5',null,2],
['Instrumentación Industrial','competencias_tecnicas','¿Has trabajado con sistemas de control distribuido (DCS)?','escala_1_5',null,3],
['Instrumentación Industrial','competencias_tecnicas','¿Conoces normas de instrumentación (ISA-5.1, ISA-88)?','escala_1_5',null,4],
['Instrumentación Industrial','competencias_tecnicas','¿Manejas lazo de control PID y sintonización de controladores?','escala_1_5',null,5],
['Instrumentación Industrial','competencias_tecnicas','¿Has realizado validación y certificación de instrumentos?','escala_1_5',null,6],
['Instrumentación Industrial','habilidades_blandas','¿Cómo calificas tu atención al detalle en reportes de calibración?','escala_1_5',null,7],
['Instrumentación Industrial','habilidades_blandas','¿Qué tan efectivo eres capacitando a operadores sobre instrumentos?','escala_1_5',null,8],
['Instrumentación Industrial','ingles','¿Puedes leer y entender hojas de datos de instrumentos en inglés?','escala_1_5',null,9],
['Instrumentación Industrial','valores','¿Cuál valor profesional priorizas en tu trabajo?','opcion_unica','["Precisión","Calidad","Responsabilidad","Seguridad","Honestidad"]',10],

// ── Energías Renovables ──────────────────────────────────────────────────────
['Energías Renovables','competencias_tecnicas','¿Cómo calificas tu conocimiento en sistemas solares fotovoltaicos?','escala_1_5',null,1],
['Energías Renovables','competencias_tecnicas','¿Dominas el diseño de sistemas eólicos de pequeña escala?','escala_1_5',null,2],
['Energías Renovables','competencias_tecnicas','¿Has instalado sistemas de bombeo solar?','escala_1_5',null,3],
['Energías Renovables','competencias_tecnicas','¿Conoces normativa peruana de generación distribuida (R.M. N° 012-2024)?','escala_1_5',null,4],
['Energías Renovables','competencias_tecnicas','¿Manejas software de simulación (PVsyst, Homer, SketchUp)?','escala_1_5',null,5],
['Energías Renovables','competencias_tecnicas','¿Has dimensionado bancos de baterías y sistemas de respaldo?','escala_1_5',null,6],
['Energías Renovables','habilidades_blandas','¿Cómo calificas tu compromiso con la sostenibilidad ambiental?','escala_1_5',null,7],
['Energías Renovables','habilidades_blandas','¿Qué tan bien comunicas los beneficios de energías limpias a clientes?','escala_1_5',null,8],
['Energías Renovables','ingles','¿Lees documentación técnica de paneles e inversores en inglés?','escala_1_5',null,9],
['Energías Renovables','valores','¿Qué valor impulsa tu pasión por energías renovables?','opcion_unica','["Sostenibilidad","Innovación","Responsabilidad","Compromiso","Liderazgo"]',10],

// ── Soldadura Industrial ─────────────────────────────────────────────────────
['Soldadura Industrial','competencias_tecnicas','¿Cómo calificas tu dominio de soldadura SMAW (electrodo revestido)?','escala_1_5',null,1],
['Soldadura Industrial','competencias_tecnicas','¿Dominas soldadura MIG/MAG y TIG?','escala_1_5',null,2],
['Soldadura Industrial','competencias_tecnicas','¿Has trabajado con soldadura orbital y robotizada?','escala_1_5',null,3],
['Soldadura Industrial','competencias_tecnicas','¿Conoces normas AWS D1.1 y códigos de soldadura estructural?','escala_1_5',null,4],
['Soldadura Industrial','competencias_tecnicas','¿Realizas ensayos no destructivos (líquidos penetrantes, ultrasonido)?','escala_1_5',null,5],
['Soldadura Industrial','competencias_tecnicas','¿Manejas interpretación de símbolos de soldadura en planos?','escala_1_5',null,6],
['Soldadura Industrial','habilidades_blandas','¿Cómo calificas tu disciplina en seguridad durante trabajos de soldadura?','escala_1_5',null,7],
['Soldadura Industrial','habilidades_blandas','¿Qué tan preciso eres siguiendo especificaciones de soldadura (WPS)?','escala_1_5',null,8],
['Soldadura Industrial','ingles','¿Entiendes términos técnicos de soldadura en inglés?','escala_1_5',null,9],
['Soldadura Industrial','valores','¿Cuál valor es más importante en tu oficio?','opcion_unica','["Calidad","Seguridad","Precisión","Responsabilidad","Honestidad"]',10],

// ── Refrigeración y Climatización ───────────────────────────────────────────
['Refrigeración y Climatización','competencias_tecnicas','¿Cómo calificas tu conocimiento en ciclos de refrigeración por compresión?','escala_1_5',null,1],
['Refrigeración y Climatización','competencias_tecnicas','¿Dominas el diagnóstico de fallas en sistemas HVAC?','escala_1_5',null,2],
['Refrigeración y Climatización','competencias_tecnicas','¿Has trabajado con refrigerantes ecológicos (R-32, R-290)?','escala_1_5',null,3],
['Refrigeración y Climatización','competencias_tecnicas','¿Conoces normativa de seguridad con refrigerantes (ASHRAE 34)?','escala_1_5',null,4],
['Refrigeración y Climatización','competencias_tecnicas','¿Realizas balanceo de cargas térmicas y cálculo de equipos?','escala_1_5',null,5],
['Refrigeración y Climatización','competencias_tecnicas','¿Manejas sistemas de control de temperatura y humedad?','escala_1_5',null,6],
['Refrigeración y Climatización','habilidades_blandas','¿Cómo evalúas tu capacidad de atención al cliente en servicio técnico?','escala_1_5',null,7],
['Refrigeración y Climatización','habilidades_blandas','¿Qué tan organizado eres con los registros de mantenimiento?','escala_1_5',null,8],
['Refrigeración y Climatización','ingles','¿Comprendes manuales técnicos de equipos HVAC en inglés?','escala_1_5',null,9],
['Refrigeración y Climatización','valores','¿Qué valor consideras fundamental en tu rubro?','opcion_unica','["Responsabilidad","Calidad","Seguridad","Honestidad","Eficiencia"]',10],

// ── Redes y Telecomunicaciones ───────────────────────────────────────────────
['Redes y Telecomunicaciones','competencias_tecnicas','¿Cómo calificas tu conocimiento en redes LAN/WAN (Cisco, MikroTik)?','escala_1_5',null,1],
['Redes y Telecomunicaciones','competencias_tecnicas','¿Dominas configuración de firewalls y VPNs?','escala_1_5',null,2],
['Redes y Telecomunicaciones','competencias_tecnicas','¿Has trabajado con fibra óptica (fusiones, OTDR)?','escala_1_5',null,3],
['Redes y Telecomunicaciones','competencias_tecnicas','¿Conoces normativa de cableado estructurado (TIA/EIA-568)?','escala_1_5',null,4],
['Redes y Telecomunicaciones','competencias_tecnicas','¿Manejas sistemas de comunicación industrial (PABX, radios)?','escala_1_5',null,5],
['Redes y Telecomunicaciones','competencias_tecnicas','¿Has implementado sistemas de CCTV y control de acceso?','escala_1_5',null,6],
['Redes y Telecomunicaciones','habilidades_blandas','¿Cómo calificas tu capacidad para explicar conceptos técnicos a no expertos?','escala_1_5',null,7],
['Redes y Telecomunicaciones','habilidades_blandas','¿Qué tan metódico eres en el cableado y documentación de red?','escala_1_5',null,8],
['Redes y Telecomunicaciones','ingles','¿Lees documentación técnica de equipos de red en inglés?','escala_1_5',null,9],
['Redes y Telecomunicaciones','valores','¿Cuál valor te representa mejor?','opcion_unica','["Responsabilidad","Precisión","Trabajo en equipo","Honestidad","Compromiso"]',10],

// ── Ingeniería de Software ───────────────────────────────────────────────────
['Ingeniería de Software','competencias_tecnicas','¿Dominas alguno o varios lenguajes de programación OO (Java, C#, Python)?','escala_1_5',null,1],
['Ingeniería de Software','competencias_tecnicas','¿Tienes experiencia en diseño de bases de datos relacionales?','escala_1_5',null,2],
['Ingeniería de Software','competencias_tecnicas','¿Conoces metodologías ágiles (Scrum, Kanban)?','escala_1_5',null,3],
['Ingeniería de Software','competencias_tecnicas','¿Manejas control de versiones con Git?','escala_1_5',null,4],
['Ingeniería de Software','competencias_tecnicas','¿Has desarrollado APIs REST o servicios web?','escala_1_5',null,5],
['Ingeniería de Software','competencias_tecnicas','¿Conoces principios de arquitectura de software (MVC, microservicios)?','escala_1_5',null,6],
['Ingeniería de Software','habilidades_blandas','¿Cómo calificas tu capacidad para trabajar en equipo en proyectos de software?','escala_1_5',null,7],
['Ingeniería de Software','habilidades_blandas','¿Qué tan efectivo eres comunicando soluciones técnicas a clientes?','escala_1_5',null,8],
['Ingeniería de Software','ingles','¿Lees documentación técnica y tutoriales en inglés?','escala_1_5',null,9],
['Ingeniería de Software','valores','¿Cuál valor guía tu desarrollo profesional?','opcion_unica','["Innovación","Calidad","Responsabilidad","Trabajo en equipo","Aprendizaje continuo"]',10],
];

$ok = 0;
foreach ($preguntas as $p) {
    $stmt->execute($p);
    $ok++;
}
echo "Insertadas $ok preguntas correctamente\n";
echo "Corrección de encoding completada\n";
