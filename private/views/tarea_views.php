<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DashBoard de <?php echo $objetoAbogado->getNombre(); ?></title>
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
            <p><?php echo $objetoAbogado->getFechaHoy(); ?></p>
            <h1>Tareas</h1>
            <div class="pageTask-div">

                <div class="pageTask-div-div1 background"> 
                    <h2>Nueva Tarea</h2>
                    
                    <form action="/agenda-lex/private/controlador/tarea_controller.php" method="POST" class="pageTask-div-div1-form form-page-tareas">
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

                        <button type="submit" class="button-primario">Enviar</button>

                    </form>

                </div>
                <div class="pageTask-div-div2 background">
                    <div class="pageTask-div-div2-div1">
                        <div><p>Hoy <span><?= $contHoy ?></span></p></div>
                        <div><p>Pendientes <span><?= $contPendientes ?></span></p></div>
                        <div><p>Vencidas <span><?= $contVencidas ?></span></p></div>
                        <div><p>Completadas <span><?= $contCompletadas ?></span></p></div>
                        <div><p>Todas <span><?= $contTodas ?></span></p></div>
                    </div>

                    <form action="" method="GET" class="pageTask-div-div2-form">
                        <label for="filtroCliente">Filtro Tareas</label>
                        <select name="cliente" id="filtroCliente" onchange="this.form.submit()">
                            <option value="0">Todos los clientes</option>
                            <?php foreach ($listaClientes as $cliente): ?>
                                <option value="<?= $cliente['id_clientes'] ?>"
                                    <?= $cliente['id_clientes'] == $idClienteFiltro ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cliente['nombre_cliente']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </form>

                    <div class="pageTask-div-div2-div2">
                        <?php if (empty($listaTareas)): ?>
                            <p>No hay tareas.</p>
                        <?php endif; ?>
                        <?php $contador = 0; ?>
                        <?php foreach ($listaTareas as $tarea): ?>
                            <?php
                                // Estado de la tarea
                                if ($tarea['terminado_tareas'] == 1) {
                                    $estado = 'Completada';
                                } elseif ($tarea['fecha_tareas'] < $hoy) {
                                    $estado = 'Vencida';
                                } else {
                                    $estado = 'Pendiente';
                                }
                                $contador++
                            ?>
                            <?php  if( $tarea['terminado_clientes'] == 0 && $contador <= 3): ?>
                            <form action="/agenda-lex/private/controlador/tarea_controller.php" method="POST" class="pageTask-div-div2-div2-form">
                                <input type="hidden" name="accion" value="completar">
                                <input type="hidden" name="idTarea" value="<?= $tarea['id_tareas'] ?>">
                                <input type="hidden" name="cliente" value="<?= $idClienteFiltro ?>">

                                <div class="pageTask-div-div2-div2-form-div">
                                    <div class="pageTask-div-div2-div2-form-div-div1">
                                        <input type="hidden" name="terminado" value="0">
                                        <input type="checkbox" name="terminado" value="1"
                                            onchange="this.form.submit()"
                                            <?= $tarea['terminado_tareas'] == 1 ? 'checked' : '' ?>
                                            <?= $tarea['terminado_clientes'] == 1 ? 'disabled' : '' ?>>
                                            
                                    </div>
                                    <div class="pageTask-div-div2-div2-form-div-div2">
                                        <h3><?= htmlspecialchars($tarea['titulo_tareas']) ?></h3>
                                        <p><?= date('d-m-Y', strtotime($tarea['fecha_tareas'])) ?></p>
                                        <p><?= htmlspecialchars($tarea['descripcion_tareas']) ?></p>
                                        <div class="pageTask-div-div2-div2-form-div-div2-div">
                                            <p><?= htmlspecialchars($tarea['nombre_cliente']) ?></p>
                                            <p class="estado-taera <?= strtolower($estado) ?>"><?= $estado ?></p>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <button type="submit" name="accion" class="basura-task" value="borrar"
                                            onclick="return confirm('¿Seguro que quieres borrar esta tarea?')">
                                        <img class="imganes " src="../../src/img/papelera-blanca.png" alt="Basura Borrar">
                                    </button>
                                </div>
                            </form>
                        <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>

            </div>



        </section>




    </main>

    <script type="module" src="/agenda-lex/public/js/tareas/tareas.js"></script>
</body>
</html>