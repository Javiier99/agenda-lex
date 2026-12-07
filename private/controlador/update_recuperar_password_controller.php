<?php



    require_once __DIR__ . '/../models/abogado_model.php';
    
    $abogado = new AbogadoModel();
    $tokens = $_POST['tokens'] ?? $_GET['tokens'] ?? '';
    $resultadoTokensID = $abogado->comprobarHashReestablecimientoPassword($tokens); // Rarisimo, si no está literalmente el programa no funciona
    

    if($_SERVER['REQUEST_METHOD'] === 'POST'){
    
        $resultadoTokensID = $abogado->comprobarHashReestablecimientoPassword($tokens);

        

        if(!$resultadoTokensID){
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

            $reestablecidoPassword = $abogado->reestablecerPassword($resultadoTokensID, $password);
            header('Location: /agenda-lex/public/pages/private/inicio_registro.php');
            exit();
            

            

        }catch(Exception $ex){
            die($ex);
        }



    }













?>


