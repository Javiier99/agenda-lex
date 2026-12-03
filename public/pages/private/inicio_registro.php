<?php
    session_start();
    unset($_SESSION['intento_inicio_sesion'], $_SESSION['accion_usuario']);
    if(!empty($_SESSION['iniciada'])){
        // * Ocultado por el momento hasta terminar toda la página
        // header('Location: /agenda-lex/public/pages/private/dashboard.php');
        // exit();

    }

    $correoUsuario = '';
    if(isset($_GET['correo'])){
        $correoUsuario = $_GET['correo'];
    }

    $texto = '';
    if(isset($_GET['resultado'])){
        $texto = $_GET['resultado'];
    }



    

    require_once __DIR__ . '/../../../private/views/inicio_registro_views.php';

?>


