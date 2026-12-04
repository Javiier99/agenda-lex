<?php



    require_once __DIR__ . '/../config/bbdd.php';



    class ClienteModel{

        private PDO $bbdd;

        public function __construct(){
            $this->bbdd = BBDD::conectarBBDD();
        }

        public function registroClienteModel(string $nombreCliente, string $apellidoCliente, string $correoCliente, string $telefonoClientes, string $dniNifCliente, string $empresaCliente, int $idAbogado){

            try{
                $sql = "INSERT INTO clientes (nombre_cliente, apellidos_clientes, correo_clientes, telefono_clientes, empresa_clientes, dni_nif_clientes, id_abogado) VALUES (:nombreCliente, :apellidoCliente, :correoCliente, :telefonoCliente, :dniNifCliente, :empresaCliente, :idAbogado)";
                
                try {
                    $stmt = $this->bbdd->prepare($sql);
                    $stmt->execute([
                        ':nombreCliente' => $nombreCliente,
                        ':apellidoCliente' => $apellidoCliente,
                        ':correoCliente' => $correoCliente,
                        ':telefonoCliente' => $telefonoClientes,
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

        public function cambiarEstadoCliente(int $idCliente, int $idAbogado, int $terminado): void{
            $sql = "UPDATE clientes SET terminado_clientes = :terminado
                    WHERE id_clientes = :idCliente AND id_abogado = :idAbogado";
            $stmt = $this->bbdd->prepare($sql);
            $stmt->execute([
                ':terminado' => $terminado,
                ':idCliente' => $idCliente,
                ':idAbogado' => $idAbogado,
            ]);
        }

        public function actualizarCliente(int $idCliente, int $idAbogado, string $nombre, string $apellidos, string $correo, string $telefono, string $dniNif, string $empresa): void{
            $sql = "UPDATE clientes SET
                        nombre_cliente     = :nombre,
                        apellidos_clientes = :apellidos,
                        correo_clientes    = :correo,
                        telefono_clientes  = :telefono,
                        dni_nif_clientes   = :dniNif,
                        empresa_clientes   = :empresa
                    WHERE id_clientes = :idCliente AND id_abogado = :idAbogado";
            $stmt = $this->bbdd->prepare($sql);
            $stmt->execute([
                ':nombre'    => $nombre,
                ':apellidos' => $apellidos,
                ':correo'    => $correo,
                ':telefono'  => $telefono,
                ':dniNif'    => $dniNif,
                ':empresa'   => $empresa,
                ':idCliente' => $idCliente,
                ':idAbogado' => $idAbogado,
            ]);
        }





    }







?>