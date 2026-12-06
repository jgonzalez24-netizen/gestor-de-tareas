<?php
require_once __DIR__ . "/../../sesion.php";
require_once __DIR__ . "/../../conexion.php";

header("Content-Type: application/json; charset=utf-8");

$idUsuario = (int) $_SESSION["id_usuario"];
$anio = filter_input(INPUT_GET, "anio", FILTER_VALIDATE_INT);
$mes = filter_input(INPUT_GET, "mes", FILTER_VALIDATE_INT);

$anio = $anio ?: (int) date("Y");
$mes = $mes ?: (int) date("n");

if ($mes < 1 || $mes > 12 || $anio < 1970 || $anio > 2100) {
    http_response_code(400);
    echo json_encode(["error" => "Año o mes no válido."], JSON_UNESCAPED_UNICODE);
    exit;
}

$primerDiaMes = new DateTimeImmutable(sprintf("%04d-%02d-01", $anio, $mes));
$ultimoDiaMes = $primerDiaMes->modify("last day of this month");

$desde = $primerDiaMes->modify("-7 days")->format("Y-m-d");
$hasta = $ultimoDiaMes->modify("+7 days")->format("Y-m-d");
$hoy = date("Y-m-d");

$sqlRango = "
    SELECT t.id_tarea, t.nombre, t.fecha_entrega, t.hora_entrega, t.estado,
           m.nombre AS nombre_materia
    FROM tarea AS t
    LEFT JOIN materia AS m ON m.id_materia = t.id_materia
    WHERE t.id_usuario = ?
      AND t.fecha_entrega BETWEEN ? AND ?
    ORDER BY t.fecha_entrega, t.hora_entrega
";

$stmt = mysqli_prepare($conn, $sqlRango);
mysqli_stmt_bind_param($stmt, "iss", $idUsuario, $desde, $hasta);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);

$tareas = [];
while ($fila = mysqli_fetch_assoc($resultado)) {
    $tareas[] = $fila;
}
mysqli_stmt_close($stmt);

$sqlHoy = "
    SELECT t.id_tarea, t.nombre, t.fecha_entrega, t.hora_entrega, t.estado,
           m.nombre AS nombre_materia
    FROM tarea AS t
    LEFT JOIN materia AS m ON m.id_materia = t.id_materia
    WHERE t.id_usuario = ?
      AND t.fecha_entrega = ?
      AND t.estado IN ('pendiente', 'en_progreso')
    ORDER BY t.hora_entrega
";

$stmt = mysqli_prepare($conn, $sqlHoy);
mysqli_stmt_bind_param($stmt, "is", $idUsuario, $hoy);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);

$tareasHoy = [];
while ($fila = mysqli_fetch_assoc($resultado)) {
    $tareasHoy[] = $fila;
}
mysqli_stmt_close($stmt);

$sqlProximas = "
    SELECT t.id_tarea, t.nombre, t.fecha_entrega, t.hora_entrega, t.estado,
           m.nombre AS nombre_materia
    FROM tarea AS t
    LEFT JOIN materia AS m ON m.id_materia = t.id_materia
    WHERE t.id_usuario = ?
      AND t.fecha_entrega > ?
      AND t.estado IN ('pendiente', 'en_progreso')
    ORDER BY t.fecha_entrega, t.hora_entrega
    LIMIT 3
";

$stmt = mysqli_prepare($conn, $sqlProximas);
mysqli_stmt_bind_param($stmt, "is", $idUsuario, $hoy);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);

$proximasEntregas = [];
while ($fila = mysqli_fetch_assoc($resultado)) {
    $proximasEntregas[] = $fila;
}
mysqli_stmt_close($stmt);

echo json_encode([
    "anio" => $anio,
    "mes" => $mes,
    "hoy" => $hoy,
    "tareas" => $tareas,
    "tareasHoy" => $tareasHoy,
    "proximasEntregas" => $proximasEntregas
], JSON_UNESCAPED_UNICODE);