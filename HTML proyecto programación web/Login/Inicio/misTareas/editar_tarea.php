<?php
require_once __DIR__ . "/../../sesion.php";
require_once __DIR__ . "/../../conexion.php";

function volverAMisTareas($mensaje = "")
{
    $destino = "misTareas.php";

    if ($mensaje !== "") {
        $destino .= "?mensaje=" . urlencode($mensaje);
    }

    header("Location: " . $destino);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: misTareas.php");
    exit;
}

$idUsuario = (int) $_SESSION["id_usuario"];
$idTarea = filter_input(INPUT_POST, "id_tarea", FILTER_VALIDATE_INT);

$nombre = trim($_POST["nombre"] ?? "");
$descripcion = trim($_POST["descripcion"] ?? "");
$idMateriaEntrada = trim($_POST["id_materia"] ?? "");
$fechaEntrega = trim($_POST["fecha_entrega"] ?? "");
$horaEntrada = trim($_POST["hora_entrega"] ?? "");
$prioridad = trim($_POST["prioridad"] ?? "");
$estado = trim($_POST["estado"] ?? "");
$recordatorio = filter_input(INPUT_POST, "recordatorio", FILTER_VALIDATE_INT);

if (!$idTarea || $idTarea < 1) {
    volverAMisTareas("La tarea seleccionada no es válida.");
}

if ($nombre === "" || $fechaEntrega === "") {
    volverAMisTareas("El nombre y la fecha de entrega son obligatorios.");
}

$fechaValida = DateTime::createFromFormat("Y-m-d", $fechaEntrega);
if (!$fechaValida || $fechaValida->format("Y-m-d") !== $fechaEntrega) {
    volverAMisTareas("La fecha de entrega no es válida.");
}

$prioridadesPermitidas = ["baja", "media", "alta", "urgente"];
$estadosPermitidos = ["pendiente", "en_progreso", "completada", "cancelada"];
$recordatoriosPermitidos = [0, 60, 1440];

if (!in_array($prioridad, $prioridadesPermitidas, true)) {
    volverAMisTareas("La prioridad seleccionada no es válida.");
}

if (!in_array($estado, $estadosPermitidos, true)) {
    volverAMisTareas("El estado seleccionado no es válido.");
}

if ($recordatorio === false || !in_array($recordatorio, $recordatoriosPermitidos, true)) {
    volverAMisTareas("El recordatorio seleccionado no es válido.");
}

$idMateria = null;

if ($idMateriaEntrada !== "") {
    if (!ctype_digit($idMateriaEntrada)) {
        volverAMisTareas("La materia seleccionada no es válida.");
    }

    $idMateria = (int) $idMateriaEntrada;

    $sqlMateria = "
        SELECT id_materia
        FROM materia
        WHERE id_materia = ? AND id_usuario = ?
        LIMIT 1
    ";
    $stmtMateria = mysqli_prepare($conn, $sqlMateria);
    mysqli_stmt_bind_param($stmtMateria, "ii", $idMateria, $idUsuario);
    mysqli_stmt_execute($stmtMateria);
    $resultadoMateria = mysqli_stmt_get_result($stmtMateria);
    $materiaValida = mysqli_fetch_assoc($resultadoMateria);
    mysqli_stmt_close($stmtMateria);

    if (!$materiaValida) {
        volverAMisTareas("La materia seleccionada no es válida.");
    }
}

$horaEntrega = null;

if ($horaEntrada !== "") {
    $horaValida = DateTime::createFromFormat("H:i", $horaEntrada);

    if (!$horaValida || $horaValida->format("H:i") !== $horaEntrada) {
        volverAMisTareas("La hora de entrega no es válida.");
    }

    $horaEntrega = $horaEntrada . ":00";
}

mysqli_begin_transaction($conn);

try {
    // Confirma propiedad y obtiene la fecha de completado previa.
    $sqlAnterior = "
        SELECT estado, fecha_completada
        FROM tarea
        WHERE id_tarea = ? AND id_usuario = ?
        LIMIT 1
    ";
    $stmtAnterior = mysqli_prepare($conn, $sqlAnterior);
    mysqli_stmt_bind_param($stmtAnterior, "ii", $idTarea, $idUsuario);
    mysqli_stmt_execute($stmtAnterior);
    $resultadoAnterior = mysqli_stmt_get_result($stmtAnterior);
    $tareaAnterior = mysqli_fetch_assoc($resultadoAnterior);
    mysqli_stmt_close($stmtAnterior);

    if (!$tareaAnterior) {
        throw new Exception("No se encontró la tarea.");
    }

    if ($estado === "completada") {
        $fechaCompletada = $tareaAnterior["estado"] === "completada"
            ? $tareaAnterior["fecha_completada"]
            : date("Y-m-d H:i:s");
    } else {
        $fechaCompletada = null;
    }

    $sqlActualizar = "
        UPDATE tarea
        SET id_materia = ?,
            nombre = ?,
            descripcion = ?,
            fecha_entrega = ?,
            hora_entrega = ?,
            prioridad = ?,
            estado = ?,
            fecha_completada = ?
        WHERE id_tarea = ? AND id_usuario = ?
    ";

    $stmtActualizar = mysqli_prepare($conn, $sqlActualizar);
    mysqli_stmt_bind_param(
        $stmtActualizar,
        "issssssiii",
        $idMateria,
        $nombre,
        $descripcion,
        $fechaEntrega,
        $horaEntrega,
        $prioridad,
        $estado,
        $fechaCompletada,
        $idTarea,
        $idUsuario
    );

    if (!mysqli_stmt_execute($stmtActualizar)) {
        throw new Exception("No se pudo actualizar la tarea.");
    }
    mysqli_stmt_close($stmtActualizar);

    $sqlBorrarRecordatorio = "DELETE FROM recordatorio WHERE id_tarea = ?";
    $stmtBorrar = mysqli_prepare($conn, $sqlBorrarRecordatorio);
    mysqli_stmt_bind_param($stmtBorrar, "i", $idTarea);

    if (!mysqli_stmt_execute($stmtBorrar)) {
        throw new Exception("No se pudo actualizar el recordatorio.");
    }
    mysqli_stmt_close($stmtBorrar);

    if ($recordatorio > 0) {
        $activo = 1;
        $sqlRecordatorio = "
            INSERT INTO recordatorio (id_tarea, anticipacion_minutos, activo)
            VALUES (?, ?, ?)
        ";
        $stmtRecordatorio = mysqli_prepare($conn, $sqlRecordatorio);
        mysqli_stmt_bind_param(
            $stmtRecordatorio,
            "iii",
            $idTarea,
            $recordatorio,
            $activo
        );

        if (!mysqli_stmt_execute($stmtRecordatorio)) {
            throw new Exception("No se pudo guardar el nuevo recordatorio.");
        }
        mysqli_stmt_close($stmtRecordatorio);
    }

    mysqli_commit($conn);
    volverAMisTareas("Tarea actualizada correctamente.");
} catch (Throwable $error) {
    mysqli_rollback($conn);
    volverAMisTareas("No se pudo actualizar la tarea. Revisa los datos e inténtalo de nuevo.");
}
?>