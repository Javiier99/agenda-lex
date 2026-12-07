<?php


    

    if($_SERVER['REQUEST_METHOD'] === "POST"){
        require_once __DIR__ . '/../models/abogado_model.php';


        $correoRecuperar = (string) trim($_POST['email']);
        $telefonoRecuperar = (string) trim($_POST['phone']);

        $abogadoModel = new AbogadoModel();

        $resultadoRecuperarPassword = $abogadoModel->recuperarPassword($correoRecuperar, $telefonoRecuperar);

        if($resultadoRecuperarPassword == true){
            header('Location: /agenda-lex/public/pages/public/recuperar-password.php?enviado=true');
            exit();
        }else{
            header('Location: /agenda-lex/public/pages/public/recuperar-password.php?enviado=false');
            exit();
        }









    }





?>