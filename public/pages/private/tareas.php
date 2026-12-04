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
        
        
        require_once __DIR__ . '/../../../private/controlador/abogado_controller.php';

        $abogadoControl = new AbogadoController();
        $listaClientes = $abogadoControl->obtenerClientesNoTerminados($idAbogado);
        
        
        
        // Filtro: ?cliente=ID en la URL (0 = todos)
        $idClienteFiltro = (int) ($_GET['cliente'] ?? 0);

        $listaTareas = $abogadoControl->obtenerTareasAbogado($idAbogado, $idClienteFiltro);

        // Contadores
        $hoy = date('Y-m-d');
        $contHoy = $contPendientes = $contVencidas = $contCompletadas = 0;

        foreach ($listaTareas as $tarea) {
            if ($tarea['terminado_tareas'] == 1) {
                $contCompletadas++;
            } elseif ($tarea['fecha_tareas'] < $hoy) {
                $contVencidas++;
            } else {
                $contPendientes++;
                if ($tarea['fecha_tareas'] == $hoy) {
                    $contHoy++;
                }
            }
        }
        $contTodas = count($listaTareas);


    }else{
        header('Location: /agenda-lex/public/pages/private/inicio_registro.php');
        exit();
    }





    require_once __DIR__ . '/../../../private/views/tarea_views.php';
?>


