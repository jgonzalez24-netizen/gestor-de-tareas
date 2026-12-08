<?php
require_once __DIR__ . "/../../sesion.php";
require_once __DIR__ . "/../../conexion.php";

$idUsuario = (int) $_SESSION["id_usuario"];

$stmtUsuario = mysqli_prepare(
    $conn,
    "SELECT nombres, apellidos FROM usuario WHERE id_usuario = ? LIMIT 1"
);
mysqli_stmt_bind_param($stmtUsuario, "i", $idUsuario);
mysqli_stmt_execute($stmtUsuario);
$usuario = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtUsuario)) ?: [];
mysqli_stmt_close($stmtUsuario);

$nombreEstudiante = trim(
    ($usuario["nombres"] ?? "") . " " . ($usuario["apellidos"] ?? "")
);

$sqlMaterias = "
    SELECT
        m.id_materia,
        m.nombre,
        COUNT(t.id_tarea) AS total,
        COALESCE(SUM(CASE WHEN t.estado = 'completada' THEN 1 ELSE 0 END), 0) AS completadas,
        COALESCE(SUM(CASE WHEN t.estado IN ('pendiente', 'en_progreso') THEN 1 ELSE 0 END), 0) AS por_completar
    FROM materia AS m
    LEFT JOIN tarea AS t ON t.id_materia = m.id_materia
    WHERE m.id_usuario = ?
    GROUP BY m.id_materia, m.nombre
    ORDER BY m.nombre
";

$stmtMaterias = mysqli_prepare($conn, $sqlMaterias);
mysqli_stmt_bind_param($stmtMaterias, "i", $idUsuario);
mysqli_stmt_execute($stmtMaterias);
$resultadoMaterias = mysqli_stmt_get_result($stmtMaterias);

$materias = [];
$totalTareas = 0;
$totalCompletadas = 0;
$totalPorCompletar = 0;

while ($materia = mysqli_fetch_assoc($resultadoMaterias)) {
    $materia["total"] = (int) $materia["total"];
    $materia["completadas"] = (int) $materia["completadas"];
    $materia["por_completar"] = (int) $materia["por_completar"];

    $materia["porcentaje"] = $materia["total"] > 0
        ? (int) round(($materia["completadas"] / $materia["total"]) * 100)
        : 0;

    $totalTareas += $materia["total"];
    $totalCompletadas += $materia["completadas"];
    $totalPorCompletar += $materia["por_completar"];

    $materias[] = $materia;
}

mysqli_stmt_close($stmtMaterias);
$totalMaterias = count($materias);

$sqlTareasSueltas = "
    SELECT
        COUNT(*) AS total,
        COALESCE(SUM(CASE WHEN estado = 'completada' THEN 1 ELSE 0 END), 0) AS completadas,
        COALESCE(SUM(CASE WHEN estado IN ('pendiente', 'en_progreso') THEN 1 ELSE 0 END), 0) AS por_completar
    FROM tarea
    WHERE id_usuario = ? AND id_materia IS NULL
";

$stmtSueltas = mysqli_prepare($conn, $sqlTareasSueltas);
mysqli_stmt_bind_param($stmtSueltas, "i", $idUsuario);
mysqli_stmt_execute($stmtSueltas);
$tareasSueltas = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtSueltas)) ?: [];
mysqli_stmt_close($stmtSueltas);

$totalTareas += (int) ($tareasSueltas["total"] ?? 0);
$totalCompletadas += (int) ($tareasSueltas["completadas"] ?? 0);
$totalPorCompletar += (int) ($tareasSueltas["por_completar"] ?? 0);

$porcentajeGeneral = $totalTareas > 0
    ? (int) round(($totalCompletadas / $totalTareas) * 100)
    : 0;


$sqlTareas = "
    SELECT nombre, estado, fecha_entrega, hora_entrega
    FROM tarea
    WHERE id_usuario = ?
      AND estado IN ('completada', 'pendiente', 'en_progreso')
    ORDER BY fecha_entrega ASC, hora_entrega ASC
";

$stmtTareas = mysqli_prepare($conn, $sqlTareas);
mysqli_stmt_bind_param($stmtTareas, "i", $idUsuario);
mysqli_stmt_execute($stmtTareas);
$resultadoTareas = mysqli_stmt_get_result($stmtTareas);

$tareasCompletadas = [];
$tareasPorCompletar = [];

