<?php
require_once __DIR__ . "/../../sesion.php";
require_once __DIR__ . "/../../conexion.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: misTareas.php");
    exit;
}

$idUsuario = (int) $_SESSION["id_usuario"];
$idTarea = filter_input(INPUT_POST, "id_tarea", FILTER_VALIDATE_INT);

if (!$idTarea || $idTarea < 1) {
    header("Location: misTareas.php");
    exit;
}

$sqlConsultar = "
    SELECT estado
    FROM tarea
    WHERE id_tarea = ? AND id_usuario = ?
    LIMIT 1
";
$stmtConsultar = mysqli_prepare($conn, $sqlConsultar);
mysqli_stmt_bind_param($stmtConsultar, "ii", $idTarea, $idUsuario);
mysqli_stmt_execute($stmtConsultar);

$resultado = mysqli_stmt_get_result($stmtConsultar);
$tarea = mysqli_fetch_assoc($resultado);
mysqli_stmt_close($stmtConsultar);

if (!$tarea) {
    header("Location: misTareas.php");
    exit;
}

if ($tarea["estado"] === "completada") {
    $nuevoEstado = "pendiente";
    $fechaCompletada = null;
} else {
    $nuevoEstado = "completada";
    $fechaCompletada = date("Y-m-d H:i:s");
}

$sqlActualizar = "
    UPDATE tarea
    SET estado = ?, fecha_completada = ?
    WHERE id_tarea = ? AND id_usuario = ?
";
$stmtActualizar = mysqli_prepare($conn, $sqlActualizar);
mysqli_stmt_bind_param(
    $stmtActualizar,
    "ssii",
    $nuevoEstado,
    $fechaCompletada,
    $idTarea,
    $idUsuario
);
mysqli_stmt_execute($stmtActualizar);
mysqli_stmt_close($stmtActualizar);

header("Location: misTareas.php");
exit;
?>