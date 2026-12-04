<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>EduTask - Clases</title>
    <link rel="stylesheet" href="styleClases.css">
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

    <main class="main-content">

        <header class="topbar">
            <span>Miércoles 7 de octubre de 2026</span>
            <span><strong>Estudiante:</strong> Jesús Alberto</span>
        </header>

        <section class="page-header">
            <div>
                <h1>Clases y materias</h1>
                <p>4 materias registradas · Semestre Agosto - Diciembre 2026</p>
            </div>

           <button type="button" class="btn-primary" id="abrirModalMateria">
                + Agregar materia
        </button>
        </section>

        <section class="tasks-grid">

            <div class="task-card" id="materiaBaseDatos">
                <div class="subject-header">
                    <h3>Base de Datos</h3>
                    <span class="badge">2 tareas</span>
                </div>
                <p><strong>Docente:</strong> Ing. Carlos Mendoza</p>
                <p><strong>Horario:</strong> Lun y Mié · 08:00 - 10:00</p>
                <p><strong>Aula:</strong> Laboratorio 2</p>

                <div class="actions">
                    <button type="button" class="btn-edit" id="editarBaseDatos">Editar</button>
                    <button type="button" class="btn-delete" id="btnEliminarBaseDatos">Eliminar</button>
                </div>
            </div>

            <div class="task-card" id="materiaBaseDatos">
                <div class="subject-header">
                    <h3>Redes</h3>
                    <span class="badge">2 tareas</span>
                </div>
                <p><strong>Docente:</strong> M.C. Laura Navarro</p>
                <p><strong>Horario:</strong> Mar y Jue · 10:00 - 12:00</p>
                <p><strong>Aula:</strong> Aula B-14</p>

                <div class="actions">
                    <button type="button" class="btn-edit" id="editarBaseDatos">Editar</button>
                    <button type="button" class="btn-delete" id="btnEliminarBaseDatos">Eliminar</button>
                </div>
            </div>

            <div class="task-card" id="materiaBaseDatos">
                <div class="subject-header">
                    <h3>Programación</h3>
                    <span class="badge">2 tareas</span>
                </div>
                <p><strong>Docente:</strong> Ing. Roberto Silva</p>
                <p><strong>Horario:</strong> Lun y Vie · 10:00 - 12:00</p>
                <p><strong>Aula:</strong> Laboratorio 4</p>

                <div class="actions">
                    <button type="button" class="btn-edit" id="editarBaseDatos">Editar</button>
                    <button type="button" class="btn-delete" id="btnEliminarBaseDatos">Eliminar</button>
                </div>
            </div>

            <div class="task-card" id="materiaBaseDatos">
                <div class="subject-header">
                    <h3>Autómatas</h3>
                    <span class="badge">2 tareas</span>
                </div>
                <p><strong>Docente:</strong> Dra. Patricia Morales</p>
                <p><strong>Horario:</strong> Mié y Vie · 12:00 - 14:00</p>
                <p><strong>Aula:</strong> Aula A-08</p>

                <div class="actions">
                    <button type="button" class="btn-edit" id="editarBaseDatos">Editar</button>
                    <button type="button" class="btn-delete" id="btnEliminarBaseDatos">Eliminar</button>
                </div>
            </div>

        </section>

        <section class="card weekly-summary">

            <h3>Horario semanal</h3>

            <div class="week-grid">

                <div class="day">
                    <h4>Lunes</h4>
                    <div class="schedule-item">
                        <span class="schedule-time">08:00 - 10:00</span>
                        <span class="schedule-subject">Base de Datos</span>
                    </div>
                    <div class="schedule-item">
                        <span class="schedule-time">10:00 - 12:00</span>
                        <span class="schedule-subject">Programación</span>
                    </div>
                </div>

                <div class="day">
                    <h4>Martes</h4>
                    <div class="schedule-item">
                        <span class="schedule-time">10:00 - 12:00</span>
                        <span class="schedule-subject">Redes</span>
                    </div>
                </div>

                <div class="day">
                    <h4>Miércoles</h4>
                    <div class="schedule-item">
                        <span class="schedule-time">08:00 - 10:00</span>
                        <span class="schedule-subject">Base de Datos</span>
                    </div>
                    <div class="schedule-item">
                        <span class="schedule-time">12:00 - 14:00</span>
                        <span class="schedule-subject">Autómatas</span>
                    </div>
                </div>

                <div class="day">
                    <h4>Jueves</h4>
                    <div class="schedule-item">
                        <span class="schedule-time">10:00 - 12:00</span>
                        <span class="schedule-subject">Redes</span>
                    </div>
                </div>

                <div class="day">
                    <h4>Viernes</h4>
                    <div class="schedule-item">
                        <span class="schedule-time">10:00 - 12:00</span>
                        <span class="schedule-subject">Programación</span>
                    </div>
                    <div class="schedule-item">
                        <span class="schedule-time">12:00 - 14:00</span>
                        <span class="schedule-subject">Autómatas</span>
                    </div>
                </div>

            </div>

        </section>

    </main>

