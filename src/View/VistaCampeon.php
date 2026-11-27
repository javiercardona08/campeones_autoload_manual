<?php

namespace View;
use Model\Campeon;

class VistaCampeon {

/**
 * @param Campeon $campeon
 */
public function mostrarCampeon(Campeon $campeon){
    echo "{$campeon->mostrarInfo()} <br><br>";
}
}