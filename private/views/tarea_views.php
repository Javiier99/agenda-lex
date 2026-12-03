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
                    
                    <form action="../controlador/tarea_controller.php" method="POST" class="pageTask-div-div1-form form-page-tareas">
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

                    </form>

                </div>
                <div class="pageTask-div-div2 background">
                    <div class="pageTask-div-div2-div1">
                        <div><p>Hoy <span>{Número}</span></p></div>
                        <div><p>Pendientes <span>{Número}</span></p></div>
                        <div><p>Vencidas <span>{Número}</span></p></div>
                        <div><p>Completadas <span>{Número}</span></p></div>
                        <div><p>Todas <span>{Número}</span></p></div>
                    </div>

                    <form action="" method="GET" class="pageTask-div-div2-form">
                        <!-- Aquí están todos los clientes con un filtro -->
                        <label for="">Filtro Tareas</label>
                        <select name="" id="">
                            <option value="">Cliente 1</option>
                        </select>
                    </form>
                    <div class="pageTask-div-div2-div2">
                        <!-- Aquí irán todas las tareas con un foreach donde se incluye el formulario -->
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



        </section>
    </main>

    <script type="module" src="/agenda-lex/public/js/tareas/tareas.js"></script>
</body>
</html>