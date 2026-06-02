<?php
/**
 * Migración: agrega columna carrera a recursos_aprendizaje
 * y corrige el encoding de los datos existentes.
 * Ejecutar una sola vez desde el navegador:
 *   http://localhost/TalentTrack/conf/migrate_recursos.php
 */
require_once __DIR__ . '/database.php';

$pdo->exec("SET NAMES utf8mb4");
$log = [];

// 1. Agregar columna carrera si no existe
$check = $pdo->query("SHOW COLUMNS FROM recursos_aprendizaje LIKE 'carrera'");
if ($check->rowCount() === 0) {
    $pdo->exec("ALTER TABLE recursos_aprendizaje ADD COLUMN carrera VARCHAR(100) DEFAULT NULL COMMENT 'NULL = aplica a todas las carreras'");
    $log[] = "✅ Columna 'carrera' agregada.";
} else {
    $log[] = "ℹ️ Columna 'carrera' ya existe.";
}

// 2. Limpiar recursos con encoding roto (ids 1-10 del dump original)
$deleted = $pdo->exec("DELETE FROM recursos_aprendizaje WHERE id_recurso <= 10");
$log[] = "🗑️ $deleted recursos con encoding roto eliminados.";

// 3. Reinsertar recursos globales (sin carrera específica)
$globales = [
    ['Inglés Técnico Industrial', 'curso', 'ingles', 'https://www.coursera.org/learn/technical-english', 'Curso especializado en vocabulario técnico para industria', null],
    ['Comunicación Efectiva Profesional', 'curso', 'habilidades_blandas', 'https://www.coursera.org/learn/effective-communication', 'Comunicación efectiva para el entorno profesional técnico', null],
    ['Growth Mindset - Carol Dweck', 'video', 'habilidades_blandas', 'https://www.ted.com/talks/carol_dweck_the_power_of_believing_that_you_can_improve', 'Charla TED sobre la mentalidad de crecimiento', null],
    ['Marca Personal para Técnicos', 'articulo', 'marca_personal', 'https://www.linkedin.com/advice/3/build-personal-brand-technician', 'Guía para construir tu marca personal como técnico profesional', null],
    ['Preparación Entrevistas Técnicas', 'herramienta', 'marca_personal', 'https://www.interviewbit.com', 'Plataforma de preparación para entrevistas técnicas', null],
    ['Power BI para Reportes Técnicos', 'curso', 'upskilling', 'https://www.coursera.org/learn/power-bi', 'Dashboard y reportes técnicos con Power BI', null],
];

