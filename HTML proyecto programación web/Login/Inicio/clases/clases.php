<?php
require_once __DIR__ . "/../../sesion.php";
require_once __DIR__ . "/../../conexion.php";

date_default_timezone_set("America/Mazatlan");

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

$diasSemana = ["domingo", "lunes", "martes", "miércoles", "jueves", "viernes", "sábado"];
$meses = [
    1 => "enero", "febrero", "marzo", "abril", "mayo", "junio",
    "julio", "agosto", "septiembre", "octubre", "noviembre", "diciembre"
];
$fechaHoy = ucfirst($diasSemana[(int) date("w")]) . " " . date("j") .
    " de " . $meses[(int) date("n")] . " de " . date("Y");

$sql = "
    SELECT m.id_materia, m.nombre, m.profesor, m.descripcion,
           h.id_horario, h.dia_semana, h.hora_inicio, h.hora_fin, h.aula
    FROM materia AS m
    LEFT JOIN horario_clase AS h ON h.id_materia = m.id_materia
    WHERE m.id_usuario = ?
    ORDER BY m.id_materia,
        FIELD(h.dia_semana, 'lunes', 'martes', 'miercoles', 'jueves',
              'viernes', 'sabado', 'domingo'),
        h.hora_inicio
";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $idUsuario);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);

$materias = [];
while ($fila = mysqli_fetch_assoc($resultado)) {
    $id = (int) $fila["id_materia"];

    if (!isset($materias[$id])) {
        $materias[$id] = [
            "id_materia" => $id,
            "nombre" => $fila["nombre"],
            "profesor" => $fila["profesor"],
            "descripcion" => $fila["descripcion"],
            "horarios" => []
        ];
    }

    if ($fila["id_horario"] !== null) {
        $materias[$id]["horarios"][] = [
            "dia_semana" => $fila["dia_semana"],
            "hora_inicio" => $fila["hora_inicio"],
            "hora_fin" => $fila["hora_fin"],
            "aula" => $fila["aula"]
        ];
    }
}
mysqli_stmt_close($stmt);

$materias = array_values($materias);
$totalMaterias = count($materias);

$dias = [
    "lunes" => "Lunes",
    "martes" => "Martes",
    "miercoles" => "Miércoles",
    "jueves" => "Jueves",
    "viernes" => "Viernes",
    "sabado" => "Sábado",
    "domingo" => "Domingo"
];

