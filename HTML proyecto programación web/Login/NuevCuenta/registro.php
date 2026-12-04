<?php
session_start();

require_once __DIR__ . "/../conexion.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: nuevaCuenta.html");
    exit;
}

$nombres = trim($_POST["nombres"] ?? "");
$apellidos = trim($_POST["apellidos"] ?? "");
$email = trim($_POST["email"] ?? "");
$contrasena = $_POST["contrasena"] ?? "";
$confirmarContrasena = $_POST["confirmar_contrasena"] ?? "";

if (
    $nombres === "" ||
    $apellidos === "" ||
    $email === "" ||
    $contrasena === "" ||
    $confirmarContrasena === ""
) {
    echo "<script>alert('Completa todos los campos.'); window.location.href = 'nuevaCuenta.html';</script>";
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "<script>alert('Escribe un correo electrónico válido.'); window.location.href = 'nuevaCuenta.html';</script>";
    exit;
}

if ($contrasena !== $confirmarContrasena) {
    echo "<script>alert('Las contraseñas no coinciden.'); window.location.href = 'nuevaCuenta.html';</script>";
    exit;
}

$sql = "SELECT id_usuario FROM usuario WHERE email = ? LIMIT 1";
$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Error al preparar la consulta.");
}

mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);
$usuarioExistente = mysqli_fetch_assoc($resultado);

mysqli_stmt_close($stmt);

if ($usuarioExistente) {
    echo "<script>alert('Ese correo ya está registrado.'); window.location.href = 'nuevaCuenta.html';</script>";
    exit;
}

$contrasenaEncriptada = password_hash($contrasena, PASSWORD_DEFAULT);
$activo = 1;

$sql = "INSERT INTO usuario (nombres, apellidos, email, contrasena, activo)
        VALUES (?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Error al preparar el registro.");
}

mysqli_stmt_bind_param(
    $stmt,
    "ssssi",
    $nombres,
    $apellidos,
    $email,
    $contrasenaEncriptada,
    $activo
);

if (!mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    die("No se pudo crear la cuenta.");
}

$idUsuario = mysqli_insert_id($conn);
mysqli_stmt_close($stmt);

/*
 * Se crea la fila de preferencias si la tabla solo requiere id_usuario
 * y el resto de sus columnas tienen valores predeterminados o permiten NULL.
 */
$sqlPreferencias = "INSERT INTO preferencia_usuario (id_usuario) VALUES (?)";
$stmtPreferencias = mysqli_prepare($conn, $sqlPreferencias);

if (!$stmtPreferencias) {
    die("La cuenta se creó, pero no se pudo preparar la preferencia inicial.");
}

mysqli_stmt_bind_param($stmtPreferencias, "i", $idUsuario);

if (!mysqli_stmt_execute($stmtPreferencias)) {
    mysqli_stmt_close($stmtPreferencias);
    die("La cuenta se creó, pero no se pudo guardar la preferencia inicial.");
}

mysqli_stmt_close($stmtPreferencias);

session_regenerate_id(true);
$_SESSION["id_usuario"] = $idUsuario;
$_SESSION["nombres"] = $nombres;

header("Location: ../Inicio/inicio.php");
exit;
?>