<?php
require_once __DIR__ . "/../../sesion.php";
require_once __DIR__ . "/../../conexion.php";

$idUsuario = (int) $_SESSION["id_usuario"];

$nombreEstudiante = "";
$stmt = mysqli_prepare(
    $conn,
    "SELECT nombres, apellidos FROM usuario WHERE id_usuario = ? LIMIT 1"
);
mysqli_stmt_bind_param($stmt, "i", $idUsuario);
mysqli_stmt_execute($stmt);
$usuario = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)) ?: [];
mysqli_stmt_close($stmt);

$nombreEstudiante = trim(($usuario["nombres"] ?? "") . " " . ($usuario["apellidos"] ?? ""));

$stmt = mysqli_prepare(
    $conn,
    "SELECT COUNT(*) AS total FROM materia WHERE id_usuario = ?"
);
mysqli_stmt_bind_param($stmt, "i", $idUsuario);
mysqli_stmt_execute($stmt);
$totalMaterias = (int) mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))["total"];
mysqli_stmt_close($stmt);

$stmt = mysqli_prepare(
    $conn,
    "SELECT
        COUNT(*) AS total,
        COALESCE(SUM(CASE WHEN estado = 'completada' THEN 1 ELSE 0 END), 0) AS completadas,
        COALESCE(SUM(CASE WHEN estado = 'pendiente' THEN 1 ELSE 0 END), 0) AS pendientes,
        COALESCE(SUM(CASE WHEN estado = 'en_progreso' THEN 1 ELSE 0 END), 0) AS en_curso
     FROM tarea
     WHERE id_usuario = ?"
);
mysqli_stmt_bind_param($stmt, "i", $idUsuario);
mysqli_stmt_execute($stmt);
$conteos = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)) ?: [];
mysqli_stmt_close($stmt);

$totalTareas = (int) ($conteos["total"] ?? 0);
$completadas = (int) ($conteos["completadas"] ?? 0);
$pendientes = (int) ($conteos["pendientes"] ?? 0);
$enCurso = (int) ($conteos["en_curso"] ?? 0);
$porCompletar = $pendientes + $enCurso;
$porcentajeGeneral = $totalTareas > 0
    ? (int) round(($completadas / $totalTareas) * 100)
    : 0;

$stmt = mysqli_prepare(
    $conn,
    "SELECT inicio_semana, vista_calendario, formato_hora
     FROM preferencia_usuario
     WHERE id_usuario = ?
     LIMIT 1"
);
mysqli_stmt_bind_param($stmt, "i", $idUsuario);
mysqli_stmt_execute($stmt);
$preferencias = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)) ?: [];
mysqli_stmt_close($stmt);

$configCalendario = [
    "inicioSemana" => $preferencias["inicio_semana"] ?? "Lunes",
    "vistaCalendario" => $preferencias["vista_calendario"] ?? "Mensual",
    "formatoHora" => $preferencias["formato_hora"] ?? "24h",
    "hoy" => date("Y-m-d")
];

$diasSemana = [
    "domingo", "lunes", "martes", "miércoles",
    "jueves", "viernes", "sábado"
];
$meses = [
    1 => "enero", "febrero", "marzo", "abril",
    "mayo", "junio", "julio", "agosto",
    "septiembre", "octubre", "noviembre", "diciembre"
];
$fechaHoy = ucfirst($diasSemana[(int) date("w")]) . " " . date("j")
    . " de " . $meses[(int) date("n")] . " de " . date("Y");

$encabezadosLunes = ["Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado", "Domingo"];
$encabezadosDomingo = ["Domingo", "Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado"];
$encabezados = $configCalendario["inicioSemana"] === "Domingo"
    ? $encabezadosDomingo
    : $encabezadosLunes;

