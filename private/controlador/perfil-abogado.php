<?php

    require_once __DIR__ . '/../models/abogado_model.php';


    if($_SERVER['REQUEST_METHOD'] === 'POST'){

        $idAbogado = $_POST['idAbogado'];
        $nombre = $_POST['nombre'];
        $apellido = $_POST['apellido'];
        $correo = $_POST['correo'];
        $telefono = $_POST['telefono'];
        $password = $_POST['constraseña'];
        $comprobarPassword = $_POST['comprobarContraseña'];

        $idSesion = $_SESSION['id_abogado'];

        $abogadoModel = new AbogadoModel();

        if($idAbogado == $idSesion){

            if($password == "" && $comprobarPassword  == ""){

                $resultadoModificacion = $abogadoModel->modificarAbogado($idAbogado, $nombre, $apellido, $correo, $telefono);
                
                if($resultadoModificacion == true){
                    $actualizado = "Se ha actualizado correctamente";
                    $_SESSION['mensaje_perfil'] = $actualizado;
                    $_SESSION['nombre_abogados'] = $nombre;
                    $_SESSION['apellidos_abogados'] = $apellido;
                    $_SESSION['correo_abogados'] = $correo;
                    $_SESSION['telefono_abogados'] = $telefono;
                    header('Location: /agenda-lex/public/pages/private/perfil-abogado.php');
                    exit();
                }else{
                    $actualizado = "No se ha podido actualizar correctamente, intentalo de nuevo";
                    $_SESSION['mensaje_perfil'] = $actualizado;
                }


            }else{
                

                if($password === $comprobarPassword){

                    $resultadoModificacion = $abogadoModel->modificarAbogadoConContraseña($idAbogado, $nombre, $apellido, $correo, $telefono, $password);

                    if($resultadoModificacion == true){
                        $actualizado = "Se ha actualizado correctamente";
                        $_SESSION['mensaje_perfil'] = $actualizado;
                        $_SESSION['nombre_abogados'] = $nombre;
                        $_SESSION['apellidos_abogados'] = $apellido;
                        $_SESSION['correo_abogados'] = $correo;
                        $_SESSION['telefono_abogados'] = $telefono;
                        header('Location: /agenda-lex/public/pages/private/perfil-abogado.php');
                        exit();

                    }else{
                        $actualizado = "No se ha podido actualizar correctamente, intentalo de nuevo";
                        $_SESSION['mensaje_perfil'] = $actualizado;

                    }
                }else{
                    $actualizado = "Las contraseñas no son correctas";
                    $_SESSION['mensaje_perfil'] = $actualizado;
                }
                

            }
        }

    }


















?>