while ($tarea = mysqli_fetch_assoc($resultadoTareas)) {
    if ($tarea["estado"] === "completada") {
        $tareasCompletadas[] = $tarea;
    } else {
        $tareasPorCompletar[] = $tarea;
    }
}

mysqli_stmt_close($stmtTareas);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>EduTask</title>
    <link rel="stylesheet" href="styleProgresoAcademico.css">
</head>
<body>

<div class="container">

    <!-- Sidebar -->
    <aside class="sidebar">
        <h2 class="logo">EduTask</h2>

        <nav>
            <a href="../inicio.php">Inicio</a>
            <a href="../clases/clases.php">Clases</a>
            <a href="../misTareas/misTareas.php">Mis tareas</a>
            <a href="../configuacion/configuracion.php">Configuración</a>
            <a href="../calendario/calendario.php">Calendario</a>
            <a class="active" href="progresoAcademico.php">Progreso académico</a>
        </nav>

        <div class="semester">
            <h4>Semestre actual</h4>
            <p>Agosto - diciembre 2026</p>
            <span><?= $totalMaterias ?> materias</span>
        </div>

        <a href="../../salir.php" class="logout">Cerrar sesión</a>
    </aside>

    <!-- Main -->
    <main class="main-content">

        <header class="topbar">
            <span><?= h($fechaHoy) ?></span>
            <span><strong>Estudiante:</strong> <?= h($nombreEstudiante) ?></span>
        </header>

        <section class="page-header">
            <h1>Progreso académico</h1>
            <p>
                Resumen de las tareas registradas ·
                Semestre agosto-diciembre 2026
            </p>
        </section>

        <section class="stats">
            <div class="card stat">
                <p>Tareas registradas</p>
                <h2><?= $totalTareas ?></h2>
            </div>

            <div class="card stat">
                <p>Completadas</p>
                <h2><?= $totalCompletadas ?></h2>
            </div>

            <div class="card stat">
                <p>Por completar</p>
                <h2><?= $totalPorCompletar ?></h2>
            </div>

            <div class="card stat">
                <p>Progreso general</p>
                <h2><?= $porcentajeGeneral ?>%</h2>
            </div>
        </section>

        <section class="card progress-subjects">
            <h3>Progreso por materia</h3>

            <table>
                <thead>
                    <tr>
                        <th>Materia</th>
                        <th>Completadas</th>
                        <th>Por completar</th>
                        <th>Avance</th>
                        <th>Detalle</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if ($materias): ?>
                        <?php foreach ($materias as $materia): ?>
                            <tr>
                                <td><?= h($materia["nombre"]) ?></td>
                                <td>
                                    <?= $materia["completadas"] ?>
                                    de <?= $materia["total"] ?>
                                </td>
                                <td><?= $materia["por_completar"] ?></td>
                               <td>
                                <div class="progress-inline">
                                    <div class="progress-bar">
                                        <div
                                            class="fill"
                                            style="width:<?= $materia["porcentaje"] ?>%">
                                        </div>
                                    </div>
                                    <span><?= $materia["porcentaje"] ?>%</span>
                                </div>
                            </td>
                                <td>
                                    <a
                                        class="btn-detail"
                                        href="../misTareas/misTareas.php?materia=<?= (int) $materia["id_materia"] ?>">
                                        Ver detalles
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5">Aún no tienes materias registradas.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>

        <section class="bottom-progress">

            <div class="card completed">
                <h3>Tareas completadas</h3>

                <?php if ($tareasCompletadas): ?>
                    <?php foreach ($tareasCompletadas as $tarea): ?>
                        <div class="delivery">
                            <strong><?= h($tarea["nombre"]) ?></strong>
                            <span>Completada</span>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Aún no tienes tareas completadas.</p>
                <?php endif; ?>
            </div>

            <div class="card pending-tasks">
                <h3>Tareas por completar</h3>

                <?php if ($tareasPorCompletar): ?>
                    <?php foreach ($tareasPorCompletar as $tarea): ?>
                        <div class="delivery">
                            <strong><?= h($tarea["nombre"]) ?></strong>
                            <span>
                                <?= $tarea["estado"] === "en_progreso" ? "En curso" : "Pendiente" ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No tienes tareas pendientes o en curso.</p>
                <?php endif; ?>
            </div>

        </section>

    </main>
</div>

</body>
</html>