$vistaInicialSemana = $configCalendario["vistaCalendario"] === "Semanal";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduTask - Calendario</title>
    <link rel="stylesheet" href="styleCalendario.css">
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
            <a href="../configuacion/configuracion.php">Configuración</a>
            <a class="active" href="calendario.php">Calendario</a>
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

        <section class="page-title">
            <h1>Calendario</h1>
            <p>Fechas de entrega de las tareas registradas</p>
        </section>

        <section class="calendar-controls">
            <div class="left">
                <button class="circle" id="btnAnterior" type="button" aria-label="Anterior">&lt;</button>
                <h2 id="tituloMes"></h2>
                <button class="circle" id="btnSiguiente" type="button" aria-label="Siguiente">&gt;</button>
                <button class="today" id="btnHoy" type="button">Hoy</button>
            </div>

            <div class="right">
                <button id="btnMes" type="button">Mes</button>
                <button id="btnSemana" type="button">Semana</button>
            </div>
        </section>

        <section class="stats">
            <div class="card">
                <span>Tareas registradas</span>
                <h2><?= $totalTareas ?></h2>
            </div>
            <div class="card">
                <span>Completadas</span>
                <h2><?= $completadas ?></h2>
            </div>
            <div class="card">
                <span>Por completar</span>
                <h2><?= $porCompletar ?></h2>
            </div>
            <div class="card progress">
                <span>Progreso general</span>
                <h2><?= $porcentajeGeneral ?>%</h2>
            </div>
        </section>

        <div id="vistaMes">
            <section class="calendar" id="calendarioMes"></section>
            <section class="pending" id="resumenEntregas"></section>
        </div>

        <div id="vistaSemana" style="display:none;">
            <section class="card horario-semanal">
                <h2 id="tituloSemana"></h2>
                <div class="horario-grid" id="calendarioSemana"></div>
            </section>
            <section class="pending" id="resumenEntregasSemana"></section>
        </div>

    </main>
</div>

<script>
const CONFIG_CALENDARIO = <?= json_encode(
    $configCalendario,
    JSON_UNESCAPED_UNICODE
    | JSON_HEX_TAG
    | JSON_HEX_APOS
    | JSON_HEX_AMP
    | JSON_HEX_QUOT
) ?>;

const nombresMeses = [
    "enero", "febrero", "marzo", "abril", "mayo", "junio",
    "julio", "agosto", "septiembre", "octubre", "noviembre", "diciembre"
];

const diasLunes = ["Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado", "Domingo"];
const diasDomingo = ["Domingo", "Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado"];
const diasEncabezado = CONFIG_CALENDARIO.inicioSemana === "Domingo" ? diasDomingo : diasLunes;

let focoInicial = new Date(CONFIG_CALENDARIO.hoy + "T12:00:00");
let anioActual = focoInicial.getFullYear();
let mesActual = focoInicial.getMonth() + 1;
let fechaFocoSemana = new Date(focoInicial);
let modoVista = CONFIG_CALENDARIO.vistaCalendario === "Semanal" ? "semana" : "mes";
let tareasDelRango = [];

const escapeHtml = (valor) => String(valor ?? "").replace(/[&<>"']/g, caracter => ({
    "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#039;"
}[caracter]));

const fechaISO = (fecha) => {
    const anio = fecha.getFullYear();
    const mes = String(fecha.getMonth() + 1).padStart(2, "0");
    const dia = String(fecha.getDate()).padStart(2, "0");
    return `${anio}-${mes}-${dia}`;
};

const fechaLegible = (fechaISOTexto) => {
    const [anio, mes, dia] = fechaISOTexto.split("-").map(Number);
    return new Intl.DateTimeFormat("es-MX", {
        day: "numeric",
        month: "short",
        timeZone: "UTC"
    }).format(new Date(Date.UTC(anio, mes - 1, dia)));
};

const formatearHora = (hora) => {
    if (!hora) return "";
    const [h, m] = hora.split(":").map(Number);

    if (CONFIG_CALENDARIO.formatoHora === "12h") {
        const sufijo = h >= 12 ? "p. m." : "a. m.";
        const hora12 = h % 12 || 12;
        return `${hora12}:${String(m).padStart(2, "0")} ${sufijo}`;
    }

    return `${String(h).padStart(2, "0")}:${String(m).padStart(2, "0")}`;
};

const claseEstado = (estado) => {
    if (estado === "completada") return "task-completed";
    if (estado === "en_progreso") return "task-progress";
    return "task-pending";
};

