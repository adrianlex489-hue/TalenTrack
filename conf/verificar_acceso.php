<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function verificar_acceso(): void {
    if (!isset($_SESSION['id_usuario'])) {
        header('Location: /TalentTrack/public/login.php');
        exit;
    }
}

function checkProgreso(PDO $pdo, int $id_usuario, string $modulo): bool {
    try {
        $st = $pdo->prepare("SELECT completado FROM progreso_modulo WHERE id_usuario = ? AND modulo = ?");
        $st->execute([$id_usuario, $modulo]);
        $r = $st->fetchColumn();
        return $r !== false && (int)$r === 1;
    } catch (PDOException $e) {
        return false;
    }
}

function marcarCompletado(PDO $pdo, int $id_usuario, string $modulo): void {
    try {
        $st = $pdo->prepare("INSERT INTO progreso_modulo (id_usuario, modulo, completado, fecha_completado) VALUES (?, ?, 1, NOW()) ON DUPLICATE KEY UPDATE completado = 1, fecha_completado = NOW()");
        $st->execute([$id_usuario, $modulo]);
    } catch (PDOException $e) {
        error_log('Error marcar progreso: ' . $e->getMessage());
    }
}

function ordenModulos(): array {
    return [
        'autodiagnostico' => 1,
        'propuesta_valor' => 2,
        'cv_perfil'       => 3,
        'elevator_pitch'  => 4,
        'metas_smart'     => 5,
        'plan_carrera'    => 6,
        'recursos'        => 7,
    ];
}

function modulosLista(): array {
    return [
        'autodiagnostico' => ['label' => 'Autodiagnóstico', 'icon' => 'fas fa-clipboard-list', 'color' => 'teal', 'desc' => 'Evalúa tus competencias técnicas y blandas'],
        'propuesta_valor' => ['label' => 'Propuesta de Valor', 'icon' => 'fas fa-bullseye', 'color' => 'blue', 'desc' => 'Define tu propósito y ventajas competitivas'],
        'cv_perfil'       => ['label' => 'CV y LinkedIn', 'icon' => 'fas fa-file-alt', 'color' => 'purple', 'desc' => 'Crea tu CV optimizado y perfil digital'],
        'elevator_pitch'  => ['label' => 'Elevator Pitch', 'icon' => 'fas fa-microphone', 'color' => 'cyan', 'desc' => 'Diseña tu presentación profesional'],
        'metas_smart'     => ['label' => 'Metas SMART', 'icon' => 'fas fa-check-double', 'color' => 'green', 'desc' => 'Define metas específicas y medibles'],
        'plan_carrera'    => ['label' => 'Plan de Carrera', 'icon' => 'fas fa-road', 'color' => 'orange', 'desc' => 'Proyecta tu desarrollo a 3 años'],
        'recursos'        => ['label' => 'Recursos', 'icon' => 'fas fa-graduation-cap', 'color' => 'indigo', 'desc' => 'Cursos y herramientas de aprendizaje'],
    ];
}

function moduloUrl(string $modulo): string {
    return "/TalentTrack/modules/$modulo/";
}

function moduloAnterior(string $modulo): ?string {
    $orden = ordenModulos();
    $pos = $orden[$modulo] ?? null;
    if ($pos === null || $pos <= 1) return null;
    $anterior = array_search($pos - 1, $orden);
    return $anterior !== false ? $anterior : null;
}

function moduloBloqueado(PDO $pdo, int $id_usuario, string $modulo): bool {
    $orden = ordenModulos();
    $pos = $orden[$modulo] ?? null;
    if ($pos === null || $pos <= 1) return false;
    $anterior = moduloAnterior($modulo);
    if ($anterior === null) return false;
    return !checkProgreso($pdo, $id_usuario, $anterior);
}

function verificarModuloAcceso(PDO $pdo, int $id_usuario, string $modulo): void {
    if (moduloBloqueado($pdo, $id_usuario, $modulo)) {
        $orden = ordenModulos();
        $anterior = moduloAnterior($modulo);
        $mods = modulosLista();
        $label = $mods[$anterior]['label'] ?? $anterior;
        $_SESSION['error_modulo'] = "Debes completar «$label» antes de acceder a este módulo.";
        header('Location: /TalentTrack/public/dashboard.php');
        exit;
    }
}

function preguntasGuia(): array {
    return [
        'autodiagnostico' => [
            'num' => 1,
            'texto' => '¿Qué competencias técnicas y blandas debo fortalecer para mejorar mi empleabilidad y adaptarme a los requerimientos de TECNO SUR S.A.?',
            'ref' => 'Autoconocimiento',
        ],
        'propuesta_valor' => [
            'num' => 2,
            'texto' => '¿Cómo puedo definir un propósito profesional claro que me ayude a proyectar mi desarrollo a tres años?',
            'ref' => 'Propósito y Visión',
        ],
        'cv_perfil' => [
            'num' => 3,
            'texto' => '¿Qué elementos debe tener un CV y perfil digital (LinkedIn) para destacar frente a reclutadores en entornos técnicos?',
            'ref' => 'Marca Personal',
        ],
        'elevator_pitch' => [
            'num' => 5,
            'texto' => '¿Cómo puedo comunicar eficazmente mi propuesta de valor personal mediante un elevator pitch y una entrevista laboral?',
            'ref' => 'Comunicación Profesional',
        ],
        'metas_smart' => [
            'num' => 4,
            'texto' => '¿De qué manera el growth mindset y el aprendizaje continuo (reskilling y upskilling) pueden contribuir a mi crecimiento profesional?',
            'ref' => 'Planificación Estratégica',
        ],
        'plan_carrera' => [
            'num' => null,
            'texto' => 'Integra tu autodiagnóstico, propuesta de valor y metas SMART en un plan de desarrollo profesional a 3 años.',
            'ref' => 'Proyección Profesional',
        ],
        'recursos' => [
            'num' => null,
            'texto' => 'Material de apoyo para tu proceso de inserción laboral y desarrollo profesional continuo.',
            'ref' => 'Aprendizaje Continuo',
        ],
    ];
}
