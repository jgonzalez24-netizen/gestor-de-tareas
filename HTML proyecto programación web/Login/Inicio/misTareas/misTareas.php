<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>EduTask</title>
    <link rel="stylesheet" href="styleMisTareas.css">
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
                <div>
                    <h1>Mis tareas</h1>
                    <p>8 tareas registradas · 4 por completar · 4 completadas</p>
                </div>

                <button type="button" class="btn-add" id="abrirModal">+ Agregar tarea</button>
            </section>

            <section class="tasks-layout">

                <div class="tasks-left">
                    <div class="card filters">
                        <input type="text" placeholder="Buscar por nombre o descripción">

                        <div class="filters-row">
                            <div class="filter-group">
                                <label>Materia</label>
                                <select>
                                    <option>Todas</option>
                                </select>
                            </div>

                            <div class="filter-group">
                                <label>Prioridad</label>
                                <select>
                                    <option>Todas</option>
                                </select>
                            </div>

                            <div class="filter-group">
                                <label>Fecha</label>
                                <select>
                                    <option>Octubre 2026</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="card task-list-card">
                        <div class="list-header">
                            <h3>Mis tareas · 8 registradas</h3>
                        </div>

                        <div class="task-item" id="tareaConsulta">
                            <div class="task-info">
                                <input type="checkbox">
                                <div>
                                    <h4>Consultas SQL</h4>
                                    <p>Base de Datos · 07 oct · 23:59</p>
                                    <div class="task-meta">
                                        <span class="badge priority-high">Prioridad: Alta</span>
                                        <span class="badge status-progress">En curso</span>
                                    </div>
                                </div>
                            </div>

                            <div class="task-actions">
                                <a href="#" class="action-edit" id="editarConsulta">Editar</a>
                                <a href="#" class="action-delete" id="btnEliminarConsulta">Eliminar</a>
                            </div>
                        </div>

                        <div class="list-footer">
                            Mostrando 1 de 8 tareas · 4 por completar · 4 completadas
                        </div>
                    </div>
                </div>

                <div class="tasks-right">
                    <div class="card">
                        <h3>Crear o editar tarea</h3>

                        <form >
                            <div class="form-group">
                                <label>Nombre *</label>
                                <input type="text" placeholder="Ej. Consultas SQL">
                            </div>

                            <div class="form-group">
                                <label>Descripción *</label>
                                <textarea placeholder="Describe los detalles de la tarea"></textarea>
                            </div>

                            <div class="form-group">
                                <label>Materia *</label>
                                <select>
                                    <option>Base de Datos</option>
                                </select>
                            </div>

                            <div class="double-field">
                                <div class="form-group">
                                    <label>Fecha de entrega *</label>
                                    <input type="date">
                                </div>

                                <div class="form-group">
                                    <label>Hora de entrega *</label>
                                    <input type="time">
                                </div>
                            </div>

                            <div class="double-field">
                                <div class="form-group">
                                    <label>Prioridad *</label>
                                    <select>
                                        <option>Alta</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Estado *</label>
                                    <select>
                                        <option>En curso</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Recordatorio *</label>
                                <select>
                                    <option>Sin recordatorio</option>
                                    <option>1 hora antes</option>
                                    <option>1 día antes</option>
                                </select>
                            </div>

                            <div class="form-buttons">
                                <button type="button" class="btn-secondary">Cancelar</button>
                                <button type="submit" class="btn-primary">Guardar tarea</button>
                            </div>
                        </form>
                    </div>
                </div>

            </section>

        </main>

    </div>

        <!-- Ventana de agregar tareas -->
        <div id="modalNuevaTarea" class="modal">
            <div class="modal-contenido">

                <span class="cerrar">&times;</span>

                <h2>Agregar nueva tarea</h2>

       <form id="formTarea">

            <div class="form-group">
                <label>Nombre *</label>
                <input type="text" placeholder="Nombre de la tarea">
            </div>

            <div class="form-group">
                <label>Descripción *</label>
                <textarea placeholder="Describe tu tarea"></textarea>
            </div>

            <div class="form-group">
                <label>Materia *</label>
                <select>
                    <option>Selecciona una materia</option>
                </select>
            </div>

            <div class="double-field">

                <div class="form-group">
                    <label>Fecha de entrega *</label>
                    <input type="date">
                </div>

                <div class="form-group">
                    <label>Hora *</label>
                    <input type="time">
                </div>

            </div>

            <div class="form-group">
                <label>Prioridad *</label>

                <div style="display:flex; gap:20px;">

                    <label>
                        <input type="radio" name="prioridad">
                        Baja
                    </label>

                    <label>
                        <input type="radio" name="prioridad">
                        Media
                    </label>

                    <label>
                        <input type="radio" name="prioridad">
                        Alta
                    </label>

                </div>
            </div>

            <div class="form-group">
                <label>Recordatorio</label>

                <select>
                    <option>Selecciona un recordatorio</option>
                    <option>1 hora antes</option>
                    <option>1 día antes</option>
                </select>
            </div>

            <div class="form-buttons">
                <button type="button" class="btn-secondary">
                    Cancelar
                </button>

                <button type="submit" class="btn-primary">
                    Guardar tarea
                </button>
            </div>

            

        </form>
            <div id="confirmacionGuardado" class="confirmacion">

                <div class="icono-check">
                    ✓
                </div>

                <h2>Tarea guardada exitosamente</h2>

                <p>
                    Tu nueva tarea se ha registrado correctamente.
                </p>

                <button id="btnAceptar" class="btn-primary">
                    Aceptar
                </button>

            </div>

            
             

        </div>

        
        </div>

        <div id="modalEliminar" class="modal">

            <div class="modal-contenido">

                <h2>Eliminar tarea</h2>

                <p>
                    ¿Estás seguro de que deseas eliminar esta tarea?
                </p>

                <p>
                    Esta acción no se puede deshacer.
                </p>

                <div class="form-buttons">

                    <button id="cancelarEliminar"
                        class="btn-secondary">
                        Cancelar
                    </button>

                    <button id="confirmarEliminar"
                        class="btn-primary">
                        Eliminar
                    </button>

                </div>

            </div>

        </div>
        
    <script>

