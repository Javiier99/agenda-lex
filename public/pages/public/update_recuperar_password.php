<?php




    if(isset($_GET['mail'])){
        $emailRecuperarContraseña = $_GET['mail'];
    }

    if(isset($_GET['tokens'])){

        $tokens = $_GET['tokens'];

        require_once __DIR__ . '/../../../private/controlador/update_recuperar_password_controller.php';
        
        if($resultadoIDAbogado == false){
            header('Location: /agenda-lex/public/pages/public/index.php');
            exit();
        }




        require_once __DIR__ . '/../../../private/views/update_recuperar_password.php';


    }else{
        header('Location: /agenda-lex/public/pages/public/index.php');
        exit();
    }






?>