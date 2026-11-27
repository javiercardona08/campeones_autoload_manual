<?php

namespace Model;
use Model\Campeon;

class Curadora extends Campeon {
    private $poderCurativo;
    public function __construct($nombre, $ataque, $defensa, $hp, $tipoAtaque, $poderCurativo){
        parent:: __construct($nombre, $ataque, $defensa, $hp, $tipoAtaque);
        $this->poderCurativo = $poderCurativo;
    }

    public function getPoderCurativo(){
        return $this->poderCurativo;
    }

    public function setPoderCurativo($poderCurativo){
        $this->poderCurativo = $poderCurativo;
    }

    public function mostrarInfo()
    {
        return parent::mostrarInfo() . "| Poder Curativo: {$this->poderCurativo} ".PHP_EOL;
    }
}