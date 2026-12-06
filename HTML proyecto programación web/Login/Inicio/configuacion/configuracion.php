<?php
require_once __DIR__ . "/../../sesion.php";
require_once __DIR__ . "/../../conexion.php";

date_default_timezone_set("America/Mazatlan");

$idUsuario = (int) $_SESSION["id_usuario"];

function h($valor)
{
    return htmlspecialchars((string) ($valor ?? ""), ENT_QUOTES, "UTF-8");
}

$diasSemana = ["Domingo", "Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado"];
$fechaHoy = $diasSemana[(int) date("w")] . " " . date("j") . " de " .
    [
        1 => "enero", 2 => "febrero", 3 => "marzo", 4 => "abril",
        5 => "mayo", 6 => "junio", 7 => "julio", 8 => "agosto",
        9 => "septiembre", 10 => "octubre", 11 => "noviembre", 12 => "diciembre"
    ][(int) date("n")] . " de " . date("Y");

$sqlUsuario = "SELECT nombres, apellidos FROM usuario WHERE id_usuario = ? LIMIT 1";
$stmtUsuario = mysqli_prepare($conn, $sqlUsuario);
mysqli_stmt_bind_param($stmtUsuario, "i", $idUsuario);
mysqli_stmt_execute($stmtUsuario);
$usuario = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtUsuario));
mysqli_stmt_close($stmtUsuario);

$nombreEstudiante = trim(($usuario["nombres"] ?? "") . " " . ($usuario["apellidos"] ?? ""));

$sqlMaterias = "SELECT COUNT(*) AS total FROM materia WHERE id_usuario = ?";
$stmtMaterias = mysqli_prepare($conn, $sqlMaterias);
mysqli_stmt_bind_param($stmtMaterias, "i", $idUsuario);
mysqli_stmt_execute($stmtMaterias);
$totalMaterias = (int) mysqli_fetch_assoc(mysqli_stmt_get_result($stmtMaterias))["total"];
mysqli_stmt_close($stmtMaterias);

$sqlConfig = "SELECT * FROM preferencia_usuario WHERE id_usuario = ? LIMIT 1";
$stmtConfig = mysqli_prepare($conn, $sqlConfig);
mysqli_stmt_bind_param($stmtConfig, "i", $idUsuario);
mysqli_stmt_execute($stmtConfig);
$configGuardada = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtConfig));
mysqli_stmt_close($stmtConfig);

$config = array_merge([
    "dias_estudio" => "Lun,Mar,Mié,Jue,Vie",
    "hora_inicio_estudio" => "18:00:00",
    "hora_fin_estudio" => "20:00:00",
    "recordar_entregas" => 1,
    "recordatorio_default_min" => 1440,
    "recordar_estudio" => 1,
    "notificaciones_activas" => 1,
    "notif_correo" => 0,
    "resumen_diario" => 1,
    "inicio_semana" => "Lunes",
    "vista_calendario" => "Mensual",
    "formato_hora" => "24h"
], $configGuardada ?: []);

$diasActivos = array_map("trim", explode(",", $config["dias_estudio"]));
$horas = [];
for ($hora = 8; $hora <= 23; $hora++) {
    $horas[] = sprintf("%02d:00:00", $hora);
}

$guardado = isset($_GET["guardado"]);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduTask - Configuración</title>
    <link rel="stylesheet" href="styleConfiguracion.css">
</head>
<body>

<div class="layout">

    <aside class="sidebar">
        <div class="logo">
            <h2>EduTask</h2>
            <span>Planificación académica</span>
        </div>

        <nav>
            <a href="../inicio.php">Inicio</a>
            <a href="../clases/clases.php">Clases</a>
            <a href="../misTareas/misTareas.php">Mis tareas</a>
            <a class="active" href="configuracion.php">Configuración</a>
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

    <main class="content">
        <header class="topbar">
            <span><?= h($fechaHoy) ?></span>
            <strong>Estudiante: <?= h($nombreEstudiante) ?></strong>
        </header>

        <section class="page-header">
            <h1>Configuración</h1>
            <p>Organiza tus tiempos y avisos de estudio.</p>
        </section>

        <?php if ($guardado): ?>
            <p role="status" style="background:#dcfce7;color:#166534;padding:12px;border-radius:8px;">
                La configuración se guardó correctamente.
            </p>
        <?php endif; ?>

        <?php if (isset($_GET["error"])): ?>
    <p role="alert" style="background:#fee2e2;color:#991b1b;padding:12px;border-radius:8px;">
        <?php
        if ($_GET["error"] === "horario") {
            echo "La hora de fin debe ser posterior a la hora de inicio.";
        } elseif ($_GET["error"] === "guardar") {
            echo "No se pudo guardar la configuración. Inténtalo de nuevo.";
        } else {
            echo "Ocurrió un error al procesar la configuración.";
        }
        ?>
    </p>
