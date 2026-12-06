<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["id_usuario"])) {
    $rutaLogin = str_replace($_SERVER['DOCUMENT_ROOT'], '', str_replace('\\', '/', __DIR__)) . '/Login.html';
    header("Location: " . $rutaLogin);
    exit;
}

date_default_timezone_set("America/Mazatlan");

$diasSemana = ["domingo", "lunes", "martes", "miércoles", "jueves", "viernes", "sábado"];
$meses = [
    1 => "enero", 2 => "febrero", 3 => "marzo", 4 => "abril",
    5 => "mayo", 6 => "junio", 7 => "julio", 8 => "agosto",
    9 => "septiembre", 10 => "octubre", 11 => "noviembre", 12 => "diciembre"
];

$fechaHoy = ucfirst($diasSemana[(int) date("w")]) . " " . date("j")
    . " de " . $meses[(int) date("n")] . " de " . date("Y");

if (!function_exists("h")) {
    function h($valor)
    {
        return htmlspecialchars((string) ($valor ?? ""), ENT_QUOTES, "UTF-8");
    }
}