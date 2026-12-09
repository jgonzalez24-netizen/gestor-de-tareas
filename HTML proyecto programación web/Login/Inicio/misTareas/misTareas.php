<?php
require_once __DIR__ . "/../../sesion.php";
require_once __DIR__ . "/../../conexion.php";

date_default_timezone_set("America/Mazatlan");

$diasSemana = ["domingo", "lunes", "martes", "miércoles", "jueves", "viernes", "sábado"];
$meses = [
    1 => "enero", "febrero", "marzo", "abril", "mayo", "junio",
    "julio", "agosto", "septiembre", "octubre", "noviembre", "diciembre"
];

$fechaHoy = ucfirst($diasSemana[(int) date("w")]) . " " . date("j")
    . " de " . $meses[(int) date("n")] . " de " . date("Y");

$idUsuario = (int) $_SESSION["id_usuario"];
$stmtUsuario = mysqli_prepare(
    $conn,
    "SELECT nombres, apellidos FROM usuario WHERE id_usuario = ? LIMIT 1"
);
mysqli_stmt_bind_param($stmtUsuario, "i", $idUsuario);
mysqli_stmt_execute($stmtUsuario);
$usuario = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtUsuario)) ?: [];
mysqli_stmt_close($stmtUsuario);

$nombreEstudiante = htmlspecialchars(
    trim(($usuario["nombres"] ?? "") . " " . ($usuario["apellidos"] ?? "")),
    ENT_QUOTES,
    "UTF-8"
);

function h($valor)
{
    return htmlspecialchars((string) ($valor ?? ""), ENT_QUOTES, "UTF-8");
}

$sqlMaterias = "SELECT id_materia, nombre FROM materia WHERE id_usuario = ? ORDER BY nombre";
$stmtMaterias = mysqli_prepare($conn, $sqlMaterias);
mysqli_stmt_bind_param($stmtMaterias, "i", $idUsuario);
mysqli_stmt_execute($stmtMaterias);
$resultadoMaterias = mysqli_stmt_get_result($stmtMaterias);

$materias = [];
while ($materia = mysqli_fetch_assoc($resultadoMaterias)) {
    $materias[] = $materia;
}
mysqli_stmt_close($stmtMaterias);

$buscar = trim($_GET["buscar"] ?? "");
$filtroMateria = $_GET["materia"] ?? "";
$filtroPrioridad = $_GET["prioridad"] ?? "";
$filtroFecha = $_GET["fecha"] ?? "";
$mensaje = trim($_GET["mensaje"] ?? "");

$sql = "
    SELECT t.id_tarea, t.id_materia, t.nombre, t.descripcion,
           t.fecha_entrega, t.hora_entrega, t.prioridad, t.estado,
           m.nombre AS nombre_materia,
           r.anticipacion_minutos
    FROM tarea AS t
    LEFT JOIN materia AS m ON m.id_materia = t.id_materia
    LEFT JOIN recordatorio AS r ON r.id_tarea = t.id_tarea AND r.activo = 1
    WHERE t.id_usuario = ?
";
$tipos = "i";
$parametros = [$idUsuario];

if ($buscar !== "") {
    $sql .= " AND (t.nombre LIKE ? OR t.descripcion LIKE ?)";
    $tipos .= "ss";
    $parametros[] = "%" . $buscar . "%";
    $parametros[] = "%" . $buscar . "%";
}

if ($filtroMateria !== "" && ctype_digit((string) $filtroMateria)) {
    $sql .= " AND t.id_materia = ?";
    $tipos .= "i";
    $parametros[] = (int) $filtroMateria;
}

$prioridadesPermitidas = ["baja", "media", "alta", "urgente"];
if (in_array($filtroPrioridad, $prioridadesPermitidas, true)) {
    $sql .= " AND t.prioridad = ?";
    $tipos .= "s";
    $parametros[] = $filtroPrioridad;
}

if ($filtroFecha !== "" && preg_match('/^\d{4}-\d{2}$/', $filtroFecha)) {
    $sql .= " AND DATE_FORMAT(t.fecha_entrega, '%Y-%m') = ?";
    $tipos .= "s";
    $parametros[] = $filtroFecha;
}

$sql .= " ORDER BY t.fecha_entrega ASC, t.hora_entrega ASC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, $tipos, ...$parametros);
mysqli_stmt_execute($stmt);
$resultadoTareas = mysqli_stmt_get_result($stmt);

