<?php

use Controller\CampeonControlador;
use View\VistaCampeon;

spl_autoload_register(function(string $class) {
    $rutaArchivo = str_replace("\\","/", $class). '.php';
    $rutaArchivo = 'src/' . $rutaArchivo;
    require $rutaArchivo;
});

$vista = new VistaCampeon();
$controller = new CampeonControlador($vista);

$controller -> estadisticas();