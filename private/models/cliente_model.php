<?php



    require_once __DIR__ . '/../config/bbdd.php';



    class ClienteModel{

        private PDO $bbdd;

        public function __construct(){
            $this->bbdd = BBDD::conectarBBDD();
        }

        public function registroClienteModel(string $nombreCliente, string $apellidoCliente, string $correoCliente, string $telefonoCliente, string $dniNifCliente, string $empresaCliente, int $idAbogado){

            try{
                $sql = "INSERT INTO clientes (nombre_cliente, apellido_clientes, correo_cliente, telefono_cliente, empresa_cliente,dni_nif_cliente, id_abogado) VALUES (:nombreCliente, :apellidoCliente, :correoCliente, :telefonoCliente, :dniNifCliente, :empresaCliente, :idAbogado)";
                
                try {
                    $stmt = $this->bbdd->prepare($sql);
                    $stmt->execute([
                        ':nombreCliente' => $nombreCliente,
                        ':apellidoCliente' => $apellidoCliente,
                        ':correoCliente' => $correoCliente,
                        ':telefonoCliente' => $telefonoCliente,
                        ':dniNifCliente' => $dniNifCliente,
                        ':empresaCliente' => $empresaCliente,
                        ':idAbogado' => $idAbogado
                    ]);
                    
                    $idInsertado = (int) $this->bbdd->lastInsertId();
                    return $idInsertado;
                    
                } catch (PDOException $e) {
                    die("Error al insertar: " . $e->getMessage());
                    return false;
                }
            }catch(Exception $e){
                return false;
            }


            
        }



    }







?>