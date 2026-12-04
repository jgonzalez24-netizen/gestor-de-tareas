<?php
require_once __DIR__ . "/../../sesion.php";
require_once __DIR__ . "/../../conexion.php";

function volverAClases($mensaje)
{
    header("Location: clases.php?mensaje=" . urlencode($mensaje));
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: clases.php");
    exit;
}

$idUsuario = (int) $_SESSION["id_usuario"];
$idMateria = filter_input(INPUT_POST, "id_materia", FILTER_VALIDATE_INT);
$nombre = trim($_POST["nombre"] ?? "");
$profesor = trim($_POST["profesor"] ?? "");
$descripcion = trim($_POST["descripcion"] ?? "");
$aula = trim($_POST["aula"] ?? "");
$dias = $_POST["dias"] ?? [];
$horaInicio = trim($_POST["hora_inicio"] ?? "");
$horaFin = trim($_POST["hora_fin"] ?? "");

if (!$idMateria || $nombre === "" || $horaInicio === "" || $horaFin === "") {
    volverAClases("Faltan datos para editar la materia.");
}

if ($horaFin <= $horaInicio) {
    volverAClases("La hora de fin debe ser posterior a la hora de inicio.");
}

$diasPermitidos = [
    "lunes", "martes", "miercoles",
    "jueves", "viernes", "sabado"
];

if (!is_array($dias)) {
    $dias = [];
}

$dias = array_values(array_unique(array_filter(
    $dias,
    function ($dia) use ($diasPermitidos) {
        return in_array($dia, $diasPermitidos, true);
    }
)));

mysqli_begin_transaction($conn);

try {
    $sqlVerificar = "
        SELECT id_materia
        FROM materia
        WHERE id_materia = ? AND id_usuario = ?
        LIMIT 1
    ";
    $stmt = mysqli_prepare($conn, $sqlVerificar);
    mysqli_stmt_bind_param($stmt, "ii", $idMateria, $idUsuario);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    $materiaExiste = mysqli_fetch_assoc($resultado);
    mysqli_stmt_close($stmt);

    if (!$materiaExiste) {
        throw new Exception("Materia no encontrada.");
    }

    $sqlActualizar = "
        UPDATE materia
        SET nombre = ?, profesor = ?, descripcion = ?
        WHERE id_materia = ? AND id_usuario = ?
    ";
    $stmt = mysqli_prepare($conn, $sqlActualizar);
    mysqli_stmt_bind_param(
        $stmt,
        "sssii",
        $nombre,
        $profesor,
        $descripcion,
        $idMateria,
        $idUsuario
    );

    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception("No se pudo actualizar la materia.");
    }
    mysqli_stmt_close($stmt);

    $sqlBorrarHorarios = "DELETE FROM horario_clase WHERE id_materia = ?";
    $stmt = mysqli_prepare($conn, $sqlBorrarHorarios);
    mysqli_stmt_bind_param($stmt, "i", $idMateria);

    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception("No se pudieron actualizar los horarios.");
    }
    mysqli_stmt_close($stmt);

    if (count($dias) > 0) {
        $sqlHorario = "
            INSERT INTO horario_clase
                (id_materia, dia_semana, hora_inicio, hora_fin, aula)
            VALUES (?, ?, ?, ?, ?)
        ";
        $stmtHorario = mysqli_prepare($conn, $sqlHorario);

        foreach ($dias as $dia) {
            mysqli_stmt_bind_param(
                $stmtHorario,
                "issss",
                $idMateria,
                $dia,
                $horaInicio,
                $horaFin,
                $aula
            );

            if (!mysqli_stmt_execute($stmtHorario)) {
                throw new Exception("No se pudo guardar el horario.");
            }
        }

        mysqli_stmt_close($stmtHorario);
    }

    mysqli_commit($conn);
    volverAClases("Materia actualizada correctamente.");
} catch (Throwable $error) {
    mysqli_rollback($conn);
    volverAClases("No se pudo actualizar la materia. Revisa los datos e inténtalo de nuevo.");
}