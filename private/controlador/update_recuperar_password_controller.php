<?php



    require_once __DIR__ . '/../models/abogado_model.php';
    
    $abogado = new AbogadoModel();
    $tokens = $_POST['tokens'] ?? $_GET['tokens'] ?? '';
    $resultadoIDAbogado = $abogado->comprobarHashReestablecimientoPassword($tokens);
    

    if($_SERVER['REQUEST_METHOD'] === 'POST'){
    
        $resultadoIDAbogado = $abogado->comprobarHashReestablecimientoPassword($tokens);

        if(!$resultadoIDAbogado){
            header('Location: /agenda-lex/public/pages/public/index.php');
            exit();
        }
    
        try{
            $password = (string) trim($_POST['password']);
            $ComprobarPassword = (string) trim($_POST['ComprobarPassword']);
            $idAbogado = (int) $_POST['idAbogado'];
            $tokens = $_POST['tokens'];
            $mail = (string) trim($_POST['mail']);

            if($password !== $ComprobarPassword || $password === '' && $ComprobarPassword === ''){

                $email = urlencode($mail);
                $tokensLink = urlencode($tokens);
                $mensaje = "La contraseña no puede estar vacia o las contraseñas no coinciden";
                $mensajeUrlDecode = urlencode($mensaje);
                header("Location: /agenda-lex/public/pages/public/update_recuperar_password.php?mail={$email}&tokens={$tokensLink}&error={$mensajeUrlDecode}");
                exit();  
                
                
            }

            $reestablecidoPassword = $abogado->reestablecerPassword($resultadoIDAbogado, $password);

            if($reestablecidoPassword == true){
                $resultado = "La contraseña ha sido cambiada con exito";
                $urlResultado = urlencode($resultado);
                header("Location: /agenda-lex/public/pages/private/inicio_registro.php?password={$urlResultado}");
                exit();
            }else{
                $email = urlencode($mail);
                $tokensLink = urlencode($tokens);
                $mensaje = "Ha ocurrido un error vuelve a reestablecer la contraseña";
                $mensajeUrlDecode = urlencode($mensaje);
                header("Location: /agenda-lex/public/pages/public/update_recuperar_password.php?mail={$email}&tokens={$tokensLink}&error={$mensajeUrlDecode}");
                exit();
            }
            
            

            

        }catch(Exception $ex){
            die($ex);
        }



    }













?>