$tareas = [];
while ($tarea = mysqli_fetch_assoc($resultadoTareas)) {
    $tareas[] = $tarea;
}
mysqli_stmt_close($stmt);

$tareaEdicion = null;
$idEdicion = filter_input(INPUT_GET, "editar", FILTER_VALIDATE_INT);

if ($idEdicion) {
    $sqlEdicion = "
        SELECT t.*, r.anticipacion_minutos
        FROM tarea AS t
        LEFT JOIN recordatorio AS r
            ON r.id_tarea = t.id_tarea AND r.activo = 1
        WHERE t.id_tarea = ? AND t.id_usuario = ?
        LIMIT 1
    ";
    $stmtEdicion = mysqli_prepare($conn, $sqlEdicion);
    mysqli_stmt_bind_param($stmtEdicion, "ii", $idEdicion, $idUsuario);
    mysqli_stmt_execute($stmtEdicion);
    $resultadoEdicion = mysqli_stmt_get_result($stmtEdicion);
    $tareaEdicion = mysqli_fetch_assoc($resultadoEdicion);
    mysqli_stmt_close($stmtEdicion);
}

$conteo = count($tareas);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>EduTask</title>
    <link rel="stylesheet" href="styleMisTareas.css">
</head>
<body>

<div class="container">

    <aside class="sidebar">
        <h2 class="logo">EduTask</h2>

        <nav>
            <a href="../inicio.php">Inicio</a>
            <a href="../clases/clases.php">Clases</a>
            <a class="active" href="misTareas.php">Mis tareas</a>
            <a href="../configuacion/configuracion.php">Configuración</a>
            <a href="../calendario/calendario.php">Calendario</a>
            <a href="../progresoAcademico/progresoAcademico.php">Progreso académico</a>
        </nav>

        <div class="semester">
            <h4>Semestre actual</h4>
            <p>Agosto - diciembre 2026</p>
            <span><?= count($materias) ?> materias</span>
        </div>

        <a href="../../salir.php" class="logout">Cerrar sesión</a>
    </aside>

    <main class="main-content">

        <header class="topbar">
          <span><?= htmlspecialchars($fechaHoy, ENT_QUOTES, "UTF-8") ?></span>
            <span><strong>Estudiante:</strong> <?= $nombreEstudiante ?></span>
        </header>

        <section class="page-header">
            <div>
                <h1>Mis tareas</h1>
                <p><?= $conteo ?> tareas encontradas</p>
            </div>
            <button type="button" class="btn-add" id="abrirModal">+ Agregar tarea</button>
        </section>

        <?php if ($mensaje !== ""): ?>
            <div class="alerta" role="alert" style="margin: 0 0 18px; padding: 12px 16px; border-radius: 8px; background: #dcfce7; color: #166534;">
                <?= h($mensaje) ?>
            </div>
        <?php endif; ?>

        <section class="tasks-layout">

            <div class="tasks-left">
                <div class="card filters">
                    <form method="GET" action="misTareas.php">
                        <input
                            type="text"
                            name="buscar"
                            placeholder="Buscar por nombre o descripción"
                            value="<?= h($buscar) ?>">

                        <div class="filters-row">
                            <div class="filter-group">
                                <label for="filtroMateria">Materia</label>
                                <select id="filtroMateria" name="materia">
                                    <option value="">Todas</option>
                                    <?php foreach ($materias as $materia): ?>
                                        <option value="<?= (int) $materia["id_materia"] ?>"
                                            <?= (string) $filtroMateria === (string) $materia["id_materia"] ? "selected" : "" ?>>
                                            <?= h($materia["nombre"]) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="filter-group">
                                <label for="filtroPrioridad">Prioridad</label>
                                <select id="filtroPrioridad" name="prioridad">
                                    <option value="">Todas</option>
                                    <?php foreach (["baja", "media", "alta", "urgente"] as $prioridad): ?>
                                        <option value="<?= $prioridad ?>" <?= $filtroPrioridad === $prioridad ? "selected" : "" ?>>
                                            <?= ucfirst($prioridad) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="filter-group">
                                <label for="filtroFecha">Fecha</label>
                                <input type="month" id="filtroFecha" name="fecha" value="<?= h($filtroFecha) ?>">
                            </div>
                        </div>

                        <button type="submit" class="btn-primary">Filtrar</button>
                        <a href="misTareas.php">Limpiar filtros</a>
                    </form>
                </div>

                <div class="card task-list-card">
                    <div class="list-header">
                        <h3>Mis tareas · <?= $conteo ?> encontradas</h3>
                    </div>

                    <?php if (!$tareas): ?>
                        <p>No hay tareas que coincidan con los filtros.</p>
                    <?php else: ?>
                        <?php foreach ($tareas as $tarea): ?>
                            <div class="task-item">
                                <div class="task-info">
                                    <form method="POST" action="estado_tarea.php">
                                        <input type="hidden" name="id_tarea" value="<?= (int) $tarea["id_tarea"] ?>">
                                        <input
                                            type="checkbox"
                                            aria-label="Marcar tarea completada"
                                            <?= $tarea["estado"] === "completada" ? "checked" : "" ?>
                                            onchange="this.form.submit()">
                                    </form>

                                    <div>
                                        <h4><?= h($tarea["nombre"]) ?></h4>
                                        <p>
                                            <?= h($tarea["nombre_materia"] ?? "Sin materia") ?>
                                            · <?= h($tarea["fecha_entrega"]) ?>
                                            <?php if ($tarea["hora_entrega"]): ?>
                                                · <?= h(substr($tarea["hora_entrega"], 0, 5)) ?>
                                            <?php endif; ?>
                                        </p>
                                        <?php if ($tarea["descripcion"]): ?>
                                            <p><?= h($tarea["descripcion"]) ?></p>
                                        <?php endif; ?>
                                        <div class="task-meta">
                                            <span class="badge">Prioridad: <?= h(ucfirst($tarea["prioridad"])) ?></span>
                                            <span class="badge">Estado: <?= h($tarea["estado"]) ?></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="task-actions">
                                    <a class="action-edit" href="misTareas.php?editar=<?= (int) $tarea["id_tarea"] ?>">Editar</a>
                                    <form method="POST" action="eliminar_tarea.php" onsubmit="return confirm('¿Eliminar esta tarea?');">
                                        <input type="hidden" name="id_tarea" value="<?= (int) $tarea["id_tarea"] ?>">
                                        <button type="submit" class="action-delete">Eliminar</button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>

                    <div class="list-footer">
                        Mostrando <?= $conteo ?> tareas
                    </div>
                </div>
            </div>

            <div class="tasks-right">
                <div class="card">
                    <h3><?= $tareaEdicion ? "Editar tarea" : "Crear o editar tarea" ?></h3>

                    <form method="POST" action="<?= $tareaEdicion ? 'editar_tarea.php' : 'agregar_tarea.php' ?>">
                        <input type="hidden" name="id_tarea" value="<?= (int) ($tareaEdicion["id_tarea"] ?? 0) ?>">

                        <div class="form-group">
                            <label for="panelNombre">Nombre *</label>
                            <input id="panelNombre" type="text" name="nombre" required value="<?= h($tareaEdicion["nombre"] ?? "") ?>">
                        </div>

                        <div class="form-group">
                            <label for="panelDescripcion">Descripción</label>
                            <textarea id="panelDescripcion" name="descripcion"><?= h($tareaEdicion["descripcion"] ?? "") ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="panelMateria">Materia</label>
                            <select id="panelMateria" name="id_materia">
                                <option value="">Sin materia</option>
                                <?php foreach ($materias as $materia): ?>
                                    <option value="<?= (int) $materia["id_materia"] ?>"
                                        <?= (string) ($tareaEdicion["id_materia"] ?? "") === (string) $materia["id_materia"] ? "selected" : "" ?>>
                                        <?= h($materia["nombre"]) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="double-field">
                            <div class="form-group">
                                <label for="panelFecha">Fecha de entrega *</label>
                                <input id="panelFecha" type="date" name="fecha_entrega" required value="<?= h($tareaEdicion["fecha_entrega"] ?? "") ?>">
                            </div>
                            <div class="form-group">
                                <label for="panelHora">Hora de entrega</label>
                                <input id="panelHora" type="time" name="hora_entrega" value="<?= h(isset($tareaEdicion["hora_entrega"]) ? substr($tareaEdicion["hora_entrega"], 0, 5) : "") ?>">
                            </div>
                        </div>

                        <div class="double-field">
                            <div class="form-group">
                                <label for="panelPrioridad">Prioridad</label>
                                <select id="panelPrioridad" name="prioridad">
                                    <?php foreach (["baja", "media", "alta", "urgente"] as $prioridad): ?>
                                        <option value="<?= $prioridad ?>" <?= ($tareaEdicion["prioridad"] ?? "media") === $prioridad ? "selected" : "" ?>>
                                            <?= ucfirst($prioridad) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="panelEstado">Estado</label>
                                <select id="panelEstado" name="estado">
                                    <?php foreach (["pendiente", "en_progreso", "completada", "cancelada"] as $estado): ?>
                                        <option value="<?= $estado ?>" <?= ($tareaEdicion["estado"] ?? "pendiente") === $estado ? "selected" : "" ?>>
                                            <?= ucfirst(str_replace("_", " ", $estado)) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="panelRecordatorio">Recordatorio</label>
                            <select id="panelRecordatorio" name="recordatorio">
                                <option value="0">Sin recordatorio</option>
                                <option value="60" <?= (int) ($tareaEdicion["anticipacion_minutos"] ?? 0) === 60 ? "selected" : "" ?>>1 hora antes</option>
                                <option value="1440" <?= (int) ($tareaEdicion["anticipacion_minutos"] ?? 0) === 1440 ? "selected" : "" ?>>1 día antes</option>
                            </select>
                        </div>

                        <div class="form-buttons">
                            <?php if ($tareaEdicion): ?>
                                <a href="misTareas.php" class="btn-secondary">Cancelar</a>
                            <?php else: ?>
                                <button type="reset" class="btn-secondary">Cancelar</button>
                            <?php endif; ?>
                            <button type="submit" class="btn-primary">Guardar tarea</button>
                        </div>
                    </form>
                </div>
            </div>

        </section>
    </main>
