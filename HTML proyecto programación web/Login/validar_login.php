<?php
$recordar = isset($_POST["recordarme"]);

if ($recordar) {
    ini_set("session.gc_maxlifetime", (string) (60 * 60 * 24 * 30));
}

session_set_cookie_params([
    "lifetime" => $recordar ? (60 * 60 * 24 * 30) : 0,
    "path" => "/",
    "secure" => !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off",
    "httponly" => true,
    "samesite" => "Lax"
]);

session_start();

require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: Login.html");
    exit;
}

$email = trim($_POST["email"] ?? "");
$contrasena = $_POST["contrasena"] ?? "";

if ($email === "" || $contrasena === "") {
    echo "<script>alert('Escribe tu correo y contraseña.'); window.location.href = 'Login.html';</script>";
    exit;
}

$sql = "
    SELECT id_usuario, nombres, contrasena, activo
    FROM usuario
    WHERE email = ?
    LIMIT 1
";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);
$usuario = mysqli_fetch_assoc($resultado);

mysqli_stmt_close($stmt);

if (
    $usuario &&
    (int) $usuario["activo"] === 1 &&
    password_verify($contrasena, $usuario["contrasena"])
) {
    session_regenerate_id(true);

    $_SESSION["id_usuario"] = $usuario["id_usuario"];
    $_SESSION["nombres"] = $usuario["nombres"];

    header("Location: Inicio/inicio.php");
    exit;
}

echo "<script>alert('Correo o contraseña incorrectos.'); window.location.href = 'Login.html';</script>";
exit;
?>