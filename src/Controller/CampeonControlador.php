<?php

namespace Controller;

use Model\Curadora;
use Model\Guerrero;
use Model\Mago;

use View\VistaCampeon;

class CampeonControlador {
    private $vista;
    /**
     * @param VistaCampeon $vista
     */
    public function __construct(VistaCampeon $vista){
        $this -> vista = $vista;
    }

    public function estadisticas(){

        $campeones = array(
            new curadora('Sage', 60, 70, 90, 'Cetro Mágico', 20),
            new guerrero('Sett', 70, 30, 70, 'Puños de Acero', 30),
            new mago('Astra', 80, 40, 50, 'Libro Mágico', 120)
        );

        foreach($campeones as $campeon){
            $this -> vista -> mostrarCampeon($campeon);
        }
    }
}

