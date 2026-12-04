<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>EduTask - Configuración</title>

<link rel="stylesheet" href="styleConfiguracion.css">
</head>

<body>

<div class="layout">

    <!-- SIDEBAR -->

    <aside class="sidebar">

        <div class="logo">
            <h2>EduTask</h2>
            <span>Planificación académica</span>
        </div>

        <nav>
            <a href="../inicio.php">Inicio</a>
            <a href="../clases/clases.php">Clases</a>
            <a href="../misTareas/misTareas.php">Mis tareas</a>
            <a class="active">Configuración</a>
            <a href="../calendario/calendario.php">Calendario</a>
            <a href="../progresoAcademico/progresoAcademico.php">Progreso académico</a>
        </nav>

        <div class="semester">
            <h4>Semestre actual</h4>
            <p>Agosto - diciembre 2026</p>
            <span>4 materias</span>
        </div>

        <a href="../../salir.php" class="logout">🚪Cerrar sesión</a>

    </aside>

    <!-- CONTENIDO -->

    <main class="content">

        <header class="topbar">
            <span>Miércoles 7 de octubre de 2026</span>
            <strong>Estudiante: Jesus Alberto</strong>
        </header>

        <section class="page-header">
            <h1>Configuración</h1>
            <p>Organiza tus tiempos y avisos de estudio.</p>
        </section>

        <section class="settings-grid">

            <!-- Horarios -->

            <div class="card">

                <h3>Horarios de estudio</h3>

                <label class="section-label">
                    Horario habitual fuera de tus horas de clase.
                </label>

                <div class="days">
                    <button class="day active">Lun</button>
                    <button class="day active">Mar</button>
                    <button class="day active">Mié</button>
                    <button class="day active">Jue</button>
                    <button class="day active">Vie</button>
                    <button class="day">Sáb</button>
                    <button class="day">Dom</button>
                </div>

                <div class="row">

                    <div>
                        <label>Hora de inicio</label>

                        <select>
                            <option>18:00</option>
                        </select>
                    </div>

                    <div>
                        <label>Hora de fin</label>

                        <select>
                            <option>20:00</option>
                        </select>
                    </div>

                </div>

                <small>
                    Lunes a viernes · 2 horas al día · 10 horas semanales
                </small>

            </div>

            <!-- Recordatorios -->

            <div class="card">

                <h3>Recordatorios</h3>

                <label class="checkbox">
                    <input type="checkbox" checked>
                    Recordar las fechas de entrega
                </label>

                <small>
                    Recibir un aviso antes del vencimiento de una tarea.
                </small>

                <label class="input-label">
                    Anticipación del aviso
                </label>

                <select>
                    <option>1 día antes</option>
                    <option>2 días antes</option>
                    <option>3 días antes</option>
                </select>

                <label class="checkbox mt">
                    <input type="checkbox" checked>
                    Recordar el inicio del estudio
                </label>

                <small>
                    Aviso diario a las 18:00 de lunes a viernes.
                </small>

            </div>

            <!-- Notificaciones -->

            <div class="card">

                <h3>Notificaciones</h3>

                <label class="checkbox">
                    <input type="checkbox" checked>
                    Avisos dentro de EduTask
                </label>

                <small>
                    Mostrar recordatorios al consultar tu planificación.
                </small>

                <label class="checkbox mt">
                    <input type="checkbox">
                    Notificaciones por correo
                </label>

                <small>
                    Enviar recordatorios al correo de tu cuenta.
                </small>

                <label class="checkbox mt">
                    <input type="checkbox" checked>
                    Resumen diario de tareas
                </label>

                <small>
                    Mostrar las tareas del día en el inicio.
                </small>

            </div>

            <!-- Preferencias -->

            <div class="card">

                <h3>Preferencias</h3>

                <label>Inicio de la semana</label>

                <select>
                    <option>Lunes</option>
                </select>

                <label>Vista predeterminada del calendario</label>

                <select>
                    <option>Mensual</option>
                </select>

                <label>Formato de hora</label>

                <select>
                    <option>24 horas</option>
                </select>

            </div>

        </section>

        <footer class="actions">

            <span>
                Los cambios se aplican a tu planificación académica.
            </span>

            <div>
                <button class="btn-secondary">
                    Cancelar
                </button>

                <button class="btn-primary">
                    Guardar cambios
                </button>
            </div>

        </footer>

    </main>

</div>

</body>
</html>