// 4. Recursos por carrera
$por_carrera = [
    // Electricidad Industrial
    ['LinkedIn Learning: Electricidad Industrial', 'curso', 'reskilling', 'https://www.linkedin.com/learning/electricidad-industrial', 'Curso completo de fundamentos de electricidad industrial', 'Electricidad Industrial'],
    ['Certificación ISO 50001 - Gestión Energética', 'curso', 'certificacion', 'https://www.iso.org/standard/69426.html', 'Certificación internacional en gestión energética', 'Electricidad Industrial'],
    ['Normas NFPA 70E - Seguridad Eléctrica', 'articulo', 'reskilling', 'https://www.nfpa.org/70E', 'Normas de seguridad eléctrica en entornos industriales', 'Electricidad Industrial'],
    ['Cálculo de Conductores y Protecciones IEC', 'curso', 'upskilling', 'https://www.udemy.com/course/calculo-electrico', 'Dimensionamiento de conductores según norma IEC', 'Electricidad Industrial'],
    // Automatización Industrial
    ['Automatización con PLC - Nivel Básico', 'curso', 'upskilling', 'https://www.plcacademy.com', 'Programación de PLCs para automatización industrial', 'Automatización Industrial'],
    ['TIA Portal - Siemens S7-1200/1500', 'curso', 'upskilling', 'https://www.siemens.com/training', 'Programación avanzada con TIA Portal de Siemens', 'Automatización Industrial'],
    ['SCADA con WinCC - Supervisión Industrial', 'curso', 'reskilling', 'https://www.udemy.com/course/scada-wincc', 'Diseño e implementación de sistemas SCADA', 'Automatización Industrial'],
    ['Redes Industriales Profibus/Profinet', 'articulo', 'upskilling', 'https://www.profibus.com/training', 'Configuración de redes industriales Profibus y Profinet', 'Automatización Industrial'],
    // Electrónica
    ['Diseño de PCB con KiCad', 'curso', 'upskilling', 'https://www.udemy.com/course/kicad-pcb', 'Diseño profesional de circuitos impresos con KiCad', 'Electrónica'],
    ['Microcontroladores Arduino y STM32', 'curso', 'reskilling', 'https://www.coursera.org/learn/arduino', 'Programación de microcontroladores para proyectos electrónicos', 'Electrónica'],
    ['Electrónica de Potencia - Fundamentos', 'curso', 'upskilling', 'https://www.edx.org/course/power-electronics', 'Rectificadores, inversores y convertidores DC-DC', 'Electrónica'],
    ['Proteus y Multisim - Simulación', 'curso', 'reskilling', 'https://www.udemy.com/course/proteus-simulation', 'Simulación de circuitos electrónicos con Proteus', 'Electrónica'],
    // Mecánica de Mantenimiento
    ['Mantenimiento Industrial - Curso Completo', 'curso', 'reskilling', 'https://www.udemy.com/course/industrial-maintenance', 'Curso integral de mantenimiento industrial', 'Mecánica de Mantenimiento'],
    ['Mantenimiento Predictivo - Vibraciones', 'curso', 'upskilling', 'https://www.udemy.com/course/predictive-maintenance', 'Análisis de vibraciones y termografía industrial', 'Mecánica de Mantenimiento'],
    ['RCM - Mantenimiento Centrado en Confiabilidad', 'articulo', 'upskilling', 'https://www.reliabilityweb.com/rcm', 'Implementación de planes RCM en planta industrial', 'Mecánica de Mantenimiento'],
    ['Lubricación Industrial y Análisis de Aceites', 'curso', 'reskilling', 'https://www.machinerylubrication.com', 'Técnicas de lubricación y análisis de aceites industriales', 'Mecánica de Mantenimiento'],
    // Electromecánica
    ['Variadores de Frecuencia - Configuración', 'curso', 'upskilling', 'https://www.udemy.com/course/variadores-frecuencia', 'Configuración y mantenimiento de variadores de velocidad', 'Electromecánica'],
    ['Sistemas Electrohidráulicos y Neumáticos', 'curso', 'reskilling', 'https://www.festo.com/training', 'Mantenimiento de sistemas hidráulicos y neumáticos', 'Electromecánica'],
    ['Grupos Electrógenos - Operación y Mantenimiento', 'articulo', 'reskilling', 'https://www.cummins.com/training', 'Operación y mantenimiento de grupos electrógenos', 'Electromecánica'],
    // Instrumentación Industrial
    ['Calibración de Instrumentos ISA', 'curso', 'upskilling', 'https://www.isa.org/training', 'Calibración según normas ISA-5.1 e ISA-88', 'Instrumentación Industrial'],
    ['Transmisores HART y Fieldbus', 'curso', 'reskilling', 'https://www.emerson.com/training', 'Configuración de transmisores inteligentes HART', 'Instrumentación Industrial'],
    ['Control PID - Sintonización Avanzada', 'curso', 'upskilling', 'https://www.udemy.com/course/pid-control', 'Sintonización de controladores PID en procesos industriales', 'Instrumentación Industrial'],
    // Energías Renovables
    ['Sistemas Solares Fotovoltaicos - PVsyst', 'curso', 'upskilling', 'https://www.pvsyst.com/training', 'Diseño y simulación de sistemas solares con PVsyst', 'Energías Renovables'],
    ['Normativa Peruana Generación Distribuida', 'articulo', 'reskilling', 'https://www.minem.gob.pe', 'R.M. N° 012-2024 y normativa de generación distribuida en Perú', 'Energías Renovables'],
    ['Dimensionamiento de Baterías y Respaldo', 'curso', 'upskilling', 'https://www.udemy.com/course/solar-battery', 'Cálculo y dimensionamiento de bancos de baterías solares', 'Energías Renovables'],
    // Soldadura Industrial
    ['Soldadura MIG/MAG y TIG - Técnicas Avanzadas', 'curso', 'upskilling', 'https://www.lincolnelectric.com/training', 'Técnicas avanzadas de soldadura MIG/MAG y TIG', 'Soldadura Industrial'],
    ['Normas AWS D1.1 - Soldadura Estructural', 'articulo', 'certificacion', 'https://www.aws.org/standards', 'Normas AWS para soldadura estructural y calificación', 'Soldadura Industrial'],
    ['Ensayos No Destructivos - Líquidos Penetrantes', 'curso', 'reskilling', 'https://www.asnt.org/training', 'Técnicas de END: líquidos penetrantes y ultrasonido', 'Soldadura Industrial'],
    // Refrigeración y Climatización
    ['HVAC - Diagnóstico de Fallas', 'curso', 'reskilling', 'https://www.udemy.com/course/hvac-troubleshooting', 'Diagnóstico y reparación de sistemas HVAC', 'Refrigeración y Climatización'],
    ['Refrigerantes Ecológicos R-32 y R-290', 'articulo', 'upskilling', 'https://www.ashrae.org/training', 'Manejo seguro de refrigerantes ecológicos según ASHRAE 34', 'Refrigeración y Climatización'],
    ['Cálculo de Cargas Térmicas', 'curso', 'upskilling', 'https://www.udemy.com/course/thermal-load', 'Balanceo de cargas térmicas y dimensionamiento de equipos', 'Refrigeración y Climatización'],
    // Redes y Telecomunicaciones
    ['Cisco CCNA - Redes LAN/WAN', 'curso', 'certificacion', 'https://www.cisco.com/c/en/us/training-events/training-certifications/certifications/associate/ccna.html', 'Certificación CCNA para redes Cisco', 'Redes y Telecomunicaciones'],
    ['Fibra Óptica - Fusiones y OTDR', 'curso', 'reskilling', 'https://www.udemy.com/course/fiber-optic', 'Instalación y certificación de fibra óptica', 'Redes y Telecomunicaciones'],
    ['Cableado Estructurado TIA/EIA-568', 'articulo', 'upskilling', 'https://www.bicsi.org/training', 'Normativa de cableado estructurado TIA/EIA-568', 'Redes y Telecomunicaciones'],
];

