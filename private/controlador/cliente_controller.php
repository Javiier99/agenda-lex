
<?php
    
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    require_once __DIR__ . '/../class/clientes.php';
    require_once __DIR__ . '/../class/abogados.php';
    require_once __DIR__ . '/../models/cliente_model.php';
    

    class ClienteController{
        private ClienteModel $modelo;

        public function __construct($modelo){
            $this->modelo = new ClienteModel();

        }

        public function obtenerClienteAbogado($idCliente, $idAbogado){
            return $this->modelo->obtenerClienteAbogado($idCliente, $idAbogado);
        }
        

        
    }

   

    if(isset($_SESSION['iniciada']) && $_SESSION['iniciada'] == true){
      

        if($_SERVER['REQUEST_METHOD'] == "POST"){
           
            $accion    = $_POST['accion'] ?? 'crear';
            $idAbogado = (int) $_SESSION['id_abogado'];

            if ($accion === 'completar') {

                $idCliente = (int) ($_POST['idCliente'] ?? 0);
                $terminado = ($_POST['terminado'] ?? '0') === '1' ? 1 : 0;

                $modeloCliente = new ClienteModel();
                $modeloCliente->cambiarEstadoCliente($idCliente, $idAbogado, $terminado);

                // Volvemos a la ficha del mismo cliente
                header('Location: /agenda-lex/public/pages/private/clientes.php?id=' . $idCliente);
                exit();
            }

            if ($accion === 'editar') {

                $idCliente = (int) ($_POST['idCliente'] ?? 0);
            
                try {
                    // Validamos igual que al crear: si algo está mal, lanza la excepción
                    $cliente = new Cliente(
                        $idCliente,
                        trim($_POST['clienteNombre']   ?? ''),
                        trim($_POST['clienteApellido'] ?? ''),
                        trim($_POST['clienteCorreo']   ?? ''),
                        trim($_POST['clienteTelefono'] ?? ''),
                        trim($_POST['clienteEmpresa']  ?? ''),
                        trim($_POST['clienteDniNif']   ?? '')
                    );
            
                    $modeloCliente = new ClienteModel();
                    $modeloCliente->actualizarCliente(
                        $idCliente, $idAbogado,
                        $cliente->getNombre(), $cliente->getApellidos(), $cliente->getCorreo(),
                        $cliente->getTelefono(), $cliente->getDniNif(), $cliente->getEmpresa()
                    );
            
                    $_SESSION['mensaje_cliente'] = 'Cliente actualizado correctamente.';
            
                } catch (InvalidArgumentException $e) {
                    $_SESSION['error_cliente'] = $e->getMessage();
                }
            
                header('Location: /agenda-lex/public/pages/private/clientes.php?id=' . $idCliente);
                exit();
            }

            // A partir de aquí sigue tu código de crear cliente, sin cambios

            $nombreCLiente = trim($_POST['clienteNombre']);
            $clienteApellido = trim($_POST['clienteApellido'] ?? "Pendinete");
            $clienteCorreo = trim($_POST['clienteCorreo']);
            $clienteTelefono = trim($_POST['clienteTelefono'] ?? "Pendinete");
            $clienteDniNif = trim($_POST['clienteDniNif'] ?? "Pendinete");
            $clienteEmpresa = trim($_POST['clienteEmpresa'] ?? "Pendinete");
            echo $nombreCLiente;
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
                
                header('Location: /agenda-lex/public/pages/private/clientes.php');
                exit();
                
            }catch (Exception $ex){
                echo $ex;
            }



        }
    }

















?>