</div>

<!-- Modal de agregar tarea -->
<div id="modalNuevaTarea" class="modal">
    <div class="modal-contenido">
        <span class="cerrar">&times;</span>
        <h2>Agregar nueva tarea</h2>

        <form id="formTarea" method="POST" action="agregar_tarea.php">
            <div class="form-group">
                <label for="modalNombre">Nombre *</label>
                <input id="modalNombre" type="text" name="nombre" required>
            </div>

            <div class="form-group">
                <label for="modalDescripcion">Descripción</label>
                <textarea id="modalDescripcion" name="descripcion"></textarea>
            </div>

            <div class="form-group">
                <label for="modalMateria">Materia</label>
                <select id="modalMateria" name="id_materia">
                    <option value="">Sin materia</option>
                    <?php foreach ($materias as $materia): ?>
                        <option value="<?= (int) $materia["id_materia"] ?>"><?= h($materia["nombre"]) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="double-field">
                <div class="form-group">
                    <label for="modalFecha">Fecha de entrega *</label>
                    <input id="modalFecha" type="date" name="fecha_entrega" required>
                </div>
                <div class="form-group">
                    <label for="modalHora">Hora</label>
                    <input id="modalHora" type="time" name="hora_entrega">
                </div>
            </div>

            <div class="double-field">
                <div class="form-group">
                    <label for="modalPrioridad">Prioridad</label>
                    <select id="modalPrioridad" name="prioridad">
                        <option value="baja">Baja</option>
                        <option value="media" selected>Media</option>
                        <option value="alta">Alta</option>
                        <option value="urgente">Urgente</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="modalEstado">Estado</label>
                    <select id="modalEstado" name="estado">
                        <option value="pendiente">Pendiente</option>
                        <option value="en_progreso">En progreso</option>
                        <option value="completada">Completada</option>
                        <option value="cancelada">Cancelada</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="modalRecordatorio">Recordatorio</label>
                <select id="modalRecordatorio" name="recordatorio">
                    <option value="0">Sin recordatorio</option>
                    <option value="60">1 hora antes</option>
                    <option value="1440">1 día antes</option>
                </select>
            </div>

            <div class="form-buttons">
                <button type="button" class="btn-secondary" id="cancelarModal">Cancelar</button>
                <button type="submit" class="btn-primary">Guardar tarea</button>
            </div>
        </form>
    </div>
</div>

<script>
const modal = document.getElementById("modalNuevaTarea");

document.getElementById("abrirModal").addEventListener("click", () => {
    modal.style.display = "flex";
});

document.querySelector(".cerrar").addEventListener("click", () => {
    modal.style.display = "none";
});

document.getElementById("cancelarModal").addEventListener("click", () => {
    modal.style.display = "none";
});

window.addEventListener("click", (event) => {
    if (event.target === modal) {
        modal.style.display = "none";
    }
});

document.querySelectorAll(
    '#filtroMateria, #filtroPrioridad, #filtroFecha'
).forEach((control) => {
    control.addEventListener("change", () => control.form.submit());
});
</script>

</body>
</html>