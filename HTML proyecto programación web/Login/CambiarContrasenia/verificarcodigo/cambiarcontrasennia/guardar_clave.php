<?php
session_start();
require_once __DIR__ . "/../../../conexion.php";

function volverACambio($mensaje)
{
    echo "<script>
        alert(" . json_encode($mensaje, JSON_UNESCAPED_UNICODE) . ");
        window.location.href = " . json_encode("cambiarContrasenia.html") . ";
    </script>";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: cambiarContrasenia.html");
    exit;
}

$idUsuario = (int) ($_SESSION["recuperar_id_usuario"] ?? 0);
$expiracion = (int) ($_SESSION["recuperar_expira"] ?? 0);

if (
    ($_SESSION["recuperar_verificado"] ?? false) !== true ||
    $idUsuario < 1 ||
    time() > $expiracion
) {
    unset(
        $_SESSION["recuperar_codigo"],
        $_SESSION["recuperar_id_usuario"],
        $_SESSION["recuperar_expira"],
        $_SESSION["recuperar_verificado"]
    );

    echo "<script>
        alert(" . json_encode("La verificación expiró. Solicita un código nuevo.", JSON_UNESCAPED_UNICODE) . ");
        window.location.href = " . json_encode("../../recuperarContrasenna.html") . ";
    </script>";
    exit;
}

$nuevaContrasena = $_POST["nueva_contrasena"] ?? "";
$confirmarContrasena = $_POST["confirmar_contrasena"] ?? "";

if (strlen($nuevaContrasena) < 8) {
    volverACambio("La contraseña debe tener al menos 8 caracteres.");
}

if ($nuevaContrasena !== $confirmarContrasena) {
    volverACambio("Las contraseñas no coinciden.");
}

$contrasenaHash = password_hash($nuevaContrasena, PASSWORD_DEFAULT);

$sql = "UPDATE usuario SET contrasena = ? WHERE id_usuario = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "si", $contrasenaHash, $idUsuario);

if (
    !mysqli_stmt_execute($stmt) ||
    mysqli_stmt_affected_rows($stmt) !== 1
) {
    mysqli_stmt_close($stmt);
    volverACambio("No se actualizó la contraseña del usuario. Verifica la conexión y el ID de la cuenta.");
}

mysqli_stmt_close($stmt);

unset(
    $_SESSION["recuperar_codigo"],
    $_SESSION["recuperar_id_usuario"],
    $_SESSION["recuperar_expira"],
    $_SESSION["recuperar_verificado"]
);

header("Location: confirmacionCa/confirmacion.html");
exit;
?>