<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (empty($_SESSION['iniciada']) || empty($_SESSION['id_abogado'])) {
        header('Location: /agenda-lex/public/pages/private/inicio_registro.php');
        exit();
    }
    
    require_once __DIR__ . '/../models/tarea_model.php';
    require_once __DIR__ . '/../models/abogado_model.php';
    
    class RegistroTareas{

        private TareasModel $modeloTarea;

        public function __construct(){
            $this->modeloTarea = new TareasModel();
        }

        public function registroTarea($tituloTarea, $clienteSeleccionado, $fechaFinTarea, $descripcionTarea){

            try{
                $resultado = $this->modeloTarea->registroTareasModel($tituloTarea, $clienteSeleccionado, $fechaFinTarea, $descripcionTarea);
                header('Location: /agenda-lex/public/pages/private/tareas.php');
                exit();

            }catch(Exception $e){
                echo $e;
            }

                    
    


        }
        

    }

    // Vuelve a la página desde la que se envió el formulario
    function volverAPagina(){
        $volver = $_POST['volver'] ?? '';

        if ($volver === 'clientes') {
            $idCliente = (int) ($_POST['idCliente'] ?? $_POST['clienteSeleccionado'] ?? 0);
            header('Location: /agenda-lex/public/pages/private/clientes.php?id=' . $idCliente);
        } elseif ($volver === 'dashboard') {
            header('Location: /agenda-lex/public/pages/private/dashboard.php');
        } else {
            header('Location: /agenda-lex/public/pages/private/tareas.php?cliente=' . (int) ($_POST['cliente'] ?? 0));
        }
        exit();
    }


    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $accion = $_POST['accion'] ?? '';
        $idAbogado = (int) $_SESSION['id_abogado'];
    
        if ($accion === 'completar') {

            $idTarea = (int) ($_POST['idTarea'] ?? 0);
            $terminado = ($_POST['terminado'] ?? '0') === '1' ? 1 : 0;
        
            $tareaModel = new TareasModel();
            $tareaModel->cambiarEstadoTarea($idTarea, $idAbogado, $terminado);
        
            volverAPagina();
        
        } elseif ($accion === 'borrar') {
        
            $idTarea = (int) ($_POST['idTarea'] ?? 0);
        
            $tareaModel = new TareasModel();
            $tareaModel->borrarTarea($idTarea, $idAbogado);
        
            volverAPagina();
        
        } elseif ($accion === 'crear') {
        
            $controlador = new RegistroTareas();
        
            $tituloTarea = trim($_POST['tituloTarea']);
            $clienteSeleccionado = trim($_POST['clienteSeleccionado']);
            $fechaFinTarea = trim($_POST['fechaFinTarea']);
            $descripcionTarea = trim($_POST['descripcionTarea']);

            $abogadoModel = new AbogadoModel();
            if (!$abogadoModel->obtenerClienteAbogado((int) $clienteSeleccionado, $idAbogado)) {
                volverAPagina();
            }
        
            $controlador->registroTarea($tituloTarea, $clienteSeleccionado, $fechaFinTarea, $descripcionTarea);
        
            volverAPagina();
        }

        if (($_POST['volver'] ?? '') === 'clientes') {
            $idCliente = (int) ($_POST['clienteSeleccionado'] ?? 0);
            volverAPagina();
        }

    }
    
    header('Location: /agenda-lex/public/pages/private/tareas.php');
    exit();
    






?>