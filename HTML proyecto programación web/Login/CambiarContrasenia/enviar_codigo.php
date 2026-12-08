<?php
session_start();
require_once __DIR__ . "/../conexion.php";

function volverAlFormulario($mensaje)
{
    echo "<script>
        alert(" . json_encode($mensaje, JSON_UNESCAPED_UNICODE) . ");
        window.location.href = " . json_encode("recuperarContrasenna.html") . ";
    </script>";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: recuperarContrasenna.html");
    exit;
}

$email = trim($_POST["email"] ?? "");

if ($email === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    volverAlFormulario("Escribe un correo electrónico válido.");
}

$sql = "
    SELECT id_usuario
    FROM usuario
    WHERE email = ? AND activo = 1
    LIMIT 1
";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);
$usuario = mysqli_fetch_assoc($resultado);

mysqli_stmt_close($stmt);

if (!$usuario) {
    volverAlFormulario("No encontramos una cuenta activa con ese correo.");
}

$codigo = (string) random_int(100000, 999999);

unset(
    $_SESSION["recuperar_codigo"],
    $_SESSION["recuperar_id_usuario"],
    $_SESSION["recuperar_expira"],
    $_SESSION["recuperar_verificado"]
);

$_SESSION["recuperar_codigo"] = $codigo;
$_SESSION["recuperar_id_usuario"] = (int) $usuario["id_usuario"];
$_SESSION["recuperar_expira"] = time() + (10 * 60);
$_SESSION["recuperar_verificado"] = false;

echo "<script>
    alert(" . json_encode("Tu código de verificación es: " . $codigo, JSON_UNESCAPED_UNICODE) . ");
    window.location.href = " . json_encode("verificarcodigo/verificarCodigoDigitos.html") . ";
</script>";
exit;
?>