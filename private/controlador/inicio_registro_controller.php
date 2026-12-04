<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    require_once __DIR__ . '/../models/abogado_model.php';
    
    class InicioRegistroAbogado{

        private AbogadoModel $modeloAbogado;

        public function __construct(){
            $this->modeloAbogado = new AbogadoModel();
        }

        public function inicioAbogadoController($correoUsuario, $passwordUsuario): string{

            // No llamará nunca a la base de datos llama a su model y el model es el que llama a la base de datos.

            // mandamos todos los datos al model.

            // Recibimos respuesta del model

            $resultadoInicioSesion = $this->modeloAbogado->inicioAbogado($correoUsuario, $passwordUsuario);
            if($resultadoInicioSesion != false){
                
                $_SESSION['iniciada'] = true;
                $_SESSION['accion_usuario'] = "inicio";
                header("Location: /agenda-lex/public/pages/public/index.php");
                exit();

                
            }else{
                $_SESSION['iniciada'] = false;
                $_SESSION['correo_usuario'] = $correoUsuario;
                $_SESSION['accion_usuario'] = "inicio";
                $_SESSION['intento_inicio_sesion'] = "El usuario o contraseña no existen o son incorrectos";
                header("Location: /agenda-lex/public/pages/public/index.php");
                exit();
                
            }
    

        }

        public function registroAbogado($nombreUsuario, $apellidosUsuario, $emailUsuario, $telefonoUsuario, $passwordUsuario, $passwordUsuarioComprobar){

            $error = [];
            $_SESSION['accion_usuario'] = "registro";

            if(mb_strlen($nombreUsuario) === 0){
                array_push($error, 'El nombre no puede tener 0 caracteres');
            }

            if(count($error) !== 0){
                // return $error;
                echo "Error";
            }else{
                // Una vez comprobado todo, llamamos al model
                $resultadoInicioSesion = $this->modeloAbogado->registroAbogadoModel($nombreUsuario, $apellidosUsuario, $emailUsuario, $telefonoUsuario, $passwordUsuario, $passwordUsuarioComprobar);
                
                if($resultadoInicioSesion == true){
                    header("Location: /agenda-lex/public/pages/public/index.php?resultado=true&nombre={$nombreUsuario}&correo={$emailUsuario}");
                    exit();
                }else{
                    
                    echo "Problemas";
                }

            }
                    
    


        }





    }

    
    if($_SERVER['REQUEST_METHOD'] == "POST"){

        $controlador = new InicioRegistroAbogado();

        if(isset($_POST['nombre-registros']) && isset($_POST['apellidos-registros'])){
            $nombreUsuario = mb_strtolower(trim($_POST['nombre-registros'])) ?? '';
            $apellidosUsuario = trim($_POST['apellidos-registros'])  ?? '';
            $emailUsuario = trim($_POST['email-registros'])  ?? '';
            $telefonoUsuario = trim($_POST['telefono-registro'])  ?? '';
            $passwordUsuario = trim($_POST['password-registro'])  ?? '';
            $passwordUsuarioComprobar = trim($_POST['password-registro-comprobacion'])  ?? '';
    
            $resultadoRegistroInicio = $controlador->registroAbogado($nombreUsuario, $apellidosUsuario, $emailUsuario, $telefonoUsuario, $passwordUsuario, $passwordUsuarioComprobar);

        }else{

            $correoUsuario = $_POST['email-inicio-sesion'] ?? '';
            $passwordUsuario = $_POST['password-inicio-sesion'] ?? '';

        
            $resultadoInicioSesion = $controlador->inicioAbogadoController( $correoUsuario,  $passwordUsuario);

        }




    }

    






?>