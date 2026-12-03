
<?php
    session_start();
    require_once __DIR__ . '../class/clientes.php';
    require_once __DIR__ . '../class/abogados.php';
    require_once __DIR__ . '../models/cliente_model.php';
    

    if(empty($_SESSION['iniciada']) && $_SESSION['iniciada'] == true){

        if($_SERVER['REQUEST_METHOD'] == "POST"){

            $nombreCLiente = (string) trim($_POST['clienteNombre']);
            $clienteApellido = (string) trim($_POST['clienteApellido'] ?? "Pendinete");
            $clienteCorreo = (string) trim($_POST['clienteCorreo']);
            $clienteTelefono = (string) trim($_POST['clienteTelefono'] ?? "Pendinete");
            $clienteDniNif = (string) trim($_POST['clienteDniNif'] ?? "Pendinete");
            $clienteEmpresa = (string) trim($_POST['clienteEmpresa'] ?? "Pendinete");

            // Construimos el abogado con los datos de la sesión

            $idAbogado = $_SESSION['id_abogado'];
            $nombreAbogados = $_SESSION['nombre_abogados'];
            $apellidosAbogados = $_SESSION['apellidos_abogados'];
            $correoAbogados = $_SESSION['correo_abogados'];
            $telefonoAbogados = $_SESSION['telefono_abogados'];


            try{
                $objetoAbogado = new Abogados($idAbogado, $nombreAbogados, $apellidosAbogados, $correoAbogados, $telefonoAbogados);

                $modeloCliente = new ClienteModel();
                $idNewCliente = $modeloCliente->registroClienteModel($nombreCLiente, $clienteApellido,  $clienteCorreo,  $clienteTelefono,  $clienteDniNif,  $clienteEmpresa,  $idAbogado);

                $crearCliente = new Cliente($idNewCliente, $nombreCLiente, $clienteApellido, $clienteCorreo, $clienteTelefono, $clienteEmpresa, $clienteDniNif);
                
            }catch (Exception $ex){

            }



        }
    }

















?>







