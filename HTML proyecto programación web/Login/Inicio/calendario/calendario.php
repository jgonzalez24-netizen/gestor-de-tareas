<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>EduTask - Calendario</title>
<link rel="stylesheet" href="styleCalendario.css">
</head>

<body>

<div class="layout">

    <aside class="sidebar">

        <div class="logo">
            <h2>EduTask</h2>
            <span>Planificación académica</span>
        </div>

        <nav>
            <a href="../inicio.php">Inicio</a>
            <a href="../clases/clases.php">Clases</a>
            <a href="../misTareas/misTareas.php">Mis tareas</a>
            <a href="../configuacion/configuracion.php">Configuración</a>
            <a class="active" href="#">Calendario</a>
            <a href="../progresoAcademico/progresoAcademico.php">Progreso académico</a>
        </nav>

        <div class="semester">
            <h4>Semestre actual</h4>
            <p>Agosto - diciembre 2026</p>
            <span>4 materias</span>
        </div>

        <a href="../../salir.php" class="logout">Cerrar sesión</a>

    </aside>

    <main class="content">

        <header class="topbar">
            <span>Miércoles 7 de octubre de 2026</span>
            <strong>Estudiante: Jesus Alberto</strong>
        </header>

        <section class="page-title">
            <h1>Calendario</h1>
            <p>
                Fechas de entrega de las tareas registradas · Octubre de 2026
            </p>
        </section>

        <!-- Controles -->
        <section class="calendar-controls">

            <div class="left">
                
                <button class="circle"><</button>
                <h2>Octubre de 2026</h2>
                <button class="circle">></button>

                <button class="today">
                    Hoy
                </button>
            </div>

            <div class="right">
                <button id="btnMes" class="active-view">Mes</button>
                <button id="btnSemana">Semana</button>
            </div>

        </section>

        <section class="stats">

            <div class="card">
                <span>Tareas registradas</span>
                <h2>8</h2>
            </div>

            <div class="card">
                <span>Completadas</span>
                <h2>4</h2>
            </div>

            <div class="card">
                <span>Por completar</span>
                <h2>4</h2>
            </div>

            <div class="card progress">
                <span>Progreso general</span>
                <h2>50%</h2>
            </div>

        </section>


        <div id="vistaMes">
        <!-- Calendario -->
            <section class="calendar">

                <div class="weekday">Lunes</div>
                <div class="weekday">Martes</div>
                <div class="weekday">Miércoles</div>
                <div class="weekday">Jueves</div>
                <div class="weekday">Viernes</div>
                <div class="weekday">Sábado</div>
                <div class="weekday">Domingo</div>

                <!-- Semana 1 -->
                <div class="day muted">28</div>
                <div class="day muted">29</div>
                <div class="day muted">30</div>

                <div class="day">
                    <span class="number">1</span>
                    <div class="task task-completed">
                        <span class="task-title">Alfabetos y lenguajes</span>
                        <span class="task-meta">23:59 · Completada</span>
                    </div>
                </div>

                <div class="day">
                    <span class="number">2</span>
                    <div class="task task-completed">
                        <span class="task-title">Práctica de funciones</span>
                        <span class="task-meta">23:59 · Completada</span>
                    </div>
                </div>

                <div class="day">
                    <span class="number">3</span>
                    <div class="no-tasks">Sin entregas</div>
                </div>

                <div class="day">
                    <span class="number">4</span>
                    <div class="no-tasks">Sin entregas</div>
                </div>

                <!-- Semana 2 -->
                <div class="day">
                    <span class="number">5</span>
                    <div class="task task-completed">
                        <span class="task-title">Modelo entidad-relación</span>
                        <span class="task-meta">23:59 · Completada</span>
                    </div>
                </div>

                <div class="day">
                    <span class="number">6</span>
                    <div class="task task-completed">
                        <span class="task-title">Modelo OSI</span>
                        <span class="task-meta">23:59 · Completada</span>
                    </div>
                </div>

                <div class="day active-day">
                    <div class="day-header">
                        <span class="number">7</span>
                        <span class="today-badge">Hoy</span>
                    </div>
                    <div class="task task-progress">
                        <span class="task-title">Consultas SQL</span>
                        <span class="task-meta">23:59 · En curso</span>
                    </div>
                </div>

                <div class="day">
                    <span class="number">8</span>
                    <div class="no-tasks">Sin entregas</div>
                </div>

                <div class="day">
                    <span class="number">9</span>
                    <div class="task task-pending">
                        <span class="task-title">Práctica de subnetting</span>
                        <span class="task-meta">23:59 · Pendiente</span>
                    </div>
                </div>

                <div class="day">
                    <span class="number">10</span>
                    <div class="no-tasks">Sin entregas</div>
                </div>

                <div class="day">
                    <span class="number">11</span>
                    <div class="no-tasks">Sin entregas</div>
                </div>

                <!-- Semana 3 -->
                <div class="day">
                    <span class="number">12</span>
                    <div class="task task-pending">
                        <span class="task-title">Ejercicios de recursión</span>
                        <span class="task-meta">23:59 · Pendiente</span>
                    </div>
                </div>

                <div class="day">
                    <span class="number">13</span>
                    <div class="no-tasks">Sin entregas</div>
                </div>

                <div class="day">
                    <span class="number">14</span>
                    <div class="task task-pending">
                        <span class="task-title">Autómatas finitos</span>
                        <span class="task-meta">23:59 · Pendiente</span>
                    </div>
                </div>

                <div class="day"><span class="number">15</span><div class="no-tasks">Sin entregas</div></div>
                <div class="day"><span class="number">16</span><div class="no-tasks">Sin entregas</div></div>
                <div class="day"><span class="number">17</span><div class="no-tasks">Sin entregas</div></div>
                <div class="day"><span class="number">18</span><div class="no-tasks">Sin entregas</div></div>

                <!-- Semana 4 -->
                <div class="day"><span class="number">19</span><div class="no-tasks">Sin entregas</div></div>
                <div class="day"><span class="number">20</span><div class="no-tasks">Sin entregas</div></div>
                <div class="day"><span class="number">21</span><div class="no-tasks">Sin entregas</div></div>
                <div class="day"><span class="number">22</span><div class="no-tasks">Sin entregas</div></div>
                <div class="day"><span class="number">23</span><div class="no-tasks">Sin entregas</div></div>
                <div class="day"><span class="number">24</span><div class="no-tasks">Sin entregas</div></div>
                <div class="day"><span class="number">25</span><div class="no-tasks">Sin entregas</div></div>

                <!-- Semana 5 -->
                <div class="day"><span class="number">26</span><div class="no-tasks">Sin entregas</div></div>
                <div class="day"><span class="number">27</span><div class="no-tasks">Sin entregas</div></div>
                <div class="day"><span class="number">28</span><div class="no-tasks">Sin entregas</div></div>
                <div class="day"><span class="number">29</span><div class="no-tasks">Sin entregas</div></div>
                <div class="day"><span class="number">30</span><div class="no-tasks">Sin entregas</div></div>
                <div class="day"><span class="number">31</span><div class="no-tasks">Sin entregas</div></div>
                <div class="day muted">1</div>

            </section>

            <section class="pending">

                <div>
                    <strong>Hoy: Consultas SQL - Base de Datos</strong>
                    <p>
                        Próximas entregas:
                        09 oct · Práctica de subnetting |
                        12 oct · Ejercicios de recursión |
                        14 oct · Autómatas finitos
                    </p>
                </div>

                <span>07 oct · 23:59 · En curso</span>

            </section>
        </div>

        <div id="vistaSemana" style="display:none;">

    <section class="card horario-semanal">

        <h2>Semana del 5 al 11 de octubre</h2>

        <div class="horario-grid">

            <div class="weekday">Lunes</div>
            <div class="weekday">Martes</div>
            <div class="weekday">Miércoles</div>
            <div class="weekday">Jueves</div>
            <div class="weekday">Viernes</div>
            <div class="weekday">Sábado</div>
            <div class="weekday">Domingo</div>

            <div class="day">
                <span class="number">5</span>
                <div class="task task-completed">
                    Modelo entidad-relación
                </div>
            </div>

            <div class="day">
                <span class="number">6</span>
                <div class="task task-completed">
                    Modelo OSI
                </div>
            </div>

            <div class="day active-day">
                <span class="number">7</span>
                <div class="task task-progress">
                    Consultas SQL
                </div>
            </div>

            <div class="day">
                <span class="number">8</span>
                <div class="no-tasks">Sin entregas</div>
            </div>

            <div class="day">
                <span class="number">9</span>
                <div class="task task-pending">
                    Práctica de subnetting
                </div>
            </div>

            <div class="day">
                <span class="number">10</span>
                <div class="no-tasks">Sin entregas</div>
            </div>

            <div class="day">
                <span class="number">11</span>
                <div class="no-tasks">Sin entregas</div>
            </div>

        </div>



</div>
</section>



    </main>

</div>


<script>

const btnMes = document.getElementById("btnMes");
const btnSemana = document.getElementById("btnSemana");

const vistaMes = document.getElementById("vistaMes");
const vistaSemana = document.getElementById("vistaSemana");

btnMes.addEventListener("click", () => {

    vistaMes.style.display = "block";
    vistaSemana.style.display = "none";

    btnMes.classList.add("active-view");
    btnSemana.classList.remove("active-view");

});

btnSemana.addEventListener("click", () => {

    vistaMes.style.display = "none";
    vistaSemana.style.display = "block";

    btnSemana.classList.add("active-view");
    btnMes.classList.remove("active-view");

});

</script>

</body>
</html>