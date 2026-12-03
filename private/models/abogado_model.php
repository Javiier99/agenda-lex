<?php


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
                // "usuario_no_existe";
                // $noExiste = "El usuario no existe, revisa los datos o registrate";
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

    }



















?>