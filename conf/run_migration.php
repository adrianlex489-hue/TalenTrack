<?php
require_once __DIR__ . '/database.php';
$pdo->exec("SET NAMES utf8mb4");

// Agregar columna carrera si no existe
$check = $pdo->query("SHOW COLUMNS FROM recursos_aprendizaje LIKE 'carrera'");
if ($check->rowCount() === 0) {
    $pdo->exec("ALTER TABLE recursos_aprendizaje ADD COLUMN carrera VARCHAR(100) DEFAULT NULL");
    echo "Columna carrera agregada\n";
} else {
    echo "Columna carrera ya existe\n";
}

// Limpiar datos con encoding roto
$del = $pdo->exec("DELETE FROM recursos_aprendizaje WHERE id_recurso <= 10");
echo "Eliminados $del recursos con encoding roto\n";

// Insertar recursos
$recursos = [
    [null, 'Inglés Técnico Industrial', 'curso', 'ingles', 'https://www.coursera.org/learn/technical-english', 'Curso especializado en vocabulario técnico para industria', 0, null],
    [null, 'Comunicación Efectiva Profesional', 'curso', 'habilidades_blandas', 'https://www.coursera.org/learn/effective-communication', 'Comunicación efectiva para el entorno profesional técnico', 0, null],
    [null, 'Growth Mindset - Carol Dweck', 'video', 'habilidades_blandas', 'https://www.ted.com/talks/carol_dweck_the_power_of_believing_that_you_can_improve', 'Charla TED sobre la mentalidad de crecimiento', 0, null],
    [null, 'Marca Personal para Técnicos', 'articulo', 'marca_personal', 'https://www.linkedin.com/advice/3/build-personal-brand-technician', 'Guía para construir tu marca personal como técnico profesional', 0, null],
    [null, 'Preparación Entrevistas Técnicas', 'herramienta', 'marca_personal', 'https://www.interviewbit.com', 'Plataforma de preparación para entrevistas técnicas', 0, null],
    [null, 'Power BI para Reportes Técnicos', 'curso', 'upskilling', 'https://www.coursera.org/learn/power-bi', 'Dashboard y reportes técnicos con Power BI', 0, null],
    [null, 'LinkedIn Learning: Electricidad Industrial', 'curso', 'reskilling', 'https://www.linkedin.com/learning/electricidad-industrial', 'Curso completo de fundamentos de electricidad industrial', 0, 'Electricidad Industrial'],
    [null, 'Certificación ISO 50001 - Gestión Energética', 'curso', 'certificacion', 'https://www.iso.org/standard/69426.html', 'Certificación internacional en gestión energética', 0, 'Electricidad Industrial'],
    [null, 'Normas NFPA 70E - Seguridad Eléctrica', 'articulo', 'reskilling', 'https://www.nfpa.org/70E', 'Normas de seguridad eléctrica en entornos industriales', 0, 'Electricidad Industrial'],
    [null, 'Cálculo de Conductores y Protecciones IEC', 'curso', 'upskilling', 'https://www.udemy.com/course/calculo-electrico', 'Dimensionamiento de conductores según norma IEC', 0, 'Electricidad Industrial'],
    [null, 'Automatización con PLC - Nivel Básico', 'curso', 'upskilling', 'https://www.plcacademy.com', 'Programación de PLCs para automatización industrial', 0, 'Automatización Industrial'],
    [null, 'TIA Portal - Siemens S7-1200/1500', 'curso', 'upskilling', 'https://www.siemens.com/training', 'Programación avanzada con TIA Portal de Siemens', 0, 'Automatización Industrial'],
    [null, 'SCADA con WinCC - Supervisión Industrial', 'curso', 'reskilling', 'https://www.udemy.com/course/scada-wincc', 'Diseño e implementación de sistemas SCADA', 0, 'Automatización Industrial'],
    [null, 'Redes Industriales Profibus/Profinet', 'articulo', 'upskilling', 'https://www.profibus.com/training', 'Configuración de redes industriales Profibus y Profinet', 0, 'Automatización Industrial'],
    [null, 'Diseño de PCB con KiCad', 'curso', 'upskilling', 'https://www.udemy.com/course/kicad-pcb', 'Diseño profesional de circuitos impresos con KiCad', 0, 'Electrónica'],
    [null, 'Microcontroladores Arduino y STM32', 'curso', 'reskilling', 'https://www.coursera.org/learn/arduino', 'Programación de microcontroladores para proyectos electrónicos', 0, 'Electrónica'],
    [null, 'Electrónica de Potencia - Fundamentos', 'curso', 'upskilling', 'https://www.edx.org/course/power-electronics', 'Rectificadores, inversores y convertidores DC-DC', 0, 'Electrónica'],
    [null, 'Proteus y Multisim - Simulación', 'curso', 'reskilling', 'https://www.udemy.com/course/proteus-simulation', 'Simulación de circuitos electrónicos con Proteus', 0, 'Electrónica'],
    [null, 'Mantenimiento Industrial - Curso Completo', 'curso', 'reskilling', 'https://www.udemy.com/course/industrial-maintenance', 'Curso integral de mantenimiento industrial', 0, 'Mecánica de Mantenimiento'],
    [null, 'Mantenimiento Predictivo - Vibraciones', 'curso', 'upskilling', 'https://www.udemy.com/course/predictive-maintenance', 'Análisis de vibraciones y termografía industrial', 0, 'Mecánica de Mantenimiento'],
    [null, 'RCM - Mantenimiento Centrado en Confiabilidad', 'articulo', 'upskilling', 'https://www.reliabilityweb.com/rcm', 'Implementación de planes RCM en planta industrial', 0, 'Mecánica de Mantenimiento'],
    [null, 'Lubricación Industrial y Análisis de Aceites', 'curso', 'reskilling', 'https://www.machinerylubrication.com', 'Técnicas de lubricación y análisis de aceites industriales', 0, 'Mecánica de Mantenimiento'],
    [null, 'Variadores de Frecuencia - Configuración', 'curso', 'upskilling', 'https://www.udemy.com/course/variadores-frecuencia', 'Configuración y mantenimiento de variadores de velocidad', 0, 'Electromecánica'],
    [null, 'Sistemas Electrohidráulicos y Neumáticos', 'curso', 'reskilling', 'https://www.festo.com/training', 'Mantenimiento de sistemas hidráulicos y neumáticos', 0, 'Electromecánica'],
    [null, 'Grupos Electrógenos - Operación y Mantenimiento', 'articulo', 'reskilling', 'https://www.cummins.com/training', 'Operación y mantenimiento de grupos electrógenos', 0, 'Electromecánica'],
    [null, 'Calibración de Instrumentos ISA', 'curso', 'upskilling', 'https://www.isa.org/training', 'Calibración según normas ISA-5.1 e ISA-88', 0, 'Instrumentación Industrial'],
    [null, 'Transmisores HART y Fieldbus', 'curso', 'reskilling', 'https://www.emerson.com/training', 'Configuración de transmisores inteligentes HART', 0, 'Instrumentación Industrial'],
    [null, 'Control PID - Sintonización Avanzada', 'curso', 'upskilling', 'https://www.udemy.com/course/pid-control', 'Sintonización de controladores PID en procesos industriales', 0, 'Instrumentación Industrial'],
    [null, 'Sistemas Solares Fotovoltaicos - PVsyst', 'curso', 'upskilling', 'https://www.pvsyst.com/training', 'Diseño y simulación de sistemas solares con PVsyst', 0, 'Energías Renovables'],
    [null, 'Normativa Peruana Generación Distribuida', 'articulo', 'reskilling', 'https://www.minem.gob.pe', 'R.M. N° 012-2024 y normativa de generación distribuida en Perú', 0, 'Energías Renovables'],
    [null, 'Dimensionamiento de Baterías y Respaldo', 'curso', 'upskilling', 'https://www.udemy.com/course/solar-battery', 'Cálculo y dimensionamiento de bancos de baterías solares', 0, 'Energías Renovables'],
    [null, 'Soldadura MIG/MAG y TIG - Técnicas Avanzadas', 'curso', 'upskilling', 'https://www.lincolnelectric.com/training', 'Técnicas avanzadas de soldadura MIG/MAG y TIG', 0, 'Soldadura Industrial'],
    [null, 'Normas AWS D1.1 - Soldadura Estructural', 'articulo', 'certificacion', 'https://www.aws.org/standards', 'Normas AWS para soldadura estructural y calificación', 0, 'Soldadura Industrial'],
    [null, 'Ensayos No Destructivos - Líquidos Penetrantes', 'curso', 'reskilling', 'https://www.asnt.org/training', 'Técnicas de END: líquidos penetrantes y ultrasonido', 0, 'Soldadura Industrial'],
    [null, 'HVAC - Diagnóstico de Fallas', 'curso', 'reskilling', 'https://www.udemy.com/course/hvac-troubleshooting', 'Diagnóstico y reparación de sistemas HVAC', 0, 'Refrigeración y Climatización'],
    [null, 'Refrigerantes Ecológicos R-32 y R-290', 'articulo', 'upskilling', 'https://www.ashrae.org/training', 'Manejo seguro de refrigerantes ecológicos según ASHRAE 34', 0, 'Refrigeración y Climatización'],
    [null, 'Cálculo de Cargas Térmicas', 'curso', 'upskilling', 'https://www.udemy.com/course/thermal-load', 'Balanceo de cargas térmicas y dimensionamiento de equipos', 0, 'Refrigeración y Climatización'],
    [null, 'Cisco CCNA - Redes LAN/WAN', 'curso', 'certificacion', 'https://www.cisco.com/c/en/us/training-events/training-certifications/certifications/associate/ccna.html', 'Certificación CCNA para redes Cisco', 0, 'Redes y Telecomunicaciones'],
    [null, 'Fibra Óptica - Fusiones y OTDR', 'curso', 'reskilling', 'https://www.udemy.com/course/fiber-optic', 'Instalación y certificación de fibra óptica', 0, 'Redes y Telecomunicaciones'],
    [null, 'Cableado Estructurado TIA/EIA-568', 'articulo', 'upskilling', 'https://www.bicsi.org/training', 'Normativa de cableado estructurado TIA/EIA-568', 0, 'Redes y Telecomunicaciones'],
];

$stmt = $pdo->prepare("INSERT INTO recursos_aprendizaje (id_usuario, titulo, tipo, categoria, url, descripcion, completado, carrera) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$ok = 0;
foreach ($recursos as $r) {
    $stmt->execute($r);
    $ok++;
}
echo "Insertados $ok recursos correctamente\n";
echo "Migracion completada\n";