</div>

<!-- Modal Agregar Materia -->
<div id="modalMateria" class="modal">

    <div class="modal-contenido">

        <span class="cerrarMateria">&times;</span>

        <h2>Agregar nueva materia</h2>

        <form id="formMateria">

            <div class="form-group">
                <label>Nombre de la materia *</label>
                <input type="text" placeholder="Ej. Base de Datos">
            </div>

            <div class="form-group">
                <label>Docente *</label>
                <input type="text" placeholder="Nombre del docente">
            </div>
           
            <div class="form-group">
                <label>Descripción *</label>
                <input type="text" placeholder="Descripción de la calse">
            </div>


            <div class="form-group">
                <label>Aula o Laboratorio</label>
                <input type="text" placeholder="Ej. Laboratorio 2">
            </div>


            <div class="form-group">
                <label>Día de clase</label>
                <input type="text" placeholder="Ej. Lunes y martes">
            </div>

            <div class="double-field">

                <div class="form-group">
                    <label>Hora de inicio</label>
                    <input type="time">
                </div>

                <div class="form-group">
                    <label>Hora de fin</label>
                    <input type="time">
                </div>

            </div>

            <div class="form-buttons">

                <button type="button"
                        class="btn-secondary"
                        id="cancelarMateria">

                    Cancelar

                </button>

                <button type="submit"
                        class="btn-primary">

                    Guardar materia

                </button>

            </div>

        </form>

    </div>

</div>







<!-- Modal Eliminar Materia -->

<div id="modalEliminarMateria" class="modal">

    <div class="modal-eliminar">

        <div class="icono-eliminar">
            🗑
        </div>

        <h2>Eliminar materia</h2>

        <p>
            ¿Estás seguro de que deseas eliminar esta materia?
            Esta acción no se puede deshacer.
        </p>

        <div class="botones-eliminar">

            <button
                id="cancelarEliminarMateria"
                class="btn-cancelar">

                Cancelar

            </button>

            <button
                id="confirmarEliminarMateria"
                class="btn-eliminar">

                Eliminar

            </button>

        </div>

    </div>

</div>



<script>

const modalMateria =
document.getElementById("modalMateria");

const abrirMateria =
document.getElementById("abrirModalMateria");

const cerrarMateria =
document.querySelector(".cerrarMateria");

const cancelarMateria =
document.getElementById("cancelarMateria");

const formularioMateria =
document.getElementById("formMateria");

const modalEliminarMateria =
document.getElementById("modalEliminarMateria");

const btnEliminarBaseDatos =
document.getElementById("btnEliminarBaseDatos");

const cancelarEliminarMateria =
document.getElementById("cancelarEliminarMateria");

const confirmarEliminarMateria =
document.getElementById("confirmarEliminarMateria");

const materiaBaseDatos =
document.getElementById("materiaBaseDatos");


const editarBaseDatos =
document.getElementById("editarBaseDatos");

editarBaseDatos.addEventListener("click", () => {

    document.querySelector("#modalMateria h2").textContent =
    "Editar materia";

    modalMateria.style.display = "flex";

});

abrirMateria.addEventListener("click", () => {

    document.querySelector("#modalMateria h2").textContent =
    "Agregar nueva materia";

    formularioMateria.reset();
    modalMateria.style.display = "flex";

});

cerrarMateria.addEventListener("click", () => {

    modalMateria.style.display = "none";

});

cancelarMateria.addEventListener("click", () => {

    modalMateria.style.display = "none";

});

formularioMateria.addEventListener("submit", function(e){

    e.preventDefault();

    document.querySelector("#modalMateria .modal-contenido").innerHTML = `

        <div style="text-align:center;padding:30px;">

            <div style="
                width:60px;
                height:60px;
                border-radius:50%;
                border:2px solid #2563eb;
                margin:0 auto 20px;
                display:flex;
                align-items:center;
                justify-content:center;
                color:#2563eb;
                font-size:28px;
            ">
                ✓
            </div>

            <h2>Cambios guardados correctamente</h2>

            <p>
                La materia se registró correctamente.
            </p>

            <button id="cerrarConfirmacion"
                    class="btn-primary">

                Cerrar

            </button>

        </div>

    `;

    document
        .getElementById("cerrarConfirmacion")
        .addEventListener("click", () => {

            modalMateria.style.display = "none";
            location.reload();

        });

});
  
btnEliminarBaseDatos.addEventListener("click", () => {

    modalEliminarMateria.style.display = "flex";

});

cancelarEliminarMateria.addEventListener("click", () => {

    modalEliminarMateria.style.display = "none";

});

confirmarEliminarMateria.addEventListener("click", () => {

    materiaBaseDatos.remove();

    modalEliminarMateria.style.display = "none";

});

</script>

</body>
</html>