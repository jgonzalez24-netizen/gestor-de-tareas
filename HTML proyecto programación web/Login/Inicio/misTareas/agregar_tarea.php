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
$nombre = trim($_POST["nombre"] ?? "");
$descripcion = trim($_POST["descripcion"] ?? "");
$idMateriaEntrada = trim($_POST["id_materia"] ?? "");
$fechaEntrega = trim($_POST["fecha_entrega"] ?? "");
$horaEntrada = trim($_POST["hora_entrega"] ?? "");
$prioridad = trim($_POST["prioridad"] ?? "media");
$estado = trim($_POST["estado"] ?? "pendiente");
$recordatorio = (int) ($_POST["recordatorio"] ?? 0);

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

if (!in_array($recordatorio, $recordatoriosPermitidos, true)) {
    volverAMisTareas("El recordatorio seleccionado no es válido.");
}

$idMateria = null;
if ($idMateriaEntrada !== "") {
    if (!ctype_digit($idMateriaEntrada)) {
        volverAMisTareas("La materia seleccionada no es válida.");
    }

    $idMateria = (int) $idMateriaEntrada;

    // Confirma que la materia pertenece al usuario conectado.
    $sqlMateria = "SELECT id_materia FROM materia WHERE id_materia = ? AND id_usuario = ? LIMIT 1";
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

$fechaCompletada = ($estado === "completada") ? date("Y-m-d H:i:s") : null;

mysqli_begin_transaction($conn);

try {
    $sql = "
        INSERT INTO tarea
            (id_usuario, id_materia, nombre, descripcion, fecha_entrega,
             hora_entrega, prioridad, estado, fecha_completada)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param(
        $stmt,
        "iisssssss",
        $idUsuario,
        $idMateria,
        $nombre,
        $descripcion,
        $fechaEntrega,
        $horaEntrega,
        $prioridad,
        $estado,
        $fechaCompletada
    );

    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception("No se pudo guardar la tarea.");
    }

    $idTarea = mysqli_insert_id($conn);
    mysqli_stmt_close($stmt);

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
            throw new Exception("No se pudo guardar el recordatorio.");
        }

        mysqli_stmt_close($stmtRecordatorio);
    }

    mysqli_commit($conn);
    volverAMisTareas("Tarea agregada correctamente.");
} catch (Throwable $error) {
    mysqli_rollback($conn);
    volverAMisTareas("No se pudo guardar la tarea. Verifica los datos e inténtalo otra vez.");
}
?>