<?php


    require_once __DIR__ . '/../models/abogado_model.php';



    class AbogadoController{

        private AbogadoModel $modelo;

        public function __construct($modelo){
            $this->modelo = new AbogadoModel();

        }
        
        public function registroAbogado(): void{
            
        }

       


    }


















?>