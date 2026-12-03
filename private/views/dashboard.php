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
                    <p>{Fecha del día de hoy}</p>
                    <div class="dashboard-main-section2-div1-div">
                        <h1>Hola, <?php echo "$nombreUsuario $apellidoUsuario"; ?></h1>
                        <button class="button-primario dashboard-main-section2-div1-div-nuevaTarea"> + Nueva Tarea</button>
                    </div>
                </div>

                <div class="dashboard-main-section2-div2">
                    <div class="dashboard-main-section2-div2-div">
                        <div class="dashboard-main-section2-div2-div-div1">
                            <img src="#" alt="img">
                        </div>
                        <div class="dashboard-main-section2-div2-div-div2">
                            <p>Clientes</p>
                            <p class="dashboard-main-section2-div2-div-div2--p">{numero}</p>
                        </div>
                    </div>
                    <div class="dashboard-main-section2-div2-div">
                        <div class="dashboard-main-section2-div2-div-div1">
                            <img src="#" alt="img">
                        </div>
                        <div class="dashboard-main-section2-div2-div-div2">
                            <p>Tareas para Hoy</p>
                            <p class="dashboard-main-section2-div2-div-div2--p">{numero} <span class="dashboard-main-section2-div2-div-div2--p--span">/ {numero}</span></p>
                        </div>
                    </div>
                    <div class="dashboard-main-section2-div2-div">
                        <div class="dashboard-main-section2-div2-div-div1">
                            <img src="#" alt="img">
                        </div>
                        <div class="dashboard-main-section2-div2-div-div2">
                            <p>Pendientes</p>
                            <p class="dashboard-main-section2-div2-div-div2--p">{numero}</p>
                        </div>
                    </div>
                    <div class="dashboard-main-section2-div2-div">
                        <div class="dashboard-main-section2-div2-div-div1">
                            <img src="#" alt="img">
                        </div>
                        <div class="dashboard-main-section2-div2-div-div2">
                            <p>Vencidas</p>
                            <p class="dashboard-main-section2-div2-div-div2--p">{numero}</p>
                        </div>
                    </div>
                </div>

                <div class="dashboard-main-section2-div3">

                    <div class="dashboard-main-section2-div3-div1">
                        <div class="dashboard-main-section2-div3-div1-div">
                            <div class="dashboard-main-section2-div3-div1-div-div">
                                <h2>Tareas de Hoy</h2>
                                <p>{numero} por hacer de {numero}</p>
                            </div>
                            <a href="./tareas.php" class="dashboard-main-section2-div3-div1-div--a">Ver todas las tareas ></a>
                        </div>

                        <div class="dashboard-main-section2-div3-div1-div2">
                            <div class="dashboard-main-section2-div3-div1-div2-div">
                                <input type="checkbox" class="dashboard-main-section2-div3-div1-div2-div--input">
                                <div class="dashboard-main-section2-div3-div1-div2-div-div">
                                    <h3>Titulo tarea</h3>
                                    <p>Descripción tarea</p>
                                    <div class="dashboard-main-section2-div3-div1-div2-div-div-div">
                                        <p class="dashboard-main-section2-div3-div1-div2-div-div-div--nombre dashboard-main-section2-div3-div1-div2-div-div-div--fondo">{Nombre cliente}</p>
                                        <p class="dashboard-main-section2-div3-div1-div2-div-div-div--fondo dashboard-main-section2-div3-div1-div2-div-div-div--fecha"> <img src="#" alt="img"> {Fecha a hacer la tarea}</p>
                                        <p class="dashboard-main-section2-div3-div1-div2-div-div-div--fondo dashboard-main-section2-div3-div1-div2-div-div-div--pendiente">{Estatus -> Pendiente/completada}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="dashboard-main-section2-div3-div1-div2-div">
                                <input type="checkbox" class="dashboard-main-section2-div3-div1-div2-div--input">
                                <div class="dashboard-main-section2-div3-div1-div2-div-div">
                                    <h3>Titulo tarea</h3>
                                    <p>Descripción tarea</p>
                                    <div class="dashboard-main-section2-div3-div1-div2-div-div-div">
                                        <p class="dashboard-main-section2-div3-div1-div2-div-div-div--nombre dashboard-main-section2-div3-div1-div2-div-div-div--fondo">{Nombre cliente}</p>
                                        <p class="dashboard-main-section2-div3-div1-div2-div-div-div--fondo dashboard-main-section2-div3-div1-div2-div-div-div--fecha"> <img src="#" alt="img"> {Fecha a hacer la tarea}</p>
                                        <p class="dashboard-main-section2-div3-div1-div2-div-div-div--fondo dashboard-main-section2-div3-div1-div2-div-div-div--pendiente">{Estatus -> Pendiente/completada}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="dashboard-main-section2-div3-div1-div2-div">
                                <input type="checkbox" class="dashboard-main-section2-div3-div1-div2-div--input">
                                <div class="dashboard-main-section2-div3-div1-div2-div-div">
                                    <h3>Titulo tarea</h3>
                                    <p>Descripción tarea</p>
                                    <div class="dashboard-main-section2-div3-div1-div2-div-div-div">
                                        <p class="dashboard-main-section2-div3-div1-div2-div-div-div--nombre dashboard-main-section2-div3-div1-div2-div-div-div--fondo">{Nombre cliente}</p>
                                        <p class="dashboard-main-section2-div3-div1-div2-div-div-div--fondo dashboard-main-section2-div3-div1-div2-div-div-div--fecha"> <img src="#" alt="img"> {Fecha a hacer la tarea}</p>
                                        <p class="dashboard-main-section2-div3-div1-div2-div-div-div--fondo dashboard-main-section2-div3-div1-div2-div-div-div--completada">{Estatus -> Pendiente/completada}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="dashboard-main-section2-div3-div2">
                        <div class="dashboard-main-section2-div3-div2-div">
                            <div>
                                <h2>Clientes</h2>
                                <p>Ordenados por clientes</p>
                            </div>
                            <a href="./clientes.php">Ver todas los clientes ></a>
                        </div>
                        
                        <div class="dashboard-main-section2-div3-div2-div2">
                            <div class="dashboard-main-section2-div3-div2-div2-div">
                                <div class="dashboard-main-section2-div3-div2-div2-div-div">
                                    <h3>{Nombre cliente}</h3>
                                    <p>Nombre de la empresa</p>
                                </div>

                                <p>{Número de tareas pendientes}</p>
                                
                            </div>
                        </div>
                        
                    </div>


                </div>
                


            </div>



        </section>

    </main>
            <!-- Popup crear tarea -->
    <section class="dashboard-popup-nuevaTarea hidden">
        <div class="dashboard-popup-nuevaTarea-div">
            <form action="../controlador/tarea_controller.php" method="POST" class="pageTask-div-div1-form background">
                <div class="pageTask-div-div1-form-div">
                    <label for="">Título Tarea</label>
                    <input type="text" name="tituloTarea" class="tituloTarea">
                    <p class="error errorTitulo"></p>
                </div>
                
                <div class="pageTask-div-div1-form-div">
                    <label for="">Clientes</label>
                    <!-- Se debe de obligatoriamente crear un cliente para poder crear una tarea -->
                    <select name="clienteSeleccionado" id="seleccionarCliente">
                        <!-- Aqui saldrán todos los clientes que no están terminados -->
                        <!-- <option value="{id}">Cliente 1</option> -->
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
                

                <button type="submit" class="button-primario">Enviar</button>
                <p class="textoRojo cerrarPopupDashboard">Cerrar Pestaña</p>
            </form>
        </div>
    </section>


    <script type="module" src="/agenda-lex/public/js/dashboard/dashboard.js"></script>
</body>
</html>