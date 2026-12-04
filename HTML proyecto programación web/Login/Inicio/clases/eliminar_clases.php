<?php
require_once __DIR__ . "/../../sesion.php";
require_once __DIR__ . "/../../conexion.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: clases.php");
    exit;
}

$idUsuario = (int) $_SESSION["id_usuario"];
$idMateria = filter_input(INPUT_POST, "id_materia", FILTER_VALIDATE_INT);

if (!$idMateria) {
    header("Location: clases.php?mensaje=" . urlencode("ID de materia no válido."));
    exit;
}

$sql = "
    DELETE FROM materia
    WHERE id_materia = ? AND id_usuario = ?
";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $idMateria, $idUsuario);
mysqli_stmt_execute($stmt);

if (mysqli_stmt_affected_rows($stmt) > 0) {
    $mensaje = "Materia eliminada correctamente.";
} else {
    $mensaje = "No se encontró esa materia para tu usuario.";
}

mysqli_stmt_close($stmt);

header("Location: clases.php?mensaje=" . urlencode($mensaje));
exit;
?>