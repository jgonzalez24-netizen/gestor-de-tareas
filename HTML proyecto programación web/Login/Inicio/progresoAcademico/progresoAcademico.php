<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>EduTask</title>
    <link rel="stylesheet" href="styleProgresoAcademico.css">
</head>
<body>

<div class="container">

    <!-- Sidebar -->
    <aside class="sidebar">
        <h2 class="logo">EduTask</h2>

        <nav>
            <a href="../inicio.php">Inicio</a>
            <a href="../clases/clases.php">Clases</a>
            <a href="../misTareas/misTareas.php">Mis tareas</a>
            <a href="../configuacion/configuracion.php">Configuración</a>
            <a href="../calendario/calendario.php">Calendario</a>
            <a href="../progresoAcademico/progresoAcademico.php">Progreso académico</a>
        </nav>

        <div class="semester">
            <h4>Semestre actual</h4>
            <p>Agosto - diciembre 2026</p>
            <span>4 materias</span>
        </div>

    <a href="../../salir.php" class="logout">Cerrar sesión</a>
    </aside>

    <!-- Main -->
    <main class="main-content">

        <header class="topbar">
            <span>Miércoles 7 de octubre de 2026</span>
            <span><strong>Estudiante:</strong> Jesús Alberto</span>
        </header>

        <section class="page-header">

        <h1>Progreso académico</h1>

        <p>
            Resumen de las tareas registradas ·
            Semestre agosto-diciembre 2026
        </p>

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

        <section class="card progress-subjects">

            <h3>Progreso por materia</h3>

            <table>

                <thead>

                    <tr>
                        <th>Materia</th>
                        <th>Completadas</th>
                        <th>Por completar</th>
                        <th>Avance</th>
                        <th>Detalle</th>
                    </tr>

                </thead>

                <tbody>

                    <tr>
                        <td>Base de Datos</td>
                        <td>1 de 2</td>
                        <td>1</td>

                        <td>
                            <div class="progress-bar">
                                <div class="fill" style="width:50%"></div>
                            </div>
                        </td>

                        <td>
                            <button class="btn-detail">
                                Ver detalles
                            </button>
                        </td>

                    </tr>

                    <tr>
                        <td>Redes</td>
                        <td>1 de 2</td>
                        <td>1</td>

                        <td>
                            <div class="progress-bar">
                                <div class="fill" style="width:50%"></div>
                            </div>
                        </td>

                        <td>
                            <button class="btn-detail">
                                Ver detalles
                            </button>
                        </td>

                    </tr>

                    <tr>
                        <td>Programación</td>
                        <td>1 de 2</td>
                        <td>1</td>

                        <td>
                            <div class="progress-bar">
                                <div class="fill" style="width:50%"></div>
                            </div>
                        </td>

                        <td>
                            <button class="btn-detail">
                                Ver detalles
                            </button>
                        </td>

                    </tr>

                </tbody>

            </table>

        </section>



        <section class="bottom-progress">

            <div class="card completed">

                <h3>
                    Tareas completadas
                </h3>

                <div class="delivery">
                    <strong>
                        Modelo entidad-relación
                    </strong>

                    <span>
                        Completada
                    </span>
                </div>

                <div class="delivery">
                    <strong>
                        Modelo OSI
                    </strong>

                    <span>
                        Completada
                    </span>
                </div>

            </div>

            <div class="card pending-tasks">

                <h3>
                    Tareas por completar
                </h3>

                <div class="delivery">
                    <strong>
                        Consultas SQL
                    </strong>

                    <span>
                        En curso
                    </span>
                </div>

                <div class="delivery">
                    <strong>
                        Práctica de subnetting
                    </strong>

                    <span>
                        Pendiente
                    </span>
                </div>

            </div>

        </section>

    </main>

</div>

</body>
</html>