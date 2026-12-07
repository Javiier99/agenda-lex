<?php




    if(isset($_GET['enviado'])){


        $actualizacion = $_GET['enviado'];

        if($actualizacion == "true"){
            $texto = "Se le ha enviado un correo electrónico, mire en su bandeja de entrada";
        }else{
            $texto = "Ha ocurrido un error o su correo o teléfono no son los correctos";
        }

    }






    require_once __DIR__ . '/../../../private/views/recuperar_password_views.php';

?>