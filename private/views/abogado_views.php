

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
            <div class="perfilAbogado-div">
                <div class="perfilAbogado-div-div">
                    <h1>Perfil Personal</h1>
                    <p>Puedes modificar el formulario para poder cambiar tus datos</p>
                </div>
                
                <form action="/agenda-lex/private/controlador/perfil-abogado.php" method="POST" class="perfilAbogado-div-form">

                    <div class="perfilAbogado-div-form-div">
                        <label for="">Nombre</label>
                        <input type="text" name="nombre" value="<?php echo $objetoAbogado->getNombre(); ?>">
                    </div>
                    <div class="perfilAbogado-div-form-div">
                        <label for="">Apellido</label>
                        <input type="text" name="apellido" value="<?php echo $objetoAbogado->getApellidos(); ?>">
                    </div>
                    <div class="perfilAbogado-div-form-div">
                        <label for="">Correo</label>
                        <input type="text" name="correo" value="<?php echo $objetoAbogado->getCorreo(); ?>">
                    </div>
                    <div class="perfilAbogado-div-form-div">
                        <label for="">Teléfono</label>
                        <input type="text" name="telefono" value="<?php echo $objetoAbogado->getTelefono(); ?>">
                    </div>
                    <p class="perfilAbogado-div-form--p">Cambiar contraseña:</p>
                    <div class="perfilAbogado-div-form-div">
                        <label for="">Contraseña</label>
                        <input type="password" name="constraseña">
                    </div>
                    <div class="perfilAbogado-div-form-div">
                        <label for="">Repite tu contraseña</label>
                        <input type="password" name="comprobarContraseña">
                    </div>
                    <input type="hidden" name="idAbogado" value="<?php echo $objetoAbogado->getId(); ?>">

                    <button class="perfilAbogado-div-form--button button-primario" type="submit">Realizar Cambios</button>
                </form>
                <?php if (!empty($actualizado)): ?>
                    <p><?php echo htmlspecialchars($actualizado); ?></p>
                <?php endif; ?>
        
            </div>
            
            
        </section>



    </main>


    <script type="module" src="/agenda-lex/public/js/"></script>
</body>
</html>