const textoEstado = (estado) => {
    if (estado === "completada") return "Completada";
    if (estado === "en_progreso") return "En curso";
    return "Pendiente";
};

const tareasPorFecha = () => {
    const grupos = {};
    tareasDelRango.forEach(tarea => {
        if (!grupos[tarea.fecha_entrega]) grupos[tarea.fecha_entrega] = [];
        grupos[tarea.fecha_entrega].push(tarea);
    });
    return grupos;
};

const htmlTareasDia = (fecha, porFecha) => {
    const tareas = porFecha[fecha] || [];

    if (!tareas.length) {
        return '<div class="no-tasks">Sin entregas</div>';
    }

    return tareas.map(tarea => `
        <div class="task ${claseEstado(tarea.estado)}">
            <span class="task-title">${escapeHtml(tarea.nombre)}</span>
            <span class="task-meta">
                ${escapeHtml(tarea.nombre_materia || "Sin materia")}
                ${tarea.hora_entrega ? " · " + escapeHtml(formatearHora(tarea.hora_entrega)) : ""}
                · ${textoEstado(tarea.estado)}
            </span>
        </div>
    `).join("");
};

const renderCeldaDia = (fecha, porFecha, muted = false) => {
    const hoy = fechaISO(new Date(CONFIG_CALENDARIO.hoy + "T12:00:00"));
    const esHoy = fecha === hoy;
    const numero = Number(fecha.slice(-2));
    const clases = ["day"];

    if (muted) clases.push("muted");
    if (esHoy) clases.push("active-day");

    return `
        <div class="${clases.join(" ")}">
            <div class="day-header">
                <span class="number">${numero}</span>
                ${esHoy ? '<span class="today-badge">Hoy</span>' : ""}
            </div>
            ${htmlTareasDia(fecha, porFecha)}
        </div>
    `;
};

const dibujarMes = () => {
    const primero = new Date(anioActual, mesActual - 1, 1, 12);
    const diasEnMes = new Date(anioActual, mesActual, 0).getDate();
    const desplazamiento = CONFIG_CALENDARIO.inicioSemana === "Domingo"
        ? primero.getDay()
        : (primero.getDay() + 6) % 7;

    const cantidadCeldas = Math.ceil((desplazamiento + diasEnMes) / 7) * 7;
    const inicio = new Date(anioActual, mesActual - 1, 1 - desplazamiento, 12);
    const porFecha = tareasPorFecha();

    document.getElementById("tituloMes").textContent =
        `${nombresMeses[mesActual - 1][0].toUpperCase()}${nombresMeses[mesActual - 1].slice(1)} de ${anioActual}`;

    const encabezados = diasEncabezado
        .map(dia => `<div class="weekday">${dia}</div>`)
        .join("");

    let celdas = "";
    for (let i = 0; i < cantidadCeldas; i++) {
        const fecha = new Date(inicio);
        fecha.setDate(inicio.getDate() + i);
        const iso = fechaISO(fecha);
        const muted = fecha.getMonth() !== mesActual - 1;
        celdas += renderCeldaDia(iso, porFecha, muted);
    }

    document.getElementById("calendarioMes").innerHTML = encabezados + celdas;
};

const dibujarSemana = () => {
    const inicio = new Date(fechaFocoSemana);
    const dia = inicio.getDay();
    const diferencia = CONFIG_CALENDARIO.inicioSemana === "Domingo"
        ? -dia
        : -(dia + 6) % 7;

    inicio.setDate(inicio.getDate() + diferencia);
    inicio.setHours(12, 0, 0, 0);

    const fin = new Date(inicio);
    fin.setDate(inicio.getDate() + 6);

    document.getElementById("tituloSemana").textContent =
        `Semana del ${inicio.getDate()} al ${fin.getDate()} de ${nombresMeses[fin.getMonth()]}`;

    const porFecha = tareasPorFecha();
    let html = diasEncabezado.map(diaNombre => `<div class="weekday">${diaNombre}</div>`).join("");

    for (let i = 0; i < 7; i++) {
        const fecha = new Date(inicio);
        fecha.setDate(inicio.getDate() + i);
        html += renderCeldaDia(fechaISO(fecha), porFecha);
    }

    document.getElementById("calendarioSemana").innerHTML = html;
};

