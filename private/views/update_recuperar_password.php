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
            <p class="recuperar_password-main-section--p">Introduce tu nueva contraseña</p>
            <p class="recuperar_password-main-section--p">Tu correo es: <?php if(isset($emailRecuperarContraseña)){ echo $emailRecuperarContraseña; } ?> en caso de que no sea correcto, cierra la pestaña</p>
            <form action="/agenda-lex/private/controlador/update_recuperar_password_controller.php" method="POST" class="recuperar_password-main-section-form">
                
                <div class="recuperar_password-main-section-form-div">
                    <label for="">Contraseña</label>
                    <input type="password" placeholder="Contraseña" name="password">
                </div>
                <div class="recuperar_password-main-section-form-div">
                    <label for="">Repite tu contraseña</label>
                    <input type="password" placeholder="Repite tu contraseña" name="ComprobarPassword">
                </div>
                <button class="button-primario">Reestablecer Contraseña</button>
                <input type="hidden" name="idAbogado" value="<?php if(isset($resultadoTokens)){echo $resultadoTokens;} ?>">
                <input type="hidden" name="tokens" value="<?= htmlspecialchars($tokens) ?>">
                <input type="hidden" name="mail" value=" <?php echo $emailRecuperarContraseña; ?>">
            </form>
            <p class="recuperar_password-main-section--p"><?php if(isset($_GET['error'])){ echo $_GET['error']; } ?></p>

        </section>
    </main>
    <script src="/agenda-lex/public/js/update-password.js"></script>
</body>
</html>