function h($valor)
{
    return htmlspecialchars((string) ($valor ?? ""), ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduTask - Clases</title>
    <link rel="stylesheet" href="styleClases.css">
</head>
<body>

<div class="container">
    <aside class="sidebar">
        <h2 class="logo">EduTask</h2>

        <nav>
            <a href="../inicio.php">Inicio</a>
            <a class="active" href="clases.php">Clases</a>
            <a href="../misTareas/misTareas.php">Mis tareas</a>
            <a href="../configuacion/configuracion.php">Configuración</a>
            <a href="../calendario/calendario.php">Calendario</a>
            <a href="../progresoAcademico/progresoAcademico.php">Progreso académico</a>
        </nav>

        <div class="semester">
            <h4>Semestre actual</h4>
            <p>Agosto - diciembre 2026</p>
            <span><?= $totalMaterias ?> materias</span>
        </div>

        <a href="../../salir.php" class="logout">Cerrar sesión</a>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <span><?= h($fechaHoy) ?></span>
            <span><strong>Estudiante:</strong> <?= $nombreEstudiante ?></span>
        </header>

        <section class="page-header">
            <div>
                <h1>Clases y materias</h1>
                <p><?= $totalMaterias ?> materias registradas · Semestre Agosto - Diciembre 2026</p>
            </div>
            <button type="button" class="btn-primary" id="abrirModalMateria">+ Agregar materia</button>
        </section>

        <section class="tasks-grid">
            <?php if ($totalMaterias === 0): ?>
                <p>Aún no tienes materias registradas.</p>
            <?php else: ?>
                <?php foreach ($materias as $materia): ?>
                    <div class="task-card">
                        <div class="subject-header">
                            <h3><?= h($materia["nombre"]) ?></h3>
                            <span class="badge"><?= count($materia["horarios"]) ?> horarios</span>
                        </div>

                        <p><strong>Docente:</strong> <?= h($materia["profesor"] ?: "Sin asignar") ?></p>
                        <p><strong>Descripción:</strong> <?= h($materia["descripcion"] ?: "Sin descripción") ?></p>

                        <?php if ($materia["horarios"]): ?>
                            <?php foreach ($materia["horarios"] as $horario): ?>
                                <p>
                                    <strong><?= h($dias[$horario["dia_semana"]] ?? $horario["dia_semana"]) ?>:</strong>
                                    <?= h(substr($horario["hora_inicio"], 0, 5)) ?> -
                                    <?= h(substr($horario["hora_fin"], 0, 5)) ?>
                                    · <?= h($horario["aula"] ?: "Sin aula") ?>
                                </p>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p><strong>Horario:</strong> Sin horario registrado</p>
                        <?php endif; ?>

                        <div class="actions">
                            <button type="button" class="btn-edit"
                                onclick="editarMateria(this)"
                                data-id="<?= (int) $materia["id_materia"] ?>"
                                data-nombre="<?= h($materia["nombre"]) ?>"
                                data-profesor="<?= h($materia["profesor"]) ?>"
                                data-descripcion="<?= h($materia["descripcion"]) ?>"
                                data-horarios="<?= h(json_encode($materia["horarios"], JSON_UNESCAPED_UNICODE)) ?>">
                                Editar
                            </button>

                            <form method="POST" action="eliminar_clases.php"
                                  onsubmit="return confirm('¿Eliminar esta materia?');">
                                <input type="hidden" name="id_materia" value="<?= (int) $materia["id_materia"] ?>">
                                <button type="submit" class="btn-delete">Eliminar</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>

        <section class="card weekly-summary">
            <h3>Horario semanal</h3>
            <div class="week-grid">
                <?php foreach ($dias as $diaClave => $diaNombre): ?>
                    <div class="day">
                        <h4><?= h($diaNombre) ?></h4>
                        <?php
                        $hayHorario = false;
                        foreach ($materias as $materia):
                            foreach ($materia["horarios"] as $horario):
                                if ($horario["dia_semana"] === $diaClave):
                                    $hayHorario = true;
                        ?>
                                    <div class="schedule-item">
                                        <span class="schedule-time">
                                            <?= h(substr($horario["hora_inicio"], 0, 5)) ?> -
                                            <?= h(substr($horario["hora_fin"], 0, 5)) ?>
                                        </span>
                                        <span class="schedule-subject"><?= h($materia["nombre"]) ?></span>
                                        <span><?= h($horario["aula"] ?: "") ?></span>
                                    </div>
                        <?php
                                endif;
                            endforeach;
                        endforeach;
                        if (!$hayHorario):
                        ?>
                            <p>Sin clases</p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </main>
</div>

<div id="modalMateria" class="modal">
    <div class="modal-contenido">
        <span class="cerrarMateria">&times;</span>
        <h2 id="tituloModal">Agregar nueva materia</h2>

        <form id="formMateria" method="POST" action="agregar_clases.php">
            <input type="hidden" name="id_materia" id="id_materia">

            <div class="form-group">
                <label for="nombre">Nombre de la materia *</label>
                <input type="text" name="nombre" id="nombre" required>
            </div>
            <div class="form-group">
                <label for="profesor">Docente</label>
                <input type="text" name="profesor" id="profesor">
            </div>
            <div class="form-group">
                <label for="descripcion">Descripción</label>
                <input type="text" name="descripcion" id="descripcion">
            </div>
            <div class="form-group">
                <label for="aula">Aula o laboratorio</label>
                <input type="text" name="aula" id="aula">
            </div>
            <div class="form-group">
                <label>Días de clase</label>
                <div class="days">
                    <?php foreach ($dias as $diaClave => $diaNombre): ?>
                        <?php if ($diaClave === "domingo") continue; ?>
                        <label>
                            <input type="checkbox" name="dias[]" value="<?= h($diaClave) ?>">
                            <?= h($diaNombre) ?>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="double-field">
                <div class="form-group">
                    <label for="hora_inicio">Hora de inicio *</label>
                    <input type="time" name="hora_inicio" id="hora_inicio" required>
                </div>
                <div class="form-group">
                    <label for="hora_fin">Hora de fin *</label>
                    <input type="time" name="hora_fin" id="hora_fin" required>
                </div>
            </div>
            <div class="form-buttons">
                <button type="button" class="btn-secondary" id="cancelarMateria">Cancelar</button>
                <button type="submit" class="btn-primary">Guardar materia</button>
            </div>
        </form>
    </div>
</div>

<script>
const modalMateria = document.getElementById("modalMateria");
const formularioMateria = document.getElementById("formMateria");
const tituloModal = document.getElementById("tituloModal");

document.getElementById("abrirModalMateria").addEventListener("click", () => {
    formularioMateria.reset();
    document.getElementById("id_materia").value = "";
    formularioMateria.action = "agregar_clases.php";
    tituloModal.textContent = "Agregar nueva materia";
    modalMateria.style.display = "flex";
});

document.querySelector(".cerrarMateria").addEventListener("click", () => {
    modalMateria.style.display = "none";
});

document.getElementById("cancelarMateria").addEventListener("click", () => {
    modalMateria.style.display = "none";
});

function editarMateria(boton) {
    formularioMateria.reset();

    document.getElementById("id_materia").value = boton.dataset.id;
    document.getElementById("nombre").value = boton.dataset.nombre;
    document.getElementById("profesor").value = boton.dataset.profesor;
    document.getElementById("descripcion").value = boton.dataset.descripcion;

    const horarios = JSON.parse(boton.dataset.horarios || "[]");
    if (horarios.length > 0) {
        document.getElementById("hora_inicio").value = horarios[0].hora_inicio;
        document.getElementById("hora_fin").value = horarios[0].hora_fin;
        document.getElementById("aula").value = horarios[0].aula || "";

        horarios.forEach(horario => {
            const checkbox = document.querySelector(
                'input[name="dias[]"][value="' + horario.dia_semana + '"]'
            );
            if (checkbox) checkbox.checked = true;
        });
    }

    formularioMateria.action = "editar_clases.php";
    tituloModal.textContent = "Editar materia";
    modalMateria.style.display = "flex";
}
</script>

</body>
</html>