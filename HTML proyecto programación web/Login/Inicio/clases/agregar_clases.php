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
$nombre = trim($_POST["nombre"] ?? "");
$profesor = trim($_POST["profesor"] ?? "");
$descripcion = trim($_POST["descripcion"] ?? "");
$aula = trim($_POST["aula"] ?? "");
$dias = $_POST["dias"] ?? [];
$horaInicio = trim($_POST["hora_inicio"] ?? "");
$horaFin = trim($_POST["hora_fin"] ?? "");

if ($nombre === "" || $horaInicio === "" || $horaFin === "") {
    volverAClases("Completa el nombre y las horas de la materia.");
}

if ($horaFin <= $horaInicio) {
    volverAClases("La hora de fin debe ser posterior a la hora de inicio.");
}

if (!is_array($dias)) {
    $dias = [];
}

$diasPermitidos = [
    "lunes", "martes", "miercoles",
    "jueves", "viernes", "sabado"
];

$dias = array_values(array_unique(array_filter(
    $dias,
    function ($dia) use ($diasPermitidos) {
        return in_array($dia, $diasPermitidos, true);
    }
)));

mysqli_begin_transaction($conn);

try {
    $sqlMateria = "
        INSERT INTO materia (id_usuario, nombre, profesor, descripcion)
        VALUES (?, ?, ?, ?)
    ";

    $stmt = mysqli_prepare($conn, $sqlMateria);
    mysqli_stmt_bind_param(
        $stmt,
        "isss",
        $idUsuario,
        $nombre,
        $profesor,
        $descripcion
    );

    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception("No se pudo guardar la materia.");
    }

    $idMateria = mysqli_insert_id($conn);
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
    volverAClases("Materia agregada correctamente.");
} catch (Throwable $error) {
    mysqli_rollback($conn);
    volverAClases("No se pudo agregar la materia. Revisa los datos e inténtalo de nuevo.");
}