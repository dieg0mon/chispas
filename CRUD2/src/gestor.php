<?php

class Gestor{
    private $vehiculos = [];

    public function agregar($vehiculo){
        $this->vehiculos[] = $vehiculo;
    }

    public function actualizar($id, $nuevaMarca, $nuevoModelo){
        foreach ($this->vehiculos as $vehiculo){
            if ($vehiculo->getId() == $id) {
                $vehiculo->setMarca($nuevaMarca);
                $vehiculo->setModelo($nuevoModelo);
            }
        }
    }

    public function eliminar($id){
        foreach ($this->vehiculos as $indice => $vehiculo){
            if ($vehiculo->getId() == $id) {
                unset($this->vehiculos[$indice]);
            }
        }
    }

    public function listar(){
        return $this->vehiculos;
    }
}