<?php
require_once __DIR__ . "/../sesion.php";
require_once __DIR__ . "/../conexion.php";

date_default_timezone_set("America/Mazatlan");

function h($valor)
{
    return htmlspecialchars((string) ($valor ?? ""), ENT_QUOTES, "UTF-8");
}

$diasSemana = ["domingo", "lunes", "martes", "miércoles", "jueves", "viernes", "sábado"];
$meses = [
    1 => "enero", "febrero", "marzo", "abril", "mayo", "junio",
    "julio", "agosto", "septiembre", "octubre", "noviembre", "diciembre"
];

$fechaHoy = ucfirst($diasSemana[(int) date("w")]) . " " . date("j")
    . " de " . $meses[(int) date("n")] . " de " . date("Y");

$idUsuario = (int) $_SESSION["id_usuario"];

function obtenerUnaFila($conn, $sql, $idUsuario)
{
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $idUsuario);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    $fila = mysqli_fetch_assoc($resultado) ?: [];
    mysqli_stmt_close($stmt);

    return $fila;
}

function obtenerFilas($conn, $sql, $idUsuario)
{
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $idUsuario);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);

    $filas = [];
    while ($fila = mysqli_fetch_assoc($resultado)) {
        $filas[] = $fila;
    }

    mysqli_stmt_close($stmt);

    return $filas;
}

$usuario = obtenerUnaFila(
    $conn,
    "SELECT nombres, apellidos FROM usuario WHERE id_usuario = ? LIMIT 1",
    $idUsuario
);

$nombreEstudiante = trim(($usuario["nombres"] ?? "") . " " . ($usuario["apellidos"] ?? ""));
$primerNombre = explode(" ", trim($usuario["nombres"] ?? ""))[0] ?? "";

$preferencias = obtenerUnaFila(
    $conn,
    "SELECT * FROM preferencia_usuario WHERE id_usuario = ? LIMIT 1",
    $idUsuario
);

$preferencias = array_merge([
    "dias_estudio" => "Lun,Mar,Mié,Jue,Vie",
    "hora_inicio_estudio" => "18:00:00",
    "hora_fin_estudio" => "20:00:00",
    "resumen_diario" => 1,
    "formato_hora" => "24h"
], $preferencias);

$conteos = obtenerUnaFila(
    $conn,
    "SELECT
        COUNT(*) AS total,
        COALESCE(SUM(CASE WHEN estado = 'completada' THEN 1 ELSE 0 END), 0) AS completadas,
        COALESCE(SUM(CASE WHEN estado = 'pendiente' THEN 1 ELSE 0 END), 0) AS pendientes,
        COALESCE(SUM(CASE WHEN estado = 'en_progreso' THEN 1 ELSE 0 END), 0) AS en_curso
     FROM tarea
     WHERE id_usuario = ?",
    $idUsuario
);

$totalTareas = (int) ($conteos["total"] ?? 0);
$completadas = (int) ($conteos["completadas"] ?? 0);
$pendientes = (int) ($conteos["pendientes"] ?? 0);
$enCurso = (int) ($conteos["en_curso"] ?? 0);
$porCompletar = $pendientes + $enCurso;
$porcentajeGeneral = $totalTareas > 0
    ? (int) round(($completadas / $totalTareas) * 100)
    : 0;

$tareasHoy = obtenerFilas(
    $conn,
    "SELECT t.nombre, t.descripcion, t.hora_entrega, t.estado,
            m.nombre AS nombre_materia
     FROM tarea AS t
     LEFT JOIN materia AS m ON m.id_materia = t.id_materia
     WHERE t.id_usuario = ?
       AND t.fecha_entrega = CURDATE()
       AND t.estado IN ('pendiente', 'en_progreso')
     ORDER BY t.hora_entrega ASC",
    $idUsuario
);

$proximasEntregas = obtenerFilas(
    $conn,
    "SELECT t.nombre, t.fecha_entrega, t.hora_entrega, t.estado,
            m.nombre AS nombre_materia
     FROM tarea AS t
     LEFT JOIN materia AS m ON m.id_materia = t.id_materia
     WHERE t.id_usuario = ?
       AND t.fecha_entrega > CURDATE()
       AND t.estado IN ('pendiente', 'en_progreso')
     ORDER BY t.fecha_entrega ASC, t.hora_entrega ASC
     LIMIT 3",
    $idUsuario
);

$materias = obtenerFilas(
    $conn,
    "SELECT m.id_materia, m.nombre, m.profesor,
            COUNT(CASE WHEN t.estado IN ('pendiente', 'en_progreso') THEN 1 END) AS tareas_pendientes
     FROM materia AS m
     LEFT JOIN tarea AS t ON t.id_materia = m.id_materia
     WHERE m.id_usuario = ?
     GROUP BY m.id_materia, m.nombre, m.profesor
     ORDER BY m.nombre",
    $idUsuario
);

$totalMaterias = count($materias);

$formatearHora = static function ($hora) use ($preferencias) {
    if (empty($hora)) {
        return "";
    }

    $timestamp = strtotime($hora);
    if ($timestamp === false) {
        return "";
    }

    return ($preferencias["formato_hora"] ?? "24h") === "12h"
        ? date("g:i a", $timestamp)
        : date("H:i", $timestamp);
};

$nombreEstado = static function ($estado) {
    return $estado === "en_progreso" ? "En curso" : "Pendiente";
};

