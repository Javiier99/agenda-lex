<?php

    session_start();

    if(isset($_SESSION['iniciada']) || $_SESSION['iniciada'] == true){

        $sesionIniciada = $_SESSION['iniciada'];
        $idAbogado = $_SESSION['id_abogado'];
        $nombreAbogados = $_SESSION['nombre_abogados'];
        $apellidosAbogados = $_SESSION['apellidos_abogados'];
        $correoAbogados = $_SESSION['correo_abogados'];
        $telefonoAbogados = $_SESSION['telefono_abogados'];

        require_once __DIR__ . '/../../../private/class/abogados.php';

        $objetoAbogado = new Abogados($idAbogado, $nombreAbogados, $apellidosAbogados, $correoAbogados, $telefonoAbogados);

        $nombreUsuario = $objetoAbogado->getNombre();
        $apellidoUsuario = $objetoAbogado->getApellidos();

    }else{
        header('Location: /agenda-lex/public/pages/private/inicio_registro.php');
        exit();
    }



    require_once __DIR__ . '/../../../private/views/dashboard.php';


?>


