<?php

namespace Model;

class Campeon
{
    private $nombre;
    private $ataque;
    private $defensa;
    private $hp;
    private $tipoAtaque;

    public function __construct($nombre, $ataque, $defensa, $hp, $tipoAtaque)
    {
        $this->nombre = $nombre;
        $this->ataque = $ataque;
        $this->defensa = $defensa;
        $this->hp = $hp;
        $this->tipoAtaque = $tipoAtaque;
    }

    public function getNombre()
    {
        return $this->nombre;
    }

    public function getAtaque()
    {
        return $this->ataque;
    }

    public function getDefensa()
    {
        return $this->defensa;
    }

    public function getHp()
    {
        return $this->hp;
    }

    public function getTipoAtaque()
    {
        return $this->tipoAtaque;
    }

    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
    }

    public function setAtaque($ataque)
    {
        $this->ataque = $ataque;
    }

    public function setDefensa($defensa)
    {
        $this->defensa = $defensa;
    }

    public function setHp($hp)
    {
        $this->hp = $hp;
    }

    public function setTipoAtaque($tipoAtaque)
    {
        $this->tipoAtaque = $tipoAtaque;
    }

    public function mostrarInfo()
    {
        return "Nombre: {$this->nombre} | HP: {$this->hp} | Tipo de Ataque: {$this->tipoAtaque}" .PHP_EOL;
    }
}