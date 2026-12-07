<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Contraseña</title>
    <link rel="stylesheet" href="/agenda-lex/public/css/main.css">
</head>
<body>
    <main class="recuperar_password-main">
        <section class="recuperar_password-main-section background">
            <p class="recuperar_password-main-section--p">Para poder recuperar tu contraseña pon tu teléfono y email</p>
            <form action="/agenda-lex/private/controlador/recuperar_password_control.php" method="POST" class="recuperar_password-main-section-form">
                
                <div class="recuperar_password-main-section-form-div">
                    <label for="">Email</label>
                    <input type="email" placeholder="Email" name="email">
                </div>
                <div class="recuperar_password-main-section-form-div">
                    <label for="">Telefono</label>
                    <input type="phone" placeholder="Teléfono" name="phone">
                </div>

                <button class="button-primario">Enviar</button>
            </form>
            <a href="/agenda-lex/public/pages/private/inicio_registro.php" class="recuperar_password-main-section--a">Volver a Iniciar Sesión</a>
            <p class="recuperar_password-main-section--p"><?php if(isset($texto)){echo $texto;} ?></p>

        </section>
    </main>


</body>
</html>