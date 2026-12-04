<?php


    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    require_once __DIR__ . '/../../../private/class/abogados.php';
    require_once __DIR__ . '/../../../private/controlador/abogado_controller.php';

    // Si no hay sesión, al login
    if (empty($_SESSION['iniciada'])) {
        header('Location: /agenda-lex/public/pages/private/inicio_registro.php');
        exit();
    }

    // Datos del abogado desde la sesión
    $idAbogado = $_SESSION['id_abogado'];
    $nombreAbogados = $_SESSION['nombre_abogados'];
    $apellidosAbogados = $_SESSION['apellidos_abogados'];
    $correoAbogados = $_SESSION['correo_abogados'];
    $telefonoAbogados = $_SESSION['telefono_abogados'];

    $objetoAbogado = new Abogados($idAbogado, $nombreAbogados, $apellidosAbogados, $correoAbogados, $telefonoAbogados);

    // Lista de clientes (tabla de la izquierda)
    $abogadoControl = new AbogadoController();
    $buscar = trim($_GET['buscar'] ?? '');
    $listaClientes = $abogadoControl->obtenerClientesAbogados($idAbogado, $buscar);

    // Cliente seleccionado (panel de la derecha)
    $clienteSeleccionado = false;
    if (isset($_GET['id'])) {
        $clienteSeleccionado = $abogadoControl->obtenerClienteAbogado((int) $_GET['id'], $idAbogado);
    }

    // Si no se ha elegido ninguno, el primero de la lista
    if (!$clienteSeleccionado && !empty($listaClientes)) {
        $clienteSeleccionado = $listaClientes[0];
    }

    // Tareas del cliente seleccionado
    $tareasCliente = [];
    if ($clienteSeleccionado) {
        $tareasCliente = $abogadoControl->obtenerTareasAbogado($idAbogado, $clienteSeleccionado['id_clientes']);
    }



    require_once __DIR__ . '/../../../private/views/cliente_views.php';

?>