<?php

// require_once __DIR__ . "/controller/PersonajeController.php";
// require_once __DIR__ . "/view/VistaPersonaje.php";
//require_once __DIR__ . "/vendor/autoload.php";
use controller\PersonajeController;
use view\VistaPersonaje;

// spl_autoload_register(function (string $class ){
//     $path = str_replace("\\","/", $class). '.PHP';
//     $path = 'src/'.$path;
//     require $path;
// });


$vista = new VistaPersonaje();
$controller = new PersonajeController($vista);

$controller->demostrar();