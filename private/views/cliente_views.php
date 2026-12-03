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
                            <input type="text" placeholder="Nombre cliente a buscar">
                            <button class="button-acento" type="submit">Buscar Cliente</button>
                        </form>
                        <!-- Número de clientes por esa busqueda -->
                        <p>{10}</p>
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
                                <!-- Ejemplo 1: particular con 1 tarea pendiente -->
                                <tr class="pageCliente-div2-div1-div2-table-tbody-tr">
                                    <td>
                                        <span>Nombre cliente</span>
                                    </td>
                                    <td>
                                        <span>Contacto</span>
                                    </td>
                                    <td>
                                        <span>Numero tareas</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>


                <div class="pageCliente-div2-div2 background">
                    <div class="pageCliente-div2-div2-div">
                        <h2>{Nombre Cliente}</h2>
                        <button class="button-acento">Editar</button>
                    </div>
                    <div class="pageCliente-div2-div2-div2">
                        <div>
                            <p>Correo</p>
                            <p>{Valor}</p>
                        </div>
                        <div>
                            <p>Teléfono</p>
                            <p>{Valor}</p>
                        </div>
                        <div>
                            <p>DNI/NIF</p>
                            <p>{Valor}</p>
                        </div>
                        <div>
                            <p>Empresa</p>
                            <p>{Valor}</p>
                        </div>
                    </div>
                    <div class="pageCliente-div2-div2-div3" >
                        <div class="pageCliente-div2-div2-div3-div1">
                            <p>Tareas <span>({Número Tareas})</span></p>
                            <button class="button-acento">+ Nueva Tarea</button>
                        </div>
                        <div class="pageCliente-div2-div2-div3-div2">
                            <form action="" method="POST" class="pageTask-div-div2-div2-form">
                                <div class="pageTask-div-div2-div2-form-div">
                                    <div class="pageTask-div-div2-div2-form-div-div1">
                                        <input type="checkbox">
                                    </div>
                                    <div class="pageTask-div-div2-div2-form-div-div2">
                                        <h3>{Titulo tarea}</h3>
                                        <p>{Fecha final tarea}</p>
                                        <p>{Descripción Tarea}</p>
                                        <div class="pageTask-div-div2-div2-form-div-div2-div">
                                            <p>{Cliente}</p>
                                            <p>{Fecha}</p>
                                            <p>{Estado -> Pendiente / Vencida}</p>
                                        </div>

                                    </div>
                                </div>
                                <div>
                                    <img src="#" alt="Basura Borrar">
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        
        
        </section>



    </main>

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
    <!-- <section class="dashboard-popup-nuevaTarea hidden">
        <div class="dashboard-popup-nuevaTarea-div">
            <form action="" class="popupCliente-div-form background">
                <div class="popupCliente-div-form-div">
                    <label for="">Nombre</label>
                    <input type="text">
                    <p class="error errorNombre">Error</p>
                </div>
                <div class="popupCliente-div-form-div">
                    <label for="">Apellido</label>
                    <input type="text">
                    <p class="error errorApellidos">Error</p>
                </div>
                <div class="popupCliente-div-form-div">
                    <label for="">Correo</label>
                    <input type="mail">
                    <p class="error errorCorreos">Error</p>
                </div>
                <div class="popupCliente-div-form-div">
                    <label for="">Teléfono</label>
                    <input type="text">
                    <p class="error errorTelefono">Error</p>
                </div>
                <div class="popupCliente-div-form-div">
                    <label for="">DNI/NIF</label>
                    <input type="text">
                    <p class="error errorDni">Error</p>
                </div>
                <div class="popupCliente-div-form-div">
                    <label for="">Empresa</label>
                    <input type="text">
                    <p class="error errorEmpresa">Error</p>
                </div>
                
                <input type="hidden"> <!-- Colocar en el value el id del abogado -->
                <button type="submit" class="button-primario popupCliente-div-form--button">Crear Nuevo Cliente</button>
                <p class="textoRojo cerrarPopupCliente">Cerrar Pestaña</p>
            </form>
        </div>
    </section> -->

    <script type="module" src="/agenda-lex/public/js/clientes/clientes.js"></script>
</body>
</html>