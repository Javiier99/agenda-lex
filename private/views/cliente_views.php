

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

            <div class="pageCliente-div">
                <h1>Clientes</h1>
                <button class="button-primario pageCliente-div--button">Crear Nuevo Cliente</button>
            </div>
            
            <div class="pageCliente-div2">

                <div class="pageCliente-div2-div1 background">
                    <div class="pageCliente-div2-div1-div">
                        <form action="" method="GET" class="pageCliente-div2-div1-div-form">
                            <input type="text" name="buscar" placeholder="Nombre cliente a buscar"
                                value="<?= htmlspecialchars($buscar) ?>">
                            <button class="button-acento" type="submit">Buscar Cliente</button>
                        </form>
                        <p><?= count($listaClientes) ?></p>

                    </div>

                    <div class="pageCliente-div2-div1-div2">
                        <table class="pageCliente-div2-div1-div2-table">
                            <thead >
                                <tr class="pageCliente-div2-div1-div2-table-thead-tr">
                                    <th>Cliente</th>
                                    <th>Contacto</th>
                                    <th>Tareas</th>
                                </tr>
                            </thead>
                            <tbody class="pageCliente-div2-div1-div2-table-tbody">

                                <?php foreach ($listaClientes as $cliente): ?>
                                    <tr class="pageCliente-div2-div1-div2-table-tbody-tr"
                                        onclick="window.location='?id=<?= $cliente['id_clientes'] ?>'"
                                        style="cursor: pointer;">
                                        <td>
                                            <span><?= htmlspecialchars($cliente['nombre_cliente'] . ' ' . $cliente['apellidos_clientes']) ?></span>
                                        </td>
                                        <td>
                                            <span><?= htmlspecialchars($cliente['correo_clientes']) ?></span>
                                        </td>
                                        <td>
                                            <span>0</span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>

                            </tbody>
                        </table>
                    </div>

                </div>


                <div class="pageCliente-div2-div2 background">
                    <?php if ($clienteSeleccionado): ?>

                        <div class="pageCliente-div2-div2-div">
                            <h2><?= htmlspecialchars($clienteSeleccionado['nombre_cliente'] . ' ' . $clienteSeleccionado['apellidos_clientes']) ?></h2>

                            <div>
                                <form action="/agenda-lex/private/controlador/cliente_controller.php" method="POST" style="display: inline;">
                                    <input type="hidden" name="accion" value="completar">
                                    <input type="hidden" name="idCliente" value="<?= $clienteSeleccionado['id_clientes'] ?>">
                                    <input type="hidden" name="terminado" value="<?= $clienteSeleccionado['terminado_clientes'] == 1 ? 0 : 1 ?>">
                                    <button type="submit" class="<?= $clienteSeleccionado['terminado_clientes'] == 1 ? 'boton-terminado' : 'boton-activo' ?>">
                                        <?= $clienteSeleccionado['terminado_clientes'] == 1 ? 'Terminado · Reabrir' : 'Activo · Completar' ?>
                                    </button>
                                </form>
                                <button class="button-acento cliente-editar-button">Editar</button>
                            </div>
                        </div>



                        <div class="pageCliente-div2-div2-div2">
                            <div>
                                <p>Correo</p>
                                <p><?= htmlspecialchars($clienteSeleccionado['correo_clientes']) ?></p>
                            </div>


                            
                            <div>
                                <p>Teléfono</p>
                                <p class="<?php echo empty($clienteSeleccionado['telefono_clientes']) ? 'pendiente-texto' : ''  ?>"><?= htmlspecialchars($clienteSeleccionado['telefono_clientes'] ?: 'Pendiente') ?></p>
                            </div>
                            <div>
                                <p>DNI/NIF</p>
                                <p class="<?php echo empty($clienteSeleccionado['dni_nif_clientes']) ? 'pendiente-texto' : ''  ?>"><?= htmlspecialchars($clienteSeleccionado['dni_nif_clientes'] ?: 'Pendiente') ?></p>
                            </div>
                            <div>
                                <p>Empresa</p>
                                <p class="<?php echo empty($clienteSeleccionado['empresa_clientes']) ? 'pendiente-texto' : ''  ?>"><?= htmlspecialchars($clienteSeleccionado['empresa_clientes'] ?: 'Pendiente') ?></p>
                            </div>
                        </div>
 
                        
                    <div class="pageCliente-div2-div2-div3">
                        <div class="pageCliente-div2-div2-div3-div1">
                            <p>Tareas <span>(<?= count($tareasCliente) ?>)</span></p>

                            <?php if ($clienteSeleccionado['terminado_clientes'] == 0): ?>
                                <button class="button-acento button-crear-nueva-tarea">+ Nueva Tarea</button>
                            <?php endif; ?>
                        </div>
                        <div class="pageCliente-div2-div2-div3-div2">

                            <?php if (empty($tareasCliente)): ?>
                                <p>Este cliente no tiene tareas.</p>
                            <?php endif; ?>

                            <?php foreach ($tareasCliente as $tarea): ?>
                                <?php
                                    if ($tarea['terminado_tareas'] == 1) {
                                        $estado = 'Completada';
                                    } elseif ($tarea['fecha_tareas'] < date('Y-m-d')) {
                                        $estado = 'Vencida';
                                    } else {
                                        $estado = 'Pendiente';
                                    }
                                ?>
                                <div class="pageTask-div-div2-div2-form">
                                    <div class="pageTask-div-div2-div2-form-div">
                                        <div class="pageTask-div-div2-div2-form-div-div1">
                                            <form action="/agenda-lex/private/controlador/tarea_controller.php" method="POST">
                                                <input type="hidden" name="accion" value="completar">
                                                <input type="hidden" name="idTarea" value="<?= $tarea['id_tareas'] ?>">
                                                <input type="hidden" name="volver" value="clientes">
                                                <input type="hidden" name="idCliente" value="<?= $clienteSeleccionado['id_clientes'] ?>">

                                                <input type="hidden" name="terminado" value="0">
                                                <input type="checkbox" name="terminado" value="1"
                                                    onclick="this.form.submit()"
                                                    <?= $tarea['terminado_tareas'] == 1 ? 'checked' : '' ?>
                                                    <?= $clienteSeleccionado['terminado_clientes'] == 1 ? 'disabled' : '' ?>>
                                            </form>
                                            
                                        </div>
                                        <div class="pageTask-div-div2-div2-form-div-div2">
                                            <h3><?= htmlspecialchars($tarea['titulo_tareas']) ?></h3>
                                            <p><?= date('d-m-Y', strtotime($tarea['fecha_tareas'])) ?></p>
                                            <p><?= htmlspecialchars($tarea['descripcion_tareas']) ?></p>
                                            <div class="pageTask-div-div2-div2-form-div-div2-div">
                                                <p class=" estado-taera <?php  echo strtolower($estado); ?>"><?php echo $estado; ?></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>

                        </div>
                        </div>

                        <?php else: ?>

                        <p>Selecciona un cliente para ver sus datos.</p>

                        <?php endif; ?>
                </div>

            </div>
        
        
        </section>



    </main>

    <!-- Seccion para crear nuevo cliente -->

    <section class="dashboard-popup-nuevaTarea hidden">
        <div class="dashboard-popup-nuevaTarea-div">
            <form action="/agenda-lex/private/controlador/cliente_controller.php" method="POST" class="popupCliente-div-form background">
                <div class="popupCliente-div-form-div">
                    <label for="">Nombre</label>
                    <input type="text" class="inputClienteNombre" name="clienteNombre">
                    <p class="error errorNombre"></p>
                </div>
                <div class="popupCliente-div-form-div">
                    <label for="">Apellido</label>
                    <input type="text" class="inputClienteApellido" name="clienteApellido">
                    <p class="error errorApellidos"></p>
                </div>
                <div class="popupCliente-div-form-div">
                    <label for="">Correo</label>
                    <input type="mail" class="inputClienteCorreo" name="clienteCorreo">
                    <p class="error errorCorreos"></p>
                </div>
                <div class="popupCliente-div-form-div">
                    <label for="">Teléfono</label>
                    <input type="text" class="inputClienteTelefono" name="clienteTelefono">
                    <p class="error errorTelefono"></p>
                </div>
                <div class="popupCliente-div-form-div">
                    <label for="">DNI/NIF</label>
                    <input type="text" class="inputClienteDni" name="clienteDniNif">
                    <p class="error errorDni"></p>
                </div>
                <div class="popupCliente-div-form-div">
                    <label for="">Empresa</label>
                    <input type="text" class="inputClienteEmpresa" name="clienteEmpresa">
                    <p class="error errorEmpresa"></p>
                </div>
                
                <input type="hidden"> <!-- Colocar en el value el id del abogado -->
                <button type="submit" class="button-primario popupCliente-div-form--button">Crear Nuevo Cliente</button>
                <p class="textoRojo cerrarPopupCliente">Cerrar Pestaña</p>
            </form>
        </div>
    </section>

    <!-- Para cuando queramos editar el cliente -->
    <section class="dashboard-popup-nuevaTarea cliente-popup hidden">
        <div class="dashboard-popup-nuevaTarea-div">
            
            <?php if ($clienteSeleccionado): ?>
                <form action="/agenda-lex/private/controlador/cliente_controller.php" method="POST" class="popupCliente-div-form background">
                    <input type="hidden" name="accion" value="editar">
                    <input type="hidden" name="idCliente" value="<?= $clienteSeleccionado['id_clientes'] ?>">

                    <div class="popupCliente-div-form-div">
                        <label for="editarNombre">Nombre</label>
                        <input type="text" id="editarNombre" name="clienteNombre"
                            value="<?= htmlspecialchars($clienteSeleccionado['nombre_cliente']) ?>">
                        <p class="error errorNombre"></p>
                    </div>
                    <div class="popupCliente-div-form-div">
                        <label for="editarApellido">Apellido</label>
                        <input type="text" id="editarApellido" name="clienteApellido"
                            value="<?= htmlspecialchars($clienteSeleccionado['apellidos_clientes']) ?>">
                        <p class="error errorApellidos"></p>
                    </div>
                    <div class="popupCliente-div-form-div">
                        <label for="editarCorreo">Correo</label>
                        <input type="email" id="editarCorreo" name="clienteCorreo"
                            value="<?= htmlspecialchars($clienteSeleccionado['correo_clientes']) ?>">
                        <p class="error errorCorreos"></p>
                    </div>
                    <div class="popupCliente-div-form-div">
                        <label for="editarTelefono">Teléfono</label>
                        <input type="text" id="editarTelefono" name="clienteTelefono"
                            value="<?= htmlspecialchars($clienteSeleccionado['telefono_clientes']) ?>">
                        <p class="error errorTelefono"></p>
                    </div>
                    <div class="popupCliente-div-form-div">
                        <label for="editarDni">DNI/NIF</label>
                        <input type="text" id="editarDni" name="clienteDniNif"
                            value="<?= htmlspecialchars($clienteSeleccionado['dni_nif_clientes']) ?>">
                        <p class="error errorDni"></p>
                    </div>
                    <div class="popupCliente-div-form-div">
                        <label for="editarEmpresa">Empresa</label>
                        <input type="text" id="editarEmpresa" name="clienteEmpresa"
                            value="<?= htmlspecialchars($clienteSeleccionado['empresa_clientes']) ?>">
                        <p class="error errorEmpresa"></p>
                    </div>

                    <button type="submit" class="button-primario popupCliente-div-form--button">Guardar cambios</button>
                    <p class="textoRojo cerrarPopupModificarCliente">Cerrar Pestaña</p>
                </form>
            <?php endif; ?>





        </div>
    </section>

    <!-- Para cuando queramos crear una tarea para el cliente -->
    
    <?php if ($clienteSeleccionado): ?>
        <section class="dashboard-popup-nuevaTarea hidden cliente-popup-nuevaTarea">
            <div class="dashboard-popup-nuevaTarea-div">
                <form action="/agenda-lex/private/controlador/tarea_controller.php" method="POST" class="pageTask-div-div1-form background">
                    <input type="hidden" name="accion" value="crear">
                    <input type="hidden" name="clienteSeleccionado" value="<?= $clienteSeleccionado['id_clientes'] ?>">
                    <input type="hidden" name="volver" value="clientes">

                    <div class="pageTask-div-div1-form-div">
                        <label for="tituloTareaCliente">Título Tarea</label>
                        <input type="text" name="tituloTarea" id="tituloTareaCliente" class="tituloTarea">
                        <p class="error errorTitulo"></p>
                    </div>

                    <div class="pageTask-div-div1-form-div">
                        <label>Cliente</label>
                        <p><?= htmlspecialchars($clienteSeleccionado['nombre_cliente']) ?></p>
                    </div>

                    <div class="pageTask-div-div1-form-div">
                        <label for="fechaFinTarea">Fecha Fin tarea</label>
                        <input type="date" name="fechaFinTarea" id="fechaFinTarea">
                        <p class="error errorFecha"></p>
                    </div>

                    <div class="pageTask-div-div1-form-div">
                        <label for="descripcionTarea">Descripción</label>
                        <textarea name="descripcionTarea" id="descripcionTarea" cols="30" rows="10"></textarea>
                        <p class="error errorDescripcion"></p>
                    </div>

                    <button type="submit" class="button-primario">Enviar</button>
                    <p class="textoRojo cerrarPopupNuevaTarea">Cerrar Pestaña</p>
                </form>
            </div>
        </section>
    <?php endif; ?>


















    <script type="module" src="/agenda-lex/public/js/clientes/clientes.js"></script>
</body>
</html>