/* ==========================
   MODAL AGREGAR TAREA
========================== */

    const modal = document.getElementById("modalNuevaTarea");
    const abrir = document.getElementById("abrirModal");
    const cerrar = document.querySelector(".cerrar");
    const formulario = document.getElementById("formTarea");

    abrir.addEventListener("click", () => {

        document.querySelector(".modal-contenido h2").textContent =
        "Agregar nueva tarea";

        modal.style.display = "flex";

    });

    cerrar.addEventListener("click", () => {

        modal.style.display = "none";

    });

    window.addEventListener("click", (e) => {

        if (e.target === modal) {

            modal.style.display = "none";

        }

    });


    /* ==========================
    GUARDAR TAREA
    ========================== */

    formulario.addEventListener("submit", function(e){

        e.preventDefault();

        document.querySelector(".modal-contenido").innerHTML = `

            <div style="text-align:center;padding:30px;">

                <div style="
                    width:60px;
                    height:60px;
                    border-radius:50%;
                    border:2px solid #2563eb;
                    margin:0 auto 20px auto;
                    display:flex;
                    justify-content:center;
                    align-items:center;
                    color:#2563eb;
                    font-size:28px;
                    font-weight:bold;
                ">
                    ✓
                </div>

                <h2>Tarea guardada exitosamente</h2>

                <p style="margin:15px 0;color:#6b7280;">
                    Tu nueva tarea se ha registrado correctamente.
                </p>

                <button id="btnAceptar" class="btn-primary">
                    Aceptar
                </button>

            </div>

        `;

        document
            .getElementById("btnAceptar")
            .addEventListener("click", () => {

                modal.style.display = "none";

                location.reload();

            });

    });


    /* ==========================
    EDITAR TAREA
    ========================== */

    const editarConsulta =
        document.getElementById("editarConsulta");

    editarConsulta.addEventListener("click", function(e){

        e.preventDefault();

        modal.style.display = "flex";

        document.querySelector(".modal-contenido h2").textContent =
        "Editar tarea";

    });


    /* ==========================
    ELIMINAR TAREA
    ========================== */

    const modalEliminar =
        document.getElementById("modalEliminar");

    const btnEliminar =
        document.getElementById("btnEliminarConsulta");

    const cancelarEliminar =
        document.getElementById("cancelarEliminar");

    const confirmarEliminar =
        document.getElementById("confirmarEliminar");

    const tarea =
        document.getElementById("tareaConsulta");


    btnEliminar.addEventListener("click", function(e){

        e.preventDefault();

        modalEliminar.style.display = "flex";

    });


    cancelarEliminar.addEventListener("click", () => {

        modalEliminar.style.display = "none";

    });


    confirmarEliminar.addEventListener("click", () => {

        tarea.remove();

        modalEliminar.style.display = "none";

    });

</script>    
    
</body>
</html>