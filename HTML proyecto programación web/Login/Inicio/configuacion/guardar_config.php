<?php
require_once __DIR__ . "/../../sesion.php";
require_once __DIR__ . "/../../conexion.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: configuracion.php");
    exit;
}

$idUsuario = (int) $_SESSION["id_usuario"];

$diasPermitidos = ["Lun", "Mar", "Mié", "Jue", "Vie", "Sáb", "Dom"];
$diasEntrada = trim($_POST["dias_estudio"] ?? "");
$diasSeleccionados = array_values(array_intersect(
    $diasPermitidos,
    array_map("trim", explode(",", $diasEntrada))
));
$diasEstudio = implode(",", $diasSeleccionados);

$horaInicio = trim($_POST["hora_inicio_estudio"] ?? "");
$horaFin = trim($_POST["hora_fin_estudio"] ?? "");
$inicioSemana = trim($_POST["inicio_semana"] ?? "Lunes");
$vistaCalendario = trim($_POST["vista_calendario"] ?? "Mensual");
$formatoHora = trim($_POST["formato_hora"] ?? "24h");

$recordatorioMin = (int) ($_POST["recordatorio_default_min"] ?? 1440);

$recordarEntregas = isset($_POST["recordar_entregas"]) ? 1 : 0;
$recordarEstudio = isset($_POST["recordar_estudio"]) ? 1 : 0;
$notificacionesActivas = isset($_POST["notificaciones_activas"]) ? 1 : 0;
$notifCorreo = isset($_POST["notif_correo"]) ? 1 : 0;
$resumenDiario = isset($_POST["resumen_diario"]) ? 1 : 0;

$horasPermitidas = [];
for ($hora = 8; $hora <= 23; $hora++) {
    $horasPermitidas[] = sprintf("%02d:00:00", $hora);
}

if (!in_array($horaInicio, $horasPermitidas, true)) {
    $horaInicio = "18:00:00";
}
if (!in_array($horaFin, $horasPermitidas, true)) {
    $horaFin = "20:00:00";
}
if ($horaFin <= $horaInicio) {
    header("Location: configuracion.php?error=horario");
    exit;
}

if (!in_array($recordatorioMin, [1440, 2880, 4320], true)) {
    $recordatorioMin = 1440;
}
if (!in_array($inicioSemana, ["Lunes", "Domingo"], true)) {
    $inicioSemana = "Lunes";
}
if (!in_array($vistaCalendario, ["Mensual", "Semanal", "Diaria"], true)) {
    $vistaCalendario = "Mensual";
}
if (!in_array($formatoHora, ["24h", "12h"], true)) {
    $formatoHora = "24h";
}

$sqlExiste = "SELECT id_usuario FROM preferencia_usuario WHERE id_usuario = ? LIMIT 1";
$stmtExiste = mysqli_prepare($conn, $sqlExiste);
mysqli_stmt_bind_param($stmtExiste, "i", $idUsuario);
mysqli_stmt_execute($stmtExiste);
$resultadoExiste = mysqli_stmt_get_result($stmtExiste);
$existe = mysqli_fetch_assoc($resultadoExiste);
mysqli_stmt_close($stmtExiste);

if ($existe) {
    $sql = "
        UPDATE preferencia_usuario
        SET dias_estudio = ?,
            hora_inicio_estudio = ?,
            hora_fin_estudio = ?,
            recordar_entregas = ?,
            recordatorio_default_min = ?,
            recordar_estudio = ?,
            notificaciones_activas = ?,
            notif_correo = ?,
            resumen_diario = ?,
            inicio_semana = ?,
            vista_calendario = ?,
            formato_hora = ?
        WHERE id_usuario = ?
    ";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param(
        $stmt,
        "sssiiiiissssi",
        $diasEstudio,
        $horaInicio,
        $horaFin,
        $recordarEntregas,
        $recordatorioMin,
        $recordarEstudio,
        $notificacionesActivas,
        $notifCorreo,
        $resumenDiario,
        $inicioSemana,
        $vistaCalendario,
        $formatoHora,
        $idUsuario
    );
} else {
    $sql = "
        INSERT INTO preferencia_usuario
            (id_usuario, dias_estudio, hora_inicio_estudio, hora_fin_estudio,
             recordar_entregas, recordatorio_default_min, recordar_estudio,
             notificaciones_activas, notif_correo, resumen_diario,
             inicio_semana, vista_calendario, formato_hora)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param(
        $stmt,
        "isssiiiiissss",
        $idUsuario,
        $diasEstudio,
        $horaInicio,
        $horaFin,
        $recordarEntregas,
        $recordatorioMin,
        $recordarEstudio,
        $notificacionesActivas,
        $notifCorreo,
        $resumenDiario,
        $inicioSemana,
        $vistaCalendario,
        $formatoHora
    );
}

if (!mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: configuracion.php?error=guardar");
    exit;
}

mysqli_stmt_close($stmt);

header("Location: configuracion.php?guardado=1");
exit;
?>