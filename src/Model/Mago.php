<?php

namespace Model;
use Model\Campeon;

class Mago extends Campeon {
    private $mana;
    public function __construct($nombre, $ataque, $defensa, $hp, $tipoAtaque, $mana){
        parent:: __construct($nombre, $ataque, $defensa, $hp, $tipoAtaque);
        $this->mana = $mana;
    }

    public function getMana(){
        return $this->mana;
    }

    public function setMana($mana){
        $this->mana = $mana;
    }

    public function mostrarInfo(){
        return parent::mostrarInfo() . "| Mana: {$this->mana}".PHP_EOL;
    }
}