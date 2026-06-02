# TalentTrack — Sistema de Empleabilidad y Desarrollo Profesional

**TECNO SUR S.A.**

Sistema web integral para fortalecer la inserción laboral de estudiantes técnicos mediante herramientas digitales de autoconocimiento, marca personal, CV optimizado, LinkedIn, elevator pitch, metas SMART y plan de carrera.

---

## 📋 Tabla de Contenidos

- [Descripción General](#descripción-general)
- [Problemática](#problemática)
- [Objetivos](#objetivos)
- [Módulos del Sistema](#módulos-del-sistema)
- [Arquitectura](#arquitectura)
- [Tecnologías](#tecnologías)
- [Base de Datos](#base-de-datos)
- [Instalación](#instalación)
- [Uso](#uso)
- [Ruta del Usuario](#ruta-del-usuario)
- [Autenticación](#autenticación)
- [Estructura del Proyecto](#estructura-del-proyecto)
- [Beneficios](#beneficios)
- [Contribución](#contribución)
- [Licencia](#licencia)

---

## Descripción General

**TalentTrack** es un sistema web progresivo y secuencial que guía al estudiante técnico a través de **7 módulos interconectados**, diseñados bajo un enfoque de *ruta de aprendizaje profesional*. Cada módulo debe completarse en orden, garantizando que el estudiante construya su perfil profesional de manera sólida y coherente.

El sistema permite a los estudiantes:
- Evaluar sus **competencias técnicas y blandas** mediante autodiagnóstico especializado por carrera.
- Definir su **propuesta de valor** y ventajas competitivas en el mercado laboral.
- Generar un **CV profesional en PDF** optimizado para sistemas ATS.
- Optimizar su **perfil LinkedIn** con guías prácticas.
- Diseñar su **elevator pitch** para entrevistas y presentaciones.
- Establecer **metas SMART** y un **plan de carrera** a 3 y 5 años.
- Acceder a **recursos de aprendizaje** personalizados según su perfil.

---

## Problemática

Los estudiantes técnicos de TECNO SUR S.A. poseen sólidos conocimientos técnicos pero presentan debilidades en:

1. **Autoconocimiento profesional:** Falta de identificación estructurada de fortalezas y áreas de mejora.
2. **Marca personal:** Ausencia de una propuesta de valor clara y diferenciadora.
3. **CV y LinkedIn:** Currículums no optimizados para sistemas ATS y perfiles digitales incompletos.
4. **Comunicación oral:** Dificultad para presentarse efectivamente en entrevistas.
5. **Planificación profesional:** Falta de metas concretas y proyección de carrera a mediano plazo.
6. **Adaptación al mercado:** Desconocimiento de las herramientas y canales de búsqueda laboral actuales.

TalentTrack aborda estas deficiencias mediante una ruta guiada que prepara al egresado para competir exitosamente en el mercado laboral técnico.

---

## Objetivos

### Objetivo General

Desarrollar e implementar un sistema web integral de empleabilidad y desarrollo profesional que permita a los estudiantes técnicos de TECNO SUR S.A. fortalecer sus competencias blandas, construir una marca personal sólida, planificar su carrera profesional y mejorar su inserción en el mercado laboral.

### Objetivos Específicos

1. Implementar un módulo de **autodiagnóstico** con preguntas estructuradas por especialidad técnica.
2. Desarrollar un módulo de **propuesta de valor** para definir propósito y ventajas competitivas.
3. Crear un **generador de CV** en formato PDF compatible con sistemas ATS.
4. Proveer una **guía de optimización LinkedIn** para el perfil técnico-industrial.
5. Implementar un módulo de **elevator pitch** con guion, duración y retroalimentación.
6. Desarrollar herramientas de **metas SMART** y **plan de carrera** a 3 y 5 años.
7. Establecer un **repositorio de recursos** personalizados según especialidad y resultados del autodiagnóstico.

---

## Módulos del Sistema

| # | Módulo | Descripción | Requisito |
|---|--------|-------------|-----------|
| 1 | **Autodiagnóstico** | Evaluación de competencias técnicas y blandas por especialidad. Preguntas escala 1-5, análisis FODA, nivel de inglés y autoevaluación general. | Ninguno |
| 2 | **Propuesta de Valor** | Definición de propósito profesional, visión, 3 ventajas competitivas y resumen de valor orientado al mercado laboral. | Autodiagnóstico |
| 3 | **CV y LinkedIn** | Formulario multi-paso para datos profesionales. Generación de PDF. Guía de optimización LinkedIn. | Propuesta de Valor |
| 4 | **Elevator Pitch** | Diseño de presentación profesional de 1 minuto: guion, duración, URL de video, feedback. | CV y LinkedIn |
| 5 | **Metas SMART** | 3 metas profesionales con estructura SMART y seguimiento de cumplimiento. | Elevator Pitch |
| 6 | **Plan de Carrera** | Proyección a 3 y 5 años con acciones, reskilling, upskilling, certificaciones, estrategias y mentoría. | Metas SMART |
| 7 | **Recursos** | Repositorio de cursos, videos y artículos según especialidad y resultados del autodiagnóstico. | Plan de Carrera |

> **Nota:** Los módulos están bloqueados secuencialmente. No se puede acceder a un módulo sin haber completado el anterior.

---

## Arquitectura

El sistema sigue un patrón **MVC simplificado** con:

- **Modelo:** MySQL/MariaDB con tablas relacionales.
- **Vista:** HTML+CSS+JavaScript con AdminLTE 3.
- **Controlador:** PHP 8 procedural con funciones helper centralizadas.

### Flujo de Datos

```
Usuario → Login/Registro → Dashboard → Módulo 1 → ... → Módulo 7
                                            ↓
                                     Progreso guardado
                                    en progreso_modulo
```

Cada módulo:
1. Verifica acceso (`verificar_acceso.php`).
2. Verifica que el módulo anterior esté completado (`verificarModuloAcceso()`).
3. Carga datos existentes desde la BD.
4. Procesa formularios POST (guardar/marcar completado).
5. Renderiza la interfaz con header/sidebar/footer comunes.

---

## Tecnologías

| Componente | Tecnología |
|------------|------------|
| **Frontend** | HTML5, CSS3, JavaScript, AdminLTE 3 (Bootstrap 4.6), Font Awesome 6 |
| **Backend** | PHP 8.3 (nativo, sin frameworks) |
| **Base de datos** | MySQL 8.0 / MariaDB 10.4 |
| **Generación PDF** | Dompdf 3.1 |
| **Autenticación** | Google OAuth 2.0, PHPMailer (SMTP) |
| **Gráficos** | Chart.js, SVG animado |
| **Notificaciones** | SweetAlert2 |
| **Librerías JS** | jQuery 3.7, Bootstrap 4.6, DataTables |
| **Servidor** | Apache (XAMPP / WampServer) |
| **Estilos** | CSS3 con variables, modo oscuro/claro |

---

## Base de Datos

**Base de datos:** `bdteconsur` (MySQL/MariaDB)

### Tablas Principales

| Tabla | Propósito |
|-------|-----------|
| `usuarios` | Datos de usuario: nombre, email, clave hash, especialidad, teléfono, institución, estado, fechas |
| `autodiagnostico` | Resultados generales del autodiagnóstico por usuario |
| `preguntas_autodiagnostico` | Banco de preguntas categorizadas por especialidad técnica |
| `respuestas_autodiagnostico` | Respuestas individuales de cada usuario a cada pregunta |
| `propuesta_valor` | Propósito, visión, ventajas competitivas y resumen de valor |
| `cv_perfil` | Datos completos del CV: experiencia, educación, habilidades, certificaciones, LinkedIn |
| `elevator_pitch` | Guion, duración, URL de video y feedback del pitch |
| `metas_smart` | 3 metas con estructura SMART completa |
| `plan_carrera` | Plan a 3 y 5 años con acciones, reskilling, upskilling, certificaciones |
| `progreso_modulo` | Estado de completado por módulo para cada usuario |
| `recursos_aprendizaje` | Recursos educativos globales y personalizados |
| `password_reset_codes` | Códigos de verificación para recuperación de contraseña |

### Diagrama de Relaciones

```
usuarios (1) ──→ (N) autodiagnostico
usuarios (1) ──→ (N) propuesta_valor
usuarios (1) ──→ (N) cv_perfil
usuarios (1) ──→ (N) elevator_pitch
usuarios (1) ──→ (N) metas_smart
usuarios (1) ──→ (N) plan_carrera
usuarios (1) ──→ (N) progreso_modulo
usuarios (1) ──→ (N) respuestas_autodiagnostico
preguntas_autodiagnostico (1) ──→ (N) respuestas_autodiagnostico
```

### Script de Instalación

El archivo `bdteconsur.sql` contiene la estructura completa de la base de datos con datos de ejemplo.

---

## Instalación

### Requisitos

- PHP 8.0 o superior
- MySQL 5.7+ / MariaDB 10.3+
- Apache con mod_rewrite
- Composer (para dependencias PHP)
- Extensión PHP: `curl`, `mbstring`, `pdo_mysql`, `openssl`

### Pasos

1. **Clonar el repositorio:**
   ```bash
   git clone https://github.com/tu-usuario/talenttrack.git
   cd talenttrack
   ```

2. **Configurar la base de datos:**
   - Crear una base de datos MySQL llamada `bdteconsur`.
   - Importar `bdteconsur.sql`:
     ```bash
     mysql -u root -p bdteconsur < bdteconsur.sql
     ```

3. **Configurar conexión:**
   Editar `conf/database.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'bdteconsur');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   ```

4. **Instalar dependencias PHP:**
   ```bash
   composer install
   ```

5. **Configurar Google OAuth (opcional):**
   Editar `conf/google_config.php` con tu Client ID y Secret de Google Cloud Console.

6. **Configurar correo SMTP (opcional):**
   Editar `conf/mail.php` con credenciales SMTP para recuperación de contraseña.

7. **Servir la aplicación:**
   - Copiar la carpeta a `C:\xampp\htdocs\TalentTrack` (XAMPP) o al `www` de WampServer.
   - Acceder vía: `http://localhost/TalentTrack/public/login.php`

---

## Uso

### Registro y Acceso

1. **Registro:**
   - Ir a `http://localhost/TalentTrack/public/login.php`
   - Hacer clic en **"Iniciar sesión con Google"** para registro automático.
   - O registrarse directamente con email y contraseña (no recomendado si se eliminó el enlace de registro).

2. **Completar perfil:**
   - Después del registro Google, el sistema redirige a `register.php?google=1`.
   - Seleccionar **especialidad técnica**, teléfono e institución.
   - Opcional: establecer una contraseña para acceso sin Google.

3. **Inicio de sesión:**
   - Email + contraseña, o
   - Google OAuth (clic en "Iniciar sesión con Google").

4. **Recuperación de contraseña:**
   - En login, clic en "¿Olvidaste tu contraseña?".
   - Ingresar email registrado → recibir código de 6 dígitos → resetear contraseña.

### Navegación

El dashboard principal muestra:
- **Barra de progreso general** con porcentaje de módulos completados.
- **Tarjetas de módulos** ordenadas secuencialmente, con indicador de bloqueado/completado.
- **Pregunta guía** del módulo actual.
- **Calendario** con la fecha actual.
- **Toggle de tema** oscuro/claro.

Cada módulo se accede desde el dashboard o desde la barra lateral.

---

## Ruta del Usuario

```
Registro (Google/email)
    │
    ▼
Completar Perfil (especialidad)
    │
    ▼
┌─────────────────────────────────────────────┐
│                 DASHBOARD                    │
│  Progreso: ████████░░ 70%                   │
│  Tarjetas de módulos con estado             │
└─────────────────────────────────────────────┘
    │
    ▼ (Secuencial, uno tras otro)
┌─────────────┐   ┌─────────────────┐
│ 1. AUTO-    │──▶│ 2. PROPUESTA    │──▶ ...
│ DIAGNÓSTICO │   │    DE VALOR     │
└─────────────┘   └─────────────────┘
                        │
┌─────────────┐   ┌────▼────────────┐
│ 3. CV Y     │──▶│ 4. ELEVATOR     │──▶ ...
│   LINKEDIN  │   │    PITCH        │
└─────────────┘   └─────────────────┘
                        │
┌─────────────┐   ┌────▼────────────┐   ┌──────────────┐
│ 5. METAS    │──▶│ 6. PLAN DE      │──▶│ 7. RECURSOS  │
│   SMART     │   │    CARRERA      │   │              │
└─────────────┘   └─────────────────┘   └──────────────┘
                                                │
                                                ▼
                                      ¡Perfil profesional
                                        completo!
```

---

## Autenticación

### Métodos Disponibles

1. **Email + Contraseña:**
   - Login con email y contraseña hasheada (bcrypt, `PASSWORD_DEFAULT`).
   - Recuperación mediante código de 6 dígitos enviado por correo SMTP.

2. **Google OAuth 2.0:**
   - Login con cuenta de Google.
   - Nuevos usuarios redirigidos a completar especialidad.
   - Usuarios existentes sin especialidad redirigidos a completar perfil.

### Flujo Google OAuth

```
Usuario → Clic "Iniciar sesión con Google"
              ↓
    Redirección a accounts.google.com
              ↓
    Usuario autoriza la aplicación
              ↓
    Google callback → google_callback.php
              ↓
       ┌──────┴──────┐
       ▼              ▼
   ¿Existe?       No existe
       │              │
       ▼              ▼
   ¿Tiene        Guardar datos
   especialidad?   temp en sesión
   ┌──┴──┐         │
   ▼     ▼         ▼
  Sí     No    register.php?google=1
   │     │         │
   ▼     ▼         ▼
Login  register.php
directo ?complete=1
```

### Seguridad

- Contraseñas hasheadas con `password_hash()` (bcrypt).
- Sesiones regeneradas con `session_regenerate_id()`.
- Protección contra sesiones fijas.
- Validación de datos del lado del servidor.
- URLs de módulos protegidas por verificación de acceso.
- Códigos de recuperación expiran a los 20 minutos.

---

## Estructura del Proyecto

```
TalentTrack/
├── bdteconsur.sql           # Backup completo de la base de datos
├── composer.json            # Dependencias PHP (Dompdf)
├── composer.lock
├── index.php                # Redirección al login
├── logo.png                 # Logo corporativo
│
├── conf/
│   ├── database.php         # Conexión PDO a MySQL
│   ├── google_config.php    # Credenciales Google OAuth
│   ├── mail.php             # Configuración SMTP (PHPMailer)
│   ├── verificar_acceso.php # Funciones: auth, progreso, módulos, orden
│   ├── cacert.pem           # Certificado SSL
│   ├── fix_encoding_recursos.sql
│   ├── fix_preguntas.php
│   ├── migrate_recursos.php
│   └── run_migration.php
│
├── docs/
│   └── proyecto_talenttrack.html  # Documentación formal del proyecto
│
├── includes/
│   ├── header.php           # Header común (sidebar, navbar)
│   ├── footer.php           # Footer común + scripts JS
│   └── sidebar.php          # Barra lateral con módulos
│
├── modules/
│   ├── autodiagnostico/
│   │   └── index.php        # Evaluación de competencias
│   ├── cv_perfil/
│   │   ├── index.php        # Formulario CV + LinkedIn + guía
│   │   ├── generar_pdf.php  # Generación de PDF profesional
│   │   ├── css/
│   │   │   └── style.css
│   │   └── js/
│   │       └── script.js
│   ├── elevator_pitch/
│   │   ├── index.php        # Guion, duración, feedback
│   │   ├── css/
│   │   │   └── style.css
│   │   └── js/
│   │       └── script.js
│   ├── metas_smart/
│   │   └── index.php        # 3 metas SMART
│   ├── plan_carrera/
│   │   └── index.php        # Plan a 3 y 5 años
│   ├── propuesta_valor/
│   │   └── index.php        # Propósito, visión, ventajas
│   └── recursos/
│       └── index.php        # Recursos de aprendizaje
│
├── public/
│   ├── css/
│   │   └── theme.css        # Tema oscuro/claro
│   ├── dashboard.php        # Panel principal con progreso
│   ├── login.php            # Inicio de sesión
│   ├── logout.php           # Cierre de sesión
│   ├── register.php         # Registro (Google y normal)
│   ├── forgot_password.php  # Recuperación de contraseña
│   ├── reset_password.php   # Reset con código
│   └── google_callback.php  # Callback OAuth Google
│
└── vendor/                  # Dependencias Composer
    ├── autoload.php
    └── dompdf/              # Librería Dompdf
```

---

## Beneficios

### Para los Estudiantes

- **Autoconocimiento:** Identifican sus fortalezas y áreas de mejora mediante una autoevaluación estructurada.
- **Marca personal:** Construyen una propuesta de valor sólida y diferenciadora para el mercado técnico.
- **CV profesional:** Obtienen un currículum optimizado para ATS en formato PDF descargable.
- **Planificación:** Definen metas SMART y un plan de carrera a 3-5 años con acciones concretas.
- **Preparación laboral:** Mejoran sus habilidades de comunicación oral y presentación profesional.
- **Aprendizaje continuo:** Acceden a recursos educativos personalizados según su perfil y necesidades.

### Para TECNO SUR S.A.

- **Egresados competitivos:** Estudiantes mejor preparados para el mercado laboral, elevando el prestigio institucional.
- **Seguimiento:** Monitoreo del progreso y preparación de los estudiantes para la inserción laboral.
- **Diferenciación:** Programa de empleabilidad innovador que agrega valor a la oferta educativa.
- **Vinculación empresa-egresado:** Canal digital para mantener contacto con egresados y apoyar su desarrollo profesional continuo.

---

## API de Funciones Helper

Todas las funciones compartidas están en `conf/verificar_acceso.php`:

| Función | Descripción |
|---------|-------------|
| `verificar_acceso()` | Redirige al login si no hay sesión activa |
| `checkProgreso($pdo, $id_usuario, $modulo)` | Verifica si un módulo está completado |
| `marcarCompletado($pdo, $id_usuario, $modulo)` | Marca un módulo como completado |
| `ordenModulos()` | Devuelve el orden secuencial de los 7 módulos |
| `modulosLista()` | Lista completa con label, icono, color y descripción |
| `moduloUrl($modulo)` | URL relativa del módulo |
| `moduloAnterior($modulo)` | Nombre del módulo anterior en la secuencia |
| `moduloBloqueado($pdo, $id_usuario, $modulo)` | Verifica si el módulo anterior está incompleto |
| `verificarModuloAcceso($pdo, $id_usuario, $modulo)` | Bloquea acceso si el módulo anterior no está completo |
| `preguntasGuia()` | Preguntas orientadoras por módulo |

---

## Personalización

### Especialidades Técnicas

Las especialidades disponibles se configuran en `public/register.php` (array `$carreras`). Para agregar una nueva:

```php
$carreras = [
    'Electricidad Industrial',
    'Automatización Industrial',
    // ... agregar aquí
];
```

### Preguntas de Autodiagnóstico

Las preguntas se almacenan en la tabla `preguntas_autodiagnostico` y se asignan por especialidad. Se pueden agregar, modificar o eliminar directamente en la base de datos.

### Recursos de Aprendizaje

Los recursos se gestionan desde la tabla `recursos_aprendizaje` y se filtran por especialidad y categoría del autodiagnóstico.

---

## Mantenimiento

### Agregar un Nuevo Módulo

1. Crear la tabla en la base de datos (en `bdteconsur.sql`).
2. Crear la carpeta en `modules/nuevo_modulo/` con `index.php`.
3. Agregar entrada en `ordenModulos()`, `modulosLista()`, `preguntasGuia()` en `conf/verificar_acceso.php`.
4. Agregar la pregunta guía correspondiente.
5. Verificar que `checkProgreso` y `marcarCompletado` se usen correctamente.

### Actualizar Dependencias

```bash
composer update
```

---

## Solución de Problemas

| Problema | Solución |
|----------|----------|
| Error de conexión BD | Verificar credenciales en `conf/database.php` y que MySQL esté corriendo |
| Google OAuth no funciona | Verificar Client ID/Secret en `conf/google_config.php` y URI de redirección en Google Cloud Console |
| No llegan correos de recuperación | Verificar configuración SMTP en `conf/mail.php`. Probar con puerto 465 SSL |
| PDF no se genera | Verificar que `vendor/autoload.php` exista. Ejecutar `composer install` |
| Módulo bloqueado | Completar el módulo anterior primero |
| Error "Undefined variable \$conexion" | Agregar `$conexion = $pdo;` después de `require_once '../../conf/database.php';` |

---

## Contribución

1. Hacer fork del repositorio.
2. Crear una rama para la funcionalidad (`git checkout -b feature/nueva-funcionalidad`).
3. Hacer commit de los cambios (`git commit -m 'Agrega nueva funcionalidad'`).
4. Hacer push a la rama (`git push origin feature/nueva-funcionalidad`).
5. Abrir un Pull Request.

---

## Licencia

© 2026 TECNO SUR S.A. Todos los derechos reservados.

Este proyecto es propiedad de TECNO SUR S.A. y fue desarrollado como parte del Programa de Empleabilidad y Desarrollo Profesional para estudiantes técnicos.

---

*Documentación generada el — Sistema TalentTrack v1.0*
