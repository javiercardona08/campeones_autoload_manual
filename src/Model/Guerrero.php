<?php

namespace Model;
use Model\Campeon;

class Guerrero extends Campeon
{

    private $fuerza;

    public function __construct($nombre, $ataque, $defensa, $hp, $tipoAtaque, $fuerza)
    {
        parent::__construct($nombre, $ataque, $defensa, $hp, $tipoAtaque);
        $this->fuerza = $fuerza;
    }

    public function getFuerza()
    {
        return $this->fuerza;
    }

    public function setFuerza($fuerza)
    {
        $this->fuerza = $fuerza;
    }

    public function mostrarInfo()
    {
        return parent::mostrarInfo() . " | Fuerza: {$this->fuerza}".PHP_EOL;
    }
}