<?php endif; ?>

        <form method="POST" action="guardar_config.php">
            <input
                type="hidden"
                name="dias_estudio"
                id="diasEstudioInput"
                value="<?= h($config["dias_estudio"]) ?>">

            <section class="settings-grid">

                <div class="card">
                    <h3>Horarios de estudio</h3>
                    <label class="section-label">Horario habitual fuera de tus horas de clase.</label>

                    <div class="days" id="diasEstudio">
                        <?php
                        $diasBoton = [
                            "Lun" => "Lun", "Mar" => "Mar", "Mié" => "Mié",
                            "Jue" => "Jue", "Vie" => "Vie", "Sáb" => "Sáb",
                            "Dom" => "Dom"
                        ];
                        foreach ($diasBoton as $diaValor => $diaTexto):
                        ?>
                            <button
                                type="button"
                                class="day <?= in_array($diaValor, $diasActivos, true) ? "active" : "" ?>"
                                data-dia="<?= h($diaValor) ?>">
                                <?= h($diaTexto) ?>
                            </button>
                        <?php endforeach; ?>
                    </div>

                    <div class="row">
                        <div>
                            <label for="horaInicio">Hora de inicio</label>
                            <select id="horaInicio" name="hora_inicio_estudio">
                                <?php foreach ($horas as $hora): ?>
                                    <option value="<?= h($hora) ?>"
                                        <?= substr($config["hora_inicio_estudio"], 0, 5) === substr($hora, 0, 5) ? "selected" : "" ?>>
                                        <?= h(substr($hora, 0, 5)) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label for="horaFin">Hora de fin</label>
                            <select id="horaFin" name="hora_fin_estudio">
                                <?php foreach ($horas as $hora): ?>
                                    <option value="<?= h($hora) ?>"
                                        <?= substr($config["hora_fin_estudio"], 0, 5) === substr($hora, 0, 5) ? "selected" : "" ?>>
                                        <?= h(substr($hora, 0, 5)) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <small>Selecciona tus días y horario habitual de estudio.</small>
                </div>

                <div class="card">
                    <h3>Recordatorios</h3>

                    <label class="checkbox">
                        <input type="checkbox" name="recordar_entregas" value="1"
                            <?= (int) $config["recordar_entregas"] === 1 ? "checked" : "" ?>>
                        Recordar las fechas de entrega
                    </label>

                    <small>Recibir un aviso antes del vencimiento de una tarea.</small>

                    <label class="input-label" for="anticipacion">Anticipación del aviso</label>
                    <select name="recordatorio_default_min" id="anticipacion">
                        <option value="1440" <?= (int) $config["recordatorio_default_min"] === 1440 ? "selected" : "" ?>>1 día antes</option>
                        <option value="2880" <?= (int) $config["recordatorio_default_min"] === 2880 ? "selected" : "" ?>>2 días antes</option>
                        <option value="4320" <?= (int) $config["recordatorio_default_min"] === 4320 ? "selected" : "" ?>>3 días antes</option>
                    </select>

                    <label class="checkbox mt">
                        <input type="checkbox" name="recordar_estudio" value="1"
                            <?= (int) $config["recordar_estudio"] === 1 ? "checked" : "" ?>>
                        Recordar el inicio del estudio
                    </label>

                    <small>Aviso según los días y horario que seleccionaste.</small>
                </div>

                <div class="card">
                    <h3>Notificaciones</h3>

                    <label class="checkbox">
                        <input type="checkbox" name="notificaciones_activas" value="1"
                            <?= (int) $config["notificaciones_activas"] === 1 ? "checked" : "" ?>>
                        Avisos dentro de EduTask
                    </label>

                    <small>Mostrar recordatorios al consultar tu planificación.</small>

                    <label class="checkbox mt">
                        <input type="checkbox" name="notif_correo" value="1"
                            <?= (int) $config["notif_correo"] === 1 ? "checked" : "" ?>>
                        Notificaciones por correo
                    </label>

                    <small>Enviar recordatorios al correo de tu cuenta.</small>

                    <label class="checkbox mt">
                        <input type="checkbox" name="resumen_diario" value="1"
                            <?= (int) $config["resumen_diario"] === 1 ? "checked" : "" ?>>
                        Resumen diario de tareas
                    </label>

                    <small>Mostrar las tareas del día en el inicio.</small>
                </div>

                <div class="card">
                    <h3>Preferencias</h3>

                    <label for="inicioSemana">Inicio de la semana</label>
                    <select id="inicioSemana" name="inicio_semana">
                        <?php foreach (["Lunes", "Domingo"] as $opcion): ?>
                            <option value="<?= h($opcion) ?>" <?= $config["inicio_semana"] === $opcion ? "selected" : "" ?>>
                                <?= h($opcion) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <label for="vistaCalendario">Vista predeterminada del calendario</label>
                    <select id="vistaCalendario" name="vista_calendario">
                        <?php foreach (["Mensual", "Semanal", "Diaria"] as $opcion): ?>
                            <option value="<?= h($opcion) ?>" <?= $config["vista_calendario"] === $opcion ? "selected" : "" ?>>
                                <?= h($opcion) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <label for="formatoHora">Formato de hora</label>
                    <select id="formatoHora" name="formato_hora">
                        <?php foreach (["24h", "12h"] as $opcion): ?>
                            <option value="<?= h($opcion) ?>" <?= $config["formato_hora"] === $opcion ? "selected" : "" ?>>
                                <?= h($opcion) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

            </section>

            <footer class="actions">
                <span>Los cambios se aplican a tu planificación académica.</span>
                <div>
                    <a href="configuracion.php" class="btn-secondary">Cancelar</a>
                    <button type="submit" class="btn-primary">Guardar cambios</button>
                </div>
            </footer>
        </form>
    </main>
</div>

<script>
const diasInput = document.getElementById("diasEstudioInput");
const botonesDias = document.querySelectorAll("#diasEstudio .day");

function sincronizarDias() {
    const seleccionados = Array.from(botonesDias)
        .filter(boton => boton.classList.contains("active"))
        .map(boton => boton.dataset.dia);

    diasInput.value = seleccionados.join(",");
}

botonesDias.forEach(boton => {
    boton.addEventListener("click", () => {
        boton.classList.toggle("active");
        sincronizarDias();
    });
});

sincronizarDias();
</script>

</body>
</html>