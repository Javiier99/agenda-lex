<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    require_once __DIR__ . '/../config/bbdd.php';

    class AbogadoModel{

        private PDO $bbdd;


        public function __construct() {
            $this->bbdd = BBDD::conectarBBDD();
        }

        public function registroAbogadoModel(string $nombre, string $apellidos, string $email, int $telefono, string $password): bool{


            $hashPassword = password_hash($password, PASSWORD_DEFAULT);

            try{
                $sql = 'INSERT INTO abogados(nombre_abogados, apellidos_abogados, correo_abogados, telefono_abogados, password_abogados) VALUE (:nombre, :apellidos, :correo, :telefono, :password)';

                $stmt = $this->bbdd->prepare($sql);
                $stmt->execute([
                    'nombre' => $nombre,
                    'apellidos' => $apellidos,
                    'correo' => $email,
                    'telefono' => $telefono,
                    'password' => $hashPassword,
                ]);
                
            }catch(Exception $e){
                echo $e->getMessage();
                exit();
            }

            return true;


        }

        public function inicioAbogado(string $correoUsuario, string $passwordUsuario){
            $sql = "SELECT * FROM abogados WHERE correo_abogados = :email";
            $stmt = $this->bbdd->prepare($sql);
            $stmt->execute(['email' => $correoUsuario]);

            $abogado = $stmt->fetch();

            if(!$abogado){
                $noExiste = "El usuario no existe, revisa los datos o registrate";
                return false;
            

            }else{
                
                if(password_verify($passwordUsuario, $abogado['password_abogados'])){

                    $_SESSION['iniciada'] = true;
                    $_SESSION['id_abogado'] = $abogado['id_abogados'];
                    $_SESSION['nombre_abogados'] = $abogado['nombre_abogados'];
                    $_SESSION['apellidos_abogados'] = $abogado['apellidos_abogados'];
                    $_SESSION['correo_abogados'] = $abogado['correo_abogados'];
                    $_SESSION['telefono_abogados'] = $abogado['telefono_abogados'];
                    
                    return $correoUsuario;


                }
                
            }


        }        

        public function obtenerClienteAbogado(int $idCliente, int $idAbogado){
            $sql = "SELECT * FROM clientes WHERE id_clientes = :idCliente AND id_abogado = :idAbogado";
            $stmt = $this->bbdd->prepare($sql);
            $stmt->execute([':idCliente' => $idCliente, ':idAbogado' => $idAbogado]);
            return $stmt->fetch();   // una sola fila, o false si no existe
        }

        public function eliminarClienteAbogado(int $idcliente){
            
        }

        public function obtenerClientesNoTerminados(int $idAbogado){
            $sql = "SELECT * FROM clientes WHERE id_abogado = :idAbogado AND terminado_clientes = 0";
            $stmt = $this->bbdd->prepare($sql);
            $stmt->execute([':idAbogado' => $idAbogado]);
            return $stmt->fetchAll();
        }

        public function obtenerTareasAbogado(int $idAbogado, int $idCliente = 0){
            $sql = "SELECT tareas.*, clientes.nombre_cliente, clientes.terminado_clientes
                    FROM tareas
                    JOIN clientes ON tareas.id_cliente = clientes.id_clientes
                    WHERE clientes.id_abogado = :idAbogado";
            $parametros = [':idAbogado' => $idAbogado];
        
            // Si se ha elegido un cliente en el filtro, solo sus tareas
            if ($idCliente > 0) {
                $sql .= " AND tareas.id_cliente = :idCliente";
                $parametros[':idCliente'] = $idCliente;
            }
        
            $sql .= " ORDER BY tareas.fecha_tareas";
        
            $stmt = $this->bbdd->prepare($sql);
            $stmt->execute($parametros);
            return $stmt->fetchAll();
        }

        // Buscador de abogados
        public function obtenerClientesAbogados(int $idAbogado, string $buscar = ''){
            $sql = "SELECT * FROM clientes WHERE id_abogado = :idAbogado";
            $parametros = [':idAbogado' => $idAbogado];
        
            // Si se ha escrito algo en el buscador, filtramos por nombre o apellidos
            if ($buscar !== '') {
                $sql .= " AND (nombre_cliente LIKE :buscarNombre OR apellidos_clientes LIKE :buscarApellidos)";
                $parametros[':buscarNombre']    = '%' . $buscar . '%';
                $parametros[':buscarApellidos'] = '%' . $buscar . '%';
            }
        
            $stmt = $this->bbdd->prepare($sql);
            $stmt->execute($parametros);
            return $stmt->fetchAll();
        }

    }













?>