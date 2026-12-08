<?php
session_start();

$_SESSION = [];
session_unset();

if (ini_get("session.use_cookies")) {
    $parametros = session_get_cookie_params();

    setcookie(
        session_name(),
        "",
        time() - 3600,
        $parametros["path"] ?: "/",
        $parametros["domain"],
        $parametros["secure"],
        $parametros["httponly"]
    );
}

session_destroy();

// XAMPP
header("Location: /tareas/HTML%20proyecto%20programaci%C3%B3n%20web/Login/Login.html");

// InfinityFree: descomenta al subirlo
// header("Location: Login/Login.html");
exit;
?>