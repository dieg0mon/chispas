<?php


class Coches{
    private $id;
    private $marca;
    private $modelo;

    public function __construct($id, $marca, $modelo){
        $this->id = $id;
        $this->marca = $marca;
        $this->modelo = $modelo;
    }

    public function getId(){
        return $this->id;
    }

    public function setId($id){
        $this->id = $id;
    }

    public function getMarca(){
        return $this->marca;
    }

    public function setMarca($marca){
        $this->marca = $marca;
    }

    public function getModelo(){
        return $this->modelo;
    }

    public function setModelo($modelo){
        $this->modelo = $modelo;
    }
}