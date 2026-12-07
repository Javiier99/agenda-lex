

<?php

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }


    if (empty($_SESSION['iniciada'])) {
        header('Location: /agenda-lex/public/pages/private/inicio_registro.php');
        exit();
    }
    require_once __DIR__ . '/../../../private/controlador/perfil-abogado.php';

    require_once __DIR__ . '/../../../private/class/abogados.php';

    // Datos del abogado desde la sesión
    $idAbogado = $_SESSION['id_abogado'];
    $nombreAbogados = $_SESSION['nombre_abogados'];
    $apellidosAbogados = $_SESSION['apellidos_abogados'];
    $correoAbogados = $_SESSION['correo_abogados'];
    $telefonoAbogados = $_SESSION['telefono_abogados'];

    $objetoAbogado = new Abogados($idAbogado, $nombreAbogados, $apellidosAbogados, $correoAbogados, $telefonoAbogados);
    $actualizado = $_SESSION['mensaje_perfil'] ?? '';
    unset($_SESSION['mensaje_perfil']); 


    require_once __DIR__ . '/../../../private/views/abogado_views.php';


?>




