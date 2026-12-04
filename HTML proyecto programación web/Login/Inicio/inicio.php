<?php
require_once __DIR__ . "/../sesion.php";

$nombreEstudiante = htmlspecialchars(
    $_SESSION["nombres"] ?? "",
    ENT_QUOTES,
    "UTF-8"
);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>EduTask</title>
    <link rel="stylesheet" href="styleInicio.css">
</head>
<body>

<div class="container">

 
    <aside class="sidebar">
        <h2 class="logo">EduTask</h2>

        <nav>
            <a class="active" href="#">Inicio</a>
            <a href="clases/clases.php"> Clases</a>
            <a href="misTareas/misTareas.php">Mis tareas</a>
            <a href="configuacion/configuracion.php">Configuración</a>
            <a href="calendario/calendario.php">Calendario</a>
            <a href="progresoAcademico/progresoAcademico.php">Progreso académico</a>
        </nav>

        <div class="semester">
            <h4>Semestre actual</h4>
            <p>Agosto - diciembre 2026</p>
            <span>4 materias</span>
        </div>

       <a href="../salir.php" class="logout">Cerrar sesión</a>
    </aside>

    <main class="main-content">

        <header class="topbar">
            <span>Miércoles 7 de octubre de 2026</span>
           <span><strong>Estudiante:</strong> <?= $nombreEstudiante ?></span>
        </header>

        <section class="welcome">
            <h1>Hola, Jesus</h1>
            <p>Este es el resumen de tu planificación académica para hoy.</p>
        </section>

        <section class="stats">
            <div class="card stat">
                <p>Tareas registradas</p>
                <h2>8</h2>
            </div>

            <div class="card stat">
                <p>Completadas</p>
                <h2>4</h2>
            </div>

            <div class="card stat">
                <p>Por completar</p>
                <h2>4</h2>
            </div>

            <div class="card stat">
                <p>Progreso general</p>
                <h2>50%</h2>
            </div>
        </section>

        <section class="dashboard">

            <div class="card tasks">
                <h3>Tareas del día</h3>

                <div class="task">
                    <h4>Consultas SQL</h4>
                    <span class="badge">En curso</span>
                    <p>Prioridad alta - Finaliza y revisa tus consultas.</p>
                </div>
            </div>

            <div class="card deliveries">
                <h3>Próximas entregas</h3>

                <div class="delivery">
                    <strong>Práctica de subnetting</strong>
                    <span>Pendiente</span>
                </div>

                <div class="delivery">
                    <strong>Ejercicios de recursión</strong>
                    <span>En curso</span>
                </div>
            </div>

            <div class="card subjects">
                <h3>Mis materias</h3>

                <div class="subject">
                    <span>Base de Datos</span>
                    <span>1 tarea</span>
                </div>

                <div class="subject">
                    <span>Redes</span>
                    <span>1 tarea</span>
                </div>

                <div class="subject">
                    <span>Programación</span>
                    <span>1 tarea</span>
                </div>
            </div>

            <div class="card progress">
                <h3>Progreso académico</h3>

                <h2>50%</h2>

                <div class="progress-bar">
                    <div class="fill"></div>
                </div>
            </div>

        </section>

    </main>

</div>

</body>
</html>