$diasEstudio = array_filter(
    array_map("trim", explode(",", $preferencias["dias_estudio"] ?? ""))
);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>EduTask</title>
    <link rel="stylesheet" href="styleInicio.css">
</head>
<body>

<div class="container">

    <aside class="sidebar">
        <h2 class="logo">EduTask</h2>

        <nav>
            <a class="active" href="#">Inicio</a>
            <a href="clases/clases.php">Clases</a>
            <a href="misTareas/misTareas.php">Mis tareas</a>
            <a href="configuacion/configuracion.php">Configuración</a>
            <a href="calendario/calendario.php">Calendario</a>
            <a href="progresoAcademico/progresoAcademico.php">Progreso académico</a>
        </nav>

        <div class="semester">
            <h4>Semestre actual</h4>
            <p>Agosto - diciembre 2026</p>
            <span><?= $totalMaterias ?> materias</span>
        </div>

        <a href="../salir.php" class="logout">Cerrar sesión</a>
    </aside>

    <main class="main-content">

        <header class="topbar">
            <span><?= h($fechaHoy) ?></span>
            <span><strong>Estudiante:</strong> <?= h($nombreEstudiante) ?></span>
        </header>

        <section class="welcome">
            <h1>Hola, <?= h($primerNombre) ?></h1>
            <p>Este es el resumen de tu planificación académica para hoy.</p>
        </section>

        <section class="stats">
            <div class="card stat">
                <p>Tareas registradas</p>
                <h2><?= $totalTareas ?></h2>
            </div>

            <div class="card stat">
                <p>Completadas</p>
                <h2><?= $completadas ?></h2>
            </div>

            <div class="card stat">
                <p>Por completar</p>
                <h2><?= $porCompletar ?></h2>
            </div>

            <div class="card stat">
                <p>Progreso general</p>
                <h2><?= $porcentajeGeneral ?>%</h2>
            </div>
        </section>

        <section class="dashboard">

            <div class="card tasks">
                <h3>Tareas del día</h3>

                <?php if ((int) $preferencias["resumen_diario"] === 1): ?>
                    <?php if ($tareasHoy): ?>
                        <?php foreach ($tareasHoy as $tarea): ?>
                            <div class="task">
                                <h4><?= h($tarea["nombre"]) ?></h4>
                                <span class="badge"><?= h($nombreEstado($tarea["estado"])) ?></span>
                                <p>
                                    <?= h($tarea["nombre_materia"] ?? "Sin materia") ?>
                                    <?php if ($formatearHora($tarea["hora_entrega"])): ?>
                                        · <?= h($formatearHora($tarea["hora_entrega"])) ?>
                                    <?php endif; ?>
                                </p>
                                <?php if (!empty($tarea["descripcion"])): ?>
                                    <p><?= h($tarea["descripcion"]) ?></p>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>No tienes entregas programadas para hoy.</p>
                    <?php endif; ?>
                <?php else: ?>
                    <p>El resumen diario está apagado en Configuración.</p>
                <?php endif; ?>

                <div class="study-schedule">
                    <h4>Tu horario de estudio</h4>
                    <p>
                        <?= h($formatearHora($preferencias["hora_inicio_estudio"])) ?>
                        – <?= h($formatearHora($preferencias["hora_fin_estudio"])) ?>
                    </p>
                    <p><?= h(implode(", ", $diasEstudio) ?: "Días no seleccionados") ?></p>
                </div>
            </div>

            <div class="card deliveries">
                <h3>Próximas entregas</h3>

                <?php if ($proximasEntregas): ?>
                    <?php foreach ($proximasEntregas as $tarea): ?>
                        <div class="delivery">
                            <strong><?= h($tarea["nombre"]) ?></strong>
                            <span><?= h($nombreEstado($tarea["estado"])) ?></span>
                            <p><?= h($tarea["nombre_materia"] ?? "Sin materia") ?></p>
                            <p>
                                <?= h(date("d/m/Y", strtotime($tarea["fecha_entrega"]))) ?>
                                <?php if ($formatearHora($tarea["hora_entrega"])): ?>
                                    · <?= h($formatearHora($tarea["hora_entrega"])) ?>
                                <?php endif; ?>
                            </p>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No tienes próximas entregas.</p>
                <?php endif; ?>
            </div>

            <div class="card subjects">
                <h3>Mis materias</h3>

                <?php if ($materias): ?>
                    <?php foreach ($materias as $materia): ?>
                        <?php $cantidad = (int) $materia["tareas_pendientes"]; ?>
                        <div class="subject">
                            <div>
                                <strong><?= h($materia["nombre"]) ?></strong>
                                <?php if (!empty($materia["profesor"])): ?>
                                    <p style="font-size: 12px; color: #6b7280; margin-top: 2px;">
                                        <?= h($materia["profesor"]) ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                            <span>
                                <?= $cantidad ?>
                                <?= $cantidad === 1 ? "tarea por completar" : "tareas por completar" ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Aún no tienes materias registradas.</p>
                <?php endif; ?>
            </div>

            <div class="card progress">
                <h3>Progreso académico</h3>

                <h2><?= $porcentajeGeneral ?>%</h2>

                <div class="progress-bar">
                    <div class="fill" style="width: <?= $porcentajeGeneral ?>%;"></div>
                </div>

                <p><?= $completadas ?> de <?= $totalTareas ?> tareas completadas</p>
                <p><?= $pendientes ?> pendientes · <?= $enCurso ?> en curso</p>
            </div>

        </section>

    </main>
</div>

</body>
</html>