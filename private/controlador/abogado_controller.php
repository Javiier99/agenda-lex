<?php


    require_once __DIR__ . '/../models/abogado_model.php';



    class AbogadoController{

        private AbogadoModel $modelo;

        public function __construct(){
            $this->modelo = new AbogadoModel();

        }



        // UN cliente concreto → para el panel de la derecha (2 parámetros)
        public function obtenerClienteAbogado($idCliente, $idAbogado){
            return $this->modelo->obtenerClienteAbogado($idCliente, $idAbogado);
        }

        public function obtenerClientesNoTerminados($idAbogado){
            return $this->modelo->obtenerClientesNoTerminados($idAbogado);
        }

        public function obtenerTareasAbogado($idAbogado, $idCliente = 0){
            return $this->modelo->obtenerTareasAbogado($idAbogado, $idCliente);
        }

        public function obtenerClientesAbogados($idAbogado, $buscar = ''){
            return $this->modelo->obtenerClientesAbogados($idAbogado, $buscar);
        }




    }


















?>