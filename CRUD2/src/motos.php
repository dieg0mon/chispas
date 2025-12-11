<?php

class Coches extends Motos{
    private $cilindrada;

    public function __construct($id, $marca, $modelo, $cilindrada){
        parent::__construct($id, $marca, $modelo){
            $this->cilindrada = $cilindrada;
        }
    }

    public function getCilindrada(){
        return $this->cilindrada;
    }

    public function setCilindrada($cilindrada){
        $this->cilindrada = $cilindrada;
    }
}