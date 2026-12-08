<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DashBoard de <?php echo $nombreUsuario; ?></title>
    <link rel="stylesheet" href="/agenda-lex/public/css/main.css">
</head>
<body>
<main class="all-pages-main">
        <section class="all-pages-main-section1">
            <!-- Esta es la sección la que deberemos de mantener  -->

            <?php require_once __DIR__ . "/templates/page_abogados.php"; ?>

        </section>
        <section class="all-pages-main-section2">
            <!-- Aqui irá todo el contenido de la página -->
            <div class="dashboard-main-section2">

                <div class="dashboard-main-section2-div1">
                    <p><?php echo $objetoAbogado->getFechaHoy(); ?></p>
                    <div class="dashboard-main-section2-div1-div">
                        <h1>Hola, <?php echo "$nombreUsuario $apellidoUsuario"; ?></h1>
                        <button class="button-primario dashboard-main-section2-div1-div-nuevaTarea"> + Nueva Tarea</button>
                    </div>
                </div>

                <div class="dashboard-main-section2-div2">
                    <div class="dashboard-main-section2-div2-div">
                        <div class="dashboard-main-section2-div2-div-div1">
                            <img class="imganes-dashboard" src="../../src/img/person.png" alt="img">
                        </div>
                        <div class="dashboard-main-section2-div2-div-div2">
                            <p>Clientes</p>
                            <p class="dashboard-main-section2-div2-div-div2--p"><?= $totalClientes ?></p>
                        </div>
                    </div>
                    <div class="dashboard-main-section2-div2-div">
                        <div class="dashboard-main-section2-div2-div-div1">
                            <img class="imganes-dashboard" src="../../src/img/calendar.png" alt="img">
                        </div>
                        <div class="dashboard-main-section2-div2-div-div2">
                            <p>Tareas para Hoy</p>
                            <p class="dashboard-main-section2-div2-div-div2--p"><?= $contHoyPorHacer ?> <span class="dashboard-main-section2-div2-div-div2--p--span">/ <?= $contHoyTotal ?></span></p>
                        </div>
                    </div>
                    <div class="dashboard-main-section2-div2-div">
                        <div class="dashboard-main-section2-div2-div-div1">
                            <img class="imganes-dashboard" src="../../src/img/pendienteCalendar.png" alt="img">
                        </div>
                        <div class="dashboard-main-section2-div2-div-div2">
                            <p>Pendientes</p>
                            <p class="dashboard-main-section2-div2-div-div2--p"><?= $contPendientes ?></p>
                        </div>
                    </div>
                    <div class="dashboard-main-section2-div2-div">
                        <div class="dashboard-main-section2-div2-div-div1">
                            <img class="imganes-dashboard" src="../../src/img/vencidaCalendar.png" alt="img">
                        </div>
                        <div class="dashboard-main-section2-div2-div-div2">
                            <p>Vencidas</p>
                            <p class="dashboard-main-section2-div2-div-div2--p"><?= $contVencidas ?></p>
                        </div>
                    </div>
                </div>

                <div class="dashboard-main-section2-div3">

                    <div class="dashboard-main-section2-div3-div1">
                        <div class="dashboard-main-section2-div3-div1-div">
                            <div class="dashboard-main-section2-div3-div1-div-div">
                                <h2>Tareas de Hoy</h2>
                                <p><?= $contHoyPorHacer ?> por hacer de <?= $contHoyTotal ?></p>
                            </div>
                            <a href="./tareas.php" class="dashboard-main-section2-div3-div1-div--a">Ver todas las tareas ></a>
                        </div>

                        <div class="dashboard-main-section2-div3-div1-div2">

                            <?php if (empty($tareasProximas)): ?>
                                <p>No hay tareas próximas.</p>
                            <?php endif; ?>

                            <?php foreach ($tareasProximas as $tarea): ?>
                                <?php $terminada = $tarea['terminado_tareas'] == 1; ?>
                                <form action="/agenda-lex/private/controlador/tarea_controller.php" method="POST" class="dashboard-main-section2-div3-div1-div2-div">
                                    <input type="hidden" name="accion" value="completar">
                                    <input type="hidden" name="idTarea" value="<?= $tarea['id_tareas'] ?>">
                                    <input type="hidden" name="volver" value="dashboard">
                                    <input type="hidden" name="terminado" value="0">

                                    <input type="checkbox" name="terminado" value="1"
                                        class="dashboard-main-section2-div3-div1-div2-div--input"
                                        onchange="this.form.submit()"
                                        <?= $terminada ? 'checked' : '' ?>>

                                    <div class="dashboard-main-section2-div3-div1-div2-div-div">
                                        <h3><?= htmlspecialchars($tarea['titulo_tareas']) ?></h3>
                                        <p><?= htmlspecialchars($tarea['descripcion_tareas']) ?></p>
                                        <div class="dashboard-main-section2-div3-div1-div2-div-div-div">
                                            <p class="dashboard-main-section2-div3-div1-div2-div-div-div--nombre dashboard-main-section2-div3-div1-div2-div-div-div--fondo">
                                                <?= htmlspecialchars($tarea['nombre_cliente']) ?>
                                            </p>
                                            <p class="dashboard-main-section2-div3-div1-div2-div-div-div--fondo dashboard-main-section2-div3-div1-div2-div-div-div--fecha">
                                                <img class="imganes" src="../../src/img/calendar.png" alt="img"> <?= date('d-m-Y', strtotime($tarea['fecha_tareas'])) ?>
                                            </p>
                                            <p class="dashboard-main-section2-div3-div1-div2-div-div-div--fondo <?= $terminada ? 'dashboard-main-section2-div3-div1-div2-div-div-div--completada' : 'dashboard-main-section2-div3-div1-div2-div-div-div--pendiente' ?>">
                                                <?= $terminada ? 'Completada' : 'Pendiente' ?>
                                            </p>
                                        </div>
                                    </div>
                                </form>
                            <?php endforeach; ?>

                        </div>
                    </div>
                    <div class="dashboard-main-section2-div3-div2">
                        <div class="dashboard-main-section2-div3-div2-div">
                            <div>
                                <h2>Clientes</h2>
                                <p>Ordenados por clientes</p>
                            </div>
                            <a href="./clientes.php">Ver todos los clientes ></a>
                        </div>
                        
                        <div class="dashboard-main-section2-div3-div2-div2">
                            <?php foreach ($clientesDashboard as $cliente): ?>
                                <div class="dashboard-main-section2-div3-div2-div2-div">
                                    <div class="dashboard-main-section2-div3-div2-div2-div-div">
                                        <h3><?= htmlspecialchars($cliente['nombre_cliente'] . ' ' . $cliente['apellidos_clientes']) ?></h3>
                                        <p><?= htmlspecialchars($cliente['empresa_clientes'] ?: 'Sin empresa') ?></p>
                                    </div>
                                    <p><?= $cliente['pendientes'] ?> pendientes</p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                    </div>


                </div>
                


            </div>



        </section>

    </main>
            <!-- Popup crear tarea -->
    <section class="dashboard-popup-nuevaTarea hidden">
        <div class="dashboard-popup-nuevaTarea-div">
            <form action="/agenda-lex/private/controlador/tarea_controller.php" method="POST" class="pageTask-div-div1-form background">
                <div class="pageTask-div-div1-form-div">
                    <label for="">Título Tarea</label>
                    <input type="text" name="tituloTarea" class="tituloTarea">
                    <p class="error errorTitulo"></p>
                </div>
                
                <div class="pageTask-div-div1-form-div">
                    <label for="">Clientes</label>
                    <!-- Se debe de obligatoriamente crear un cliente para poder crear una tarea -->
                    <select name="clienteSeleccionado" id="seleccionarCliente">
                        <?php foreach ($listaClientes as $cliente): ?>
                            <option value="<?= $cliente['id_clientes'] ?>">
                                <?= htmlspecialchars($cliente['nombre_cliente']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <p class="error errorCliente"></p>
                </div>
                
                <div class="pageTask-div-div1-form-div">
                    <label for="">Fecha Fin tarea</label>
                    <input type="date" name="fechaFinTarea" id="fechaFinTarea">
                    <p class="error errorFecha"></p>
                </div>
                
                <div class="pageTask-div-div1-form-div">
                    <label for="">Descripción</label>
                    <textarea name="descripcionTarea" id="descripcionTarea" cols="30" rows="10"></textarea>
                    <p class="error errorDescripcion"></p>
                </div>
                <input type="hidden" name="accion" value="crear">
                <input type="hidden" name="volver" value="dashboard">

                <button type="submit" class="button-primario">Enviar</button>
                <p class="textoRojo cerrarPopupDashboard">Cerrar Pestaña</p>
            </form>
        </div>
    </section>


    <script type="module" src="/agenda-lex/public/js/dashboard/dashboard.js"></script>
</body>
</html>