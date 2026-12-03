
<?php


    session_start();

    if(!empty($_SESSION['iniciada']) && $_SESSION['iniciada'] == true ){
        // unset($_SESSION['intento_inicio_sesion'], $_SESSION['accion_usuario']);
        // * Ocultado por el momento hasta terminar toda la página ya que al iniciar se redirige al dashboard
        unset($_SESSION['intento_inicio_sesion']);
        header('Location: /agenda-lex/public/pages/private/dashboard.php');
        exit();

    }

    if(!empty($_SESSION['accion_usuario'])){
        $accionUsers = $_SESSION['accion_usuario'];
        switch($accionUsers){
            case "registro":
                $resultado = $_GET['resultado']; 
                $nombre = $_GET['nombre'];
                $correo = $_GET['correo'];
                if(isset($_GET['resultado']) && $_GET['resultado'] = "true"){
                    $resultado = urlencode("Se ha registrado correctamente");
                    header("Location: /agenda-lex/public/pages/private/inicio_registro.php?resultado={$resultado}&nombre={$nombre}&correo={$correo}");
                    exit();
                }else{
                    $resultado = urlencode("Ha ocurrido un error");
                    header("Location: /agenda-lex/public/pages/private/inicio_registro.php?resultado={$resultado}");
                    exit();
                }
                
                break;
            case "inicio":
                if(isset($_SESSION['iniciada']) && $_SESSION['iniciada'] == false){
                    
                    $resultadoInicioSesion = urlencode($_SESSION['intento_inicio_sesion']) ?? '';
                    $correoUsuario = $_SESSION['correo_usuario'] ?? '';
                    
                    header("Location: /agenda-lex/public/pages/private/inicio_registro.php?resultado={$resultadoInicioSesion}&correo={$correoUsuario}");
                    exit();
                }
                break;
        }

    }else{
        header("Location: /agenda-lex/public/pages/private/inicio_registro.php");
        exit();
    }



    


?>






