<?php

    session_start();

    if(isset($_SESSION['iniciada']) && $_SESSION['iniciada'] == true){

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

        require_once __DIR__ . '/../../../private/controlador/abogado_controller.php';

        $abogadoControl = new AbogadoController();
        $listaClientes = $abogadoControl->obtenerClientesNoTerminados($idAbogado);

    }else{
        header('Location: /agenda-lex/public/pages/private/inicio_registro.php');
        exit();
    }

    require_once __DIR__ . '/../../../private/controlador/abogado_controller.php';
    $abogadoControl = new AbogadoController();

    $hoy = date('Y-m-d');
    $todasTareas = $abogadoControl->obtenerTareasAbogado($idAbogado);      // vienen ordenadas por fecha
    $clientesActivos = $abogadoControl->obtenerClientesNoTerminados($idAbogado);

    $contHoyTotal = $contHoyPorHacer = $contPendientes = $contVencidas = 0;
    $tareasProximas = [];
    $pendientesPorCliente = [];

    foreach ($todasTareas as $tarea) {
        $terminada = $tarea['terminado_tareas'] == 1;

        // Tareas para hoy: por hacer / total
        if($tarea['terminado_clientes'] == 0){

        
            if ($tarea['fecha_tareas'] == $hoy) {
                $contHoyTotal++;
                if (!$terminada) {
                    $contHoyPorHacer++;
                }
            }

            // Pendientes y vencidas (solo las no terminadas)
            if (!$terminada) {
                if ($tarea['fecha_tareas'] < $hoy) {
                    $contVencidas++;
                } else {
                    $contPendientes++;
                }
                // Cuántas tareas sin terminar tiene cada cliente
                $idCli = $tarea['id_cliente'];
                $pendientesPorCliente[$idCli] = ($pendientesPorCliente[$idCli] ?? 0) + 1;
            }

            // Las 5 próximas a caducar: de hoy en adelante
            if ($tarea['fecha_tareas'] >= $hoy && count($tareasProximas) < 5) {
                $tareasProximas[] = $tarea;
            }
        }
    }

    // Añadimos a cada cliente su número de tareas pendientes
    foreach ($clientesActivos as $i => $cliente) {
        $clientesActivos[$i]['pendientes'] = $pendientesPorCliente[$cliente['id_clientes']] ?? 0;
    }

    // Ordenamos de más a menos pendientes y nos quedamos con 5
    usort($clientesActivos, fn($a, $b) => $b['pendientes'] <=> $a['pendientes']);
    $clientesDashboard = array_slice($clientesActivos, 0, 5);
    $totalClientes     = count($clientesActivos);


    require_once __DIR__ . '/../../../private/views/dashboard.php';


?>