const dibujarResumen = (datos) => {
    const hoy = datos.tareasHoy || [];
    const proximas = datos.proximasEntregas || [];

    const tareaHoyHtml = hoy.length
        ? hoy.map(tarea => `
            <p>
                <strong>${escapeHtml(tarea.nombre)}</strong>
                · ${escapeHtml(tarea.nombre_materia || "Sin materia")}
                ${tarea.hora_entrega ? " · " + escapeHtml(formatearHora(tarea.hora_entrega)) : ""}
                · ${textoEstado(tarea.estado)}
            </p>
        `).join("")
        : "<p>No tienes entregas programadas para hoy.</p>";

    const proximasHtml = proximas.length
        ? proximas.map(tarea => `
            <span>
                ${escapeHtml(fechaLegible(tarea.fecha_entrega))}
                · ${escapeHtml(tarea.nombre)}
                · ${escapeHtml(tarea.nombre_materia || "Sin materia")}
                · ${textoEstado(tarea.estado)}
            </span>
        `).join(" | ")
        : "<span>No hay próximas entregas.</span>";

    const html = `
        <div>
            <strong>Entregas de hoy</strong>
            ${tareaHoyHtml}
            <p>Próximas entregas: ${proximasHtml}</p>
        </div>
    `;

    document.getElementById("resumenEntregas").innerHTML = html;
    document.getElementById("resumenEntregasSemana").innerHTML = html;
};

const actualizarVista = () => {
    document.getElementById("vistaMes").style.display = modoVista === "mes" ? "block" : "none";
    document.getElementById("vistaSemana").style.display = modoVista === "semana" ? "block" : "none";

    document.getElementById("btnMes").classList.toggle("active-view", modoVista === "mes");
    document.getElementById("btnSemana").classList.toggle("active-view", modoVista === "semana");
};

async function cargarCalendario() {
    try {
        const respuesta = await fetch(
            `datos_calendario.php?anio=${anioActual}&mes=${mesActual}`
        );

        if (!respuesta.ok) throw new Error("No se pudieron cargar las tareas.");

        const datos = await respuesta.json();
        tareasDelRango = datos.tareas || [];

        dibujarMes();
        dibujarSemana();
        dibujarResumen(datos);
        actualizarVista();
    } catch (error) {
        document.getElementById("calendarioMes").innerHTML =
            '<p>No se pudo cargar el calendario.</p>';
        document.getElementById("calendarioSemana").innerHTML =
            '<p>No se pudo cargar el calendario.</p>';
        console.error(error);
    }
}

document.getElementById("btnMes").addEventListener("click", () => {
    modoVista = "mes";
    actualizarVista();
});

document.getElementById("btnSemana").addEventListener("click", () => {
    modoVista = "semana";
    actualizarVista();
});

document.getElementById("btnAnterior").addEventListener("click", () => {
    if (modoVista === "mes") {
        mesActual--;
        if (mesActual < 1) {
            mesActual = 12;
            anioActual--;
        }
    } else {
        fechaFocoSemana.setDate(fechaFocoSemana.getDate() - 7);
        anioActual = fechaFocoSemana.getFullYear();
        mesActual = fechaFocoSemana.getMonth() + 1;
    }
    cargarCalendario();
});

document.getElementById("btnSiguiente").addEventListener("click", () => {
    if (modoVista === "mes") {
        mesActual++;
        if (mesActual > 12) {
            mesActual = 1;
            anioActual++;
        }
    } else {
        fechaFocoSemana.setDate(fechaFocoSemana.getDate() + 7);
        anioActual = fechaFocoSemana.getFullYear();
        mesActual = fechaFocoSemana.getMonth() + 1;
    }
    cargarCalendario();
});

document.getElementById("btnHoy").addEventListener("click", () => {
    fechaFocoSemana = new Date(CONFIG_CALENDARIO.hoy + "T12:00:00");
    anioActual = fechaFocoSemana.getFullYear();
    mesActual = fechaFocoSemana.getMonth() + 1;
    cargarCalendario();
});

cargarCalendario();
</script>

</body>
</html>