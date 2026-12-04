<?php



    require_once __DIR__ . '/../config/bbdd.php';



    class TareasModel{

        private PDO $bbdd;

        public function __construct(){
            $this->bbdd = BBDD::conectarBBDD();
        }

        public function registroTareasModel($tituloTarea, $clienteSeleccionado, $fechaFinTarea, $descripcionTarea){

            try{
                $sql = "INSERT INTO tareas (titulo_tareas, descripcion_tareas, id_cliente, fecha_tareas) VALUES (:tituloTarea, :descripcionTarea, :clienteSeleccionado, :fechaFinTarea)";
                
                try {
                    $stmt = $this->bbdd->prepare($sql);
                    $stmt->execute([
                        ':tituloTarea' => $tituloTarea,
                        ':descripcionTarea' => $descripcionTarea,
                        ':clienteSeleccionado' => $clienteSeleccionado,
                        ':fechaFinTarea' => $fechaFinTarea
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

        public function cambiarEstadoTarea(int $idTarea, int $idAbogado, int $terminado): void{
            $sql = "UPDATE tareas
                    JOIN clientes ON tareas.id_cliente = clientes.id_clientes
                    SET tareas.terminado_tareas = :terminado
                    WHERE tareas.id_tareas = :idTarea AND clientes.id_abogado = :idAbogado";
            $stmt = $this->bbdd->prepare($sql);
            $stmt->execute([
                ':terminado' => $terminado,
                ':idTarea'   => $idTarea,
                ':idAbogado' => $idAbogado,
            ]);
        }

        public function borrarTarea(int $idTarea, int $idAbogado): void{
            $sql = "DELETE tareas FROM tareas
                    JOIN clientes ON tareas.id_cliente = clientes.id_clientes
                    WHERE tareas.id_tareas = :idTarea AND clientes.id_abogado = :idAbogado";
            $stmt = $this->bbdd->prepare($sql);
            $stmt->execute([
                ':idTarea'   => $idTarea,
                ':idAbogado' => $idAbogado,
            ]);
        }




    }







?>