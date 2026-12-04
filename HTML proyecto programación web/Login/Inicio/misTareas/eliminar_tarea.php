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

$sql = "
    DELETE FROM tarea
    WHERE id_tarea = ? AND id_usuario = ?
";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $idTarea, $idUsuario);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

header("Location: misTareas.php");
exit;
?>