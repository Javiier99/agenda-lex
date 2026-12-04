<?php

require_once __DIR__ . '/clientes.php';
require_once __DIR__ . "/persona.php";

    class Abogados extends Persona{

        protected $listaCliente;

        public function __construct($id, $nombre, $apellidos, $correo, $telefono, $listaCliente = []){
            parent::__construct($id, $nombre, $apellidos, $correo, $telefono);

            $this->listaCliente = $listaCliente;

        }

        // Métodos

        public function setModificarDatosAbogado($id, $nombre, $apellidos, $correo, $telefono){ // Modificar sus propios datos del abogado, utilizando el id, debe de llevarte dodo ello a la base de datos
            $this->id = $id;
            $this->nombre = $nombre;
            $this->apellidos = $apellidos;
            $this->correo = $correo;
            $this->telefono = $telefono;
        }


        public function getFechaHoy(){
            $fechaHoy = date('d-m-Y');
            return $fechaHoy;
        }

    }


?>