$stmt = $pdo->prepare("INSERT INTO recursos_aprendizaje (id_usuario, titulo, tipo, categoria, url, descripcion, completado, carrera) VALUES (NULL, ?, ?, ?, ?, ?, 0, ?)");

$todos = array_merge($globales, $por_carrera);
$ok = 0; $fail = 0;
foreach ($todos as $r) {
    try {
        $stmt->execute($r);
        $ok++;
    } catch (PDOException $e) {
        $log[] = "⚠️ Error: " . $e->getMessage() . " — " . $r[0];
        $fail++;
    }
}
$log[] = "✅ $ok recursos insertados correctamente." . ($fail ? " ⚠️ $fail errores." : "");

echo "<!DOCTYPE html><html><head><meta charset='utf-8'><title>Migración</title></head><body>";
echo "<pre style='font-family:monospace;padding:20px;background:#1e293b;color:#e2e8f0;border-radius:12px;margin:20px;'>";
echo "<strong style='font-size:1.2em;color:#38bdf8;'>Migración de Recursos de Aprendizaje</strong>\n\n";
foreach ($log as $l) echo $l . "\n";
echo "\n<strong style='color:#4ade80;'>✅ Migración completada.</strong>";
echo "\n\n<a href='/TalentTrack/modules/recursos/' style='color:#38bdf8;'>→ Ir a Recursos de Aprendizaje</a>";
echo "</pre></body></html>";
