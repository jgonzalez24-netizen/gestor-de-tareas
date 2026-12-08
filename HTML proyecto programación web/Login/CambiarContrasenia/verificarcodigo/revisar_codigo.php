<?php
session_start();

function volverAVerificacion($mensaje)
{
    echo "<script>
        alert(" . json_encode($mensaje, JSON_UNESCAPED_UNICODE) . ");
        window.location.href = " . json_encode("verificarCodigoDigitos.html") . ";
    </script>";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: verificarCodigoDigitos.html");
    exit;
}

$codigoGuardado = (string) ($_SESSION["recuperar_codigo"] ?? "");
$idUsuario = (int) ($_SESSION["recuperar_id_usuario"] ?? 0);
$expiracion = (int) ($_SESSION["recuperar_expira"] ?? 0);

if ($codigoGuardado === "" || $idUsuario < 1 || time() > $expiracion) {
    unset(
        $_SESSION["recuperar_codigo"],
        $_SESSION["recuperar_id_usuario"],
        $_SESSION["recuperar_expira"],
        $_SESSION["recuperar_verificado"]
    );

    echo "<script>
        alert(" . json_encode("El código expiró. Solicita uno nuevo.", JSON_UNESCAPED_UNICODE) . ");
        window.location.href = " . json_encode("../recuperarContrasenna.html") . ";
    </script>";
    exit;
}

$codigoIngresado = trim($_POST["codigo"] ?? "");

if (!preg_match('/^[0-9]{6}$/', $codigoIngresado)) {
    volverAVerificacion("Escribe el código de 6 dígitos.");
}

if (!hash_equals($codigoGuardado, $codigoIngresado)) {
    volverAVerificacion("El código no es correcto.");
}

$_SESSION["recuperar_verificado"] = true;

header("Location: cambiarcontrasennia/cambiarContrasenia.html");
exit;
?>