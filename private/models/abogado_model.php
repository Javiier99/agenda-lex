<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    require_once __DIR__ . '/../config/bbdd.php';
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception as MailException;

    require_once __DIR__ . '/../../vendor/autoload.php';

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

        // Buscador de clientes abogados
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
        
        public function modificarAbogado(int $idAbogado, string $nombre, string $apellido, string $correo, string $telefono){

            $sql = "UPDATE abogados SET nombre_abogados = :nombre, apellidos_abogados = :apellido, correo_abogados = :correo, telefono_abogados = :telefono WHERE id_abogados = :id";
            
            try {
                $stmt = $this->bbdd->prepare($sql);
                $stmt->execute([
                    ':nombre' => $nombre,
                    ':apellido' => $apellido,
                    ':correo' => $correo,
                    ':telefono' => $telefono,
                    ':id'   => $idAbogado
                ]);

                
                return true;
                
            } catch (PDOException $e) {
                die("Error al actualizar: " . $e->getMessage());
                
            }

    
        }

        public function modificarAbogadoConContraseña(int $idAbogado, string $nombre, string $apellido, string $correo, string $telefono, string $password){
            
            $sql = "UPDATE abogados SET nombre_abogados = :nombre, apellidos_abogados = :apellido, correo_abogados = :correo, telefono_abogados = :telefono, password_abogados = :password  WHERE id_abogados = :id";

            $hashPassword = password_hash($password, PASSWORD_DEFAULT);
            
            try {
                $stmt = $this->bbdd->prepare($sql);
                $stmt->execute([
                    ':nombre' => $nombre,
                    ':apellido' => $apellido,
                    ':correo' => $correo,
                    ':telefono' => $telefono,
                    ':password' => $hashPassword,
                    ':id'   => $idAbogado
                ]);

                
                return true;
                
            } catch (PDOException $e) {
                die("Error al actualizar: " . $e->getMessage());
                
            }
    
        }


        public function recuperarPassword(string $correoRecuperar, string $telefonoRecuperar): bool{


            $sql = "SELECT id_abogados, correo_abogados, telefono_abogados FROM abogados WHERE correo_abogados = :correo AND telefono_abogados = :phone";
            
            try {
                $stmt = $this->bbdd->prepare($sql);
                $stmt->execute([':correo' => $correoRecuperar, ':phone' => $telefonoRecuperar]);
                
                // Obtiene el registro mapeado como un objeto estándar (stdClass)
                $resultado = $stmt->fetch(PDO::FETCH_OBJ);
            
                if ($resultado) {
                    $token = bin2hex(random_bytes(32));
                    $hash  = hash('sha256', $token);

                    $sql = "INSERT INTO recuperar_password (token_hash, id_abogado, caduca) VALUES (:tokenHash, :idAbogado, DATE_ADD(NOW(), INTERVAL 1 HOUR))";
                    
                    try {
                        $stmt = $this->bbdd->prepare($sql);
                        $stmt->execute([
                            ':tokenHash' => $hash,
                            ':idAbogado' => $resultado->id_abogados
                        ]);
                        
                    } catch (PDOException $e) {
                        die("Error al insertar: " . $e->getMessage());
                    }
                
                    $resultado = $this->enviarCorreoReestablecimientoPassword($correoRecuperar, $token);

                    if($resultado == true){
                        return true;
                    }else{
                        return false;
                    }

                } else {
                    return false;
                }
            } catch (PDOException $e) {
                // die("Error en la consulta: " . $e->getMessage());
                return false;
            }



        }           

        
        private function enviarCorreoReestablecimientoPassword($correoRecuperar, $token){
            $mail = new PHPMailer(true);
            
            $enlace = "http://localhost/agenda-lex/public/pages/public/update_recuperar_password.php?mail={$correoRecuperar}&tokens={$token}";
            $enlaceHtml = htmlspecialchars($enlace);              // Prepara el enlace para el HTML
            require_once __DIR__ . '/../config/env.php';
            try {
                $mail->isSMTP();                                  // Envía mediante SMTP
                $mail->Host       = $_ENV['CORREO_HOST'];            // Servidor de Gmail
                $mail->SMTPAuth   = $_ENV['CORREO_AUTH'];                        // Requiere usuario y contraseña
                $mail->Username   = $_ENV['CORREO_USERS'];           // Tu correo, guardado en .env
                $mail->Password   = $_ENV['CORREO_PASSWORD'];           // Contraseña de aplicación, en .env
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Cifra la conexión
                $mail->Port       = $_ENV['CORREO_PORT'];           // Puerto para STARTTLS
                $mail->CharSet    = 'UTF-8';                      // Tildes y ñ correctas

                $mail->setFrom($_ENV['CORREO_USERS'], 'Agenda Lex'); // Quién lo envía
                $mail->addAddress($correoRecuperar);                 // Quién lo recibe

                $mail->isHTML(true);                              // Permite usar enlaces
                $mail->Subject = 'Recupera tu contraseña Agenda Lex';           // Asunto

                $mail->Body = <<<HTML
                <!DOCTYPE html>
                <html lang="es">
                <head>
                    <meta charset="UTF-8">
                    <meta name="viewport" content="width=device-width, initial-scale=1">
                </head>
                <body style="margin:0; padding:0; background-color:#e9edf2;">

                <!-- Texto de vista previa en la bandeja de entrada -->
                <div style="display:none; max-height:0; overflow:hidden;">Elige una nueva contraseña para volver a entrar en tu agenda.</div>

                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#e9edf2">
                <tr><td align="center" style="padding:40px 16px;">

                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#ffffff" style="max-width:560px; border-radius:12px; overflow:hidden;">

                        
                        <tr><td bgcolor="#16324F" style="padding:28px 40px; border-bottom:4px solid #c9a24b; font-family:Georgia,'Times New Roman',serif; font-size:24px; color:#ffffff;">
                            Agenda <span style="color:#e0c07a;">Lex</span>
                        </td></tr>

                        
                        <tr><td style="padding:40px 40px 8px; font-family:Arial,Helvetica,sans-serif; font-size:16px; line-height:26px; color:#45505f;">
                            <h1 style="margin:0 0 20px; font-family:Georgia,'Times New Roman',serif; font-size:28px; line-height:36px; font-weight:normal; color:#1b2a41;">Recupera tu contraseña</h1>
                            <p style="margin:0 0 16px;">¡Hola!</p>
                            <p style="margin:0 0 28px;">Hemos recibido una solicitud para cambiar la contraseña de tu cuenta. Pulsa el botón para elegir una nueva:</p>

                            
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                            <tr><td bgcolor="#1E4F8C" style="border-radius:8px;">
                                <a href="{$enlaceHtml}" style="display:inline-block; padding:16px 32px; font-family:Arial,Helvetica,sans-serif; font-size:16px; font-weight:bold; color:#ffffff; text-decoration:none; border-radius:10px;">Cambiar mi contraseña</a>
                            </td></tr>
                            </table>

                            <p style="margin:28px 0 32px; font-size:14px; line-height:22px; color:#5b6675;">¿No funciona el botón? Copia esta dirección en tu navegador:<br>
                                <a href="{$enlaceHtml}" style="color:#1f5fa8; word-break:break-all;">{$enlaceHtml}</a>
                            </p>
                        </td></tr>

                        
                        <tr><td bgcolor="#f5f7fa" style="padding:24px 40px; border-top:1px solid #e1e6ec; font-family:Arial,Helvetica,sans-serif; font-size:14px; line-height:22px; color:#5b6675;">
                            <strong style="color:#1b2a41;">¿No lo has pedido tú?</strong> Ignora este correo y tu contraseña seguirá siendo la misma.
                        </td></tr>

                    </table>

                </td></tr>
                </table>

                </body>
                </html>
                HTML;



                
                $mail->AltBody = "Entra aquí: $enlace";           // Versión sin HTML




                $mail->send();                                    // Envía el correo
                return true;                                      // Ha ido bien
            } catch (MailException $e) {
                error_log($mail->ErrorInfo);                      // Guarda el error en el log
                return false;                                     // Ha fallado
            }
        
        }

        public function comprobarHashReestablecimientoPassword($tokens) {
            
            $hash = hash('sha256', $tokens); 
            $sql = "SELECT * FROM recuperar_password WHERE token_hash = :tokens AND NOW() < caduca";
            
            try {
                $stmt = $this->bbdd->prepare($sql);
                $stmt->execute([':tokens' => $hash]);
                
                
                $resultado = $stmt->fetch(PDO::FETCH_OBJ);
            
                if ($resultado) {

                    return $resultado->id_abogado;
                    
                } else {
                    return false;
                }
            } catch (PDOException $e) {
                return false;
                // die("Error en la consulta: " . $e->getMessage());
            }



        }

        public function reestablecerPassword($resultadoIDAbogado, $password){
            
            $hashPassword = password_hash($password, PASSWORD_DEFAULT);

            $sql = "UPDATE abogados SET password_abogados = :passwordBBD WHERE id_abogados = :id";
            
            try {
                $stmt =  $this->bbdd->prepare($sql);
                $stmt->execute([
                    ':passwordBBD' => $hashPassword,
                    ':id'   => $resultadoIDAbogado
                ]);
                
                return true;
                
            } catch (PDOException $e) {
                die("Error al actualizar: " . $e->getMessage());
            }



        }


    }












?>